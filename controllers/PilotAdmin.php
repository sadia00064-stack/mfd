<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PilotAdmin extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('CrewPosition');
        $this->load->model('ClientModel');
        $this->load->model('PilotModel');
        $this->load->model('CarierModel');
        $this->load->model('LegTypeModel');
        $this->load->model('AlertEmailModel');
        $this->load->model('EmailModel');
        $this->load->model('PilotAircraft');
        $this->load->model('GeneralModel');
        $this->load->model('ClientOrderModel');
        $this->load->model('EncryptionModel');
        //EncryptionModel
    }
    
    public function Index()
    {
        redirect('PilotAdmin/MyProfile');
    }
    
    public function MyProfile()
    {
        $data['pilotadmin'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        $this->load->view('MyAccount/header', $data);
        $this->load->view('PilotAdmin/myprofile', $data);
        $this->load->view('MyAccount/footer');
    }
    
    
    public function SaveProfile()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        if($this->input->post('txEmail') != '')
        {
            
            $email = $this->input->post('txEmail');
            $password = $this->input->post('txPassword');
            
            $data = array("email"=>$email, "password"=>$password);
            $this->ClientModel->update($data, $sobj['custid2']);
            
            //Refresn session object 
            $ndata = $this->ClientModel->getWithID($sobj["custid2"]);
            
            $atype = 'Pilot';
            //If pilot, get real customer id 
//            var_dump($sobj);
            $p = $this->PilotModel->getPilotByClause(array("pilotid"=>$ndata['pilotid']));
            $ndata['custid2'] = $ndata['custid']; 
            $ndata['custid'] = $p->custid; 
            //Set pilot real name (quite stupid)
            $ndata['pfirstname'] = $p->firstname; 
            $ndata['plastname'] = $p->lastname; 
            
            $this->load->library('session');
            $this->session->unset_userdata('AccountObject');
            $this->session->set_userdata("AccountObject",$ndata);
            
            echo 'Success';
        }
        else 
        {
            echo 'No record passed';
        }
    }
    
    public function CheckAccess()
    {
        
        $this->load->library('session');
        $access = $this->session->userdata("AccountAccess");
        if(!isset($access))
        {
            redirect('MyAccount/Login');
        }
    }
    public  function Logout()
    {
        $this->load->library('session');
        $this->session->unset_userdata('AccountAccess');
        $this->session->unset_userdata('AccountObject');
        redirect('MyAccount/Login');
    }
}
