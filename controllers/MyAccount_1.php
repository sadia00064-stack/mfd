<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MyAccount_1 extends CI_Controller {
    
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
        //CurrencyModel
    }
    
    public function Login()
    {
        $msg = "";
        if($this->input->post('username') != null)
        {
                     
            $uname = $this->input->post('username');
            $pword = $this->input->post('password');
            
            $user = $this->AuthenticationModel->LoginAccount($uname, $pword);
            if($user != null)
            {
                $this->load->library('session');
                $this->session->set_userdata("AccountAccess",TRUE);
                $atype = '';
                $user['pfirstname'] = ''; 
                $user['plastname'] = ''; 
                if($user['accounttype'] == '1')
                {
                    $atype = 'Operator';
                }
                else if ($user['accounttype'] == '2')
                {
                    $atype = 'Pilot';
                    //If pilot, get real customer id 
                    $p = $this->PilotModel->getPilotByClause(array("pilotid"=>$user['pilotid']));
                    $user['custid2'] = $user['custid']; 
                    $user['custid'] = $p->custid; 
                    //Set pilot real name (quite stupid)
                    $user['pfirstname'] = $p->firstname; 
                    $user['plastname'] = $p->lastname; 
                }
                else
                {
                    $atype = 'Operating Pilot';
                }
                $this->session->set_userdata("AccountObject",$user);
                $this->session->set_userdata("AccountType",$atype);
                redirect('MyAccount/myaccounthome');
            }
            else 
            {
                $msg = 'Invalid username or password'; 
            }
        }
        
        $data['status'] = $msg; 
        $this->load->view('MyAccount/Login', $data);
        
    }
    
    public function Index()
    {
        redirect('MyAccount/myaccounthome');
    }
    
    public function myaccounthome()
    {
        $data['home'] = '';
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
             if($pmoney != null)
             {
                if($pmoney->signupfeepaid != '1')
                {
                    $sub = DateTime::createFromFormat('Y-m-d H:i:s', $sobj['datecreated']);
                    $sub->modify('+2 Week');
                    //$ndate->format('Y-m-t');
                    $data['SubDate'] = $sub->format('Y-m-d');
                    
                }
             }
        }
        $this->load->view('MyAccount/myaccounthome', $data);
        $this->load->view('MyAccount/footer');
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
    
    public function getPilotQuals_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $quals = $this->PilotModel->getPilotQuals($sobj['custid']);
        if($sobj['accounttype']== 2)
        {
            $quals = $this->PilotModel->getPilotQuals($sobj['custid2']);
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
        $maintenance = $this->AircraftModel->GetAllAircraftRemindersByCustID2($sobj['custid'], 1);
        if($sobj['accounttype']== 2)
        {
            $maintenance = $this->AircraftModel->GetAllAircraftRemindersByCustID2($sobj['custid2'], 1);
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
        
        $pilots = $this->PilotLeg->getScheduledFlightName_Data($sobj['custid'], $pilot);
        $maint= $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($sobj['custid'], 1, '');
        
        $training = $this->PilotModel->getPilotRemindersByCustID($sobj['custid']);
        $events = array();
        
        if($lshed == 'true')
        {
            foreach($pilots as $p)
            {
                $sttime = explode(" ",$p->leg_out_time) ; 
                $Edtime = explode(" ",$p->leg_in_time) ; 
                $title = $p->firstname." ".$p->lastname." ".$p->departure_airport.
                    "->".$p->arrival_airport."\n".substr($sttime[1], 0,5)." -> ".substr($Edtime[1], 0,5)."\n".$p->noofpassengers.
                    " pax";
                $events[] = array("id"=>"p_".$p->id, "title"=> $title , "start"=>$sttime[0], 
                    "end"=>$Edtime[0], "color"=>"#3584ff", "allDay"=>"false");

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
                    $title = $m->aircrafttailnumber . " ".$m->type." -> ".$duration; 
                    $events[] = array("id"=>"m_".$m->id, "title"=> $title , "start"=>$sttime[0], 
                    "end"=>$Edtime[0], "color"=>"#e65252", "allDay"=>"false");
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

                    $title = $t->pilotname." -> ".$t->type; 
                    $events[] = array("id"=>"t_".$t->id, "title"=> $title , "start"=>$sttime[0], 
                    "end"=>$Edtime[0], "color"=>"black", "allDay"=>"false");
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
        $sobj = $this->session->userdata('AccountObject');
        $TripID = $this->input->get('TripID');
        $Schedule = $this->input->get('SFID');
        if($Schedule != '' && $Schedule != 'null')
        {
            $data['sfid']= $Schedule; 
            $data['Passengers'] = $this->getSchedulePassenger($Schedule);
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
        }
        
       
        $this->load->view('MyAccount/header');
        $this->load->view('MyAccount/AddTrip', $data);
        $this->load->view('MyAccount/footer');
    }
    
    private function getSchedulePassenger($sfid)
    {
        $pass = array();
        $passengers = $this->FlightModel->getSchedulePassengers(array("scheduleflightid"=>$sfid));
        foreach($passengers as $p)
        {
            $pass[] = array("PassengerName"=>$p->name, "PassengerWeight"=>$p->weight, "BagWeight"=>$p->bagweight, 
                "IsLead"=>$p->isleadpassenger, "Number"=>$p->number);
        }
        return $pass; 
    }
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
            $dleave = $this->input->post('dtLeaving');  //Leave
            $darrival = $this->input->post('dtArrival');  //Arrival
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
            
            //Dont check entry for return and schedule flight 
            if($isret == 'No' && $sc == 'No')
            {
                
                $check = $this->FlightModel->checkFlightEntry($dleave,$darrival, $capt);
            }
            else 
            {
                $check = array("Check"=>TRUE, "Message"=>"Success");
            }
            if($check['Check']==TRUE)
            {
                //Just update if scheduled is true 
                if($sc == 'Yes')
                {
                    $data = array("dtdate"=>$date, "aircraftid"=>$ac, "depart"=>$from, "destination"=>$dest,
                        "leavingat"=>$dleave, "leavingfrom"=>$from, "dropoffat"=>$dleave, "eta"=>$darrival,
                        "captain"=>$capt, "additionalcrew"=>$acrew, "captainphone"=>$cphone, "emailto"=>$pemail, 
                        "noofpassengers"=>$npass, "notes"=>$srequest, "isaccepted"=>true, "createddatetimeutc"=>gmdate('Y-m-d H:i:s'),
                        "preferedaircrafttype"=>4);
                    $this->FlightModel->UpdateScheduleFlight($data, $sfid);
                    $flightid = $sfid; 
                }
                else 
                {
                     $data = array("dtdate"=>$date, "aircraftid"=>$ac, "depart"=>$from, "destination"=>$dest,
                        "leavingat"=>$dleave, "leavingfrom"=>$from, "dropoffat"=>$dleave, "eta"=>$darrival,
                        "captain"=>$capt, "additionalcrew"=>$acrew, "captainphone"=>$cphone, "emailto"=>$pemail, 
                        "noofpassengers"=>$npass, "notes"=>$srequest, "isaccepted"=>true, "createddatetimeutc"=>gmdate('Y-m-d H:i:s'),
                        "preferedaircrafttype"=>4);

                    $flightid = $this->FlightModel->InsertScheduleFlight($data);
                }
               //Delete existing passengers (only useful for scheduled though)
               $this->FlightModel->deleteAllFligtPassenger($flightid);
                //Insert all lead passenger
                if(isset($pname) && $pname != null)
                {
                    $pdata = array("scheduleflightid"=>$flightid, "name"=>$pname, "number"=>$pnumber, 
                        "isleadpassenger"=>true, "datecreatedutc"=>gmdate('Y-m-d H:i:s'));

                    $this->FlightModel->InsertFlightPassenger($pdata);
                }

                //Iterate through all other passengers
                //$addPassengers
                $otherPassengers = json_decode($addPassengers, TRUE);
                foreach ($otherPassengers as $p)
                {
                    if($p['PassengerName'] != '')
                    {
                        $pdata = array("scheduleflightid"=>$flightid, "name"=>$p['PassengerName'], 
                        "isleadpassenger"=>false, "datecreatedutc"=>gmdate('Y-m-d H:i:s'),
                        "weight"=>$p['PassengerWeight'], "bagweight"=>$p['BagWeight']);
                        $this->FlightModel->InsertFlightPassenger($pdata);
                    }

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
                    "leg_out_time"=>$dleave,"leg_in_time"=>$darrival, "isschedule"=>1,
                    "scheduled_leg_off_time"=>date('1899-m-d H:i:s'),"scheduled_leg_on_time"=>date('1899-m-d H:i:s'),
                    "scheduled_leg_out_time"=>$dleave,"scheduled_leg_in_time"=>$darrival,
                    "calculated_time"=>$FlightTotalTime, "custid"=>$sobj['custid'],"night"=>0,
                    "scheduleflightid" => $flightid
                );
                
                //Update pilot leg if it's either return or schedule 
                if($isret == 'No' && $sc == 'No')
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
                
                //Send mail if required 
                if($tlead === true && $pemail !== '')
                {
                    $this->EmailModel->SendEmailInfo("", $pemail, "", "", "Flight Schedule Captain", sb.ToString, "HTMl", "Normal");
                }
                
                if($tcaptain === true && $capEmail !== '')
                {
                    $this->EmailModel->SendEmailInfo("", $capEmail, "", "", "Flight Schedule Captain", sb.ToString, "HTMl", "Normal");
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
               echo( json_encode($check));
            }
            
             
        }
        else 
        {
            $res = array("Check"=>FALSE, "Message"=>"No data sent");
            echo(json_encode($res));
        }
    }
    
    public function FlightScheduleLogBook()
    {
        $this->CheckAccess();
        $data['flightschedule'] = '';
        $sobj = $this->session->userdata('AccountObject');
        $this->load->view('MyAccount/header', $data);
        
        $data['PilotID'] = $this->input->get('pilotid');
        $data['Type'] = $this->input->get('type');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $data['PilotID'], '');
        if($sobj['accounttype']== 2)
        {
             $data['Pilots']= $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpCaptains',$sobj['pilotid'],'');
        }
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
        $this->load->view('MyAccount/FlightSchedule', $data);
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
    public function Pilots()
    {
        $data['pilots'] = '';
        $data['MedicalFrequency'] = $this->FlightModel->GetMedicalFrequecy();
        $this->CheckAccess();
        $this->load->view('MyAccount/header', $data);
        $message = $this->input->get('message');
        $data['message'] = '';
        if($message != null)
        {
           $data['message'] = $message;  
        }
        
        $this->load->view('MyAccount/Pilots', $data);
        $this->load->view('MyAccount/footer');
    }
    public function getPilots_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilots = $this->PilotModel->getOperatorPilots($sobj['custid'], 0, 'pilot_info.ids');
        if($sobj['accounttype']== 2)
        {
            $pilots = $this->PilotModel->getOperatorPilots($sobj['custid2'], 0, 'pilot_info.ids');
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
                "flighttimelimittype"=>$ftLType, "datecreated"=>$date, "pilotfile"=>$flname
                );
            
            $pid = $this->PilotModel->insertPilot($data);
            
            
//            echo $this->upload->display_errors();
            //Flight time limits 
            if($ftLType<3)
            {
                $this->PilotModel->InsertPredefinedFLimit($pid, $ftLType);
            }
            else 
            {
                //Custom limits 
                $climits = $this->input->post('CustomLimits');
                foreach($climits as $l)
                {
                    //$p['PassengerName']
                    $dt = array("pilot_id"=>$pid, "limit_type_id"=>3, "frequency_type"=>$l['FrequencyType'],
                        "frequency"=>$l['Frequency'], "limits"=>$l['Limit']);
                    $this->PilotModel->InsertFlightLimit($dt);
                }
            }
            
            
            //Medical 
            //$this->input->post('txTR2Months');
            $medFreqType = $this->input->post('rdFreqType');
            $medFreq = $this->input->post('medFrequecyType');
            $medDueDate = $this->input->post('dtMDuedate');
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
                    $medFreqType = 'Date';
                    $ndate = DateTime::createFromFormat('Y/m/d h:i A', $medDueDate);
                    $ndate->modify('+'.$medFreq.' Month');
                    $medDueDate = $ndate->format('Y-m-t');
                }
                $ftype = "";
                //PilotID
                $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>"Pilot Medical", "completed"=> $completed,
                    "due"=>$medDueDate, "alertdays"=>"30", "comment"=>$medComment, "lastupdated"=>$date,
                    "frequencytype"=>$medFreqType, "frequency"=>$medFreq, "itemtype"=>"Pilot Medical", 
                    "appliestoaircraft"=>"", "track"=>"");
                $this->PilotModel->InsertPilotReminder($mdata);
            }
            $res = array("Check"=>TRUE, "Message"=>"Pilot Created Successfully");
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
        $this->CheckAccess();$this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilot = $this->PilotModel->getPilotByClause(array("pilotid"=>$id));
        $flimit = $this->PilotModel->getPilotFlightTimeLimits($id);
        $data['Pilot'] = $pilot; 
        $data['FlightLimit'] = $flimit; 
        $data['MedicalFrequency'] = $this->FlightModel->GetMedicalFrequecy();
        $this->load->view('MyAccount/header');
        $this->load->view('MyAccount/Pilots/EditPilot', $data);
        $this->load->view('MyAccount/footer');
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
            
             //File 
            $flname = $ofile; 
            //Try uploading file 
            $config['upload_path']   = './assets/uploads'; 
            $config['allowed_types'] = '*'; 
            $this->load->library('upload', $config);

            if ($this->upload->do_upload('flPilot')) {
               $flname = $this->upload->data()["file_name"];
            }
            
            
            $data = array("firstname"=>$fname, "lastname"=>$lname,  
                "email"=>$email,  "totalhourspriortosignup"=>$THPTS, "totalhours12monthsprior"=>$TH12, 
                "totalhours6monthsprior"=>$TH6, "totalhours3monthsprior"=>$TH3, "totalrest2monthsprior"=>$TH2, 
                "flighttimelimittype"=>$ftLType, "pilotfile"=>$flname
                );
            
            $this->PilotModel->updatePilotInfo($data, $pid);
            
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
            $medDueDate = $this->input->post('dtMDuedate');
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
                    $medFreqType = 'Date';
                    $ndate = DateTime::createFromFormat('Y/m/d h:i A', $medDueDate);
                    $ndate->modify('+'.$medFreq.' Month');
                    $medDueDate = $ndate->format('Y-m-t');
                }
                $ftype = "";
                //PilotID
                $mdata = array("pilotid"=>$pid, "reportid"=>1, "type"=>"Pilot Medical", "completed"=> $completed,
                    "due"=>$medDueDate, "alertdays"=>"30", "comment"=>$medComment, "lastupdated"=>$date,
                    "frequencytype"=>$medFreqType, "frequency"=>$medFreq, "itemtype"=>"Pilot Medical", 
                    "appliestoaircraft"=>"", "track"=>"");
                $this->PilotModel->InsertPilotReminder($mdata);
            }
            $res = array("Check"=>TRUE, "Message"=>"Pilot Updated Successfully");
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
        $this->load->view('MyAccount/header', $data);
        $sobj = $this->session->userdata('AccountObject');
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        $this->load->view('MyAccount/flightduty', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function GetAllPilotLimits_req()
    {
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $pilots = $this->PilotModel->getPilotsByCustID($sobj['custid'], array("isarchived"=>0, "custid"=>$sobj['custid']));
        $AllLimits = array();
        if($sobj['accounttype'] == 1)
        {
            foreach($pilots as $p)
            {
                $limit = $this->PilotModel->CheckPilotFlightTimeLimits($p['pilotid']);
                foreach($limit as $l)
                {
                    $AllLimits[] = $l;  
                } 
            }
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
        $resp =  $this->load->view('MyAccount/FlightDuty/EditLimit',$data , TRUE);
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
            
            $data = array("frequency_type"=>$ftype, "frequency"=>$freq, "limits"=>$limit, "pilot_id"=>$pilot,
                "limit_type_id"=>3);
            $this->PilotModel->InsertFlightLimit($data);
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
        $sobj = $this->session->userdata('AccountObject');
        $this->load->view('MyAccount/header', $data);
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
        $this->load->view('MyAccount/pilottraining', $data);
        $this->load->view('MyAccount/footer');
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
        $dueDate = $this->input->post('dtDueDate');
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
        $this->load->view('MyAccount/header', $data);
        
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
        $this->load->view('MyAccount/PilotTraining/editpilottraining', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function SaveEditTraining()
    {
        $this->CheckAccess();
        $date = date('Y-m-d H:i:s');
        $type = $this->input->post('drpType');
        $fType = $this->input->post('drFreqType');
        $dueDate = $this->input->post('dtDueDate');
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
        $this->load->view('MyAccount/header', $data);
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', '', '');
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $sobj['pilotid'], '');
        }
        $data['CurrencyType'] = $this->CurrencyModel->getCurrencyType_Drp('drpType');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', '','');
        $this->load->view('MyAccount/pilotcurrency', $data);
        $this->load->view('MyAccount/footer');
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
        
        
        $aircraft = $this->input->post('drpAircraft');
        $alertFreq = $this->input->post('txBeforeAlert');
        $duedate = $this->input->post('dtDueDate');
        $comment = $this->input->post('txComment');
        $completed = $duedate; 
        $ncompleted = DateTime::createFromFormat('Y/m/d', $completed);
        if($currencyName == 'Custom')
        {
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
            $duedate = $ncompleted->format('Y-m-t');
        }
        else if($currencyName == '90 DAYS TO/LNG')
        {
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
                "appliestoaircraft"=>$aircraft, "track"=>"", "custid"=>$sobj['custid']);
            $this->PilotModel->InsertPilotReminder($mdata);        
        echo 'Success';
    }
    
    public function EditPilotCurrency($id)
    {
        $data['editcurrency'] = '';
        $this->CheckAccess();
        $sobj = $this->session->userdata('AccountObject');
        $this->load->view('MyAccount/header', $data);
        
        $currency = $this->PilotModel->getPilotReminderByID($id);
        
        if($currency == null)
        {
            redirect('MyAccount/PilotCurrency');
        }
        $data['Pilots'] = $this->PilotModel->getCaptainDrp_WithValue($sobj['custid'], 'drpPilot', $currency->pilotid,'' );
        $data['CurrencyType'] = $this->CurrencyModel->getCurrencyTypeEdit_Drp('drpType');
        $data['Aircrafts'] = $this->AircraftModel->getAircraftDrp_WithValue($sobj['custid'], 'drpAircraft', $currency->appliestoaircraft,'');
        $data['Currency'] = $currency;
        if($sobj['accounttype']== 2)
        {
            $data['Pilots'] = $this->PilotModel->getCaptainDrp2_WithValue($sobj['pilotid'], 'drpPilot', $currency->pilotid, '');
        }
        $this->load->view('MyAccount/PilotCurrency/editcurrency', $data);
        $this->load->view('MyAccount/footer');
    }
    
    public function SaveEditCurrency()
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
        
        
        $aircraft = $this->input->post('drpAircraft');
        $alertFreq = $this->input->post('txBeforeAlert');
        $duedate = $this->input->post('dtDueDate');
        $comment = $this->input->post('txComment');
        $completed = $duedate; 
        $ncompleted = DateTime::createFromFormat('Y/m/d', $completed);
        
        $id = $this->input->post('txID');

        if($currencyName === '90 DAYS TO/LNG')
        {
            $frequencyType = 'TO/LNG';
            $frequency = '3,3';
            $ncompleted->modify('+90 Day');
            $duedate = $ncompleted->format('Y-m-t');
        }
        else if($currencyName === 'NIGHT TO/LNG')
        {
            $frequencyType = 'TO/LNG';
            $frequency = '3,3';
            $ncompleted->modify('+90 Day');
            $duedate = $ncompleted->format('Y-m-d');
        }
        else if($currencyName === 'NVG OPS')
        {
            $currencyName = "NVG OPS 61.57(f)(2)";
            //In this case we need to calculate 2 Due Dates and need to make 2 DB entries
            //Add two months and insert to database 
            $ncompleted->modify('+4 Month');
            $duedate = $ncompleted->format('Y-m-d');
        }
//                if($currencyName === 'Custom')
        else
        {
//            $currencyName = $cname; 
            $cperiod = 0;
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
        //Now we can insert in peace 
        $mdata = array("pilotid"=>$pid,  "type"=>$currencyName, "completed"=> $completed,
                "due"=>$duedate, "alertdays"=>$alertFreq, "comment"=>$comment, "lastupdated"=>$date,
                "frequencytype"=>$frequencyType, "frequency"=>$frequency, "itemtype"=>"Pilot Currency", 
                "appliestoaircraft"=>$aircraft, "track"=>"", "custid"=>$sobj['custid']);
            $this->PilotModel->InsertPilotReminder($mdata);    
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
    
    public function Flight()
    {
        $this->CheckAccess();
        $data['logbook'] = '';
        $sobj = $this->session->userdata('AccountObject');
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
        if($pid == '' && $sobj['accounttype']== 2)
        {
             $pid= $sobj['pilotid'];
        }
        //$pilotlegs = $this->PilotLeg->getPilotLogBook($sobj['custid'], $pid, '', '', $from, $to, $aircraft,$type, 1);
        $pilotlegs = $this->PilotLeg->getPilotLogBook($sobj['custid'], $pid, '', '', $from, $to, $aircraft,$type, '');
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
    
    
    public function SaveEditLeg()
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
            $timeBeforeEdit = $this->input->post('txCalculated')/60;
            $id = $this->input->post('txID');
            $pilotid = $this->input->post('txPilot');
            $cpos = $this->input->post('drpCrewPosition');
            $check = $this->FlightModel->checkFlightEntry2($outTime , $inTime , $pilotid, $timeBeforeEdit); //outdate, indate, pid 
            if($check['Check'] == FALSE )
            {
                echo json_encode($check); 
                return; 
            }
            else 
            {
                
                //Save flight time
                $this->SaveFlightTime_Edit($airc,$depart, $arrival,$outTime,$offTime,
                        $onTime,$inTime,$ltype, $perf,
                        $night, $instr, $holds, $tracking, $itTime, $notes,  $pilotid, $cpos, $hobStart, $hobEnd, 
                        $sobj['custid'], $id);
                
            }        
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
                        $night, $instr, $holds, $tracking, $itTime, $notes,  $pilot,$cpos, $hobStart, $hobEnd, $custid, $id)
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
        
        if($Aircraft[0]->trackmaintenancetime === 'HOBBS meter')
        {
            $AircraftTime = calcHubbTime($hobStart, $hobEnd);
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
        
        
        $data = array("pilotid"=>$pilot, "aircraftid"=>$airc, "departure_airport"=>$depart, 
            "arrival_airport"=>$arrival, "legtype"=>$ltype, "crewposition"=>$cpos,
            "takeofflanding"=>$perf, "instrumentapproaches"=>$instr, 
            "holds"=>$holds, "tracking"=>$tracking, "notes"=>$notes, 
            "instrumenttimes"=>$itTime, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime, 
            "leg_out_time"=>$outTime, "leg_in_time"=>$inTime, "isschedule"=>0, "calculated_time"=>$FlightTotalTime, 
            "night"=>$night, "custid"=>$custid );
        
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
        
        $this->PilotLeg->update($data, $id);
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
