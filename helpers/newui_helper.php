<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Check if current user has at least $min_level for the given RBAC entity.
 * Uses session AccountObject. Returns false if not logged in or RBAC not available.
 *
 * @param string $entity_key Entity key (e.g. 'User Management', 'Assign Management Personnel')
 * @param string $min_level Minimum level: VIEW, EDIT, MANAGE, APPROVE, ADMIN
 * @return bool
 */
function has_rbac_permission($entity_key, $min_level = 'VIEW') {
    $CI =& get_instance();
    $sobj = $CI->session->userdata('AccountObject');
    if (empty($sobj) || !is_array($sobj)) {
        return false;
    }
    $operator_custid = (int)($sobj['operator'] ?? $sobj['custid'] ?? 0);
    $user_custid = (int)($sobj['custid2'] ?? $sobj['custid'] ?? 0);
    if ($operator_custid <= 0 || $user_custid <= 0) {
        return false;
    }
    $CI->load->model('RbacModel');
    return $CI->RbacModel->hasPermission($operator_custid, $user_custid, $entity_key, $min_level);
}

/**
 * Check if user has any of the given permissions. Returns true if at least one passes.
 *
 * @param array $checks [['entity' => 'User Management', 'level' => 'VIEW'], ...]
 * @return bool
 */
function has_rbac_any_permission($checks) {
    if (empty($checks) || !is_array($checks)) {
        return false;
    }
    foreach ($checks as $c) {
        $entity = $c['entity'] ?? $c['key'] ?? '';
        $level = $c['level'] ?? 'VIEW';
        if ($entity !== '' && has_rbac_permission($entity, $level)) {
            return true;
        }
    }
    return false;
}

/**
 * Get current user's role label for NewUI header display.
 * Uses RBAC when available, falls back to accounttype mapping.
 *
 * @param array $user Session AccountObject (custid, custid2, accounttype)
 * @return string Role label for display
 */
function get_newui_user_role($user) {
    if (empty($user) || !is_array($user)) {
        return '';
    }
    // Staff (Contract Mechanic, etc.) have custid=own id, operator=operator id. Pilots: custid=operator, custid2=own id.
    $operator_custid = (int)($user['operator'] ?? $user['custid'] ?? 0);
    $user_custid = (int)($user['custid2'] ?? $user['custid'] ?? 0);
    $accountTypes = [1 => 'Admin', 2 => 'PIC (Pilot)', 3 => 'Dispatcher', 4 => 'Dispatcher'];

    if ($operator_custid > 0 && $user_custid > 0) {
        $CI =& get_instance();
        $CI->load->model('RbacModel');
        $rbac = isset($CI->RbacModel) ? $CI->RbacModel : (isset($CI->rbacmodel) ? $CI->rbacmodel : null);
        if ($rbac !== null) {
            $role = $rbac->getUserRoleName($operator_custid, $user_custid);
            if ($role !== null && $role !== '') {
                return $role;
            }
        }
    }

    return $accountTypes[$user['accounttype'] ?? 0] ?? 'User';
}

/**
 * First character of a string for display (UTF-8 safe when mbstring is available).
 *
 * @param string $str
 * @return string Uppercase first character or empty string
 */
function navbar_name_initial_char($str) {
    if ($str === '' || $str === null) {
        return '';
    }
    if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
        return mb_strtoupper(mb_substr($str, 0, 1, 'UTF-8'), 'UTF-8');
    }
    return strtoupper(substr($str, 0, 1));
}

/**
 * Navbar user label: "Firstname L." from session AccountObject.
 * Falls back to username when first name is missing.
 *
 * @param array $account Session AccountObject
 * @return string
 */
function navbar_user_display_name($account) {
    if (empty($account) || !is_array($account)) {
        return '';
    }
    $first = trim((string)($account['firstname'] ?? ''));
    $last = trim((string)($account['lastname'] ?? ''));
    $username = trim((string)($account['username'] ?? ''));

    $lastInitial = navbar_name_initial_char($last);
    if ($first !== '' && $lastInitial !== '') {
        return $first . ' ' . $lastInitial . '.';
    }
    if ($first !== '') {
        return $first;
    }
    return $username !== '' ? $username : 'User';
}

/**
 * Two-letter avatar initials from first/last name, else first two of username.
 *
 * @param array $account Session AccountObject
 * @return string
 */
function navbar_user_avatar_initials($account) {
    if (empty($account) || !is_array($account)) {
        return 'U';
    }
    $first = trim((string)($account['firstname'] ?? ''));
    $last = trim((string)($account['lastname'] ?? ''));
    $fc = navbar_name_initial_char($first);
    $lc = navbar_name_initial_char($last);
    if ($fc !== '' && $lc !== '') {
        return $fc . $lc;
    }
    $u = trim((string)($account['username'] ?? ''));
    if ($u === '') {
        return 'U';
    }
    if (function_exists('mb_substr') && function_exists('mb_strtoupper')) {
        $two = mb_strtoupper(mb_substr($u, 0, 2, 'UTF-8'), 'UTF-8');
        return $two !== '' ? $two : 'U';
    }
    $two = strtoupper(substr($u, 0, 2));
    return $two !== '' ? $two : 'U';
}
