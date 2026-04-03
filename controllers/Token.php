<?php
defined('BASEPATH') OR exit('No direct script access allowed');
require APPPATH . '/libraries/REST_Controller.php';
use Restserver\Libraries\REST_Controller;
class Token extends CI_Controller {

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
		
		public function api()
		{
			
			
		if(!(isset($info['token'])))	
			$info=$this->createToken();
			
			// Redirect to Website B with token

		$site='';
		if(isset($_REQUEST["upgrade"]) && $_REQUEST["upgrade"]=="yes")
		{
			$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');
		$this->db->set('plan', 'advance');
		$this->db->where('custid', $sobj['custid']); // Add your condition
		$this->db->update('clientinfo');
		$_SESSION['AccountObject']['plan']="advance";

		}
		if($_REQUEST["site"]=="cass")
		{		$site="https://part135cass.com/login/api"	;
			$loc="?token=" . $info['token'];
		header("Location:https://part135cass.com/login/api".$loc);
		}
		else if($_REQUEST["site"]=="sms"){
			
			$site="https://part135sms.com/"	;
	$loc="?token=" . $info['token'];
		header("Location:https://part135sms.com/login/api".$loc);
		}
        //return redirect()->to($site.'?token=' . $info['token']);
	
    exit();
		}

		public function createToken()
		{
		$this->CheckAccess();

		$sobj = $this->session->userdata('AccountObject');
		//var_dump($sobj);
		
		//var_dump(  $this->activeToken()); die;
		if($sobj['accounttype']== 1)
		{
			
			
		$info=$this->activeToken();
			//var_dump($info[0]->token);die; 
		if((isset($info[0]->token)))	
		{	//return $info;
		$details = array("operatorid"=>$info[0]->operatorid, "token"=>$info[0]->token,  'expires_at' => $info[0]->expires_at);
		return $details;
		}	
		else {
		// Generate token
		$token = bin2hex(random_bytes(32));
		$data = array("operatorid"=>$sobj['custid'], "token"=>$token,  'expires_at' => date('Y-m-d H:i:s', strtotime('+10 hour')));
		$id = $this->TokenModel->insert($data);
		//var_dump($id);die;
		return $data;
		}
		}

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
		public function activeToken()
		{
			$this->CheckAccess();

			$sobj = $this->session->userdata('AccountObject');
			$info=array("operatorid"=>$sobj['custid']);

			$id = $this->TokenModel->getToken($info); 
			return $id;
		//var_dump($id);die;
		}



		public function validate()
		{
			    // Get JSON input from the request


		// Get the raw POST data
		$rawPostData = file_get_contents('php://input');
		$_data = json_decode($rawPostData, true);
		//echo ($data["token"]);
		$info=array("token"=>$_data["token"]);


		$tokenData = $this->TokenModel->validateToken($info);
		$data=$custInfo=null;
		if(isset($tokenData[0]->token)){
		$data=$tokenData[0];
		$custInfo=$this->TokenModel->clientInfo($tokenData[0]->operatorid);
		
		}
		else {
		echo json_encode(['success' => true, 'details' => "Token is expired"]);
		exit;

		
		}
		//var_dump($tokenData);
		// Check if the token is provided
		if (!isset($_data['token'])) {
		http_response_code(400);
		echo json_encode(['status' => 400, 'error' => 'Token not provided']);
		exit;
		}

		echo json_encode(['success' => true, 'details' => $custInfo[0]]);
		exit;

		
		/* $data = var_dump(json_decode($_REQUEST));//$this->request->getJSON();
		 return json_encode(array(['success' => true, 'username' => $data]));
		if (!isset($data->token)) {
		return json_encode(['success' => true, 'username' => $data]);
		}

		$token = $data->token;
		$tokenData = $this->TokenModel->validateToken($token);

		if ($tokenData) {
		//return json_encode(['success' => true, 'username' => $tokenData['username']]);
		return json_encode(['success' => true, 'username' => $data]);
		} else {
	return json_encode(['success' => true, 'username' => $data]);
		} */
		}

}
