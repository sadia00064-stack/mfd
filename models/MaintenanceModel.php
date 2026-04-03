<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * MaintenanceModel — aircraft list with maintenance status for new maintenance system
 * Joins pilot_aircraft with maintenance_aircraft_baseline and inspection counts
 */
class MaintenanceModel extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    /**
     * Check if operator needs to run initial sync (baseline + inspections).
     * Uses maintenance_settings.last_synced_at. NULL = sync required.
     *
     * @param int $custid Tenant ID
     * @return bool True if sync required (last_synced_at is null)
     */
    public function needsSync($custid) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('maintenance_settings')) {
            return true; // No table or invalid custid: require sync
        }
        $row = $this->db->select('last_synced_at')->where('custid', $custid)->get('maintenance_settings')->row_array();
        return empty($row) || $row['last_synced_at'] === null;
    }

    /**
     * Mark operator as synced. Creates row if missing.
     *
     * @param int $custid Tenant ID
     */
    public function setSynced($custid) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('maintenance_settings')) {
            return;
        }
        $exists = $this->db->where('custid', $custid)->get('maintenance_settings')->row_array();
        $now = date('Y-m-d H:i:s');
        if (empty($exists)) {
            $this->db->insert('maintenance_settings', [
                'custid' => $custid,
                'last_synced_at' => $now,
            ]);
        } else {
            $this->db->where('custid', $custid)->update('maintenance_settings', ['last_synced_at' => $now]);
        }
    }

    /**
     * Get aircraft list with maintenance status for PRM Aircraft List page
     * Returns aircraft from pilot_aircraft with optional maintenance_* data
     *
     * @param int $custid Tenant (operator) ID
     * @return array List of aircraft with maintenance fields
     */
    public function getAircraftListWithMaintenance($custid) {
        $custid = (int) $custid;
        if ($custid <= 0) {
            return [];
        }

        // Check if maintenance tables exist (migration may not be run yet)
        if (!$this->db->table_exists('maintenance_aircraft_baseline')) {
            return $this->_getAircraftListFallback($custid);
        }

        $sql = "
            SELECT
                pa.id,
                pa.aircrafttailnumber,
                pa.aircraft_type,
                mab.current_aftt_hours,
                mab.maintenance_time_basis,
                (SELECT COUNT(*) FROM maintenance_inspections mi
                 WHERE mi.aircraft_id = pa.id AND mi.is_active = 1) AS inspection_count
            FROM pilot_aircraft pa
            LEFT JOIN maintenance_aircraft_baseline mab ON mab.aircraft_id = pa.id
            WHERE pa.custid = ? AND pa.active = 1 AND pa.isarchived = 0
            ORDER BY pa.aircrafttailnumber ASC
        ";
        $query = $this->db->query($sql, [$custid]);
        $rows = $query->result_array();

        // Add critical_status for each aircraft (worst inspection status)
        foreach ($rows as &$row) {
            $row['critical_status'] = $this->_getCriticalStatus($row['id']);
        }

        return $rows;
    }

    /**
     * Fallback when maintenance tables don't exist — return aircraft only
     */
    private function _getAircraftListFallback($custid) {
        $this->db->select('id, aircrafttailnumber, aircraft_type');
        $this->db->from('pilot_aircraft');
        $this->db->where(['custid' => $custid, 'active' => 1, 'isarchived' => 0]);
        $this->db->order_by('aircrafttailnumber', 'ASC');
        $query = $this->db->get();
        $rows = $query->result_array();

        foreach ($rows as &$row) {
            $row['current_aftt_hours'] = null;
            $row['maintenance_time_basis'] = null;
            $row['inspection_count'] = 0;
            $row['critical_status'] = null;
        }
        return $rows;
    }

    /**
     * Get worst inspection status for aircraft (DUE > DUE_SOON > OK)
     * Returns: 'DUE', 'DUE_SOON', 'OK', or null if no inspections
     */
    private function _getCriticalStatus($aircraft_id) {
        $custid = (int)($this->db->select('custid')->from('pilot_aircraft')->where('id', $aircraft_id)->get()->row_array()['custid'] ?? 0);
        if ($custid <= 0) {
            return null;
        }
        $inspections = $this->getInspectionsByCustid($custid, $aircraft_id);
        if (empty($inspections)) {
            return null;
        }
        $worst = 'OK';
        foreach ($inspections as $i) {
            $s = $i['status'] ?? null;
            if ($s === 'DUE') return 'DUE';
            if ($s === 'DUE_SOON') $worst = 'DUE_SOON';
        }
        return $worst;
    }

    /**
     * Get AFTT history for aircraft. Verifies aircraft belongs to custid.
     *
     * @param int $aircraft_id pilot_aircraft.id
     * @param int $custid Tenant ID
     * @return array|null History rows or null if aircraft not found / not owned
     */
    public function getAfttHistoryByAircraft($aircraft_id, $custid) {
        $aircraft_id = (int) $aircraft_id;
        $custid = (int) $custid;
        if ($aircraft_id <= 0 || $custid <= 0) {
            return null;
        }

        $ac = $this->db->select('id, aircrafttailnumber')->from('pilot_aircraft')
            ->where(['id' => $aircraft_id, 'custid' => $custid])->get()->row_array();
        if (empty($ac)) {
            return null;
        }

        if (!$this->db->table_exists('maintenance_aftt_history')) {
            return [];
        }

        $this->db->select('id, change_type, change_hours, aftt_after, reference, source_leg_id, source_adjustment_id, created_at');
        $this->db->from('maintenance_aftt_history');
        $this->db->where(['aircraft_id' => $aircraft_id, 'custid' => $custid]);
        $this->db->order_by('created_at', 'DESC');
        $rows = $this->db->get()->result_array();

        return ['aircraft' => $ac, 'history' => $rows];
    }

    /**
     * Sync maintenance_aircraft_baseline from pilot_aircraft for aircraft without baseline.
     * Uses startmaintenence as baseline_aftt_hours (actual TT from old system).
     *
     * @param int $custid Tenant (operator) ID
     * @return array ['created' => int, 'skipped' => int, 'errors' => array]
     */
    public function syncBaselineFromPilotAircraft($custid) {
        $custid = (int) $custid;
        $result = ['created' => 0, 'skipped' => 0, 'errors' => []];

        if ($custid <= 0) {
            $result['errors'][] = 'Invalid custid';
            return $result;
        }

        if (!$this->db->table_exists('maintenance_aircraft_baseline')) {
            $result['errors'][] = 'maintenance_aircraft_baseline table does not exist';
            return $result;
        }

        // Aircraft without baseline: pilot_aircraft LEFT JOIN maintenance_aircraft_baseline WHERE mab.id IS NULL
        $sql = "
            SELECT pa.id, pa.custid, pa.aircrafttailnumber, pa.startmaintenence, pa.trackmaintenancetime
            FROM pilot_aircraft pa
            LEFT JOIN maintenance_aircraft_baseline mab ON mab.aircraft_id = pa.id
            WHERE pa.custid = ? AND pa.active = 1 AND pa.isarchived = 0 AND mab.id IS NULL
        ";
        $query = $this->db->query($sql, [$custid]);
        $aircraft = $query->result_array();

        foreach ($aircraft as $ac) {
            $track = trim((string)($ac['trackmaintenancetime'] ?? ''));
            $trackLower = strtolower($track);

            // baseline_aftt_hours = startmaintenence (varchar -> decimal)
            $baselineHours = (float)($ac['startmaintenence'] ?? 0);

            // maintenance_time_basis: DO_NOT_TRACK, AIR, or BLOCK
            if ($trackLower === 'do not track') {
                $basis = 'DO_NOT_TRACK';
            } elseif (in_array($trackLower, ['hobbs meter', 'off/on time', 'track by meter'], true)) {
                $basis = 'AIR';
            } else {
                $basis = 'BLOCK';
            }

            $baselineAsOf = gmdate('Y-m-d H:i:s');

            $data = [
                'aircraft_id' => (int) $ac['id'],
                'custid' => (int) $ac['custid'],
                'baseline_aftt_hours' => round($baselineHours, 1),
                'baseline_asof_utc' => $baselineAsOf,
                'maintenance_time_basis' => $basis,
                'current_aftt_hours' => round($baselineHours, 1),
            ];

            $ok = $this->db->insert('maintenance_aircraft_baseline', $data);
            if ($ok && $this->db->affected_rows() > 0) {
                $result['created']++;
            } elseif (!$ok) {
                $err = $this->db->error();
                $result['errors'][] = ($ac['aircrafttailnumber'] ?? $ac['id']) . ': ' . ($err['message'] ?? 'Insert failed');
            }
        }

        return $result;
    }

    /**
     * Update new maintenance system when a flight leg is added (mirrors pilot_aircraft.startmaintenence update).
     * Updates maintenance_aircraft_baseline.current_aftt_hours and inserts maintenance_aftt_history.
     * Does NOT touch old system. Fails silently if maintenance tables missing or no baseline.
     *
     * @param int $aircraft_id pilot_aircraft.id
     * @param int $custid Tenant ID
     * @param float|string $new_aftt_hours New TT (e.g. hobEnd from form)
     * @param string|null $reference Display ref, e.g. "KAPA-KDEN" or "Flight log"
     * @param int|null $source_leg_id pilot_legs.id when available (null for flight_legs)
     */
    public function updateMaintenanceAfttFromFlight($aircraft_id, $custid, $new_aftt_hours, $reference = null, $source_leg_id = null) {
        try {
            $aircraft_id = (int) $aircraft_id;
            $custid = (int) $custid;
            $new_aftt_hours = round((float) $new_aftt_hours, 1);

            if ($aircraft_id <= 0 || $custid <= 0) {
                return;
            }

            if (!$this->db->table_exists('maintenance_aircraft_baseline') || !$this->db->table_exists('maintenance_aftt_history')) {
                return;
            }

            $baseline = $this->db->where('aircraft_id', $aircraft_id)->get('maintenance_aircraft_baseline')->row_array();
            if (empty($baseline)) {
                return;
            }

            $current_before = (float)($baseline['current_aftt_hours'] ?? 0);
            $change_hours = round($new_aftt_hours - $current_before, 1);

            $this->db->where('aircraft_id', $aircraft_id);
            $this->db->update('maintenance_aircraft_baseline', ['current_aftt_hours' => $new_aftt_hours]);

            $hist = [
                'aircraft_id' => $aircraft_id,
                'custid' => $custid,
                'change_type' => 'FLIGHT',
                'change_hours' => $change_hours,
                'aftt_after' => $new_aftt_hours,
                'reference' => $reference ? substr($reference, 0, 255) : null,
                'source_leg_id' => $source_leg_id,
            ];
            $this->db->insert('maintenance_aftt_history', $hist);
        } catch (Exception $e) {
            log_message('error', 'MaintenanceModel::updateMaintenanceAfttFromFlight: ' . $e->getMessage());
        }
    }

    /**
     * Save AFTT correction (PRM). Inserts adjustment, updates baseline, inserts history.
     * Also syncs to old system (aircraft_tt_corrections, pilot_aircraft.startmaintenence).
     *
     * @param int $aircraft_id pilot_aircraft.id
     * @param int $custid Tenant ID
     * @param float $adjustment_hours Can be negative
     * @param string $reason Required, min 10 chars
     * @param string|null $reference Optional
     * @param int|null $created_by_user_id
     * @param string|null $created_by_username For old system audit
     * @return array ['success' => bool, 'message' => string]
     */
    public function saveAfttCorrection($aircraft_id, $custid, $adjustment_hours, $reason, $reference = null, $created_by_user_id = null, $created_by_username = null) {
        $aircraft_id = (int) $aircraft_id;
        $custid = (int) $custid;
        $adjustment_hours = round((float) $adjustment_hours, 1);
        $reason = trim((string) $reason);
        $reference = $reference ? substr(trim($reference), 0, 255) : null;

        if ($aircraft_id <= 0 || $custid <= 0) {
            return ['success' => false, 'message' => 'Invalid aircraft or session'];
        }
        if (strlen($reason) < 10) {
            return ['success' => false, 'message' => 'Reason must be at least 10 characters'];
        }
        if (abs($adjustment_hours) < 0.01) {
            return ['success' => false, 'message' => 'Adjustment must be non-zero'];
        }

        if (!$this->db->table_exists('maintenance_aircraft_baseline') || !$this->db->table_exists('maintenance_aftt_adjustments') || !$this->db->table_exists('maintenance_aftt_history')) {
            return ['success' => false, 'message' => 'Maintenance tables not available'];
        }

        $ac = $this->db->select('id')->from('pilot_aircraft')->where(['id' => $aircraft_id, 'custid' => $custid])->get()->row_array();
        if (empty($ac)) {
            return ['success' => false, 'message' => 'Aircraft not found or access denied'];
        }

        $baseline = $this->db->where('aircraft_id', $aircraft_id)->get('maintenance_aircraft_baseline')->row_array();
        if (empty($baseline)) {
            return ['success' => false, 'message' => 'No AFTT baseline for this aircraft. Run Sync Baseline first.'];
        }

        $current_before = (float)($baseline['current_aftt_hours'] ?? 0);
        $computed_after = round($current_before + $adjustment_hours, 1);
        if ($computed_after < 0) {
            return ['success' => false, 'message' => 'Resulting AFTT cannot be negative'];
        }

        $adj = [
            'aircraft_id' => $aircraft_id,
            'custid' => $custid,
            'adjustment_hours' => $adjustment_hours,
            'reason' => $reason,
            'reference' => $reference,
            'current_aftt_before' => $current_before,
            'computed_aftt_after' => $computed_after,
            'created_by_user_id' => $created_by_user_id,
        ];
        if (!$this->db->insert('maintenance_aftt_adjustments', $adj)) {
            return ['success' => false, 'message' => 'Failed to save correction'];
        }
        $adj_id = (int) $this->db->insert_id();

        $this->db->where('aircraft_id', $aircraft_id)->update('maintenance_aircraft_baseline', ['current_aftt_hours' => $computed_after]);

        $hist = [
            'aircraft_id' => $aircraft_id,
            'custid' => $custid,
            'change_type' => 'CORRECTION',
            'change_hours' => $adjustment_hours,
            'aftt_after' => $computed_after,
            'reference' => 'Correction: ' . substr($reason, 0, 200),
            'source_adjustment_id' => $adj_id,
            'created_by_user_id' => $created_by_user_id,
        ];
        $this->db->insert('maintenance_aftt_history', $hist);

        // Sync to old system (aircraft_tt_corrections, pilot_aircraft.startmaintenence)
        $this->_syncCorrectionToOldSystem($aircraft_id, $current_before, $computed_after, $reason, $reference, $created_by_user_id, $created_by_username);

        return ['success' => true, 'message' => 'Correction saved'];
    }

    /**
     * Sync correction to old system: aircraft_tt_corrections + pilot_aircraft.startmaintenence.
     */
    private function _syncCorrectionToOldSystem($aircraft_id, $old_tt, $new_tt, $reason, $notes, $created_by_user_id, $created_by_username = null) {
        if (!$this->db->table_exists('aircraft_tt_corrections')) {
            return;
        }
        try {
            $data = [
                'aircraft_id' => $aircraft_id,
                'old_tt' => round($old_tt, 1),
                'new_tt' => round($new_tt, 1),
                'correction_date' => date('Y-m-d'),
                'reason' => $reason,
                'notes' => $notes,
                'created_by_user_id' => $created_by_user_id ?: 0,
                'created_by_username' => $created_by_username ? substr($created_by_username, 0, 100) : null,
            ];
            $this->db->insert('aircraft_tt_corrections', $data);
            $this->db->where('id', $aircraft_id)->update('pilot_aircraft', ['startmaintenence' => number_format($new_tt, 1, '.', '')]);
        } catch (Exception $e) {
            log_message('error', 'MaintenanceModel::_syncCorrectionToOldSystem: ' . $e->getMessage());
        }
    }

    /**
     * Sync correction from old system to new (called by Aircraft controller after SaveTTCorrection).
     *
     * @param int $aircraft_id
     * @param float $old_tt
     * @param float $new_tt
     * @param string $reason
     * @param string|null $notes
     * @param int|null $created_by_user_id
     * @return bool Success
     */
    public function syncCorrectionToNewSystem($aircraft_id, $old_tt, $new_tt, $reason, $notes = null, $created_by_user_id = null) {
        $aircraft_id = (int) $aircraft_id;
        $old_tt = round((float) $old_tt, 1);
        $new_tt = round((float) $new_tt, 1);
        $adjustment_hours = $new_tt - $old_tt;

        if ($aircraft_id <= 0 || abs($adjustment_hours) < 0.01) {
            return false;
        }
        if (!$this->db->table_exists('maintenance_aircraft_baseline') || !$this->db->table_exists('maintenance_aftt_adjustments') || !$this->db->table_exists('maintenance_aftt_history')) {
            return false;
        }

        $ac = $this->db->select('id, custid')->from('pilot_aircraft')->where('id', $aircraft_id)->get()->row_array();
        if (empty($ac)) {
            return false;
        }
        $custid = (int) $ac['custid'];

        $baseline = $this->db->where('aircraft_id', $aircraft_id)->get('maintenance_aircraft_baseline')->row_array();
        if (empty($baseline)) {
            return false; // No baseline — user must run Sync Baseline first
        }

        try {
            $adj = [
                'aircraft_id' => $aircraft_id,
                'custid' => $custid,
                'adjustment_hours' => $adjustment_hours,
                'reason' => $reason,
                'reference' => $notes,
                'current_aftt_before' => $old_tt,
                'computed_aftt_after' => $new_tt,
                'created_by_user_id' => $created_by_user_id,
            ];
            $this->db->insert('maintenance_aftt_adjustments', $adj);
            $adj_id = (int) $this->db->insert_id();

            $this->db->where('aircraft_id', $aircraft_id)->update('maintenance_aircraft_baseline', ['current_aftt_hours' => $new_tt]);

            $hist = [
                'aircraft_id' => $aircraft_id,
                'custid' => $custid,
                'change_type' => 'CORRECTION',
                'change_hours' => $adjustment_hours,
                'aftt_after' => $new_tt,
                'reference' => 'Correction (from old system): ' . substr($reason, 0, 200),
                'source_adjustment_id' => $adj_id,
                'created_by_user_id' => $created_by_user_id,
            ];
            $this->db->insert('maintenance_aftt_history', $hist);
            return true;
        } catch (Exception $e) {
            log_message('error', 'MaintenanceModel::syncCorrectionToNewSystem: ' . $e->getMessage());
            return false;
        }
    }

    // -------------------------------------------------------------------------
    // Inspections (maintenance_inspections)
    // -------------------------------------------------------------------------

    /**
     * Predefined inspection types for dropdown (same as AircraftModel::getInspectionType_Drp).
     * User can also add custom via "Custom..." option.
     *
     * @return array [['value' => 'Annual Inspection', 'label' => 'Annual Inspection'], ...]
     */
    public function getInspectionTypes() {
        $types = [
            'Annual Inspection',
            '100 Hour Inspection',
            'Avionics Inspection',
            'ELT Battery',
            'Left Engine',
            'Right Engine',
            'Left Propeller',
            'Right Propeller',
            'Left Governor',
            'Right Governor',
            'Transponder #1',
            'Transponder #2',
            'Altimeter (left) & Encoder Check',
            'Altimeter (right) & Encoder',
            'Altimeter (supplemental)',
            'Pitot Static System',
            'Air Data Computer',
            'Fire Extinguisher (front) Refill or Re-inspection',
            'Fire Extinguisher (rear) Refill or Re-inspection',
            'Life Vests',
            'Life Rafts',
            'First Aid Kits',
            'Reweighing',
            'VOR Checks',
        ];
        $out = [];
        foreach ($types as $t) {
            $out[] = ['value' => $t, 'label' => $t];
        }
        return $out;
    }

    /**
     * Get inspections for custid, optionally filtered by aircraft.
     * Joins pilot_aircraft for tail number, adds computed next_due, remaining, status.
     *
     * @param int $custid Tenant ID
     * @param int|null $aircraft_id Filter by aircraft (null = all)
     * @return array List of inspections with computed fields
     */
    public function getInspectionsByCustid($custid, $aircraft_id = null) {
        $custid = (int) $custid;
        if ($custid <= 0 || !$this->db->table_exists('maintenance_inspections')) {
            return [];
        }

        $this->db->select('mi.*, pa.aircrafttailnumber');
        $this->db->from('maintenance_inspections mi');
        $this->db->join('pilot_aircraft pa', 'pa.id = mi.aircraft_id');
        $this->db->where(['mi.custid' => $custid, 'mi.is_active' => 1]);
        if ($aircraft_id !== null && $aircraft_id > 0) {
            $this->db->where('mi.aircraft_id', (int) $aircraft_id);
        }
        $this->db->order_by('pa.aircrafttailnumber ASC, mi.name ASC');
        $rows = $this->db->get()->result_array();

        return $this->_enrichInspectionsWithComputed($rows, $custid);
    }

    /**
     * Get maintenance status for Trip Check modal (new system).
     * Returns failed inspections (DUE/DUE_SOON) for the given aircraft.
     *
     * @param int $aircraft_id pilot_aircraft.id
     * @param int $custid Tenant ID
     * @return array ['ok' => bool, 'has_block' => bool, 'insight' => string, 'failed' => array]
     */
    public function getTripCheckMaintenance($aircraft_id, $custid) {
        $aircraft_id = (int) $aircraft_id;
        $custid = (int) $custid;
        $result = ['ok' => true, 'has_block' => false, 'insight' => '—', 'failed' => [], 'exists' => false];

        if ($aircraft_id <= 0 || $custid <= 0 || !$this->db->table_exists('maintenance_inspections')) {
            return $result;
        }

        $inspections = $this->getInspectionsByCustid($custid, $aircraft_id);
        $result['exists'] = !empty($inspections);
        $failed = [];
        foreach ($inspections as $i) {
            $status = $i['status'] ?? null;
            if ($status === 'DUE' || $status === 'DUE_SOON') {
                $failed[] = $i;
            }
        }

        if (empty($failed)) {
            return $result;
        }

        $result['ok'] = false;
        $parts = [];
        foreach ($failed as $f) {
            $name = $f['name'] ?? 'Inspection';
            $status = $f['status'] ?? 'DUE';
            $next = $f['next_due_display'] ?? '—';
            $parts[] = $name . ' (' . $status . ', next: ' . $next . ')';
            if (($f['scheduling_impact'] ?? '') === 'BLOCK') {
                $result['has_block'] = true;
            }
        }
        $result['insight'] = implode('; ', array_slice($parts, 0, 3));
        if (count($parts) > 3) {
            $result['insight'] .= ' (+' . (count($parts) - 3) . ' more)';
        }
        $result['failed'] = $failed;

        return $result;
    }

    /**
     * Get overdue and due-soon inspections by aircraft tail number.
     * Convenient for external callers (e.g. Trip Check, EFB, other modules).
     *
     * @param string $tail pilot_aircraft.aircrafttailnumber (e.g. "N12345")
     * @param int $custid Tenant ID
     * @return array ['aircraft' => array|null, 'overdue' => array, 'due_soon' => array, 'ok' => bool, 'has_block' => bool]
     *   - aircraft: {id, aircrafttailnumber} or null if not found
     *   - overdue: inspections with status DUE
     *   - due_soon: inspections with status DUE_SOON
     *   - ok: true if no overdue/due_soon
     *   - has_block: true if any failed inspection has scheduling_impact=BLOCK
     */
    public function getOverdueInspectionsByTail($tail, $custid) {
        $custid = (int) $custid;
        $tail = trim((string) $tail);
        $result = [
            'aircraft' => null,
            'overdue' => [],
            'due_soon' => [],
            'ok' => true,
            'has_block' => false,
        ];

        if ($custid <= 0 || $tail === '') {
            return $result;
        }

        $ac = $this->db->select('id, aircrafttailnumber')
            ->from('pilot_aircraft')
            ->where(['custid' => $custid, 'aircrafttailnumber' => $tail, 'active' => 1, 'isarchived' => 0])
            ->get()->row_array();

        if (empty($ac)) {
            return $result;
        }

        $result['aircraft'] = [
            'id' => (int) $ac['id'],
            'aircrafttailnumber' => $ac['aircrafttailnumber'],
        ];

        $inspections = $this->getInspectionsByCustid($custid, (int) $ac['id']);
        foreach ($inspections as $i) {
            $status = $i['status'] ?? null;
            if ($status === 'DUE') {
                $result['overdue'][] = $i;
            } elseif ($status === 'DUE_SOON') {
                $result['due_soon'][] = $i;
            }
            if (in_array($status, ['DUE', 'DUE_SOON'], true) && ($i['scheduling_impact'] ?? '') === 'BLOCK') {
                $result['has_block'] = true;
            }
        }

        $result['ok'] = empty($result['overdue']) && empty($result['due_soon']);

        return $result;
    }

    /**
     * Get single inspection by ID. Verifies custid ownership.
     *
     * @param int $id maintenance_inspections.id
     * @param int $custid Tenant ID
     * @return array|null Inspection row or null
     */
    public function getInspectionById($id, $custid) {
        $id = (int) $id;
        $custid = (int) $custid;
        if ($id <= 0 || $custid <= 0 || !$this->db->table_exists('maintenance_inspections')) {
            return null;
        }

        $row = $this->db->select('mi.*, pa.aircrafttailnumber')
            ->from('maintenance_inspections mi')
            ->join('pilot_aircraft pa', 'pa.id = mi.aircraft_id')
            ->where(['mi.id' => $id, 'mi.custid' => $custid])
            ->get()->row_array();

        if (empty($row)) {
            return null;
        }

        $enriched = $this->_enrichInspectionsWithComputed([$row], $custid);
        return $enriched[0] ?? $row;
    }

    /**
     * Save inspection (insert or update). Validates required fields.
     *
     * @param array $data Keys: id (for update), aircraft_id, custid, name, reference_notes,
     *   due_type, interval_hours, interval_value, interval_unit, last_completed_aftt,
     *   last_completed_date, scheduling_impact
     * @return array ['success' => bool, 'id' => int, 'message' => string]
     */
    public function saveInspection($data) {
        $result = ['success' => false, 'id' => 0, 'message' => ''];

        if (!$this->db->table_exists('maintenance_inspections')) {
            $result['message'] = 'maintenance_inspections table does not exist';
            return $result;
        }

        $aircraft_id = (int)($data['aircraft_id'] ?? 0);
        $custid = (int)($data['custid'] ?? 0);
        $name = trim((string)($data['name'] ?? ''));
        $due_type = $data['due_type'] ?? '';

        if ($aircraft_id <= 0 || $custid <= 0) {
            $result['message'] = 'Aircraft and custid required';
            return $result;
        }
        if ($name === '') {
            $result['message'] = 'Inspection name required';
            return $result;
        }
        if (!in_array($due_type, ['HOURS_AFTT', 'CALENDAR_DATE'], true)) {
            $result['message'] = 'Invalid due_type';
            return $result;
        }

        // Verify aircraft belongs to custid
        $ac = $this->db->select('id')->from('pilot_aircraft')
            ->where(['id' => $aircraft_id, 'custid' => $custid])->get()->row_array();
        if (empty($ac)) {
            $result['message'] = 'Aircraft not found or access denied';
            return $result;
        }

        $save = [
            'aircraft_id' => $aircraft_id,
            'custid' => $custid,
            'name' => substr($name, 0, 255),
            'reference_notes' => isset($data['reference_notes']) ? substr(trim($data['reference_notes']), 0, 255) : null,
            'due_type' => $due_type,
            'interval_hours' => $due_type === 'HOURS_AFTT' ? $this->_toDecimal($data['interval_hours'] ?? null) : null,
            'interval_value' => $due_type === 'CALENDAR_DATE' ? (int)($data['interval_value'] ?? 0) : null,
            'interval_unit' => $due_type === 'CALENDAR_DATE' ? ($data['interval_unit'] ?? 'MONTHS') : null,
            'last_completed_aftt' => $due_type === 'HOURS_AFTT' ? $this->_toDecimal($data['last_completed_aftt'] ?? null) : null,
            'last_completed_date' => $due_type === 'CALENDAR_DATE' ? ($data['last_completed_date'] ?? null) : null,
            'scheduling_impact' => in_array($data['scheduling_impact'] ?? '', ['BLOCK', 'WARN_ONLY'], true) ? $data['scheduling_impact'] : 'BLOCK',
            'is_active' => 1,
        ];

        $id = (int)($data['id'] ?? 0);
        if ($id > 0) {
            $existing = $this->db->where(['id' => $id, 'custid' => $custid])->get('maintenance_inspections')->row_array();
            if (empty($existing)) {
                $result['message'] = 'Inspection not found or access denied';
                return $result;
            }
            $this->db->where('id', $id)->update('maintenance_inspections', $save);
            $result['id'] = $id;
            $result['success'] = true;
        } else {
            $this->db->insert('maintenance_inspections', $save);
            $result['id'] = (int) $this->db->insert_id();
            $result['success'] = $result['id'] > 0;
        }

        return $result;
    }

    /**
     * Soft-delete inspection (set is_active = 0). Verifies custid.
     *
     * @param int $id maintenance_inspections.id
     * @param int $custid Tenant ID
     * @return bool
     */
    public function deleteInspection($id, $custid) {
        $id = (int) $id;
        $custid = (int) $custid;
        if ($id <= 0 || $custid <= 0 || !$this->db->table_exists('maintenance_inspections')) {
            return false;
        }
        return $this->db->where(['id' => $id, 'custid' => $custid])
            ->update('maintenance_inspections', ['is_active' => 0]) && $this->db->affected_rows() > 0;
    }

    /**
     * Add computed fields to inspection rows: next_due_display, remaining_display, status.
     *
     * @param array $rows Inspection rows (with aircraft_id)
     * @param int $custid Tenant ID
     * @return array Enriched rows
     */
    private function _enrichInspectionsWithComputed($rows, $custid) {
        if (empty($rows)) {
            return [];
        }

        $aircraft_ids = array_unique(array_column($rows, 'aircraft_id'));
        $aftt_map = [];
        if ($this->db->table_exists('maintenance_aircraft_baseline')) {
            $this->db->select('aircraft_id, current_aftt_hours');
            $this->db->from('maintenance_aircraft_baseline');
            $this->db->where_in('aircraft_id', $aircraft_ids);
            $q = $this->db->get();
            foreach ($q->result_array() as $r) {
                $aftt_map[(int)$r['aircraft_id']] = (float)($r['current_aftt_hours'] ?? 0);
            }
        }

        $today = date('Y-m-d');
        foreach ($rows as &$r) {
            $current_aftt = $aftt_map[(int)$r['aircraft_id']] ?? 0;

            if ($r['due_type'] === 'HOURS_AFTT') {
                $interval = (float)($r['interval_hours'] ?? 0);
                $last = (float)($r['last_completed_aftt'] ?? 0);
                $next_due_aftt = $last + $interval;
                $remaining = $next_due_aftt - $current_aftt;

                // Cap display at 50,000 hrs to avoid huge numbers (e.g. 999,999,999 from legacy data)
                $max_display_hours = 50000.0;
                $next_due_for_display = $next_due_aftt > $max_display_hours ? $max_display_hours : $next_due_aftt;
                $remaining_for_display = $remaining > $max_display_hours ? $max_display_hours : $remaining;

                $r['next_due_display'] = $interval > 0 ? number_format($next_due_for_display, 1) . ' hrs' : '—';
                $r['remaining_display'] = $interval > 0 ? number_format($remaining_for_display, 1) . ' hrs' : '—';
                $r['status'] = $this->_statusFromHoursRemaining($remaining);
            } else {
                $last_date = $r['last_completed_date'] ?? null;
                $unit = $r['interval_unit'] ?? 'MONTHS';
                $val = (int)($r['interval_value'] ?? 0);

                if (!$last_date || $val <= 0) {
                    $r['next_due_display'] = '—';
                    $r['remaining_display'] = '—';
                    $r['status'] = null;
                } else {
                    $next_date = $this->_addIntervalToDate($last_date, $val, $unit);
                    $days = (strtotime($next_date) - strtotime($today)) / 86400;
                    $days = (int) round($days);

                    $r['next_due_date'] = $next_date; // Y-m-d for chart/sorting
                    $r['next_due_display'] = date('m/d/Y', strtotime($next_date));
                    $r['remaining_display'] = $days . ' days';
                    $r['status'] = $this->_statusFromDaysRemaining($days);
                }
            }
        }
        return $rows;
    }

    private function _statusFromHoursRemaining($remaining) {
        if ($remaining <= 0) return 'DUE';
        if ($remaining <= 10) return 'DUE_SOON';
        return 'OK';
    }

    private function _statusFromDaysRemaining($days) {
        if ($days < 0) return 'DUE';
        if ($days <= 30) return 'DUE_SOON';
        return 'OK';
    }

    private function _addIntervalToDate($date, $value, $unit) {
        $d = new DateTime($date);
        $d->add(new DateInterval('P' . (int)$value . ($unit === 'MONTHS' ? 'M' : 'D')));
        return $d->format('Y-m-d');
    }

    private function _toDecimal($v) {
        if ($v === null || $v === '') return null;
        return round((float) $v, 1);
    }

    /**
     * Import inspections from aircraftreminders into maintenance_inspections.
     * One-way sync: reads from old system, writes to new. Skips Cycles (not supported).
     *
     * @param int $custid Tenant ID
     * @return array ['created' => int, 'skipped' => int, 'errors' => array]
     */
    public function syncInspectionsFromAircraftReminders($custid) {
        $custid = (int) $custid;
        $result = ['created' => 0, 'skipped' => 0, 'errors' => []];

        if ($custid <= 0 || !$this->db->table_exists('maintenance_inspections') || !$this->db->table_exists('aircraftreminders')) {
            $result['errors'][] = 'Required tables missing';
            return $result;
        }

        // One row per aircraft+type: take latest by id (avoids duplicate imports)
        $sql = "
            SELECT ar.id, ar.aircraftid, ar.type, ar.reference, ar.frequencytype, ar.frequency,
                   ar.compliedwith, ar.hourcompliedwith, ar.duedate
            FROM aircraftreminders ar
            INNER JOIN pilot_aircraft pa ON pa.id = ar.aircraftid
            INNER JOIN (SELECT aircraftid, type, MAX(id) AS mid FROM aircraftreminders WHERE reportid = 1 GROUP BY aircraftid, type) latest
                ON latest.aircraftid = ar.aircraftid AND latest.type = ar.type AND latest.mid = ar.id
            WHERE pa.custid = ? AND pa.active = 1 AND pa.isarchived = 0 AND ar.reportid = 1
        ";
        $rows = $this->db->query($sql, [$custid])->result_array();

        foreach ($rows as $r) {
            $aircraft_id = (int) $r['aircraftid'];
            $name = substr(trim($r['type'] ?? ''), 0, 255);
            if ($name === '') {
                $result['skipped']++;
                continue;
            }

            $freqType = strtolower(trim($r['frequencytype'] ?? ''));
            if ($freqType === 'cycles') {
                $result['skipped']++;
                continue;
            }

            if ($freqType === 'hours') {
                $due_type = 'HOURS_AFTT';
                $interval = (float)($r['frequency'] ?? 0);
                $lastAftt = $this->_parseHourCompliedWith($r['hourcompliedwith'] ?? '');
                $interval_value = null;
                $interval_unit = null;
                $last_date = null;
            } else {
                $due_type = 'CALENDAR_DATE';
                $interval = null;
                $lastAftt = null;
                $freq = (int)($r['frequency'] ?? 0);
                $interval_value = $freq > 0 ? $freq : 12;
                $interval_unit = in_array($freqType, ['days', 'day'], true) ? 'DAYS' : 'MONTHS';
                $complied = $r['compliedwith'] ?? null;
                $duedate = $r['duedate'] ?? null;

                // compliedwith = 1900-01-01 is a placeholder (not a real date). Use duedate to derive last_completed_date.
                $compliedTs = $complied ? strtotime($complied) : 0;
                $compliedValid = $compliedTs > strtotime('1980-01-01'); // 1900-01-01 and similar are placeholders

                $duedateTs = $duedate ? strtotime($duedate) : 0;
                $duedateValid = $duedateTs > strtotime('1980-01-01');

                if ($compliedValid) {
                    $last_date = date('Y-m-d', $compliedTs);
                } elseif ($duedateValid && $interval_value > 0) {
                    // Derive last_completed_date from duedate: last = duedate - interval
                    $dueDt = new DateTime($duedate);
                    $dueDt->sub(new DateInterval('P' . (int)$interval_value . ($interval_unit === 'MONTHS' ? 'M' : 'D')));
                    $last_date = $dueDt->format('Y-m-d');
                } else {
                    $last_date = null;
                }
            }

            // Skip if already exists (same aircraft + name) to avoid duplicates on re-run
            $exists = $this->db->where(['aircraft_id' => $aircraft_id, 'custid' => $custid, 'name' => $name])
                ->limit(1)->get('maintenance_inspections')->row_array();
            if (!empty($exists)) {
                $result['skipped']++;
                continue;
            }

            $data = [
                'aircraft_id' => $aircraft_id,
                'custid' => $custid,
                'name' => $name,
                'reference_notes' => !empty($r['reference']) ? substr(trim($r['reference']), 0, 255) : null,
                'due_type' => $due_type,
                'interval_hours' => $interval,
                'interval_value' => $interval_value,
                'interval_unit' => $interval_unit,
                'last_completed_aftt' => $lastAftt,
                'last_completed_date' => $last_date,
                'scheduling_impact' => 'BLOCK',
                'is_active' => 1,
            ];

            $ok = $this->db->insert('maintenance_inspections', $data);
            if ($ok && $this->db->affected_rows() > 0) {
                $result['created']++;
            } else {
                $err = $this->db->error();
                $result['errors'][] = ($name ?: $aircraft_id) . ': ' . ($err['message'] ?? 'Insert failed');
            }
        }

        return $result;
    }

    /**
     * Parse hourcompliedwith from aircraftreminders (e.g. "665", "8745:21", "8090.00")
     */
    private function _parseHourCompliedWith($v) {
        if ($v === null || $v === '') return null;
        $v = trim($v);
        if (strpos($v, ':') !== false) {
            $parts = explode(':', $v, 2);
            $hrs = (float)($parts[0] ?? 0);
            $mins = (float)($parts[1] ?? 0);
            return round($hrs + $mins / 60, 1);
        }
        return round((float) $v, 1);
    }

    // -------------------------------------------------------------------------
    // Dashboard data
    // -------------------------------------------------------------------------

    /**
     * Recent Activity for dashboard — from existing tables, no new storage.
     * Sources: maintenance_aftt_adjustments (corrections), maintenance_inspections (created/updated),
     * maintenance_aftt_history (FLIGHT = hours added from flight legs).
     *
     * @param int $custid Tenant ID
     * @param int $limit Max items
     * @return array [['icon' => string, 'color' => string, 'message' => string, 'time' => string, 'ts' => string], ...]
     */
    public function getRecentActivity($custid, $limit = 10) {
        $custid = (int) $custid;
        if ($custid <= 0) {
            return [];
        }

        $activities = [];

        // 1. AFTT from flight legs (maintenance_aftt_history, change_type=FLIGHT)
        if ($this->db->table_exists('maintenance_aftt_history')) {
            $rows = $this->db->select('mah.reference, mah.change_hours, mah.created_at, pa.aircrafttailnumber')
                ->from('maintenance_aftt_history mah')
                ->join('pilot_aircraft pa', 'pa.id = mah.aircraft_id')
                ->where(['mah.custid' => $custid, 'mah.change_type' => 'FLIGHT'])
                ->order_by('mah.created_at', 'DESC')
                ->limit($limit)
                ->get()->result_array();

            foreach ($rows as $r) {
                $tail = $r['aircrafttailnumber'] ?? 'N/A';
                $ref = trim($r['reference'] ?? '');
                $hrs = (float)($r['change_hours'] ?? 0);
                $hrsStr = $hrs > 0 ? ' +' . number_format($hrs, 1) . ' hrs' : '';
                $msg = $ref ? "Flight: {$ref}{$hrsStr}" : "AFTT from flight{$hrsStr}";
                $activities[] = [
                    'icon' => 'clock',
                    'color' => 'success',
                    'message' => $msg,
                    'tail' => $tail,
                    'time' => $this->_timeAgo($r['created_at']),
                    'ts' => $r['created_at'],
                ];
            }
        }

        // 2. AFTT corrections (maintenance_aftt_adjustments)
        if ($this->db->table_exists('maintenance_aftt_adjustments')) {
            $rows = $this->db->select('maa.reason, maa.created_at, pa.aircrafttailnumber')
                ->from('maintenance_aftt_adjustments maa')
                ->join('pilot_aircraft pa', 'pa.id = maa.aircraft_id')
                ->where('maa.custid', $custid)
                ->order_by('maa.created_at', 'DESC')
                ->limit($limit)
                ->get()->result_array();

            foreach ($rows as $r) {
                $tail = $r['aircrafttailnumber'] ?? 'N/A';
                $reason = trim($r['reason'] ?? '');
                $short = strlen($reason) > 50 ? substr($reason, 0, 47) . '...' : $reason;
                $activities[] = [
                    'icon' => 'adjustments',
                    'color' => 'warning',
                    'message' => 'Correction: ' . ($short ?: 'AFTT'),
                    'tail' => $tail,
                    'time' => $this->_timeAgo($r['created_at']),
                    'ts' => $r['created_at'],
                ];
            }
        }

        // 3. Inspection created/updated (maintenance_inspections)
        if ($this->db->table_exists('maintenance_inspections')) {
            $rows = $this->db->select('mi.name, mi.created_at, mi.updated_at, pa.aircrafttailnumber')
                ->from('maintenance_inspections mi')
                ->join('pilot_aircraft pa', 'pa.id = mi.aircraft_id')
                ->where(['mi.custid' => $custid, 'mi.is_active' => 1])
                ->order_by('mi.updated_at', 'DESC')
                ->limit($limit)
                ->get()->result_array();

            foreach ($rows as $r) {
                $tail = $r['aircrafttailnumber'] ?? 'N/A';
                $name = $r['name'] ?? 'Inspection';
                $created = strtotime($r['created_at'] ?? 0);
                $updated = strtotime($r['updated_at'] ?? 0);
                $isNew = ($updated - $created) < 2; // within 2 sec = created
                $msg = $isNew ? "Inspection: {$name} created" : "Inspection: {$name} updated";
                $activities[] = [
                    'icon' => 'tool',
                    'color' => 'azure',
                    'message' => $msg,
                    'tail' => $tail,
                    'time' => $this->_timeAgo($r['updated_at']),
                    'ts' => $r['updated_at'],
                ];
            }
        }

        // Sort by timestamp desc, take top $limit
        usort($activities, function ($a, $b) {
            return strcmp($b['ts'], $a['ts']);
        });
        return array_slice($activities, 0, $limit);
    }

    private function _timeAgo($datetime) {
        if (!$datetime) return '—';
        $ts = strtotime($datetime);
        $diff = time() - $ts;
        if ($diff < 60) return 'just now';
        if ($diff < 3600) return (int)($diff / 60) . ' minutes ago';
        if ($diff < 86400) return (int)($diff / 3600) . ' hours ago';
        if ($diff < 604800) return (int)($diff / 86400) . ' days ago';
        return date('M j, g:i A', $ts);
    }

    /**
     * Dashboard data: fleet stats, critical inspections, chart, last updated.
     *
     * @param int $custid Tenant ID
     * @return array
     */
    public function getDashboardData($custid) {
        $custid = (int) $custid;
        if ($custid <= 0) {
            return $this->_emptyDashboard();
        }

        $inspections = $this->getInspectionsByCustid($custid);

        // Fleet status: per aircraft (worst status from its inspections)
        $aircraftStatus = [];
        $notLegal = null;
        $earliestDue = null;
        $calendarForChart = [];

        foreach ($inspections as $i) {
            $acId = $i['aircraft_id'] ?? 0;
            $s = $i['status'] ?? null;
            if ($acId && $s) {
                $prev = $aircraftStatus[$acId] ?? 'OK';
                $order = ['DUE' => 3, 'DUE_SOON' => 2, 'OK' => 1];
                if (($order[$s] ?? 0) > ($order[$prev] ?? 0)) {
                    $aircraftStatus[$acId] = $s;
                } elseif (!isset($aircraftStatus[$acId])) {
                    $aircraftStatus[$acId] = $s;
                }
            }

            if ($s === 'DUE' && $notLegal === null) {
                $notLegal = [
                    'label' => ($i['aircrafttailnumber'] ?? '') . ': ' . ($i['name'] ?? ''),
                    'remaining' => $i['remaining_display'] ?? 'overdue',
                ];
            }

            if ($earliestDue === null && in_array($s, ['DUE', 'DUE_SOON'], true)) {
                $earliestDue = [
                    'label' => ($i['aircrafttailnumber'] ?? '') . ' - ' . ($i['name'] ?? ''),
                    'remaining' => $i['remaining_display'] ?? '',
                    'is_overdue' => $s === 'DUE',
                ];
            }

            // Chart: calendar-based only, next 60 days
            $nextDate = $i['next_due_date'] ?? null;
            if (($i['due_type'] ?? '') === 'CALENDAR_DATE' && $nextDate) {
                $nextTs = strtotime($nextDate);
                if ($nextTs && $nextTs <= strtotime('+60 days')) {
                    $calendarForChart[] = ['date' => $nextDate, 'name' => $i['name'] ?? ''];
                }
            }
        }

        $ok = $dueSoon = $overdue = 0;
        foreach ($aircraftStatus as $s) {
            if ($s === 'OK') $ok++;
            elseif ($s === 'DUE_SOON') $dueSoon++;
            elseif ($s === 'DUE') $overdue++;
        }
        $totalAircraft = $this->db->select('id')->where(['custid' => $custid, 'active' => 1, 'isarchived' => 0])
            ->get('pilot_aircraft')->num_rows();
        if ($totalAircraft > 0 && empty($aircraftStatus)) {
            $ok = $totalAircraft; // no inspections = all OK
        }
        $total = $totalAircraft > 0 ? $totalAircraft : count($aircraftStatus);

        // Critical inspections: DUE and DUE_SOON, sorted by urgency
        $critical = [];
        foreach ($inspections as $i) {
            if (in_array($i['status'] ?? '', ['DUE', 'DUE_SOON'])) {
                $critical[] = $i;
            }
        }
        usort($critical, function ($a, $b) {
            $order = ['DUE' => 0, 'DUE_SOON' => 1, 'OK' => 2];
            $oa = $order[$a['status'] ?? ''] ?? 3;
            $ob = $order[$b['status'] ?? ''] ?? 3;
            if ($oa !== $ob) return $oa - $ob;
            return strcmp($a['remaining_display'] ?? '', $b['remaining_display'] ?? '');
        });
        $critical = array_slice($critical, 0, 10);

        // Chart: weekly buckets for next 60 days
        $chartLabels = [];
        $chartData = [];
        $start = strtotime('today');
        for ($w = 0; $w < 9; $w++) {
            $weekStart = strtotime("+{$w} weeks", $start);
            $weekEnd = strtotime('+1 week', $weekStart);
            $chartLabels[] = date('M j', $weekStart);
            $count = 0;
            foreach ($calendarForChart as $c) {
                $d = strtotime($c['date']);
                if ($d >= $weekStart && $d < $weekEnd) $count++;
            }
            $chartData[] = $count;
        }

        // Last updated: most recent inspection update or adjustment
        $lastTs = null;
        if ($this->db->table_exists('maintenance_inspections')) {
            $r = $this->db->select('MAX(updated_at) as mx')->where('custid', $custid)->get('maintenance_inspections')->row_array();
            if (!empty($r['mx'])) $lastTs = $r['mx'];
        }
        if ($this->db->table_exists('maintenance_aftt_adjustments')) {
            $r = $this->db->select('MAX(created_at) as mx')->where('custid', $custid)->get('maintenance_aftt_adjustments')->row_array();
            if (!empty($r['mx']) && ($lastTs === null || $r['mx'] > $lastTs)) $lastTs = $r['mx'];
        }
        $lastUpdated = $lastTs ? [
            'timestamp' => $this->_timeAgo($lastTs),
            'message' => 'Inspections and corrections',
        ] : null;

        return [
            'fleet_status' => ['ok' => $ok, 'due_soon' => $dueSoon, 'overdue' => $overdue, 'total' => $total],
            'not_legal_summary' => $notLegal,
            'earliest_due' => $earliestDue,
            'last_updated' => $lastUpdated,
            'critical_inspections' => $critical,
            'chart_labels' => $chartLabels,
            'chart_data' => $chartData,
        ];
    }

    private function _emptyDashboard() {
        return [
            'fleet_status' => ['ok' => 0, 'due_soon' => 0, 'overdue' => 0, 'total' => 0],
            'not_legal_summary' => null,
            'earliest_due' => null,
            'last_updated' => null,
            'critical_inspections' => [],
            'chart_labels' => [],
            'chart_data' => [],
        ];
    }
}
