<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reporting extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
//        $this->load->model('AuthenticationModel');
//        $this->load->model('DutyTimeModel');
        $this->load->model('PilotModel');
        $this->load->model('AircraftModel');
        $this->load->model('LegTypeModel');
        $this->load->model('FlightLogModel');
        $this->load->model('PilotLeg');
    }
    
    public function Index()
    {
        redirect('MyAccount/Flight');
    }
    public function eforms()
    {
		$data['title'] = 'myFLIGHTDATA eforms ';
		        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
      
		$this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Reporting/eforms', $data);
        $this->load->view('NewUI/layout/footer', $data);
		
         }
    
    public function FlightLogData()
    {
        $data['reporting'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA flight log';
        $this->load->view('MyAccount/header', $data);
        
        
        $sobj = $this->session->userdata('AccountObject'); 
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrpName_WithValue($sobj['custid'], 'drpPilot', '', '');
        if($sobj['accounttype'] == '2')
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrpName2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrpName_WithValue($sobj['custid'], 'drpAircraft', '', '');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_DrpName($sobj['custid'], 'drpLegType', '', '');
        
        $data['Origins'] = $this->FlightLogModel->getOrigin_Drp('drpOrigin', '', '');
        $data['Destinations'] = $this->FlightLogModel->getDestination_Drp('drpDestination', '', '');
        
        $this->load->view('Reporting/flightlogdata', $data);
        $this->load->view('MyAccount/footer');
    }
   
    public function getFlightLogBook_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilot = $this->input->get('pilot');
        $ltype = $this->input->get('legtype');
        $from = $this->input->get('from');
        $to = $this->input->get('to');
        $aircraft = $this->input->get('Aircraft');
        $origin = $this->input->get('origin');
        $destination = $this->input->get('destination');
        
        $flighlogs = $this->FlightLogModel->getFlightLogBook($sobj['custid'], $pilot, $ltype, $from,
                $to, $aircraft, $origin, $destination, $sobj['accounttype']);
        echo json_encode(array("aaData"=>$flighlogs));
    }
    
    public function PilotQualification()
    {
         $data['reporting'] = '';
        $this->CheckAccess();
      $data['title'] = 'myFLIGHTDATA Pilot Qualification';
		$this->load->view('MyAccount/header', $data);
        
        
        $sobj = $this->session->userdata('AccountObject'); 
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        
        if($sobj['accounttype']==2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        $data['Type'] = $this->PilotModel->getReminderType_Drp('drpType');
        $this->load->view('Reporting/pilotqualification', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function GetAllPilotQuals_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        
        $pilot = $this->input->get('pilot');
        $type = $this->input->get('type');
        $status = $this->input->get('status');
        
        $pilots = $this->PilotModel->getPilotReminders_Rep($sobj['custid'], $pilot, $type, $status);
        echo json_encode(array("aaData"=>$pilots));
    }
    
    public function AircraftStatus()
    {
        $data['reporting'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA aircraft status';
        $this->load->view('MyAccount/header', $data);
        
        
        $sobj = $this->session->userdata('AccountObject'); 
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', '');
        
        	 $data['breadcrumbs'] = [
            ['label' => 'Reporting', 'url' => ''], // Link for Scheduling
            ['label' => 'Aircraft Maintenance', 'url' => ''], // No URL for Add Trip (just a title)
        ];
        $this->load->view('Reporting/aircraftstatus', $data);
        $this->load->view('MyAccount/footer');
    }

	
	public function PilotOffDuty()
    {
        $data['reporting'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA Duty Time';
        $this->load->view('MyAccount/header', $data);
        
        
        $sobj = $this->session->userdata('AccountObject'); 
		$data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        
        if($sobj['accounttype'] == 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        
        $this->load->view('Reporting/pilotoffduty', $data);
        $this->load->view('MyAccount/footer');
    }
	
	public function GetOffDuty_req()
	{
        $this->CheckAccess();
		$pilot = $this->input->get('pilot');
		$from = $this->input->get('from');
		$to = $this->input->get('to');
		
        $res= $this->PilotModel->getOffDuty($pilot, $from, $to);
        echo json_encode(array("aaData"=>$res));
	}
  

    
    public function DeleteAircraftReminder($id)
    {
        $this->AircraftModel->DeleteAircraftReminder($id);
        echo 'Success';
    }
    
    public function GetMaintenance_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');  
        
        $aircraft = $this->input->get('aicraft');
        
        $maint= $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($sobj['custid'], 1, $aircraft);
        echo json_encode(array("aaData"=>$maint));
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
        $resp =  $this->load->view('Reporting/EditMaintenance',$data , TRUE);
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
            $duedate = $this->input->post('edtDueDate');
            $hours = $this->input->post('edtHours');
            
            $cycles = $this->input->post('edtCycles');
            $before = $this->input->post('edtBefore');
            
            $id = $this->input->post('edID');
            
            $nNextInspectionDue=null;
            $frequency = 0;
            if($ftype == 'Month')
            {
                $frequency = $freq; 
                $duedate = '1900/01/01';
            }
            if($ftype == 'Days')
            {
                $frequency = $days; 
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
                "nextinspectiondue"=>$nNextInspectionDue);
            
            $this->AircraftModel->UpdateAircraftReminder($data, $id);
            
            echo 'Success';
        }
        else
        {
            echo 'No data parsed';
        }
    }
    
    
    public function ScheduleFlightTimeEntry()
    {
         $data['reporting'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA schedule flight entry';
        $this->load->view('MyAccount/header', $data);
   
         
        $sobj = $this->session->userdata('AccountObject'); 
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', 'loadCalender()');
        
        if($sobj['accounttype'] == 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], 'loadCalender()');
        }
        $this->load->view('Reporting/scheduleflightentry', $data);
        $this->load->view('MyAccount/footer');
    }
    
    //Currency
    
    public function GetFlightTime_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilot = $this->input->get('pilot');
        $res = $this->PilotLeg->getScheduledFlightTimes($sobj['custid'], $pilot);
        echo json_encode($res);
    }
    
    public function Currency()
    {
        $data['reporting'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA currency';
        $this->load->view('MyAccount/header', $data);
        
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', 'PilotChanged()','Show All','all');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], 'PilotChanged()');
        }
        
        
        //$this->load->view('Reporting/currency', $data); forcreated currency 
		
			 $data['breadcrumbs'] = [
            ['label' => 'Reporting', 'url' => ''], // Link for Scheduling
            ['label' => 'Currency', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
		$this->load->view('Reporting/reporting_currency', $data);
        $this->load->view('MyAccount/footer');
    }
	
    
    public function GetCurrency_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $currency = $this->PilotModel-> getPilotQualsByClause(array("custid"=>$sobj['custid'],
            "nextcurrencydue != " => 'Null'));
        if($sobj['accounttype']== 2)
        {
            $currency = $this->PilotModel-> getPilotQualsByClause(array("custid"=>$sobj['custid2'],
                "nextcurrencydue != " => 'Null'));
        }
        echo json_encode(array("aaData"=>$currency));
    }
    
	   public function GetCurrency_rec()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $currency = $this->PilotModel-> getPilotCurrByClause(array("custid"=>$sobj['custid'],
            "nextcurrencydue != " => 'Null'));
        if($sobj['accounttype']== 2)
        {
            $currency = $this->PilotModel-> getPilotQualsByClause(array("custid"=>$sobj['custid2'],
                "nextcurrencydue != " => 'Null'));
        }
        echo json_encode(array("aaData"=>$currency));
    }
    public function GetPilotCurrency_req($pilot)
    {
        $this->CheckAccess();
        $currency = $this->PilotModel->getPilotRemindersByClauses('', $pilot, 'Pilot Currency');
        echo json_encode(array("aaData"=>$currency));
    }
    
    
	
    public function GetPilotCurrency_rec($pilot)
    {
        $this->CheckAccess();
		  $sobj = $this->session->userdata('AccountObject');
		
		  $currency = $this->PilotModel->getPilotRecordCurrency($sobj['custid'], $pilot, 'Pilot Currency');
		  
		if($sobj['accounttype']== 2)        
        $currency = $this->PilotModel->getPilotRecordCurrency_pilot('', $pilot, 'Pilot Currency');
        echo json_encode(array("aaData"=>$currency));
    }
     
    public function PilotTraining()
    {
        $data['reporting'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA pilot training';
        $this->load->view('MyAccount/header', $data);
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', 'PilotChanged()');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], 'PilotChanged()');
        }
        
			 $data['breadcrumbs'] = [
            ['label' => 'Reporting', 'url' => ''], // Link for Scheduling
            ['label' => 'Training / Quals', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
        $this->load->view('Reporting/pilottraining', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function GetTraining_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $currency = $this->PilotModel-> getPilotQualsByClause(array("custid"=>$sobj['custid'],
            "nextqualdue != " => 'Null'));
        if($sobj['accounttype']== 2)
        {
            $currency = $this->PilotModel-> getPilotQualsByClause(array("custid"=>$sobj['custid2'],
                "nextqualdue != " => 'Null'));
        }
        echo json_encode(array("aaData"=>$currency));
    }
    
    public function GetPilotTraining_req($pilot)
    {
        $this->CheckAccess();
		  $sobj = $this->session->userdata('AccountObject');
		    if($sobj['accounttype']== 2)
        {
			$pilot=$sobj['pilotid'];
		}
	
        $currency = $this->PilotModel->getPilotRemindersByClauses('', $pilot, 'Pilot Qualifications');
        echo json_encode(array("aaData"=>$currency));
    }
    
    
    public function test()
    {
        //$this->getFlightDuty(21124, 2, 2019);
        //echo (new DateTime( date("2019-2-1")  ))->format('Y-m-t');
        echo date('Y');
        $dt = new DateTime( date("2019-2-1")  );
            $range1 = $dt;
            $range2 = clone $range1;
            $range2 = new DateTime( date($dt->format('Y-m-t')) );
            //var_dump($range2);
    }
    
    /**************************PFC REPORTS **************************************/
    
    public function PFCReport()
    {
        $data['reporting'] = '';
        $this->CheckAccess();
        
        $this->load->model('GeneralModel');
        $sobj = $this->session->userdata('AccountObject');
         $data['title'] = 'myFLIGHTDATA PFC report';
        $this->load->view('MyAccount/header', $data);
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        $data['Pilots2'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpFLPilot', '', '');
        $data['Pilots3'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpAFLPilot', '', '');
        $data['Pilots4'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpFQLPilot', '', '');
        if($sobj['accounttype']== 2)
        {
             $data['Pilots']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot','','');
             $data['Pilots2']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpFLPilot','','');
             $data['Pilots3']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpAFLPilot','','');
             $data['Pilots4']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpFQLPilot','','');
        }
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_List2($sobj['custid'], '');
        $data['months'] = $this->GeneralModel->getMonths();
        $data['years'] = $this->GeneralModel->getYear(2007, 2030);
        $data['Type'] = $this->PilotModel->getReminderType_Drp('drpType');
			 $data['breadcrumbs'] = [
            ['label' => 'Reporting', 'url' => ''], // Link for Scheduling
            ['label' => 'Compliance', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
        $this->load->view('Reporting/pfcreport', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function getFlightDuty_req()
    {
        $pid = $this->input->get('pilotid');
        $month = $this->input->get('month');
        $year = $this->input->get('year');
		 $leg = $this->input->get('leg');
        if($pid == '-1')
        {
            
            echo json_encode(array("aaData"=>array()));
        }
        else
        {
            $duties = $this->getFlightDuty($pid, $month, $year,$leg);
            $dutys = array();
            //Exclude day zero 
            foreach($duties as $d)
            {
                if($d['theday']>0)
                {
                    $dutys[] = $d;
                }
            }
            echo json_encode(array("aaData"=>$dutys));
        }
    }
    private function getFlightDuty($pid, $month, $year,$leg='')
    {
        $this->CheckAccess();
        $this->load->model('ClientModel');
        $this->load->model('DutyTimeModel');
        $opid  = $this->PilotModel->getOPIDOfPilot($pid);
        $operator = $this->ClientModel->getByClause(array("custid"=>$opid))[0];
        $cname = $operator->companyname;
        $raw = $this->DutyTimeModel->getDutyTimeForReport($pid, $month, $year,$leg);
        
        //Create Iteration from 1 to end of the month 
        $mstart = 1;
        $mend = cal_days_in_month(CAL_GREGORIAN, $month, $year);
        
        $theday = 0;
        $Duties = array();
        for($i = 1; $i<=$mend; $i++)
        {
            $frec = false; 
            $pic  =  $other  =  $totalflight =  $totaldutytime  = 0.0;
			$dutystart = $dutyend = '1900-1-1';
            $restperiods = 0;
            $dutyStarts = array();
            $dutyEnds = array();
            $dutyTotals = array();
            
            $DutyCount = 0;
            foreach ($raw  as $dr) //data row
            {
                if($dr->theday == $i)
                {
                    $frec = true; 
                    if(trim($dr->type) == "duty")
                    {
                        $dutystart = $dr->leg_out_time;
                        $dutyend = $dr->leg_in_time;
                        $totaldutytime += $dr->seconds;// ''added for dutytime seconds

                        $dutyStarts[] = $dutystart;
                        $dutyEnds[] = $dutyend;
                        $dutyTotals[] = $totaldutytime;

                        $DutyCount++;
                    }
                    else 
                    {
                        if($dr->crewposition != null)
                        {
                            if ($dr->crewposition = "1")  // 'i.e. CrewPosition=PIC
                            {
                                $pic += $dr->seconds;
                            }
                            else 
                            {
                                $other += $dr->seconds;
                            }
                        }
                        else 
                        {
                             $other += $dr->seconds; 
                        }
                    }

                }
                else
                {
                    if($dr->theday > $i)
                    {
                        break;
                    }
                }
            }
            
            $theday += 1;
            if($frec == true)
            {
                if($DutyCount < 1)
                {
                    $duty = array("start"=>$dutystart, "end"=>$dutyend, "pic"=>$pic, "other"=>$other, "month"=>$month, 
                    "year"=>$year, "logo"=>"", "companyname"=>$cname, "haslogo"=>0, "totaldutytime"=>$totaldutytime,
                    "restperiod"=>0, "theday"=>$theday, "revision" => "");
                    $Duties[] = $duty; 
                    
                }
                else 
                {
                    //if more than mone duty time the iterate through the dutytime arrays
                    for($j =0; $j<$DutyCount; $j++)
                    {
                        if($j<$DutyCount-1)
                        {
//                            if there are more records to come then only add the duty start and end times
//                            the day value shoud be set to 0 in order to prevent the day from being displayed
//                            on the report
                            $duty = array("start"=>$dutyStarts[$j], "end"=>$dutyEnds[$j], "pic"=>0, "other"=>0, "month"=>$month, 
                            "year"=>$year, "logo"=>"", "companyname"=>$cname, "haslogo"=>0, "totaldutytime"=>0,
                            "restperiod"=>0, "theday"=>0, "revision" => "");
                            $Duties[] = $duty; 
                        }
                        else 
                        {
                            //if this is the last record then update the totals
                            $duty = array("start"=>$dutyStarts[$j], "end"=>$dutyEnds[$j], "pic"=>$pic, "other"=>$other, "month"=>$month, 
                            "year"=>$year, "logo"=>"", "companyname"=>$cname, "haslogo"=>0, "totaldutytime"=>$totaldutytime,
                            "restperiod"=>0, "theday"=>$theday, "revision" => "");
                            $Duties[] = $duty; 
                        }
                        
                        
                    }
                }
            }
            else
            {
                $restperiods +=1;
                $duty = array("start"=>"1900-1-1", "end"=>"1900-1-1", "pic"=>0, "other"=>0, "month"=>$month, 
                    "year"=>$year, "logo"=>"", "companyname"=>$cname, "haslogo"=>0, "totaldutytime"=>0,
                    "restperiod"=>1, "theday"=>$theday, "revision" => "");
                $Duties[] = $duty; 
            }
        }
        return $Duties; 
    }
    
    public function getFlightLimit_req()
    {
        $pid = $this->input->post('pilot');
        $report = $this->getPilotFlightLimit($pid);
        $data['Report'] = $report;
		//var_dump($report);
        $resp =  $this->load->view('Reporting/Compliance/FlightTimeReport',$data , TRUE);
        echo $resp; 
    }
    public function getPilotFlightLimit($pid)
    {
        $this->CheckAccess();
        $months = array();
        //$pid = '21124';
        
        $dt = new DateTime(date('Y-m-1 H:i:s'));
        $total = 0;
        $t2Quarters = 0;
        $t1Quarters = 0;
        //First month 
        for($i=1; $i<12; $i++)
        {
            $dt->modify('-1 Month');
            $mt = $dt->format('m'); $yr = $dt->format('Y'); 
            $lm = $this->PilotLeg->getLimitByDate($pid, $mt, $yr); 
            $month = array("Year"=>$yr, "Month"=>$mt,
            "Name"=>$dt->format('F').' '.$dt->format('Y'), "Limit"=> $lm );
            
            $total +=  (float)$lm;
            
            if($i<6)
            {
                $t2Quarters += (float)$lm;
            }
            
            if($i<=3)
            {
                $t1Quarters += (float)$lm;
            }  
            $months[] = $month; 
        }
       
        $d0 = new DateTime();
        $d1 = clone $d0; $d1->modify('-1 Day');
        $d2 = clone $d1; $d2->modify('-2 Month');
        
        $n13 = 0;
        $fname = '';
        $legofftime= null; 
        
        
        $cmdtext = " select count(*) as totaltimes from pilot_legs where pilotid = ".$pid.
                " and (leg_off_time between '".$d2->format('Y-m-d')."' and '".$d0->format('Y-m-d')."') ".
                "group by '".$d0->format('Y-m-d')."'";
        $query = $this->db->query($cmdtext);
        $res = $query->row();
        
		if(is_object($res))
        if($res->totaltimes != null)
        {
            $legofftime = $res->totaltimes;
            $tday = $d2->diff($d0)->days;
            $n13 = $tday - $legofftime;
        }
        $pres = $this->PilotModel->getPilotPresignUp($pid);
        if($pres['Months2'] != null)
        {
            $n13 =  number_format($pres['Months2'], 1);
        }
        //Get summaries 
        $mx12Months = 1400;
		//var_dump($pres['Months12']);
		//var_dump($total);
		$t=(int)$pres['Months12'];
        $pr12Months = $total +$t;
        $rm12Months = $mx12Months - $pr12Months;
     
        $mx2Quarters = 800;
        $pr2Quarters =$pres['Quarters2'] +  $t2Quarters;
        $rm2Quarters = $mx2Quarters - $pr2Quarters;
        
        $mx1Quarter = 500;
        $pr1Quarters =$pres['Quarters1'] +  $t1Quarters;
        $rm1Quarters = $mx1Quarter - $pr1Quarters; 
        
        $mostl = min($rm12Months,$rm2Quarters, $rm1Quarters );
        $minrest  = 13;
        
        
        $tdays = cal_days_in_month(CAL_GREGORIAN, $d0->format('m'), $d0->format('Y'));
        
        $n14 = $minrest;
        if($minrest - $n13 > 0)
        {
            $n14 = $minrest - $n13;
        }
        $permitted = $tdays - $n14;
        $n17 = $permitted * 8;
        $n18 = $permitted * 10;
        $maxH = min($mostl, $n17);
        $maxH2Pilot = min($mostl, $n18);
        
        //get PIlot name 
        $pilot = $this->PilotModel->getPilotByClause(array("pilotid"=>$pid));
        $fname = $pilot->firstname.' '.$pilot->lastname; 
        $summary = array("MH12Months"=>$mx12Months, "FH12Months"=>$pr12Months, "RM12Months"=>$rm12Months,
            "MH2Quarters"=>number_format($mx2Quarters,1), "FH2Quarters"=>number_format($pr2Quarters,1), 
            "RM2Quarters"=>number_format($rm2Quarters,1), 
            "MH1Quarters"=>number_format($mx1Quarter,1), "FH1Quarters"=>number_format($pr1Quarters,1), 
            "RM1Quarters"=>number_format($rm1Quarters,1), 
            "MostLimiting"=>number_format($mostl,1), "MinimumRest"=>number_format($minrest,1), 
            "RPeriod24"=>number_format($n13,1), "TotalDays"=>$tdays, 
            "Permitted"=>number_format($permitted,1), "MH1Pilot"=>number_format($maxH,1), 
            "MH2Pilot"=>number_format($maxH2Pilot, 1) , "PilotName"=>$fname
            );
        
        $Report = array("Months"=>$months, "Summary"=>$summary);
        return $Report; 
        
    }
    
    public function getAnnualFlightLimit_req()
    {
        $pid = $this->input->post('pilot');
        $year = $this->input->post('year');
		
        $leg = $this->input->post('leg');
		
	
		$legtitle='';
		if(!empty($this->input->post('legtitle')))
			$legtitle = $this->input->post('legtitle');
	
		$data['Report']['legtitle'] = $legtitle;
		$report = $this->PilotModel->getAnnualFlightLimit($pid, $year, $leg);
        $data['Report'] = $report;
		$data['Report']['legtitle'] = $legtitle;
        $resp =  $this->load->view('Reporting/Compliance/AnnualFlightTimeReport',$data , TRUE);
//        $this->load->helper('dompdf');
//        pdf_create($resp, 'Annual Flight Time Report', TRUE);
        echo $resp; 
    }
    
    
    public function GetPFCPilotTraining_req()
    {
        $this->CheckAccess();
        $pid = $this->input->get('pilot');
        $type = $this->input->get('type');
        $status = $this->input->get('status');
        switch ($status)
        {
            case 'Overdue':
                $status = '1';
                break; 
            case 'Upcoming':
                $status = '2';
                break; 
            case 'Future':
                $status = '3';
                break; 
            default: 
                $status = '';
                break; 
        }
        $sobj = $this->session->userdata('AccountObject');
        $custid = $sobj['custid'];
        if($sobj['accounttype']== 2)
        {
            $custid = $sobj['custid2'];
        }
        $quals = $this->PilotModel->getPilotRemindersCompliance_Rep($custid, $pid, $type, $status);
        
        echo json_encode(array("aaData"=>$quals));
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
	
	public function dutyHrReport()
	{
		
		$this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA flight log';
		   $this->load->view('MyAccount/header', $data);
        
        
        $sobj = $this->session->userdata('AccountObject'); 
        
        $data['Pilots'] = $this->PilotModel->getCaptainDrpName_WithValue($sobj['custid'], 'drpPilot', '', '');
        if($sobj['accounttype'] == '2')
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrpName2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
    
        
        $this->load->view('Reporting/dutyhrRpt', $data);
        $this->load->view('MyAccount/footer');
    }
	
	/**
	 * Pilot Legality Timeline - §135.267 Compliance Report
	 * Shows timeline visualization and trip check for pilot legality
	 */
	public function PilotLegalityTimeline()
	{
		$this->CheckAccess();
		$data['title'] = 'Pilot Legality Timeline';
		$data['reporting'] = '';
		
		$sobj = $this->session->userdata('AccountObject');
		
		// Check if pilotId is passed via GET parameter
		$selectedPilotId = $this->input->get('pilotId');
		
		// Get pilots dropdown based on account type
		if($sobj['accounttype'] == '2') {
			// Pilot account - only show current pilot
			$data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
			$data['isPilotAccount'] = true;
			$data['currentPilotId'] = $sobj['pilotid'];
			$data['selectedPilotId'] = $sobj['pilotid'];
		} else {
			// Operator account - show all pilots
			// If pilotId passed via GET, use it as selected value
			$defaultPilot = $selectedPilotId ? $selectedPilotId : '';
			$data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $defaultPilot, '');
			$data['isPilotAccount'] = false;
			$data['currentPilotId'] = null;
			$data['selectedPilotId'] = $selectedPilotId;
		}
		
		$this->load->view('MyAccount/header', $data);
		$this->load->view('Reporting/Compliance/PilotLegalityTimeline', $data);
		$this->load->view('MyAccount/footer');
	}
	
	/**
	 * AJAX: Get pilot legality timeline data
	 */
	public function GetPilotLegalityData()
	{
		$this->CheckAccess();
		
		$sobj = $this->session->userdata('AccountObject');
		$pilotId = $this->input->post('pilotid');
		$days = (int)$this->input->post('days', true) ?: 10;
		$crewMode = (int)$this->input->post('crew_mode', true) ?: 1;
		
		// Security check: pilot accounts can only view their own data
		if ($sobj['accounttype'] == '2' && $pilotId != $sobj['pilotid']) {
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}
		
		// Validate pilot belongs to this customer
		$pilot = $this->PilotModel->getPilotByClause(['pilotid' => $pilotId]);
		if (!$pilot || $pilot->custid != $sobj['custid']) {
			echo json_encode(['error' => 'Invalid pilot']);
			return;
		}
		
		// Load model
		$this->load->model('PilotLegalityModel');
		
		// Calculate date range
		$dateTo = new DateTime('now', new DateTimeZone('UTC'));
		$dateFrom = clone $dateTo;
		$dateFrom->modify('-' . ($days - 1) . ' days');
		
		// Get timeline data
		$timeline = $this->PilotLegalityModel->getPilotLegalityTimeline(
			$pilotId,
			$dateFrom->format('Y-m-d 00:00:00'),
			$dateTo->format('Y-m-d 23:59:59'),
			$crewMode
		);
		
		// Check current legality
		$now = new DateTime('now', new DateTimeZone('UTC'));
		$nowPlus1h = clone $now;
		$nowPlus1h->modify('+1 hour');
		
		$legalityCheck = $this->PilotLegalityModel->checkPilotLegality(
			$pilotId,
			$now->format('Y-m-d H:i:s'),
			$nowPlus1h->format('Y-m-d H:i:s'),
			$crewMode
		);
		
		$response = [
			'success' => true,
			'timeline' => $timeline,
			'legality' => $legalityCheck,
			'crew_mode' => $crewMode,
			'days' => $days,
			'limits' => isset($timeline['limits']) ? $timeline['limits'] : null
		];
		
		echo json_encode($response);
	}
	
	/**
	 * AJAX: Check pilot availability for proposed duty period
	 */
	public function CheckPilotAvailability()
	{
		$this->CheckAccess();
		
		$sobj = $this->session->userdata('AccountObject');
		$pilotId = $this->input->post('pilotid');
		$proposedStart = $this->input->post('start_time');
		$proposedEnd = $this->input->post('end_time');
		$crewMode = (int)$this->input->post('crew_mode', true) ?: 1;
		$expectedFlightMinutes = (float)$this->input->post('flight_minutes', true) ?: 0;
		
		// Security check
		if ($sobj['accounttype'] == '2' && $pilotId != $sobj['pilotid']) {
			echo json_encode(['error' => 'Unauthorized']);
			return;
		}
		
		$this->load->model('PilotLegalityModel');
		
		$result = $this->PilotLegalityModel->checkPilotLegality(
			$pilotId,
			$proposedStart,
			$proposedEnd,
			$crewMode,
			$expectedFlightMinutes
		);
		
		echo json_encode($result);
	}
	
}
