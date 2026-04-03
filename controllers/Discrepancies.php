<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Discrepancies extends CI_Controller {
public function __construct() {
parent::__construct();
        $this->load->helper('form'); 
		   $this->load->library('pdf');///generate pdf
$this->load->model(['DiscrepancyModel','AircraftStatusModel','AuditModel']);
   $this->load->model('AircraftModel');
// require Pilot role
}


public function create_form($flight_log_id=0) {
			
		$flight =123;// $this->FlightLogModel->find($flight_log_id);
		$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');

		//$this->load->view('MyAccount/header', $data);
		$data['Aircrafts'] = $this->AircraftModel->getAircraftDrpDescp_WithValue($sobj['custid'], 'tail_number', '', 'AircraftChanged()');

		$this->load->view('discrepancies/create', $data);
	//	$this->load->view('MyAccount/footer');

}

public function view_disc($flight_log_id=0) {
			
		$flight =123;// $this->FlightLogModel->find($flight_log_id);
		$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');

		//$this->load->view('MyAccount/header', $data);
		$data['Aircrafts'] = $this->AircraftModel->getAircraftDrpDescp_WithValue($sobj['custid'], 'tail_number', '', 'AircraftChanged()');

		$this->load->view('discrepancies/disc_dashboard', $data);
	//	$this->load->view('MyAccount/footer');

}


    public function CheckAccess()
    {

        $this->load->library('session');
        $access = $this->session->userdata("AccountAccess");
        if(!isset($access) || $access===FALSE)
        {
            redirect('MyAccount/Login');
        }
    }

public function store() {
	//error_reporting(-1);
		//ini_set('display_errors', 1);
		$data = $this->input->post();
		$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');

		$disc_id = $this->DiscrepancyModel->create($data, $sobj['pilotid'],$sobj['custid']); // 1 = user_id stub


		// auto-ground + lock
		$this->AircraftStatusModel->set_status($data['tail_number'], 'GROUNDED');
		//$this->FlightLogModel->lock($data['flight_log_id']);


	//	$this->AuditModel->log('discrepancy', $disc_id, 'create', $data, 1);


		redirect('discrepancies/');
}
public function index() {
	$this->CheckAccess();

	$sobj = $this->session->userdata('AccountObject');
    $data['discrepancies'] = $this->DiscrepancyModel->all_open($sobj['pilotid']);
	 if($sobj['accounttype']== 1)
        {
	    $data['discrepancies'] = $this->DiscrepancyModel->all_open_op($sobj['custid']);
	$this->load->view('MyAccount/header', $data);
    $this->load->view('discrepancies/list', $data);
	$this->load->view('MyAccount/footer');
		}
		else {
	
	$this->load->view('MyAccount/header', $data);
    $this->load->view('discrepancies/list', $data);
	$this->load->view('MyAccount/footer');
		}
}
public function op_index() {
	$this->CheckAccess();

	$sobj = $this->session->userdata('AccountObject');

}
}