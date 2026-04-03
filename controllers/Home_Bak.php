<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home_Back extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('ContactModel');
        $this->load->model('EmailModel');
    }
    
    public function Index()
    {
        $this->load->view('Home/header');
        $this->load->view('Home/index');
        $this->load->view('Home/footer');
    }
    
    public function ContactUs()
    {
        $this->load->view('Home/header');
         $this->load->library('session');
        $this->load->view('Home/contactus');
        $this->load->view('Home/footer');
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
						 "MyFlighData.com Contact Us Alert", $message, "", "");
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
        $data['States'] = $this->GeneralModel->getStates_Drp('drpState', '');
        $data['TimeZones'] = $this->GeneralModel->getTimeZone_Drp('drpTimeZone', '');
        $this->load->view('Home/SignUp', $data);
        
    }
    
    public function DoSignUp()
    {
        $this->load->model('ClientModel');
        $this->load->model('PayMoneyModel');
        $msg = '';
        if($this->input->post('rdType') != null && $this->input->post('rdType') != '')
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
                        "haslogo"=>0, "timezone"=>$tzone, "email"=>$email, "accounttype"=>1);
                    
                        //Add to database 
                        $id = $this->ClientModel->insert($data);
                        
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

                        //redirect('Myaccount/Login');
                        $msg = 'Success';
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
                        "haslogo"=>0, "timezone"=>$tzone, "email"=>$email);
                    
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
                        "haslogo"=>0, "timezone"=>$tzone, "email"=>$email);
                    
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


  
           
            echo $msg; 
        }
        else 
        {
            echo 'No data passed';
        }
        
    }

    public function Plans()
    {
        $this->load->view('Home/header2');
       $this->load->view('Home/plans');
       $this->load->view('Home/footer2');
    }
    
}
