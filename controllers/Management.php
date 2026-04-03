<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Management controller — Roles, Permissions, Users (Management & Users page)
 * New UI layout, Tabler-based. Fake data for now; business logic and migrations TBD.
 */
class Management extends CI_Controller {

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
     * Require at least VIEW on User Management or Assign Management Personnel.
     * Operators (accounttype == 1) are always allowed (e.g. before RBAC sync).
     * Redirects to dashboard/home if user has neither.
     */
    private function _requireManagementAccess() {
        $sobj = $this->session->userdata('AccountObject');
        $actype = isset($sobj['accounttype']) ? (int)$sobj['accounttype'] : 0;
        if ($actype === 1) {
            return;
        }
        $this->load->helper('newui');
        if (has_rbac_any_permission([
            ['entity' => 'User Management', 'level' => 'VIEW'],
            ['entity' => 'Assign Management Personnel', 'level' => 'VIEW'],
        ])) {
            return;
        }
        $this->session->set_flashdata('error', 'You do not have permission to access Management & Users.');
        redirect('MyAccount/myaccounthome');
    }

    /**
     * Require MANAGE on Assign Management Personnel. Returns JSON error if denied.
     */
    private function _requireAssignManage() {
        $this->load->helper('newui');
        if (has_rbac_permission('Assign Management Personnel', 'MANAGE')) {
            return;
        }
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Permission denied: Assign Management Personnel (MANAGE) required']);
        exit;
    }

    /**
     * Require MANAGE on User Management. Returns JSON error if denied.
     */
    private function _requireUserManage() {
        $this->load->helper('newui');
        if (has_rbac_permission('User Management', 'MANAGE')) {
            return;
        }
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Permission denied: User Management (MANAGE) required']);
        exit;
    }

    /**
     * Require VIEW on User Management to access EditUser page.
     * EDIT+ required to actually edit Account/Permissions tabs.
     */
    private function _requireUserManagementViewRedirect() {
        $this->load->helper('newui');
        if (has_rbac_permission('User Management', 'VIEW')) {
            return;
        }
        $this->session->set_flashdata('error', 'Permission denied: User Management (VIEW) required.');
        redirect('Management');
    }

    /**
     * Redirect to Sync page if operator has not run initial RBAC sync.
     */
    private function _requireSync() {
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) return;
        $this->load->model('RbacModel');
        if ($this->RbacModel->needsSync($custid)) {
            redirect('Management/Sync');
        }
    }

    /**
     * Sync gate page — must run sync before accessing Management & Users.
     */
    public function Sync() {
        $this->_checkAccess();
        $sobj = $this->session->userdata('AccountObject');

        $data['user'] = $sobj;
        $data['title'] = 'Initial Sync Required - Management - myFLIGHTDATA';
        $data['active_menu'] = 'management_users';
        $data['csrf_token'] = $this->security->get_csrf_token_name();
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Management/sync', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Sync All — seeds global data (if first run), syncs users, sets last_synced_at. POST only, returns JSON.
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

        $this->load->model('RbacModel');
        $sync = $this->RbacModel->syncForOperator($custid);

        if (empty($sync['errors'])) {
            $this->RbacModel->setSynced($custid);
        }

        $success = empty($sync['errors']);
        $msg = $success
            ? sprintf('Seed: %d entities, %d roles, %d permissions. Users synced: %d.', $sync['seed']['entities'], $sync['seed']['roles'], $sync['seed']['permissions'], $sync['users_synced'])
            : implode('; ', $sync['errors']);

        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'message' => $msg,
            'sync' => $sync,
        ]);
    }

    /**
     * Main page: Management Authority + Users
     * Combines: Management personnel cards (AE, DO, CP, PRM, Safety), Users table, Authority Map, Audit.
     */
    public function index() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireManagementAccess();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;

        $this->load->model('RbacModel');

        $data['user'] = $sobj;
        $data['title'] = 'Management & Users - myFLIGHTDATA';
        $data['active_menu'] = 'management_users';
        $data['csrf_token'] = $this->security->get_csrf_token_name();
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        $data['operator'] = $this->RbacModel->getOperatorInfo($custid);
        $data['people'] = $this->RbacModel->getAssignments($custid);
        $data['users'] = $this->RbacModel->getUsers($custid);
        $data['usersForDropdown'] = $this->RbacModel->getUsers($custid, true); // Active only — for Assign dropdown, etc.
        $data['authorityMap'] = $this->RbacModel->getAuthorityMap();
        $data['audit'] = $this->RbacModel->getAudit($custid);
        $data['roles'] = $this->RbacModel->getRoles();
        $data['modules'] = $this->RbacModel->getModules();
        $data['levels'] = ['VIEW', 'EDIT', 'MANAGE', 'APPROVE', 'ADMIN'];
        $data['roleTemplates'] = $this->RbacModel->getRoleTemplates();
        $data['current_user_custid'] = $custid; // For hiding Deactivate for self / root operator

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Management/index', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Edit User — full page with tabs (Account, Permissions, pilot-specific tabs for pilots).
     *
     * @param int $id User custid
     */
    public function EditUser($id) {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireManagementAccess();
        $this->_requireUserManagementViewRedirect();
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        $user_custid = (int) $id;
        if ($user_custid <= 0) {
            $this->session->set_flashdata('error', 'Invalid user.');
            redirect('Management');
        }
        $this->load->model('RbacModel');
        $user = $this->RbacModel->getUserById($custid, $user_custid);
        if (empty($user)) {
            $this->session->set_flashdata('error', 'User not found.');
            redirect('Management');
        }
        $data['user'] = $user;
        $data['user']['id'] = $user_custid;
        $data['isPilot'] = !empty($user['pilotid']);
        $data['pilotid'] = $user['pilotid'] ?? null;
        $data['roles'] = $this->RbacModel->getRoles();
        $data['modules'] = $this->RbacModel->getModules();
        $data['levels'] = ['VIEW', 'EDIT', 'MANAGE', 'APPROVE', 'ADMIN'];
        $data['roleTemplates'] = $this->RbacModel->getRoleTemplates();
        $data['title'] = 'Edit User - ' . ($user['fullName'] ?? 'User') . ' - myFLIGHTDATA';
        $data['active_menu'] = 'management_users';
        $data['csrf_token'] = $this->security->get_csrf_token_name();
        $data['csrf_hash'] = $this->security->get_csrf_hash();

        // User Management: VIEW = can open; EDIT+ = can edit Account & Permissions tabs
        $this->load->helper('newui');
        $data['account_tabs_editable'] = has_rbac_permission('User Management', 'EDIT');
        // Pilot Records: no access = hide tabs; VIEW = read-only; EDIT+ = can edit/upload
        $data['pilot_tabs_visible'] = $data['isPilot'] && has_rbac_permission('Pilot Records', 'VIEW');
        $data['pilot_tabs_editable'] = $data['pilot_tabs_visible'] && has_rbac_permission('Pilot Records', 'EDIT');
        $data['save_button_enabled'] = $data['account_tabs_editable'] || ($data['isPilot'] && $data['pilot_tabs_editable']);

        if ($data['isPilot']) {
            $this->load->model('PilotModel');
            $this->load->model('ClientModel');
            $this->load->model('FlightModel');
            $pilotid = (int) $user['pilotid'];
            $data['Pilot'] = $this->PilotModel->getPilotByClause(['pilotid' => $pilotid]);
            $data['FlightLimit'] = $this->PilotModel->getPilotFlightTimeLimits($pilotid);
            $data['MedicalFrequency'] = $this->FlightModel->GetMedicalFrequecy();
            $med = $this->PilotModel->getPilotReminder($pilotid, 'Pilot Medical');
            $data['PilotMedical'] = !empty($med) ? $med[0] : null;
            $data['PilotLogin'] = $this->ClientModel->getWithPilotID($pilotid);
            $data['PilotCheckList'] = $this->PilotModel->getPilotChecklist($pilotid);
            $this->load->model('AdminFileModel');
            $af = $this->AdminFileModel->get();
            $data['AdminFiles'] = !empty($af) ? $af[0] : null;
        } else {
            $data['Pilot'] = null;
            $data['FlightLimit'] = [];
            $data['MedicalFrequency'] = '';
            $data['PilotMedical'] = null;
            $data['PilotLogin'] = null;
            $data['PilotCheckList'] = null;
            $data['AdminFiles'] = null;
        }

        // Root operator: user edits themselves (user_custid == custid) — show Company Data tab, hide Permissions
        $data['is_root_operator'] = ($user_custid === $custid);
        $data['show_permissions_tab'] = !$data['is_root_operator'];
        $data['show_company_tab'] = $data['is_root_operator'];
        if ($data['show_company_tab']) {
            $this->load->model('ClientModel');
            $this->load->model('GeneralModel');
            $data['company_data'] = $this->ClientModel->getWithID($custid);
            $stateVal = $data['company_data']['state'] ?? '';
            $data['States'] = str_replace('form-control', 'form-select', $this->GeneralModel->getStates_Drp('state', $stateVal));
        } else {
            $data['company_data'] = null;
            $data['States'] = '';
        }

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Management/EditUser', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    /**
     * Assign Save — POST. Saves or updates assignment. Returns JSON.
     */
    public function AssignSave() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireAssignManage();
        if ($this->input->method() !== 'post') {
            $this->_jsonError('Method not allowed');
            return;
        }
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            $this->_jsonError('Invalid session');
            return;
        }
        $position = $this->input->post('position');
        $user_custid = (int) $this->input->post('user_custid');
        $reason = $this->input->post('reason');
        $effective = $this->input->post('effective');
        $base = $this->input->post('base');
        $reference = $this->input->post('reference');

        // Handle file upload for Reference (same pattern as MyAccount/SaveEditPilot)
        if (!empty($_FILES['reference_file']['name']) && $_FILES['reference_file']['error'] === UPLOAD_ERR_OK) {
            $config['upload_path']   = './assets/uploads';
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('reference_file')) {
                $reference = $this->upload->data()['file_name'];
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Reference file upload failed: ' . $this->upload->display_errors('', '')]);
                return;
            }
        }

        $this->load->model('RbacModel');
        $result = $this->RbacModel->saveAssignment($custid, $position, $user_custid, $reason, $effective, $base, $reference, $custid);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Assign Unassign — POST. Removes assignment. Returns JSON.
     */
    public function AssignUnassign() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireAssignManage();
        if ($this->input->method() !== 'post') {
            $this->_jsonError('Method not allowed');
            return;
        }
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            $this->_jsonError('Invalid session');
            return;
        }
        $position = $this->input->post('position');
        $reason = $this->input->post('reason');
        $this->load->model('RbacModel');
        $result = $this->RbacModel->unassignPosition($custid, $position, $reason, $custid);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * User Update — POST. Updates existing user (firstname, lastname, password, role, status, permissions).
     */
    public function UserUpdate() {
        $this->_checkAccess();
        $this->_requireSync();
        if ($this->input->method() !== 'post') {
            $this->_jsonError('Method not allowed');
            return;
        }
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            $this->_jsonError('Invalid session');
            return;
        }
        $this->load->helper('newui');
        $canEditAccount = has_rbac_permission('User Management', 'EDIT');
        $pilotid = (int) $this->input->post('pilotid');
        $canEditPilot = $pilotid > 0 && has_rbac_permission('Pilot Records', 'EDIT');
        if (!$canEditAccount && !$canEditPilot) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Permission denied: User Management or Pilot Records (EDIT) required']);
            return;
        }

        $user_custid = (int) $this->input->post('user_custid');
        $firstname = trim($this->input->post('firstname') ?? '');
        $lastname = trim($this->input->post('lastname') ?? '');
        $password = $this->input->post('password');
        $role = $this->input->post('role');
        $status = $this->input->post('status');
        $perms = $this->input->post('permissions');
        $show_in_pilot_list = $this->input->post('show_in_pilot_list');
        if (is_string($perms)) {
            $perms = json_decode($perms, true) ?: [];
        }
        // Root operator: cannot be deactivated; preserve role/permissions when Permissions tab is hidden
        if ($user_custid === $custid) {
            $status = 'Active';
            $this->load->model('RbacModel');
            $existing = $this->RbacModel->getUserById($custid, $user_custid);
            if (empty($role)) {
                $role = $existing['roleTemplate'] ?? '';
            }
            if (empty($perms)) {
                $perms = $existing['permissions'] ?? [];
            }
        }

        // When canEditPilot but !canEditAccount, firstname/lastname may be disabled (not in POST) — fetch from DB
        if ($canEditPilot && !$canEditAccount && ($firstname === '' || $lastname === '')) {
            $this->load->model('RbacModel');
            $existing = $this->RbacModel->getUserById($custid, $user_custid);
            if (!empty($existing)) {
                $firstname = $firstname !== '' ? $firstname : trim($existing['firstname'] ?? '');
                $lastname = $lastname !== '' ? $lastname : trim($existing['lastname'] ?? '');
            }
        }

        // Email duplicate check for pilots (same as SaveEditPilot)
        if ($pilotid > 0 && $canEditPilot) {
            $email = trim($this->input->post('txPilotEmail') ?? '');
            if ($email !== '') {
                $this->db->where('email', $email);
                $this->db->where('pilotid !=', $pilotid);
                $this->db->where('accounttype', 2);
                $echeck = $this->db->get('clientinfo')->result();
                if (!empty($echeck)) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => false, 'message' => 'This Email-Id/username is already registered with us, please enter another Email-Id']);
                    return;
                }
            }
        }

        $result = ['success' => true, 'message' => 'User updated.'];
        if ($canEditAccount) {
            $updateData = [
                'firstname' => $firstname,
                'lastname' => $lastname,
                'password' => $password,
                'role' => $role,
                'status' => $status,
                'permissions' => $perms,
            ];
            if ($canEditPilot) {
                $updateData['show_in_pilot_list'] = $show_in_pilot_list !== null && $show_in_pilot_list !== '' ? (int) $show_in_pilot_list : null;
            }
            $this->load->model('RbacModel');
            $result = $this->RbacModel->updateUser($custid, $user_custid, $updateData);
        }

        if ($result['success'] && $canEditPilot) {
            $this->_savePilotData($user_custid, $pilotid, $firstname, $lastname);
        }

        // Save company data when root operator edits themselves
        if ($result['success'] && $user_custid === $custid && $canEditAccount) {
            $cname = trim($this->input->post('txCName') ?? '');
            $add1 = trim($this->input->post('txAddress1') ?? '');
            $add2 = trim($this->input->post('txAddress2') ?? '');
            $city = trim($this->input->post('txCity') ?? '');
            $state = trim($this->input->post('state') ?? '');
            $zip = trim($this->input->post('txZip') ?? '');
            $phone = trim($this->input->post('txPhone') ?? '');
            $mobile = trim($this->input->post('txMobile') ?? '');
            $fax = trim($this->input->post('txFax') ?? '');
            $faaCertNo = preg_replace('/[^A-Za-z0-9]/', '', $this->input->post('txFaaCertNumber') ?? '');
            $companyData = [
                'companyname'     => $cname,
                'address1'        => $add1,
                'address2'        => $add2,
                'city'            => $city,
                'state'           => $state,
                'zip'             => $zip,
                'phone'           => $phone,
                'cell'            => $mobile,
                'fax'             => $fax,
                'faa_cert_number' => $faaCertNo,
            ];
            $this->load->model('ClientModel');
            $this->ClientModel->update($companyData, $custid);
        }

        // When editing current user (self), refresh session so MyProfile shows updated data
        if ($result['success'] && $user_custid === $custid) {
            $this->load->model('ClientModel');
            $ndata = $this->ClientModel->getWithID($custid);
            if (!empty($ndata)) {
                $this->session->unset_userdata('AccountObject');
                $this->session->set_userdata('AccountObject', $ndata);
            }
        }

        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * Save pilot-specific data (pilot_info, clientinfo email, medical, flight limits).
     * Called from UserUpdate when user is a pilot.
     */
    private function _savePilotData($user_custid, $pilotid, $firstname, $lastname) {
        $this->load->model('PilotModel');
        $this->load->model('ClientModel');
        $this->load->model('GeneralModel');
        $email = $this->input->post('txPilotEmail');
        $password = $this->input->post('password');
        $address = $this->input->post('address');
        $city = $this->input->post('city');
        $state = $this->input->post('state');
        $zip = $this->input->post('zip');
        $employee_id = $this->input->post('employee_id');
        $department = $this->input->post('txDepartment');
        $type_rating = $this->input->post('type_rating');
        $hdate = $this->GeneralModel->FixDateFormat($this->input->post('dtHireDate'));
        $THPTS = $this->input->post('txTTPrior');
        $TH12 = $this->input->post('txHF12Months');
        $TH6 = $this->input->post('txHF6Months');
        $TH3 = $this->input->post('txHF3Months');
        $TH2 = $this->input->post('txTR2Months');
        $ftLType = $this->input->post('rdFlightType');
        $oldLimit = $this->input->post('OldLimitType');
        $ofile = $this->input->post('hdnFile');
        $flname = $ofile;
        if (!empty($_FILES['flPilot']['name']) && $_FILES['flPilot']['error'] === UPLOAD_ERR_OK) {
            $config['upload_path'] = './assets/uploads';
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);
            if ($this->upload->do_upload('flPilot')) {
                $flname = $this->upload->data()['file_name'];
            }
        }
        $pilotData = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'pilotfile' => $flname,
            'totalhourspriortosignup' => $THPTS,
            'totalhours12monthsprior' => $TH12,
            'totalhours6monthsprior' => $TH6,
            'totalhours3monthsprior' => $TH3,
            'totalrest2monthsprior' => $TH2,
            'flighttimelimittype' => $ftLType,
            'datecreated' => $hdate,
            'address' => $address,
            'city' => $city,
            'state' => $state,
            'zip' => $zip,
            'employee_id' => $employee_id,
            'dep' => $department,
            'type_rating' => $type_rating,
        ];
        $this->PilotModel->updatePilotInfo($pilotData, $pilotid);
        $ciData = ['firstname' => $firstname, 'lastname' => $lastname, 'email' => $email];
        if ($password !== '') {
            $ciData['password'] = $password;
        }
        $this->ClientModel->updateByPilotId($ciData, $pilotid);
        if ($ftLType != $oldLimit) {
            $this->db->where('pilot_id', $pilotid)->delete('pilotflighttimelimits');
            if ($ftLType < 3) {
                $this->PilotModel->InsertPredefinedFLimit($pilotid, $ftLType);
            } else {
                $climits = $this->input->post('CustomLimits');
                if (!empty($climits) && is_array($climits)) {
                    foreach ($climits as $l) {
                        $l = is_array($l) ? $l : [];
                        if (empty($l['FrequencyType']) && empty($l['Frequency']) && empty($l['Limit'])) {
                            continue;
                        }
                        $dt = [
                            'pilot_id' => $pilotid,
                            'limit_type_id' => 3,
                            'frequency_type' => $l['FrequencyType'] ?? '',
                            'frequency' => $l['Frequency'] ?? '',
                            'limits' => $l['Limit'] ?? '',
                        ];
                        $this->PilotModel->InsertFlightLimit($dt);
                    }
                }
            }
        } else {
            $climits = $this->input->post('CustomLimits');
            if (!empty($climits) && is_array($climits)) {
                $this->load->model('FlightModel');
                foreach ($climits as $l) {
                    $l = is_array($l) ? $l : [];
                    $lid = (int) ($l['ID'] ?? 0);
                    $dt = [
                        'pilot_id' => $pilotid,
                        'limit_type_id' => 3,
                        'frequency_type' => $l['FrequencyType'] ?? '',
                        'frequency' => $l['Frequency'] ?? '',
                        'limits' => $l['Limit'] ?? '',
                    ];
                    if ($lid > 0) {
                        $this->FlightModel->UpdatePilotFlightLimit($dt, $lid);
                    } elseif (!empty($dt['frequency_type']) || !empty($dt['frequency']) || !empty($dt['limits'])) {
                        $this->PilotModel->InsertFlightLimit($dt);
                    }
                }
            }
        }
        $medFreqType = $this->input->post('rdFreqType');
        $medFreq = $this->input->post('medFrequecyType');
        if (empty($medFreq)) {
            $medFreq = 12;
        }
        $medDueDate = $this->GeneralModel->FixDateFormat($this->input->post('dtMDuedate'));
        $medComment = $this->input->post('txComments');
        $completed = $medDueDate;
        $medFreqType = 'Date';
        if ($medFreq !== '' && $medDueDate !== '') {
            if ($medFreqType === 'NextDue') {
                $medFreq = 0;
                $medFreqType = 'Due Date';
            } else {
                $medFreqType = 'Date';
                $ndate = \DateTime::createFromFormat('Y/m/d', $medDueDate);
                if ($ndate) {
                    $ndate->modify('+' . (int) $medFreq . ' Month');
                    $medDueDate = $ndate->format('Y-m-d');
                }
            }
            $reminder = $this->PilotModel->getPilotReminder($pilotid, 'Pilot Medical');
            $date = date('Y-m-d H:i:s');
            if (empty($reminder)) {
                $mdata = [
                    'pilotid' => $pilotid,
                    'reportid' => 1,
                    'type' => 'Pilot Medical',
                    'completed' => $completed,
                    'due' => $medDueDate,
                    'alertdays' => '30',
                    'comment' => $medComment,
                    'lastupdated' => $date,
                    'frequencytype' => $medFreqType,
                    'frequency' => $medFreq,
                    'itemtype' => 'Pilot Medical',
                    'appliestoaircraft' => '',
                    'track' => '',
                ];
                $this->PilotModel->InsertPilotReminder($mdata);
            } else {
                $mdata = [
                    'completed' => $completed,
                    'due' => $medDueDate,
                    'comment' => $medComment,
                    'lastupdated' => $date,
                    'frequencytype' => $medFreqType,
                    'frequency' => $medFreq,
                ];
                $this->PilotModel->UpdatePilotReminder($mdata, $reminder[0]->id);
            }
        }
        $ckData = [
            'ck_basic_indoc' => $this->input->post('ck_basic_indoc'),
            'ck_initial_ground' => $this->input->post('ck_initial_ground'),
            'ck_initial_flight' => $this->input->post('ck_initial_flight'),
            'ck_hamzat' => $this->input->post('ck_hamzat'),
            'ck_drug' => $this->input->post('ck_drug'),
            'ck_security' => $this->input->post('ck_security'),
            'ck_ground_ins' => $this->input->post('ck_ground_ins'),
            'ck_flight_ins' => $this->input->post('ck_flight_ins'),
            'ck_check_pilot' => $this->input->post('ck_check_pilot'),
            'ck_dir_of_safety' => $this->input->post('ck_dir_of_safety'),
            'ck_dir_of_operations' => $this->input->post('ck_dir_of_operations'),
            'ck_chief_pilot' => $this->input->post('ck_chief_pilot'),
            'ck_dir_of_maint' => $this->input->post('ck_dir_of_maint'),
            'ck_pilot_duty' => $this->input->post('ck_pilot_duty'),
            'ck_rec_training' => $this->input->post('ck_rec_training'),
            'ck_rec_checking' => $this->input->post('ck_rec_checking'),
            'ck_flight_ins_check' => $this->input->post('ck_flight_ins_check'),
            'ck_maint_hamzat' => $this->input->post('ck_maint_hamzat'),
            'chk_cert_com' => $this->input->post('chk_cert_com'),
            'chk_cert_atp' => $this->input->post('chk_cert_atp'),
            'chk_cert_fli' => $this->input->post('chk_cert_fli'),
            'chk_qual_audit' => $this->input->post('chk_qual_audit'),
            'chk_proof_drug' => $this->input->post('chk_proof_drug'),
        ];
        $this->PilotModel->updateCheckList($ckData, $pilotid);
    }

    /**
     * User Set Status — POST. Activate or deactivate user.
     */
    public function UserSetStatus() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireUserManage();
        if ($this->input->method() !== 'post') {
            $this->_jsonError('Method not allowed');
            return;
        }
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            $this->_jsonError('Invalid session');
            return;
        }
        $user_custid = (int) $this->input->post('user_custid');
        $active = (int) $this->input->post('active');
        // Root operator cannot be deactivated
        if ($user_custid === $custid && $active === 0) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Root operator cannot be deactivated.']);
            return;
        }
        $this->load->model('RbacModel');
        $result = $this->RbacModel->setUserStatus($custid, $user_custid, $active);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    /**
     * User Save (Add) — POST. Creates new user.
     */
    public function UserSave() {
        $this->_checkAccess();
        $this->_requireSync();
        $this->_requireUserManage();
        if ($this->input->method() !== 'post') {
            $this->_jsonError('Method not allowed');
            return;
        }
        $sobj = $this->session->userdata('AccountObject');
        $custid = isset($sobj['custid']) ? (int) $sobj['custid'] : 0;
        if ($custid <= 0) {
            $this->_jsonError('Invalid session');
            return;
        }
        $firstname = $this->input->post('firstname');
        $lastname = $this->input->post('lastname');
        $email = $this->input->post('email');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $role = $this->input->post('role');
        $status = $this->input->post('status');
        $pilot_account = (int) $this->input->post('pilot_account');
        $employee_id = $this->input->post('employee_id');
        $department = $this->input->post('department');
        $show_in_pilot_list = (int) $this->input->post('show_in_pilot_list');
        $this->load->model('RbacModel');
        $result = $this->RbacModel->addUser($custid, [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'username' => $username,
            'password' => $password,
            'role' => $role,
            'status' => $status,
            'pilot_account' => $pilot_account,
            'employee_id' => $employee_id !== null ? trim($employee_id) : '',
            'department' => $department !== null ? trim($department) : '',
            'show_in_pilot_list' => $show_in_pilot_list,
        ]);
        header('Content-Type: application/json');
        echo json_encode($result);
    }

    private function _jsonError($msg) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => $msg]);
    }
}
