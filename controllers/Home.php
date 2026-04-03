<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('ContactModel');
        $this->load->model('EmailModel');
		$this->load->library('session');
    }
    
    public function Index()
    {
      /*  $this->load->view('Home/header');
        $this->load->view('Home/index');
        $this->load->view('Home/footer'); */
		$this->load->view('Home/hhead');
        $this->load->view('Home/hindex');
        $this->load->view('Home/hfooter'); 
    }
    
    public function ContactUs()
    {  
      //  $this->load->view('Home/header');
        $this->load->view('Home/hhead');
         $this->load->library('session');
      //  $this->load->view('Home/contactus');
		 $this->load->view('Home/contactus1', '');
       // $this->load->view('Home/footer');
        $this->load->view('Home/hfooter');
    }
	  public function Electronicflightbag()
    {
        $this->load->view('Home/hhead');
         $this->load->library('session');
      //  $this->load->view('Home/contactus');
		 $this->load->view('Home/electronicflight', '');
        $this->load->view('Home/hfooter');
    }
	  public function Flightoperations()
    {
              redirect('home/FlightOperationsSoftware');
    }
      public function FlightOperationsSoftware()
    {
        $this->load->view('Home/hhead');
         $this->load->library('session');
      //  $this->load->view('Home/contactus');
		 $this->load->view('Home/flightoperationssoftware', '');
        $this->load->view('Home/hfooter');
    }
    
    function SaveContact()
    {
        if($this->input->post('txFName') != '')
        {
             $fname = $this->input->post('txFName');
             $lname = $this->input->post('txLName');
             $email = $this->input->post('txEmail');
             $phone = $this->input->post('txPhone');
             $notes = $this->input->post('txNotes');
             $hear = $this->input->post('txHear');
             $date = date('Y-m-d H:i:s');
			 $captcha =  $this->input->post('recaptcha'); 
			 $secretKey = "6LfQxrUUAAAAAFkdo9an-bzbUWlccO585y_iMTBg";
			 //Verify recaptcha
			$ip = $_SERVER['REMOTE_ADDR'];
			$response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
			$responseKeys = json_decode($response,true);
			 if($captcha == '' || intval($responseKeys["success"]) !== 1 )
			 {
				 echo 'Please check the the captcha form.';
			 }
			 else 
			 {
				 $data = array("firstname"=>$fname, "lastname"=>$lname, "email"=>$email, 
					 "phone"=>$phone, "notes"=>$notes, "hearedus"=>$hear, "getitdate"=>$date);
				 $this->ContactModel->insert($data);
				 $message = $this->ContactModel->generateContactMessage($data);
				 $this->EmailModel->SendEmails("emailverification@myFLIGHTDATA.com", "contactus@myflightdata.com", "", "", 
						 "myFLIGHTDATA.com Contact Us Alert", $message, "", "");
						 
						  
						 
				 echo 'Success';
				 
			 }
        }
        else 
        {
            echo 'No data passed';
        }
    }
 
   
    public function SignUp()
    {
        $this->load->model('GeneralModel');
        $msg = "";
        $data['status'] = $msg; 
  
		$email="afshan.mukhtar@gmail.com";
  
  							 
		$data['States'] = $this->GeneralModel->getStates_Drp('drpState', '');
        $data['TimeZones'] = $this->GeneralModel->getTimeZone_Drp('drpTimeZone', '');
      
// $this->load->view('Home/hhead');
       
	  $this->load->view('Home/SignUp', $data);
	 
  //     $this->load->view('Home/hfooter');
        
    }
	
	
    public function SignUp1()
    {
        $this->load->model('GeneralModel');
        $msg = "";
        $data['status'] = $msg; 
  
		$email="afshan.mukhtar@gmail.com";
  
  							 
		$data['States'] = $this->GeneralModel->getStates_Drp('drpState', '');
        $data['TimeZones'] = $this->GeneralModel->getTimeZone_Drp('drpTimeZone', '');
      
// $this->load->view('Home/hhead');
        $this->load->view('Home/SignUp1', $data);
	 // $this->load->view('Home/SignUpnew', $data);
	 
  //     $this->load->view('Home/hfooter');
        
    }
	
	
	///
	public function DoSignUpStripe($email,$custid)
	{
	
	if($email=='' || $custid=='')
	{	echo 'error';
	 die;
	}
	 $this->load->library('stripe_lib'); 	
		
        $data['PKey'] = $this->stripe_lib->getPublicKey(); 
        $orderID = strtoupper(str_replace('.','',uniqid('', true))); 
		$sobj['email']=$email;
		$sobj['custid']=$custid;
		
        $tresult = $this->stripe_lib->createToken($sobj['email'], 'Simple Plan $25/mo/aircraft', 25, $sobj['custid'],'price_1IptoeJmlGOdK6o1AsfYZqRp');
		//var_dump($tresult);
        if($tresult)
        {
            $data['Token1'] =  $tresult['id'];
        }
        $orderID = strtoupper(str_replace('.','',uniqid('', true))); 
        $tresult2 = $this->stripe_lib->createToken($sobj['email'], 'Basic Plan $45/mo/aircraft', 45, $sobj['custid'],'price_1IptpBJmlGOdK6o1qFkRgiQM');
        
        if($tresult2)
        {
            $data['Token2'] =  $tresult2['id'];
        }
        
		
		$orderID = strtoupper(str_replace('.','',uniqid('', true))); 
      //  $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_1IoXFmJmlGOdK6o1Jm7o987s','Home/PaymentSuccess');
       $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_HMwoCkYJ1c8hKg');
        
        if($tresult3)
        {
            $data['Token3'] =  $tresult3['id'];
        }
        
		$return_msg = array('response'=>array('status'=>'Success','token'=>$data['Token3'],'pkey'=>$data['PKey']));

		echo json_encode($return_msg);
		die;
	}
    
	/*****************/
	public function PaymentSuccess()
    {
        $this->load->model('PayMoneyModel');
        ///$this->CheckAccess();

		//$custid=$_SESSION["custid"];
		
		$custid=$this->session->userdata("custid");
		 
        $sid = $this->input->get('verify_id');
        if(!($sid) || $sid == '')
        {
	       die('error');
         //   redirect('OperatorAdmin/OperatorPayment');
            return; 
        }
        $sobj['custid'] =$custid; //$this->session->userdata('AccountObject');  

        //Update record
        $pmoney = $this->PayMoneyModel->getByClause(array("custid"=>$sobj['custid']));
        if($pmoney != null)
        {
            $data = array("signupfeepaid"=>1, "reccurencefeepaid"=>1,"subscriptionidn"=>$sid,
            "transactionidn"=>$sid);
            $this->PayMoneyModel->update($data, $pmoney->custid);
     //   var_dump($_SESSION["custid"]);
		}

		redirect('MyAccount/Login?success=1');
      //  $this->load->view('MyAccount/Login');
       // $this->load->view('OperatorAdmin/paymentsuccess');
       // $this->load->view('MyAccount/footer_lock');
    }

	
	
	////
    public function DoSignUp()
    {
        $this->load->model('ClientModel');
        $this->load->model('PayMoneyModel');
		  $this->load->library('session');
        $msg = '';
		
		///
			
		//
			$captcha =  $this->input->post('recaptcha'); 
			// $secretKey = "6LfQxrUUAAAAAFkdo9an-bzbUWlccO585y_iMTBg";
			 $secretKey = "6LcptvwdAAAAAI9ErZBr6ABJYVYddLpu0LOGpDeQ";

			$curl = curl_init();

			curl_setopt_array($curl, array(
			CURLOPT_URL => "https://www.google.com/recaptcha/api/siteverify",
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "secret=$secretKey&response=$captcha",
			CURLOPT_HTTPHEADER => array(
			"cache-control: no-cache",
			"content-type: application/x-www-form-urlencoded"
			),
			));

			$responsedata = curl_exec($curl);
			$err = curl_error($curl);

			curl_close($curl);

			if ($err) {
			echo "cURL Error #:" . $err;
			} else {
			$responseKeys = json_decode($responsedata,true);
			//  echo $responsedata;
			//die;
			}


			 //Verify recaptcha
			$ip = $_SERVER['REMOTE_ADDR'];
			/* $response = file_get_contents("https://www.google.com/recaptcha/api/siteverify?secret=".$secretKey."&response=".$captcha."&remoteip=".$ip);
			$responseKeys = json_decode($response,true); */
			//var_dump($responseKeys); die();
			 if($captcha == '' || intval($responseKeys["success"]) !== 1 )
			 {
				 echo 'Please check the captcha form.';
			 }
			 
			
        else if($this->input->post('rdType') != null && $this->input->post('rdType') != '')
        {
            
            $date = date('Y-m-d H:i:s');         
            $type = $this->input->post('rdType');
            $cname = $this->input->post('txCompany');
            $tzone = $this->input->post('drpTimeZone');
            
            //Skip operator, maintenance, faa
            $fname = $this->input->post('txFName');
            $lname = $this->input->post('txLName');
            $email = $this->input->post('txEmail');
            $add1 = $this->input->post('txAdd1');
            $add2 = $this->input->post('txAdd2');
            $city = $this->input->post('txCity');
            $state = $this->input->post('drpState');
            $zip = $this->input->post('txZip');
            $phone = $this->input->post('txPhone');
            $cell = $this->input->post('txCell');
            $fax = $this->input->post('txFax');
            
            $uname = $this->input->post('txUname');
            $pass = $this->input->post('txPass');
            $question = $this->input->post('drpQuestion');
            $answer = $this->input->post('txAnswer');
            $plan = $this->input->post('rdPlanType');
			$paymnt_type = $this->input->post('rdPaymentType');
            
            $echeck = $this->ClientModel->getByClause(array("email"=>$email));
            $ucheck = $this->ClientModel->getByClause(array("username"=>$uname));
            
            switch($type)
            {
                case '1':
                    
                    if(sizeof($echeck)>0)
                    {
                        $msg = 'This Email-Id is already registered with us, please enter another Email-Id'; 
                    }
                    else if(sizeof($ucheck)>0)
                    {
                        $msg = 'This Username is already registered with us, please enter another Email-Id'; 
                    }
                    else 
                    {
                        $data = array("companyname"=>$cname, "firstname"=>$fname, "lastname"=>$lname, "address1"=>$add1, 
                        "address2"=>$add2, "city"=>$city, "state"=>$state, "zip"=>$zip, "phone"=>$phone, 
                        "cell"=>$cell, "fax"=>$fax, "lastupdated"=>$date, "active"=>1, "username"=>$uname, 
                        "password"=>$pass, "secretquestion"=>$question, "secretanswer"=>$answer, "datecreated"=>$date, 
                        "haslogo"=>0, "timezone"=>$tzone, "email"=>$email, "accounttype"=>1,"paymnt_type"=>$paymnt_type,
                        "plan"=>$plan);
                    
                        //Add to database 
                        $id = $this->ClientModel->insert($data);
                        
                        //Add PayMoney  active 0 as it will be active on payment
                        $pd = array("custid"=>$id, "signupfeepaid"=>"", "reccurencefeepaid"=>"", 
                            "subscriptionidn"=>"", "transactionidn"=>"", "activate"=>0);
                        $this->PayMoneyModel->insert($pd);
				
					
						$this->session->set_userdata("custid",$id);
				
					//	$_SESSION["custid"]=$id;
    
                        //Add Default legtypes 
                        $cmdtext = "insert into operatorlegtype(operatorid, legtypeid, isactive) ".
                                    " Select ".$id.", id, 1 From legtype where operatorid = 0";
                        $this->db->query($cmdtext);
                        
                        
                        //Add default crewposition 
                        $cmdtext = "insert into operatorcrewposition (operatorid, crewpositionid, isactive) ".
                        " Select ".$id.", id, 1 From crewposition where operatorid = 0";
                        $this->db->query($cmdtext);

							$date = date('Y-m-d H:i:s');
						//ADD DEFAULT FOLDERS 
						 $cmdtext = "insert into fl_directories (directoryname	, operatorid,datecreated) ".
                        " values ('Company Manuals (Non- FAA)',".$id.",'".$date."')";
                        $this->db->query($cmdtext);
						 $cmdtext = "insert into fl_directories (directoryname	, operatorid,datecreated) ".
                        " values ('Flight Operations',".$id.",'".$date."')";
                        $this->db->query($cmdtext);
						$cmdtext = "insert into fl_directories (directoryname	, operatorid,datecreated) ".
                        " values ('Training',".$id.",'".$date."')";
                        $this->db->query($cmdtext);
						
						$cmdtext = "insert into fl_directories (directoryname	, operatorid,datecreated) ".
                        " values ('Operations Specifications ',".$id.",'".$date."')";
                        $this->db->query($cmdtext);
						
						$cmdtext = "insert into fl_directories (directoryname	, operatorid,datecreated) ".
                        " values ('User Manuals and Guides',".$id.",'".$date."')";
                        $this->db->query($cmdtext);

						// RBAC: same as Management → Sync Roles — seed matrix if needed, assign Admin to operator, mark tenant synced.
						$this->load->model('RbacModel');
						$rbacSync = $this->RbacModel->syncForOperator((int) $id);
						if (empty($rbacSync['errors'])) {
							$this->RbacModel->setSynced((int) $id);
						}

						//redirect('Myaccount/Login');
                        $msg = 'Success';
                    
					
						$message="<p> Dear ".$cname.",</p><p>Welcome to myFLIGHTDATA.com, let’s begin your setup! </p><p> 
Sign into <a href='https://www.myflightdata.com/'>myFLIGHTDATA.com</a> with your username ".$uname." and we’ll get started by adding aircraft(s) and pilot(s).
    </p>
					
						<p>1. To Add Aircraft </p>
						<p>Add a new aircraft by selecting 'Aircraft' from the main menu, clicking the 'Add Aircraft' button, and filling out the form.  You can add or edit maintenance records at any time by returning to the 'Aircraft' menu and selecting 'Add/Edit Maintenance.'  </p>
						<p>2. To Add Pilots</p> 
<p>Add a new pilot by clicking 'PILOTS' > 'Add Pilot' and filling out the form.  The pilot will automatically receive an introductory email with instructions.  You can then manage their Flight Time Limits, Training, Qualifications, and Currencies by selecting 'PILOTS' from the main menu.  Medical information can be added or edited via 'PILOTS' > 'Edit,' or the pilot can manage this information through their own account.  </p>
	<p>				
If you have any questions or need assistance, live chat is available via the blue button located on the bottom right corner of your screen, or by emailing us at support@myflightdata.com.
</p><p>
Thank you for letting us at myFLIGHTDATA be a part of your daily flight operations,
The myFLIGHTDATA Team.
</p>
						<p>&nbsp;</p>
					";
					$message='<h1><span style="color: #000000;">Welcome to myFLIGHTDATA.com!</span></h1>
<hr>
<p>Welcome to&nbsp;myFLIGHTDATA.com! Your account has been set up, and you are just a couple of steps away from getting started.</p>
<p><br><strong>Adding Aircraft</strong></p>
<p>Follow these simple steps to add aircraft to your account:<br>&bull; &nbsp; &nbsp;Select AIRCRAFT from the main menu.<br>&bull; &nbsp; &nbsp;Click the Add Aircraft button.<br>&bull; &nbsp; &nbsp;Fill in the required details for your aircraft and save.<br>&nbsp;</p>
<div style="max-width: 650px;" data-ephox-embed-iri="https://myflightdata.com/assets/aircraft.jpg"><img src="https://myflightdata.com/assets/aircraft.jpg"></div>
<p><br><strong>Adding Pilots</strong></p>
<p>Here&rsquo;s how you can add pilots to your account:<br>&bull; &nbsp; &nbsp;Select PILOTS from the main menu, just above where you selected Aircraft.<br>&bull; &nbsp; &nbsp;Click View/Edit Add Pilot button.<br>&bull; &nbsp; &nbsp;Enter the necessary information for each pilot and save.</p>
<p><br><strong>Additional Features</strong></p>
<p>The rest of the system features are self-guided, but if you need any assistance, you have help options:<br>&bull; &nbsp; &nbsp;Use the live support feature on our website for real-time help.<br>&bull; &nbsp; &nbsp;Email our support team at <a href="mailto:support@myflightdata.com">support@myflightdata.com</a>.</p>
<p>Enjoy using&nbsp;myFLIGHTDATA.com for all your aviation management needs!</p>';
					 
					 	
						$this->EmailModel->SendEmails("emailverification@myFLIGHTDATA.com",$email, "", "", 
						 "mFD Welcome Email – New Operator Account Created", $message, "", "");
						//
						$newMsg=" 

There is a new account created on mFD.

<br>".$cname." <br>".$fname." ".$lname."<br>".$email;

 
						 $this->EmailModel->SendEmails("emailverification@myFLIGHTDATA.com", "support@myflightdata.com", "", "", 
						 "New Customer Account Created", $newMsg, "", "");
						 
						
						
						//STRIPE API CALL
						$this->DoSignUpStripe($email,$id);
                        
					}
                    
                break;

                case '4':
                    
                    $op = $this->input->post('txMOpCode');
                    $mcode = $this->input->post('txMaintCode');
                    
                    $cmdtext = "select * from clientinfo where email = '".$email."' and manitcode <> '".$mcode."'";  //If the email is the as what was used before, pass it.
                    $echeck = $this->db->query($cmdtext)->result();

                    //Does maint code exist
                    $ck = $this->ClientModel->getByClause(array("operatoridd"=>$op, "manitcode"=>$mcode));

                    if(sizeof($echeck)>0)
                    {
                        $msg = 'This Email-Id is already registered with us, please enter another Email-Id'; 
                    }
                    else if(sizeof($ucheck)>0)
                    {
                        $msg = 'This Username is already registered with us, please enter another Email-Id'; 
                    }
                    else if(sizeof($ck)==0)
                    {
                        $msg = 'Operator Code doesnt exist';
                    }
                    else 
                    {
                        $data = array("companyname"=>$cname, "firstname"=>$fname, "lastname"=>$lname, "address1"=>$add1, 
                        "address2"=>$add2, "city"=>$city, "state"=>$state, "zip"=>$zip, "phone"=>$phone, 
                        "cell"=>$cell, "fax"=>$fax, "lastupdated"=>$date, "active"=>1, "username"=>$uname, 
                        "password"=>$pass, "secretquestion"=>$question, "secretanswer"=>$answer,  
                        "haslogo"=>0, "timezone"=>$tzone, "email"=>$email, 
                        "plan"=>$plan);
                    
                        //Add to database 
                        $id = $ck[0]->custid;
                        $this->ClientModel->update($data, $id);
                        
                        //Add PayMoney 
                        $pd = array("custid"=>$id, "signupfeepaid"=>"", "reccurencefeepaid"=>"", 
                            "subscriptionidn"=>"", "transactionidn"=>"", "activate"=>1);
                        $this->PayMoneyModel->insert($pd);

                        //Add Default legtypes 
                        $cmdtext = "insert into operatorlegtype(operatorid, legtypeid, isactive) ".
                                    " Select ".$id.", id, 1 From legtype where operatorid = 0";
                        $this->db->query($cmdtext);

                        //Add default crewposition 
                        $cmdtext = "insert into operatorcrewposition (operatorid, crewpositionid, isactive) ".
                        " Select ".$id.", id, 1 From crewposition where operatorid = 0";
                        $this->db->query($cmdtext);


                        $msg = 'Success';
                    }

                break; 

                case '5':
                    $op = $this->input->post('txFOpCode');
                    $faa = $this->input->post('txFAACode');

                    $cmdtext = "select * from clientinfo where email = '".$email."' and faacode <> '".$faa."'";  //If the email is the as what was used before, pass it.
                    $echeck = $this->db->query($cmdtext)->result();


                    $ck = $this->ClientModel->getByClause(array("operatoridd"=>$op, "faacode"=>$faa));
                    if(sizeof($echeck)>0)
                    {
                        $msg = 'This Email-Id is already registered with us, please enter another Email-Id'; 
                    }
                    else if(sizeof($ucheck)>0)
                    {
                        $msg = 'This Username is already registered with us, please enter another Email-Id'; 
                    }
                    else if(sizeof($ck)==0)
                    {
                        $msg = 'Operator Code doesnt exist';
                    }
                    else 
                    {
                        $data = array("companyname"=>$cname, "firstname"=>$fname, "lastname"=>$lname, "address1"=>$add1, 
                        "address2"=>$add2, "city"=>$city, "state"=>$state, "zip"=>$zip, "phone"=>$phone, 
                        "cell"=>$cell, "fax"=>$fax, "lastupdated"=>$date, "active"=>1, "username"=>$uname, 
                        "password"=>$pass, "secretquestion"=>$question, "secretanswer"=>$answer,  
                        "haslogo"=>0, "timezone"=>$tzone, "email"=>$email, 
                        "plan"=>$plan);
                    
                        //Add to database 
                        $id = $ck[0]->custid;
                        $this->ClientModel->update($data, $id);
                        
                        //Add PayMoney 
                        $pd = array("custid"=>$id, "signupfeepaid"=>"", "reccurencefeepaid"=>"", 
                            "subscriptionidn"=>"", "transactionidn"=>"", "activate"=>1);
                        $this->PayMoneyModel->insert($pd);

                        //Add Default legtypes 
                        $cmdtext = "insert into operatorlegtype(operatorid, legtypeid, isactive) ".
                                    " Select ".$id.", id, 1 From legtype where operatorid = 0";
                        $this->db->query($cmdtext);

                        
                        //Add default crewposition 
                        $cmdtext = "insert into operatorcrewposition (operatorid, crewpositionid, isactive) ".
                        " Select ".$id.", id, 1 From crewposition where operatorid = 0";
                        $this->db->query($cmdtext);



                        $msg = 'Success';
                    }
                break; 

                default: 
                    $msg = 'Invalid account type';
                break;
            }


			if($msg!='Success')
			{
			$response= array('response'=>array('status'=>'error','msg'=>$msg));
            echo (json_encode($response));
			//echo $msg; 
			}
			else 
				{
				$response= array('response'=>array('status'=>'success','msg'=>$msg));
            echo (json_encode($response));
				}
		}
        else 
        {
         //   echo 'No data passed';
          
          $response= array('response'=>array('status'=>'error','msg'=>'No data passed'));
            echo (json_encode($response));
		}
        
    }

    public function Plans()
    {
		   $meta = array(
            'title' => 'myFLIGHTDATA Plans | Flight Operations, Safety & Compliance Software for Part 135 Operators',
            'description' => 'Compare myFLIGHTDATA plans for Flight Operations, SMS, and CASS compliance. Manage pilots, aircraft, training, scheduling, and electronic records—all in one FAA-ready system starting at $30/month.',
            'keywords' => 'myFLIGHTDATA, flight operations software, Part 135 compliance, FAA SMS software, eSMS, eCASS, pilot scheduling, aircraft maintenance tracking, flight duty time monitoring, aviation compliance software, FAA Part 135 manuals'
        );
      //  $this->load->view('Home/header2');
        $this->load->view('Home/hhead',$meta);
       $this->load->view('Home/plans');
       $this->load->view('Home/hfooter');
     //  $this->load->view('Home/footer2');
    }
    
}
