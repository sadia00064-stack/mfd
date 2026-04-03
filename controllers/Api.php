<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');
//include Rest Controller library
require APPPATH . '/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;
/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Users
 *
 * @author CLASSIC
 */
class  Api extends REST_Controller {

    public $pilot;
    public $operator;
    public function __construct() {
        parent::__construct();
        //load user model
        $this->load->model('PilotModel');
        $this->load->model('ApiKeyModel');
		  $this->load->model('MessageModel');
    }

    public function Index()
    {
        echo 'here';
    }
    public function SignIn_post()
    {
        $this->load->model('ClientModel');

        if(empty($this->post('email')) || empty($this->post('pass')) )
        {
            $this->response("No credential passed", 400);
            exit;
        }

        //Fetch client record by credential
        $client = $this->ClientModel->ApiLogin($this->post('email') ,  $this->post('pass'));

        if(sizeof($client) == 0){
            $this->response('Invalid Credential', 400);
            exit;
        }

        $result = $this->PilotModel->getPilotByClause(array('email' => $client[0]->email));

        if($result)
        {
            //Get the api key and append it to the result
            $date = date('Y-m-d H:i:s');
            $key = $this->ApiKeyModel->getByClause(array('pilotid'=>$result->pilotid));
            if(sizeof($key) == 0)
            {
                //Create record
                $ky = uniqid($result->pilotid,FALSE);
                $data = array('pilotid'=>$result->pilotid, 'user_id'=>$result->pilotid,
                'level'=>2, 'usertype'=>'Pilot', 'date_created'=>$date, 'key'=>$ky);
                $this->ApiKeyModel->insert($data);
                //Add Key to pilot object
                $result->apikey = $ky;
            }
            else
            {
                $key =  $key[0];
                //Add Key to pilot object
                $result->apikey = $key->key;
            }

            $this->response($result, 200);
			exit;
        }
        else
        {
            $this->response('Invalid Credential', 400);
            exit;
        }
    }

	function stringToArray($name, $value)
	{
		return array($name=>$value);
	}

    public function Directories_get()
    {

        $this->load->model('DirectoryAssignment');
        $this->load->model('FileModel');

        $pid = $this->get('pilot');
        $opid = $this->get('operator');

        //Get directories for the pilot
        $dirs = $this->DirectoryAssignment->getByClause(array('pilotid'=>$pid, 'operatorid'=>$opid));
      
        $Files = array();
		if(count($dirs)>0){ ///added for exception if no files
        foreach($dirs as $dir)
        {
            $fls = $this->FileModel->getByClause(array('directoryid'=>$dir->directoryid, 'operatorid'=>$opid));
            $Files[] =  array( 'DirectoryName'=>$dir->directoryname,'datedownload'=>$dir->datedownload, 'Files'=>$fls) ;
        }

        $this->response($Files, REST_Controller::HTTP_OK);
        exit;
		}
		else 
		{
			 $this->response($Files, REST_Controller::HTTP_NO_CONTENT);
        exit;
			}
		

    }

  public function DirectoriesDownload_get()
    {

        $this->load->model('DirectoryAssignment');
        $this->load->model('FileModel');

        $pid = $this->get('pilot');
        $directoryid = $this->get('directoryid');
        $id = $this->get('id');
       // $opid = $this->get('operator');
		  $dirs = $this->DirectoryAssignment->directoryFileDownoload($directoryid,$pid);
		  $results = $this->DirectoryAssignment->directoryFileRead($id);
		  //var_dump($dirs);
		    $this->response($dirs, REST_Controller::HTTP_OK);
        exit;
	}

    /********************************************************Currencies, Trainings and Schedules****************************************/
    public function MyCurrencies_get(){
        $pid = $this->get('pilot');
        $opid = $this->get('operator');

        if(!isset($pid)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        // $currency = $this->PilotModel->getPilotRecordCurrency($opid, $pid, 'Pilot Currency');
        $currency = $this->PilotModel->getPilotRemindersByClauses('', $pid, 'Pilot Currency');
        $this->response($currency, REST_Controller::HTTP_OK);
        exit;
    }

 public function MyNotes_get(){
        $pid = $this->get('pilot');
        $opid = $this->get('operator');

        if(!isset($pid)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        // $currency = $this->PilotModel->getPilotRecordCurrency($opid, $pid, 'Pilot Currency');
        
		$messages=$this->MessageModel->getByClause(array("pilotid"=>$pid));
        $this->response($messages, REST_Controller::HTTP_OK);
        exit;
    }
	public function MyNotesUpdate_get(){
       // $pid = $this->get('pilot');
       // $opid = $this->get('operator');
        $id = $this->get('id');

        if(!isset($id)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        // $currency = $this->PilotModel->getPilotRecordCurrency($opid, $pid, 'Pilot Currency');
        $response=array();
		$response['result']=$this->MessageModel->update(array("ifread"=>1),$id);
        $this->response($response, REST_Controller::HTTP_OK);
        exit;
    }

public function fileDownload_get()
{
	  $id = $this->get('id');

        if(!isset($id)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        // $currency = $this->PilotModel->getPilotRecordCurrency($opid, $pid, 'Pilot Currency');
        $response=array();
		$response['result']= "true";//$this->MessageModel->update(array("ifread"=>1),$id);
        $this->response($response, REST_Controller::HTTP_OK);
        exit;
	
}

    public function MyTrainings_get(){
        $pid = $this->get('pilot');
        $opid = $this->get('operator');

        if(!isset($pid)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        $training = $this->PilotModel->getPilotRemindersByClauses('', $pid, 'Pilot Qualifications');

        $this->response($training, REST_Controller::HTTP_OK);
        exit;
    }


    public function MySchedules_get(){

        $this->load->model('PilotLeg');
        $pid = $this->get('pilot');
        $opid = $this->get('operator');

        if(!isset($pid)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        $schedules = $this->PilotLeg->getScheduledFlightName_Data($opid, $pid);

        $this->response($schedules, REST_Controller::HTTP_OK);
        exit;
    }


    /******************************************************************Flight Log ************************************************/
    public function FlightLogData_get(){
        $this->VerifyRequest();
        $this->load->model('CurrencyModel');
        $this->load->model('CrewPosition');
        $this->load->model('AircraftModel');
        $this->load->model('LegTypeModel');
        $curr = $this->CurrencyModel->getPilotCurrencyForAPI($this->pilot); //should not show NVG  options
        $cpos = $this->CrewPosition->getCrewPositionForAPI($this->operator);
        $airc = $this->AircraftModel->getAircraftForAPI($this->operator);
        $leg = $this->LegTypeModel->getOperatorLegTypes($this->operator);

        $data = array('Currencies' => $curr, 'CrewPositions' => $cpos, 'Aircrafts' =>$airc, 'LegTypes' => $leg);
        $this->response($data, REST_Controller::HTTP_OK);
    }


    public function VerifyFlightLimits_post(){
        $this->VerifyPost();
        $this->load->model('FlightModel');
        $data = $this->post();
        $data['custid'] = $this->operator;

        $raw = $this->FlightModel->VerifyLimits($data);
        $response =  array();
        if(sizeof($raw) > 1){
            $response = $raw[0];
            $response['Available'] = $raw[1]['available'];
        }
        $this->response($response, REST_Controller::HTTP_OK);
    }



    public function SaveLeg_post(){
        $this->VerifyPost();
        $this->load->model('FlightModel');
        $data = $this->post();
        $data['custid'] = $this->operator;

        $response = $this->FlightModel->SaveLegForAPI($data);

        if($response['Check'] == false){
            $this->response($response, 400);
            exit();
        }
        $this->response($response, REST_Controller::HTTP_OK);
        exit();
    }


    private function VerifyRequest(){

        $this->pilot = $this->get('pilot');
        $this->operator  = $this->get('operator');
        if(!isset($this->pilot)){
            $this->response('No Pilot sent', 400);
            exit;
        }
    }

    private function VerifyPost(){

        $this->pilot = $this->post('request_pilot');
        $this->operator  = $this->post('request_operator');
        if(!isset($this->pilot)){
            $this->response('No Pilot sent', 400);
            exit;
        }
    }

}