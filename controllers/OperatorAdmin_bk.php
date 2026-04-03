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
        $this->load->view('OperatorAdmin/myprofile', $data);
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
            
            $data = array("companyname"=>$cname, "timezone"=>$tzone, "firstname"=>$fname, "lastname"=>$lname, 
                "address1"=>$add1, "address2"=>$add2, "city"=>$city, "state"=>$state, "zip"=>$zip, 
                "phone"=>$phone, "cell"=>$mobile, "fax"=>$fax, "email"=>$email, "password"=>$password);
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
        $tresult = $this->stripe_lib->createToken($sobj['email'], 'per month', 30, $sobj['custid']);
        if($tresult)
        {
            $data['Token1'] =  $tresult['id'];
        }
        $orderID = strtoupper(str_replace('.','',uniqid('', true))); 
        $tresult2 = $this->stripe_lib->createToken($sobj['email'], 'per month', 45, $sobj['custid']);
        
        if($tresult2)
        {
            $data['Token2'] =  $tresult2['id'];
        }
        
		
		$orderID = strtoupper(str_replace('.','',uniqid('', true))); 
        $tresult3 = $this->stripe_lib->createToken($sobj['email'], 'Full Plan', 60, $sobj['custid']);
        
        if($tresult3)
        {
            $data['Token3'] =  $tresult3['id'];
        }
        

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

        $sid = $this->input->get('verify');
		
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
    public  function Logout()
    {
        $this->load->library('session');
        $this->session->unset_userdata('AccountAccess');
        $this->session->unset_userdata('AccountObject');
        redirect('MyAccount/Login');
    }
}
