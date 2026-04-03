<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('ClientModel');
        $this->load->model('OrderModel');
        $this->load->model('AircraftModel');
        $this->load->model('AuthenticationModel');
        $this->load->model('ContactModel');
        //
    }

    public function Login()
    {
        $msg = "";
        if($this->input->post('username') != null)
        {

            $uname = $this->input->post('username');
            $pword = $this->input->post('password');

            $user = $this->AuthenticationModel->LoginAdmin($uname, $pword);
            if($user != null)
            {
                $this->load->library('session');
                $this->session->set_userdata("AdminAccess",TRUE);
                $this->session->set_userdata("AdminObject",$user);
                redirect('Admin/ManageClients');
            }
            else
            {
                $msg = 'Invalid username or password';
            }
        }

        $data['status'] = $msg;
        $this->load->view('Admin/Login', $data);

    }

    public function Index()
    {
        redirect('Admin/ManageClients');
    }

    public function ManageClients()
    {
        $this->CheckAccess();
        $data['clients'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/Clients');
        $this->load->view('Admin/footer');
    }
	   public function notes()
    {
        $this->CheckAccess();
        $data['clients'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/notes');
        $this->load->view('Admin/footer');
    }
	public function operators()
    {
        $this->CheckAccess();
        $data['clients'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/operators_list');
        $this->load->view('Admin/footer');
    }

	    public function ManageOperators()
    {
        $this->CheckAccess();
        $data['clientData'] = $this->ClientModel->get_operators();

		//print_r($data['clients']);
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/Operators',$data);
        $this->load->view('Admin/footer');
    }
	    public function getPilots_req()
    {
		 $this->load->model('PilotModel');
        $this->CheckAccess();
		$pilots=array();
       // $sobj = $this->session->userdata('AccountObject');
        $archive = $this->input->get('Archive');
        if($archive != '1' && $archive |= '0')
        {
            $archive = '';
        }
		if(isset($_REQUEST["operator"])){
		$operatorID=$_REQUEST["operator"];
        $pilots = $this->PilotModel->getOperatorPilots2($operatorID, '', 'pilot_info.ids','' );
        }
        echo json_encode(array("aaData"=>$pilots));
    }

      function get_client_ip() {
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {   //check ip from share internet
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {   //to check ip is pass from proxy
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        return $ip;
    }



    function admin_action()
    {
			//	var_dump($_POST);

					if (!empty($_POST['form_chk'][0])) {
					if ($this->input->post('form_action') == 'delete') {
						$id_arr=explode(',',$_POST["form_chk"][0]);
					foreach ($id_arr as $id) {
				
					$this->ClientModel->deleteCust($id);
					//$this->ClientModel->deletePilot($id);
					}

					$url=base_url().'Admin/ManageClients?m=ok';
					redirect($url);
					exit;
					}

					}

					else {
					$url=base_url().'Admin/ManageClients?m=e';
					redirect($url);

					}
			}


	function admin_action2()
    {

					if (!empty($_POST['form_chk'][0])) {
					if ($this->input->post('form_action') == 'delete') {
					$arr=explode(",",$_POST["form_chk"][0]);
					//var_dump($arr);
					foreach ($arr as $id) {
					//echo $id;
					//die;
					//$this->ClientModel->deleteCust($id);
					$this->ClientModel->deletePilot($id);
					}

					$url=base_url().'Admin/ManageOperators?m=ok';
					redirect($url);
					exit;
					}

					}

					else {
					$url=base_url().'Admin/ManageOperators?m=e';
					redirect($url);

					}
			}


    public function getClients_req()
    {
        $clients = $this->ClientModel->get2();
        echo json_encode(array("aaData"=>$clients));
    }


    public function getNotes_req()
    {
        $clients = $this->ClientModel->getNotes($_REQUEST["custid"]);
        echo json_encode(array("aaData"=>$clients));
    }
	 public function saveNotes()
    {
		   $this->load->model('GeneralModel');
		   $database_date = date('Y-m-d', strtotime($this->input->post('txdate')));
        $pd = array("cust_id"=>$_POST["cust_id"], "detail"=>$_POST["txDescription"], "date"=> $database_date);
    
	
        $this->db->insert("notes",$pd); 
         $this->db->insert_id();
       echo "Success";
    }
	public function deleteNote() 
	{
		$cmdtext="delete from notes where id =".$_POST["id"];
		
		$query = $this->db->query($cmdtext);
		echo "Success";
     //   return $query->result();
		
	} 
	 public function getOP_req()//get all operators only
    {
		$from = $this->input->get('from');
        $to = $this->input->get('to');
		
        $clients = $this->ClientModel->op2($from,$to);
        echo json_encode(array("aaData"=>$clients));
    }

    public function SetEmptyLeg()
    {
        $this->CheckAccess();
        //flag
        if($this->input->post('flag') != null && $this->input->post('id') != null )
        {

            $check = $this->ClientModel->UpdateShowEmptyLeg($this->input->post('flag'), $this->input->post('id'));
            if($check)
            {
                echo 'Success';
            }
            else
            {
                echo 'Unable to update record, please try again';
            }

        }
        else
        {
            echo 'Bad request';
        }

    }
    public function SetClientStatus()
    {
        $this->CheckAccess();
        //flag
        if($this->input->post('flag') != null && $this->input->post('id') != null )
        {

            $check = $this->ClientModel->UpdateClientStatus($this->input->post('flag'), $this->input->post('id'));
            if($check)
            {
                echo 'Success';
            }
            else
            {
                echo 'Unable to update record, please try again';
            }

        }
        else
        {
            echo 'Bad request';
        }

    }

    public function SetFlightAware()
    {
        $this->CheckAccess();
        //flag
        if($this->input->post('flag') != null && $this->input->post('id') != null )
        {

            $check = $this->ClientModel->UpdateFlightAware($this->input->post('flag'), $this->input->post('id'));
            if($check)
            {
                echo 'Success';
            }
            else
            {
                echo 'Unable to update record, please try again';
            }

        }
        else
        {
            echo 'Bad request';
        }

    }

    public function SetPaymentFlag()
    {
        $this->load->model('PayMoneyModel');
        $this->CheckAccess();
        $flag = $this->input->post('flag');
        $cid = $this->input->post('id');
        $flag = ($flag == '1'?'0':'1');

        //Check if the record exists
        $pmoney = $this->PayMoneyModel->getByClause(array('custid'=>$cid));
        if($pmoney == null)
        {
            $pd = array("custid"=>$cid, "signupfeepaid"=>$flag, "reccurencefeepaid"=>"",
                    "subscriptionidn"=>"", "transactionidn"=>"", "activate"=>1);
            $this->PayMoneyModel->insert($pd);
        }
        else
        {
            $data = array('signupfeepaid'=>$flag);
            $this->PayMoneyModel->update($data, $cid);
        }

        echo 'Success';
    }
    public function ManageOrders()
    {
        $this->CheckAccess();
        $data['orders'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/Orders');
        $this->load->view('Admin/footer');
    }



    public function getOrders_req()
    {
        $clients = $this->OrderModel->get();
        echo json_encode(array("aaData"=>$clients));
    }


    public function ManagePayments()
    {
        $this->CheckAccess();
        $data['payments'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/Payments');
        $this->load->view('Admin/footer');
    }

    public function getPayments_req()
    {
        $this->load->model('StripeCheckout');
        //$pmts = $this->StripeCheckout->get();
        $pmts = $this->StripeCheckout->get_webhook();
        echo json_encode(array("aaData"=>$pmts));
    }

    public function ManageAircrafts()
    {
        $this->CheckAccess();

        $data['aircrafts'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/Aircrafts');
        $this->load->view('Admin/footer');
    }


    public function SetAircraftStatus()
    {
        $this->CheckAccess();
        //flag
        if($this->input->post('flag') != null && $this->input->post('id') != null )
        {

            $check = $this->AircraftModel->UpdateAircraftStatus($this->input->post('flag'), $this->input->post('id'));
            if($check)
            {
                echo 'Success';
            }
            else
            {
                echo 'Unable to update record, please try again';
            }

        }
        else
        {
            echo 'Bad request';
        }

    }

    public function getAircrafts_req()
    {
        $aircrafts = $this->AircraftModel->getView();
        echo json_encode(array("aaData"=>$aircrafts));
    }

    public function CheckAccess()
    {

        $this->load->library('session');
        $access = $this->session->userdata("AdminAccess");
        if(!isset($access))
        {
            redirect('Admin/Login');
        }
    }


    public function ManageContactUs()
    {
        $this->CheckAccess();
        $data['contact'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/ContactUs');
        $this->load->view('Admin/footer');
    }



    public function getContactUs_req()
    {
        $contacts = $this->ContactModel->get();
        echo json_encode(array("aaData"=>$contacts));
    }

    public function DeleteContactUs($id)
    {
        $this->CheckAccess();
        $this->ContactModel->delete($id);
        //redirect('Admin/ManageContactUs');
         echo 'Success';
    }

    public function ChangePassword()
    {
        $this->CheckAccess();
        $data['password'] = '';
        $this->load->view('Admin/header', $data);
        $this->load->view('Admin/ChangePassword');
        $this->load->view('Admin/footer');
    }



    public function AdminFiles()
    {
        $this->CheckAccess();

        $this->load->model('AdminFileModel');

        $data['files'] = '';
        $this->load->view('Admin/header', $data);
        $data['files'] = $this->AdminFileModel->get()[0];
        $this->load->view('Admin/Files', $data);
        $this->load->view('Admin/footer');
    }

    public function UploadFile(){
        $this->load->model('AdminFileModel');
        $field = $this->input->post('field');
        $id = $this->input->post('id');
         //Try uploading file
         $config['upload_path']   = './assets/adminfiles';
         $config['allowed_types'] = '*';
         $this->load->library('upload', $config);

         $fname = '';
         if ($this->upload->do_upload($field)) {
             //Delete Previous file
             $file = $this->AdminFileModel->get()[0];
             if(!empty($file->$field)){
                unlink("./assets/adminfiles/".$file->$field);
             }

             //Save New file record
             $fname = $this->upload->data()["file_name"];
             $data = array($field => $fname);
             $this->AdminFileModel->update($data, $id);
             echo 'Success';
         }
         else{
            echo $this->upload->display_errors();
         }
    }

    function doChangePassword()
    {
        $this->load->library('session');
        if($this->input->post('password') != null && $this->input->post('confirm') != null )
        {
            $pass = $this->input->post('password');

            $data = array('ita_password'=>$pass);
            $check = $this->AuthenticationModel->update($data,$this->session->userdata('AdminObject')['id'] );
            if($check)
            {
                echo 'Success';
            }
            else
            {
                echo $check;
                //echo 'Unable to update password, please try again';
            }
        }
    }
    public  function Logout()
    {
        $this->load->library('session');
        $this->session->unset_userdata('AdminAccess');
        $this->session->unset_userdata('AdminObject');
        redirect('Admin/Login');
    }
}
