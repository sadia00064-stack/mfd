<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Aircraft extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('AuthenticationModel');
        $this->load->model('AircraftModel');
        $this->load->model('LegTypeModel');
        $this->load->model('FeesModel');
        $this->load->model('ClientOrderModel');
        $this->load->model('GeneralModel');
    }
	  public function getOperations() {
        //$this->load->model('Aircraft_model');
        $aircraft_id = $this->input->get('aircraft_id');

        $operations = $this->AircraftModel->get_operations($aircraft_id);

        $default_ops = ["VFR", "IFR", "RVSM", "MNSP", "ETOPS"];
        $selected_default = [];
        $custom_operations = [];

        foreach ($operations as $op) {
            if (in_array($op['operation_name'], $default_ops)) {
                $selected_default[] = $op['operation_name'];
            } else {
                $custom_operations[] = $op['operation_name'];
            }
        }

        echo json_encode([
            "default_operations" => $selected_default,
            "custom_operations" => $custom_operations
        ]);
    }
	    public function Flow()
    {
      
		$data['title'] = 'myFLIGHTDATA Recording';
		$this->CheckAccess();
		$this->load->view('MyAccount/header', $data);
		$this->load->view('Aircraft/flow', '');
		$this->load->view('MyAccount/footer', $data);
    }
    
    
    public function Index()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $ltype = $this->LegTypeModel->getOperatorLType_Drp($sobj['custid'], 'drpLegType', '', '');
        $moptions = $this->LegTypeModel->getMaintenanceTOption_Drp('drpMOption');

        $data['LegTypes'] = $ltype;
        $data['MOptions'] = $moptions;
        $data['user'] = $sobj;
        $data['title'] = 'Aircraft List - myFLIGHTDATA';
        $data['active_menu'] = 'aircraft_list';

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Aircraft/index', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }
     public function GetAircraftMapping_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $aircrafts = $this->AircraftModel->getPilotAircraftMapping($sobj['custid'], 1, 0);
        echo json_encode(array("aaData"=>$aircrafts));
    }
    
    
    public function GetAircraftList_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $aircrafts = $this->AircraftModel->getAircraftList($sobj['custid'], 0);
        echo json_encode(array("aaData"=>$aircrafts));
    }
    
    public function ArchiveAircraft($id)
    {
        $data = array("isarchived"=>1);
        $this->AircraftModel->update($data,$id);
        echo 'Success';
    }
    
    public function GetAdjust($id)
    {
	 $this->CheckAccess();
		$sobj = $this->session->userdata('AccountObject');
        $data['Aircraft'] = $this->AircraftModel->getAircraftAdjustByID($id);
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Drp($sobj['custid'], 'edtLegType', $data['Aircraft']->legtype, '');
        $data['MOptions'] = $this->LegTypeModel->getMaintenanceTOption_Drp('edtMOption', $data['Aircraft']->trackmaintenancetime);; 
	 $resp =  $this->load->view('Aircraft/AdjustAircraft',$data , TRUE);
        echo $resp; 
    }
    
    public function test()
    {
        $tst = explode(':', "1200");
        var_dump($tst);
        echo count($tst);
    }
    public function SaveAdjustFlight()
    {
		
        if($this->input->post('Adjust') != null)
        {
            $type = $this->input->post('adjAirType');
            $cat = $this->input->post('adjCategory');
            $class = $this->input->post('adjClass');
            $actualTime = $this->input->post('adjActualTime');
            // adjActCycle intentionally ignored — field removed from UI, never saved
            $initialCycle = $this->input->post('adjICycle');
            $id = $this->input->post('drpID');
            $currentTime =  $this->input->post('adjChours');
			  $Startmaint =  $this->input->post('txStartMaint1');
            //adjCCycle
            $maint = $this->input->post('drpMaintenance');
			 $ltype = $this->input->post('edtLegType');
   
            $maint = $this->input->post('edtMOption');
			
			
            $maxtakeoff = $this->input->post('txMaxtakeoff1');
            $maxlanding = $this->input->post('txMaxlanding1');
            $fwdCG = $this->input->post('txFwdCG1');
            $aftCG = $this->input->post('txAftCG1');
			
			
            $totaltime = 0;
            if($actualTime == '' || $actualTime == null)
            {
                $totaltime = $currentTime;
            }
            else 
            {
                if($maint === 'HOBBS meter' || $maint === 'Off/On time')
                {
                    $spt = explode(':', $actualTime);
                    if(count($spt) === 1)
                    {
                        $totaltime = $actualTime *60;
                    }
                    else 
                    {
                        $totaltime = ($spt[0]*60)+$spt[1]; 
                    }
					}
            }
            
            //Now we update 
            $data = array("aircraft_type"=>$type, "category"=>$cat, "class"=>$class, "initialtime"=>$totaltime, 
                "initialcycles"=>$initialCycle, "legtype"=>$ltype,"trackmaintenancetime"=>$maint,"startmaintenence"=>$Startmaint,"maxtakeoff"=> $maxtakeoff,"maxlanding"=> $maxlanding ,"fwdCG"=>$fwdCG,"aftCG"=> $aftCG);
            
            $this->AircraftModel->update($data, $id);
            ///operations for each aircraft 
			$operations = json_decode($this->input->post('operations'), true);

        if (!empty($id) && !empty($operations)) {
            $this->AircraftModel->save_operations($id, $operations);
		}
            
            echo 'Success';
        }
        else
        {
            echo 'No record parsed';
            
        }
    }
    
    public function GetEdit($id)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $data['Aircraft'] = $this->AircraftModel->getAircraftAdjustByID($id);
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Drp($sobj['custid'], 'edtLegType', $data['Aircraft']->legtype, '');
        
        $data['MOptions'] = $this->LegTypeModel->getMaintenanceTOption_Drp('edtMOption');; 
        $resp =  $this->load->view('Aircraft/EditAircraft',$data , TRUE);
        echo $resp; 
    }
    function SaveAddAircraft()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('txRegNo') != null)
        {
            $date = date('Y-m-d H:i:s');
            $rno = $this->input->post('txRegNo');
            $ltype = $this->input->post('drpLegType');
            $atime = $this->input->post('txATime');
            $cat = $this->input->post('txCategory');
            $class = $this->input->post('txClass');
            $cycle = $this->input->post('txCycles');
            $type = $this->input->post('txType');
            $maint = $this->input->post('drpMOption');
            $Startmaint = $this->input->post('txStartMaint');
            $flightlog = $this->input->post('txFlightLogNo');
			
            $maxtakeoff = $this->input->post('txMaxtakeoff');
            $maxlanding = $this->input->post('txMaxlanding');
            $fwdCG = $this->input->post('txFwdCG');
            $aftCG = $this->input->post('txAftCG');
			
            $npilot = 1;
            $totalTime = 0;
            if($maint === "Do not track")
            {
                $atime = 0;
                $totalTime=0;
            }
            else if($maint === "HOBBS meter")
            {
                $totalTime = $atime * 60;
            }
            else //Off/On time
            {
                $totalTime = $atime * 60;
            }
            $cycle = ($cycle==""?0:$cycle);
            
            $active=1;
            if($sobj['accounttype']===4)
            {
                $active = 1;
            }
            //Create data 
            $data = array("aircrafttailnumber"=>$rno, "aircraft_type"=>$type, "legtype"=>$ltype, 
                "custid"=>$sobj['custid'], "flightplantype"=>'', "heartbeatunitno"=> '', "noofpilots"=>$npilot,
                "trackmaintenancetime"=>$maint, "category"=>$cat, "class"=>$class, "initialtime"=>$totalTime, 
                "initialcycles"=>$cycle, "active"=>$active, "datecreated"=>$date,"startmaintenence"=>$Startmaint,"flightlog"=>$flightlog,"maxtakeoff"=> $maxtakeoff,"maxlanding"=> $maxlanding ,"fwdCG"=>$fwdCG,"aftCG"=> $aftCG);
            $id = $this->AircraftModel->insertPilotAircraft($data);
            ///operations for each aircraft 
			$operations = json_decode($this->input->post('operations'), true);

        if (!empty($id) && !empty($operations)) {
            $this->AircraftModel->save_operations($id, $operations);
		}
            
            //Create client order
            $fees = $this->FeesModel->getFeeByID($sobj['accounttype']);
            $signup = $fees->setupfees;
            $firstair = $fees->firstfees;
            $otherair = $fees->otherfees;
            $airtotal = 0;
            //Get total airs by cust/operator 
            $cmdtext = "select count(*) as totalairs From pilot_aircraft where custid=".$sobj['custid'];
            $rw = $this->db->query($cmdtext)->row();
            $nair = $rw->totalairs;
            if($nair == 1)
            {
                $airtotal = $airtotal + $nair;
            }
            else 
            {
                $airtotal = $firstair + ($nair-1)+$otherair;
            }
            
            $dc = array("custid"=>$sobj['custid'], "totalamount"=>$signup, "monthamount"=>$airtotal);
            $this->ClientOrderModel->insert($dc);
            echo 'Success';
        }
        else 
        {
            echo 'No Data Sent';
        }
        
    }
    
    
    function SaveEditAircraft()
    {
        $this->CheckAccess();
        if($this->input->post('EditAircraft') != null)
        {
            $id=$this->input->post('edtID');
            $type = $this->input->post('edtAirType');
            $cat = $this->input->post('edtCategory');
            $class = $this->input->post('edtClass');
            $status = $this->input->post('edtStatus');
            $ltype = $this->input->post('edtLegType');
            $crew = $this->input->post('edtCrew');
            $tracking = $this->input->post('edtPlanType');
            $hbeat = $this->input->post('edtHeartBeat');
            $maint = $this->input->post('edtMOption');
            $atime = $this->input->post('edtTotalTime');
            
            $totalTime = 0;
            if($maint === "Do not track")
            {
                $atime = 0;
                $totalTime=0;
                
                //Delete every reminders
                $cmdtext = "Delete from aircraftreminders where aircraftid=".$id; 
                $this->db->query($cmdtext);
            }
            else if($maint === "HOBBS meter")
            {
                $totalTime = $atime * 60;
            }
            else 
            {
                $totalTime = $atime * 60;
            }
            //Create data 
            $data = array("status"=>$status, "flightplantype"=>$tracking, "heartbeatunitno"=> $hbeat,
                "legtype"=>$ltype,"noofpilots"=>$crew, "trackmaintenancetime"=>$maint,"category"=>$cat,
                "aircraft_type"=>$type, "class"=>$class,"initialtime"=>$totalTime);
            $this->AircraftModel->update($data, $id);
            
            echo 'Success';
        }
        else 
        {
            echo 'No Data Sent';
        }
        
    }
     
    function StatusData1()
    {
        $data['sdata'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA aircraft maintenence';
        $this->load->view('MyAccount/header', $data);
        $sobj = $this->session->userdata('AccountObject');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
        $data['Aircrafts2'] = $this->AircraftModel->getAircraftDrp2_WithValue($sobj['custid'], 'drpAircraft2', '','');
        $data['Aircrafts3'] = $this->AircraftModel->getAircraftDrp2_WithValue($sobj['custid'], 'drpAircraft3', '','');
        $data['Inspections'] = $this->AircraftModel->getInspectionType_Drp('drpInspections');
        $data['Frequency'] = $this->AircraftModel->getMFrequency_Drp('drpFrequency');
		$data['pilots']=$associativeArray;
		 $data['breadcrumbs'] = [
            ['label' => 'Aircraft', 'url' => ''], // Link for Scheduling
            ['label' => 'Maintenance', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
        $this->load->view('Aircraft/statusdata1', $data);
        $this->load->view('MyAccount/footer');
    }
    
    function StatusData()
    {
        $data['sdata'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA aircraft maintenence';
        $this->load->view('MyAccount/header', $data);
        $sobj = $this->session->userdata('AccountObject');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
        $data['Aircrafts2'] = $this->AircraftModel->getAircraftDrp2_WithValue($sobj['custid'], 'drpAircraft2', '','');
        $data['Aircrafts3'] = $this->AircraftModel->getAircraftDrp2_WithValue($sobj['custid'], 'drpAircraft3', '','');
        $data['Inspections'] = $this->AircraftModel->getInspectionType_Drp('drpInspections');
        $data['Frequency'] = $this->AircraftModel->getMFrequency_Drp('drpFrequency');
		$data['pilots']=$associativeArray;
		 $data['breadcrumbs'] = [
            ['label' => 'Aircraft', 'url' => ''], // Link for Scheduling
            ['label' => 'Maintenance', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
        $this->load->view('Aircraft/statusdata', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function GetMaintenance_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $maint= $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($sobj['custid'], 1, '');
        echo json_encode(array("aaData"=>$maint));
    }
    
    public function GetMaintenance2_req()
    {
        $this->CheckAccess();
        $airc = $this->input->get('Aircraft');
        $sobj = $this->session->userdata('AccountObject');       
        $maint= $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($sobj['custid'], 1, $airc);
        echo json_encode(array("aaData"=>$maint));
    }
 public function GetMel_req()
    {
        $this->CheckAccess();
        $airc = $this->input->get('Aircraft');
        $sobj = $this->session->userdata('AccountObject');   
        $maint= $this->AircraftModel->getAircraftMel($sobj['custid'], $airc);
        echo json_encode(array("aaData"=>$maint));
    }
     
    public function GetMaintenance_ForDashboard()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');       
        $maint= $this->AircraftModel->GetAllAircraftReminder_ForDashboard($sobj['custid'], 1);
        echo json_encode(array("aaData"=>$maint));
    }
    
    public function DeleteMaintenance($id)
    {
        $this->AircraftModel->DeleteReminder($id);
        echo 'Success';
    }
	
	 public function DeleteMel($id)
    {
        $this->AircraftModel->DeleteMel($id);
        echo 'Success';
    }
	
	public function SaveAddMEL()
	{
		$this->CheckAccess();
	  $sobj = $this->session->userdata('AccountObject');
        
        if($this->input->post('drpAircraft3') != null)
        {
            $date = date('Y-m-d H:i:s');
            $drpAircraft3 = $this->input->post('drpAircraft3');
            $dtexpire = $this->input->post('dtexpire');
            $drpRepair = $this->input->post('drpRepair');
            $txtAuthorized = $this->input->post('txtAuthorized');
            $txtSystem = $this->input->post('txtSystem');
            $txtAML = $this->input->post('txtAML');
            $txtNotes = $this->input->post('txtNotes');
            $duedate = $this->GeneralModel->FixDateFormat($this->input->post('dtexpire'));
			
		  $data = array("aircraftid"=>$drpAircraft3,"dtexpire"=>$duedate, "drpRepair"=>$drpRepair, 
                "txtAuthorized"=>$txtAuthorized, "txtSystem"=>$txtSystem,
                "txtAML"=>$txtAML, "txtNotes"=>$txtNotes,"custid"=>$sobj['custid']);
    //print_r($data);
	//        
            $this->AircraftModel->InsertAircraftMEL($data);
            echo "Success";
		}			
		
		
	}
    public function SaveAddMaintenance()
    {
        
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        if($this->input->post('drpAircraft') != null)
        {
            $date = date('Y-m-d H:i:s');
            $airc = $this->input->post('drpAircraft');
            $insp = $this->input->post('drpInspections');
            $ref = $this->input->post('txReference');
            $ftype = $this->input->post('drpFreqType');
            $freq = $this->input->post('drpFrequency');
            $days = $this->input->post('txDays');
            $duedate = $this->GeneralModel->FixDateFormat($this->input->post('dtDueDate'));
			$schdate = $this->GeneralModel->FixDateFormat($this->input->post('dtSchdate'));
            $hours = $this->input->post('txHours');
            
            $cycles = $this->input->post('txCycles');
            $before = $this->input->post('txBefore');
            
            $nNextInspectionDue=null;
            $frequency = 0;
            if($ftype == 'Month')
            {
                $frequency = $freq; 
				$beginOn=$duedate;
				 $ndate = DateTime::createFromFormat('Y/m/d', $beginOn);
            $ndate->modify('+'.$frequency.' Month');
            $duedate = $ndate->format('Y-m-t');
                //$duedate = '1900/01/01';  New changes 11/23/2019
            }
            if($ftype == 'Days')
            {
                $frequency = $days; 
				$beginOn=$duedate;
				
            $frequency = $days; 
            $ndate = DateTime::createFromFormat('Y/m/d', $beginOn);
            $ndate->modify('+'.$frequency.' day');
            $duedate = $ndate->format('Y-m-t');
			
            }
            if($ftype == 'Hours')
            {
                $frequency = $hours; 
                $nNextInspectionDue = $hours; 
                $duedate = '1900/01/01';
            }
            if($ftype == 'Cycles')
            {
                $frequency = $cycles; 
            }
    
	
            $data = array("aircraftid"=>$airc, "reportid"=>1, "type"=>$insp, "frequencytype"=>$ftype, 
                "frequency"=>$frequency, "alerttime"=>$before, "compliedwith"=>"1900-01-01 00:00:00",
                "hourcompliedwith"=>0, "lastupdated"=>$date, "reference"=>$ref, "duedate"=>$duedate, 
                "nextinspectiondue"=>$nNextInspectionDue,"schedule_date"=>$schdate);
    //print_r($data);
	//        
            $this->AircraftModel->InsertAircraftReminder($data);
            
            echo 'Success';
        }
        else
        {
            echo 'No data parsed';
        }
    }

    
    public function GetMaintEdit($id)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        $reminder = $this->AircraftModel->getAircraftRemindersByClause(array("id"=>$id))[0];
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'edtAircraft', $reminder->aircraftid, '');
        $data['Inspections'] = $this->AircraftModel->getInspectionType_Drp('edtInspections');
        $data['Frequency'] = $this->AircraftModel->getMFrequency_Drp('edtFrequency');
        $data['Reminder'] = $reminder;        
        $resp =  $this->load->view('Aircraft/EditMaintenance',$data , TRUE);
        echo $resp; 
    }
    
    public function SaveEditMaintenance()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        if($this->input->post('edtAircraft') != null)
        {
            $date = date('Y-m-d H:i:s');
            $airc = $this->input->post('edtAircraft');
            $insp = $this->input->post('edtInspections');
            $ref = $this->input->post('edtReference');
            $ftype = $this->input->post('edtFreqType');
            $freq = $this->input->post('edtFrequency');
            $days = $this->input->post('edtDays');
            
            // Store "Last Complied with" date separately before it gets overwritten by calculations
            $compliedWith = $this->GeneralModel->FixDateFormat($this->input->post('edtDueDate'));
            $schdate = $this->GeneralModel->FixDateFormat($this->input->post('edtSchdate'));
            $hours = $this->input->post('edtHours');
            $dueHr = $this->input->post('etxDuehr');
            
            $cycles = $this->input->post('edtCycles');
            $before = $this->input->post('edtBefore');
            
            $id = $this->input->post('edID');
            
            $nNextInspectionDue=null;
            $frequency = 0;
            
            // Calculate next inspection due date based on frequency type
            $duedate = $compliedWith; // Start with "Last Complied with" date
            
            if($ftype == 'Month')
            {
                $frequency = $freq; 
                $beginOn = $compliedWith;
                $ndate = DateTime::createFromFormat('Y/m/d', $beginOn);
                $ndate->modify('+'.$frequency.' Month');
                $duedate = $ndate->format('Y-m-t');
            }
            if($ftype == 'Days')
            {
                $frequency = $days; 
                $beginOn = $compliedWith;
                $ndate = DateTime::createFromFormat('Y/m/d', $beginOn);
                $ndate->modify('+'.$frequency.' day');
                $duedate = $ndate->format('Y-m-t');
            }
            if($ftype == 'Hours')
            {
                $frequency = $hours; 
                $nNextInspectionDue = $hours; 
                $duedate = '1900/01/01';
            }
            if($ftype == 'Cycles')
            {
                $frequency = $cycles; 
            }
          

            $data = array("aircraftid"=>$airc, "reportid"=>1, "type"=>$insp, "frequencytype"=>$ftype, 
                "frequency"=>$frequency, "alerttime"=>$before, "compliedwith"=>$compliedWith,
                "hourcompliedwith"=>0,     "lastupdated"=>$date, "reference"=>$ref, "duedate"=>$duedate, 
                "nextinspectiondue"=>$nNextInspectionDue,"schedule_date"=>$schdate);
            
			
            $this->AircraftModel->UpdateAircraftReminder($data, $id);
            
            echo 'Success';
        }
        else
        {
            echo 'No data parsed';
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
    
    /**
     * Save Aircraft Total Time Correction (Admin Only)
     * Creates audit trail and updates aircraft TT
     */
    public function SaveTTCorrection()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        // Admin or Operator only - strict validation
        if($sobj['accounttype'] != 1 && $_SESSION['AccountType'] != 'Operator') {
            echo json_encode(array(
                "success" => false,
                "message" => "Access denied. Only administrators and operators can correct Total Time."
            ));
            return;
        }
        
        // Get POST data
        $aircraft_id = $this->input->post('aircraft_id');
        $old_tt = $this->input->post('old_tt');
        $new_tt = $this->input->post('new_tt');
        $correction_date = $this->input->post('correction_date');
        $reason = trim($this->input->post('reason'));
        $notes = trim($this->input->post('notes'));
        
        // Validation
        if(empty($aircraft_id) || empty($new_tt) || empty($correction_date) || empty($reason)) {
            echo json_encode(array(
                "success" => false,
                "message" => "Missing required fields. Please fill in all required information."
            ));
            return;
        }
        
        // Validate numeric values
        if(!is_numeric($new_tt) || $new_tt < 0) {
            echo json_encode(array(
                "success" => false,
                "message" => "Invalid Total Time value. Must be a positive number."
            ));
            return;
        }
        
        // Format correction date
        $formatted_date = $this->GeneralModel->FixDateFormat($correction_date);
        
        // Get current user info
        $sobj = $this->session->userdata('AccountObject');
        $user_id = isset($sobj['pilotid']) ? $sobj['pilotid'] : 0;
        $username = isset($sobj['username']) ? $sobj['username'] : 'Unknown';
        
        // Start transaction
        $this->db->trans_start();
        
        try {
            // 1. Get current aircraft data (before change)
            $oldAircraft = $this->db->where('id', $aircraft_id)->get('pilot_aircraft')->row_array();
            
            if(!$oldAircraft) {
                throw new Exception("Aircraft not found");
            }
            
            // 2. Insert audit trail record
            $this->load->model('AircraftModel');
            $audit_data = array(
                'aircraft_id' => $aircraft_id,
                'old_tt' => $old_tt,
                'new_tt' => $new_tt,
                'correction_date' => $formatted_date,
                'reason' => $reason,
                'notes' => $notes,
                'created_by_user_id' => $user_id,
                'created_by_username' => $username
            );
            
            $this->AircraftModel->saveTTCorrection($audit_data);

            // 2b. Sync to new maintenance system (maintenance_aftt_adjustments, baseline, history)
            $this->load->model('MaintenanceModel');
            $this->MaintenanceModel->syncCorrectionToNewSystem(
                $aircraft_id,
                $old_tt,
                $new_tt,
                $reason,
                $notes,
                $user_id
            );
            
            // 3. Update aircraft startmaintenence (current TT)
            $aircraft_update = array(
                'startmaintenence' => $new_tt
            );
            
            $this->db->where('id', $aircraft_id);
            $this->db->update('pilot_aircraft', $aircraft_update);
            
            // 4. Get updated aircraft data (after change)
            $newAircraft = $this->db->where('id', $aircraft_id)->get('pilot_aircraft')->row_array();
            
            // 5. Log change using existing Change_tracker
            $this->load->library('change_tracker');
            $this->change_tracker->track(
                'pilot_aircraft',
                $aircraft_id,
                $oldAircraft,
                $newAircraft,
                'Admin TT Correction: ' . substr($reason, 0, 50)
            );
            
            // Commit transaction
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception("Database transaction failed");
            }
            
            // Success response
            echo json_encode(array(
                "success" => true,
                "message" => "Total Time corrected successfully from " . 
                            number_format($old_tt, 1) . " to " . 
                            number_format($new_tt, 1) . " hours.",
                "new_tt" => $new_tt
            ));
            
        } catch (Exception $e) {
            // Rollback on error
            $this->db->trans_rollback();
            
            echo json_encode(array(
                "success" => false,
                "message" => "Error saving TT correction: " . $e->getMessage()
            ));
        }
    }
    
    /**
     * Get TT Corrections History for an aircraft
     * Can return limited number for modal preview or all for full history
     */
    public function GetTTCorrections()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        // Access check - Admin or Operator only
        if($sobj['accounttype'] != 1 && $_SESSION['AccountType'] != 'Operator') {
            echo json_encode(array(
                "success" => false,
                "message" => "Access denied."
            ));
            return;
        }
        
        $aircraft_id = $this->input->get('aircraft_id');
        $limit = $this->input->get('limit'); // Optional: for preview (e.g., last 5)
        
        if(empty($aircraft_id)) {
            echo json_encode(array(
                "success" => false,
                "message" => "Aircraft ID is required."
            ));
            return;
        }
        
        $corrections = $this->AircraftModel->getTTCorrections($aircraft_id, $limit);
        
        echo json_encode(array(
            "success" => true,
            "data" => $corrections
        ));
    }

    public function Maintenance()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

        // Подготовка данных для вьюшки
        $data['user'] = $sobj;
        $data['title'] = 'Aircraft Maintenance - myFLIGHTDATA';
        $data['active_menu'] = 'aircraft_maintenance_new'; // Для подсветки активного пункта меню

        // Загружаем header, content, footer по паттерну CodeIgniter 3
        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Aircraft/maintenance', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }
}
