<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class OperatorAdmin extends CI_Controller {
    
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
        $this->load->model('AlertModel');
        //EncryptionModel
    }
    
    public function Index()
    {
		
        redirect('OperatorAdmin/MyProfile');
    }
    
    public function MyProfile()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
	
		 $data['title'] = 'myFlightData EFB';
        $this->load->view('MyAccount/header', $data);
        $data['TimeZones'] = $this->GeneralModel->getTimeZone_Drp('drpTimeZone', $sobj['timezone']);
        $data['States'] = $this->GeneralModel->getStates_Drp('drpState', $sobj['state']);
		////stripe payment
		$this->load->library('stripe_lib'); 
        
        $data['operatoradmin'] = '';
       // $this->load->view('MyAccount/header_lock', $data);
        
        $sobj = $this->session->userdata('AccountObject');  
        //Get the card information 

        $ods= $this->ClientOrderModel->getByClause(array("custid"=>$sobj['custid']));
        $data['ClientOrder'] = null; 

        if(sizeof($ods)>0)
        {
            //Try to decode card number 
            $order = $ods[0];
            $cnum = $this->EncryptionModel->encDec($order->cardnumber, 71);
            $cnum = substr($cnum, strlen($cnum)-5, 4);
            $data['ClientOrder'] = $order;
            $data['newcardnumber'] = 'xxx-'.$cnum;
        }

        //Generate Stripe Token
        
        $data['Token1'] = null; 
        $data['Token2'] = null; 
		$data['Token3'] = null;
		
        $data['PKey'] = $this->stripe_lib->getPublicKey(); 
        $orderID = strtoupper(str_replace('.','',uniqid('', true))); 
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
      $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_HMwoCkYJ1c8hKg');
     //  var_dump($tresult3);
	  //  $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_1IoXFmJmlGOdK6o1Jm7o987s');
       /// $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_HMwoCkYJ1c8hKg');
        
        if($tresult3)
        {
            $data['Token3'] =  $tresult3['id'];
        }
        
		
		
		/////
        $this->load->view('OperatorAdmin/myprofile', $data);
        $this->load->view('MyAccount/footer');
    }
	
  
	 public function Management()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
		
		 $data['title'] = 'myFlightData EFB';
        $this->load->view('MyAccount/header', $data);
		
		 $data["doo"] = $this->ClientModel->getStaff($sobj["custid"],"DOO"); //director of Operation
	
		 $data["cp"] = $this->ClientModel->getStaff($sobj["custid"],"CP");//chief pilot
		 $data["dom"] = $this->ClientModel->getStaff($sobj["custid"],"DOM");// director of maintenance
         	  $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''], // Link for Scheduling
            ['label' => 'Management', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		$this->load->view('OperatorAdmin/management', $data); 
        $this->load->view('MyAccount/footer');
    }
	
    
    
    public function SaveProfile()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        if($this->input->post('txFirstName') != '')
        {
            $cname = $this->input->post('txCName');
            $tzone = $this->input->post('drpTimeZone');
            $fname = $this->input->post('txFirstName');
            $lname = $this->input->post('txLastName');
            $add1 = $this->input->post('txAddress1');
            $add2 = $this->input->post('txAddress2');
            $city = $this->input->post('txCity');
            $state = $this->input->post('drpState');
            $zip = $this->input->post('txZip');
            
            $phone = $this->input->post('txPhone');
            $mobile = $this->input->post('txMobile');
            $fax = $this->input->post('txFax');
            $email = $this->input->post('txEmail');
            $password = $this->input->post('txPassword');
            $chPilotAcc = $this->input->post('chPilotAcc');
            $faaCertNo = preg_replace('/[^A-Za-z0-9]/', '', $this->input->post('txFaaCertNumber'));

            $data = array("companyname"=>$cname, "timezone"=>$tzone, "firstname"=>$fname, "lastname"=>$lname,
                "address1"=>$add1, "address2"=>$add2, "city"=>$city, "state"=>$state, "zip"=>$zip,
                "phone"=>$phone, "cell"=>$mobile, "fax"=>$fax, "email"=>$email, "password"=>$password,
                "faa_cert_number"=>$faaCertNo);
            $this->ClientModel->update($data, $sobj['custid']);
            $this->ClientModel->sync_password($password, $sobj['custid']);
            
            //Refresn session object 
            $ndata = $this->ClientModel->getWithID($sobj["custid"]);
            $this->load->library('session');
            $this->session->unset_userdata('AccountObject');
            $this->session->set_userdata("AccountObject",$ndata);
            
			if(isset($chPilotAcc) && ($chPilotAcc=="true")){
			$pilotmsg=$this->SaveAddPilot();
			if($pilotmsg=="success")
            echo 'Success';
		else 
			echo $pilotmsg;
			}
		else 	echo 'Success';
		
        }
        else 
        {
            echo 'No record passed';
        }
    }
	  public function SaveAddPilot()
    {
      //  $this->CheckAccess();



		$sobj = $this->session->userdata('AccountObject');
        if($this->input->post('txFirstName') != null)
        {
            $date = date('Y-m-d H:i:s');
            $fname = $this->input->post('txFirstName');
            $lname = $this->input->post('txLastName');
            $email = $this->input->post('txEmail');
            $cid = $sobj['custid'];
            $pcode = $this->PilotModel->generatePilotCode($cid);
            $mid =$this->PilotModel->getMaxID($cid);
            $ids = $mid == -1?11:($mid+1);
            $THPTS = $this->input->post('txTTPrior');
            $TH12 = $this->input->post('txHF12Months');
            $TH6 =  $this->input->post('txHF6Months');
            $TH3 =  $this->input->post('txHF3Months');
            $TH2 =   $this->input->post('txTR2Months');
            $ftLType =  $this->input->post('rdFlightType');
			$uname =  $this->input->post('username');
			$pass =  $this->input->post('pass');
			$employeeId =  $this->input->post('txEmployee');
			$department =  $this->input->post('txDepartment');


			$echeck = $this->PilotModel->getPilotByClause(array("email"=>$email,"pilotcode!="=>'',"custid"=>$cid));
            $ucheck = $this->ClientModel->getByClause(array("username"=>$uname));


			if($echeck!=null) // if(sizeof($echeck)>0)
			{
				$msg = 'This email is already registered with us as pilot, please enter another email';
				return $msg;
				//$res = array("Check"=>FALSE, "Message"=>$msg);
				//redirect('MyAccount/Pilots?message='.$res['Message']);
			} 
			 if(sizeof($ucheck)>0)
			{
				$msg = 'Username is already registered with us, please enter another username';
				return $msg;
				//$res = array("Check"=>FALSE, "Message"=>$msg);
				//redirect('MyAccount/Pilots?message='.$res['Message']);
			}

            //File
            $flname = null;
            //Try uploading file
            $config['upload_path']   = './assets/uploads';
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('flPilot')) {
               $flname = $this->upload->data()["file_name"];
            }


            $data = array("firstname"=>$fname, "lastname"=>$lname, "custid"=>$cid, "pilotcode"=>$pcode,
                "email"=>$email, "ids"=>$ids, "totalhourspriortosignup"=>$THPTS, "totalhours12monthsprior"=>$TH12,
                "totalhours6monthsprior"=>$TH6, "totalhours3monthsprior"=>$TH3, "totalrest2monthsprior"=>$TH2,
                "flighttimelimittype"=>$ftLType, "datecreated"=>$date, "pilotfile"=>$flname,
				"employee_id"=>$employeeId,"dep"=>$department
                );


            $pid = $this->PilotModel->insertPilot($data);

			$data = array("companyname"=>'', "firstname"=>$fname, "lastname"=>$lname,
                        "lastupdated"=>$date, "active"=>1, "username"=>$uname, "pilotid"=>$pid,"operatoridd"=>$cid,
                        "password"=>$pass, "datecreated"=>$date,
                        "haslogo"=>0, "timezone"=>'', "email"=>$email, "accounttype"=>2,
                        "plan"=>'');

                        //Add to database
                        $id = $this->ClientModel->insert($data);


//            echo $this->upload->display_errors();
            //Flight time limits
            if($ftLType != '3')
            {
                $this->PilotModel->InsertPredefinedFLimit($pid, $ftLType);
            }
            else
            {
                //Custom limits
                $climits = json_decode($this->input->post('txCustomLimit')) ;
                foreach($climits as $l)
                {
                    //$p['PassengerName']
                    $dt = array("pilot_id"=>$pid, "limit_type_id"=>3, "frequency_type"=>$l->FrequencyType,
                        "frequency"=>$l->Frequency, "limits"=>$l->Limit);
                    $this->PilotModel->InsertFlightLimit($dt);
                }
            }


            //Medical
            //$this->input->post('txTR2Months');
            $medFreqType = $this->input->post('rdFreqType');
            $medFreq = $this->input->post('medFrequecyType');
            $medDueDate = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtMDuedate'));
            $medComment = $this->input->post('txComments');
            $completed = $medDueDate;
            if($medFreq != '' && $medFreqType != '' && $medDueDate != '' )
            {
                if($medFreqType === 'NextDue')
                {
                    $medFreq = 0;
                    $medFreqType = 'Due Date';
                }
                else
                {
                   /*  $medFreqType = 'Date';
                    $ndate = DateTime::createFromFormat('Y/m/d H:i', $medDueDate);
                    $ndate->modify('+'.$medFreq.' Month');
                    $medDueDate = $ndate->format('Y-m-t'); */

					  $medDueDate = Date('Y-m-t');
                }
                $ftype = "";
                //PilotID
                $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>"Pilot Medical", "completed"=> $completed,
                    "due"=>$medDueDate, "alertdays"=>"30", "comment"=>$medComment, "lastupdated"=>$date,
                    "frequencytype"=>$medFreqType, "frequency"=>$medFreq, "itemtype"=>"Pilot Medical",
                    "appliestoaircraft"=>"", "track"=>"");
                $this->PilotModel->InsertPilotReminder($mdata);
            }


			$msg = "Account Details for mFD:
			First Name: ".$fname."<br />".
           "Last Name: ".$lname."<br />".

           "Username: ".$uname."<br />".
           "Password: ".$pass."<br />";

			$appleLink='https://apps.apple.com/us/app/efb/id1239198628';
           $opAcc=$sobj['username'];
			$message="
			<p>&nbsp;</p>
			<p><br />
			Hi ".$fname." ".$lname.",</p>
			<p>welcome to myFLIGHTDATA. Your pilot account has been created by ".$opAcc.". </p>
			<p>In just a few steps you will be up and running. </p>
			<p>First thing is go to myFLIGHTDATA.com and sign into your Pilot account with your username <strong>".$uname."</strong> and<strong> ".$pass."</strong>. </p>
			<p>The landing page has a calendar that shows any scheduled flights, training, and currencies. You can also select detailed views from the main menu. </p>
			<p>Your logbook can be displayed, downloaded, or printed under Reporting anytime. </p>
			<p>Electronic Flight Bag users can download the Apple App ".$appleLink." . The username is your email ".$email." and the password is <strong>".$pass."</strong></p>
			<p>After the Operator has uploaded the manual content into the directories you can use the app or download from your Pilot Account. </p>
			<p>You can now start using the system. Log flights from past schedules or into the Flight Log under Recording. Your operator will see the flights and be able to help monitor limits and qualifications. </p>
			<p>Again thank you and if you have any questions or need help don't hesitate to  contactus@myFLIGHTDATA.com or call 561-373-5962 anytime we'll be glad to help. </p>
			<p>&nbsp;</p>
			<p>myFLIGHTDATA.com</p>";
	$message='<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">&nbsp;</p>
<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Dear '.$fname.  ' '.$lname.',</p>
<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Welcome to myFLIGHTDATA! Your pilot account has been successfully created by '.$opAcc.'.</p><br>
<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">You are just a few steps away from being fully set up. Here&rsquo;s how to get started:</p>
<ol style="margin-top: 0cm; margin-bottom: 0cm;" start="1" type="1">
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Log In</strong>: <a href="https://www.myFLIGHTDATA.com">Visit myFLIGHTDATA.com</a> and log in using your credentials:</li>
  <ul style="margin-top: 0cm; margin-bottom: 0cm;" type="disc">
    <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Username: '.$uname.'</li>
    <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Password: '.$pass.'</li>
  </ul>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Dashboard</strong>: Once logged in, your landing page will display a calendar with any scheduled flights, training sessions, and currency details. For more detailed views, explore the options available in the main menu.</li>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Logbook</strong>: Access, download, or print your logbook anytime under the "Reporting" section.</li>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Electronic Flight Bag (EFB)</strong>: Download our Apple App <a href="https://apps.apple.com/us/app/efb/id1239198628">here</a>. Use your email '.$email.' and the provided password '.$pass.' for access.</li>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Manuals and Documents</strong>: After the operator uploads the necessary manual content into the directories, you can access these documents through the app or directly from your Pilot Account.</li>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Flight Log</strong>: Start logging your flights, whether they are from past schedules or newly entered into the "Flight Log" under "Recording". Your operator will be able to monitor your flights, limits, and qualifications.</li>
</ol>
<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Should you have any questions or require assistance, please don&rsquo;t hesitate to reach out via the floating live chat button, email at <a href="mailto:support@myFLIGHTDATA.com">support@myFLIGHTDATA.com</a> or call us at 561-373-5962. We&rsquo;re here to help!</p>
<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Thank you for choosing myFLIGHTDATA.</p>';
		    $this->EmailModel->SendEmails("info@myFLIGHTDATA.com", $email, "", "", "myFLIGHTDATA Pilot Account", $message, "", "");
		   // $this->EmailModel->SendEmails("info@myFLIGHTDATA.com", "afshan.mukhtar@gmail.com", "", "", "myFLIGHTDATA Pilot Account", $message, "", "");
			//$res = array("Check"=>TRUE, "Message"=>'Pilot created successfully');
//            echo(json_encode($res));
		return "success";
        }
        else
        {
           // $res = array("Check"=>FALSE, "Message"=>"No data sent");
//            echo(json_encode($res));
        }


		//redirect('MyAccount/Pilots?message='.$res['Message']);
    }

	   public function SaveStaff()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        if($this->input->post('txFirstName1') != '')
        {
			
			
            $txFirstName1 = $this->input->post('txFirstName1');
            $txLastName1 = $this->input->post('txLastName1');
            $txPhone1 = $this->input->post('txPhone1');
            $txEmail1 = $this->input->post('txEmail1');
                       
          //  $this->ClientModel->update($data, $sobj['custid']);
          if($this->input->post('doo')=='')
		  { 	
			$data = array("type"=>"DOO", "custid"=>$sobj['custid'],"firstname"=>$txFirstName1, "lastname"=>$txLastName1, "phone"=>$txPhone1, "email"=>$txEmail1 
            );
				$this->ClientModel->insertStaff($data);
		  }
	
		else  if($this->input->post('doo')!='')
		  { 	
				$id=$this->input->post('doo');
				$data = array("firstname"=>$txFirstName1, "lastname"=>$txLastName1, "phone"=>$txPhone1, "email"=>$txEmail1 
            );
				$this->ClientModel->updateStaff($data,$id);
		   }
		   
		   
		   
		    $txFirstName1 = $this->input->post('txFirstName2');
            $txLastName1 = $this->input->post('txLastName2');
            $txPhone1 = $this->input->post('txPhone2');
            $txEmail1 = $this->input->post('txEmail2');
                       
          //  $this->ClientModel->update($data, $sobj['custid']);
          if($this->input->post('cp')=='')
		  { 	
			$data = array("type"=>"CP", "custid"=>$sobj['custid'],"firstname"=>$txFirstName1, "lastname"=>$txLastName1, "phone"=>$txPhone1, "email"=>$txEmail1 
            );
				$this->ClientModel->insertStaff($data);
		  }
	
		else  if($this->input->post('cp')!='')
		  { 	
				$id=$this->input->post('cp');
				$data = array("firstname"=>$txFirstName1, "lastname"=>$txLastName1, "phone"=>$txPhone1, "email"=>$txEmail1 
            );
				$this->ClientModel->updateStaff($data,$id);
		   }
		   
		   
		   
		       $txFirstName1 = $this->input->post('txFirstName3');
            $txLastName1 = $this->input->post('txLastName3');
            $txPhone1 = $this->input->post('txPhone3');
            $txEmail1 = $this->input->post('txEmail3');
                       
          //  $this->ClientModel->update($data, $sobj['custid']);
          if($this->input->post('dom')=='')
		  { 	
			$data = array("type"=>"DOM", "custid"=>$sobj['custid'],"firstname"=>$txFirstName1, "lastname"=>$txLastName1, "phone"=>$txPhone1, "email"=>$txEmail1 
            );
				$this->ClientModel->insertStaff($data);
		  }
	
		else  if($this->input->post('dom')!='')
		  { 	
				$id=$this->input->post('dom');
				$data = array("firstname"=>$txFirstName1, "lastname"=>$txLastName1, "phone"=>$txPhone1, "email"=>$txEmail1 
            );
				$this->ClientModel->updateStaff($data,$id);
		   }
		   
            //Refresn session object 
           // $ndata = $this->ClientModel->getWithID($sobj["custid"]);

            echo 'Success';
        }
        else 
        {
            echo 'No record passed';
        }
    }
    
    public function SaveReport()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        if($this->input->post('drpRepVersion') != '')
        {
            $version = $this->input->post('drpRepVersion');
            $vnumber = $this->input->post('txVersionNumber');
            
            $data = array("rrnumber"=>$vnumber, "reportversion"=>$version);
            $this->ClientModel->update($data, $sobj['custid']);
            
            //Refresn session object 
            $ndata = $this->ClientModel->getWithID($sobj["custid"]);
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
    
    
    public function DeleteLogo()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        
        $data = array("logos"=>null, "logotest"=>null,"haslogo"=>0 );
        $this->ClientModel->update($data, $sobj['custid']);

        //Refresn session object 
        $ndata = $this->ClientModel->getWithID($sobj["custid"]);
        $this->load->library('session');
        $this->session->unset_userdata('AccountObject');
        $this->session->set_userdata("AccountObject",$ndata);
        echo 'Success';
    }
    
      
    
    public function UploadLogo()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        
        
        $pic = null; 
        //Try uploading file 
        $config['upload_path']   = './assets/images/logos'; 
        $config['allowed_types'] = 'gif|jpg|png|jpeg'; 
        $this->load->library('upload', $config);
        
        if ($this->upload->do_upload('flLogo')) {
           $pic = 'images/logos/'.$this->upload->data()["file_name"];
        }
        echo $this->upload->display_errors();
        if($pic == null)
        {
            redirect('OperatorAdmin/MyProfile');
        }
        $data = array("logos"=>$pic, "logotest"=>null,"haslogo"=>1 );
        $this->ClientModel->update($data, $sobj['custid']);
        
        //Refresn session object 
        $ndata = $this->ClientModel->getWithID($sobj["custid"]);
        $this->load->library('session');
        $this->session->unset_userdata('AccountObject');
        $this->session->set_userdata("AccountObject",$ndata);
        redirect('OperatorAdmin/MyProfile');
    }
    
    public function GetAdminTasks_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        $tasks = array();
        $sup = $sobj['active'] == 1?'Completed':'Incomplete';
        
        $airc = $this->PilotAircraft->getByClause(array("active"=>0, "custid"=>$sobj['custid']));
        $ac = 'Action Needed';
        if(sizeof($airc)==0)
        {
            $ac = 'Completed';
        }
        $cmdtext = "Select * fRom aircraftreminders Where aircraftid in (select id from pilot_aircraft"
                . " where custid = ".$sobj['custid'].")";
        $reminders = $this->db->query($cmdtext)->result();
        
        $astat = 'Incomplete';
        if(sizeof($reminders) == 0)
        {
            $astat = 'Completed';    
        }
        $al = 'Completed';
        $alert = $this->AlertEmailModel->getByClause(array("verified"=>1, "custid"=>$sobj['custid']));
        if(sizeof($alert) == 0)
        {
            $al = 'Incomplete';
        }
        
        $pl = 'Completed';
        $pilot = $this->PilotModel->getPilotByClause(array("custid"=>$sobj['custid']));
        if(sizeof($pilot) ==0)
        {
            $pl = 'Incomplete';
        }
        
        $cr = $sobj['rrnumber']==null?'Incomplete':'Completed';
        $tasks[] = array("SN"=>0,  "Title"=> "Signup", "Value"=>$sup);
        $tasks[] = array("SN"=>1,  "Title"=> "Aircraft", "Value"=>$ac);
        $tasks[] = array("SN"=>2,  "Title"=> "AircraftStatus", "Value"=>$astat);
        $tasks[] = array("SN"=>3,  "Title"=> "Alert", "Value"=>$al);
        $tasks[] = array("SN"=>4,  "Title"=> "Pilot", "Value"=>$pl);
        $tasks[] = array("SN"=>5,  "Title"=> "Report", "Value"=>$cr);
        
        echo json_encode(array("aaData"=>$tasks));
    }
    public function ManageCrewPosition()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFlightData Settings';
		  $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''], // Link for Scheduling
            ['label' => 'Crew Position', 'url' => ''], // No URL for Add Trip (just a title)
        ];
        $this->load->view('MyAccount/header', $data);
        $this->load->view('OperatorAdmin/managecrewposition');
        $this->load->view('MyAccount/footer');
    }
    
    public function GetCrewPositions_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $cpos= $this->CrewPosition->GetOperatorCrewPositions($sobj['custid']);
        echo json_encode(array("aaData"=>$cpos));
    }
    
    public function test()
    {
        echo(sizeof($this->CrewPosition->getByClause(array('id'=>121212))));
    }
    public function SaveAddCrewPosition()
    {
        
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');    
        if($this->input->post('txPosition') !== '')
        {
            $pos = $this->input->post('txPosition');
            //check if record exists
            $check = $this->CrewPosition->getByClause(array('operatorid'=>$sobj['custid'], 'type'=>$pos));
            if(sizeof($check) != 0)
            {
                echo 'This crew position already exists. Please enter another crew position!';
            }
            else 
            {
                $data = array('type'=>$pos, 'operatorid'=>$sobj['custid'], 'isactive'=>1);
                $this->CrewPosition->insert($data);
                echo 'Success';
            }
        }
        else 
        {
            echo 'No Data passed';
        }
    }
    
    public function ChangeCrewPostionStatus()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');   
        if($this->input->post('id') != '' )
        {
            $id = $this->input->post('id');
            $type = $this->input->post('type');
            $this->CrewPosition->updateOperator($type, $id, $sobj['custid']);
            echo 'Success';
        }
        else 
        {
            echo 'No data passed';
        }
    }
    
    public function GetCrewPositionEdit($id)
    {
        $this->CheckAccess();
        $cpos = $this->CrewPosition->getByClause(array("id"=>$id));
        $data['CPosition'] = $cpos[0];        
        $resp =  $this->load->view('OperatorAdmin/EditCrewPosition',$data , TRUE);
        echo $resp; 
    }
    
    public function SaveEditCrewPosition()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');   
        if($this->input->post('edtCrewPosition') != '')
        {
            $pos = $this->input->post('edtCrewPosition');
            $id = $this->input->post('edtID');
            
            $check = $this->CrewPosition->getByClause(array('operatorid'=>$sobj['custid'], 'type'=>$pos));
            if(sizeof($check) != 0)
            {
                echo 'This crew position already exists. Please enter another crew position!';
            }
            else 
            {
                $data = array('type'=>$pos);
                $this->CrewPosition->update($data, $id);
                echo 'Success';
            }
        }
        else 
        {
            echo 'No data passed';
        }
    }
    
    public function DeleteCrewPosition($id)
    {
        $data = array('isactive'=>0);
        $this->CrewPosition->update($data, $id);
        echo 'Success';
    }
    
    public function ManageLegType()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFlightData Settings';
        $this->load->view('MyAccount/header', $data);
			  $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''], // Link for Scheduling
            ['label' => 'Leg Type', 'url' => ''], // No URL for Add Trip (just a title)
        ];
        $this->load->view('OperatorAdmin/managelegtype');
        $this->load->view('MyAccount/footer');
    }
    
    public function GetLegTypes_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $ltypes= $this->LegTypeModel->getAllOperatorLegTypes2($sobj['custid']);
        echo json_encode(array("aaData"=>$ltypes));
    }
    
    public function ChangeLegTypeStatus()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');   
        if($this->input->post('id') != '' )
        {
            $id = $this->input->post('id');
            $type = $this->input->post('type');
            $this->LegTypeModel->updateOperator($type, $id, $sobj['custid']);
            echo 'Success';
        }
        else 
        {
            echo 'No data passed';
        }
    }
    public function DeleteLegType($id)
    {
        $data = array('isactive'=>0);
        $this->LegTypeModel->update($data, $id);
        echo 'Success';
    }
    
    public function SaveAddLegType()
    {
         $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');    
        if($this->input->post('txLegType') !== '')
        {
            $ltype = $this->input->post('txLegType');
            $npilot = $this->input->post('drpTrack') == 'Yes'?1:0;
            //check if record exists
            $check = $this->LegTypeModel->getByClause(array('operatorid'=>$sobj['custid'], 'legtype'=>$ltype,
                "needpilotdutytimetracking"=>$npilot));
            if(sizeof($check) != 0)
            {
                echo 'This legtype already exists. Please enter another leg type!';
            }
            else 
            {
                $data = array('legtype'=>$ltype, 'operatorid'=>$sobj['custid'], 'isactive'=>1, 
                    "needpilotdutytimetracking"=>$npilot);
                $this->LegTypeModel->insert($data);
                echo 'Success';
            }
        }
        else 
        {
            echo 'No Data passed';
        }
    }
    
    public function GetLegTypeEdit($id)
    {
        $this->CheckAccess();
        $ltype = $this->LegTypeModel->getByClause(array("id"=>$id));
        $data['LegType'] = $ltype[0];        
        $resp =  $this->load->view('OperatorAdmin/EditLegType',$data , TRUE);
        echo $resp; 
    }
    
    public function SaveEditLegType()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');   
        if($this->input->post('edtLegType') != '')
        {
            $ltype = $this->input->post('edtLegType');
            $id = $this->input->post('edtID');
            $npilot = $this->input->post('edtTrack') == 'Yes'?1:0;
            
            $check = $this->LegTypeModel->getByClause(array('operatorid'=>$sobj['custid'], 'legtype'=>$ltype,
                "needpilotdutytimetracking"=>$npilot));
            if(sizeof($check) != 0)
            {
                echo 'This leg type already exists. Please enter another leg type!';
            }
            else 
            {
                $data = array('legtype'=>$ltype, 'needpilotdutytimetracking'=>$npilot);
                $this->LegTypeModel->update($data, $id);
                echo 'Success';
            }
        }
        else 
        {
            echo 'No data passed';
        }
    }
    
    public function ManageAlerts()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFlightData Settings';
        $this->load->view('MyAccount/header', $data);
        //getByClause
		 $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''], // Link for Scheduling
            ['label' => 'Alerts', 'url' => ''], // No URL for Add Trip (just a title)
        ];
        $data['Carrier'] = $this->CarierModel->getCarrier_WithValue('drpCarrier', '', '');
        $this->load->view('OperatorAdmin/managealerts', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function SaveAddAlert()
    {
        
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');  
        if($this->input->post('rdMessageType') != '')
        {
            $mtype = $this->input->post('rdMessageType');
            $aircraft = $this->input->post('chbAircraft');
            $currency = $this->input->post('chbCurrency');
            $qualification = $this->input->post('chbQualification');
            $carrier = $this->input->post('drpCarrier');
            $email = $this->input->post('txEmail');
            $number = $this->input->post('txNumber');
            
            //Take care of email 
            if($mtype != 'email')
            {
                $email = $number.$carrier; 
                $email = str_replace('(', '', $email);
                $email = str_replace(')', '', $email);
            }
            
            
            if($aircraft === 'true')
            {
               $this->CheckAndSaveAlert(21, $email, $sobj['custid'] );
            }
            if($currency === 'true')
            {
               $this->CheckAndSaveAlert(61, $email, $sobj['custid'] );
            }
            
            if($qualification === 'true')
            {
               $this->CheckAndSaveAlert(31, $email, $sobj['custid'] );
            }
            echo 'Success';
        }
        else 
        {
            echo 'No data passed';
        }
    }
    
    private function CheckAndSaveAlert($code, $email,$custid)
    {
        //Check verified and if record exists 
        $date = date('Y-m-d H:i:s');
        $alerts= $this->AlertEmailModel->getByClause(array("custid"=>$custid, "alertemail"=>$email));
        $verified = FALSE; 
        $flag = FALSE; 
        if(sizeof($alerts) != 0)
        {
            foreach ($alerts as $a)
            {
                if($a->verified == 1)
                {
                    $verified = TRUE; 
                }
                if($a->alerttype == $code)
                {
                    $flag = TRUE; 
                }
            }
            if($flag === FALSE)
            {
                $data = array("alertemail"=>$email, "custid"=>$custid, "alerttype"=>$code, 
                    "active"=>1, "pilotid" => null, "verified"=>$verified==TRUE?"1":"0", "lastupdated"=>$date );
                $this->AlertEmailModel->insert($data);
            }
        }
        else 
        {
            $data = array("alertemail"=>$email, "custid"=>$custid, "alerttype"=>$code, 
                    "active"=>1, "pilotid" => null, "verified"=>"0",  "lastupdated"=>$date );
            $this->AlertEmailModel->insert($data);
        }
    }
    public function GetAlerts_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $alerts= $this->AlertEmailModel->getByClause(array("custid"=>$sobj['custid']));
        if($sobj['accounttype'] == 2)
        {
            $alerts= $this->AlertEmailModel->getByClause(array("custid"=>$sobj['custid2']));
        }
        echo json_encode(array("aaData"=>$alerts));
    }
    public function DeleteAlert($id)
    {
        $this->AlertEmailModel->delete($id);
        echo 'Success';
    }
    
    public function GetEditAlert($id)
    {
        $this->CheckAccess();
        $alerts = $this->AlertEmailModel->getByClause(array("id"=>$id));
        $data['Alert'] = $alerts[0];      
        $data['Carrier'] = $this->CarierModel->getCarrier_WithValue('edtCarrier', '', '');  
        $resp =  $this->load->view('OperatorAdmin/EditAlert',$data , TRUE);
        echo $resp; 
    }
    
    public function SaveEditAlert()
    {
        if($this->input->post('edtEmail') != '')
        {
            $email = $this->input->post('edtEmail');
            $id = $this->input->post('edtID');
            $data = array('alertemail'=>$email);
            $this->AlertEmailModel->update($data, $id);
            echo 'Success';
        }
        else 
        {
            echo 'No data passed';
        }
    }
            
    public function AlertSetup()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
        $this->load->view('MyAccount/header', $data);
        
        $sobj = $this->session->userdata('AccountObject');       
        $cid = $sobj['custid']; 
        if($sobj['accounttype'] == 2)
        {
            $cid = $sobj['custid'];
        }
        
        $setup = $this->AlertModel->getByClause(array("custid"=>$cid));
        
        if(sizeof($setup) == 0)
        {
            $date = date('Y-m-d H:i:s');
            //Create new record 
            $setup = array("custid"=>$cid, "email"=>$sobj['email'], "training30days" => 0, "training15days"=>0, 
                "trainingdue"=>0, "currency30days"=>0, "currency15days"=>0, "currencydue"=>0, 
                "maintenance30days"=>0, "maintenance15days"=>0, "maintenancedue"=>0, 
                "maintenance25hours"=>0, "maintenance10hours"=>0, "maintenance5hours"=>0, "datecreated"=>$date);
            $this->AlertModel->insert($setup);
            $setup = $this->AlertModel->getByClause(array("custid"=>$cid));
        }
        $setup = $setup[0];
        
        $data['setup'] = $setup;
		 $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''], // Link for Scheduling
            ['label' => 'Alerts', 'url' => ''], // No URL for Add Trip (just a title)
        ];
        $this->load->view('OperatorAdmin/alertsetup', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function SaveAlertSetup()
    {
        $data = array();
        foreach($_POST as $key => $value)
        {
            $v = $value;
            if($key != 'id'){
                $v = ($value == 'true'?'1':'0');  
            }
            $data[$key] = $v; 
        }
        $this->AlertModel->update($data, $data['id']);
        echo 'Success';
    }
    

    public function MaintenanceUser()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFlightData Settings';
        $this->load->view('MyAccount/header', $data);
        $this->load->view('OperatorAdmin/addmaintusr');
        $this->load->view('MyAccount/footer');
    }
    
    public function SaveAddMaintenance()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');  
        $date = date('Y-m-d H:i:s');
        if($this->input->post('txMFirstName') != '')
        {
            $fname = $this->input->post('txMFirstName');
            $lname = $this->input->post('txMLastName');
            $email = $this->input->post('txMEmail');
            $mcode = $this->PilotModel->generatePilotCode($sobj['custid']);
            
            $data = array("companyname"=>"", "firstname"=>$fname, "lastname"=>$lname, "email"=>$email, 
                "manitcode"=>$mcode, "maintusr"=>1, "useflightaware"=>0, "accounttype"=>4,
                "active"=>0, "password"=>"abc123", "operatoridd"=>$sobj['custid'], "datecreated"=>$date);
            $id = $this->ClientModel->insert($data);
            
            $data['custid'] = $id;
            $message = $this->ClientModel->GenerateMaintMessage($data);
            
            if($email != '' && $email != null)
            {
                $this->EmailModel->SendEmails("info@myFLIGHTDATA.com", $email, "", "", "myFLIGHTDATA", $message, "", "");
            }
            echo 'Success';
        }
        else 
        {
            echo 'No data passed';
        }
        
    }
    
    public function SaveAddFAA()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');  
        $date = date('Y-m-d H:i:s');
        if($this->input->post('txFFirstName') != '')
        {
            $fname = $this->input->post('txFFirstName');
            $lname = $this->input->post('txFLastName');
            $email = $this->input->post('txFEmail');
            $mcode = $this->PilotModel->generatePilotCode($sobj['custid']);
            
            $data = array("companyname"=>"", "firstname"=>$fname, "lastname"=>$lname, "email"=>$email, 
                "faacode"=>$mcode, "maintusr"=>0,"faausr"=>1, "useflightaware"=>0, "accounttype"=>5,
                "active"=>0, "password"=>"abc123", "operatoridd"=>$sobj['custid'], "datecreated"=>$date);
            $id = $this->ClientModel->insert($data);
            
            $data['custid'] = $id;
            $message = $this->ClientModel->GenerateFAAMessage($data);
            
            if($email != '' && $email != null)
            {
                $this->EmailModel->SendEmails("info@myFLIGHTDATA.com", $email, "", "", "myFLIGHTDATA", $message, "", "");
            }
            echo 'Success';
        }
        else 
        {
            echo 'No data passed';
        }
    }
    
    public function check()
    {
        
        $this->CheckAccess();
         $sobj = $this->session->userdata('AccountObject'); 
        
        $ods= $this->ClientOrderModel->getByClause(array("custid"=>$sobj['custid']));
        echo $this->EncryptionModel->encDec($ods[0]->cardnumber, 71);
    }
    
    public function PayNow()
    {
        
        $data['operatoradmin'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFlightData Settings';
        $sobj = $this->session->userdata('AccountObject'); 
        $this->load->view('MyAccount/header', $data);
        
        $ods= $this->ClientOrderModel->getByClause(array("custid"=>$sobj['custid']));
        $data['ClientOrder'] = null; 
        if(sizeof($ods)>0)
        {
            //Try to decode card number 
            $order = $ods[0];
            $cnum = $this->EncryptionModel->encDec($order->cardnumber, 71);
            $cnum = substr($cnum, sizeof($cnum)-5, 4);
            $data['ClientOrder'] = $order;
            $data['newcardnumber'] = 'xxx-'.$cnum;
        }
        $data['States'] = $this->GeneralModel->getStates_Drp('drpState', $sobj['state']);
        
        $this->load->view('OperatorAdmin/paynow', $data);
        $this->load->view('MyAccount/footer');
    }

    
    public function SavePayNow()
    {
        $data['operatoradmin'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject'); 
        $date = date('Y-m-d H:i:s');
        if($this->input->post('creditcardcardNumber') != '')
        {
            $cnum = $this->input->post('creditcardcardNumber');
            $type = $this->input->post('creditcard.type');
            $cvv = $this->input->post('creditcardcvc');
            $exm = $this->input->post('creditcardexpmonth');
            $exy = $this->input->post('creditcardexpyear');
            $atype = $this->input->post('rdAddress');
            
            $fname = $this->input->post('txFirstName');
            $lname = $this->input->post('txLastName');
            $add1 = $this->input->post('txAddress1');
            $add2 = $this->input->post('txAddress2');
            $city = $this->input->post('txCity');
            $state = $this->input->post('drpState');
            $zip = $this->input->post('txZip');
            $phone = $this->input->post('txPhone');
            //If address is existing address, fetch from db (session)
            if($atype == 'setup')
            {
                $fname = $sobj['firstname'];
                $lname = $sobj['lastname'];
                $add1 = $sobj['address1'];
                $add2 = $sobj['address2'];
                $city = $sobj['city'];
                $state = $sobj['state'];
                $zip = $sobj['zip'];
                $phone = $sobj['phone'];
            }
            $edate = $exy.'-'.$exm.'-01';
            $cnum = $this->EncryptionModel->encDec($cnum, 71);
            $data = array("custid"=>$sobj['custid'], "firstname"=>$fname, "lastname"=>$lname, "address1"=>$add1, 
                "address2"=>$add2, "city"=>$city, "state"=>$state, "zip"=>$zip, "phone"=>$phone, 
                "email"=>$sobj['email'], "cardnumber"=>$cnum, "expirationDate"=>$edate, "cardcode"=>$cvv, 
                "startdate"=>$date, "loginip"=>$this->input->ip_address());
            
            //Check if record exist, if yes, update, if not, new record 
            $ods= $this->ClientOrderModel->getByClause(array("custid"=>$sobj['custid']));
            if(sizeof($ods)>0)
            {
                $id = $ods[0]->id;
                $this->ClientOrderModel->update($data, $id);
            }
            else 
            {
                $this->ClientOrderModel->insert($data);
            }
            echo 'Success';
            
            
        }
        else 
        {
            echo 'No data passed';
        }
    }

    public function OperatorPayment()
    {
        $this->load->model('PayMoneyModel');
        $this->load->model('FeesModel');
        $this->load->library('stripe_lib'); 
        $this->CheckAccess();
        
        $data['operatoradmin'] = '';
        $this->load->view('MyAccount/header_lock', $data);
        
        $sobj = $this->session->userdata('AccountObject');  
        //Get the card information 

        $ods= $this->ClientOrderModel->getByClause(array("custid"=>$sobj['custid']));
        $data['ClientOrder'] = null; 

        if(sizeof($ods)>0)
        {
            //Try to decode card number 
            $order = $ods[0];
            $cnum = $this->EncryptionModel->encDec($order->cardnumber, 71);
            $cnum = substr($cnum, strlen($cnum)-5, 4);
            $data['ClientOrder'] = $order;
            $data['newcardnumber'] = 'xxx-'.$cnum;
        }

        //Generate Stripe Token
        
        $data['Token1'] = null; 
        $data['Token2'] = null; 
		$data['Token3'] = null;
		
        $data['PKey'] = $this->stripe_lib->getPublicKey(); 
        $orderID = strtoupper(str_replace('.','',uniqid('', true))); 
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
      //$tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_HMwoCkYJ1c8hKg');
	  //echo($sobj['email']);die;
	  $email=$sobj['email'];//dleandro@dogeaviation.com;
      $tresult3 = $this->stripe_lib->createToken($email, 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_HMwoCkYJ1c8hKg');
     //  var_dump($tresult3);
	  //  $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_1IoXFmJmlGOdK6o1Jm7o987s');
       /// $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan $60/mo/aircraft', 60, $sobj['custid'],'price_HMwoCkYJ1c8hKg');
        
        if($tresult3)
        {
            $data['Token3'] =  $tresult3['id'];
        }
        
//var_dump($sobj);
//var_dump($tresult3);
        // //Get fees
        // $fees = $this->FeesModel->get();
        // $data['Fees'] = $fees[0];
        //pass it to view   
        $this->load->view('OperatorAdmin/operatorpayment', $data);
        $this->load->view('MyAccount/footer_lock');

    }

    public function PaymentSuccess()
    {
        $this->load->model('PayMoneyModel');
        $this->CheckAccess();

        $sid = $this->input->get('verify_id');
        if(!($sid) || $sid == '')
        {
            redirect('OperatorAdmin/OperatorPayment');
            return; 
        }
        $sobj = $this->session->userdata('AccountObject');  

        //Update record
        $pmoney = $this->PayMoneyModel->getByClause(array("custid"=>$sobj['custid']));
        if($pmoney != null)
        {
            $data = array("signupfeepaid"=>1, "reccurencefeepaid"=>1,"subscriptionidn"=>$sid,
            "transactionidn"=>$sid);
            $this->PayMoneyModel->update($data, $pmoney->custid);
        }

        $this->load->view('MyAccount/header_lock');
        $this->load->view('OperatorAdmin/paymentsuccess');
        $this->load->view('MyAccount/footer_lock');
    }

    
    public function PaymentCancel()
    {
        $this->CheckAccess();
        $this->load->view('MyAccount/header_lock');
        $this->load->view('OperatorAdmin/paymentcancel');
        $this->load->view('MyAccount/footer_lock');
        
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
	public function collectPayment(){
		

				 $this->load->config('stripe'); 
         
				// Include the Stripe PHP bindings library 
				require APPPATH .'third_party/stripe-php/init.php';
				$this->CheckAccess();				
				  $sobj = $this->session->userdata('AccountObject');  
				//\Stripe\Stripe::setApiKey('YOUR_SECRET_KEY'); // Replace with your Stripe secret key
				\Stripe\Stripe::setApiKey($this->config->item('stripe_api_key')); 
				// Get the payment method ID from the request
				$input = file_get_contents('php://input');
				$data = json_decode($input, true);
				
				$paymentMethodId = $data['paymentMethodId'];
				$customerName = $sobj['firstname']; // Example: Customer name from request
				$customerEmail = $sobj['email']; // Example: Customer email from request

				try {
				// Check if the customer already exists in Stripe by email
				$existingCustomers = \Stripe\Customer::all(['email' => $customerEmail, 'limit' => 1]);
				$customerId = null;

				if (count($existingCustomers->data) > 0) {
				// Customer exists, retrieve their ID
				$customerId = $existingCustomers->data[0]->id;
				} else {
				// Create a new customer in Stripe
				$customer = \Stripe\Customer::create([
				'name' => $customerName,
				'email' => $customerEmail,
				'payment_method' => $paymentMethodId,
				]);
				$customerId = $customer->id;
				}

				// Create a PaymentIntent
				$paymentIntent = \Stripe\PaymentIntent::create([
				'amount' => 6000, // Amount in cents ($60.00)
				'currency' => 'usd',
				'payment_method' => $paymentMethodId,
				'customer' => $customerId, // Attach the customer to the payment intent
				'confirmation_method' => 'manual',
				'confirm' => true,
				'description' => 'Payment for Service XYZ', // Optional description for better tracking
				]);

				echo json_encode(['success' => true, 'paymentIntent' => $paymentIntent]);
				} catch (\Stripe\Exception\ApiErrorException $e) {
				echo json_encode(['error' => $e->getMessage()]);
				}

	}
	public function WebHook()
	{
	 $this->load->config('stripe'); 
         
        // Include the Stripe PHP bindings library 
        require APPPATH .'third_party/stripe-php/init.php'; 
         
        // Set API key 
        \Stripe\Stripe::setApiKey($this->config->item('stripe_api_key')); 
	  //$this->load->library('stripe');
	//	Stripe::setApiKey($this->CI->config->item('stripe_api_key'));

			$payload = @file_get_contents('php://input');
				$event = null;

				try {
				$event = \Stripe\Event::constructFrom(
				json_decode($payload, true)
				);
				} catch(\UnexpectedValueException $e) {
				// Invalid payload
				http_response_code(400);
				exit();
				}
				// Handle the event
				switch ($event->type) {
				case 'invoice.payment_succeeded':
				$paymentIntent = $event->data->object; // contains a \Stripe\PaymentIntent
				$intent = $event->data->object;
				$order = $event->data->object->charges->data[0]->email; // this is my line of code
		
	   
					break;
				
				case 'payment_intent.succeeded':
				$paymentIntent = $event->data->object; // contains a \Stripe\PaymentIntent
				$intent = $event->data->object;
				$orderEmail = $event->data->object->charges->data[0]->billing_details->email; // this is my line of code
				$orderAmount = $event->data->object->charges->data[0]->amount; // this is my line of code
				 $paidAmount = ($orderAmount/100);
				$orderName = $event->data->object->charges->data[0]->billing_details->name; 
				$status=$event->data->object->charges->data[0]->status;
				$invoice=$event->data->object->charges->data[0]->invoice;
				
				$this->load->library('session');
       
				$custid=$this->session->userdata("custid");
		
			$data=array("custName"=>$orderName,"custEmail"=>$orderEmail,"status"=>$status,"invoice"=>$invoice,"custid"=>$custid);
			$this->db->insert('stripewebhook',$data);
	
				break;
				case 'payment_method.attached':
				$paymentMethod = $event->data->object; // contains a \Stripe\PaymentMethod
				// Then define and call a method to handle the successful attachment of a PaymentMethod.
				// handlePaymentMethodAttached($paymentMethod);
				break;
				// ... handle other event types
				default:
				echo 'Received unknown event type ' . $event->type;
				}

				http_response_code(200);
		
		}
    /**
     * Part 135.267 Legality Limits Configuration Page
     */
    public function LegalityLimits()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        $data['title'] = 'Legality Limits';
        $data['operatoradmin'] = '';
        $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''],
            ['label' => 'Legality Limits', 'url' => '']
        ];
        
        // Load current limits
        $query = $this->db->select('legality_limits')
            ->from('clientinfo')
            ->where('custid', $sobj['custid'])
            ->get();
        
        $limits = [
            'single_pilot_flight_24h' => 480,       // 8 hours
            'two_pilot_flight_24h' => 600,          // 10 hours
            'duty_period_max' => 840,               // 14 hours
            'required_rest_prior' => 960,           // 16 hours
            'calendar_quarter_limit' => 30000,      // 500 hours
            'two_quarters_limit' => 48000,          // 800 hours
            'calendar_year_limit' => 84000,         // 1,400 hours
            'warn_threshold_percent' => 85          // 85%
        ];
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            if ($row->legality_limits !== null && $row->legality_limits !== '') {
                $customLimits = json_decode($row->legality_limits, true);
                if (is_array($customLimits) && !empty($customLimits)) {
                    $limits = array_merge($limits, $customLimits);
                }
            }
        }
        
        $data['limits'] = $limits;
        
        $this->load->view('MyAccount/header', $data);
        $this->load->view('OperatorAdmin/LegalityLimits', $data);
        $this->load->view('MyAccount/footer');
    }
    
    /**
     * Save Legality Limits (AJAX endpoint)
     */
    public function SaveLegalityLimits()
    {
        header('Content-Type: application/json');
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        // Get POST data
        $limits = [
            'single_pilot_flight_24h' => (int)$this->input->post('single_pilot_flight_24h'),
            'two_pilot_flight_24h' => (int)$this->input->post('two_pilot_flight_24h'),
            'duty_period_max' => (int)$this->input->post('duty_period_max'),
            'required_rest_prior' => (int)$this->input->post('required_rest_prior'),
            'calendar_quarter_limit' => (int)$this->input->post('calendar_quarter_limit'),
            'two_quarters_limit' => (int)$this->input->post('two_quarters_limit'),
            'calendar_year_limit' => (int)$this->input->post('calendar_year_limit'),
            'warn_threshold_percent' => (int)$this->input->post('warn_threshold_percent')
        ];
        
        // Basic validation
        if ($limits['single_pilot_flight_24h'] < 60 || $limits['single_pilot_flight_24h'] > 960) {
            echo json_encode(['success' => false, 'message' => 'Single pilot flight limit must be between 1 and 16 hours']);
            return;
        }
        
        if ($limits['two_pilot_flight_24h'] < 60 || $limits['two_pilot_flight_24h'] > 960) {
            echo json_encode(['success' => false, 'message' => 'Two pilot flight limit must be between 1 and 16 hours']);
            return;
        }
        
        if ($limits['duty_period_max'] < 60 || $limits['duty_period_max'] > 1440) {
            echo json_encode(['success' => false, 'message' => 'Duty period limit must be between 1 and 24 hours']);
            return;
        }
        
        if ($limits['required_rest_prior'] < 60 || $limits['required_rest_prior'] > 1440) {
            echo json_encode(['success' => false, 'message' => 'Required rest must be between 1 and 24 hours']);
            return;
        }
        
        if ($limits['calendar_quarter_limit'] < 60 || $limits['calendar_quarter_limit'] > 60000) {
            echo json_encode(['success' => false, 'message' => 'Calendar quarter limit must be between 1 and 1000 hours']);
            return;
        }
        
        if ($limits['two_quarters_limit'] < 60 || $limits['two_quarters_limit'] > 90000) {
            echo json_encode(['success' => false, 'message' => 'Two quarters limit must be between 1 and 1500 hours']);
            return;
        }
        
        if ($limits['calendar_year_limit'] < 60 || $limits['calendar_year_limit'] > 150000) {
            echo json_encode(['success' => false, 'message' => 'Calendar year limit must be between 1 and 2500 hours']);
            return;
        }
        
        if ($limits['warn_threshold_percent'] < 50 || $limits['warn_threshold_percent'] > 100) {
            echo json_encode(['success' => false, 'message' => 'Warning threshold must be between 50% and 100%']);
            return;
        }
        
        // Save to database
        $data = [
            'legality_limits' => json_encode($limits)
        ];
        
        $this->db->where('custid', $sobj['custid']);
        $this->db->update('clientinfo', $data);
        
        if ($this->db->affected_rows() >= 0) {
            echo json_encode(['success' => true, 'message' => 'Legality limits saved successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save limits']);
        }
    }
    
    /**
     * Reset Legality Limits to FAA Defaults (AJAX endpoint)
     */
    public function ResetLegalityLimits()
    {
        header('Content-Type: application/json');
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        // Set to NULL to use defaults
        $data = [
            'legality_limits' => null
        ];
        
        $this->db->where('custid', $sobj['custid']);
        $this->db->update('clientinfo', $data);
        
        // Always return success (affected_rows can be 0 if already NULL, which is fine)
        echo json_encode(['success' => true, 'message' => 'Limits reset to FAA defaults']);
    }
    
    public  function Logout()
    {
        $this->load->library('session');
        $this->session->unset_userdata('AccountAccess');
        $this->session->unset_userdata('AccountObject');
        redirect('MyAccount/Login');
    }
}
