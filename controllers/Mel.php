<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Mel extends CI_Controller {
public function __construct() {
parent::__construct();
 $this->load->helper('form'); 
		   $this->load->library('pdf');///generate pdf
		       $this->load->helper('mel'); // ✅ add this line
			   $this->load->library('session');
$this->load->model(['MelModel','DiscrepancyModel','MelLibraryModel','FlightLogModel','AircraftStatusModel','AuditModel']);
// require Operator role
}


public function create($discrepancy_id) 
{
		$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');

		$this->load->view('MyAccount/header', $data);
		$disc = $this->DiscrepancyModel->find($discrepancy_id);
		$items = $this->MelLibraryModel->current_items();
		$this->load->view('mel/create_deferral', compact('disc','items'));
		$this->load->view('MyAccount/footer');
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


public function store() 
{

		$p = $this->input->post();
		$catA_days = $this->MelModel->get_catA_interval($p['mel_item_id']);
		$p['due_date'] = mel_due_date($p['category'], $p['start_date'], $catA_days);

		$sobj = $this->session->userdata('AccountObject');

		if($sobj['accounttype']== 1)
		{
		$user_id = $sobj['custid'];
		}	
		$id = $this->MelModel->create_deferral($p, $user_id,$user_id);
		//$this->AuditModel->log('mel_deferral',$id,'create',$p,1);

		redirect('mel/show/'.$id);
}


public function show($id) {
		$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');
		$data['title'] = 'myFLIGHTDATA Mel';
				 $data['breadcrumbs'] = [
            ['label' => 'Mel', 'url' => '']// Link for Scheduling
            
        ];
$def = $this->MelModel->detail($id);
	$this->load->view('MyAccount/header', $data);
$this->load->view('mel/show', compact('def'));
$this->load->view('MyAccount/footer');
}


public function active() {
	$sobj = $this->session->userdata('AccountObject');

		if($sobj['accounttype']== 1)
		{
		$user_id = $sobj['custid'];
		}	
$deferrals = $this->MelModel->active_list($user_id);
$this->load->view('MyAccount/header', $data);
$this->load->view('mel/active', compact('deferrals'));
$this->load->view('MyAccount/footer');
}


public function history() {
$history = $this->MelModel->history_list();
$this->load->view('MyAccount/header', $data);
$this->load->view('mel/history', compact('history'));
$this->load->view('MyAccount/footer');
}
public function extend($id) {
	
	$sobj = $this->session->userdata('AccountObject');
   // $data['discrepancies'] = $this->DiscrepancyModel->all_open($sobj['pilotid']);
	 if($sobj['accounttype']== 1)
        {
	    $user_id = $sobj['custid'];
		}	
    $this->load->helper(['form','url']);
    $this->load->library(['form_validation','upload']);
  

    if ($this->input->method() === 'post') {
        $this->form_validation->set_rules('reason','Reason','required|min_length[5]');
        $this->form_validation->set_rules('new_due_date','New Due Date','required');

        if ($this->form_validation->run() === FALSE) {
            $def = $this->MelModel->detail($id);
			 $this->load->view('MyAccount/header',$data);
            $this->load->view('mel/extend', compact('def'));
			 $this->load->view('MyAccount/footer');
            return;
        }
/* 
        // Handle FAA doc upload
        $config['upload_path']   = FCPATH.'uploads/mel/fsdo_docs/';
        $config['allowed_types'] = 'pdf|jpg|jpeg|png';
        $config['max_size']      = 8192;
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('fsdo_doc')) {
            $this->session->set_flashdata('error', $this->upload->display_errors());
            redirect('mel/extend/'.$id);
        } */

        $file ='none';// $this->upload->data('file_name');

        $this->MelModel->extend_deferral(
            $id,
            $this->input->post('new_due_date'),
            $this->input->post('reason'),
            $file,
            $user_id // current operator user
        );

      /*   $this->AuditModel->log('mel_deferral', $id, 'extend', [
            'new_due_date'=>$this->input->post('new_due_date'),
            'reason'=>$this->input->post('reason'),
            'fsdo_doc'=>$file
        ], $this->auth->id()); */

        $this->session->set_flashdata('success','MEL deferral extended.');
        redirect('mel/show/'.$id);
    } else {
        $def = $this->MelModel->detail($id);
        $this->load->view('MyAccount/header',$data);
        $this->load->view('mel/extend', compact('def'));
        $this->load->view('MyAccount/footer');
    }
}
public function close($id) {
    $this->load->helper(['form','url']);
    $this->load->library(['form_validation']);
    $this->load->model('MelModel');
	$sobj = $this->session->userdata('AccountObject');
   // $data['discrepancies'] = $this->DiscrepancyModel->all_open($sobj['pilotid']);
	 if($sobj['accounttype']== 1)
        {
	    $user_id = $sobj['custid'];
		}	
    if ($this->input->method() === 'post') {
        $this->form_validation->set_rules('close_notes','Close Notes','required|min_length[5]');

        if ($this->form_validation->run() === FALSE) {
            $def = $this->MelModel->detail($id);
            $this->load->view('mel/close', compact('def'));
            return;
        }

        $this->MelModel->close_deferral(
            $id,
            $this->input->post('close_notes'),
            $user_id // current operator user
        );

        $this->AuditModel->log('mel_deferral', $id, 'close', [
            'notes'=>$this->input->post('close_notes')
        ], $user_id);

        $this->session->set_flashdata('success','MEL deferral closed successfully.');
        redirect('mel/deferral/'.$id);
    } else {
        $def = $this->MelModel->detail($id);
        $this->load->view('MyAccount/header',$data);
        $this->load->view('mel/close', compact('def'));
        $this->load->view('MyAccount/footer');
    }
}
}