<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * RbacModel — RBAC sync, seed, user-role assignment
 * Uses rbac_* tables. Sync gate via rbac_settings.last_synced_at.
 * accounttype=1 → Admin (main operator), accounttype=2 → PIC (PIC Pilot).
 */
class RbacModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Check if operator needs to run initial RBAC sync.
     *
     * @param int $custid Tenant (operator) ID
     * @return bool True if sync required
     */
    public function needsSync($custid) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('rbac_settings')) {
            return true;
        }
        $row = $this->db->select('last_synced_at')->where('custid', $custid)->get('rbac_settings')->row_array();
        return empty($row) || $row['last_synced_at'] === null;
    }

    /**
     * Mark operator as synced.
     *
     * @param int $custid Tenant ID
     */
    public function setSynced($custid) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('rbac_settings')) {
            return;
        }
        $exists = $this->db->where('custid', $custid)->get('rbac_settings')->row_array();
        $now = date('Y-m-d H:i:s');
        if (empty($exists)) {
            $this->db->insert('rbac_settings', ['custid' => $custid, 'last_synced_at' => $now]);
        } else {
            $this->db->where('custid', $custid)->update('rbac_settings', ['last_synced_at' => $now]);
        }
    }

    /**
     * Seed rbac_entities, rbac_roles, rbac_role_permissions from hardcoded matrix.
     * Called on first sync when rbac_role_permissions is empty.
     *
     * @return array ['entities' => int, 'roles' => int, 'permissions' => int]
     */
    public function seedGlobalData() {
        $result = ['entities' => 0, 'roles' => 0, 'permissions' => 0];

        if (!$this->db->table_exists('rbac_roles') || !$this->db->table_exists('rbac_entities')) {
            return $result;
        }

        // Check if already seeded (entities or roles exist)
        if ($this->db->count_all('rbac_entities') > 0 || $this->db->count_all('rbac_roles') > 0) {
            return $result;
        }

        $entities = $this->_getSeedEntities();
        $roles = $this->_getSeedRoles();
        $matrix = $this->_getSeedRolePermissions();

        // Insert entities
        foreach ($entities as $e) {
            $this->db->insert('rbac_entities', $e);
            if ($this->db->affected_rows() > 0) $result['entities']++;
        }

        // Insert roles
        foreach ($roles as $r) {
            $this->db->insert('rbac_roles', $r);
            if ($this->db->affected_rows() > 0) $result['roles']++;
        }

        // Resolve IDs
        $entityIds = [];
        $entityRows = $this->db->get('rbac_entities')->result_array();
        foreach ($entityRows as $row) {
            $entityIds[$row['key']] = (int) $row['id'];
        }

        $roleIds = [];
        $roleRows = $this->db->get('rbac_roles')->result_array();
        foreach ($roleRows as $row) {
            $roleIds[$row['name']] = (int) $row['id'];
        }

        // Insert role_permissions
        foreach ($matrix as $roleName => $perms) {
            $roleId = $roleIds[$roleName] ?? null;
            if (!$roleId) continue;
            foreach ($perms as $entityKey => $level) {
                $entityId = $entityIds[$entityKey] ?? null;
                if (!$entityId) continue;
                $this->db->insert('rbac_role_permissions', [
                    'role_id' => $roleId,
                    'entity_id' => $entityId,
                    'level' => $level,
                ]);
                if ($this->db->affected_rows() > 0) $result['permissions']++;
            }
        }

        return $result;
    }

    /**
     * Sync RBAC for operator: seed if first run, then assign roles to users from clientinfo.
     * accounttype=1 → Admin (main operator), accounttype=2 → PIC (PIC Pilot).
     *
     * @param int $custid Operator (tenant) ID
     * @return array ['seed' => array, 'users_synced' => int, 'errors' => array]
     */
    public function syncForOperator($custid) {
        $custid = (int) $custid;
        $result = ['seed' => ['entities' => 0, 'roles' => 0, 'permissions' => 0], 'users_synced' => 0, 'errors' => []];

        if ($custid <= 0) {
            $result['errors'][] = 'Invalid custid';
            return $result;
        }

        if (!$this->db->table_exists('rbac_settings')) {
            $result['errors'][] = 'RBAC tables not found. Run migration 006_rbac_tables.sql first.';
            return $result;
        }

        // 1. Seed global data if first sync ever
        $result['seed'] = $this->seedGlobalData();

        // 2. Get role IDs
        $roleIds = [];
        $roleRows = $this->db->get('rbac_roles')->result_array();
        foreach ($roleRows as $row) {
            $roleIds[$row['name']] = (int) $row['id'];
        }
        $adminRoleId = $roleIds['Admin'] ?? null;
        $picRoleId = $roleIds['PIC (Pilot)'] ?? null;
        if (!$adminRoleId || !$picRoleId) {
            $result['errors'][] = 'Admin or PIC role not found. Run seed first.';
            return $result;
        }

        // 3. Get users: operator + pilots + staff (each with role_name)
        $users = $this->_getUsersForOperator($custid);

        foreach ($users as $u) {
            $userCustid = (int) $u['custid'];
            $roleName = $u['role_name'] ?? 'FAA Read-Only';
            $roleId = $roleIds[$roleName] ?? $roleIds['FAA Read-Only'] ?? null;
            if (!$roleId) {
                $result['errors'][] = "Role '{$roleName}' not found for user {$userCustid}, skipping.";
                continue;
            }

            $this->db->replace('rbac_user_roles', [
                'custid' => $custid,
                'user_custid' => $userCustid,
                'role_id' => $roleId,
            ]);

            // Copy role permissions to user_permissions (snapshot at sync)
            $rolePerms = $this->db->where('role_id', $roleId)->get('rbac_role_permissions')->result_array();
            foreach ($rolePerms as $rp) {
                $this->db->replace('rbac_user_permissions', [
                    'custid' => $custid,
                    'user_custid' => $userCustid,
                    'entity_id' => $rp['entity_id'],
                    'level' => $rp['level'],
                ]);
            }
            $result['users_synced']++;
        }

        return $result;
    }

    /**
     * Get users for operator: operator + pilots + staff. Each user has custid and role_name.
     * Staff link: clientinfo.operator = operator custid (set by Add User).
     * Staff role: FAA Read-Only (default).
     */
    private function _getUsersForOperator($custid) {
        $users = [];

        // Operator: accounttype=1 → Admin
        $op = $this->db->select('custid')
            ->from('clientinfo')
            ->where(['custid' => $custid, 'accounttype' => 1])
            ->get()->row_array();
        if (!empty($op)) {
            $users[] = ['custid' => $op['custid'], 'role_name' => 'Admin'];
        }

        // Pilots: accounttype=2 via pilot_info → PIC (Pilot)
        if ($this->db->table_exists('pilot_info')) {
            $pilots = $this->db->select('c.custid')
                ->from('clientinfo c')
                ->join('pilot_info p', 'c.pilotid = p.pilotid')
                ->where(['p.custid' => $custid, 'c.accounttype' => 2])
                ->get()->result_array();
            foreach ($pilots as $p) {
                $users[] = ['custid' => $p['custid'], 'role_name' => 'PIC (Pilot)'];
            }
        }

        // Staff: operator=custid, accounttype=2, pilotid IS NULL → FAA Read-Only
        $staff = $this->db->select('custid')
            ->from('clientinfo')
            ->where(['operator' => $custid, 'accounttype' => 2])
            ->where('pilotid IS NULL')
            ->get()->result_array();
        foreach ($staff as $s) {
            $users[] = ['custid' => $s['custid'], 'role_name' => 'FAA Read-Only'];
        }

        return $users;
    }

    /**
     * Hardcoded entities for permission matrix. Single list — no separate "Authority Map" entities.
     */
    private function _getSeedEntities() {
        return [
            ['key' => 'Admin Settings', 'description' => 'Org, billing, integrations'],
            ['key' => 'User Management', 'description' => 'Create users, reset, roles'],
            ['key' => 'Assign Management Personnel', 'description' => 'Assign DO/CP/PRM/Safety in system'],
            ['key' => 'Aircraft Records', 'description' => 'Add/edit aircraft, documents, limits'],
            ['key' => 'AFTT', 'description' => 'Aircraft time totals; adjustments'],
            ['key' => 'Inspections / Due List', 'description' => 'Create, schedule, close'],
            ['key' => 'eAML', 'description' => 'Logbook entries, discrepancy workflow'],
            ['key' => 'MEL', 'description' => 'Issue/clear, deferrals, tracking'],
            ['key' => 'Aircraft Acceptance for Flight', 'description' => 'Dispatchability decision'],
            ['key' => 'Scheduling', 'description' => 'Create/modify schedule'],
            ['key' => 'Flight Logs', 'description' => 'Create/complete/review/lock'],
            ['key' => 'Pilot Records', 'description' => 'Add/edit pilots, quals, currency'],
            ['key' => 'SMS Safety Reports', 'description' => 'Create, triage, risk assess, close'],
        ];
    }

    /**
     * Hardcoded roles. Admin = main operator (accounttype=1), full permissions.
     */
    private function _getSeedRoles() {
        $names = ['Admin', 'AE', 'DO', 'CP', 'PRM/DoM', 'Safety Mgr', 'Scheduler', 'PIC (Pilot)', 'Contract Mechanic', 'FAA Read-Only'];
        $out = [];
        foreach ($names as $n) {
            $out[] = ['name' => $n];
        }
        return $out;
    }

    /**
     * Hardcoded role-permission matrix (entity key => level).
     * Source: Permission Chart (RBAC Matrix). Single matrix — no separate Authority Map seed.
     */
    private function _getSeedRolePermissions() {
        $allEntities = [
            'Admin Settings', 'User Management', 'Assign Management Personnel', 'Aircraft Records', 'AFTT',
            'Inspections / Due List', 'eAML', 'MEL', 'Aircraft Acceptance for Flight', 'Scheduling',
            'Flight Logs', 'Pilot Records', 'SMS Safety Reports',
        ];
        $adminPerms = [];
        foreach ($allEntities as $e) {
            $adminPerms[$e] = 'ADMIN';
        }
        return [
            'Admin' => $adminPerms,
            'AE' => [
                'Admin Settings' => 'ADMIN', 'User Management' => 'ADMIN', 'Assign Management Personnel' => 'ADMIN',
                'Aircraft Records' => 'MANAGE', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'VIEW',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'VIEW', 'Scheduling' => 'VIEW', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'VIEW', 'SMS Safety Reports' => 'VIEW',
            ],
            'DO' => [
                'Admin Settings' => 'VIEW', 'User Management' => 'VIEW', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'VIEW', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'VIEW',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'APPROVE', 'Scheduling' => 'MANAGE', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'MANAGE', 'SMS Safety Reports' => 'VIEW',
            ],
            'CP' => [
                'Admin Settings' => 'NONE', 'User Management' => 'VIEW', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'VIEW', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'VIEW',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'APPROVE', 'Scheduling' => 'VIEW', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'MANAGE', 'SMS Safety Reports' => 'VIEW',
            ],
            'PRM/DoM' => [
                'Admin Settings' => 'NONE', 'User Management' => 'VIEW', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'MANAGE', 'AFTT' => 'MANAGE', 'Inspections / Due List' => 'MANAGE', 'eAML' => 'MANAGE',
                'MEL' => 'MANAGE', 'Aircraft Acceptance for Flight' => 'APPROVE', 'Scheduling' => 'VIEW', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'VIEW', 'SMS Safety Reports' => 'VIEW',
            ],
            'Safety Mgr' => [
                'Admin Settings' => 'NONE', 'User Management' => 'NONE', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'VIEW', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'VIEW',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'VIEW', 'Scheduling' => 'VIEW', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'VIEW', 'SMS Safety Reports' => 'MANAGE',
            ],
            'Scheduler' => [
                'Admin Settings' => 'NONE', 'User Management' => 'NONE', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'VIEW', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'VIEW',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'VIEW', 'Scheduling' => 'MANAGE', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'VIEW', 'SMS Safety Reports' => 'VIEW',
            ],
            'PIC (Pilot)' => [
                'Admin Settings' => 'NONE', 'User Management' => 'NONE', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'VIEW', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'EDIT',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'APPROVE', 'Scheduling' => 'VIEW', 'Flight Logs' => 'EDIT',
                'Pilot Records' => 'VIEW', 'SMS Safety Reports' => 'EDIT',
            ],
            'Contract Mechanic' => [
                'Admin Settings' => 'NONE', 'User Management' => 'NONE', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'NONE', 'AFTT' => 'NONE', 'Inspections / Due List' => 'NONE', 'eAML' => 'EDIT',
                'MEL' => 'NONE', 'Aircraft Acceptance for Flight' => 'NONE', 'Scheduling' => 'NONE', 'Flight Logs' => 'NONE',
                'Pilot Records' => 'NONE', 'SMS Safety Reports' => 'NONE',
            ],
            'FAA Read-Only' => [
                'Admin Settings' => 'NONE', 'User Management' => 'NONE', 'Assign Management Personnel' => 'NONE',
                'Aircraft Records' => 'VIEW', 'AFTT' => 'VIEW', 'Inspections / Due List' => 'VIEW', 'eAML' => 'VIEW',
                'MEL' => 'VIEW', 'Aircraft Acceptance for Flight' => 'VIEW', 'Scheduling' => 'VIEW', 'Flight Logs' => 'VIEW',
                'Pilot Records' => 'VIEW', 'SMS Safety Reports' => 'VIEW',
            ],
        ];
    }

    /**
     * Get operator info for Management header (custid = operator's custid, accounttype=1).
     *
     * @param int $custid Operator (tenant) ID
     * @return array
     */
    public function getOperatorInfo($custid) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('clientinfo')) {
            return ['name' => '—', 'certificateNo' => 'N/A', 'timezone' => 'America/New_York', 'lastActivity' => '—'];
        }
        $row = $this->db->select('companyname, faa_cert_number, timezone, lastupdated')
            ->from('clientinfo')
            ->where(['custid' => $custid, 'accounttype' => 1])
            ->get()->row_array();
        if (empty($row)) {
            return ['name' => '—', 'certificateNo' => 'N/A', 'timezone' => 'America/New_York', 'lastActivity' => '—'];
        }
        $tz = $row['timezone'] ?? '5';
        $last = $row['lastupdated'] ? date('m/d/Y H:i', strtotime($row['lastupdated'])) : '—';
        return [
            'name' => trim($row['companyname'] ?? '') ?: '—',
            'certificateNo' => trim($row['faa_cert_number'] ?? '') ?: 'N/A',
            'timezone' => 'America/New_York',
            'lastActivity' => $last,
        ];
    }

    /**
     * Get management personnel assignments (AE, DO, CP, PRM, SAFETY) for operator.
     *
     * @param int $custid Operator ID
     * @return array ['AE'=>..., 'DO'=>..., etc]
     */
    public function getAssignments($custid) {
        $custid = (int) $custid;
        $positions = ['AE' => null, 'DO' => null, 'CP' => null, 'PRM' => null, 'SAFETY' => null];
        if ($custid <= 0 || !$this->db->table_exists('rbac_assignments')) {
            return $this->_emptyPositions($positions);
        }
        $rows = $this->db->select('a.position, a.user_custid, a.effective_date, a.base, a.reference_path, a.reason, c.fullname, c.firstname, c.lastname, c.email, c.phone, c.cell')
            ->from('rbac_assignments a')
            ->join('clientinfo c', 'c.custid = a.user_custid', 'left')
            ->where('a.custid', $custid)
            ->get()->result_array();
        $posTitles = [
            'AE' => 'Accountable Executive', 'DO' => 'Director of Operations', 'CP' => 'Chief Pilot',
            'PRM' => 'Director of Maintenance / PRM', 'SAFETY' => 'Safety Manager',
        ];
        $validPositions = ['AE', 'DO', 'CP', 'PRM', 'SAFETY'];

        foreach ($rows as $r) {
            $pos = strtoupper(trim($r['position'] ?? ''));
            if ($pos === 'PRM/DOM') $pos = 'PRM';
            if (!in_array($pos, $validPositions)) {
                // Handle malformed position (e.g. "92915 CP" from bad save) — extract valid key
                $pos = null;
                foreach ($validPositions as $vp) {
                    if (strpos($r['position'], $vp) !== false) {
                        $pos = $vp;
                        break;
                    }
                }
            }

            if ($pos === null || !array_key_exists($pos, $positions)) continue;
            $name = trim($r['fullname'] ?? '') ?: trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''));
            $phone = trim($r['phone'] ?? '') ?: trim($r['cell'] ?? '');
            $positions[$pos] = [
                'name' => $name ?: '—',
                'title' => $posTitles[$pos] ?? $pos,
                'email' => trim($r['email'] ?? '') ?: '—',
                'phone' => $phone ?: '—',
                'base' => trim($r['base'] ?? '') ?: '—',
                'status' => 'Active',
                'effective' => $r['effective_date'] ? date('Y-m-d', strtotime($r['effective_date'])) : '—',
                'effective_display' => $r['effective_date'] ? date('m/d/Y', strtotime($r['effective_date'])) : '—',
                'user_custid' => (int) $r['user_custid'],
                'reason' => trim($r['reason'] ?? '') ?: '',
                'reference_path' => trim($r['reference_path'] ?? '') ?: '',
            ];
        }
        return $this->_emptyPositions($positions);
    }

    private function _emptyPositions($positions) {
        $posTitles = [
            'AE' => 'Accountable Executive', 'DO' => 'Director of Operations', 'CP' => 'Chief Pilot',
            'PRM' => 'Director of Maintenance / PRM', 'SAFETY' => 'Safety Manager',
        ];
        foreach ($positions as $k => $v) {
            if ($v === null) {
                $positions[$k] = [
                    'name' => 'TBD', 'title' => $posTitles[$k] ?? $k, 'email' => '—', 'phone' => '—', 'base' => '—',
                    'status' => 'Unassigned', 'effective' => '—', 'effective_display' => '—', 'user_custid' => null, 'reason' => '', 'reference_path' => '',
                ];
            }
        }
        return $positions;
    }

    /**
     * Level hierarchy for permission comparison. Higher index = higher privilege.
     */
    private static $LEVEL_ORDER = ['NONE' => 0, 'VIEW' => 1, 'EDIT' => 2, 'MANAGE' => 3, 'APPROVE' => 4, 'ADMIN' => 5];

    /**
     * Check if user has at least $min_level for the given entity.
     * Uses rbac_user_permissions. Returns false if tables missing or no permission.
     *
     * @param int $operator_custid Operator (tenant) ID
     * @param int $user_custid User's clientinfo custid
     * @param string $entity_key Entity key (e.g. 'User Management', 'Assign Management Personnel')
     * @param string $min_level Minimum required: VIEW, EDIT, MANAGE, APPROVE, ADMIN
     * @return bool
     */
    public function hasPermission($operator_custid, $user_custid, $entity_key, $min_level) {
        $operator_custid = (int) $operator_custid;
        $user_custid = (int) $user_custid;
        $entity_key = trim($entity_key ?? '');
        $min_level = strtoupper(trim($min_level ?? 'NONE'));
        if ($operator_custid <= 0 || $user_custid <= 0 || $entity_key === '') {
            return false;
        }
        if (!($this->db->table_exists('rbac_user_permissions') && $this->db->table_exists('rbac_entities'))) {
            return false;
        }
        $row = $this->db->select('up.level')
            ->from('rbac_user_permissions up')
            ->join('rbac_entities e', 'e.id = up.entity_id')
            ->where([
                'up.custid' => $operator_custid,
                'up.user_custid' => $user_custid,
                'e.key' => $entity_key,
            ])
            ->get()->row_array();
        if (empty($row)) {
            return false;
        }
        $userLevel = strtoupper(trim($row['level'] ?? 'NONE'));
        if ($userLevel === 'NONE') {
            return false;
        }
        $minIdx = self::$LEVEL_ORDER[$min_level] ?? 0;
        $userIdx = self::$LEVEL_ORDER[$userLevel] ?? 0;
        return $userIdx >= $minIdx;
    }

    /**
     * Get all effective permissions for user (entity_key => level).
     *
     * @param int $operator_custid Operator (tenant) ID
     * @param int $user_custid User's clientinfo custid
     * @return array ['User Management' => 'MANAGE', ...]
     */
    public function getUserPermissions($operator_custid, $user_custid) {
        $operator_custid = (int) $operator_custid;
        $user_custid = (int) $user_custid;
        if ($operator_custid <= 0 || $user_custid <= 0) {
            return [];
        }
        if (!($this->db->table_exists('rbac_user_permissions') && $this->db->table_exists('rbac_entities'))) {
            return [];
        }
        $rows = $this->db->select('e.key, up.level')
            ->from('rbac_user_permissions up')
            ->join('rbac_entities e', 'e.id = up.entity_id')
            ->where(['up.custid' => $operator_custid, 'up.user_custid' => $user_custid])
            ->get()->result_array();
        $out = [];
        foreach ($rows as $r) {
            $out[trim($r['key'])] = strtoupper(trim($r['level'] ?? 'NONE'));
        }
        return $out;
    }

    /**
     * Get current user's RBAC role name for display (e.g. in header).
     *
     * @param int $operator_custid Operator (tenant) ID
     * @param int $user_custid User's clientinfo custid (for pilots use custid2, for operator use custid)
     * @return string|null Role name (Admin, AE, PIC (Pilot), etc.) or null if not found
     */
    public function getUserRoleName($operator_custid, $user_custid) {
        $operator_custid = (int) $operator_custid;
        $user_custid = (int) $user_custid;
        if ($user_custid <= 0 || !$this->db->table_exists('rbac_user_roles')) {
            return null;
        }
        // Try (operator, user) first
        if ($operator_custid > 0) {
            $row = $this->db->select('r.name')
                ->from('rbac_user_roles ur')
                ->join('rbac_roles r', 'r.id = ur.role_id')
                ->where(['ur.custid' => $operator_custid, 'ur.user_custid' => $user_custid])
                ->get()->row_array();
            if (!empty($row['name'])) {
                return trim($row['name']);
            }
        }
        // Fallback: lookup by user_custid only (for staff when operator_custid was wrong)
        $row = $this->db->select('r.name')
            ->from('rbac_user_roles ur')
            ->join('rbac_roles r', 'r.id = ur.role_id')
            ->where('ur.user_custid', $user_custid)
            ->limit(1)
            ->get()->row_array();
        return !empty($row['name']) ? trim($row['name']) : null;
    }

    /**
     * Get single user by ID for operator (for Edit User page).
     *
     * @param int $custid Operator ID
     * @param int $user_custid User custid
     * @return array|null User data or null if not found
     */
    public function getUserById($custid, $user_custid) {
        $users = $this->getUsers($custid);
        foreach ($users as $u) {
            if ((int) $u['id'] === (int) $user_custid) {
                return $u;
            }
        }
        return null;
    }

    /**
     * Get users for operator (from rbac_user_roles + clientinfo + rbac_user_permissions).
     *
     * @param int $custid Operator ID
     * @param bool $activeOnly If true, only return users with clientinfo.active = 1 (for dropdowns, assignments)
     * @return array
     */
    public function getUsers($custid, $activeOnly = false) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('rbac_user_roles')) {
            return [];
        }
        $hasShowInPilotList = $this->db->field_exists('show_in_pilot_list', 'pilot_info');
        $select = 'ur.user_custid, ur.role_id, r.name as role_name, c.fullname, c.firstname, c.lastname, c.email, c.username, c.lastupdated, c.active, c.pilotid';
        if ($hasShowInPilotList) {
            $select .= ', COALESCE(p.show_in_pilot_list, 1) as show_in_pilot_list';
        }
        $this->db->select($select)
            ->from('rbac_user_roles ur')
            ->join('rbac_roles r', 'r.id = ur.role_id')
            ->join('clientinfo c', 'c.custid = ur.user_custid')
            ->join('pilot_info p', 'c.pilotid = p.pilotid', 'left')
            ->where('ur.custid', $custid);
        if ($activeOnly) {
            $this->db->where('c.active', 1);
        }
        $rows = $this->db->get()->result_array();
        $users = [];
        foreach ($rows as $r) {
            $fullName = trim($r['fullname'] ?? '');
            if ($fullName === '') {
                $fullName = trim(($r['firstname'] ?? '') . ' ' . ($r['lastname'] ?? ''));
            }
            $fullName = $fullName ?: '—';
            $up = $this->db->select('e.key, up.level')
                ->from('rbac_user_permissions up')
                ->join('rbac_entities e', 'e.id = up.entity_id')
                ->where(['up.custid' => $custid, 'up.user_custid' => $r['user_custid']])
                ->get()->result_array();
            $perms = [];
            foreach ($up as $p) {
                $perms[$p['key']] = $p['level'];
            }
            $users[] = [
                'id' => (int) $r['user_custid'],
                'firstname' => trim($r['firstname'] ?? '') ?: '',
                'lastname' => trim($r['lastname'] ?? '') ?: '',
                'fullName' => $fullName,
                'username' => trim($r['username'] ?? '') ?: '—',
                'email' => trim($r['email'] ?? '') ?: '—',
                'roleTemplate' => $r['role_name'] ?? '—',
                'status' => ((int) ($r['active'] ?? 1)) ? 'Active' : 'Inactive',
                'lastLoginAt' => null,
                'updatedAt' => $r['lastupdated'] ? date('m/d/Y H:i', strtotime($r['lastupdated'])) : '—',
                'permissions' => $perms,
                'pilotid' => !empty($r['pilotid']) ? (int) $r['pilotid'] : null,
                'showInPilotList' => !empty($r['pilotid']) ? ((int) ($r['show_in_pilot_list'] ?? 1)) : null, // requires migration 007
            ];
        }
        return $users;
    }

    /**
     * Get roles from rbac_roles.
     */
    public function getRoles() {
        if (!$this->db->table_exists('rbac_roles')) {
            return [];
        }
        $rows = $this->db->select('name')->order_by('name')->get('rbac_roles')->result_array();
        return array_column($rows, 'name');
    }

    /**
     * Get modules (entities) from rbac_entities.
     */
    public function getModules() {
        if (!$this->db->table_exists('rbac_entities')) {
            return [];
        }
        $rows = $this->db->select('`key`, description')->order_by('id')->get('rbac_entities')->result_array();
        $out = [];
        foreach ($rows as $r) {
            $out[] = ['key' => $r['key'], 'desc' => $r['description'] ?? ''];
        }
        return $out;
    }

    /**
     * Get role templates: role name => [entity_key => level].
     */
    public function getRoleTemplates() {
        if (!$this->db->table_exists('rbac_role_permissions')) {
            return [];
        }
        $rows = $this->db->select('r.name as role_name, e.key as entity_key, rp.level')
            ->from('rbac_role_permissions rp')
            ->join('rbac_roles r', 'r.id = rp.role_id')
            ->join('rbac_entities e', 'e.id = rp.entity_id')
            ->get()->result_array();
        $out = [];
        foreach ($rows as $r) {
            $role = $r['role_name'];
            if (!isset($out[$role])) $out[$role] = [];
            $out[$role][$r['entity_key']] = $r['level'];
        }
        return $out;
    }

    /**
     * Authority Map — UI presentation. All entities from DB, Key Action = entity key as stored.
     * Columns: all roles from rbac_roles (ordered by id). Levels mapped to ALLOWED/VIEW/NO for display.
     *
     * @return array ['roles' => [role names for headers], 'rows' => [['action' => key, role => level, ...], ...]]
     */
    public function getAuthorityMap() {
        $templates = $this->getRoleTemplates();
        $levelToDisplay = ['APPROVE' => 'ALLOWED', 'MANAGE' => 'ALLOWED', 'EDIT' => 'ALLOWED', 'ADMIN' => 'ALLOWED'];

        // All roles from DB, ordered by id
        $roleCols = [];
        if ($this->db->table_exists('rbac_roles')) {
            $roleRows = $this->db->select('name')->order_by('id')->get('rbac_roles')->result_array();
            foreach ($roleRows as $r) {
                $roleCols[] = $r['name'];
            }
        }

        $entities = $this->getModules();
        if (empty($entities)) {
            return ['roles' => $roleCols, 'rows' => []];
        }

        $rows = [];
        foreach ($entities as $e) {
            $entityKey = $e['key'];
            $row = ['action' => $entityKey];
            foreach ($roleCols as $roleName) {
                $lvl = isset($templates[$roleName][$entityKey]) ? $templates[$roleName][$entityKey] : 'NONE';
                $row[$roleName] = $levelToDisplay[$lvl] ?? ($lvl === 'VIEW' ? 'VIEW' : 'NO');
            }
            $rows[] = $row;
        }
        return ['roles' => $roleCols, 'rows' => $rows];
    }

    /**
     * Get assignment audit for operator.
     *
     * @param int $custid Operator ID
     * @return array
     */
    public function getAudit($custid) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('rbac_assignment_audit')) {
            return [];
        }
        $rows = $this->db->select('a.position, a.prev_user_custid, a.new_user_custid, a.reason, a.reference_path, a.created_at, a.changed_by_custid')
            ->from('rbac_assignment_audit a')
            ->where('a.custid', $custid)
            ->order_by('a.created_at', 'DESC')
            ->limit(100)
            ->get()->result_array();
        $custids = [];
        foreach ($rows as $r) {
            if ($r['prev_user_custid']) $custids[(int) $r['prev_user_custid']] = true;
            if ($r['new_user_custid']) $custids[(int) $r['new_user_custid']] = true;
            if ($r['changed_by_custid']) $custids[(int) $r['changed_by_custid']] = true;
        }
        $names = [];
        if (!empty($custids)) {
            $users = $this->db->select('custid, fullname, firstname, lastname')->from('clientinfo')->where_in('custid', array_keys($custids))->get()->result_array();
            foreach ($users as $u) {
                $n = trim($u['fullname'] ?? '');
                if ($n === '') {
                    $n = trim(($u['firstname'] ?? '') . ' ' . ($u['lastname'] ?? ''));
                }
                $names[(int) $u['custid']] = $n ?: '—';
            }
        }
        $out = [];
        foreach ($rows as $r) {
            $prev = $r['prev_user_custid'] ? ($names[(int) $r['prev_user_custid']] ?? '—') : '—';
            $next = $r['new_user_custid'] ? ($names[(int) $r['new_user_custid']] ?? '—') : '—';
            $by = $r['changed_by_custid'] ? ($names[(int) $r['changed_by_custid']] ?? '—') : '—';
            $out[] = [
                'dt' => date('m/d/Y H:i', strtotime($r['created_at'])),
                'role' => $r['position'],
                'prev' => $prev,
                'next' => $next,
                'by' => $by,
                'reason' => $r['reason'] ?? '—',
                'ref' => $r['reference_path'] ?? '',
            ];
        }
        return $out;
    }

    /**
     * Save or update assignment. Writes to rbac_assignment_audit.
     *
     * @param int $custid Operator ID
     * @param string $position AE, DO, CP, PRM, SAFETY
     * @param int $user_custid Assigned user
     * @param string $reason Required
     * @param string|null $effective_date Y-m-d
     * @param string|null $base
     * @param string|null $reference_path File path or reference text
     * @param int|null $assigned_by_custid Who performed the assignment
     * @return array ['success' => bool, 'message' => string]
     */
    public function saveAssignment($custid, $position, $user_custid, $reason, $effective_date = null, $base = null, $reference_path = null, $assigned_by_custid = null) {
        $custid = (int) $custid;
        $user_custid = (int) $user_custid;
        $position = strtoupper(trim($position));
        $reason = trim($reason ?? '');
        if ($custid <= 0 || $user_custid <= 0 || $reason === '') {
            return ['success' => false, 'message' => 'Invalid custid, user, or reason.'];
        }
        $validPositions = ['AE', 'DO', 'CP', 'PRM', 'SAFETY'];
        if (!in_array($position, $validPositions, true)) {
            return ['success' => false, 'message' => 'Invalid position.'];
        }
        $assignedBy = $assigned_by_custid !== null ? (int) $assigned_by_custid : null;
        $effective = $effective_date ? date('Y-m-d', strtotime($effective_date)) : null;
        $base = trim($base ?? '') ?: null;
        $reference_path = trim($reference_path ?? '') ?: null;

        $existing = $this->db->where(['custid' => $custid, 'position' => $position])->get('rbac_assignments')->row_array();
        $prevUser = $existing ? (int) $existing['user_custid'] : null;

        $data = [
            'custid' => $custid,
            'user_custid' => $user_custid,
            'position' => $position,
            'effective_date' => $effective,
            'base' => $base,
            'reference_path' => $reference_path,
            'reason' => $reason,
            'assigned_by_custid' => $assignedBy,
        ];
        if (!empty($existing)) {
            $this->db->where(['custid' => $custid, 'position' => $position])->update('rbac_assignments', $data);
        } else {
            $this->db->insert('rbac_assignments', $data);
        }

        $this->db->insert('rbac_assignment_audit', [
            'custid' => $custid,
            'position' => $position,
            'prev_user_custid' => $prevUser,
            'new_user_custid' => $user_custid,
            'changed_by_custid' => $assignedBy,
            'reason' => $reason,
            'reference_path' => $reference_path,
        ]);
        return ['success' => true, 'message' => 'Assignment saved.'];
    }

    /**
     * Unassign position. Deletes from rbac_assignments, writes to audit.
     *
     * @param int $custid Operator ID
     * @param string $position AE, DO, CP, SAFETY
     * @param string $reason Required
     * @param int|null $changed_by_custid Who performed the unassign
     * @return array ['success' => bool, 'message' => string]
     */
    public function unassignPosition($custid, $position, $reason, $changed_by_custid = null) {
        $custid = (int) $custid;
        $position = strtoupper(trim($position));
        $reason = trim($reason ?? '');
        if ($custid <= 0 || $reason === '') {
            return ['success' => false, 'message' => 'Invalid custid or reason.'];
        }
        $validPositions = ['AE', 'DO', 'CP', 'PRM', 'SAFETY'];
        if (!in_array($position, $validPositions, true)) {
            return ['success' => false, 'message' => 'Invalid position.'];
        }
        $assignedBy = $changed_by_custid !== null ? (int) $changed_by_custid : null;

        $existing = $this->db->where(['custid' => $custid, 'position' => $position])->get('rbac_assignments')->row_array();
        if (empty($existing)) {
            return ['success' => false, 'message' => 'Position not assigned.'];
        }
        $prevUser = (int) $existing['user_custid'];
        $this->db->where(['custid' => $custid, 'position' => $position])->delete('rbac_assignments');
        $this->db->insert('rbac_assignment_audit', [
            'custid' => $custid,
            'position' => $position,
            'prev_user_custid' => $prevUser,
            'new_user_custid' => null,
            'changed_by_custid' => $assignedBy,
            'reason' => $reason,
            'reference_path' => null,
        ]);
        return ['success' => true, 'message' => 'Position unassigned.'];
    }

    /**
     * Update user: clientinfo (firstname, lastname, password, active) + rbac_user_roles (role) + rbac_user_permissions.
     *
     * @param int $custid Operator ID
     * @param int $user_custid User to update
     * @param array $data firstname, lastname, password (optional), role, status, permissions
     * @return array ['success' => bool, 'message' => string]
     */
    public function updateUser($custid, $user_custid, $data) {
        $custid = (int) $custid;
        $user_custid = (int) $user_custid;
        if ($custid <= 0 || $user_custid <= 0) {
            return ['success' => false, 'message' => 'Invalid custid or user.'];
        }
        $firstname = trim($data['firstname'] ?? '');
        $lastname = trim($data['lastname'] ?? '');
        if ($firstname === '' || $lastname === '') {
            return ['success' => false, 'message' => 'First name and last name are required.'];
        }
        $role = trim($data['role'] ?? '');
        $status = trim($data['status'] ?? 'Active');
        $permissions = $data['permissions'] ?? [];

        // Verify user belongs to operator
        $ur = $this->db->where(['custid' => $custid, 'user_custid' => $user_custid])->get('rbac_user_roles')->row_array();
        if (empty($ur)) {
            return ['success' => false, 'message' => 'User not found in this operator.'];
        }

        // Update clientinfo
        $ci = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'fullname' => trim($firstname . ' ' . $lastname),
            'active' => ($status === 'Active') ? 1 : 0,
            'lastupdated' => date('Y-m-d H:i:s'),
        ];
        if (!empty($data['password'])) {
            $ci['password'] = $data['password'];
        }
        $this->db->where('custid', $user_custid)->update('clientinfo', $ci);

        // Update role
        $roleId = $this->db->select('id')->where('name', $role)->get('rbac_roles')->row_array();
        if (!empty($roleId)) {
            $this->db->where(['custid' => $custid, 'user_custid' => $user_custid])
                ->update('rbac_user_roles', ['role_id' => (int) $roleId['id']]);
        }

        // Update permissions
        $entityIds = [];
        foreach ($this->db->get('rbac_entities')->result_array() as $e) {
            $entityIds[$e['key']] = (int) $e['id'];
        }
        foreach ($entityIds as $key => $eid) {
            $level = isset($permissions[$key]) ? trim($permissions[$key]) : 'NONE';
            $this->db->replace('rbac_user_permissions', [
                'custid' => $custid,
                'user_custid' => $user_custid,
                'entity_id' => $eid,
                'level' => $level,
            ]);
        }

        // Update pilot_info.show_in_pilot_list when user is pilot (requires migration 007)
        if (isset($data['show_in_pilot_list']) && $data['show_in_pilot_list'] !== null) {
            $row = $this->db->select('pilotid')->from('clientinfo')->where('custid', $user_custid)->get()->row_array();
            if (!empty($row['pilotid']) && $this->db->field_exists('show_in_pilot_list', 'pilot_info')) {
                $this->db->where('pilotid', (int) $row['pilotid'])
                    ->update('pilot_info', ['show_in_pilot_list' => (int) $data['show_in_pilot_list'] ? 1 : 0]);
            }
        }
        return ['success' => true, 'message' => 'User updated.'];
    }

    /**
     * Add new user: create clientinfo + add to rbac_user_roles + rbac_user_permissions.
     *
     * @param int $custid Operator ID
     * @param array $data firstname, lastname, email, username, password, role, status
     * @return array ['success' => bool, 'message' => string, 'user_custid' => int|null]
     */
    public function addUser($custid, $data) {
        $custid = (int) $custid;
        if ($custid <= 0) {
            return ['success' => false, 'message' => 'Invalid custid.', 'user_custid' => null];
        }
        $firstname = trim($data['firstname'] ?? '');
        $lastname = trim($data['lastname'] ?? '');
        $email = trim($data['email'] ?? '');
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';
        $role = trim($data['role'] ?? '');
        $status = trim($data['status'] ?? 'Active');
        $pilot_account = !empty($data['pilot_account']);
        $employee_id = trim($data['employee_id'] ?? '');
        $department = trim($data['department'] ?? '');
        if ($firstname === '' || $lastname === '' || $email === '' || $username === '' || $password === '') {
            return ['success' => false, 'message' => 'First name, last name, email, username and password are required.', 'user_custid' => null];
        }
        if (strlen($password) < 4) {
            return ['success' => false, 'message' => 'Password must be at least 4 characters.', 'user_custid' => null];
        }

        $roleId = $this->db->select('id')->where('name', $role)->get('rbac_roles')->row_array();
        if (empty($roleId)) {
            return ['success' => false, 'message' => 'Invalid role.', 'user_custid' => null];
        }

        if ($pilot_account) {
            return $this->_addPilotUser($custid, [
                'firstname' => $firstname,
                'lastname' => $lastname,
                'email' => $email,
                'username' => $username,
                'password' => $password,
                'role_id' => (int) $roleId['id'],
                'status' => $status,
                'employee_id' => $employee_id,
                'department' => $department,
                'show_in_pilot_list' => isset($data['show_in_pilot_list']) ? (int) $data['show_in_pilot_list'] : 1,
            ]);
        }

        // Staff: check email/username unique in clientinfo
        $dup = $this->db->where('LOWER(email)', strtolower($email))->or_where('LOWER(username)', strtolower($username))
            ->get('clientinfo')->row_array();
        if (!empty($dup)) {
            return ['success' => false, 'message' => 'Email or username already exists.', 'user_custid' => null];
        }

        $this->load->model('ClientModel');
        $ciData = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'fullname' => trim($firstname . ' ' . $lastname),
            'email' => $email,
            'username' => $username,
            'password' => $password,
            'accounttype' => 2,
            'operator' => $custid,
            'active' => ($status === 'Active') ? 1 : 0,
            'datecreated' => date('Y-m-d H:i:s'),
        ];
        $user_custid = $this->ClientModel->insert($ciData);
        if (!$user_custid) {
            return ['success' => false, 'message' => 'Failed to create user.', 'user_custid' => null];
        }

        $this->db->replace('rbac_user_roles', [
            'custid' => $custid,
            'user_custid' => (int) $user_custid,
            'role_id' => (int) $roleId['id'],
        ]);

        $rolePerms = $this->db->where('role_id', $roleId['id'])->get('rbac_role_permissions')->result_array();
        foreach ($rolePerms as $rp) {
            $this->db->insert('rbac_user_permissions', [
                'custid' => $custid,
                'user_custid' => (int) $user_custid,
                'entity_id' => (int) $rp['entity_id'],
                'level' => $rp['level'],
            ]);
        }
        return ['success' => true, 'message' => 'User created.', 'user_custid' => (int) $user_custid];
    }

    /**
     * Create pilot user: pilot_info + clientinfo (with pilotid) + RBAC.
     * Pilot Account is create-only; cannot be changed on edit.
     *
     * @param int $custid Operator ID
     * @param array $data firstname, lastname, email, username, password, role_id, status, employee_id, department
     * @return array
     */
    private function _addPilotUser($custid, $data) {
        $this->load->model('PilotModel');
        $this->load->model('ClientModel');

        $email = trim($data['email']);
        $username = trim($data['username']);

        // Check email unique in pilot_info for this operator
        $echeck = $this->PilotModel->getPilotByClause([
            'email' => $email,
            'pilotcode!=' => '',
            'custid' => $custid,
        ]);
        if ($echeck !== null) {
            return ['success' => false, 'message' => 'This email is already registered as a pilot.', 'user_custid' => null];
        }
        $ucheck = $this->ClientModel->getByClause(['username' => $username]);
        if (!empty($ucheck)) {
            return ['success' => false, 'message' => 'Username is already registered.', 'user_custid' => null];
        }

        $date = date('Y-m-d H:i:s');
        $pcode = $this->PilotModel->generatePilotCode($custid);
        $mid = $this->PilotModel->getMaxID($custid);
        $ids = $mid == -1 ? 11 : ($mid + 1);

        $piData = [
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'custid' => $custid,
            'pilotcode' => $pcode,
            'email' => $email,
            'ids' => $ids,
            'employee_id' => $data['employee_id'] ?? '',
            'dep' => $data['department'] ?? '',
            'flighttimelimittype' => 1,
            'datecreated' => $date,
        ];
        if ($this->db->field_exists('show_in_pilot_list', 'pilot_info')) {
            $piData['show_in_pilot_list'] = (!isset($data['show_in_pilot_list']) || (int) $data['show_in_pilot_list']) ? 1 : 0;
        }
        $pid = $this->PilotModel->insertPilot($piData);
        if (!$pid) {
            return ['success' => false, 'message' => 'Failed to create pilot record.', 'user_custid' => null];
        }

        $ciData = [
            'companyname' => '',
            'firstname' => $data['firstname'],
            'lastname' => $data['lastname'],
            'lastupdated' => $date,
            'active' => ($data['status'] === 'Active') ? 1 : 0,
            'username' => $username,
            'pilotid' => $pid,
            'operatoridd' => (string) $custid,
            'password' => $data['password'],
            'datecreated' => $date,
            'haslogo' => 0,
            'timezone' => '',
            'email' => $email,
            'accounttype' => 2,
            'plan' => '',
        ];
        $user_custid = $this->ClientModel->insert($ciData);
        if (!$user_custid) {
            return ['success' => false, 'message' => 'Failed to create user.', 'user_custid' => null];
        }

        $this->PilotModel->InsertPredefinedFLimit($pid, 1);

        $this->db->replace('rbac_user_roles', [
            'custid' => $custid,
            'user_custid' => (int) $user_custid,
            'role_id' => (int) $data['role_id'],
        ]);
        $rolePerms = $this->db->where('role_id', $data['role_id'])->get('rbac_role_permissions')->result_array();
        foreach ($rolePerms as $rp) {
            $this->db->insert('rbac_user_permissions', [
                'custid' => $custid,
                'user_custid' => (int) $user_custid,
                'entity_id' => (int) $rp['entity_id'],
                'level' => $rp['level'],
            ]);
        }
        return ['success' => true, 'message' => 'Pilot created.', 'user_custid' => (int) $user_custid];
    }

    /**
     * Set user active status (activate/deactivate).
     *
     * @param int $custid Operator ID
     * @param int $user_custid User to update
     * @param int $active 1 = Active, 0 = Inactive
     * @return array ['success' => bool, 'message' => string]
     */
    public function setUserStatus($custid, $user_custid, $active) {
        $custid = (int) $custid;
        $user_custid = (int) $user_custid;
        $active = (int) $active ? 1 : 0;
        if ($custid <= 0 || $user_custid <= 0) {
            return ['success' => false, 'message' => 'Invalid custid or user.'];
        }
        $ur = $this->db->where(['custid' => $custid, 'user_custid' => $user_custid])->get('rbac_user_roles')->row_array();
        if (empty($ur)) {
            return ['success' => false, 'message' => 'User not found in this operator.'];
        }
        $this->db->where('custid', $user_custid)->update('clientinfo', [
            'active' => $active,
            'lastupdated' => date('Y-m-d H:i:s'),
        ]);
        return ['success' => true, 'message' => $active ? 'User activated.' : 'User deactivated.'];
    }
}
