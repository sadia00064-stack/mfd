<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class MyAccount extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('form'); 
		   $this->load->library('pdf');///generate pdf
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
		$this->load->model('CustomerModel');
        //CurrencyModel

		}
public function test_error() {
     throw new Exception("This is a test exception!");
}

    public function generate_pdf($id) {
        // Get dynamic data (you can get this from POST/GET or database)
		
			      $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

	
        $data['weight'] = $this->PilotLeg->getByID_ForWEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
     $data['leg_id']=$id;
	  $logBook = $this->PilotLeg->getByID_ForEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');


       // $data['isEntered'] = $this->input->post('isEntered');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Val($sobj['custid'], 'drpLegType', $logBook->legtype, '');
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();
        $data['CrewPositions'] = $this->CrewPosition->getCrewPosition_Val($sobj['custid'],
                'drpCrewPosition', $logBook->crewposition, '');
				if($logBook->flightlogno==''){
        $data['legs'] = $this->LegTypeModel->get_legs_by_legid($logBook->id);
				}
				else if($logBook->flightlogno!=''){
        $data['legs'] = $this->LegTypeModel->get_legs_by_flightlogno($logBook->flightlogno);
				}
        $data['Logbook'] = $logBook;
        $data['username'] = $sobj['username'];
	//	var_dump($logBook); 
       /*  $data = [
            'aircraft' => $this->input->get('aircraft') ?? 'N12345',
            'mtow' => $this->input->get('mtow') ?? '12,500 lbs',
            'date' => $this->input->get('date') ?? date('m/d/Y'),
            'pic' => $this->input->get('pic') ?? 'John Doe',
            'acm' => $this->input->get('acm') ?? 'Jane Smith',
            'maint_start' => $this->input->get('maint_start') ?? date('m/d/Y', strtotime('-1 month')),
            'maint_end' => $this->input->get('maint_end') ?? date('m/d/Y'),
            'total_flight' => $this->input->get('total_flight') ?? '150 hours',
            'pic_signature' => $this->input->get('pic_signature') ?? '_________________________'
        ]; */

        // Generate HTML with dynamic data
        $html = $this->load->view('MyAccount/flight_log_template', $data, TRUE);
        
        // Load PDF library and generate PDF
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        
        // Output the PDF for download
        //$this->pdf->stream("flight_log_{$data['date']}.pdf", array("Attachment" => true));
		   $filename = 'Flight_Log_' . $data['flight_number'] . '_' . date('Y-m-d') . '.pdf';
		      $this->pdf->stream($filename, array("Attachment" => true));
		   exit;
    }
	
public function test11(){
	echo "Current server time: " . date('Y-m-d H:i:s');
	echo 'Current server timezone: ' . date_default_timezone_get();

	 $tempFilePath = FCPATH . 'assets/Passenger_Notification_regarding_Hazardous_Materials.pdf'; // Save 
			var_dump(file_exists($tempFilePath));
		$this->EmailModel->SendEmailInfo("", "afshan.mukhtar@gmail.com", "", "", "Flight Scheduled", 'test'.' ', "HTMl", "Normal","https://myflightdata.com/assets/Passenger_Notification_regarding_Hazardous_Materials.pdf");
}
		
    public function index()
    {
        redirect('MyAccount/myaccounthome');
    }
  
     public function check_username() {
        $username = $this->input->post('username');
        $exists = $this->AuthenticationModel->check_username_exists($username);

        echo json_encode(['exists' => $exists]);
    }
  /// schedule verification 2024
	public function verified()
	{
			$token=$_GET['token'];
			$info=$this->db->query('select * from scheduletoken where token="'.$token.'"')->result();
			if((isset($info[0]->token)))	
			{

			$this->db->query('update pilot_legs set pilot_status=1 where scheduleflightid='.$info[0]->sfid);
			//	$this->EmailModel->SendEmailInfo("", "afshan.mukhtar@gmail.com", "", "", "Flight Scheduled", $text.' ', "HTMl", "Normal");

			$this->load->view('Email/view', array());

			}
			else 
			redirect('MyAccount/myaccounthome');
		
	}
    public function Login()
    {
        $msg = "";
		$disable=0;
		$sfid='';
        if($this->input->post('username') != null)
        {

            $uname = $this->input->post('username');
            $pword = $this->input->post('password');
            $sfid = $this->input->post('sfid');

            $user = $this->AuthenticationModel->LoginAccount($uname, $pword);

		   if($user != null)
            {


                $this->load->library('session');
                $this->session->set_userdata("AccountAccess",TRUE);
                $atype = '';
				$pType=$user["paymnt_type"];
			//	$user['policy_accepted'] = $user['policy_accepted'];
                $user['pfirstname'] = '';
                $user['plastname'] = '';
				// $cmdtext = "Update clientinfo set is_new_user = 0 where custid =".$user['custid'];
             /// $this->db->query($cmdtext);
		
                if($user['accounttype'] == '1')
                {
                    $atype = 'Operator';
                }
                else if ($user['accounttype'] == '2')
                {
                    $pilotid = isset($user['pilotid']) ? $user['pilotid'] : null;
                    $operatorId = isset($user['operator']) ? (int) $user['operator'] : 0;

                    // Staff: accounttype=2, no pilotid, has operator (created via Add User)
                    if (empty($pilotid) && $operatorId > 0) {
                        $atype = 'Staff';
                        $user['custid2'] = $user['custid'];
                        $user['custid'] = $operatorId;
                    } else {
                        // Pilot: get operator from pilot_info
                        $atype = 'Pilot';
                        $p = $this->PilotModel->getPilotByClause(array("pilotid"=>$pilotid));
                        if ($p) {
                            $user['custid2'] = $user['custid'];
                            $user['custid'] = $p->custid;
                            $user['pfirstname'] = $p->firstname;
                            $user['plastname'] = $p->lastname;
                            if (!empty($p->isarchived) && $p->isarchived == 1) {
                                $disable = 1;
                                $msg = "Please contact Operator";
                            }
                        }
                    }
                }
                else
                {
                    $atype = 'Operating Pilot';
                }
				if($disable==0){
                $this->session->set_userdata("custid", $user['custid']);
                $this->session->set_userdata("AccountObject",$user);
                $this->session->set_userdata("AccountType",$atype);
				}
                //New Update 11/19/2019
                //If the user is an operator, check if payment is still valid
                if($atype == 'Operator')
                {
                    $pmoney = $this->PayMoneyModel->getByClause(array("custid"=>$user['custid']));

                    //Create if null
                    if($pmoney == null)
                    {
                       $pd = array("custid"=>$user['custid'], "signupfeepaid"=>"", "reccurencefeepaid"=>"",
                               "subscriptionidn"=>"", "transactionidn"=>"", "activate"=>1);
                       $this->PayMoneyModel->insert($pd);
                    }
                    if($pmoney != null)
                    {
                       if($pmoney->signupfeepaid != '1')
                       {
                           $sub = DateTime::createFromFormat('Y-m-d H:i:s', $user['datecreated']);
                           //$sub->modify('+2 Week');
                           $sub->modify('+1 Month');
                           //$ndate->format('Y-m-t');
                           $data['SubDate'] = $sub->format('Y-m-d');


                           //Check if the 1 month free is up
                           if(new DateTime() > $sub)
                           {

								if($pType=='m' || $pType=='y')
								{
									 $this->session->set_userdata("AccountAccess",TRUE);
								}

                               redirect('OperatorAdmin/OperatorPayment');
                           }

                       }

                    }
                }
				if($disable==0 && $sfid=='')
                redirect('MyAccount/myaccounthome');
			
				else if($sfid>0)
					  redirect('Recording/NewFlightTimes?schid='.$sfid);
            }
            else
            {
                $msg = 'Invalid username or password';
            }
        }

        $data['status'] = $msg;
        $this->load->view('MyAccount/Login', $data);

    }


    public function myaccounthome()
    {
        $data['home'] = '';
		 $data['title'] = 'myFLIGHTDATA Account home';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $this->load->view('MyAccount/header', $data);
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', 'loadCalender()');
        if($sobj['accounttype']== 2)
        {
             $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], 'loadCalender()');
        }

        //Get payment object
        if($sobj['accounttype']== 1)
        {
             $pmoney = $this->PayMoneyModel->getByClause(array("custid"=>$sobj['custid']));

             //Create if null
             if($pmoney == null)
             {
                $pd = array("custid"=>$sobj['custid'], "signupfeepaid"=>"", "reccurencefeepaid"=>"",
                        "subscriptionidn"=>"", "transactionidn"=>"", "activate"=>1);
                $this->PayMoneyModel->insert($pd);
             }
             if($pmoney != null)
             {
                if($pmoney->signupfeepaid != '1')
                {
                    $sub = DateTime::createFromFormat('Y-m-d H:i:s', $sobj['datecreated']);
                    //$sub->modify('+2 Week');
                    $sub->modify('+1 Month');
                    //$ndate->format('Y-m-t');
                    $data['SubDate'] = $sub->format('Y-m-d');


                    //Check if the 1 month free is up
                    // if(new DateTime() > $sub)
                    // {
                    //     redirect('OperatorAdmin/OperatorPayment');
                    // }

                }

             }
        }
		if($sobj['accounttype']== 2)
        {
        $this->load->view('MyAccount/myaccountPilotHome', $data);
        }
		else 
			$this->load->view('MyAccount/myaccounthome', $data);
		$this->load->view('MyAccount/footer');
    }
public function accept_policy() {
     $this->CheckAccess();
	 $this->load->model('ClientModel');
     $sobj = $this->session->userdata('AccountObject');

    $this->ClientModel->accept_policy($sobj['custid']);
    echo "success";
}
    public function getScheduledFlights_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        //custid2
        $scheduled = $this->FlightModel->getScheduledFlights($sobj['custid'], $sobj['pilotid']);
        if($sobj['accounttype']== 2)
        {
              $scheduled = $this->FlightModel->getScheduledFlights($sobj['custid2'], $sobj['pilotid']);
        }
        echo json_encode(array("aaData"=>$scheduled));
    }

	public function getConflictSchedule_req()
	{
	    $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        //custid2
    	
		
		$scheduled = $this->FlightModel->getConflictedSchedule($sobj['custid'], $sobj['pilotid']);
        if($sobj['accounttype']== 2)
        {
              $scheduled = $this->FlightModel->getConflictedSchedule($sobj['custid2'], $sobj['pilotid']);
        }
        echo json_encode(array("aaData"=>$scheduled));
		
	}
    public function getPilotQuals_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $quals = $this->PilotModel->getPilotQuals2($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $quals = $this->PilotModel->getPilotQuals2($sobj['custid2']);
        }
        echo json_encode(array("aaData"=>$quals));
    }

    public function getPilotHours_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $hours = $this->PilotModel->getPilotHours_Activity($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $hours = $this->PilotModel->getPilotHours_Activity($sobj['custid2']);
        }
        echo json_encode(array("aaData"=>$hours));
    }

    public function getAircarftMaitenance_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        //GetAllAircraftRemindersByCustIDandairid
        $maintenance = $this->AircraftModel->GetAllAircraftRemindersByCustID3($sobj['custid'], 1,1);
        if($sobj['accounttype']== 2)
        {
            $maintenance = $this->AircraftModel->GetAllAircraftRemindersByCustID3($sobj['custid2'], 1,1);
        }
        echo json_encode(array("aaData"=>$maintenance));
    }

    public function getActivity_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $activity = $this->PilotModel->getPilotHours_Activity($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $activity = $this->PilotModel->getPilotHours_Activity($sobj['custid2']);
        }
        echo json_encode(array("aaData"=>$activity));
    }

    public function GetDashboardCalender_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

        $pilot = $this->input->get('pilot');

        $lpilot = $this->input->get('loadPilot');
        $lmaint = $this->input->get('loadMaint');
        $lshed = $this->input->get('loadSchedule');
			if($sobj['accounttype']== 2)
            {
				$lpilot=true;
			}
        $pilots = $this->PilotLeg->getScheduledFlightName_Data($sobj['custid'], $pilot);
        $maint= $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($sobj['custid'], 1, '');

        $training = $this->PilotModel->getPilotRemindersByCustID($sobj['custid']);
        $events = array();

        if($lshed == 'true')
        {
			
            foreach($pilots as $p)
            {
  
                //$sttime = explode(" ",$p->leg_out_time) ;
                //$Edtime = explode(" ",$ p->leg_in_time) ;
			  
    			 $sttime = $p->leg_out_time;//explode(" ",$p->leg_out_time) ;
                $Edtime = $p->leg_in_time;//explode(" ",$p->leg_in_time) ;
              //  $title = $p->firstname." ".$p->lastname." ".$p->departure_airport.
                 //   "->".$p->arrival_airport."\n".substr($sttime[1], 0,5)." -> ".substr($Edtime[1], 0,5)."\n".$p->noofpassengers.
				 //$title = $p->firstname." ".$p->lastname." ".$p->departure_airport.
                   // "->".$p->arrival_airport;
			$title =$p->firstname . " " . $p->lastname .
            "<br>".
            $p->trip_route;
			// DEFAULT COLOR
$color = "#4CAF50"; // Green

// Detect past flight
$isPastFlight = false;
$departureDateTime = null;
$currentDateTime = new DateTime();
if (!empty($p->leg_out_time) && $p->leg_out_time != '0000-00-00 00:00:00') {
    try {
        $departureDateTime = new DateTime($p->leg_out_time);
        $isPastFlight = ($departureDateTime < $currentDateTime);
    } catch (Exception $e) {
        $isPastFlight = false;
    }
}

$pilotStatus    = (int)($p->pilot_status ?? 0);      // PIC accepted?
$scheduleStatus = (int)($p->schedule_status ?? 0);   // Flight log completed?

/*
RULES:

Green  - PIC accepted AND aircraft legal
Gray   - Past flight AND log completed
Orange - Past flight AND log overdue 1?3 days
Red    - Past flight AND log overdue >3 days
Yellow - Future OR past flights NOT PIC accepted
*/

// ----------------------------------------------------
// 1) NOT PIC ACCEPTED  ? YELLOW (always)
// ----------------------------------------------------
$c='';
if ($pilotStatus == 0) {
    $color = "#C9A227"; // Yellow
}

// ----------------------------------------------------
// 2) PIC ACCEPTED
// ----------------------------------------------------
else {

    // ----------------------------
    // PAST FLIGHT
    // ----------------------------
    if ($isPastFlight) {

        // LOG COMPLETED ? GRAY
		
      if (!empty($p->scheduleflightid) && $scheduleStatus == 1 && $pilotStatus == 1) {
            
			$c='<span class="status-completed">Completed</span>';
        } 
		if (!empty($p->scheduleflightid) && $scheduleStatus == 1) {
            $color = "#6B7280"; // Gray
			
        }
        // LOG NOT COMPLETED ? CHECK DAYS OVERDUE
        else {

            $daysOverdue = 0;

            if ($departureDateTime) {
                $interval = $departureDateTime->diff($currentDateTime);
                $daysOverdue = (int)$interval->days;
            }

            // > 3 DAYS
            if ($daysOverdue > 3) {
                $color = "#C62828"; // Red
            }
            // 1?3 DAYS
            elseif ($daysOverdue >= 1) {
                $color = "#E07A28"; // Orange
            }
            // SAME DAY
            else {
                $color = "#2E7D32"; // Green
            }
        }
    }

    // ----------------------------
    // FUTURE FLIGHT (PIC ACCEPTED)
    // ----------------------------
    else {
        $color = "#2E7D32"; // Green
    }
}

		/////ONLY BLUE COLOR 
$color='#3584ff';		
$url = site_url() . 'MyAccount/AddTrip?TripID=' . $p->id . '&SFID=' . $p->scheduleflightid;
$title = html_entity_decode($title);
$c     = html_entity_decode($c);
            
                //    " pax \n ".$p->aircrafttailnumber;
					$url=site_url().'MyAccount/AddTrip?TripID='.$p->id.'&SFID='.$p->scheduleflightid;
               // $events[] = array("id"=>"p_".$p->id, "title"=> $title , "url"=>$url,"start"=>$sttime[0],
                 //   "end"=>$Edtime[0], "color"=>"#3584ff", //"allDay"=>"false","type"=>"sched","scheduleflightid"=>$p->scheduleflightid);
					 $events[] = array("id"=>"p_".$p->id, "title"=> $title.' '.$c , "url"=>$url,"start"=>$sttime,
                    "end"=>$Edtime, "color"=>$color, "allDay"=>"true","type"=>"sched","scheduleflightid"=>$p->scheduleflightid);

            }
        } 

         if($lmaint == 'true')
        {
            foreach($maint as $m)
            {
                if($m->duedate == null || $m->duedate == '1900-01-01'  || $m->duedate == '1900-01-01 00:00:00')
                {
                }
                else
                {
                    $sttime = explode(" ",$m->duedate) ;
                    $Edtime = explode(" ",$m->duedate) ;
                    $duration = "";
                    switch($m->frequencytype)
                    {

                        case 'Hours':
                            $duration =  ($m->nextinspectiondue == null?0:$m->nextinspectiondue)." Hours";
                            break;
                        case 'Cycles':
                            $duration = ($m->hourcompliedwith + $m->frequency). " Cycles";
                            break;
                        case 'Date':
                        case 'Days':
                        case 'Month':
                            $duration = $sttime[0];
                            break;
                        default:
                            $duration = $m->nextinspectiondue;
                            break;
                    }
                    $title = $m->aircrafttailnumber . " ".$m->type."\n".$duration; //replace m from ID
                    $events[] = array("id"=>$m->id, "title"=> $title , "start"=>$m->duedate,
                    "end"=>$Edtime[0], "color"=>"#C62828", "allDay"=>"true","type"=>"maint");
                }
            }

        }

        if($lpilot == 'true')
        {
              foreach($training as $t)
            {
                if($pilot != '' && $pilot != null && $t->pilotid != $pilot)
                {
                    //Pilot filtering
                }
                else
                {

                    $sttime = explode(" ",$t->due) ;
                    $Edtime = explode(" ",$t->due) ;

                    $title = $t->pilotname."\n".$t->type;
                    $events[] = array("id"=>$t->id, "title"=> $title , "start"=>$t->due,//replace t in id
                    "end"=>$Edtime[0], "color"=>"black", "allDay"=>"true","type"=>$t->itemtype);
                }

            }
        }
 

        echo json_encode($events);
    }
	


    public function checkdate()
    {
        $ndate = DateTime::createFromFormat('Y/m/d h:i A', '2019/06/05 12:00 AM');
        $ndate->modify('+2 Month');
        echo $ndate->format('Y-m-t');
    }

    public function checklimit($id)
    {
        var_dump($this->PilotModel->CheckPilotFlightTimeLimits($id));
    }
    public function AddTrip()
    {
        $this->CheckAccess();
        $data['addtrip'] = '';
		 $data['title'] = 'myFLIGHTDATA add trip';
        $sobj = $this->session->userdata('AccountObject');
        $TripID = $this->input->get('TripID');
        $Schedule = $this->input->get('SFID');
		
        if($Schedule != '' && $Schedule != 'null')
        {
            $data['sfid']= $Schedule;
            $data['Passengers'] = $this->getSchedulePassenger($Schedule);
            $data['Cargos'] = $this->getScheduleCargo($Schedule);
            $data['TripLegs'] = $this->getScheduleLegs($Schedule);
            $data['LegID'] = $TripID;
            $TripID = $Schedule;
			
        }
        if($TripID != null)
        {
            //Get flight schedule
            $flight = $this->FlightModel->getScheduleFlightByID($TripID);
            if($flight == null)
            {
                redirect('MyAccount/AddTrip');
            }
            $data['Aircrafts']= $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircrafts',$flight->aircraftid,'');
            $data['Captains']= $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpCaptains',$flight->captain,'captainChanged($(this))');
            $data['AddCrews']= $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpAddCrews',$flight->additionalcrew,'');
            if($sobj['accounttype']== 2)
            {
                $data['Captains']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains',$flight->captain,'captainChanged($(this))');
                $data['AddCrews']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpAddCrews',$flight->additionalcrew,'');
            }
            $data['Flight'] = $flight;
        }
        else
        {
            $data['Aircrafts']= $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircrafts','','');
            $data['Captains']= $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpCaptains','','captainChanged($(this))');
            $data['AddCrews']= $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpAddCrews','','');

            if($sobj['accounttype']== 2)
            {
                $data['Captains']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains','','captainChanged($(this))');
                $data['AddCrews']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpAddCrews','','');
            }
        
		  
		$data["lastTrip"]=$this->FlightModel->getOneSchedule($sobj['custid'],'');
		
		if($sobj['accounttype']== 2)
		$data["lastTrip"]=$this->FlightModel->getOneSchedule($sobj['custid'],$sobj['pilotid']);
		
		}
         $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_List($sobj['custid'], '');
		 
        $data['breadcrumbs'] = [
            ['label' => 'Scheduling', 'url' => ''],
            ['label' => 'Add Trip',   'url' => ''],
        ];
        $data['active_menu'] = 'scheduling_addtrip';

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/AddTrip', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    private function getSchedulePassenger($sfid)
    {
        $pass = array();
        $passengers = $this->FlightModel->getSchedulePassengers(array("scheduleflightid"=>$sfid));
        foreach($passengers as $p)
        {
            $pass[] = array("PassengerName"=>$p->name, "PassengerWeight"=>$p->weight,"PassengerEmail"=>$p->email, "BagWeight"=>$p->bagweight,
                "IsLead"=>$p->isleadpassenger, "Number"=>$p->number);
        }
        return $pass;
    }
	private function getScheduleCargo($sfid)
    {
        $pass = array();
        $passengers = $this->FlightModel->getScheduleCargos(array("scheduleflightid"=>$sfid));
      
	  
	  foreach($passengers as $p)
        {
            $pass[] = array("cargoDetail"=>$p->detail, "cargoWeight"=>$p->weight);
        }
		
        return $pass;
    }
	
	private function getScheduleLegs($sfid)
    {
        $pass = array();
        $passengers = $this->FlightModel->getScheduleLegs(array("scheduleflightid"=>$sfid));
      
  foreach($passengers as $p)
        {
            $pass[] = array("leg_type"=>$p->leg_type, "from_location"=>$p->from_location,"to_location"=>$p->to_location,"etd"=>$p->etd,"eta"=>$p->eta);
        }
		
        return $pass;
    }
    public function getPassengerSuggestion(){
        $custid = null;
        if ($this->session) {
            $sobj = $this->session->userdata('AccountObject');
            $custid = isset($sobj['custid']) ? $sobj['custid'] : null;
        }
        $sg = $this->FlightModel->getPassengerSuggestion(
            $this->input->get('query'),
            $custid
        );
        echo json_encode($sg);
    }

    public function VerifyTrip(){
        $this->CheckAccess();
			//error_reporting(-1);
		//ini_set('display_errors', 1);
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpAircrafts') != null)
        {
            $ac = $from = $dest = $dleave = $darrival = $capt = $acrew = $cphone = $pname = $pnumber = $pemail = $npass
                    = $addPassengers = $srequest = $tlead = $tcaptain = $ret = '';
            $ac =  $this->input->post('drpAircrafts');
            $from = $this->input->post('txLeaveFrom');
            $dest = $this->input->post('txDestination');
            $dleave =  $this->GeneralModel->FixDateTimeFormat($this->input->post('dtLeaving').' '.$this->input->post('timeLeaving'));  //Leave
            $darrival =$this->GeneralModel->FixDateTimeFormat($this->input->post('dtArrival').' '.$this->input->post('timeArrival')); //Arrival
		//var_dump($dtArrival);
		
            $capt = $this->input->post('drpCaptains');
            $capEmail = $this->input->post('txCaptainMail');
            $acrew = 0;
            if($this->input->post('drpAddCrews') != null && $this->input->post('drpAddCrews') != '')
            {
                $acrew = $this->input->post('drpAddCrews');
            }

            $cphone = $this->input->post('txCPhone');
            $pname = $this->input->post('txLeadPName');
            $pnumber = $this->input->post('txLeadPhone');
            $pemail = $this->input->post('txLeadPEmail');
            $pweight = $this->input->post('txLeadPWeight');
            $npass = $this->input->post('txPassengers');
            $addPassengers = $this->input->post('txAddPassengerJson');
            $srequest = $this->input->post('txSpecialRequest');
            $tlead = $this->input->post('chToLead');
            $tcaptain = $this->input->post('chToCaptain');
            $legid = $this->input->post('txID');
            $sfid = $this->input->post('txScheduleID');
            $ret = $this->input->post('isReturn');
            //isReturnFlight
            $sc = $this->input->post('isScheduled');
            $isret = $this->input->post('isReturnFlight');    //Bad naming, this specifies wheter this is input for return flight
            $date = date('Y-m-d H:i:s');


            $tentative = $this->input->post('chbTentative') =='true'?'1':'0';

            /*Dont check entry for schedule flight---why?
            The reason was that if a scheduleid is present, that means the records was being updated, the limit may definitely not check out*/
            if($isret == 'No' && $sc == 'No')
            {
                /*************************************************** Do limit checks and availability check *********************************************/
                $check = $this->FlightModel->checkFlightEntryVerification($dleave,$darrival, $capt);
                //availability
                $check = array_merge($check, $this->FlightModel->CheckPilotAircraftAvailability($dleave,$darrival,$capt,$ac, 1));
                
                // Add detailed pilot legality check for Trip Check modal
                $this->load->model('PilotLegalityModel');
                
                // Calculate proposed duty times based on flight times
                // Duty Start = Flight OUT - 1 hour (report time)
                // Duty End = Flight IN + 30 minutes (post-flight)
                $outDateTime = new DateTime($dleave);
                $inDateTime = new DateTime($darrival);
                
                $dutyStart = clone $outDateTime;
                $dutyStart->modify('-1 hour');
                
                $dutyEnd = clone $inDateTime;
                $dutyEnd->modify('+30 minutes');
                
                // Determine crew mode (single pilot = 1, two pilots = 2)
                // Check if there's an additional crew member assigned
                $crewMode = ($acrew > 0) ? 2 : 1;
                
                // Calculate expected flight time in minutes
                $flightDiff = $outDateTime->diff($inDateTime);
                $expectedFlightMinutes = ($flightDiff->days * 24 * 60) + ($flightDiff->h * 60) + $flightDiff->i;
                
                // Perform detailed legality check
                $legalityCheck = $this->PilotLegalityModel->checkPilotLegality(
                    $capt, 
                    $dutyStart->format('Y-m-d H:i:s'), 
                    $dutyEnd->format('Y-m-d H:i:s'), 
                    $crewMode,
                    $expectedFlightMinutes
                );
                
                // Add detailed legality data to response
                $check['LegalityData'] = $legalityCheck;
                $check['CrewMode'] = $crewMode;

                // Maintenance (old system: aircraftreminders) ? status: ok | overdue | na
                $this->load->model('AircraftModel');
                $maintOldReminders = $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($sobj['custid'], 1, $ac);
                $maintOldExists = !empty($maintOldReminders);
                $maintOldOk = $maintOldExists ? $this->AircraftModel->CheckMaintenanceLimit($sobj['custid'], $ac) : true;
                $check['MaintenanceOld'] = !$maintOldExists ? 'na' : ($maintOldOk ? 'ok' : 'overdue');
                $check['MaintenanceOldInsight'] = !$maintOldExists ? '' : ($maintOldOk ? '' : 'Aircraft maintenance overdue (old system)');

                // Maintenance (new system: maintenance_inspections) ? status: ok | overdue | na
                $this->load->model('MaintenanceModel');
                $maintNew = $this->MaintenanceModel->getTripCheckMaintenance($ac, $sobj['custid']);
                $check['MaintenanceNew'] = !$maintNew['exists'] ? 'na' : ($maintNew['ok'] ? 'ok' : 'overdue');
                $check['MaintenanceNewHasBlock'] = $maintNew['has_block'];
                $check['MaintenanceNewInsight'] = $maintNew['ok'] ? '' : ($maintNew['insight'] ?? '');
            }
            else
            {
                $check = array('PilotAvailable'=>TRUE, 'AircraftAvailable' => TRUE, 'Check' => TRUE, 'Medical' => 'ok',
                'Currency' => 'ok', 'MedicalInsight' => '', 'CurrencyInsight' => '',
                'MaintenanceOld' => 'na', 'MaintenanceOldInsight' => '',
                'MaintenanceNew' => 'na', 'MaintenanceNewInsight' => '', 'MaintenanceNewHasBlock' => false,
                'Pilot' => '', 'LegalityData' => null, 'CrewMode' => 1 );
            }
            echo json_encode($check);

        }
        else
        {
            echo 'No Data Sent';
        }
    }

    /* 09-21-2020 Removed Check from SaveTrip, Verify Trip does that now */
    public function SaveTrip()
    {
		
		
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpAircrafts') != null)
        {
            $ac = $from = $dest = $dleave = $darrival = $capt = $acrew = $cphone = $pname = $pnumber = $pemail = $npass
                    = $addPassengers = $srequest = $tlead = $tcaptain = $ret = '';
            $ac =  $this->input->post('drpAircrafts');
            $from = $this->input->post('txLeaveFrom');
            $dest = $this->input->post('txDestination');
            //$dleave =  $this->GeneralModel->FixDateTimeFormat($this->input->post('dtLeaving').$this->input->post('timeLeaving'));  //Leave
            
			$dleave =  $this->input->post('dtLeaving').' '.$this->input->post('timeLeaving');  //Leave
            
			//$darrival =$this->GeneralModel->FixDateTimeFormat($this->input->post('dtArrival').$this->input->post('timeArrival')); //Arrival
            
			$darrival =$this->input->post('dtArrival').' '.$this->input->post('timeArrival'); //Arrival
			
			$timearrival=$this->input->post('timeArrival');
            $capt = $this->input->post('drpCaptains');
            $capEmail = $this->input->post('txCaptainMail');
            $acrew = 0;
            if($this->input->post('drpAddCrews') != null && $this->input->post('drpAddCrews') != '')
            {
                $acrew = $this->input->post('drpAddCrews');
            }

            $cphone = $this->input->post('txCPhone');
            $pname = $this->input->post('txLeadPName');
            $pnumber = $this->input->post('txLeadPhone');
            $pemail = $this->input->post('txLeadPEmail');
            $pweight = $this->input->post('txLeadPWeight');
            $pBagweight = $this->input->post('txLeadBagWeight');
            $npass =1;// $this->input->post('txPassengers');
            $addPassengers = $this->input->post('txAddPassengerJson');
            $addCargos = $this->input->post('txAddCargoJson');
            $srequest = $this->input->post('txSpecialRequest');
            $prequest = $this->input->post('txPassengerNotes');
            $tlead = $this->input->post('chToLead');
            $tcaptain = $this->input->post('chToCaptain');
            $legid = $this->input->post('txID');
            $sfid = $this->input->post('txScheduleID');
            $ret = $this->input->post('isReturn');
		
           $chbLeadPsg = $this->input->post('chbLeadPsg') =='true'?'1':'0';
			/////replaced and show one textbox
            $_custName = $pname;//$this->input->post('txCustName');
            //isReturnFlight
            $sc = $this->input->post('isScheduled');
            $isret = $this->input->post('isReturnFlight');    //Bad naming, this specifies wheter this is input for return flight
            $date = date('Y-m-d H:i:s');


            $tentative = $this->input->post('chbTentative') =='true'?'1':'0';

			 //$addPassengers
            $otherPassengers = json_decode($addPassengers, TRUE);
            $_cargo = json_decode($addCargos, TRUE);
			$npass +=count($otherPassengers);
            //Send mail if required
			
			
			$jsonData = $this->input->post('txAddLegsJson');
			$__legs = json_decode($jsonData, true);

			
            //Just update if scheduled is true
            if($sc == 'Yes')
            {
                $data = array("dtdate"=>$date, "aircraftid"=>$ac, "depart"=>$from, "destination"=>$dest,
                    "leavingat"=>$dleave, "leavingfrom"=>$from, "dropoffat"=>$dleave, "eta"=>$darrival,
                    "captain"=>$capt,"customer"=>$_custName, "additionalcrew"=>$acrew, "captainphone"=>$cphone, "emailto"=>$pemail,"chbLeadPsg"=>$chbLeadPsg,
                    "noofpassengers"=>$npass, "notes"=>$srequest, "pnotes"=>$prequest, "isaccepted"=>true, "createddatetimeutc"=>gmdate('Y-m-d H:i:s'),
                    "preferedaircrafttype"=>4);
                $this->FlightModel->UpdateScheduleFlight($data, $sfid);
                $flightid = $sfid;
            }
            else
            {
                    $data = array("dtdate"=>$date, "aircraftid"=>$ac, "depart"=>$from, "destination"=>$dest,
                    "leavingat"=>$dleave, "leavingfrom"=>$from, "dropoffat"=>$dleave, "eta"=>$darrival,
                    "captain"=>$capt,"customer"=>$_custName, "additionalcrew"=>$acrew, "captainphone"=>$cphone, "emailto"=>$pemail,"chbLeadPsg"=>$chbLeadPsg,
                    "noofpassengers"=>$npass, "notes"=>$srequest, "pnotes"=>$prequest, "isaccepted"=>true, "createddatetimeutc"=>gmdate('Y-m-d H:i:s'),
                    "preferedaircrafttype"=>4);

                $flightid = $this->FlightModel->InsertScheduleFlight($data);
            }
            //Delete existing passengers (only useful for scheduled though)
            $this->FlightModel->deleteAllFligtPassenger($flightid);
            $this->FlightModel->deleteAllFligtCargo($flightid);
            $this->FlightModel->deleteAllTriplegs($flightid);
            //Insert all lead passenger
		
            if(isset($pname) && $pname != null)
            {
                $pdata = array("scheduleflightid"=>$flightid, "name"=>$pname, "number"=>$pnumber,
                    "isleadpassenger"=>true, "weight"=>$pweight,"bagweight"=>$pBagweight, "datecreatedutc"=>gmdate('Y-m-d H:i:s'));

                $this->FlightModel->InsertFlightPassenger($pdata);
            }


			if (!empty($__legs)) {
			foreach ($__legs as $leg) {
			$insertData = [
				'scheduleflightid' => $flightid,
				'leg_type' => $leg['legType'],
				'from_location' => $leg['from'],
				'to_location' => $leg['to'],
				'etd' => $leg['etd'],
				'eta' => $leg['eta']
				//'landed_next_day' => $leg['landedNextDay']
			];
			$this->db->insert('schedule_trip_legs', $insertData);
			}}

            //Iterate through all other passengers
            //$addPassengers
            //$otherPassengers = json_decode($addPassengers, TRUE);
			$bagWeightTotal=$pBagweight;
			$pWeightTotal=$pweight;
			$cargoTable=$otherPTable='';
			$cargoWeight=0;
			$pcount=1;
			
			
			            foreach ($_cargo as $p)
            {
                if($p['CargoDetail'] != '')
                {
                    $pdata = array("scheduleflightid"=>$flightid, "detail"=>$p['CargoDetail'],
                    "weight"=>$p['CargoWeight']);
				
					$cargoTable .='<p>Item: '.$p['CargoDetail'].'<br>Weight: '.$p['CargoWeight'].'</p>';
					$pcount++;
			
			$cargoWeight +=$p['CargoWeight'];
                    $this->FlightModel->InsertFlightCargo($pdata);
                }

            }
			
			$pcount=1;
            foreach ($otherPassengers as $p)
            { 
                if($p['PassengerName'] != '')
                {
					//$bagWeightTotal +=$p['BagWeight'];
					//$pWeightTotal +=$p['PassengerWeight'];
										
					// Check if values are numeric before adding
					if (isset($p['BagWeight']) && is_numeric($p['BagWeight'])) {
						$bagWeightTotal += (float)$p['BagWeight'];
					}

					if (isset($p['PassengerWeight']) && is_numeric($p['PassengerWeight'])) {
						$pWeightTotal += (float)$p['PassengerWeight'];
					}
                    $pdata = array("scheduleflightid"=>$flightid, "name"=>$p['PassengerName'],
                    "isleadpassenger"=>false, "datecreatedutc"=>gmdate('Y-m-d H:i:s'),"email"=>$p['PassengerEmail'] ,
                    "weight"=>$p['PassengerWeight'], "bagweight"=>$p['BagWeight']);
					$passengerNumber = $pcount + 1; // +1 because lead passenger is #1
					$otherPTable .='<p><strong>Passenger #'.$passengerNumber.':</strong> '.$p['PassengerName'].'<br>Email: '.$p['PassengerEmail'].'<br>Weight: '.$p['PassengerWeight'].'<br>Bag(s) weight: '.$p['BagWeight'].'</p>';
					$pcount++;
                    $this->FlightModel->InsertFlightPassenger($pdata);
                }

            }
			
						
			// Ensure $cargoWeight is numeric before adding
			if (is_numeric($cargoWeight) && is_numeric($bagWeightTotal)) {
				$bagWeightTotal += $cargoWeight;
			} else {
				$bagWeightTotal = 0; // Default to 0 if it's not numeric
			}
            $AircraftTotalTime = 0;
            $seconds = strtotime($darrival) - strtotime($dleave);
            $FlightTotalTime = $seconds / 60;
            //Get pilot aircraft
            $pairc = $this->PilotAircraft->getByID($ac);

            if($pairc != null)
            {
                $AircraftTotalTime = $pairc->initialtime == null?0: $pairc->initialtime;
            }

            //Insert Pilot legs record
            $ldata = array("pilotid"=>$capt, "aircraftid"=>$ac, "departure_airport"=>$from,
                "arrival_airport"=>$dest, "legtype"=>2, "crewposition"=>1, "takeofflanding"=>1,
                "instrumentapproaches"=>0, "holds"=>0, "tracking"=>0, "notes"=>$srequest,
                "instrumenttimes"=>0, "leg_off_time"=>date('1899-m-d H:i:s'),"leg_on_time"=>date('1899-m-d H:i:s'),
                "leg_out_time"=>$dleave,"leg_in_time"=>$darrival, "isschedule"=>1,"pilot_status"=>0,
                "scheduled_leg_off_time"=>date('1899-m-d H:i:s'),"scheduled_leg_on_time"=>date('1899-m-d H:i:s'),
                "scheduled_leg_out_time"=>$dleave,"scheduled_leg_in_time"=>$darrival,
                "calculated_time"=>$FlightTotalTime, "custid"=>$sobj['custid'],"night"=>0,
                "scheduleflightid" => $flightid, "istentative"=>$tentative
            );

		
		//var_dump($id);die;
		
            //Update pilot leg if it's either return or schedule
            if($isret == 'No' && $sc == 'No')
            {
                $this->PilotLeg->insert($ldata);
            }
            else if($isret == 'Yes' && $sc == 'No')
            {
                $this->PilotLeg->insert($ldata);
            }
            else
            {
                $this->PilotLeg->update($ldata, $legid);
            }

            //Generate mail body
            $data['LeadName'] = $pname;
            $data['ACName'] = $ac;

            $msg = $this->FlightModel->generateFlightMessage($data);
$token = bin2hex(random_bytes(32));
		$schToken = array("userid"=>$capt, "token"=>$token,"sfid"=>$flightid , 'expires_at' => date('Y-m-d H:i:s', strtotime('+10 hour')));
		
		//$this->db->query($schToken);
			$date = DateTime::createFromFormat("Y/m/d H:i", $dleave);
            $formattedDate = $dleave;// $date->format("m-d-Y H:i"); // Example format: 01-03-2025 09:00
			//$formattedDate = $date->format("m-d-Y H:i A"); // Example format: 01-03-2025 09:00 12 hr 
		 $this->db->insert('scheduletoken',$schToken);
			$leadp=$pname;
			$no=$pnumber;
			$other=count($otherPassengers);
			$weight=$pweight;

			$linkapproval="https://www.myflightdata.com/MyAccount/verified/?token=".$token;
			
			$capName=$_POST['pilotname'];
			
		
		$text="You have been requested to fly the following trip.  <br><br>".
		"DEP : ". $dleave."<br>".
		"ETA : " .$timearrival."<br><br><br>".
		
		"From : ".strtoupper($from)."<br>".
		 "To : ".strtoupper($dest)."<br><br><br>".
		"Lead Passenger name : ".$leadp."<br>".
		"Lead Passenger phone : ".$no."<br>".
		"Number of passengers : ".$npass."<br>".
		"Bag weight : ".$weight;
		
		$pilotInfo= "<br>Pilot information <br> Email Address: ".$capEmail;
		$passengerInfo= "<br>Passenger information <br> Email Address: ".$pemail.'<br> Phone Number: '.$pnumber;
//pemail
/***********************/
			$pSubject="Your Trip Information to ".strtoupper($dest);

			$aircraftReg=$_POST['aircraftname'];
			$companyname=$sobj['companyname'];
			$cfirstname=$sobj['firstname'];
			$clastname=$sobj['lastname'];
	
			$time1 = $timearrival; // Example time in 24-hour format
			$_formatted_time = date("h:i A", strtotime($time1));
			
			$date__ = explode(" ",$formattedDate);  //DateTime::createFromFormat("m-d-Y H:i", $dleave);
			$_formatted_time1 = date("h:i A", strtotime($date__[1]));
			//$__formattedTime1 = $date->format("g:ia"); // Outputs: 2:30pm

			$capsFrom=strtoupper($from);
			$capsTo=strtoupper($dest);
			
			$Pmessage = "<html>
			<head>
			<title></title>
			</head>
			<body>
			<p>Dear $pname,</p>
			<p>Thank you for your reservation, we look forward to serving you.</p>
			<p>Please review your trip itinerary and let us know if you need any changes. There will be an additional email 24 hours prior to departure.</p>
<br>
			<p><strong>Itinerary</strong></p>
			<p>Flight departs <strong>$capsFrom</strong> on <strong>$date__[0]</strong> at <strong>$_formatted_time1</strong></p>
			<p>Estimated to arrive at <strong>$capsTo</strong> at approximately <strong>$_formatted_time</strong></p>

			<p><strong>Passenger Pick Up Location and Notes: </strong> $prequest</p>
<br>
	<p><strong>Aircraft Information</strong></p>
			<p>The aircraft tail number is <strong>$aircraftReg</strong></p>
			<p><a href='https://www.flightaware.com/resources/registration/$aircraftReg' target='_blank'>https://www.flightaware.com/resources/registration/$aircraftReg</a></p>
			<br>
			<p><strong>Pilot Information</strong></p>
			<p>Your captain is $capName</p>
			<p>If you need to reach your captain: </p>
			<p>Email: <a href='mailto:$capEmail'>$capEmail</a></p>

		

		<p></p>
			</body>
			</html>";
			
			
			$aprovalbtnHtml='<div style="
			text-align: center;
			margin: 50px;
			"> <a href="'.$linkapproval.'" style="    background: #fff;
			cursor: pointer;
			font-size: 22px;
			font-weight: bold;
			font-family: Roboto;
			color: black;
			border: none;
			
			padding: 10px;
			
			border-radius: 5px;
			margin-top: 5px;">Click here to accept the schedule</a></div>

			</div>
			</div>';
			// Build multi-leg itinerary HTML
			$legsHtml = '';
			if (!empty($__legs)) {
				$legNumber = 1;
				// Base date from dtLeaving (format: "2026-01-05")
				$baseDate = $this->input->post('dtLeaving');
				
				foreach ($__legs as $leg) {
					// Combine base date with time from leg (etd: "07:00", eta: "14:00")
					$etdFull = $baseDate . ' ' . $leg['etd'];  // "2026-01-05 07:00"
					$etaFull = $baseDate . ' ' . $leg['eta'];  // "2026-01-05 14:00"
					
					// Handle next day landing
					if (isset($leg['landedNextDay']) && $leg['landedNextDay'] == 1) {
						$etaFull = date('Y-m-d', strtotime($baseDate . ' +1 day')) . ' ' . $leg['eta'];
					}
					
					$etdTimestamp = strtotime($etdFull);
					$etaTimestamp = strtotime($etaFull);
					
					$legDepartDate = $etdTimestamp ? date('m/d/Y', $etdTimestamp) : date('m/d/Y');
					$legDepartTime = $etdTimestamp ? date('H:i', $etdTimestamp) : $leg['etd'];
					$legArriveTime = $etaTimestamp ? date('H:i', $etaTimestamp) : $leg['eta'];
					$legFrom = strtoupper($leg['from']);
					$legTo = strtoupper($leg['to']);
					
					$legsHtml .= "<p><strong>LEG #{$legNumber}</strong><br>";
					$legsHtml .= "Flight departs <strong>{$legFrom}</strong> on <strong>{$legDepartDate}</strong> at <strong>{$legDepartTime}</strong><br>";
					$legsHtml .= "Estimated to arrive at <strong>{$legTo}</strong> at approximately <strong>{$legArriveTime}</strong></p>";
					$legNumber++;
				}
			} else {
				// Fallback: single leg from main trip data
				$dleaveTimestamp = strtotime($dleave);
				$darrivalTimestamp = strtotime($darrival);
				
				$legDepartDate = $dleaveTimestamp ? date('m/d/Y', $dleaveTimestamp) : date('m/d/Y');
				$legDepartTime = $dleaveTimestamp ? date('H:i', $dleaveTimestamp) : '00:00';
				$legArriveTime = $darrivalTimestamp ? date('H:i', $darrivalTimestamp) : '00:00';
				
				$legsHtml .= "<p><strong>LEG #1</strong><br>";
				$legsHtml .= "Flight departs <strong>{$capsFrom}</strong> on <strong>{$legDepartDate}</strong> at <strong>{$legDepartTime}</strong><br>";
				$legsHtml .= "Estimated to arrive at <strong>{$capsTo}</strong> at approximately <strong>{$legArriveTime}</strong></p>";
			}
			
			// Conditionally show pickup notes (PAX notes)
			$pickupNotesHtml = '';
			if (!empty($prequest)) {
				$pickupNotesHtml = "<p>Pick up location and notes: {$prequest}</p>";
			}
			
			// Conditionally show special requests (internal notes)
			$specialRequestsHtml = '';
			if (!empty($srequest)) {
				$specialRequestsHtml = "<p>Special requests: {$srequest}</p>";
			}
			
			// Conditionally show additional passengers
			$additionalPassengersHtml = '';
			if (!empty($otherPTable)) {
				$additionalPassengersHtml = "<p>{$otherPTable}</p>";
			}
			
			// Conditionally show cargo
			$cargoSectionHtml = '';
			if (!empty($cargoTable)) {
				$cargoSectionHtml = "<p><strong>CARGO INFORMATION</strong></p>{$cargoTable}<br>";
			}
			
			$pilotMsg="<html>
			<head>
			<title></title>
			</head>
			<body>
			<p>{$capName}, you have been requested to fly the following trip.</p>
			
			<p><strong>ITINERARY</strong></p>
			{$legsHtml}
			
			{$pickupNotesHtml}
			{$specialRequestsHtml}
			<br>
			
			<p><strong>AIRCRAFT</strong></p>
			<p>{$aircraftReg}</p>
			<br>

			<p><strong>PASSENGER INFORMATION</strong></p>
			<p><strong>Lead Passenger:</strong> {$leadp}<br>
			Phone: {$no}<br>
			Email: {$pemail}<br>
			Weight: {$pweight}<br>
			Bag(s) weight: {$pBagweight}</p>
			
			{$additionalPassengersHtml}
			<br>
			
			{$cargoSectionHtml}
			
			<p><strong>Weight Totals</strong></p>
			<p>Passenger weight: {$pWeightTotal}<br>
			Bag & cargo weight: {$bagWeightTotal}</p>

			{$aprovalbtnHtml}
			<br>
			</body>
			</html>
			";
	       if($tlead == true && $pemail != '')
            {
								// Generate token for schedule approval without login
		
/*
	<p>Best regards,</p>
			<p>$cfirstname  $clastname</p>
			<p>$companyname</p>*/
/************************/
		$pEMAIL1=$pemail;
		$this->EmailModel->SendEmailInfo("", $pEMAIL1, "", "", $pSubject, $Pmessage, "HTMl", "Normal");
		foreach ($otherPassengers as $p)
            { 
             
			if($p['PassengerEmail']!='')
				$this->EmailModel->SendEmailInfo("", $p['PassengerEmail'], "", "", $pSubject, $Pmessage, "HTMl", "Normal");
				
				}
     //$this->EmailModel->SendEmailInfo("", "afshan.mukhtar@gmail.com", "", "","Trip Assignment", $pilotMsg.' '.$passengerInfo.''.$link , "HTMl", "Normal");
	// $capEmail="afshan.mukhtar@gmail.com";
	
		}
		// Determine arriving airport for subject (last leg destination)
		$arrivingAirport = $capsTo;
		if (!empty($__legs)) {
			$lastLeg = end($__legs);
			$arrivingAirport = strtoupper($lastLeg['to']);
		}
		
		if($capEmail!="")
			$this->EmailModel->SendEmailInfo("", $capEmail, "", "", "Flight Assignment to {$arrivingAirport}", $pilotMsg.' ', "HTMl", "Normal");
		if($tcaptain == true && $capEmail != '')
            {
		$link="<br>Following is link to view Scheduled Trips: "."<a href='https://www.myflightdata.com/MyAccount/FlightScheduleLogBook'>Click here</a>";
              //  $this->EmailModel->SendEmailInfo("", $capEmail, "", "","Trip Assignment", $text.' '.$passengerInfo.''.$link , "HTMl", "Normal");
            }
			

		
	 //Another stupid mail
            //sendCOnfirmationMailByUser
            $res = array();
            if($ret == 'No' || $isret == 'Yes' || $sc == 'Yes')
            {
                $msg = "Flight Created Successfully";
                if($sc == 'Yes')
                {
                    $msg = "Flight updated successfully";
                }
                $res = array("Check"=>TRUE, "Message"=>$msg, "FlightID"=>"");
            }
            else
            {
                $res = array("Check"=>TRUE, "Message"=>"Flight Created Successfully", "FlightID"=>$flightid);
            }
            echo( json_encode($res));
        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"Aircraft is required");
            echo(json_encode($res));
        }
    }

    public function FlightScheduleLogBook()
    {
        $this->CheckAccess();
        $data['title'] = 'Flight Schedule - myFLIGHTDATA';
        $sobj = $this->session->userdata('AccountObject');

        $data['PilotID'] = $this->input->get('pilotid');
        $data['Type']    = $this->input->get('type');

        if ($sobj['accounttype'] == 2) {
            // Pilot: locked to their own record
            $data['Pilots']  = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains',  $sobj['pilotid'], '');
            $data['Pilots1'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains1', $sobj['pilotid'], '');
            $data['Pilots2'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains2', $sobj['pilotid'], '');
        } else {
            $data['Pilots']  = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot',  $data['PilotID'], '');
            $data['Pilots1'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot1', $data['PilotID'], '');
            $data['Pilots2'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot2', $data['PilotID'], '');
        }

        $data['Aircrafts']  = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft',  '', '');
        $data['Aircrafts1'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft1', '', '');
        $data['Aircrafts2'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft2', '', '');

        $data['breadcrumbs'] = [
            ['label' => 'Scheduling',      'url' => ''],
            ['label' => 'Flight Schedule', 'url' => ''],
        ];
        $data['active_menu'] = 'scheduling_logbook';

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/FlightScheduleLogBook', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }
	
    public function FlightScheduleLogBook1()
    {
        $this->CheckAccess();
        $data['flightschedule'] = '';
		 $data['title'] = 'myFLIGHTDATA flight schedule';
        $sobj = $this->session->userdata('AccountObject');
        $this->load->view('MyAccount/header', $data);

        $data['PilotID'] = $this->input->get('pilotid');
        $data['Type'] = $this->input->get('type');
        $data['Pilots'] =$data['Pilots1'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $data['PilotID'], '');
        if($sobj['accounttype']== 2)
        {
             $data['Pilots']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
        $this->load->view('MyAccount/FlightSchedule1', $data);
        $this->load->view('MyAccount/footer');

    }

	
    public function FlightScheduleLogBook2()
    {
        $this->CheckAccess();
        $data['flightschedule'] = '';
		 $data['title'] = 'myFLIGHTDATA flight schedule';
        $sobj = $this->session->userdata('AccountObject');
        $this->load->view('MyAccount/header', $data);

        $data['PilotID'] = $this->input->get('pilotid');
        $data['Type'] = $this->input->get('type');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $data['PilotID'], '','All');
		$data['Pilots1'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot1', $data['PilotID'], '','All');
		
        if($sobj['accounttype']== 2)
        {
             $data['Pilots']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'All');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
		  $data['Aircrafts1'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft1', '','');
        $this->load->view('MyAccount/FlightSchedule2', $data);
        $this->load->view('MyAccount/footer');

    }

    public function getFlightSchedule_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pid = $this->input->get('pilotid');
        $type = $this->input->get('type');
        $from = $this->input->get('from');
        $to = $this->input->get('to');
        $aircraft = $this->input->get('Aircraft');
        if($pid == '' && $sobj['accounttype']== 2)
        {
             $pid= $sobj['pilotid'];
        }
        $pilotlegs = $this->PilotLeg->getPilotLogBook($sobj['custid'], $pid, '', '', $from, $to, $aircraft,$type, 1);
        echo json_encode(array("aaData"=>$pilotlegs));
    }


	public function getFlightSchedule_req1()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pid = $this->input->get('pilotid');
        $type = $this->input->get('type');
        $from = $this->input->get('from');
        $to = $this->input->get('to');
        $pilotStatus = $this->input->get('status');
        $aircraft = $this->input->get('Aircraft');
        if($pid == '' && $sobj['accounttype']== 2)
        {
             $pid= $sobj['pilotid'];
        }
		///for pending status
        $pilotlegs = $this->PilotLeg->getPilotPendingLogBook($sobj['custid'], $pid, '', '', $from, $to, $aircraft,$type,1, $pilotStatus);
        echo json_encode(array("aaData"=>$pilotlegs));
    }

    public function Pilots()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $data['MedicalFrequency'] = $this->FlightModel->GetMedicalFrequecy();
        $data['message'] = $this->input->get('message') ?: '';
        $data['user'] = $sobj;
        $data['title'] = 'Pilots - myFLIGHTDATA';
        $data['active_menu'] = 'pilots';

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Pilots/index', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }
	public function detailsPilot($id)
	{
		
		
	
         $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA pilots';
        
		//pilot training
		 $pilots = $this->PilotModel->getPilotRemindersByClauses('', $id, 'Pilot Qualifications');
		 
		
		$this->load->view('MyAccount/header', $data);	
		$this->load->view('MyAccount/detailPilot', $data);
        $this->load->view('MyAccount/footer');
    
		
	}
    public function getPilots_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $archive = $this->input->get('Archive');
        if($archive != '1' && $archive |= '0')
        {
            $archive = '';
        }
        $pilots = $this->PilotModel->getOperatorPilots2($sobj['custid'], $archive, 'pilot_info.ids','' );
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getOperatorPilots2($sobj['custid2'], $archive, 'pilot_info.ids', '');
        }
        echo json_encode(array("aaData"=>$pilots));
    }

    public function getPilotNotifiaction_req($pid)
    {
        $this->CheckAccess();
        $currency = $this->PilotModel->getPilotReminder($pid, 'Pilot Currency');
        $quals = $this->PilotModel->getPilotReminder($pid, 'Pilot Qualifications');
        $limit = $this->PilotModel->CheckPilotFlightTimeLimits($pid);
        $data['Currency'] = $currency;
        $data['Qualifications'] = $quals;
        $data['Limits'] = $limit;
        $resp =  $this->load->view('MyAccount/Pilots/Notifications',$data , TRUE);
        echo $resp;
    }

    public function getPilotFlightLimit_req($pid)
    {
        $this->CheckAccess();
        $limit = $this->PilotModel->getPilotFlightTimeLimits($pid);
        $data['Limits'] = $limit;
        $resp =  $this->load->view('MyAccount/Pilots/FlightTimeLimit',$data , TRUE);
        echo $resp;
    }

    public function GroudPilot_req($pid)
    {
        $check = $this->PilotModel->GroundPilot($pid);
        echo 'Success';
    }

    public function LimitTypeDetails_req($typeid)
    {
        $this->CheckAccess();
        $details = $this->FlightModel->GetFlightTimeLimitTypesDetails($typeid);
        echo json_encode($details);
    }

    public function Activate_req($pid)
    {
        $check = $this->PilotModel->ActivatePilot($pid);
        echo 'Success';
    }

    public function ArchivePilot()
    {
        if($this->input->post('pid') != null)
        {
            $pid = $this->input->post('pid');
            $reason = $this->input->post('reason');

            $data = array("isarchived"=>1, "archivereason"=>$reason);
            $check = $this->PilotModel->updatePilotInfo($data, $pid);
            echo 'Success';
        }
    }
public function saveTerminationData()
{
    $jsonData = json_decode(file_get_contents("php://input"), true);

//var_dump($jsonData);
//var_dump($jsonData['pid']);
    if ($jsonData) {
		 $pilot_id = $jsonData['pid'];
		 $by_who =  isset($jsonData['by_who']) ? $jsonData['by_who'] : null;
        // Create JSON object for archivereason column
        $archiveReason = json_encode([
            //'termination_reasons' => isset($jsonData['termination_reasons']) ? $jsonData['termination_reasons'][0] : [],
            'by_who' => isset($jsonData['by_who']) ? $jsonData['by_who'] : null,
            'rehireable' => isset($jsonData['rehireable']) ? $jsonData['rehireable'] : null,
            'date' => isset($jsonData['date']) ? $jsonData['date'] : null,
            'reason' => isset($jsonData['reason']) ? $jsonData['reason'] : null
        ]);
		//$archiveReason = json_encode(["by_who" => "test"], JSON_UNESCAPED_UNICODE);
//var_dump($pilot_id);
//var_dump($archiveReason);
  $data = array("isarchived"=>1, "archivereason"=>$archiveReason);
            $check = $this->PilotModel->updatePilotInfo($data, $pilot_id);
        echo json_encode(["status" => "success","check"=>$check]);
    } else {
        echo json_encode(["status" => "error", "message" => "Invalid data"]);
    }
}
    public function UnArchivePilot()
    {
        if($this->input->post('pid') != null)
        {
            $pid = $this->input->post('pid');

            $data = array("isarchived"=>0, "archivereason"=>null);
            $check = $this->PilotModel->updatePilotInfo($data, $pid);
            echo 'Success';
        }

    }

    public function SaveAddPilot()
    {
        $this->CheckAccess();

		$this->load->model('ClientModel');


		$sobj = $this->session->userdata('AccountObject');
        if($this->input->post('txFirstName') != null)
        {
            $date = date('Y-m-d H:i:s');
            $fname = $this->input->post('txFirstName');
            $lname = $this->input->post('txLastName');
            $email = $this->input->post('txPilotEmail');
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


			//$echeck = $this->ClientModel->getByClause(array("email"=>$email,"accounttype"=>2));
            $ucheck = $this->ClientModel->getByClause(array("username"=>$uname));

			/* if(sizeof($echeck)>0)
			{
				$msg = 'This email is already registered with us as pilot, please enter another email';
				$res = array("Check"=>FALSE, "Message"=>$msg);
				redirect('MyAccount/Pilots?message='.$res['Message']);
			} */
			 if(sizeof($ucheck)>0)
			{
				$msg = 'Username is already registered with us, please enter another username';
				$res = array("Check"=>FALSE, "Message"=>$msg);
				redirect('MyAccount/Pilots?message='.$res['Message']);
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
			/* $message="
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
			<p>myFLIGHTDATA.com</p>"; */

///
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

//


		    $this->EmailModel->SendEmails("info@myFLIGHTDATA.com", $email, "", "", "Welcome to myFLIGHTDATA - Your Pilot Account is Ready!", $message, "", "");
		   // $this->EmailModel->SendEmails("info@myFLIGHTDATA.com", "afshan.mukhtar@gmail.com", "", "", "myFLIGHTDATA Pilot Account", $message, "", "");
			$res = array("Check"=>TRUE, "Message"=>'Pilot created successfully');
//            echo(json_encode($res));

        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");
//            echo(json_encode($res));
        }


		redirect('MyAccount/Pilots?message='.$res['Message']);
    }

    public function EditPilot($id)
    {
        $this->CheckAccess();
        $this->load->model('ClientModel');
        $this->load->model('AdminFileModel');

        $sobj = $this->session->userdata('AccountObject');
        $pilot = $this->PilotModel->getPilotByClause(array("pilotid"=>$id));
        $flimit = $this->PilotModel->getPilotFlightTimeLimits($id);

        $data['Pilot'] = $pilot;
        $data['FlightLimit'] = $flimit;
        $data['MedicalFrequency'] = $this->FlightModel->GetMedicalFrequecy();
        $med = $this->PilotModel->getPilotReminder($id, "Pilot Medical");
        if (sizeof($med) > 0) {
            $data['PilotMedical'] = $med[0];
        }
        $data['PilotLogin'] = $this->ClientModel->getWithPilotID($id);
        $data['PilotCheckList'] = $this->PilotModel->getPilotChecklist($id);
        $data['AdminFiles'] = $this->AdminFileModel->get()[0];
        $data['user'] = $sobj;
        $data['title'] = 'Edit Pilot - myFLIGHTDATA';
        $data['active_menu'] = 'pilots';

        $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Pilots/edit', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    public function PilotLimitDetails_req()
    {
        $this->CheckAccess();
        if($this->input->get('nlimit') != null)
        {
            $nlimit = $this->input->get('nlimit');
            $olimit = $this->input->get('olimit');
            $pid = $this->input->get('pilotid');
            $details = "";
            if($nlimit === $olimit)
            {
                $details = $this->PilotModel->getPilotFlightTimeLimits($pid);
            }
            else
            {
                $details = $this->FlightModel->GetFlightTimeLimitTypesDetails($nlimit);
            }
        }

        echo json_encode($details);
    }

    public function AddAdditionalFlightLimit()
    {
        if($this->input->post('ftype') != null && $this->input->post('freq') != null && $this->input->post('pid') != null)
        {
            $pid = $this->input->post('pid');
            $ftype = $this->input->post('ftype');
            $freq = $this->input->post('freq');
            $limit = $this->input->post('limit');

             $dt = array("pilot_id"=>$pid, "limit_type_id"=>3, "frequency_type"=>$ftype,
                        "frequency"=>$freq, "limits"=>$limit);
                    $this->PilotModel->InsertFlightLimit($dt);
              echo 'Success';
        }
        else
        {
            echo 'Error';
        }
    }

    public function DeleteFlightLimit($id)
    {
        $this->FlightModel->deleteFlightLimit($id);
        echo 'Success';
    }

    public function SaveEditPilot()
    {
        $this->CheckAccess();
		$this->load->model('ClientModel');
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('txFirstName') != null)
        {
            $date = date('Y-m-d H:i:s');
            $fname = $this->input->post('txFirstName');
            $lname = $this->input->post('txLastName');
            $email = $this->input->post('txPilotEmail');
            $cid = $sobj['custid'];
            $THPTS = $this->input->post('txTTPrior');
            $TH12 = $this->input->post('txHF12Months');
            $TH6 =  $this->input->post('txHF6Months');
            $TH3 =  $this->input->post('txHF3Months');
            $TH2 =   $this->input->post('txTR2Months');
            $ftLType =  $this->input->post('rdFlightType');
            $oldLimit =  $this->input->post('OldLimitType');
            $pid =  $this->input->post('txPilotID');
            $ofile = $this->input->post('hdnFile');
            $password=$this->input->post('txPassword');

            //New fields

            $address =  $this->input->post('address');
            $city =  $this->input->post('city');
            $state =  $this->input->post('state');
            $zip =  $this->input->post('zip');
            $employee_id =  $this->input->post('employee_id');
            $department =  $this->input->post('department');
            $type_rating =  $this->input->post('type_rating');

           // $hdate = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtHireDate'));
             $hdate = $this->GeneralModel->FixDateFormat($this->input->post('dtHireDate'));

			 //File
            $flname = $ofile;
            //Try uploading file
            $config['upload_path']   = './assets/uploads';
            $config['allowed_types'] = '*';
            $this->load->library('upload', $config);

			if ($this->upload->do_upload('flPilot')) {
			$flname = $this->upload->data()["file_name"];
			}

			$cmdtext = "select * from clientinfo where email = '".$email."'  and  pilotid!='".$pid."'  and accounttype=2";  //If the email is the as what was used before, pass it.
			$echeck = $this->db->query($cmdtext)->result();


			if(sizeof($echeck)>0)
			{
			$msg = 'This Email-Id/username is already registered with us, please enter another Email-Id';
			$res = array("Check"=>FALSE, "Message"=>$msg);
			//            echo(json_encode($res));

			redirect('MyAccount/Pilots?message='.$res['Message']);

			}

			$data = array("firstname"=>$fname, "lastname"=>$lname,
			"email"=>$email,  "totalhourspriortosignup"=>$THPTS, "totalhours12monthsprior"=>$TH12,
			"totalhours6monthsprior"=>$TH6, "totalhours3monthsprior"=>$TH3, "totalrest2monthsprior"=>$TH2,
            "flighttimelimittype"=>$ftLType, "pilotfile"=>$flname, "datecreated"=>$hdate, 'address'=>$address,
            'city'=>$city, 'state' => $state, 'zip' => $zip, 'employee_id'=>$employee_id,"dep"=>$department, 'type_rating'=>$type_rating,
			);

            $this->PilotModel->updatePilotInfo($data, $pid);
			$data = array("firstname"=>$fname, "lastname"=>$lname,
                "email"=>$email, "password"=>$password);

			$this->ClientModel->updateByPilotId($data, $pid);


            //If new Flight limit type is different than previous, then delete all previous
            if($ftLType != $oldLimit)
            {
                $cm = "Delete From pilotflighttimelimits where pilot_id=".$pid;
                $this->db->query($cm);

                if($ftLType<3)
                {
                    $this->PilotModel->InsertPredefinedFLimit($pid, $ftLType);
                }
                else
                {
                    //Custom limits
                    $climits = $this->input->post('CustomLimits');
					if(!empty($climits))
                    foreach($climits as $l)
                    {
                        $dt = array("pilot_id"=>$pid, "limit_type_id"=>3, "frequency_type"=>$l['FrequencyType'],
                            "frequency"=>$l['Frequency'], "limits"=>$l['Limit']);
                        $this->PilotModel->InsertFlightLimit($dt);
                    }
                }
            }
            else
            {
                //If the previous is the same, then we only need to update type 3 (custom limit)
                $climits = $this->input->post('CustomLimits');
                if($climits != null)
                {
                    foreach($climits as $l)
                    {
                        $lid = $l['ID'];
                        $dt = array("pilot_id"=>$pid, "limit_type_id"=>3, "frequency_type"=>$l['FrequencyType'],
                            "frequency"=>$l['Frequency'], "limits"=>$l['Limit']);
                        $this->FlightModel->UpdatePilotFlightLimit($dt, $lid);
                    }
                }
            }


            //Medical
            //$this->input->post('txTR2Months');
            $medFreqType = $this->input->post('rdFreqType');
            $medFreq = $this->input->post('medFrequecyType');
            if(empty($medFreq))
                    $medFreq=12;
            $medDueDate = $this->GeneralModel->FixDateFormat($this->input->post('dtMDuedate'));
            $medComment = $this->input->post('txComments');
            $completed = $medDueDate;
			$medFreqType = 'Date';//

            if($medFreq != '' && $medFreqType != '' && $medDueDate != '' )
            {
                if($medFreqType === 'NextDue')
                {
                    $medFreq = 0;
                    $medFreqType = 'Due Date';
                }
                else
                {
                    $medFreqType = 'Date';
                    $ndate = DateTime::createFromFormat('Y/m/d', $medDueDate);
                    $ndate->modify('+'.$medFreq.' Month');
                    $medDueDate = $ndate->format('Y-m-d');
                }
                $ftype = "";
                $reminder = $this->PilotModel->getPilotReminder($pid, "Pilot Medical");

                if(sizeof($reminder) == 0)
                {
                    $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>"Pilot Medical", "completed"=> $completed,
                    "due"=>$medDueDate, "alertdays"=>"30", "comment"=>$medComment, "lastupdated"=>$date,
                    "frequencytype"=>$medFreqType, "frequency"=>$medFreq, "itemtype"=>"Pilot Medical",
                    "appliestoaircraft"=>"", "track"=>"");
                    $this->PilotModel->InsertPilotReminder($mdata);
                }
                else
                {
                    $mdata =array( "completed"=> $completed,
                    "due"=>$medDueDate, "comment"=>$medComment, "lastupdated"=>$date,
                    "frequencytype"=>$medFreqType, "frequency"=>$medFreq);
                    $this->PilotModel->UpdatePilotReminder($mdata,$reminder[0]->id );
                }
            }
            $res = array("Check"=>TRUE, "Message"=>"Pilot Updated Successfully");


            /*********************************************************************************************CheckLists ****************************************************/
            $ck_basic_indoc = $this->input->post('ck_basic_indoc');
            $ck_initial_ground = $this->input->post('ck_initial_ground');
            $ck_initial_flight = $this->input->post('ck_initial_flight');
            $ck_hamzat = $this->input->post('ck_hamzat');
            $ck_drug = $this->input->post('ck_drug');
            $ck_security = $this->input->post('ck_security');
            $ck_ground_ins = $this->input->post('ck_ground_ins');
            $ck_flight_ins = $this->input->post('ck_flight_ins');
            $ck_check_pilot = $this->input->post('ck_check_pilot');


            $ck_dir_of_safety = $this->input->post('ck_dir_of_safety');
            $ck_dir_of_operations = $this->input->post('ck_dir_of_operations');
            $ck_chief_pilot = $this->input->post('ck_chief_pilot');
            $ck_dir_of_maint = $this->input->post('ck_dir_of_maint');



            $ck_pilot_duty = $this->input->post('ck_pilot_duty');
            $ck_rec_training = $this->input->post('ck_rec_training');
            $ck_rec_checking = $this->input->post('ck_rec_checking');
            $ck_flight_ins_check = $this->input->post('ck_flight_ins_check');
            $ck_maint_hamzat = $this->input->post('ck_maint_hamzat');



            $chk_cert_com = $this->input->post('chk_cert_com');
            $chk_cert_atp = $this->input->post('chk_cert_atp');
            $chk_cert_fli = $this->input->post('chk_cert_fli');
            $chk_qual_audit = $this->input->post('chk_qual_audit');
            $chk_proof_drug = $this->input->post('chk_proof_drug');

            $data = array('ck_basic_indoc'=>$ck_basic_indoc, 'ck_initial_ground' => $ck_initial_ground, 'ck_initial_flight'=>$ck_initial_flight,'ck_hamzat'=>$ck_hamzat,
            'ck_drug'=>$ck_drug, 'ck_security' => $ck_security, 'ck_ground_ins'=>$ck_ground_ins, 'ck_flight_ins' => $ck_flight_ins, 'ck_check_pilot'=>$ck_check_pilot,
            'ck_dir_of_safety'=>$ck_dir_of_safety, 'ck_dir_of_operations'=>$ck_dir_of_operations, 'ck_chief_pilot'=>$ck_chief_pilot, 'ck_dir_of_maint' => $ck_dir_of_maint,
            'ck_pilot_duty'=>$ck_pilot_duty, 'ck_rec_training' => $ck_rec_training, 'ck_rec_checking' => $ck_rec_checking, 'ck_flight_ins_check'=>$ck_flight_ins_check,
            'ck_maint_hamzat' => $ck_maint_hamzat, 'chk_cert_com'=> $chk_cert_com, 'chk_cert_atp'=>$chk_cert_atp, 'chk_cert_fli'=>$chk_cert_fli,
            'chk_qual_audit'=>$chk_qual_audit, 'chk_proof_drug' => $chk_proof_drug);

            $this->PilotModel->updateCheckList($data,$pid);
//            echo(json_encode($res));

        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");
//            echo(json_encode($res));
        }

        redirect('MyAccount/Pilots?message='.$res['Message']);

    }

    public function FlightDuty()
    {
        $data['flightduty'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA flight duty';
     //   $this->load->view('MyAccount/header', $data);
        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
		
		$associativeArray = array();


    global $associativeArray;
	$pilots = $this->PilotModel->getPilotsByCustID($sobj['custid'], array("isarchived"=>0, "custid"=>$sobj['custid']));
        $AllLimits = array();
		
        if($sobj['accounttype'] == 1)
        {
            foreach($pilots as $p)
            {
                $limit = $this->PilotModel->CheckPilotFlightTimeLimits($p['pilotid']);
				 $associativeArray[$p['pilotid']][] = $limit ;
                foreach($limit as $l)
                {
                    $AllLimits[] = $l;
                }
            }
        }
		
	//var_dump($associativeArray);
	/* foreach ($AllLimits as $pilot)
	{

	//var_dump($pilot);
	$key=$pilot->pilotid;
    if (array_key_exists($key, $associativeArray)) {
        if (!is_array($associativeArray[$key])) {
            // Convert existing value to an array
            $associativeArray[$key] = array($associativeArray[$key]);
        }
        $associativeArray[$key][] = array(
            'column1' => $pilot->pilotid,
            'column2' => $pilot->pilotname,
            'column3' => $pilot->type,
            'column4' => $pilot->completed,
            'column5' => $pilot->due,
            'column6' => $pilot->daystildue,
            'column7' => $pilot->comment,
            'column8' => $pilot->id
        ); // Add sub-array with three columns
    } else {
        $associativeArray[$key] = array(
            array(
            'column1' => $pilot->pilotid,
            'column2' => $pilot->pilotname,
            'column3' => $pilot->type,
            'column4' => $pilot->completed,
            'column5' => $pilot->due,
            'column6' => $pilot->daystildue,
            'column7' => $pilot->comment,
            'column8' => $pilot->id
            )
        ); // Set the initial sub-array with three columns
			}
		}
 */
		$data['pilotsArr']=$associativeArray;
		
		 $data['breadcrumbs'] = [
            ['label' => 'Pilots', 'url' => ''], // Link for Scheduling
            ['label' => 'Flight Time Limits', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
      //  $this->load->view('MyAccount/flightduty', $data);
      //  $this->load->view('MyAccount/footer');
		
			 $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/flightduty', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    public function GetAllPilotLimits_req($_pid=0)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilots = $this->PilotModel->getPilotsByCustID($sobj['custid'], array("isarchived"=>0, "custid"=>$sobj['custid']));
        $AllLimits = array();
        if($sobj['accounttype'] == 1)
        {
			if($_pid>0)
				
				{
					  //pilotid
            $limit = $this->PilotModel->CheckPilotFlightTimeLimits($_pid);
            foreach($limit as $l)
            {
                $AllLimits[] = $l;
            }
				}
				else {
            foreach($pilots as $p)
            {
                $limit = $this->PilotModel->CheckPilotFlightTimeLimits($p['pilotid']);
                foreach($limit as $l)
                {
                    $AllLimits[] = $l;
                }
				}}
        }
        else
        {
            //pilotid
            $limit = $this->PilotModel->CheckPilotFlightTimeLimits($sobj['pilotid']);
            foreach($limit as $l)
            {
                $AllLimits[] = $l;
            }
        }

        echo json_encode(array("aaData"=>$AllLimits));
    }


    public function GetEditLimit($id)
    {
        $this->CheckAccess();
        $Limit = $this->PilotModel->getFlightLimitByClause(array("id"=>$id));
        $data['Limit'] = $Limit;
       // $resp =  $this->load->view('MyAccount/FlightDuty/EditLimit',$data , TRUE);
		  $resp =  $this->load->view('NewUI/MyAccount/FlightDuty/EditLimit',$data , TRUE);
        echo $resp;
    }
	
	
	 public function GetScheduleAnalyzer($id)
    {
        $this->CheckAccess();
		$capt=$id;
		 $limit = $this->PilotModel->CheckPilotFlightTimeLimits($id);
                foreach($limit as $l)
                {
                    $AllLimits[] = $l;
                }
				//var_dump($AllLimits);
			$dleave =  $this->GeneralModel->FixDateTimeFormat($this->input->post('dtLeaving').$this->input->post('timeLeaving'));  //Leave
			$darrival =$this->GeneralModel->FixDateTimeFormat($this->input->post('dtArrival').$this->input->post('timeArrival')); //Arrival

			//$Limit = $this->PilotModel->getFlightLimitByClause(array("id"=>$id));
			$data['dtLeaving'] = $this->input->post('dtLeaving');
			$data['Limit'] = $AllLimits;
			  $ac =  $this->input->post('drpAircrafts');
			    $data['flights']= $this->FlightModel->getSchedules($dleave,$darrival, $capt);
				//var_dump(count($flights));
				$data["dleave"]=array("to"=>$this->input->post('timeLeaving'),"from"=>$this->input->post('timeArrival'));
		     // $check = array_merge($check, $this->FlightModel->CheckPilotAircraftAvailability($dleave,$darrival,$capt,$ac, 1));
        $data['details']  =$this->FlightModel->CheckPilotAircraftAvailability($dleave,$darrival,$capt,$ac, 1);
        $resp =  $this->load->view('MyAccount/FlightDuty/ScheduleAnalyzer',$data , TRUE);
        echo $resp;
    }


    public function SaveEditLimit()
    {
        if($this->input->post('edtID') != '')
        {
            $id = $this->input->post('edtID');
            $ftype = $this->input->post('edtLType');
            $freq = $this->input->post('edtFrequency');
            $limit = $this->input->post('edtLHour');

            $data = array("frequency_type"=>$ftype, "frequency"=>$freq, "limits"=>$limit);
            $this->FlightModel->UpdatePilotFlightLimit($data, $id);
            echo 'Success';
        }
        else
        {
            echo 'No data passed';
        }
    }

    public function SaveAddLimit()
    {
        if($this->input->post('drpPilot') != '')
        {
            $pilot = $this->input->post('drpPilot');
            $ftype = $this->input->post('drpLType');
            $freq = $this->input->post('txFrequency');
            $limit = $this->input->post('txLimit');
            $flightType = $this->input->post('rdFlightType');
			 if($flightType==1 || $flightType==2)
            {
                $cm = "Delete From pilotflighttimelimits where pilot_id=".$pilot;
                $this->db->query($cm);

                if($flightType<3)
                {
                    $this->PilotModel->InsertPredefinedFLimit($pilot, $flightType);
                }
              
            }
			else {
            $data = array("frequency_type"=>$ftype, "frequency"=>$freq, "limits"=>$limit, "pilot_id"=>$pilot,
                "limit_type_id"=>3);
            $this->PilotModel->InsertFlightLimit($data);
			}
            echo 'Success';
        }
        else
        {
            echo 'No data passed';
        }
    }

    public function getPilotHours2_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $hours = $this->PilotModel->getPilotHours_Activity($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $hours = $this->PilotModel->getPilotHours_Activity($sobj['custid2']);
        }
        echo json_encode(array("aaData"=>$hours));
    }
    public function PilotTraining()
    {
        $data['pilottraining'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA pilot training';
        $sobj = $this->session->userdata('AccountObject');
        //$this->load->view('MyAccount/header', $data);
        $data['Type'] = $this->PilotModel->getReminderType_Drp('drpType');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
         if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        //getFrequencyType_Drp($name, $action)
        $data['FreqType'] = $this->PilotModel->getFrequencyType_Drp('drFreqType','');
        //$Frequencys
        $data['Frequencys'] = $this->FlightModel->GetMedicalFrequecy();

		
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersByClauses('', $sobj['pilotid'], 'Pilot Qualifications');
        }
        else
        {
            $pilots = $this->PilotModel->getPilotRemindersByClauses($sobj['custid'],'', 'Pilot Qualifications');
        }
		
		$associativeArray = array();


    global $associativeArray;
foreach ($pilots as $pilot){
	
	//var_dump($pilot);
	$key=$pilot->pilotid;
    if (array_key_exists($key, $associativeArray)) {
        if (!is_array($associativeArray[$key])) {
            // Convert existing value to an array
            $associativeArray[$key] = array($associativeArray[$key]);
        }
        $associativeArray[$key][] = array(
            'column1' => $pilot->pilotid,
            'column2' => $pilot->pilotname,
            'column3' => $pilot->type,
            'column4' => $pilot->completed,
            'column5' => $pilot->due,
            'column6' => $pilot->daystildue,
            'column7' => $pilot->comment,
            'column8' => $pilot->id
        ); // Add sub-array with three columns
    } else {
        $associativeArray[$key] = array(
            array(
            'column1' => $pilot->pilotid,
            'column2' => $pilot->pilotname,
            'column3' => $pilot->type,
            'column4' => $pilot->completed,
            'column5' => $pilot->due,
            'column6' => $pilot->daystildue,
            'column7' => $pilot->comment,
            'column8' => $pilot->id
            )
        ); // Set the initial sub-array with three columns
    }
}


        	 $data['breadcrumbs'] = [
            ['label' => 'Pilots', 'url' => ''], // Link for Scheduling
            ['label' => 'Training / Quals', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
		$data['pilots']=$associativeArray;
		
        //$this->load->view('MyAccount/pilottraining', $data);
        //$this->load->view('MyAccount/footer');
		
		$this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/pilottraining', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    public function GetPilotTraining_req($id=0)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersByClauses('', $sobj['pilotid'], 'Pilot Qualifications');
        }
        else
        {
			if($id>0)
				  $pilots = $this->PilotModel->getPilotRemindersByClauses('', $id, 'Pilot Qualifications');
			  else
            $pilots = $this->PilotModel->getPilotRemindersByClauses($sobj['custid'],'', 'Pilot Qualifications');
        }
        //getPilotRemindersByClauses($custid, $pilotid, $type)
        echo json_encode(array("aaData"=>$pilots));
    }

    public function GetAllPilotQuals_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilots = $this->PilotModel->getPilotRemindersByCustID($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersByPilotID($sobj['pilotid']);
        }
        echo json_encode(array("aaData"=>$pilots));
    }

    public function SavePilotQualification()
    {
        $this->CheckAccess();
        $date = date('Y-m-d H:i:s');
        $type = $this->input->post('drpType');
        $fType = $this->input->post('drFreqType');
        $dueDate = $this->GeneralModel->FixDateFormat($this->input->post('dtDueDate'));
        $beginOn = $this->GeneralModel->FixDateFormat($this->input->post('dtBeginOn'));
        $Comment = $this->input->post('txComment');
        $days = $this->input->post('txDays');
        $frequency = $this->input->post('drpFrequency');
        $pid = $this->input->post('drpPilot');
        $tbalert = $this->input->post('txBeforeAlert');
        $completed = $dueDate;
        if($fType === 'Next Due Date')
        {
            $frequency = 0;
            $fType = 'Due Date';
        }
        else if ($fType === 'Days')
        {
            $frequency = $days;
            $ndate = DateTime::createFromFormat('Y/m/d', $beginOn);
            $ndate->modify('+'.$frequency.' Month');
            $dueDate = $ndate->format('Y-m-t');
        }
        else
        {
            $fType = 'Date';
            $ndate = DateTime::createFromFormat('Y/m/d', $beginOn);
            $ndate->modify('+'.$frequency.' Month');
            $dueDate = $ndate->format('Y-m-t');
        }
        //PilotID
        $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>$type, "completed"=> $completed,
            "due"=>$dueDate, "alertdays"=>$tbalert, "comment"=>$Comment, "lastupdated"=>$date,
            "frequencytype"=>$fType, "frequency"=>$frequency, "itemtype"=>"Pilot Qualifications",
            "appliestoaircraft"=>"", "track"=>"");
        $this->PilotModel->InsertPilotReminder($mdata);

        echo 'Success';
    }

    public function EditPilotTraining($id)
    {
       $data['editpilotqual'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA pilot training';
       // $this->load->view('MyAccount/header', $data);

        $qualification = $this->PilotModel->getPilotReminderByID($id);

        if($qualification == null)
        {
            redirect('MyAccount/PilotTraining');
        }
        $data['Type'] = $this->PilotModel->getReminderType_Drp('drpType');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot',$qualification->pilotid, '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot',$qualification->pilotid, '');
        }
        $data['FreqType'] = $this->PilotModel->getFrequencyType_Drp('drFreqType','');
        $data['Frequencys'] = $this->FlightModel->GetMedicalFrequecy();


        $data['Qualification'] = $qualification;
        //$this->load->view('MyAccount/PilotTraining/editpilottraining', $data);
      //  $this->load->view('MyAccount/footer');
		
		 $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/PilotTraining/editpilottraining', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    public function SaveEditTraining()
    {
        $this->CheckAccess();
        $date = date('Y-m-d H:i:s');
        $type = $this->input->post('drpType');
        $fType = $this->input->post('drFreqType');
        $dueDate = $this->GeneralModel->FixDateFormat($this->input->post('dtDueDate'));
        $Comment = $this->input->post('txComment');
        $days = $this->input->post('txDays');
        $frequency = $this->input->post('drpFrequency');
        $pid = $this->input->post('drpPilot');
        $tbalert = $this->input->post('txBeforeAlert');
        $id = $this->input->post('txID');
        $completed = $dueDate;
        if($fType === 'Next Due Date')
        {
            $frequency = 0;
            $fType = 'Due Date';
        }
        else if ($fType === 'Days')
        {
            $frequency = $days;
            $ndate = DateTime::createFromFormat('Y/m/d', $dueDate);
            $ndate->modify('+'.$frequency.' Month');
            $dueDate = $ndate->format('Y-m-t');
        }
        else
        {
            $fType = 'Date';
            $ndate = DateTime::createFromFormat('Y/m/d', $dueDate);
            $ndate->modify('+'.$frequency.' Month');
            $dueDate = $ndate->format('Y-m-t');
        }
        //PilotID
        $mdata = array("pilotid"=>$pid,  "type"=>$type, "completed"=> $completed,
            "due"=>$dueDate, "alertdays"=>$tbalert, "comment"=>$Comment, "lastupdated"=>$date,
            "frequencytype"=>$fType, "frequency"=>$frequency, "itemtype"=>"Pilot Qualifications",
            "appliestoaircraft"=>"", "track"=>"");
        $this->PilotModel->UpdatePilotReminder($mdata, $id);

        echo 'Success';
    }


    public function PilotCurrency()
    {
        $data['pilotcurrency'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA pilot currency';
      //  $this->load->view('MyAccount/header', $data);
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        $data['CurrencyType'] = $this->CurrencyModel->getCurrencyType2_Drp('drpType');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrpMulti_WithValue($sobj['custid'], 'drpAircraft', '', '');
		
		
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersByClauses('', $sobj['pilotid'], 'Pilot Currency');
        }
        else
        {
            $pilots = $this->PilotModel->getPilotRemindersByClauses($sobj['custid'],'', 'Pilot Currency');
        }
		
		$associativeArray = array();


    global $associativeArray;
foreach ($pilots as $pilot){
	
	//var_dump($pilot);
	$key=$pilot->pilotid;
    if (array_key_exists($key, $associativeArray)) {
        if (!is_array($associativeArray[$key])) {
            // Convert existing value to an array
            $associativeArray[$key] = array($associativeArray[$key]);
        }
        $associativeArray[$key][] = array(
            'column1' => $pilot->pilotid,
            'column2' => $pilot->pilotname,
            'column3' => $pilot->type,
            'column4' => $pilot->completed,
            'column5' => $pilot->due,
            'column6' => $pilot->daystildue,
            'column7' => $pilot->comment,
            'column8' => $pilot->id
        ); // Add sub-array with three columns
    } else {
        $associativeArray[$key] = array(
            array(
            'column1' => $pilot->pilotid,
            'column2' => $pilot->pilotname,
            'column3' => $pilot->type,
            'column4' => $pilot->completed,
            'column5' => $pilot->due,
            'column6' => $pilot->daystildue,
            'column7' => $pilot->comment,
            'column8' => $pilot->id
            )
        ); // Set the initial sub-array with three columns
    }
}

		$data['pilots']=$associativeArray;
		 $data['breadcrumbs'] = [
            ['label' => 'Pilots', 'url' => ''], // Link for Scheduling
            ['label' => 'Currency', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
        //$this->load->view('MyAccount/pilotcurrency', $data);
        //$this->load->view('MyAccount/footer');
		
		
			 $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/pilotcurrency', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    public function GetPilotCurrency_req($id=0)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersByClauses('', $sobj['pilotid'], 'Pilot Currency');
        }
        else
        {
			if($id>0)
				  $pilots = $this->PilotModel->getPilotRemindersByClauses('', $id, 'Pilot Currency');
			  else
            $pilots = $this->PilotModel->getPilotRemindersByClauses($sobj['custid'],'', 'Pilot Currency');
        }
        //getPilotRemindersByClauses($custid, $pilotid, $type)
        echo json_encode(array("aaData"=>$pilots));
    }


    public function getPilotQualForDashboard_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersForDashBoard('', $sobj['pilotid'], 'Pilot Qualifications');
        }
        else
        {
            $pilots = $this->PilotModel->getPilotRemindersForDashBoard($sobj['custid'],'', 'Pilot Qualifications');
        }
        //getPilotRemindersByClauses($custid, $pilotid, $type)
        echo json_encode(array("aaData"=>$pilots));
    }


    public function getPilotCurrencyForDashboard_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getPilotRemindersForDashBoard('', $sobj['pilotid'], 'Pilot Currency');
        }
        else
        {
            $pilots = $this->PilotModel->getPilotRemindersForDashBoard($sobj['custid'],'', 'Pilot Currency');
        }
        //getPilotRemindersByClauses($custid, $pilotid, $type)
        echo json_encode(array("aaData"=>$pilots));
    }
    public function testView()
    {

        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilots = $this->PilotModel->getPilotRemindersForDashBoard($sobj['custid'],'', 'Pilot Currency');
        var_dump($pilots);

    }
    public function SavePilotCurrency()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $date = date('Y-m-d H:i:s');
        $currencyName = $this->input->post('drpType');
        $pid = $this->input->post('drpPilot');
        $cname = $this->input->post('txCurrencyName');
        $frequency = $this->input->post('txCurrencyTimes');
        $cperiod = $this->input->post('txPeriodOf');
        $frequencyType = $this->input->post('drpCustomOf');


        $aircraftRaw = $this->input->post('drpAircraft');
        $aircraft = is_array($aircraftRaw) ? implode(',', array_map('intval', $aircraftRaw)) : (string) $aircraftRaw;
        $alertFreq = $this->input->post('txBeforeAlert');
        $duedate = $this->GeneralModel->FixDateFormat($this->input->post('dtDueDate'));
        $comment = $this->input->post('txComment');
        $completed = $duedate;
        $ncompleted = DateTime::createFromFormat('Y/m/d', $completed);
		$custom=0;
        if($currencyName == 'Custom')
        {
			$custom=1;
            $currencyName = $cname;
            switch ($frequencyType)
            {
                case "Days":
                    $ncompleted->modify('+'.$cperiod.' Day');
                    break;
                case "Weeks":
                    $ncompleted->modify('+'.($cperiod*7).' Day');
                    break;
                case "Months":
                    $ncompleted->modify('+'.$cperiod.' Month');
                    break;
                case "CalendarMonths":
                    $ncompleted->modify('+'.$cperiod.' Month');
                    break;
                case "Years":
                    $ncompleted->modify('+'.$cperiod.' Year');
                    break;
            }
            $duedate = $ncompleted->format('Y-m-d');
        }
        else if($currencyName == '90 DAYS TO/LNG')
        {
	        $cperiod = $this->input->post('txPeriodOf');
        $frequencyType = $this->input->post('drpCustomOf');




            $frequencyType = 'TO/LNG';
            $frequency = '3,3';
            $ncompleted->modify('+90 Day');
            $duedate = $ncompleted->format('Y-m-d');
        }
        else if($currencyName == 'NIGHT TO/LNG')
        {
            $frequencyType = 'TO/LNG';
            $frequency = '3,3';
            $ncompleted->modify('+90 Day');
            $duedate = $ncompleted->format('Y-m-d');
        }
        else if($currencyName == 'NVG OPS')
        {
            $currencyName = "NVG OPS 61.57(f)(2)";
            //In this case we need to calculate 2 Due Dates and need to make 2 DB entries
            //Add two months and insert to database
            $ncompleted->modify('+2 Month');
            $duedate = $ncompleted->format('Y-m-t');

            $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>"NVG OPS 61.57(f)(1)", "completed"=> $completed,
                "due"=>$duedate, "alertdays"=>$alertFreq, "comment"=>$comment, "lastupdated"=>$date,
                "frequencytype"=>$frequencyType, "frequency"=>$frequency, "itemtype"=>"Pilot Currency",
                "appliestoaircraft"=>$aircraft, "track"=>"");


            $this->PilotModel->InsertPilotReminder($mdata);

            //Add another two months to make it four
            $ncompleted->modify('+2 Month');
            $duedate = $ncompleted->format('Y-m-t');
        }
        //Now we can insert in peace
        $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>$currencyName, "completed"=> $completed,
                "due"=>$duedate, "alertdays"=>$alertFreq, "comment"=>$comment, "lastupdated"=>$date,
                "frequencytype"=>$frequencyType, "frequency"=>$frequency, "itemtype"=>"Pilot Currency",
                "appliestoaircraft"=>$aircraft, "track"=>"", "custid"=>$sobj['custid'],"period"=>$cperiod,"custom"=>$custom);
            $this->PilotModel->InsertPilotReminder($mdata);
        echo 'Success';
    }

    public function EditPilotCurrency($id)
    {
        $data['editcurrency'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA currency';
       // $this->load->view('MyAccount/header', $data);

        $currency = $this->PilotModel->getPilotReminderByID($id);

        if($currency == null)
        {
            redirect('MyAccount/PilotCurrency');
        }
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $currency->pilotid,'' );
        $data['CurrencyType'] = $this->CurrencyModel->getCurrencyTypeEdit_Drp('drpType');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrpMulti_WithValue($sobj['custid'], 'drpAircraft', $currency->appliestoaircraft ?? '', '');
        $data['Currency'] = $currency;
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $currency->pilotid, '');
        }
        //$this->load->view('MyAccount/PilotCurrency/editcurrency', $data);
        //$this->load->view('MyAccount/footer');
		
		 $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/MyAccount/PilotCurrency/editcurrency', $data);
        $this->load->view('NewUI/layout/footer', $data);
    }

    public function SaveEditCurrency()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $date = date('Y-m-d H:i:s');
        $currencyName = $this->input->post('drpType');
        $txCustom = $this->input->post('txCustom'); //check if custom name
        $pid = $this->input->post('drpPilot');
        $cname = $this->input->post('txCurrencyName');
        $frequency = $this->input->post('txCurrencyTimes');
        $cperiod = $this->input->post('txPeriodOf');
        $frequencyType = $this->input->post('drpCustomOf');
		//$frequencyperiod = $this->input->post('drpCustomOf');


        $aircraftRaw = $this->input->post('drpAircraft');
        $aircraft = is_array($aircraftRaw) ? implode(',', array_map('intval', $aircraftRaw)) : (string) $aircraftRaw;
        $alertFreq = $this->input->post('txBeforeAlert');
        $duedate = $this->GeneralModel->FixDateFormat($this->input->post('dtDueDate'));
        $comment = $this->input->post('txComment');
        $completed = $duedate;
        $ncompleted = DateTime::createFromFormat('Y/m/d', $completed);

        $id = $this->input->post('txID');
		//   echo date('Y-m-d', strtotime($duedate. ' + 90 days'));
	//	print_r($_POST);

		if($txCustom>0)
			$currencyName=$cname;
        if($currencyName === '90 DAYS TO/LNG')
        {
            $frequencyType = 'TO/LNG';
            $frequency = '3,3';
            $ncompleted->modify('+90 days');
            $duedate = $ncompleted->format('Y-m-d');
			$duedate=date('Y-m-d', strtotime($completed. ' + 90 days'));

			//echo "1";

			$_date = DateTime::createFromFormat('m/d/Y', trim($this->input->post('dtDueDate')));
			 $inst_due_inst_date= $_date->format('Y-m-d');
			 $duedate= date('Y-m-d', strtotime($inst_due_inst_date. ' + 90 days'));
        }
        else if($currencyName === 'NIGHT TO/LNG')
        {
            $frequencyType = 'TO/LNG';
            $frequency = '3,3';
            $ncompleted->modify('+90 Day');
            $duedate = $ncompleted->format('Y-m-d');
			$_date = DateTime::createFromFormat('m/d/Y', trim($this->input->post('dtDueDate')));
			 $inst_due_inst_date= $_date->format('Y-m-d');
			 $duedate= date('Y-m-d', strtotime($inst_due_inst_date. ' + 90 days'));

		}
        else if($currencyName === 'NVG OPS')
        {
            $currencyName = "NVG OPS 61.57(f)(2)";
            //In this case we need to calculate 2 Due Dates and need to make 2 DB entries
            //Add two months and insert to database
            $ncompleted->modify('+4 Month');
            $duedate = $ncompleted->format('Y-m-d');

			$_date = DateTime::createFromFormat('m/d/Y', trim($this->input->post('dtDueDate')));
			 $inst_due_inst_date= $_date->format('Y-m-d');
			 $duedate= date('Y-m-d', strtotime($inst_due_inst_date. ' +4 Month'));
        }
//                if($currencyName === 'Custom')
        else
        {
//            $currencyName = $cname;
           // $cperiod = 0;
            switch ($frequencyType)
            {
                case "Days":
                    $ncompleted->modify('+'.$cperiod.' Day');
                    break;
                case "Weeks":
                    $ncompleted->modify('+'.($cperiod*7).' Day');
                    break;
                case "Months":
                    $ncompleted->modify('+'.$cperiod.' Month');
                    break;
                case "CalendarMonths":
                    $ncompleted->modify('+'.$cperiod.' Month');
                    break;
                case "Years":
                    $ncompleted->modify('+'.$cperiod.' Year');
                    break;
            }
            $duedate = $ncompleted->format('Y-m-d');
			//echo "else";
        }

			//die;
        //Now we can insert in peace
        $mdata = array("pilotid"=>$pid,  "type"=>$currencyName, "completed"=> $completed,
                "due"=>$duedate, "alertdays"=>$alertFreq, "comment"=>$comment, "lastupdated"=>$date,
                "frequencytype"=>$frequencyType, "frequency"=>$frequency, "itemtype"=>"Pilot Currency",
                "appliestoaircraft"=>$aircraft, "track"=>"", "custid"=>$sobj['custid'],"period"=>$cperiod);
         //   $this->PilotModel->InsertPilotReminder($mdata);
        $this->PilotModel->UpdatePilotReminder($mdata, $id);
        echo 'Success';
    }

    public function DelLogbook($id)
    {
        $this->CheckAccess();
        //Get aircraft info
        $ainfo = $this->PilotLeg->aircraftInfoFromPilotLeg($id);
        //First update aircraft total time
        try
        {
            if($ainfo['trackmaintenancetime'] !== 'DO NOT TRACK')
            {
                $totalTime = $ainfo['initialtime'] + $ainfo['calculated_time'];
                $dt = array("initialtime"=>$totalTime);
                $this->PilotAircraft->update($dt, $ainfo['AircraftID']);
            }

            $this->PilotLeg->delete($id);
        } catch (Exception $ex) {
        }

        //Now we can delete
        $this->PilotModel->DeletePilotReminder($id);
        echo 'Success';
  
  }

  public function UpdateStatus($id)
    {
        
		if(isset($_GET["status"]))
		{
				$pilot_status=$_GET["status"];
		         $dt = array("pilot_status"=>$pilot_status);
                $this->PilotAircraft->updatePilotStatus($dt, $id);
				
		}
		echo 'Success';
    }

  
    public function DelCurrencyRec($id)
    {
        $this->CheckAccess();

        //Now we can delete
        $this->PilotModel->DeletePilotCurr($id);
        echo 'Success';
    }


    public function Flight()
    {
        $this->CheckAccess();
        $data['logbook'] = '';
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA flight';
        $this->load->view('MyAccount/header', $data);

        $data['PilotID'] = $this->input->get('pilotid');
        $data['Type'] = $this->input->get('type');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $data['PilotID'], '');
        if($sobj['accounttype'] == '2')
        {
            $data['PilotID'] = $sobj['pilotid'];
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $data['PilotID'], '');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
		//$data['LegTypes'] = $this->LegTypeModel->getOperatorLType_DrpName($sobj['custid'], 'drpLegType', '', '');
		$data['LegTypes'] = $this->LegTypeModel->getOperatorLType_List($sobj['custid'], '');
			 $data['breadcrumbs'] = [
            ['label' => 'Reporting', 'url' => ''], // Link for Scheduling
            ['label' => 'Flights', 'url' => ''], // No URL for Add Trip (just a title)
        ];
		
        $this->load->view('MyAccount/Flight', $data);
        $this->load->view('MyAccount/footer');

    }

    public function DelLogbook2($id)
    {
        $this->CheckAccess();
        //Get aircraft info
        $ainfo = $this->PilotLeg->aircraftInfoFromPilotLeg($id);
        //First update aircraft total time
        try
        {
            if($ainfo['trackmaintenancetime'] !== 'DO NOT TRACK')
            {
                $totalTime = $ainfo['initialtime'] + $ainfo['calculated_time'];
                $dt = array("initialtime"=>$totalTime);
                $this->PilotAircraft->update($dt, $ainfo['AircraftID']);
            }

        } catch (Exception $ex) {
        }

        //Now we can delete
        $this->PilotLeg->delete($id);
        echo 'Success';
    }

    public function getPilotLogBook_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pid = $this->input->get('pilotid');
        $type = $this->input->get('type');
        $from = $this->input->get('from');
        $to = $this->input->get('to');
        $aircraft = $this->input->get('Aircraft');
		 $legtype = $this->input->get('legtype');
		 if(($legtype==-1))
			 $legtype='';
        if($pid == '' && $sobj['accounttype']== 2)
        {
             $pid= $sobj['pilotid'];
        }
       
	   $pilotlegs = $this->PilotLeg->getPilotLogBookHistory($sobj['custid'], $pid,$legtype, '', $from, $to, $aircraft,$type, 1);
       /// $pilotlegs = $this->PilotLeg->getPilotLogBook($sobj['custid'], $pid,$legtype, '', $from, $to, $aircraft,$type, 0);
        echo json_encode(array("aaData"=>$pilotlegs));
    }

    public function GetLogBookEdit($id)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

        $logBook = $this->PilotLeg->getByID_ForEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');


        $data['isEntered'] = $this->input->post('isEntered');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Drp($sobj['custid'], 'drpLegType', $logBook->legtype, '');
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();
        $data['CrewPositions'] = $this->CrewPosition->getCrewPosition_WithValue($sobj['custid'],
                'drpCrewPosition', $logBook->crewposition, '');
        $data['Logbook'] = $logBook;
        $resp =  $this->load->view('MyAccount/LogBook/editlogbook',$data , TRUE);
        echo $resp;
    }
public function GetWeightLogBookEdit($id)
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

        $data['weight'] = $this->PilotLeg->getByID_ForWEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
     $data['leg_id']=$id;
        $resp =  $this->load->view('MyAccount/LogBook/editweightlogbook',$data , TRUE);
        echo $resp;
    }

public function SaveEditWeight(){
	 // Get the POST data
    $id = $this->input->post('txID');
    $maxTakeoffWeight = $this->input->post('txMaxTakeoffWeight');
    $actualWeight = $this->input->post('txActualWeight');
    $fwdCgLimit = $this->input->post('txFwdCgLimit');
    $aftCgLimit = $this->input->post('txAftCgLimit');
    $actualCg = $this->input->post('txActualCg');

// Prepare data array
    $data = [
        'max_takeoff_weight' => $maxTakeoffWeight,
        'actual_takeoff_weight' => $actualWeight,
        'cg_forward_limit' => $fwdCgLimit,
        'cg_aft_limit' => $aftCgLimit,
        'actual_cg_location' => $actualCg,
        'updated_at' => date('Y-m-d H:i:s')
    ];
	
    // Validate required fields
    if (empty($id)) {
		 $data['created_at'] = date('Y-m-d H:i:s');
		 $data['leg_id'] =  $this->input->post('txLegID');
            $result = $this->PilotLeg->createWeight($data);
            $message = 'Weight & balance details created successfully';
      $res = array("Check"=>TRUE, "Message"=>  "Record saved successfully");
    }

    else { 
 $result = $this->PilotLeg->updateW($id, $data);
            $message = 'Weight & balance details updated successfully';
			$res = array("Check"=>TRUE, "Message"=>  "Record updated successfully");
	}
	
	 echo(json_encode($res));
}

	public function ViewLog($id){
		
		      $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');

        $data['weight'] = $this->PilotLeg->getByID_ForWEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
     $data['leg_id']=$id;
	  $logBook = $this->PilotLeg->getByID_ForEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');


       // $data['isEntered'] = $this->input->post('isEntered');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Val($sobj['custid'], 'drpLegType', $logBook->legtype, '');
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();
        $data['CrewPositions'] = $this->CrewPosition->getCrewPosition_Val($sobj['custid'],
                'drpCrewPosition', $logBook->crewposition, '');
				if($logBook->flightlogno==''){
        $data['legs'] = $this->LegTypeModel->get_legs_by_legid($logBook->id);
				}
				else if($logBook->flightlogno!=''){
        $data['legs'] = $this->LegTypeModel->get_legs_by_flightlogno($logBook->flightlogno);
				}
        $data['Logbook'] = $logBook;
		//var_dump($logBook);
      //  $resp =  $this->load->view('MyAccount/LogBook/viewlogbook',$data , TRUE);
      //
	    // Generate HTML with dynamic data
		 $data['username'] = $sobj['username'];
        $html = $this->load->view('MyAccount/LogBook/viewlogbook', $data, TRUE);
        
        // Load PDF library and generate PDF
        $this->pdf->loadHtml($html);
        $this->pdf->setPaper('A4', 'portrait');
        $this->pdf->render();
        
        // Output the PDF for download
        //$this->pdf->stream("flight_log_{$data['date']}.pdf", array("Attachment" => true));
		 //  $filename = 'Flight_Log_' . $data['flight_number'] . '_' . date('Y-m-d') . '.pdf';
		      $this->pdf->stream($filename, array("Attachment" => false));
	// echo $html;
		
	}
	
	
	public function editLog($id){
			
		     
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
		 $data['title'] = 'myFLIGHTDATA flight';
        $this->load->view('MyAccount/header', $data);
        $logBook = $this->PilotLeg->getByID_ForEdit($id, $sobj['custid']);
//        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValueClass($sobj['custid'], 'drpPilot', $logBook->pilotid, '');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '', 'AircraftChanged()');


        $data['isEntered'] = $this->input->post('isEntered');
        $data['LegTypes'] = $this->LegTypeModel->getOperatorLType_Drp($sobj['custid'], 'drpLegType', $logBook->legtype, '');
		 $data['AllLegs']=$this->LegTypeModel->getOperatorLegTypes($sobj['custid']);
        $data['Numbering'] = $this->DutyTimeModel->getNumber_Options();
        $data['CrewPositions'] = $this->CrewPosition->getCrewPosition_WithValue($sobj['custid'],
                'drpCrewPosition', $logBook->crewposition, '');
        $data['Logbook'] = $logBook;

	if($logBook->flightlogno==''){
        $data['legs'] = $this->LegTypeModel->get_legs_by_legid($logBook->id);
				}
				else if($logBook->flightlogno!=''){
        $data['legs'] = $this->LegTypeModel->get_legs_by_flightlogno($logBook->flightlogno);
				}
     //$this->load->view('MyAccount/LogBook/editlog',$data );
     $this->load->view('Recording/editnewflighttimes',$data );
$this->load->view('MyAccount/footer');
 

	}

    public function SaveEditLeg()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpAircraft') != null)
        {
            $airc = $this->input->post('drpAircraft');
            $depart = $this->input->post('txDepart');
            $arrival = $this->input->post('txArrival');


            $outTime = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtOutTime'));
            //$this->GeneralModel->FixDateTimeFormat()
            $offTime = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtOffTime'));
            $onTime = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtOnTime'));
            $inTime = $this->GeneralModel->FixDateTimeFormat($this->input->post('dtInTime'));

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
            $timeBeforeEdit = $this->input->post('txCalculated')/60;
            $id = $this->input->post('txID');
            $pilotid = $this->input->post('txPilot');
            $cpos = $this->input->post('drpCrewPosition');
            $tcycles = $this->input->post('txTotalCycles');


            $check = $this->FlightModel->checkFlightEntry2($outTime , $inTime , $pilotid, $timeBeforeEdit); //outdate, indate, pid
           // if($check['Check'] == FALSE )
          //  {
          //      echo json_encode($check);
          //      return;
          //  }
           // else
           // {

                //Save flight time
                $this->SaveFlightTime_Edit($airc,$depart, $arrival,$outTime,$offTime,
                        $onTime,$inTime,$ltype, $perf,
                        $night, $instr, $holds, $tracking, $itTime, $notes,  $pilotid, $cpos, $hobStart, $hobEnd,
                        $sobj['custid'], $id, $tcycles);

           // }
            $res = array("Check"=>TRUE, "Message"=>  "Record updated successfully");
            echo(json_encode($res));
        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");
            echo(json_encode($res));
        }
    }

    public function SaveFlightTime_Edit($airc,$depart, $arrival,$outTime,$offTime,$onTime,$inTime,$ltype, $perf,
                        $night, $instr, $holds, $tracking, $itTime, $notes,  $pilot,$cpos, $hobStart, $hobEnd, $custid, $id, $tcycles)
    {
        $date = date('Y-m-d H:i:s');
        //CAlculate total time

        $legoutTime= DateTime::createFromFormat('Y/m/d H:i', $outTime);
		$leginTime=DateTime::createFromFormat('Y/m/d H:i', $inTime);
		$noutTime = DateTime::createFromFormat('Y/m/d H:i', $outTime);
        $ninTime= DateTime::createFromFormat('Y/m/d H:i', $inTime);



        //Leg on / off
        $nOffTime = DateTime::createFromFormat('Y/m/d H:i', $offTime);
        $nOnTime= DateTime::createFromFormat('Y/m/d H:i', $onTime);

		//echo $noutTime;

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

        if($Aircraft[0]->trackmaintenancetime === 'HOBBS meter')
        {
            $AircraftTime = $this->calcHubbTime($hobStart, $hobEnd);
            $nOffTime = $noutTime;
            $nOnTime = $ninTime;
            if($FlightTotalTime>30)
            {
                $nOffTime->modify('+15 Minute');
                $nOnTime->modify('-15 Minute');
            }
        }
        else if ($Aircraft[0]->trackmaintenancetime === 'Off/On time')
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
        if($legtype->needpilotdutytimetracking === 1)
        {

            //Add Pilot duty time
            $start = $outTime;
            $end = $inTime;
            $start->modify('-1 Hour');
            $end->modify('30 Minute');


            $diff =  $end->diff($start);
            $ttime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;


            //Check duty time here perhaps

            $data = array("pilotid"=>$pilot, "start_time"=>$start->format('Y-m-d'), "end_time"=>$end->format('Y-m-d'),
                    "duty_time"=>$ttime);
            $this->DutyTimeModel->insert($data);
        }

        $outTime = $noutTime->format('Y-m-d H:i:s');
        $inTime = $ninTime->format('Y-m-d H:i:s');
        $onTime = $nOnTime->format('Y-m-d H:i:s');
        $offTime = $nOffTime->format('Y-m-d H:i:s');
        $OUT=$legoutTime->format('Y-m-d H:i:s');
        $IN=$leginTime->format('Y-m-d H:i:s');
	//	print_r($legoutTime);
/*         $data = array("pilotid"=>$pilot, "aircraftid"=>$airc, "departure_airport"=>$depart,
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "crewposition"=>$cpos,
            "takeofflanding"=>$perf, "instrumentapproaches"=>$instr,
            "holds"=>$holds, "tracking"=>$tracking, "notes"=>$notes,
            "instrumenttimes"=>$itTime, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,
            "leg_out_time"=>$outTime, "leg_in_time"=>$inTime, "isschedule"=>0, "calculated_time"=>$FlightTotalTime,
            "night"=>$night, "custid"=>$custid, "totalcycles"=>$tcycles ); */
			 $data = array("pilotid"=>$pilot, "aircraftid"=>$airc, "departure_airport"=>$depart,
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "crewposition"=>$cpos,
            "takeofflanding"=>$perf, "instrumentapproaches"=>$instr,
            "holds"=>$holds, "tracking"=>$tracking, "notes"=>$notes,
            "instrumenttimes"=>$itTime, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,
            "leg_out_time"=>$OUT, "leg_in_time"=>$IN, "isschedule"=>0, "calculated_time"=>$FlightTotalTime,
            "night"=>$night, "custid"=>$custid, "totalcycles"=>$tcycles );

		  if($Aircraft[0]->trackmaintenancetime === 'HOBBS meter')
        {
            $data['hobbsstartreading'] = $hobStart;
            $data['hobbsstopreading'] = $hobEnd;
        }
        else if($Aircraft[0]->trackmaintenancetime === 'Off/On time')
        {
            $data['aircraftmaintenancestarttime'] = $offTime;
            $data['aircraftmaintenanceendtime'] = $onTime;
        }


            $old_data = $this->PilotLeg->get_flight($id);
         
    $this->load->library('change_tracker');
	        $this->change_tracker->track('pilot_legs', $id, $old_data, $data, $change_reason);
            
	
        //$this->PilotLeg->update($data, $id);
        return TRUE;
    }


    private function calcHubbTime($hstart, $hend)
    {
        $diff = $hend = $hstart;
        $total = 0;
        if($diff>60)
        {
            $total = floor($total);
            $diff = $diff % 60;
        }

        if($diff>=4 && $diff<=9)
        {
            $total += 6;
        }
        else if($diff>=10 && $diff<=15)
        {
            $total += 12;
        }
        else if($diff>=16 && $diff<=21)
        {
            $total += 18;
        }
        else if($diff>=22 && $diff<=27)
        {
            $total += 24;
        }
        else if($diff>=28 && $diff<=33)
        {
            $total += 30;
        }
        else if($diff>=34 && $diff<=39)
        {
            $total += 36;
        }
        else if($diff>=40 && $diff<=45)
        {
            $total += 42;
        }
        else if($diff>=46 && $diff<=51)
        {
            $total += 48;
        }
        else if($diff>=52 && $diff<=57)
        {
            $total += 54;
        }
        else if($diff>=58 && $diff<=60)
        {
            $total += 60;
        }
        return $total;
    }

    public function TripRequests()
    {
        $data['triprequest'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA trip request';
        $this->load->view('MyAccount/header', $data);

        $data['AircraftType'] = $this->AircraftModel->getAircraftType_Drp('drpAircraftType');
        $this->load->view('MyAccount/triprequest', $data);
        $this->load->view('MyAccount/footer');
    }

    public function getTripRequest_req()
    {
        $this->CheckAccess();
        $type = $this->input->get('type');
        $sobj = $this->session->userdata('AccountObject');

        $clause = array();
        if($type == 4)
        {
            $clause = array("pilotid"=>$sobj['custid']);
        }
        else
        {
            $clause = array("pilotid"=>$sobj['custid'], "preferedaircrafttype"=>$type);
        }
        $schedules = $this->FlightModel->getScheduleFlightsByClause($clause);

        echo json_encode(array("aaData"=>$schedules));

    }

    public function EmptyLegRequest()
    {
        $data['triprequest'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA leg';
        $this->load->view('MyAccount/header', $data);

        $data['AircraftType'] = $this->AircraftModel->getAircraftType_Drp('drpAircraftType');
        $this->load->view('MyAccount/emptylegrequest', $data);
        $this->load->view('MyAccount/footer');
    }


    public function getEmptyLeg_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $clause =  array("operatorid"=>$sobj['custid']);
        $legs = $this->EmptyLegModel->getLegsByClause($clause);
        echo json_encode(array("aaData"=>$legs));
    }


    public function SaveEmptyLeg()
    {
        $this->CheckAccess();
        if($this->input->post('txFrom') != null)
        {
            $sobj = $this->session->userdata('AccountObject');
            $airc = $this->input->post('drpAircraftType');
            $from = $this->input->post('txFrom');
            $dest = $this->input->post('txDest');
            $dtLeaving = $this->input->post('dtLeavingAt');
            $phone = $this->input->post('txPhone');
            $seats = $this->input->post('txSeats');
            $cost = $this->input->post('txCost');
            $notes = $this->input->post('txNotes');

            $ndate = DateTime::createFromFormat('Y/m/d h:i A', $dtLeaving);
            $tzone = ''; //quite confusing
            $timestp = $ndate->format('m/d/YH:i') . $tzone . $from . $dest . $airc . $seats.
                    $sobj['custid'];
            //
            $data = array("date"=>$ndate->format('Y/m/d'), "time"=>$ndate->format('H:i'),
                "timezone"=>$tzone, "aircraftsource"=>$from, "aircraftdestination"=>$dest, "aircrafttype"=>$airc,
                "aircraftcapacity"=>$seats, "aircraftmoney"=>$cost, "isarchive"=>0, "isbooked"=>0,
                "bookedon"=>"No", "operatorid"=>$sobj['custid'], "pilotid"=>null, "bookingid"=>$timestp,
                "notes"=>$notes, "phone"=>$phone);
            $this->EmptyLegModel->insert($data);
            echo 'Success';
        }
        else
        {
            echo 'No data sent';
        }
    }

    public function DeleteEmptyLeg($id)
    {
        //deleteFlightLimit
        $this->EmptyLegModel->delete($id);
        echo 'Success';
    }

    public function DeleteELegRequested($id)
    {
        //deleteFlightLimit
        $this->EmptyLegModel->deleteLegRequested($id);
        echo 'Success';
    }

    public function getEmptyLegRequest_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $clause = array("operatorid"=>$sobj['custid']);
        $legs = $this->EmptyLegModel->getELegReqsByClause($clause);
        echo json_encode(array("aaData"=>$legs));
    }


    public function ScheduleCalender()
    {
        $data['myaccount'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA schedule calender';
        $this->load->view('MyAccount/header', $data);


        $sobj = $this->session->userdata('AccountObject');

        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', 'loadCalender()');

        if($sobj['accounttype'] == 2 )
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], 'loadCalender()');
        }
        $this->load->view('MyAccount/schedulecalender', $data);
        $this->load->view('MyAccount/footer');
    }

    public function GetCalender_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilot = $this->input->get('pilot');
        $res = $this->PilotLeg->getScheduledFlightName_Data($sobj['custid'], $pilot);
        echo json_encode($res);
    }

    public function TripCheck()
    {
        $data['myaccount'] = '';
        $this->CheckAccess();
		 $data['title'] = 'myFLIGHTDATA trip';
        $this->load->view('MyAccount/header', $data);


        $sobj = $this->session->userdata('AccountObject');

        $data['Aircrafts']= $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircrafts','','');
        $data['Captains']= $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpCaptains',$sobj['pilotid'],'');
        if($sobj['accounttype']== 2)
        {
             $data['Captains']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        }
        $data['CrewPositions'] = $this->CrewPosition->getCrewPosition_WithValue($sobj['custid'],
                'drpCrewPosition', '', '');

        $this->load->view('MyAccount/tripcheck', $data);
        $this->load->view('MyAccount/footer');
    }

    function DoCheckTrip()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        if($this->input->post('drpAircrafts') != null)
        {
            $ac =  $this->input->post('drpAircrafts');
            $from = $this->input->post('txLeaveFrom');
            $dest = $this->input->post('txDestination');
            $dleave = $this->input->post('dtLeaving');  //Leave
            $darrival = $this->input->post('dtArrival');  //Arrival
            $capt = $this->input->post('drpCaptains');
            $cpos = $this->input->post('drpCrewPosition');

            $check = $this->FlightModel->checkFlightEntry($dleave,$darrival, $capt);
            //Check aircraft maintenance
            $acheck = $this->AircraftModel->CheckMaintenanceLimit ($sobj['custid'], $ac);
            if($check['Check'] == TRUE)
            {
                $check['Message'] = 'Pilot(s)  Okay';
            }
            if($acheck == TRUE)
            {
                $check['Message'] .= '<br /> <br /> Aircraft OK';
            }
            else
            {
                //Aircraft maintenance item exceeded
                $check['Message'] .= '<br /> <br /> Aircraft maintenance item exceeded';
            }
            echo(json_encode($check));
        }
        else
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");
            echo(json_encode($res));
        }

    }

    public function ForgetPassword()
    {
        $this->load->view('MyAccount/forgetpassword');
    }

    public function RecoverPassword()
    {
        $uname = $this->input->post('username');
        if($uname != '')
        {
            $user = $this->AuthenticationModel->GetByEmailUsername($uname);
            if($user == null)
            {
                echo 'Not Found';
                return;
            }
            else
            {
                $msg = $this->AuthenticationModel->GenerateRecoveryMessage($user);
                $subject = "myFLIGHTDATA Password Recovery Details";
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $user->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                echo 'Success';
            }
        }
        else
        {
            echo 'No data passed';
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

    public  function Logout()
    {
        $this->load->library('session');
        $this->session->unset_userdata('AccountAccess');
        $this->session->unset_userdata('AccountObject');
        redirect('MyAccount/Login');
    }

	//Add schedule form to show passenger  names

	public function suggestions()
	{
		 $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
			$limit=10;
			//var_dump($this->input->get('term'));
			$terms = $this->input->get('term');
		
		if ($this->input->get('term')) {
            $term = $this->input->get('term', TRUE);
		
        }
			$result=array();
		
             $result["results"]=$data['result']= $this->PilotModel->getCustomerSuggestions($sobj['custid'],$terms["term"], $limit,""); //($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        
		echo json_encode($result);
		
       if($sobj['accounttype']== 2)
        {
             $data['result']= $this->PilotModel->getCustomerSuggestions($sobj['custid'],$term, $limit,"address"); //($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        
		echo json_encode($data['result']);
		}
      
		
		}
	///company name 
	
	
	public function suggestionsCompany()
	{
		 $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
			$limit=10;
			//var_dump($this->input->get('term'));
			$terms = $this->input->get('term');
		
		if ($this->input->get('term')) {
            $term = $this->input->get('term', TRUE);
		
        }
			$result=array();
		
             $result["results"]=$data['result']= $this->PilotModel->getCompanySuggestions($sobj['custid'],$terms["term"], $limit,""); //($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        
		echo json_encode($result);
		
       if($sobj['accounttype']== 2)
        {
             $data['result']= $this->PilotModel->getCustomerSuggestions($sobj['custid'],$term, $limit,"address"); //($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        
		echo json_encode($data['result']);
		}
      
		
		}
	
	
	//
	 public function MySchedules_get(){

        $this->load->model('PilotLeg');
        $pid = 21124;//$this->get('pilot');
        $opid = 92209;//$this->get('operator');

        if(!isset($pid)){
            $this->response('No Pilot sent', 400);
            exit;
        }

        $schedules = $this->PilotLeg->getScheduledFlightName_Data($opid, $pid);

		var_dump($schedules);
//        $this->response($schedules, REST_Controller::HTTP_OK);
        //exit;
    }
	
	///customers module
	
		
	public function AddCustomer()
	{
	$data=array();
	$data['close']=0;
	$data['b']=0;
	if(isset($_REQUEST['close']))
		$data['close']=1;
	if(isset($_REQUEST['b']))
		$data['b']=$_REQUEST['b'];
	  $resp =  $this->load->view('NewUI/Customers/AddCustomer',$data , TRUE);
        echo $resp; 	
	}
		
	public function EditCustomer($id)
	{
	$data=array();
	//var_dump($id);
	$data["cust"]=$this->PilotModel->editCustomer($id);
	  $resp =  $this->load->view('NewUI/Customers/EditCustomer',$data , TRUE);
        echo $resp; 	
	}
	
	public function viewCustomer($id)
	{
	$data=array();
	//var_dump($id);
	$data["cust"]=$this->PilotModel->editCustomer($id);
	  $resp =  $this->load->view('NewUI/Customers/ViewCustomer',$data , TRUE);
        echo $resp; 	
	}
	public function UpdateInfo(){
		//var_dump($_POST);
		//var_dump($_FILES);

	    $this->CheckAccess();
	   $sobj = $this->session->userdata('AccountObject');
        
        if($this->input->post('fname') != null)
        {
			$company=$this->input->post('company');
		$rec_id=$this->input->post('custid');
		$fname=$this->input->post('fname');
		$lname=$this->input->post('lname');
		$phone=$this->input->post('phone');
		$mobile=$this->input->post('mobile');
		$email=$this->input->post('email');
		$address=$this->input->post('address');
		$city=$this->input->post('city');
		$state=$this->input->post('state');
		$zip=$this->input->post('zip');
		$weight=$this->input->post('weight');
			$display_name=$this->input->post('display_name');
		$buisness=$this->input->post('buisness');
		$data=array('company'=>$company,'firstname'=>$fname,'lastname'=>$lname,'email'=>$email,'phone'=>$phone,
		'address'=>$address,'city'=>$city,'state'=>$state,'zip'=>$zip,'weight'=>$weight,
		'cell'=>$mobile,'_type'=>$buisness,'display_name'=>$display_name,'userid'=>$sobj['custid']);

		///

        $directoryID = $this->CustomerModel->getOrCreateDirectory($rec_id, $fname, $lname,$sobj['custid']);

        $fileNames = $this->input->post('txtAddName');
        $files = $_FILES['file1'];

        $this->CustomerModel->saveFiles($directoryID, $fileNames, $files,$sobj['custid']);

		///		
		 $this->db->set($data);
        $this->db->where("custid", $rec_id);
         $this->db->update("customer",$data);

		}		
       // $custID = $this->input->post('custid');
       // $firstName = $this->input->post('fname');
       // $lastName = $this->input->post('lname');


        //$fileNames = $this->input->post('txtAddName');
       // $files = $_FILES['file1'];

        //$this->CustomerModel->saveFiles($directoryID, $fileNames, $files);

echo 'Success';
        //echo json_encode(['status' => 'success', 'message' => 'Files uploaded successfully.']);
    
	
		
	}
	public function editCustomerFiles($id)
	{
	$data=array();
	//var_dump($id);
	$data["files"]=$this->CustomerModel->getCustomerDirectories($id);
	  //$resp =  $this->load->view('MyAccount/EditCustomerFiles',$data , TRUE);
	  $resp =  $this->load->view('NewUI/Customers/ShowCustomerFiles',$data , TRUE);
        echo $resp; 	
	}
	public function editLogFiles($id)
	{
	$data=array();
	//var_dump($id);
	$data["flightlog"]=$id;
	$data["files"]=$this->CustomerModel->getLogFiles($id);
	  //$resp =  $this->load->view('MyAccount/EditCustomerFiles',$data , TRUE);
	  $resp =  $this->load->view('MyAccount/ShowLogFiles',$data , TRUE);
        echo $resp; 	
	}
	
	   public function list_trip_files($flight_leg_id) {
        $query = $this->db->get_where('flight_documents', ['flight_leg_id' => $flight_leg_id]);
        $files = $query->result_array();

        echo json_encode([
            'status' => 'success',
            'files'  => $files
        ]);
    }

    // ========== DELETE FILE ==========
    public function delete_trip_file($id) {
        // Get file info
        $file = $this->db->get_where('flight_documents', ['id' => $id])->row();

        if ($file) {
            // Remove from uploads folder
            $file_path = FCPATH . '/assets/flightlog/' . $file->file_name;
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            // Remove from DB
            $this->db->delete('flight_documents', ['id' => $id]);

            echo json_encode(['status' => 'success', 'message' => 'File deleted successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'File not found']);
        }
    }
	
	 public function upload_trip_files() {
        $flight_leg_id = $this->input->post('flight_leg_id'); // from form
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
	   echo "success"; die;
}
 echo "error"; die;
    }
	
	///Save Customer 
	public function SaveCustomer()
	{
	
	    $this->CheckAccess();
	   $sobj = $this->session->userdata('AccountObject');
        
        if($this->input->post('fname') != null)
        {
		$company=$this->input->post('company');
		$fname=$this->input->post('fname');
		$lname=$this->input->post('lname');
		$phone=$this->input->post('phone');
		$mobile=$this->input->post('mobile');
		$email=$this->input->post('email');
		$address=$this->input->post('address');
		$city=$this->input->post('city');
		$state=$this->input->post('state');
		$display_name=$this->input->post('display_name');
		$buisness=$this->input->post('buisness');
		$zip=$this->input->post('zip');
		$weight=$this->input->post('weight');
		$rdbuisness=$this->input->post('buisness');
		$b=$this->input->post('b');// if from add trip form
		
		$companySearch='';
		if($company!='')
			$companySearch="company='".$company."' or" ;
		
		if($rdbuisness==1)
		{	
	$cmdtext="select custid from  `customer` where  (".$companySearch." email='".$email."') and userid= ".$sobj['custid']." limit 1";
	$msg1="Company name already exist";
		}
		else if($rdbuisness==2){
		$cmdtext="select custid from  `customer` where  (email='".$email."') and userid= ".$sobj['custid']." limit 1";
		$msg1="Email ID already exist";
		}
	//echo $cmdtext;
		$ifExist=$this->db->query($cmdtext)->result();
		if(isset($ifExist[0]->custid))
		{
			//echo "Company Name / Email already exist";
		echo json_encode(array('status'=>'error',"id"=>$id,"company"=>$company,"name"=>$fname,"b"=>$b,"txt"=>$msg1));
		die;
		}
		//die;
		else{
		$data=array('company'=>$company,'firstname'=>$fname,'lastname'=>$lname,'email'=>$email,'phone'=>$phone,
		'address'=>$address,'city'=>$city,'state'=>$state,'zip'=>$zip,'weight'=>$weight,
		'cell'=>$mobile,'_type'=>$rdbuisness,'display_name'=>$display_name,'userid'=>$sobj['custid']);
	 
	   $this->db->insert('customer',$data);
	  $id= $this->db->insert_id();
		echo json_encode(array('status'=>'Success',"id"=>$id,"company"=>$company,"name"=>$fname,"b"=>$b));
		}
		}
	}
	
		///Save Customer 
	public function UpdateCustomer()
	{
	
	    $this->CheckAccess();
	   $sobj = $this->session->userdata('AccountObject');
        
        if($this->input->post('fname') != null)
        {
			$company=$this->input->post('company');
		$rec_id=$this->input->post('custid');
		$fname=$this->input->post('fname');
		$lname=$this->input->post('lname');
		$phone=$this->input->post('phone');
		$mobile=$this->input->post('mobile');
		$email=$this->input->post('email');
		$address=$this->input->post('address');
		$city=$this->input->post('city');
		$state=$this->input->post('state');
		$zip=$this->input->post('zip');
			$display_name=$this->input->post('display_name');
		$buisness=$this->input->post('buisness');
		$data=array('company'=>$company,'firstname'=>$fname,'lastname'=>$lname,'email'=>$email,'phone'=>$phone,
		'address'=>$address,'city'=>$city,'state'=>$state,'zip'=>$zip,
		'cell'=>$mobile,'_type'=>$buisness,'display_name'=>$display_name,'userid'=>$sobj['custid']);
	       
		 $this->db->set($data);
        $this->db->where("custid", $rec_id);
         $this->db->update("customer",$data);
	  // $this->db->insert('customer',$data);
		echo 'Success';
		}
	}
	
	
	public function Customers()
	{
		$data=array();
		
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $sobj = $this->session->userdata('AccountObject');
				 $data['title'] = 'myFLIGHTDATA Customers';
				 $data['breadcrumbs'] = [
            ['label' => 'Customers', 'url' => '']// Link for Scheduling
            
        ];
		
		
		/*   $this->load->view('MyAccount/header', $data);
		  $this->load->view('MyAccount/Customers', $data);
        $this->load->view('MyAccount/footer'); */
		 $this->load->view('NewUI/layout/header', $data);
        $this->load->view('NewUI/Customers/index', $data);
        $this->load->view('NewUI/layout/footer', $data);

    	}
	public function getCustomers_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $archive = $this->input->get('Archive');
       
        $customerList = $this->PilotModel->getCustomers($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $customerList = $this->PilotModel->getCustomers($sobj['custid2']);
        }
        echo json_encode(array("aaData"=>$customerList));
    }

	public function delCustomer($id)
	{
		  $this->CheckAccess();
        //Get aircraft info
     

        //Now we can delete
        $this->PilotModel->delCustomer($id);
        echo 'Success';
  
    }
	
	
	public function backup()
	{
		$data=array();
		
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $sobj = $this->session->userdata('AccountObject');
				 $data['title'] = 'myFLIGHTDATA Customers';
				 $data['breadcrumbs'] = [
            ['label' => 'Admin', 'url' => ''],// Link for Scheduling
            ['label' => 'Backup', 'url' => '']// Link for Scheduling
            
        ];
		
		
		  $this->load->view('MyAccount/header', $data);
		  $this->load->view('MyAccount/backup', $data);
        $this->load->view('MyAccount/footer');

    	}
	
	public	function convertToTimeFormat($data) {
    $cv = $data / 60;
    $minutes = str_pad((int)$cv, 2, '0', STR_PAD_LEFT);
    $seconds = str_pad((int)($data % 60), 2, '0', STR_PAD_LEFT);

    return $minutes . ':' . $seconds;
}
	
			
	public function prepareBkup()
	{	error_reporting(-1);
		ini_set('display_errors', 1);
		
		//if flights checked
		$this->CheckAccess();
		$sobj = $this->session->userdata('AccountObject');
		  
		// Array to store CSV file paths
			$csvFiles = [];


		$from = $this->input->post('from');
		$to = $this->input->post('to');

		if(isset($_POST['flight']))
		{
		
		$pilotlegs = $this->PilotLeg->getPilotLogBookHistory($sobj['custid'], '','', '', $from, $to, '','', 1);

		// Initialize the searchResults array with the header row
		$flightsArr = [['Date','Pilot', 'N-number', 'Type','From','To','Out Time','In Time','Total Time','Leg Type']];

		// Iterate over each result in $pilotlegs and populate the $searchResults array
		foreach ($pilotlegs as $row) 
		{
			
		$flightsArr[] = [
		$row->leg_out_time,      // Assuming 'ID' is a property in the result object
		$row->firstname.' '.$row->lastname,    // Assuming 'Name' is a property in the result object
		$row->aircrafttailnumber,    // Assuming 'Name' is a property in the result object
		$row->aircraft_type,   // Assuming 'Email' is a property in the result object
		$row->departure_airport,   // Assuming 'Email' is a property in the result object
		$row->arrival_airport,   // Assuming 'Email' is a property in the result object
		$row->leg_out_time,   // Assuming 'Email' is a property in the result object
		$row->leg_in_time,   // Assuming 'Email' is a property in the result object
		$row->new_calculated_time,   // Assuming 'Email' is a property in the result object
		$row->legtype,   // Assuming 'Email' is a property in the result object
		];
		
		}


			// Step 2: Save the results in a CSV file
			$csvFile = 'flights.csv';
			 $csvFiles[] = $csvFile;
			$csvHandle = fopen($csvFile, 'w');
			foreach ($flightsArr as $row) {
				fputcsv($csvHandle, $row);
			}
			fclose($csvHandle);
		}
		
		
		
		if(isset($_POST['dutytimes']))
		{
	
		//$rec = $this->PilotLeg->getCustomers($sobj['custid']);
		 $rec = $this->DutyTimeModel->getPDutyTimesByCustID($sobj['custid']);
		 // Initialize the searchResults array with the header row
		$flightsArr = [['Pilot Name','Duty Start Time','Duty End Time','Duty Time']];

		// Iterate over each result in $pilotlegs and populate the $searchResults array
		foreach ($rec as $row) 
		{


		$flightsArr[] = [
		$row->pilotname,      // Assuming 'ID' is a property in the result object
	
	  // Assuming 'Name' is a property in the result object
		$row->start_time,   // Assuming 'Email' is a property in the result object
		$row->end_time,   // Assuming 'Email' is a property in the result object
		$this->convertToTimeFormat($row->duty_time)
		];
		
		}


			// Step 2: Save the results in a CSV file
			$csvFile = 'duty.csv';
			$csvFiles[] = $csvFile;
			$csvHandle = fopen($csvFile, 'w');
			foreach ($flightsArr as $row) {
			fputcsv($csvHandle, $row);
			}
			fclose($csvHandle);
       
		}
		
		if(isset($_POST['customer']))
		{
		
		$rec = $this->PilotLeg->getCustomers($sobj['custid']);

		// Initialize the searchResults array with the header row
		$flightsArr = [['Company Name', 'Display Name', 'First Name', 'Work Phone', 'Address', 'City', 'Email']];
		// Iterate over each result in $pilotlegs and populate the $searchResults array
		foreach ($rec as $row) 
		{
			
		$flightsArr[] = [
		$row->company,      // Assuming 'ID' is a property in the result object
		// Assuming 'Name' is a property in the result object
		$row->display_name,    // Assuming 'Name' is a property in the result object
		$row->firstname,   // Assuming 'Email' is a property in the result object
		$row->phone,   // Assuming 'Email' is a property in the result object
		$row->address,   // Assuming 'Email' is a property in the result object
		$row->city,   // Assuming 'Email' is a property in the result object
		$row->email   // Assuming 'Email' is a property in the result object
		];
		
		}


    // Step 2: Save the results in a CSV file
    $csvFile = 'customer.csv';
	$csvFiles[] = $csvFile;
    $csvHandle = fopen($csvFile, 'w');
    foreach ($flightsArr as $row) {
        fputcsv($csvHandle, $row);
    }
    fclose($csvHandle);
		
	}
	
	
    // Step 3: Create a ZIP file with the CSV
    $zipFile = 'results.zip';
    $zip = new ZipArchive();
    if ($zip->open($zipFile, ZipArchive::CREATE | ZipArchive::OVERWRITE) === TRUE) {
       // $zip->addFile($csvFile, basename($csvFile));
	    foreach ($csvFiles as $file) {
            $zip->addFile($file, basename($file));
        }
		
        $zip->close();
    } else {
        die("Failed to create ZIP file.");
    }

    // Step 4: Force download of the ZIP file
    header('Content-Type: application/zip');
    header('Content-Disposition: attachment; filename="' . basename($zipFile) . '"');
    header('Content-Length: ' . filesize($zipFile));
    readfile($zipFile);


    // Clean up: Delete temporary files
   // unlink($csvFile);
    //unlink($zipFile);
	    // Clean up: Delete temporary CSV and ZIP files
    foreach ($csvFiles as $file) {
        unlink($file);
    }
    unlink($zipFile);
	

    exit();

    	}
		public function update_notshow()
			{
			//if flights checked
			$this->CheckAccess();
			$sobj = $this->session->userdata('AccountObject');


			$cmdtext = "Update clientinfo set is_new_user = 0 where custid =".$sobj['custid'];
			$this->db->query($cmdtext);
		
		}
		
public function getScheduleLegsJson($sfid)
{
    $legs = $this->FlightModel->getScheduleLegs(array("scheduleflightid" => $sfid));

    if (!empty($legs)) {
        echo json_encode($legs);
    } else {
        echo json_encode([]); // Return empty array if no data
    }
}
//// NEW KEBAB MENU functionality to resend email
	public function SendTripReminder($sfid)
{
    $this->CheckAccess();
    $sobj = $this->session->userdata('AccountObject');

    /* ===============================
       1. FETCH CORE FLIGHT DATA
    =============================== */
    $flight = $this->FlightModel->getScheduleFlightById($sfid);
    if (!$flight) {
        echo json_encode(["Check" => false, "Message" => "Flight not found"]);
        return;
    }

    /* ===============================
       2. FETCH RELATED DATA
    =============================== */
	//var_dump($flight->aircraftid); die;
    $legs        = $this->FlightModel->getScheduleLegs(array("scheduleflightid"=>$sfid));
    $passengers  = $this->FlightModel->getSchedulePassengers(array("scheduleflightid"=>$sfid));
    $cargo       = $this->FlightModel->getScheduleCargos(array("scheduleflightid"=>$sfid));
    $aircraft    = $this->AircraftModel->getByID($flight->aircraftid);
    $pilot       = $this->PilotModel->getByID($flight->captain);

    /* ===============================
       3. SEPARATE PASSENGERS
    =============================== */
    $leadPassenger = null;
    $otherPassengers = [];
    foreach ($passengers as $p) {
        if ($p->isleadpassenger) {
            $leadPassenger = $p;
        } else {
            $otherPassengers[] = $p;
        }
    }

    /* ===============================
       4. CALCULATE WEIGHTS
    =============================== */
    $pWeightTotal = 0;
    $bagWeightTotal = 0;

    foreach ($passengers as $p) {
        $pWeightTotal += (float)$p->weight;
        $bagWeightTotal += (float)$p->bagweight;
    }

    $cargoHtml = '';
    foreach ($cargo as $c) {
        $bagWeightTotal += (float)$c->weight;
        $cargoHtml .= "<p>Item: {$c->detail}<br>Weight: {$c->weight}</p>";
    }

/* ===============================
   PASSENGER DETAILS HTML
=============================== */

$passengerHtml = '';

// Lead passenger
if ($leadPassenger) {
    $passengerHtml .= "
        <p>
            <strong>Lead Passenger:</strong> {$leadPassenger->name}<br>
            Phone: {$leadPassenger->number}<br>
            Email: {$flight->emailto}<br>
            Weight: {$leadPassenger->weight}<br>
            Bag(s) weight: {$leadPassenger->bagweight}
        </p>
    ";
}

// Other passengers
$counter = 2;
foreach ($otherPassengers as $p) {
    $passengerHtml .= "
        <p>
            <strong>Passenger #{$counter}:</strong> {$p->name}<br>
            Email: {$p->email}<br>
            Weight: {$p->weight}<br>
            Bag(s) weight: {$p->bagweight}
        </p>
    ";
    $counter++;
}


    /* ===============================
       5. BUILD LEGS HTML
    =============================== */
    $legsHtml = '';
    $i = 1;
$legsHtml = '';
$legNumber = 1;

/* Base date from main flight */
$baseDate = date('Y-m-d', strtotime($flight->leavingat));

if (!empty($legs)) {
    foreach ($legs as $leg) {

        // Build full datetime
        $etdFull = $baseDate . ' ' . $leg->etd; // 2026-01-12 09:00
        $etaFull = $baseDate . ' ' . $leg->eta;

        // Handle next day landing
        if (!empty($leg->landed_next_day) && $leg->landed_next_day == 1) {
            $etaFull = date('Y-m-d', strtotime($baseDate . ' +1 day')) . ' ' . $leg->eta;
        }

        // Convert to timestamps
        $etdTs = strtotime($etdFull);
        $etaTs = strtotime($etaFull);

        // Format for email
        $departDate = date('m/d/Y', $etdTs);
        $departTime = date('h:i A', $etdTs);
        $arriveTime = date('h:i A', $etaTs);

        $from = strtoupper($leg->from_location);
        $to   = strtoupper($leg->to_location);

        $legsHtml .= "
            <p>
                <strong>LEG #{$legNumber}</strong><br>
                Flight departs <strong>{$from}</strong>
                on <strong>{$departDate}</strong>
                at <strong>{$departTime}</strong><br>
                Estimated to arrive at <strong>{$to}</strong>
                at approximately <strong>{$arriveTime}</strong>
            </p>
        ";

        $legNumber++;
    }
}
if (empty($legs)) {
    $depTs = strtotime($flight->leavingat);
    $arrTs = strtotime($flight->eta);

    $legsHtml = "
        <p>
            <strong>LEG #1</strong><br>
            Flight departs <strong>".strtoupper($flight->depart)."</strong>
            on <strong>".date('m/d/Y', $depTs)."</strong>
            at <strong>".date('h:i A', $depTs)."</strong><br>
            Estimated to arrive at <strong>".strtoupper($flight->destination)."</strong>
            at approximately <strong>".date('h:i A', $arrTs)."</strong>
        </p>
    ";
}
$cargoSection = '';

if (!empty($cargoHtml)) {
    $cargoSection = "
        <p><strong>CARGO INFORMATION</strong></p>
        {$cargoHtml}
    ";
}


    /* ===============================
       6. BUILD PILOT EMAIL
    =============================== */
    $pilotMsg = "
    <html>
    <body>
    <p>{$pilot->firstname}, this is a reminder for your upcoming trip.</p>

    <p><strong>ITINERARY</strong></p>
    {$legsHtml}

    <p><strong>AIRCRAFT</strong></p>
    <p>{$aircraft[0]->aircrafttailnumber}</p>

   <p><strong>PASSENGER INFORMATION</strong></p>
{$passengerHtml}

   
 {$cargoSection}
	 <p><strong>WEIGHT TOTALS</strong></p>
    <p>
        Passenger weight: {$pWeightTotal}<br>
        Bag & Cargo weight: {$bagWeightTotal}
    </p>
    </body>
    </html>";

    /* ===============================
       7. BUILD PASSENGER EMAIL
    =============================== */
    $passengerMsg = "
    <html>
    <body>
    <p>Dear {$leadPassenger->name},</p>

    <p>This is a reminder for your upcoming flight.</p>

    <p><strong>ITINERARY</strong></p>
    {$legsHtml}

    <p><strong>PILOT</strong></p>
    <p>{$pilot->name}<br>Email: {$pilot->email}</p>

    <p><strong>AIRCRAFT</strong></p>
    <p>{$aircraft->registration}</p>
    </body>
    </html>";

    /* ===============================
       8. SEND EMAILS
    =============================== */
    $subject = "Flight Reminder to " . strtoupper($flight->destination);

  /*   // Lead Passenger
    if (!empty($flight->emailto)) {
        $this->EmailModel->SendEmailInfo(
            "", $flight->emailto, "", "",
            $subject, $passengerMsg, "HTML", "Normal"
        );
    }
 */
    // Other Passengers
   /*  foreach ($otherPassengers as $p) {
        if (!empty($p->email)) {
            $this->EmailModel->SendEmailInfo(
                "", $p->email, "", "",
                $subject, $passengerMsg, "HTML", "Normal"
            );
        }
    } */

//var_dump($pilot->email);
    // Pilot
    if (!empty($pilot->email)) { //$pilot->email
        $this->EmailModel->SendEmailInfo(
            "", $pilot->email, "", "",
            $subject, $pilotMsg, "HTML", "Normal"
        );
    }
	ob_clean();  // clear any previous output
header('Content-Type: application/json');
    echo json_encode([
        "Check" => true,
        "Message" => "Reminder email sent successfully"
    ]);
	exit;
}


}
