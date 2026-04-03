<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;
class Backup extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('AuthenticationModel');
        $this->load->model('FlightModel');
        $this->load->model('PilotModel');
        $this->load->model('AircraftModel');
        $this->load->model('PilotAircraft');
        $this->load->model('PilotLeg');
        $this->load->model('CurrencyModel');
        $this->load->model('EmptyLegModel');
        $this->load->model('LegTypeModel');
        $this->load->model('DutyTimeModel');
        $this->load->model('CrewPosition');
        $this->load->model('EmailModel');
        $this->load->model('PayMoneyModel');
        $this->load->model('GeneralModel');
		$this->load->model('TokenModel');
        //CurrencyModel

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
	public function Flight()
    {
        $this->CheckAccess();
        $data['logbook'] = '';
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA flight logs';
        $this->load->view('MyAccount/header', $data);

        $data['PilotID'] = $this->input->get('pilotid');
        $data['Type'] = $this->input->get('type');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $data['PilotID'], '');
        if($sobj['accounttype'] == '2')
        {
            $data['PilotID'] = $sobj['pilotid'];
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $data['PilotID'], '');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
		//$data['LegTypes'] = $this->LegTypeModel->getOperatorLType_DrpName($sobj['custid'], 'drpLegType', '', '');
		$data['LegTypes'] = $this->LegTypeModel->getOperatorLType_List($sobj['custid'], '');
        $this->load->view('MyAccount/Flightbkup', $data);
        $this->load->view('MyAccount/footer');

    }
    public function dutytimes()
    {
        $data['flightduty'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA flight duty';
        $this->load->view('MyAccount/header', $data);
        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
		
		$associativeArray = array();


    global $associativeArray;
	$pilots = $this->PilotModel->getPilotsByCustID($sobj['custid'], array("isarchived"=>0, "custid"=>$sobj['custid']));
        $AllLimits = array();
		
        if($sobj['accounttype'] == 1)
        {
            foreach($pilots as $p)
            {
                $limit = $this->PilotModel->CheckPilotFlightTimeLimits($p['pilotid']);
				 $associativeArray[$p['pilotid']][] = $limit ;
                foreach($limit as $l)
                {
                    $AllLimits[] = $l;
                }
            }
        }

		$data['pilotsArr']=$associativeArray;
		
		
        $this->load->view('MyAccount/dutybkup', $data);
        $this->load->view('MyAccount/footer');
    }
public function Customers()
	{
		$data=array();
		
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
				 $data['title'] = 'myFLIGHTDATA Customers';
		  $this->load->view('MyAccount/header', $data);
		  $this->load->view('MyAccount/Customersbkup', $data);
        $this->load->view('MyAccount/footer');

    	}
}
