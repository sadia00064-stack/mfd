<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Maintenance controller — new maintenance module (Tabler UI)
 * Pages: Dashboard, Aircraft List, Maintenance Status, Manage Inspections
 * Runs parallel to old system (Aircraft/StatusData, aircraftreminders)
 */
class Maintenance extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('form');
        $this->load->model('AuthenticationModel');
    }

    /**
     * Check user is logged in
     */
    private function _checkAccess() {
        $access = $this->session->userdata('AccountAccess');
        if (!isset($access)) {
            redirect('MyAccount/Login');
        }
    }

    /**
     * Operator (accounttype=1) only. Pilots cannot edit inspections/AFTT.
     * Call after _checkAccess(). Redirects Pilot to Dashboard or returns JSON error.
     */
    private function _requireOperator() {
        $sobj = $this->session->userdata('AccountObject');
        $actype = isset($sobj['accounttype']) ? (int) $sobj['accounttype'] : 0;
        if ($actype !== 1) {
            if ($this->input->is_ajax_request() || $this->input->method() === 'post') {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Access denied. Operator only.']);
                exit;
            }
            redirect('Maintenance/Dashboard');
            exit;
        }
    }

    /**
     * Returns true if user is Operator (accounttype=1), false if Pilot (accounttype=2) or other.
     */
    private function _isOperator() {
        $sobj = $this->session->userdata('AccountObject');
        return isset($sobj['accounttype']) && (int) $sobj['accounttype'] === 1;
    }

    /**
     * Get user's actual RBAC role label for display. Falls back to Operator/Pilot when RBAC not synced.
     */
    private function _getUserRoleLabel($sobj) {
        $operator_custid = (int)($sobj['custid'] ?? 0);
        $user_custid = (int)($sobj['custid2'] ?? $sobj['custid'] ?? 0);
        if ($operator_custid > 0 && $user_custid > 0) {
            $this->load->model('RbacModel');
            $role = $this->RbacModel->getUserRoleName($operator_custid, $user_custid);
            if ($role !== null && $role !== '') {
                return $role;
            }
        }
        return !empty($sobj['accounttype']) && (int)$sobj['accounttype'] === 1 ? 'Admin' : 'PIC (Pilot)';
    }

    /**
     * Require VIEW on AFTT entity. Redirects to AircraftList if denied.
     */
    private function _requireAfttView() {
        $this->load->helper('newui');
        if (has_rbac_permission('AFTT', 'VIEW')) {
            return;
        }
        $this->session->set_flashdata('error', 'You do not have permission to view AFTT History.');
        redirect('Maintenance/AircraftList');
    }

    /**
     * Require MANAGE on AFTT entity. Returns JSON error if denied.
     */
    private function _requireAfttManage() {
        $this->load->helper('newui');
        if (has_rbac_permission('AFTT', 'MANAGE')) {
            return;
        }
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Permission denied: AFTT (MANAGE) required']);
        exit;
    }

    /**
     * Require VIEW on Inspections / Due List. Redirects to Dashboard if denied.
     */
    private function _requireInspectionsView() {
        $this->load->helper('newui');
        if (has_rbac_permission('Inspections / Due List', 'VIEW')) {
            return;
        }
        $this->session->set_flashdata('error', 'You do not have permission to access Inspections / Due List.');
        redirect('Maintenance/Dashboard');
    }

    /**
     * Require MANAGE on Inspections / Due List. Redirects to Dashboard if denied.
     */
    private function _requireInspectionsManage() {
        $this->load->helper('newui');
        if (has_rbac_permission('Inspections / Due List', 'MANAGE')) {
            return;
        }
        $this->session->set_flashdata('error', 'You do not have permission to manage Inspections.');
        redirect('Maintenance/Dashboard');
    }

    /**
     * Require MANAGE on Inspections / Due List. Returns JSON error if denied (for AJAX/POST).
     */
    private function _requireInspectionsManageJson() {
        $this->load->helper('newui');
        if (has_rbac_permission('Inspections / Due List', 'MANAGE')) {
            return;
        }
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Permission denied: Inspections / Due List (MANAGE) required']);
        exit;
    }

    /**
     * Redirect to Sync page if operator has not run initial sync.
     * Call after _checkAccess() on all Maintenance pages except Sync and SyncAll.
     */
    private function _requireSync() {
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            return;
        }
        $this->load->model('MaintenanceModel');
        if ($this->MaintenanceModel->needsSync($custid)) {
            redirect('Maintenance/Sync');
        }
    }

    /**
     * Index — redirect to Dashboard (which will redirect to Sync if needed)
     */
    public function index() {
        redirect('Maintenance/Dashboard');
    }

    /**
     * Sync gate page — must run sync before accessing any other Maintenance page.
     * Single "Sync All" button runs baseline + inspections, updates maintenance_settings.
     */
    public function Sync() {
        $this->_checkAccess();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        $data['user'] = $sobj;
        $data['title'] = 'Initial Sync Required - Maintenance - myFLIGHTDATA';
        $data['active_menu'] = 'maint_dashboard';
        $data['csrf_token'] = $this->security->get_csrf_token_name();
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Maintenance/sync', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Sync All — runs baseline + inspections, sets last_synced_at. POST only, returns JSON.
     */
    public function SyncAll() {
        $this->_checkAccess();
        if ($this->input->method() !== 'post') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid session']);
            return;
        }

        $this->load->model('MaintenanceModel');

        $baseline = $this->MaintenanceModel->syncBaselineFromPilotAircraft($custid);
        $inspections = $this->MaintenanceModel->syncInspectionsFromAircraftReminders($custid);

        $baselineOk = empty($baseline['errors']);
        $inspOk = empty($inspections['errors']);

        if ($baselineOk && $inspOk) {
            $this->MaintenanceModel->setSynced($custid);
        }

        $success = $baselineOk && $inspOk;
        $msg = $success
            ? sprintf('Baseline: %d created. Inspections: %d imported, %d skipped.', $baseline['created'], $inspections['created'], $inspections['skipped'])
            : implode('; ', array_merge($baseline['errors'] ?? [], $inspections['errors'] ?? []));

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $msg,
            'baseline' => $baseline,
            'inspections' => $inspections,
        ]);
    }

    /**
     * Dashboard — fleet overview, critical inspections (All)
     */
    public function Dashboard() {
        $this->_checkAccess();
        $this->_requireSync();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        $this->load->model('MaintenanceModel');
        $dashboard = $this->MaintenanceModel->getDashboardData($custid);
        $activities = $this->MaintenanceModel->getRecentActivity($custid, 5);

        $data['user'] = $sobj;
        $data['title'] = 'Maintenance Dashboard - myFLIGHTDATA';
        $data['active_menu'] = 'maint_dashboard';
        $data['is_operator'] = $this->_isOperator();
        $data['userRole'] = $this->_getUserRoleLabel($sobj);
        $data['fleetStatus'] = $dashboard['fleet_status'];
        $data['notLegalSummary'] = $dashboard['not_legal_summary'];
        $data['earliestDue'] = $dashboard['earliest_due'];
        $data['lastUpdated'] = $dashboard['last_updated'];
        $data['criticalInspections'] = $dashboard['critical_inspections'];
        $data['chartLabels'] = $dashboard['chart_labels'];
        $data['chartData'] = $dashboard['chart_data'];
        $data['activities'] = $activities;

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Maintenance/dashboard', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Aircraft List — aircraft with maintenance status (PRM)
     */
    public function AircraftList() {
        $this->_checkAccess();
        $this->_requireSync();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        $this->load->model('MaintenanceModel');
        $data['aircraft'] = $this->MaintenanceModel->getAircraftListWithMaintenance($custid);
        $data['csrf_token'] = $this->security->get_csrf_token_name();
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        $data['user'] = $sobj;
        $data['title'] = 'Aircraft List - Maintenance - myFLIGHTDATA';
        $data['active_menu'] = 'maint_aircraft_list';
        $data['is_operator'] = $this->_isOperator();

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Maintenance/aircraft_list', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Maintenance Status — read-only status for selected aircraft
     * RBAC: Inspections / Due List VIEW required.
     */
    public function Status() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireInspectionsView();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        $aircraft_id = (int) $this->input->get('aircraft');
        $aircraft_list = $this->_getAircraftForMaintenance($custid);

        // When no aircraft in URL, pre-select first aircraft from list
        if ($aircraft_id <= 0 && !empty($aircraft_list)) {
            $aircraft_id = (int) $aircraft_list[0]['id'];
        }

        $this->load->model('MaintenanceModel');

        $data['user'] = $sobj;
        $data['title'] = 'Maintenance Status - myFLIGHTDATA';
        $data['active_menu'] = 'maint_status';
        $data['is_operator'] = $this->_isOperator();
        $data['aircraft'] = $aircraft_list;
        $data['selected_aircraft_id'] = $aircraft_id;
        $data['inspections'] = [];
        $data['baseline'] = null;

        if ($aircraft_id > 0 && $custid > 0) {
            $data['inspections'] = $this->MaintenanceModel->getInspectionsByCustid($custid, $aircraft_id);
            if ($this->db->table_exists('maintenance_aircraft_baseline')) {
                $bl = $this->db->where(['aircraft_id' => $aircraft_id])->get('maintenance_aircraft_baseline')->row_array();
                $data['baseline'] = $bl;
            }
        }

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Maintenance/status', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Manage Inspections — add/edit inspections
     * RBAC: Inspections / Due List MANAGE required.
     */
    public function Inspections() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireInspectionsManage();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        $this->load->model('MaintenanceModel');

        $data['user'] = $sobj;
        $data['title'] = 'Manage Inspections - myFLIGHTDATA';
        $data['active_menu'] = 'maint_inspections';
        $data['aircraft'] = $this->_getAircraftForMaintenance($custid);
        $data['inspection_types'] = $this->MaintenanceModel->getInspectionTypes();
        $data['inspections'] = $this->MaintenanceModel->getInspectionsByCustid($custid);
        $data['csrf_token'] = $this->security->get_csrf_token_name();
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Maintenance/inspections', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Aircraft dropdown for maintenance (active, not archived) with current AFTT for preview
     */
    private function _getAircraftForMaintenance($custid) {
        if ($custid <= 0) return [];
        $has_baseline = $this->db->table_exists('maintenance_aircraft_baseline');
        $this->db->select('pa.id, pa.aircrafttailnumber' . ($has_baseline ? ', mab.current_aftt_hours' : ''));
        $this->db->from('pilot_aircraft pa');
        if ($has_baseline) {
            $this->db->join('maintenance_aircraft_baseline mab', 'mab.aircraft_id = pa.id', 'left');
        }
        $this->db->where(['pa.custid' => $custid, 'pa.active' => 1, 'pa.isarchived' => 0]);
        $this->db->order_by('pa.aircrafttailnumber', 'ASC');
        $rows = $this->db->get()->result_array();
        foreach ($rows as &$r) {
            $r['current_aftt_hours'] = isset($r['current_aftt_hours']) ? (float)$r['current_aftt_hours'] : null;
        }
        return $rows;
    }

    /**
     * Save inspection (POST). RBAC: Inspections / Due List MANAGE required.
     */
    public function SaveInspection() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireInspectionsManageJson();
        if ($this->input->method() !== 'post') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid session']);
            return;
        }

        $data = [
            'id' => $this->input->post('id'),
            'aircraft_id' => $this->input->post('aircraft_id'),
            'custid' => $custid,
            'name' => $this->input->post('name'),
            'reference_notes' => $this->input->post('reference_notes'),
            'due_type' => $this->input->post('due_type'),
            'interval_hours' => $this->input->post('interval_hours'),
            'interval_value' => $this->input->post('interval_value'),
            'interval_unit' => $this->input->post('interval_unit'),
            'last_completed_aftt' => $this->input->post('last_completed_aftt'),
            'last_completed_date' => $this->input->post('last_completed_date'),
            'scheduling_impact' => $this->input->post('scheduling_impact'),
        ];

        $this->load->model('MaintenanceModel');
        $result = $this->MaintenanceModel->saveInspection($data);

        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Delete inspection (POST). Returns JSON. Operator only.
     */
    public function DeleteInspection() {
        $this->_checkAccess();
        $this->_requireOperator();
        $this->_requireSync();
        if ($this->input->method() !== 'post') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        $id = (int) $this->input->post('id');

        if ($custid <= 0 || $id <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        $this->load->model('MaintenanceModel');
        $ok = $this->MaintenanceModel->deleteInspection($id, $custid);

        header('Content-Type: application/json');
        echo json_encode(['success' => $ok, 'message' => $ok ? 'Deleted' : 'Not found or access denied']);
    }

    /**
     * Get inspection by ID for edit form (GET). Returns JSON.
     * RBAC: Inspections / Due List MANAGE required.
     */
    public function GetInspection() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireInspectionsManageJson();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        $id = (int) $this->input->get('id');

        if ($custid <= 0 || $id <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'data' => null]);
            return;
        }

        $this->load->model('MaintenanceModel');
        $row = $this->MaintenanceModel->getInspectionById($id, $custid);

        header('Content-Type: application/json');
        echo json_encode(['success' => $row !== null, 'data' => $row]);
    }

    /**
     * AFTT History — maintenance_aftt_history for selected aircraft (drill-down from Aircraft List).
     * Not in menu. GET ?aircraft=123. Read-only for all.
     */
    public function AfttHistory() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireAfttView();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        $aircraft_id = (int) $this->input->get('aircraft');

        if ($aircraft_id <= 0 || $custid <= 0) {
            redirect('Maintenance/AircraftList');
            return;
        }

        $this->load->model('MaintenanceModel');
        $data = $this->MaintenanceModel->getAfttHistoryByAircraft($aircraft_id, $custid);

        if ($data === null) {
            redirect('Maintenance/AircraftList');
            return;
        }

        $data['user'] = $sobj;
        $data['title'] = 'AFTT History - ' . ($data['aircraft']['aircrafttailnumber'] ?? '') . ' - myFLIGHTDATA';
        $data['active_menu'] = 'maint_aircraft_list';
        $data['back_url'] = base_url('Maintenance/AircraftList');

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Maintenance/aftt_history', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Save AFTT correction (POST). Operator only. Returns JSON.
     */
    public function SaveCorrection() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireAfttManage();
        if ($this->input->method() !== 'post') {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Method not allowed']);
            return;
        }

        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        $aircraft_id = (int) $this->input->post('aircraft_id');
        $adjustment_hours = $this->input->post('adjustment_hours');
        $reason = $this->input->post('reason');
        $reference = $this->input->post('reference');
        $created_by = isset($sobj['pilotid']) ? (int) $sobj['pilotid'] : (isset($sobj['id']) ? (int) $sobj['id'] : null);
        $created_by_username = isset($sobj['username']) ? trim($sobj['username']) : null;

        if ($custid <= 0 || $aircraft_id <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid request']);
            return;
        }

        $this->load->model('MaintenanceModel');
        $result = $this->MaintenanceModel->saveAfttCorrection($aircraft_id, $custid, $adjustment_hours, $reason, $reference, $created_by, $created_by_username);

        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Sync maintenance_aircraft_baseline from pilot_aircraft (startmaintenence -> baseline_aftt_hours).
     * Creates baseline for aircraft that don't have one. Skips "Do not track".
     * POST only, returns JSON. Operator only.
     */
    public function SyncBaseline() {
        $this->_checkAccess();
        $this->_requireOperator();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        if ($custid <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid session']);
            return;
        }

        $this->load->model('MaintenanceModel');
        $result = $this->MaintenanceModel->syncBaselineFromPilotAircraft($custid);

        $success = empty($result['errors']);
        $message = $success
            ? sprintf('Created %d baseline(s).', $result['created'])
            : implode('; ', $result['errors']);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'created' => $result['created'],
            'skipped' => $result['skipped'],
            'errors' => $result['errors'],
        ]);
    }

    /**
     * Sync inspections from aircraftreminders (old system) into maintenance_inspections.
     * POST only, returns JSON. Typically run once for initial import. Operator only.
     */
    public function SyncInspections() {
        $this->_checkAccess();
        $this->_requireOperator();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        if ($custid <= 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Invalid session']);
            return;
        }

        $this->load->model('MaintenanceModel');
        $result = $this->MaintenanceModel->syncInspectionsFromAircraftReminders($custid);

        $success = empty($result['errors']);
        $message = $success
            ? sprintf('Imported %d inspection(s). Skipped %d.', $result['created'], $result['skipped'])
            : implode('; ', $result['errors']);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $message,
            'created' => $result['created'],
            'skipped' => $result['skipped'],
            'errors' => $result['errors'],
        ]);
    }
}
