<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Recording extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form');
        $this->load->model('AuthenticationModel');
        $this->load->model('DutyTimeModel');
        $this->load->model('PilotModel');
        $this->load->model('AircraftModel');
        $this->load->model('LegTypeModel');
        $this->load->model('FlightModel');
        $this->load->model('PilotLeg');
        $this->load->model('CurrencyModel');
        $this->load->model('GeneralModel');
    }

    public function Index()
    {

		$data['title'] = 'myFlightData Recording';
		$this->CheckAccess();
		$this->load->view('MyAccount/header', $data);
		$this->load->view('Recording/index', '');
		$this->load->view('MyAccount/footer', $data);
    }

    public function DutyTimes()
    {
        $data['recording'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA duty time';
        $this->load->view('MyAccount/header', $data);


        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
			 $data['breadcrumbs'] = [
            ['label' => 'Recording', 'url' => ''], // Link for Scheduling
            ['label' => 'Duty Times', 'url' => ''], // No URL for Add Trip (just a title)
        ]; 
		
        $this->load->view('Recording/dutytimes', $data);
        $this->load->view('MyAccount/footer');
    }

     public function GetDutyTimes_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $dtimes = $this->DutyTimeModel->getPDutyTimesByCustID($sobj['custid']);
        //getPDutyTimesByPilotID
        if($sobj['accounttype']== 2)
        {
            $dtimes = $this->DutyTimeModel->getPDutyTimesByPilotID($sobj['pilotid']);
        }
        echo json_encode(array("aaData"=>$dtimes));
    }

    public function SaveAddDutyTime()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpPilot') != null)
        {
            $pid = $this->input->post('drpPilot');
            $start = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtStartTime').' '.$this->input->post('timeStart'));
            $end = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtEndTime').' '.$this->input->post('timeLeaving'));
            $nst = DateTime::createFromFormat('Y/m/d H:i', $start);
            $nend = DateTime::createFromFormat('Y/m/d H:i', $end);
            $diff =  $nend->diff($nst); //i-minute, m->month
            $tminutes = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;
            $data = array("pilotid"=>$pid, "start_time"=>$start, "end_time"=>$end, "duty_time"=>$tminutes
                    );
            $this->DutyTimeModel->insert($data);

            echo 'Success';
        }
        else
        {
            echo 'No data passed';
        }
    }

    public function DeleteDutyTime($id)
    {
        $this->CheckAccess();
        $this->DutyTimeModel->delete($id);
        echo 'Success';
    }

    public function GetEdit($id)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

        $dtime = $this->DutyTimeModel->getByID($id);
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'edtPilot', $dtime->pilotid, '');

         if($sobj['accounttype']== 2)
        {
             $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'edtPilot', $dtime->pilotid, '');
        }

        $data['DutyTime'] = $dtime;
        $resp =  $this->load->view('Recording/EditDutyTime',$data , TRUE);
        echo $resp;
    }


    public function SaveEditDutyTime()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('edtPilot') != null)
        {
            $pid = $this->input->post('edtPilot');
            $start = $this->input->post('edtStartTime');
            $end = $this->input->post('edtEndTime');
            $id = $this->input->post('edtID');
            $nst = DateTime::createFromFormat('Y/m/d H:i', $start);
            $nend = DateTime::createFromFormat('Y/m/d H:i', $end);
            $diff =  $nend->diff($nst); //i-minute, m->month
            $tminutes = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;
            $data = array("pilotid"=>$pid, "start_time"=>$start, "end_time"=>$end, "duty_time"=>$tminutes
                    );
            $this->DutyTimeModel->update($data, $id);

            echo 'Success';
        }
        else
        {
            echo 'No data passed';
        }
    }
    public function test()
    {
        $ndate = DateTime::createFromFormat('Y/m/d h:i A', '2019/06/01 12:00 AM');
        $d2 = DateTime::createFromFormat('Y/m/d h:i A', '2019/06/01 12:35 AM');
        //echo $ndate->diff($d2)->i; //i-minute, m->month
        echo $d2->format('Y-m-d H:i:s');
    }


    public function GetAircraft($id)
    {
        $aircraft = $this->AircraftModel->getPilotAircraftsClause(array("id"=>$id));
		
        $this->CheckAccess();

        $sobj = $this->session->userdata('AccountObject');
		    // Get operator ID from session
    $operator_id = $sobj['custid'];

    // Get selected aircraft ID from POST request
    $aircraft_id = $id;//$this->input->post('id');


    $tail_number = $aircraft[0]->aircrafttailnumber;
    $default_flight_number = $aircraft[0]->flightlog;

    // Check for the last flight log entry in `pilot_legs` table for this aircraft_id
    $this->db->select('flightlogno,id');
    $this->db->from('pilot_legs');
    $this->db->where('aircraftid', $aircraft_id); // Now checking using aircraft_id
    $this->db->order_by('flightlogno', 'DESC');
    $this->db->limit(1);
    $query = $this->db->get();

	//var_dump($query->num_rows());
    if ($query->num_rows() > 0) {
        // Extract last flight log number and increment
	
        $last_flightlog = $query->row()->flightlogno;
        preg_match('/_(\d+)$/', $last_flightlog, $matches);
	    $next_number = isset($matches[1]) ? (int)$matches[1] + 1 : $default_flight_number;
    } else {
        // If no previous flight log, start from 1001
        $next_number = $default_flight_number;// 1001;
    }

    // Generate new flight log number
    $new_flight_log = "{$operator_id}_{$tail_number}_{$next_number}";

    // Return JSON response
   // echo json_encode(['flight_log' => $new_flight_log]);
	$aircraft[0]->flight_log_val=$new_flight_log;
        echo json_encode($aircraft);
    }
    public function FlightTimes()
    {
        $this->CheckAccess();
        $data['recording'] = '';
		 $data['title'] = 'myFLIGHTDATA flight time';
        $this->load->view('MyAccount/header', $data);


        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', '', '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValueClass($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Drp($sobj['custid'], 'drpLegType', '', '');
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();
        $this->load->view('Recording/flighttimes', $data);
        $this->load->view('MyAccount/footer');
    }

    public function SaveLeg()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpAircraft') != null)
        {
            $airc = $this->input->post('drpAircraft');
            $depart = $this->input->post('txDepart');
            $arrival = $this->input->post('txArrival');
            $outTime = $this->input->post('dtOutTime');
            $offTime = $this->input->post('dtOffTime');
            $onTime = $this->input->post('dtOnTime');
            $inTime = $this->input->post('dtInTime');
            $ltype = $this->input->post('drpLegType');
            $perf = $this->input->post('drpPerformed');
            $night = $this->input->post('drpNight');
            $instr = $this->input->post('drpInstrument');
            $holds = $this->input->post('drpHolds');
            $tracking = $this->input->post('drpTracking');
            $itTime = $this->input->post('txtITime');
            $notes = $this->input->post('txNotes');
            $mtype = $this->input->post('txMaintType');
            $hobStart = $this->input->post('txStartMaint');
            $hobEnd = $this->input->post('txEndMaint');

            $praw = $this->input->post('txPilotCPS');

            $pilots = json_decode($praw, TRUE);

            $cnt = 0;
            foreach($pilots as $p)
            {
                //Check limit for each pilot
                $check = $this->FlightModel->checkFlightEntry($outTime , $inTime , $p['pilot']); //outdate, indate, pid
                if($check['Check'] == FALSE )
                {
                    echo json_encode($check);
                    return;
                }

                //Save flight time
                $ck = $this->SaveFlightTime($airc,$depart, $arrival,$outTime,$offTime,
                        $onTime,$inTime,$ltype, $perf,
                        $night, $instr, $holds, $tracking, $itTime, $notes,  $p, $hobStart, $hobEnd,
                        $sobj['custid']);

                if($ck == TRUE)
                {
                    $cnt ++;
                }


            }

            $res = array("Check"=>TRUE, "Message"=> $cnt . " Total records inserted successfully");
            echo(json_encode($res));
        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");
            echo(json_encode($res));
        }
    }

    public function SaveFlightTime($airc,$depart, $arrival,$outTime,$offTime,$onTime,$inTime,$ltype, $perf,
                        $night, $instr, $holds, $tracking, $itTime, $notes,  $pobj, $hobStart, $hobEnd, $custid)
    {
        $date = date('Y-m-d H:i:s');
        //CAlculate total time
        $noutTime = DateTime::createFromFormat('Y/m/d H:i', $outTime);
        $ninTime= DateTime::createFromFormat('Y/m/d H:i', $inTime);

        //Leg on / off
        $nOffTime = DateTime::createFromFormat('Y/m/d H:i', $offTime);
        $nOnTime= DateTime::createFromFormat('Y/m/d H:i', $onTime);

        $diff =  $ninTime->diff($noutTime); //i-minute, m->month
        $FlightTotalTime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;

        $AircraftTotalTime = 0;

        //Get aircraft
        $Aircraft = $this->AircraftModel->getPilotAircraftsClause(array("id"=>$airc));

        $AircraftTime = 0;

        if(isset($Aircraft))
        {
            $AircraftTotalTime = $Aircraft[0]->initialtime;
        }

        if($Aircraft[0]->trackmaintenancetime == 'HOBBS meter')
        {
            $AircraftTime = ($hobEnd - $hobStart) * 60;
            $nOffTime = $noutTime;
            $nOnTime = $ninTime;
            if($FlightTotalTime>30)
            {
                $nOffTime->modify('+15 Minute');
                $nOnTime->modify('-15 Minute');
            }
        }
        else if ($Aircraft[0]->trackmaintenancetime == 'Off/On time')
        {
            $diff =  $onTime->diff($offTime);
            $AircraftTime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;
        }
        else
        {
            $nOffTime = $noutTime;
            $nOnTime = $ninTime;
            if($FlightTotalTime>30)
            {
                $nOffTime->modify('+15 Minute');
                $nOnTime->modify('-15 Minute');
            }
        }

        $AircraftTotalTime += $AircraftTime;
        $instr = $instr*60;

        $legtype = $this->LegTypeModel->getByClause(array("id"=>$ltype))[0];
        //needpilotdutytimetracking
        if($legtype->needpilotdutytimetracking == 1)
        {
            echo 'D trackig';

            //Add Pilot duty time
            $start = $outTime;
            $end = $inTime;
            $start->modify('-1 Hour');
            $end->modify('30 Minute');


            $diff =  $end->diff($start);
            $ttime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;


            //Check duty time here perhaps

            $data = array("pilotid"=>$pobj['pilot'], "start_time"=>$start->format('Y-m-d'), "end_time"=>$end->format('Y-m-d'),
                    "duty_time"=>$ttime);
            $this->DutyTimeModel->insert($data);
        }

        $outTime = $noutTime->format('Y-m-d H:i:s');
        $inTime = $ninTime->format('Y-m-d H:i:s');
        $onTime = $nOnTime->format('Y-m-d H:i:s');
        $offTime = $nOffTime->format('Y-m-d H:i:s');

        //Check if record exist
        $clause = array("pilotid"=>$pobj['pilot'], "aircraftid"=>$airc, "departure_airport"=>$depart,
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "takeofflanding"=>$perf, "instrumentapproaches"=>$instr,
            "holds"=>$holds, "instrumenttimes"=>$itTime, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,
            "leg_out_time"=>$outTime);

        $check = $this->PilotLeg->getByClause($clause);

        if(isset($check))
        {
            return 'Record already exist';
        }

        $data = array("pilotid"=>$pobj['pilot'], "aircraftid"=>$airc, "departure_airport"=>$depart,
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "crewposition"=>$pobj['cpos'],
            "takeofflanding"=>$perf, "instrumentapproaches"=>$instr,
            "holds"=>$holds, "tracking"=>$tracking, "notes"=>$notes,
            "instrumenttimes"=>$itTime, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,
            "leg_out_time"=>$outTime, "leg_in_time"=>$inTime, "isschedule"=>0, "calculated_time"=>$FlightTotalTime,
            "night"=>$night,"date"=>$date, "custid"=>$custid );

        if($Aircraft[0]->trackmaintenancetime == 'HOBBS meter')
        {
            $data['hobbsstartreading'] = $hobStart;
            $data['hobbsstopreading'] = $hobEnd;
        }
        else if($Aircraft[0]->trackmaintenancetime == 'Off/On time')
        {
            $data['aircraftmaintenancestarttime'] = $offTime;
            $data['aircraftmaintenanceendtime'] = $onTime;
        }

        $this->PilotLeg->insert($data);
        return TRUE;
    }

    public function NewFlightTimes()
    {
		$this->CheckAccess();
		$data['recording'] = '';
		$data['title'] = 'Flight Log Entry - myFLIGHTDATA';
		$this->load->view('MyAccount/header', $data);
		$this->load->model('CrewPosition');

        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', '', '');
		$data['CrewPositions'] = $this->CrewPosition->getCrewPosition_WithValue($sobj['custid'],
                'drpCrewPosition', '', '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValueClass($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
			 $data['currency'] = $this->CurrencyModel->getPilotCurrency($sobj['pilotid'],"NVG OPS"); //should not show NVG  options
			//$currency=$this->GetCurrencyDrp($sobj['pilotid']);
			//print_r($currency);
			//die;
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_List($sobj['custid'], '');
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();

        //Check if schedule is passed
        if( $this->input->get('schid') != null && $this->input->get('schid') != '')
        {
            $schid = $this->input->get('schid');
			
			///Add Draft functionality
			$draft = $this->FlightModel->get_draft($sobj['custid'], $schid);
        
        if ($draft) {
           $data['draft_data']=$draft->form_data; //echo json_encode(['status' => 'success', 'data' => json_decode($draft->form_data, true)]);
           $data['draft']=1; 
        } 
			else
            $data['schedule'] = $this->PilotLeg->getByID_ForEdit($schid, $sobj['custid']);
			//var_dump($data['schedule']);
        }
		 $data['breadcrumbs'] = [
            ['label' => 'Recording', 'url' => ''], // Link for Scheduling
            ['label' => 'Flight Log', 'url' => ''], // No URL for Add Trip (just a title)
        ]; 
		
        $this->load->view('Recording/newflighttimes', $data);
        $this->load->view('MyAccount/footer');
    }
//
  public function NewFlightTimes1() //new working
    {
		$this->CheckAccess();
		$data['recording'] = '';
		$data['title'] = 'myFLIGHTDATA flight time';
		$this->load->view('MyAccount/header', $data);
		$this->load->model('CrewPosition');

        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', '', '');
		$data['CrewPositions'] = $this->CrewPosition->getCrewPosition_WithValue($sobj['custid'],
                'drpCrewPosition', '', '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValueClass($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
			 $data['currency'] = $this->CurrencyModel->getPilotCurrency($sobj['pilotid'],"NVG OPS"); //should not show NVG  options
			//$currency=$this->GetCurrencyDrp($sobj['pilotid']);
			//print_r($currency);
			//die;
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_List($sobj['custid'], '');
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();

        //Check if schedule is passed
        if( $this->input->get('schid') != null && $this->input->get('schid') != '')
        {
            $schid = $this->input->get('schid');
			
			///Add Draft functionality
			$draft = $this->FlightModel->get_draft($sobj['custid'], $schid);
        
        if ($draft) {
           $data['draft_data']=$draft->form_data; //echo json_encode(['status' => 'success', 'data' => json_decode($draft->form_data, true)]);
           $data['draft']=1; 
        } 
			else
            $data['schedule'] = $this->PilotLeg->getByID_ForEdit($schid, $sobj['custid']);
			//var_dump($data['schedule']);
        }
		 $data['breadcrumbs'] = [
            ['label' => 'Recording', 'url' => ''], // Link for Scheduling
            ['label' => 'Flight Log', 'url' => ''], // No URL for Add Trip (just a title)
        ]; 
		
        $this->load->view('Recording/newflighttimes1', $data);
        $this->load->view('MyAccount/footer');
    }



    public function GetCurrencyDrp($id)
    {
        $this->CheckAccess();

        //$currency = $this->CurrencyModel->getPilotCustomCurrency($id);
        $currency = $this->CurrencyModel->getPilotCurrency($id,"NVG OPS"); //should not show NVG  options
        $frequency = $this->CurrencyModel->getPilotCustomFrequency($id);

        $data = array("Currency"=>$currency, "Frequency"=>$frequency);
        echo json_encode($data);
    }

    private function calcDueDate($duedate, $freq, $ftype)
    {
        //$cu->frequencytype
        switch ($ftype)
        {
            case "Days":
                $duedate->modify('+'.$freq.' Day');
                break;
            case "Weeks":
                $duedate->modify('+'.($freq*7).' Day');
                break;

			case "Months":
                $duedate->modify('+'.$freq.' Month');
                 break;


            case "CalendarMonths":
                $duedate->modify('+'.$freq.' Month');
                break;
            case "Years":
                $duedate->modify('+'.$freq.' Year');
                break;
            case "Due Date":
                $duedate = $duedate;
                break;

            default:
                $duedate->modify('+'.$freq.' Month');
                break;
        }
        return $duedate;
    }


    public function VerifyLimits()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpAircraft') != null)
        {
            $data = $this->input->post();
            $data['custid'] = $sobj['custid'];
            $checks = $this->FlightModel->VerifyLimits($data);
            echo json_encode($checks);
        }
        else
        {
            echo 'No Data Sent';
        }
    }

    public function SaveNewLeg()
    {
		//var_dump($_POST);
		//var_dump($_FILES); 
		//die;
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		// Process file uploads
	

        if($this->input->post('drpAircraft') != null)
        {
            $airc = $this->input->post('drpAircraft');
            $outTime = $this->GeneralModel->FixDateFormat($this->input->post('dtOutTime'));
            $inTime = $outTime;



            $notes = $this->input->post('txNotes');
            $perf = $this->input->post('drpPerformed');
            $perfNVG = $this->input->post('drpPerformedNVG');
            $hobStart = $this->input->post('txStartMaint');
            $hobEnd = $this->input->post('txEndMaint');
            $ACCT = $this->input->post('txtACTT');
            $flightlog = $this->input->post('txFlightlog');


            $descripancy = $this->input->post('txDiscrepancy');
            $retService = $this->input->post('txRetService');
            $maintStatus = $this->input->post('chMaintStatus');
            $mtype = $this->input->post('txMaintType');
            $tcycle = $this->input->post('txTotalCycles');

            //Get first leg

            $depart = $this->input->post('txFrom1');
            $arrival = $this->input->post('txTo1');
            $ltype = $this->input->post('drpLegType1');
            $block = $this->input->post('txBlock1');

            $craw = $this->input->post('txCurrencies');
            $praw = $this->input->post('txPilotCPS');




			$pilots = json_decode($praw, TRUE);
            //Update OutTime and In time with Time value
            $noutTime = $outTime.' '.$this->input->post('tmOut1');
            $ninTime = $inTime.' '.$this->input->post('tmIn1');
            $cnt = 0;
			$insert_id=0;
			//var_dump($_POST);
			//die;
           $schid= $this->input->post('schid');
			if($schid>0)
			{
			$cmdtext = "update   pilot_legs set  schedule_status =1 where id=".$schid;
			$query = $this->db->query($cmdtext);


			}
			foreach($pilots as $p)
            {
                //The checks are already done at the top  (Verify...)
                // $check = $this->FlightModel->checkFlightEntry($noutTime , $ninTime , $p['pilot']); //outdate, indate, pid
                // if($check['Check'] == FALSE )
                // {
                //     echo json_encode($check);
                //     return;
                // }

				$_a["startmaintenence"]=$hobEnd;
				 $this->AircraftModel->update($_a,$airc);


		  // Save weight & balance data
			
		
                //Save flight time
                $insert_id=$this->SaveFlightTime2($airc,$depart, $arrival,$noutTime,$ninTime,$ltype, $perf,
                    $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                    $sobj['custid'],$block, $this->input->post('chNDay1'), $tcycle,$flightlog);
				
				$weight_data = array(
								
								'leg_id' =>$insert_id,
								'max_takeoff_weight' => $this->input->post('maxTakeoffWeight1'),
								'actual_takeoff_weight' =>  $this->input->post('actualTakeoffWeight1'),
								'cg_forward_limit' =>  $this->input->post('cgForwardLimit1'),
								'cg_aft_limit' =>  $this->input->post('cgAftLimit1'),
								'actual_cg_location' =>  $this->input->post('actualCgLocation1')
							);
				$this->save_weight($weight_data);
				
				/******************************/
				   // Process file uploads
	$flight_leg_id=$insert_id;
$uploadedDocuments = [];
if (!empty($_FILES['trip_files']['name'][0])) {
    $titles = $this->input->post('trip_titles');
    
    // Configure upload
    $config['upload_path'] = './assets/flightlog/';
    $config['allowed_types'] = 'pdf|jpeg|jpg|png|cs|xls|xlsx|doc|docx';
    $config['max_size'] = 5120; // 5MB in KB
    $config['encrypt_name'] = true; // Encrypt file names for security
    
    // Create directory if it doesn't exist
    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0755, true);
    }
    
    $this->load->library('upload', $config);
    
    foreach ($_FILES['trip_files']['name'] as $index => $name) {
        if ($_FILES['trip_files']['error'][$index] == UPLOAD_ERR_OK) {
            $_FILES['file']['name'] = $_FILES['trip_files']['name'][$index];
            $_FILES['file']['type'] = $_FILES['trip_files']['type'][$index];
            $_FILES['file']['tmp_name'] = $_FILES['trip_files']['tmp_name'][$index];
            $_FILES['file']['error'] = $_FILES['trip_files']['error'][$index];
            $_FILES['file']['size'] = $_FILES['trip_files']['size'][$index];
            
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('file')) {
                $upload_data = $this->upload->data();
                
                $uploadedDocuments[] = [
                    'title' => $titles[$index] ?? 'Untitled Document',
                    'file_name' => $upload_data['file_name'],
                    'original_name' => $upload_data['orig_name'],
                    'file_type' => $upload_data['file_type'],
                    'file_size' => $upload_data['file_size'],
                    'full_path' => $upload_data['full_path']
                ];
            } else {
                // Handle upload error
                $error = $this->upload->display_errors();
                log_message('error', 'File upload failed: ' . $error);
                // You might want to continue with other files or return error
            }
        }
    }
}

// Then save $uploadedDocuments to database
if (!empty($uploadedDocuments)) {
    foreach ($uploadedDocuments as $document) {
        $this->db->insert('flight_documents', [
            'title' => $document['title'],
            'file_name' => $document['file_name'],
            'original_name' => $document['original_name'],
            'file_type' => $document['file_type'],
            'file_size' => $document['file_size'],
            'upload_date' => date('Y-m-d H:i:s'),
            'flight_leg_id' => $flight_leg_id // You need to set this from your form
        ]);
    }
}

//
	
				
			$max_legs=5;
			 for ($i = 2; $i <= $max_legs; $i++) {
        $from = $this->input->post('txFrom' . $i);
        $to = $this->input->post('txTo' . $i);
        $tmOut = $this->input->post('tmOut' . $i);
        $tmIn = $this->input->post('tmIn' . $i);
        $drpLegType = $this->input->post('drpLegType' . $i);
        $txBlock = $this->input->post('txBlock' . $i);
        $chNDay = $this->input->post('chNDay' . $i);
		
            if (!empty($from) && !empty($to)) {
                //Leg 2
               $insert_id= $this->CheckLegAndSave($airc, $from,$to,
                        ($outTime.' '.$tmOut),($inTime.' '.$tmIn),
                       $drpLegType, $perf,
                        $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $sobj['custid'],$txBlock,$chNDay, $tcycle,$flightlog );
						
							$weight_data = array(
								
								'leg_id' =>$insert_id,
								'max_takeoff_weight' => $this->input->post('maxTakeoffWeight'.$i),
								'actual_takeoff_weight' =>  $this->input->post('actualTakeoffWeight'.$i),
								'cg_forward_limit' =>  $this->input->post('cgForwardLimit'.$i),
								'cg_aft_limit' =>  $this->input->post('cgAftLimit'.$i),
								'actual_cg_location' =>  $this->input->post('actualCgLocation'.$i)
							);
				$this->save_weight($weight_data);
				
			 }}
/* 
                //Leg 3
                $this->CheckLegAndSave($airc, $this->input->post('txFrom3'), $this->input->post('txTo3'),
                        ($outTime.' '.$this->input->post('tmOut3')),($inTime.' '.$this->input->post('tmIn3')),
                        $this->input->post('drpLegType3'), $perf,
                        $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $sobj['custid'],$this->input->post('txBlock3'),$this->input->post('chNDay3'), $tcycle );


                //Leg 4
                $this->CheckLegAndSave($airc, $this->input->post('txFrom4'), $this->input->post('txTo4'),
                        ($outTime.' '.$this->input->post('tmOut4')),($inTime.' '.$this->input->post('tmIn4')),
                        $this->input->post('drpLegType4'), $perf,
                        $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $sobj['custid'],$this->input->post('txBlock4'),$this->input->post('chNDay4'), $tcycle );


                //Leg 5
                $this->CheckLegAndSave($airc, $this->input->post('txFrom5'), $this->input->post('txTo5'),
                        ($outTime.' '.$this->input->post('tmOut5')),($inTime.' '.$this->input->post('tmIn5')),
                        $this->input->post('drpLegType5'), $perf,
                        $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $sobj['custid'],$this->input->post('txBlock5'),$this->input->post('chNDay5'), $tcycle );


                //Leg 6
                $this->CheckLegAndSave($airc, $this->input->post('txFrom6'), $this->input->post('txTo6'),
                        ($outTime.' '.$this->input->post('tmOut6')),($inTime.' '.$this->input->post('tmIn6')),
                        $this->input->post('drpLegType6'), $perf,
                        $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $sobj['custid'],$this->input->post('txBlock6'),$this->input->post('chNDay6'), $tcycle ); */

            }
            //First update currency stuff
			error_reporting(-1);
		ini_set('display_errors', 1);
            if($craw != '')
            {
		
				$totalCur='';
                $currency = json_decode($craw, TRUE);
                foreach($currency as $c)
                {
					$pid = $c['pilot'];
					$cname = $c['currency'];
					$freq = $c['number'];
					$sobj = $this->session->userdata('AccountObject');
					$data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
					$custId=$sobj['custid'];
					//
					$_date=date('Y-m-d');
					$currencyDate = DateTime::createFromFormat('m/d/Y', $this->input->post('dtOutTime'));


					$cDate= $currencyDate->format('Y-m-d');
					$cmdtext = "insert into  pilot_currency set  pilotid = ".$pid." , aircraftid = '".$airc."' ,  "
					. "  currency_name = '".$cname."', freq=".$freq.",custid=".$custId.",date='".$cDate."',legid=".$insert_id."";
					$query = $this->db->query($cmdtext);



					$date = date('Y-m-d H:i:s');
					if($cname=="90 DAYS TO/LNG")
					{

					////new logic 
					$windowStart = date('Y-m-d', strtotime($cDate . ' -90 days'));
					$query = $this->db->query("
					SELECT date
					FROM pilot_currency
					WHERE currency_name = '90 DAYS TO/LNG'
					AND pilotid = ?
					AND custid = ?
					AND aircraftid = ?
					AND date BETWEEN ? AND ?
					ORDER BY date DESC
					LIMIT 3
					", [$pid, $custId, $airc, $windowStart, $cDate]);

					$rows = $query->result();


					if (count($rows) === 3) {

					// Most recent TO/LNG date (DESC order → index 0)
					$mostRecent = $rows[0]->date;

					// Expiration = 90 days from most recent TO/LNG
					$dueDate = date('Y-m-d H:i:s', strtotime($mostRecent . ' +90 days'));

					$now = date('Y-m-d H:i:s');

					$data = [
					'due'         => $dueDate,
					'completed'   => $mostRecent,
					'lastupdated' => $now
					];

					$CurrencyId = $this->CurrencyModel
					->getPilotCurrencyId('90 DAYS TO/LNG', $pid);

					if ($CurrencyId > 0) {
					$this->PilotModel->UpdatePilotReminder($data, $CurrencyId);
					}
					}
				
						
						/////
						/****8
						if($freq>=3)
						{

						$nduedate1 = DateTime::createFromFormat('Y-m-d', $cDate);

						$nduedate2= $nduedate1->format('Y-m-d H:i:s');
						$nduedate3 = DateTime::createFromFormat('Y-m-d H:i:s', $nduedate2);
                        //There are some case when frequency is in this format 3,3
                        //Let's parse frequency here

                        //$nduedate = $this->calcDueDate($nduedate3, 90,"Days");
						 $nduedate = $this->calcDueDate($nduedate3, 90,"Days");


                        $duedate = $nduedate->format('Y-m-d H:i:s');

                        //"completed"=>$nduedate3
                        $data = array("due"=>$duedate, "lastupdated"=>$date,"completed"=>$nduedate2);

						$CurrencyId=$this->CurrencyModel-> getPilotCurrencyId($type='90 DAYS TO/LNG',$pid);

						//var_dump($data);
						//echo $CurrencyId;
						if($CurrencyId>0)
                        $this->PilotModel->UpdatePilotReminder($data, $CurrencyId);

						}
						****/

						else
						{


						$cmdtext = "SELECT id, currency_name,date,sum(freq) as total FROM `pilot_currency`  where currency_name='90 DAYS TO/LNG' and
						custid=".$custId." and  pilotid = ".$pid." and aircraftid = '".$airc."'   and date BETWEEN (CURDATE() - INTERVAL 90 DAY) AND CURDATE()";
						$query = $this->db->query($cmdtext);
						$result = $query->result();
						if($result[0]->total>=3)
						{
						$cmdtext1 = "SELECT date FROM `pilot_currency` WHERE date BETWEEN (CURDATE() - INTERVAL 90 DAY) AND CURDATE() order by date asc LIMIT 1";
						$query1 = $this->db->query($cmdtext1);
						$result1 = $query1->result();


					if($result1){

						$nduedate1 = DateTime::createFromFormat('Y-m-d', $result1[0]->date);

						$nduedate2= $nduedate1->format('Y-m-d H:i:s');
						 $nduedate3 = DateTime::createFromFormat('Y-m-d H:i:s', $nduedate2);
                        //There are some case when frequency is in this format 3,3
                        //Let's parse frequency here

                        $nduedate = $this->calcDueDate($nduedate3, 90,"Days");
                        $duedate = $nduedate->format('Y-m-d');

                        //"completed"=>$nduedate3
                        $data = array("due"=>$duedate, "lastupdated"=>$date,"completed"=>$nduedate2);

						$CurrencyId=$this->CurrencyModel-> getPilotCurrencyId($type='90 DAYS TO/LNG',$pid);

						if($CurrencyId>0)
                        $this->PilotModel->UpdatePilotReminder($data, $CurrencyId);
						
						}
						}
					}
					}//else


					///

                    //Get all currencies that satisfie the clause
                    $curs = $this->CurrencyModel->getCustomCurrencyForFlight($pid, $cname,'');

					
					$totalCur .=$cname.'<br>';
                    foreach($curs as $cu)
                    {
						
						if($cname=='90 DAYS TO/LNG')
							continue;
						$cmdtext = "SELECT id, currency_name,date,sum(freq) as total FROM `pilot_currency`  where currency_name='".$cname."' and
						custid=".$custId." and  pilotid = ".$pid." and aircraftid = '".$airc."'";
						$query = $this->db->query($cmdtext);
						$result = $query->result();
						if($result[0]->total>=$cu->frequency)
						{

								$_d='';

							if($cu->frequencytype=="Weeks")
							$_d="  date BETWEEN (CURDATE() - INTERVAL ".($cu->frequency*7)." DAY) AND CURDATE() and ";

							if($cu->frequencytype=="Days")
							$_d="date BETWEEN (CURDATE() - INTERVAL ".$cu->frequency." DAY) AND CURDATE() and ";

							if($cu->frequencytype=="Months")
							$_d="(date BETWEEN (CURDATE() - INTERVAL ".$cu->frequency." MONTH) AND CURDATE() ) and ";

						$cmdtext1 = "SELECT date FROM `pilot_currency`  where  ".$_d."      pilotid = ".$pid." and currency_name='".$cname."' order by date asc LIMIT 1";
						$query1 = $this->db->query($cmdtext1);
						$result1 = $query1->result();


					if($result1){

						$nduedate1 = DateTime::createFromFormat('Y-m-d', $result1[0]->date);

						$nduedate2= $nduedate1->format('Y-m-d H:i:s');
						 $nduedate3 = DateTime::createFromFormat('Y-m-d H:i:s', $nduedate2);
                        //There are some case when frequency is in this format 3,3
                        //Let's parse frequency here

                        $nduedate = $this->calcDueDate($nduedate3,  $cu->period, $cu->frequencytype);

                        $duedate = $nduedate->format('Y-m-d');


                        $data = array("due"=>$duedate, "lastupdated"=>$date,"completed"=>$nduedate2);

						$this->PilotModel->UpdatePilotReminder($data, $cu->id);

						}
						}


					/*******************Update the duedate for all those currencies ***********************/
                      //  $nduedate = DateTime::createFromFormat('Y-m-d H:i:s', $cu->due);
					     //echo $outTime;
					/*
					$nduedate1 = DateTime::createFromFormat('Y/m/d', $outTime);

						$nduedate2= $nduedate1->format('Y-m-d H:i:s');
						 $nduedate = DateTime::createFromFormat('Y-m-d H:i:s', $nduedate2);
                        //There are some case when frequency is in this format 3,3
                        //Let's parse frequency here
                        $freq = $cu->frequency;
                        if(strpos($freq, ',') != false )
                        {
                            $freq = explode(',', $freq)[0];
                        }
                        $nduedate = $this->calcDueDate($nduedate, $freq, $cu->frequencytype);
                        $duedate = $nduedate->format('Y-m-d');

                        $data = array("due"=>$duedate, "lastupdated"=>$date);
						//print_r($data);
						//die;
                        $this->PilotModel->UpdatePilotReminder($data, $cu->id);
                    */
					}

                }
            }



            $res = array("Check"=>TRUE, "Message"=> "Log Saved and following currency items have been updated.<br>".$totalCur);

        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");

        }
        echo(json_encode($res));
    }
public function updateLeg() {
    $this->CheckAccess();
    $sobj = $this->session->userdata('AccountObject');
    
    // Load the change tracker library
    $this->load->library('Change_tracker');
    
    if($this->input->post('drpAircraft') != null) {
        $airc = $this->input->post('drpAircraft');
        $outTime = $this->GeneralModel->FixDateFormat($this->input->post('dtOutTime'));
        $inTime = $outTime;
        
        // Common fields
        $notes = $this->input->post('txNotes');
        $perf = $this->input->post('drpPerformed');
        $perfNVG = $this->input->post('drpPerformedNVG');
        $hobStart = $this->input->post('txStartMaint');
        $hobEnd = $this->input->post('txEndMaint');
        $ACCT = $this->input->post('txtACTT');
        $flightlog = $this->input->post('txFlightlog');
        $descripancy = $this->input->post('txDiscrepancy');
        $retService = $this->input->post('txRetService');
        $maintStatus = $this->input->post('chMaintStatus');
        $mtype = $this->input->post('txMaintType');
        $tcycle = $this->input->post('txTotalCycles');
        $craw = $this->input->post('txCurrencies');
        $praw = $this->input->post('txPilotCPS');
        $pilots = json_decode($praw, TRUE);
        
   
        
        // Process aircraft maintenance
        $oldAircraft = $this->db->where('id', $airc)->get('aircraft')->row_array();
        $_a["startmaintenence"] = $hobEnd;
        $this->AircraftModel->update($_a, $airc);
        $newAircraft = $this->db->where('id', $airc)->get('aircraft')->row_array();
        $this->Change_tracker->track('aircraft', $airc, $oldAircraft, $newAircraft, 'Flight log maintenance update');
        
        // Process each pilot
        foreach($pilots as $p) {
            // Process each leg (up to 5 legs)
            for ($i = 1; $i <= 5; $i++) {
                $from = $this->input->post('txFrom'.$i);
                $to = $this->input->post('txTo'.$i);
                
                // Only process if leg has data
                if(!empty($from) && !empty($to)) {
                    $legAction = $this->input->post('legAction'.$i);
                    $legId = $this->input->post('legId'.$i);
                    
                    $legData = [
                        'aircraft_id' => $airc,
                        'departure_airport' => $from,
                        'arrival_airport' => $to,
                        'out_time' => $outTime.' '.$this->input->post('tmOut'.$i),
                        'in_time' => $inTime.' '.$this->input->post('tmIn'.$i),
                        'leg_type_id' => $this->input->post('drpLegType'.$i),
                        'performed' => $perf,
                        'performed_nvg' => $perfNVG,
                        'notes' => $notes,
                        'hobbs_start' => $hobStart,
                        'hobbs_end' => $hobEnd,
                        'acct' => $ACCT,
                        'discrepancy' => $descripancy,
                        'returned_service' => $retService,
                        'maintenance_status' => $maintStatus,
                        'customer_id' => $sobj['custid'],
                        'block_time' => $this->input->post('txBlock'.$i),
                        'next_day' => $this->input->post('chNDay'.$i),
                        'total_cycles' => $tcycle,
                        'flight_log' => $flightlog,
                        'pilot_id' => $p['pilot']
                    ];
                    
                    if($legAction === 'edit' && $legId) {
                        // Get old data before update
                        $oldLegData = $this->db->where('id', $legId)->get('flight_legs')->row_array();
                        
                        // Update existing leg
                        $this->db->where('id', $legId)->update('flight_legs', $legData);
                        
                        // Get updated data
                        $newLegData = $this->db->where('id', $legId)->get('flight_legs')->row_array();
                        
                        // Track changes
                        $this->Change_tracker->track('flight_legs', $legId, $oldLegData, $newLegData, 'Leg '.$i.' update');
                        
                        $insert_id = $legId;
                    } else {
                        // Insert new leg
                        $this->db->insert('flight_legs', $legData);
                        $insert_id = $this->db->insert_id();
                        $this->Change_tracker->track('flight_legs', $insert_id, [], $legData, 'New leg '.$i.' created');
                    }
                    
                    // Weight & Balance data
                    $weightData = [
                        'max_takeoff_weight' => $this->input->post('maxTakeoffWeight'.$i),
                        'actual_takeoff_weight' => $this->input->post('actualTakeoffWeight'.$i),
                        'cg_forward_limit' => $this->input->post('cgForwardLimit'.$i),
                        'cg_aft_limit' => $this->input->post('cgAftLimit'.$i),
                        'actual_cg_location' => $this->input->post('actualCgLocation'.$i)
                    ];
                    
                    if($legAction === 'edit' && $legId) {
                        // Update weight data
                        $oldWeightData = $this->db->where('leg_id', $legId)->get('weight_balance')->row_array();
                        $this->db->where('leg_id', $legId)->update('weight_balance', $weightData);
                        $newWeightData = $this->db->where('leg_id', $legId)->get('weight_balance')->row_array();
                        $this->Change_tracker->track('weight_balance', $legId, $oldWeightData, $newWeightData, 'Leg '.$i.' weight update');
                    } else {
                        // Insert new weight data
                        $weightData['leg_id'] = $insert_id;
                        $this->db->insert('weight_balance', $weightData);
                        $this->Change_tracker->track('weight_balance', $insert_id, [], $weightData, 'New leg '.$i.' weight data');
                    }
                    
                    // Process file uploads for this leg
                    $this->processFileUploads($insert_id);
                }
            }
            
            // Process currency updates
           // $this->processCurrencyUpdates($craw, $p, $airc, $sobj['custid'], $outTime, $insert_id);
        }
        
        $res = ["Check" => TRUE, "Message" => "Flight log saved successfully"];
    } else {
        $res = ["Check" => FALSE, "Message" => "No data sent"];
    }
    
    echo json_encode($res);
}


    private function CheckLegAndSave($airc,$depart, $arrival,$noutTime,$ninTime,$ltype, $perf,
                        $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $custid,$block, $nextDay, $tcycle,$flight_log='' )
    {
        if($depart !== '' && $arrival !== '' && $ltype !== '-1' && $block !== '')
        {
           $leg_insert_id= $this->SaveFlightTime2($airc,$depart, $arrival,$noutTime,$ninTime,$ltype, $perf,
                $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                $custid,$block, $nextDay, $tcycle,$flight_log );
				return $leg_insert_id;
				//$this->save_weight($weight_data)
				
	
        }
    }

	public function save_weight($weight_data){
		
		
			$this->db->insert('weight_balance', $weight_data);
	}
    private function SaveFlightTime2($airc,$depart, $arrival,$outTime,$inTime,$ltype, $perf,
                        $perfNVG, $notes,  $pobj, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                        $custid, $block, $nextDay, $tcycle,$flightlogno='' )
    {

	//	print_r($pobj);
        $insert_id=0;
		$date = date('Y-m-d H:i:s');
        //CAlculate total time
        $noutTime = DateTime::createFromFormat('Y/m/d H:i', $outTime);
        $ninTime= DateTime::createFromFormat('Y/m/d H:i', $inTime);

        //If legtype is Part 135, Training or Duty, deduct 1 hour from out time and add 30mins to in Time
//        if($ltype == '2' || $ltype == '30' || $ltype == '32')
//        {
//            $noutTime->modify('-1 Hour');
//            $ninTime->modify('+30 Minute');
//        }

        //Landed Next Day

        if($nextDay == 'true')
        {
            $ninTime->modify('+1 Day');
        }
        //Leg on / off
        $nOffTime = DateTime::createFromFormat('Y/m/d H:i', $outTime);
        $nOnTime= DateTime::createFromFormat('Y/m/d H:i', $inTime);
        $diff =  $ninTime->diff($noutTime); //i-minute, m->month
        $FlightTotalTime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;

        $AircraftTotalTime = 0;

        //Get aircraft
        $Aircraft = $this->AircraftModel->getPilotAircraftsClause(array("id"=>$airc));

        $AircraftTime = 0;

        if(isset($Aircraft))
        {
            $AircraftTotalTime = $Aircraft[0]->initialtime;
        }

        if($Aircraft[0]->trackmaintenancetime == 'HOBBS meter')
        {
            $hobEnd = $hobEnd == ""?0:$hobEnd;
            $hobStart = $hobStart == ""?0:$hobStart;
            $AircraftTime = ($hobEnd - $hobStart) * 60;
            $nOffTime = clone $noutTime;
            $nOnTime = clone $ninTime;
            if($FlightTotalTime>30)
            {
                $nOffTime->modify('+15 Minute');
                $nOnTime->modify('-15 Minute');
//                var_dump($noutTime);
//                echo '<br />';
//                var_dump($ninTime);
//                echo '<br /> <br />';
            }
        }
        else if ($Aircraft[0]->trackmaintenancetime == 'Off/On time')
        {
            $diff =  $nOnTime->diff($nOffTime);
            $AircraftTime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;
        }
        else
        {
            if($FlightTotalTime>30)
            {
                $nOffTime->modify('+15 Minute');
                $nOnTime->modify('-15 Minute');
            }
        }

        $AircraftTotalTime += $AircraftTime;
        $instr = 0;

        $legtype = $this->LegTypeModel->getByClause(array("id"=>$ltype))[0];  //needpilotdutytimetracking

        $outTime = $noutTime->format('Y-m-d H:i:s');
        $inTime = $ninTime->format('Y-m-d H:i:s');
        $onTime = $nOnTime->format('Y-m-d H:i:s');
        $offTime = $nOffTime->format('Y-m-d H:i:s');

        //Check if record exist
        $clause = array("pilotid"=>$pobj['pilot'], "aircraftid"=>$airc, "departure_airport"=>$depart,
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "takeofflanding"=>$perf, "instrumentapproaches"=>$instr,
            "holds"=>0, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,
            "leg_out_time"=>$outTime);

        $check = $this->PilotLeg->getByClause($clause);

        if(isset($check))
        {
            return 'Record already exist';
        }
        //, $tcycle
        $data = array("pilotid"=>$pobj['pilot'], "aircraftid"=>$airc, "departure_airport"=>$depart,
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "crewposition"=>$pobj['cpos'],
            "takeofflanding"=>$perf, "instrumentapproaches"=>$instr,
            "holds"=>0, "tracking"=>0, "notes"=>$notes,
            "instrumenttimes"=>0, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,
            "leg_out_time"=>$outTime, "leg_in_time"=>$inTime, "isschedule"=>0, "calculated_time"=>$FlightTotalTime,
            "night"=>0,"date"=>$date, "custid"=>$custid,
            "nvgoe6157f1"=>$perfNVG, "nvgoe6157f2"=>$perfNVG, "discrepencies"=>$descripancy,
            "returntoservice"=>$retService, "actt"=>$ACCT, "checkmaint"=>($maintStatus==true?1:0),
            "blockd"=>$block, "totalcycles"=>$tcycle,"flightlogno"=>$flightlogno
            );
        if($Aircraft[0]->trackmaintenancetime == 'HOBBS meter')
        {
            $data['hobbsstartreading'] = $hobStart;
            $data['hobbsstopreading'] = $hobEnd;
        }
        else if($Aircraft[0]->trackmaintenancetime == 'Off/On time')
        {
            $data['aircraftmaintenancestarttime'] = $offTime;
            $data['aircraftmaintenanceendtime'] = $onTime;
        }
       $insert_id= $this->PilotLeg->insert($data);

		if($legtype->needpilotdutytimetracking == 1)
        {
            //Add Pilot duty time
//            $start = $outTime;
//            $end = $inTime;

            $noutTime->modify('-1 Hour');
            $ninTime->modify('+30 Minute');
            $start = clone $noutTime;
            $end = clone $ninTime;
//            $start->modify('-1 Hour');
//            $end->modify('30 Minute');
//

            $diff =  $end->diff($start);
            $ttime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;


            //Check duty time here perhaps

            $data = array("pilotid"=>$pobj['pilot'], "start_time"=>$start->format('Y-m-d H:i:s'), "end_time"=>$end->format('Y-m-d H:i:s'),
                    "duty_time"=>$ttime, "flightlegid"=>$insert_id);
            $this->DutyTimeModel->insert($data);
        }
       ///

        return $insert_id;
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
/**************
Draft functionality

*********************/

  public function save_draft() {
        $this->load->library('form_validation');
        
         $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $original_log_id = $this->input->post('schid');
        //var_dump($this->input->post());
        // Get all form data
        $form_data = json_encode($this->input->post());
        
        $result = $this->FlightModel->save_draft($sobj['custid'], $original_log_id, $form_data);
        
        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Draft saved successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to save draft']);
        }
    }
    
    public function load_draft() {
        $user_id = $this->session->userdata('user_id');
        $original_log_id = $this->input->get('schid');
        
        $draft = $this->flightlog_model->get_draft($user_id, $original_log_id);
        
        if ($draft) {
            echo json_encode(['status' => 'success', 'data' => json_decode($draft->form_data, true)]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No draft found']);
        }
    }
    
    public function delete_draft() {
        $user_id = $this->session->userdata('user_id');
        $original_log_id = $this->input->post('schid');
        
        $draft = $this->flightlog_model->get_draft($user_id, $original_log_id);
        
        if ($draft) {
            $result = $this->flightlog_model->delete_draft($draft->id);
            
            if ($result) {
                echo json_encode(['status' => 'success', 'message' => 'Draft deleted successfully']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Failed to delete draft']);
            }
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No draft found']);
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
