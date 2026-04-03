<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Cars
 *
 * @author CLASSIC
 */
class FlightModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
	
	
	
	public function getOneSchedule($custid, $pilotid) //last schedule added
	 {
	    $cmdtext='SELECT s.* from scheduleflight s
				join pilot_legs p ON s.id=p.scheduleflightid
				where
				p.custid='.$custid.'
				order by 
				p.id desc 
				LIMIT 1';
				
				
		$query = $this->db->query($cmdtext);
        		
		return $query->result();

	 
	 }
	public function getConflictedSchedule($custid, $pilotid) //overlapping time
	 {
	 
				$cmdtext= 'SELECT a.*,concat(p.firstname," ",p.lastname ) AS  pilotname ,pa.aircrafttailnumber as aircrafttailnumber from pilot_legs a 
					join pilot_info p  on( a . pilotid  =  p . pilotid )
					join pilot_aircraft pa on( a . aircraftid  =  pa . id)
					where a.isschedule=1 and a.leg_out_time > NOW() and p.custid='.$custid.' and exists 
					( select 1 from pilot_legs b 
					where 
					a.id != b.id 
					and a.leg_out_time!="0000-00-00 00:00:00" 
					and a.leg_in_time!="0000-00-00 00:00:00"
					and 
					(a.pilotid=b.pilotid or a.aircraftid=b.aircraftid)

					and ( a.leg_out_time between b.leg_out_time and b.leg_in_time 
					or a.leg_in_time between b.leg_out_time and b.leg_in_time 
					or b.leg_out_time between a.leg_out_time and a.leg_in_time ) 

					)';
		
		$query = $this->db->query($cmdtext);
        		
		return $query->result();

		
	}

    public function getScheduledFlights($custid, $pilotid)
    {
        if(isset($pilotid))
        {
            $query = $this->db->get_where("vw_scheduledflight", array("custid"=>$custid, "pilotid"=>$pilotid));
            return $query->result_array();
        }

        $query = $this->db->get_where("vw_scheduledflight", array("custid"=>$custid));
        return $query->result_array();
    }

    public function getScheduleFlightByID($id)
    {
        $query = $this->db->get_where("scheduleflight", array("id"=>$id));
        return $query->row();
    }

    public function getScheduleFlightsByClause($clause)
    {
        $query = $this->db->get_where("scheduleflight", $clause);
        return $query->result();
    }


    public function checkFlightEntryVerification($dleave , $darrival , $capt) //outdate, indate, pid
    {
        $untilDay = 0;
        $PilotFlightTimeLimitsIsOk  = TRUE;
        $MaintenceIsOk  = TRUE;

        // Currency: status = ok | overdue | na (exists + not overdue | exists + overdue | not exists)
        $pid = (int) $capt;
        $currExists = $this->db->where('pilotid', $pid)->where('itemtype', 'Pilot Currency')
            ->count_all_results('pilotreminders');
        $currOverdueSql = "SELECT pr.`type` FROM pilotreminders pr
            WHERE pr.pilotid = ? AND pr.itemtype = 'Pilot Currency'
            AND TIMESTAMPDIFF(DAY, NOW(), pr.due) <= 0
            AND pr.due = (SELECT MAX(pr2.due) FROM pilotreminders pr2
                WHERE pr2.pilotid = pr.pilotid AND pr2.`type` = pr.`type` AND pr2.itemtype = pr.itemtype)
            LIMIT 1";
        $currOverdue = $this->db->query($currOverdueSql, array($pid))->row();
        if ($currExists == 0) {
            $currencyStatus = 'na';
            $currencyInsight = '';
        } elseif ($currOverdue) {
            $currencyStatus = 'overdue';
            $currencyInsight = ($currOverdue->type ?? 'Currency') . ' past due';
        } else {
            $currencyStatus = 'ok';
            $currencyInsight = '';
        }

        // Training: only Pilot Qualifications (Pilot Medical is NOT checked — no such row on modal)
        $trainExists = $this->db->where('pilotid', $pid)->where('itemtype', 'Pilot Qualifications')
            ->count_all_results('pilotreminders');
        $trainOverdueSql = "SELECT pr.`type` FROM pilotreminders pr
            WHERE pr.pilotid = ? AND pr.itemtype = 'Pilot Qualifications'
            AND TIMESTAMPDIFF(DAY, NOW(), pr.due) <= 0
            AND pr.due = (SELECT MAX(pr2.due) FROM pilotreminders pr2
                WHERE pr2.pilotid = pr.pilotid AND pr2.`type` = pr.`type` AND pr2.itemtype = pr.itemtype)
            LIMIT 1";
        $trainOverdue = $this->db->query($trainOverdueSql, array($pid))->row();
        if ($trainExists == 0) {
            $trainingStatus = 'na';
            $trainingInsight = '';
        } elseif ($trainOverdue) {
            $trainingStatus = 'overdue';
            $trainingInsight = ($trainOverdue->type ?? 'Training') . ' past due';
        } else {
            $trainingStatus = 'ok';
            $trainingInsight = '';
        }

        // NEW: Check Part 135.267 pilot legality using PilotLegalityModel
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
        
        // Default crew mode: single pilot (1)
        // Can be enhanced later to detect from crew data
        $crewMode = 1;
        
        // Calculate expected flight time in minutes
        $flightDiff = $outDateTime->diff($inDateTime);
        $expectedFlightMinutes = ($flightDiff->days * 24 * 60) + ($flightDiff->h * 60) + $flightDiff->i;
        
        // Check pilot legality
        $legalityCheck = $this->PilotLegalityModel->checkPilotLegality(
            $capt, 
            $dutyStart->format('Y-m-d H:i:s'), 
            $dutyEnd->format('Y-m-d H:i:s'), 
            $crewMode,
            $expectedFlightMinutes
        );
        
        // LEGAL or WARN are both OK (WARN is just a warning, not a blocker)
        $PilotFlightTimeLimitsIsOk = ($legalityCheck['status'] === 'LEGAL' || $legalityCheck['status'] === 'WARN');

        $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$capt))->row();
        $pname = $pilot->firstname.' '.$pilot->lastname;
        $check = $PilotFlightTimeLimitsIsOk == TRUE? TRUE: FALSE;

        // Prepare legality details for display
        $legalityDetails = '';
        if (!$PilotFlightTimeLimitsIsOk && isset($legalityCheck['first_limiting_factor'])) {
            $firstLimiting = $legalityCheck['checks'][$legalityCheck['first_limiting_factor']];
            
            // Check if this is a schedule overlap (duty conflict)
            if (isset($firstLimiting['has_overlap']) && $firstLimiting['has_overlap']) {
                $overlapDuty = $firstLimiting['overlap_duty'];
                $legalityDetails = 'Schedule conflict: Pilot already has duty from ' 
                    . date('M d H:i', strtotime($overlapDuty['start'])) 
                    . ' to ' 
                    . date('H:i', strtotime($overlapDuty['end']));
            } else {
                // Regular limit violation
                $currentFormatted = $this->formatMinutesToHM($firstLimiting['current']);
                $limitFormatted = $this->formatMinutesToHM($firstLimiting['limit']);
                
                $legalityDetails = $firstLimiting['title'] . ': ' . $currentFormatted . ' / ' . $limitFormatted;
                
                // Add earliest legal time if available
                if (!empty($legalityCheck['earliest_legal_time'])) {
                    $legalityDetails .= ' (Legal at: ' . date('M d, H:i', strtotime($legalityCheck['earliest_legal_time'])) . ')';
                }
            }
        }

        return array(
            "Check" => $check,
            "Medical" => $trainingStatus,
            "MedicalInsight" => $trainingInsight,
            "Currency" => $currencyStatus,
            "CurrencyInsight" => $currencyInsight,
            'Pilot' => $pname,
            'PilotId' => $capt,
            'LegalityDetails' => $legalityDetails
        );
    }
    
    // Helper function to format minutes to HH:MM
    private function formatMinutesToHM($minutes) {
        $hours = floor($minutes / 60);
        $mins = $minutes % 60;
        return sprintf('%d:%02d', $hours, $mins);
    }

    public function checkFlightEntry($dleave , $darrival , $capt) //outdate, indate, pid
    {
        $untilDay = 0;
        $QualificationsCurrencyMedicalIsOk  = TRUE;
        $PilotFlightTimeLimitsIsOk  = TRUE;
        $MaintenceIsOk  = TRUE;

        //Check qualification
        $cmdtext = "select TIMESTAMPDIFF(DAy,now(), due) as untilDay from pilotreminders where TIMESTAMPDIFF(DAy,now(), due) <=0  And pilotid = " . $capt;
        $query = $this->db->query($cmdtext);
        if( $query->num_rows() > 0)
        {
            $QualificationsCurrencyMedicalIsOk = FALSE;
        }

        $ystart = date('Y-m-d',strtotime(date('Y-01-01')));
        $yend = date('Y-m-d',strtotime(date('Y-12-31')));
        $PilotFlightTimeLimitsIsOk = $this->CheckFlightTimeLimits($capt, $ystart, $yend, $darrival , $dleave);



        if($QualificationsCurrencyMedicalIsOk == FALSE && $PilotFlightTimeLimitsIsOk == TRUE)
        {
            //return array("Check"=>FALSE, "Message"=>'One or more of your Limits or Qualifications is past due, press OK to continue and save.');
			return array("Check"=>TRUE, "Message"=>'One or more of your Limits or Qualifications is past due, press OK to continue and save.');
        }

        if($PilotFlightTimeLimitsIsOk == FALSE && $QualificationsCurrencyMedicalIsOk == TRUE)
        {
          //  return array("Check"=>FALSE, "Message"=>'Pilot(s) Flight or duty time exceeded');
			return array("Check"=>TRUE, "Message"=>'Pilot(s) Flight or duty time exceeded');
        }


        if($QualificationsCurrencyMedicalIsOk == FALSE && $PilotFlightTimeLimitsIsOk == TRUE)
        {
            return array("Check"=>FALSE, "Message"=>'Pilot(s) Flight or duty time exceeded and One or more of your Limits or Qualifications is past due, press OK to continue and save.');
        }

        return array("Check"=>TRUE, "Message"=>"Success");

    }



	public function CheckFlightTimeLimitsHr($pid, $yearStart='', $yearEnd='', $inDate='', $outDate='')
    {

        $this->load->model('PilotModel');
        //Get pilot info
        $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$pid))->row();
        $presignuphours12Months = $presignuphours2Quarters = $presignuphours1Quarter = 0;
        $d1 = new DateTime($inDate);
        $d2 = new DateTime($outDate);
        $ddif = $d1->diff($d2);
        $PilotFlightTimeLimits = array();

        //'END Code to add PRESIGNUP VALUES

        $cmdtext = "select lt.limit_type_name, pftl.* from limittypes as lt, pilotflighttimelimits as pftl where lt.limit_type_id=pftl.limit_type_id and frequency_type='Hours' and  pilot_id=".$pid;
        $query = $this->db->query($cmdtext);
        $tlimit=$query->result();

		return $tlimit;

    }


	public function CheckFlightTimeLimits($pid, $yearStart, $yearEnd, $inDate, $outDate)
    {

        $this->load->model('PilotModel');
        //Get pilot info
        $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$pid))->row();
        $presignuphours12Months = $presignuphours2Quarters = $presignuphours1Quarter = 0;
        $d1 = new DateTime($inDate);
        $d2 = new DateTime($outDate);
        $ddif = $d1->diff($d2);
        $PilotFlightTimeLimits = array();

        if($pilot->totalrest2monthsprior != null)
        {
            $date = new DateTime($pilot->datecreated);
            $now = new DateTime();

            $ts = $date->diff($now);
            if($ts->days <= 365)
            {
                if($pilot->totalhours12monthsprior != null)
                {
                    $val=(float)$pilot->totalhours12monthsprior;
                    $presignuphours12Months =$val;// number_format($val, 2);
                }
            }

            if($ts->days <= (365/2))
            {
                if($pilot->totalhours6monthsprior != null)
                {

                    $presignuphours2Quarters = number_format($pilot->totalhours6monthsprior, 2);
                }
            }

            if($ts->days <= 90)
            {
                if($pilot->totalhours3monthsprior != null)
                {

                    $presignuphours1Quarter = number_format($pilot->totalhours3monthsprior, 2);
                }
            }
        }
        //'END Code to add PRESIGNUP VALUES

        $tlimit = $this->PilotModel->getPilotFlightTimeLimits($pid);

        $totalTime = $HrsLeft = $frequency = $limits = $frequencyType = '';
        foreach ($tlimit as $t )
        {
            $frequency = $t->frequency;
            $limits = $t->limits;
            $frequencyType = $t->frequency_type;
            $minutes = 0;

            If ($frequencyType == "Years" || $frequencyType == "Months" || $frequencyType == "Quarters")
            {
                $NoOfMonths = 1;

                If ($frequencyType == "Years")
                {
                    $NoOfMonths = 12;
                }
                elseif ($frequencyType == "Quarters") {

                    $NoOfMonths = 3;
                }

                $TotalMonths = $NoOfMonths * $frequency;

                $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs where (leg_off_time between '".
                        $yearStart."' and '".$yearEnd."' ) and pilotid=".$pid;

                $query = $this->db->query($cmdtext);

                $res = $query->row();

                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
                    $dhours = ($ddif->days * 24) + $ddif->h;
                    $totalTime =  ($res->EhTFtime/60) + $dhours;
                }

                If ($frequencyType == "Years")
                {
				//	var_dump($presignuphours12Months);
                    $totalTime = $totalTime + $presignuphours12Months;
                    $HrsLeft = ($limits - $totalTime);
                    $minutes = $HrsLeft * 60;
                }
                elseif ($frequencyType == "Quarters") {

                    If ($frequency = 1)
                    {
                        $totalTime = $totalTime + $presignuphours1Quarter;
                    }
                    elseif ($frequency = 2) {
                        $totalTime = $totalTime + $presignuphours2Quarters;
                    }
                    $HrsLeft = ($limits - $totalTime);
                    $minutes = $HrsLeft * 60;
                }
                else
                {
                    $HrsLeft = ($limits - $totalTime);
                    $minutes = $HrsLeft * 60;
                }
            }
            elseif ($frequencyType == "Days")
            {

                $frequency = $t->frequency;
                $limits = $t->limits;
                $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs "
                        . " where (leg_off_time between DATE_ADD( now(), INTERVAL -".$frequency." DAY) and now()) "
                        . " and pilotid = ".$pid;
                $query = $this->db->query($cmdtext);
                $res = $query->row();
                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
                    $totalTime = $res->EhTFtime / 60;
                }
                $HrsLeft = ($limits - $totalTime);
                $minutes = $HrsLeft * 60;
            }
            elseif($frequencyType == "Hours")
            {
                $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs where "
                        . " (leg_off_time   between '".$inDate."' and DATE_ADD( '".$outDate."', INTERVAL 1 DAY)  ) and pilotid= ".$pid;

                $query = $this->db->query($cmdtext);
                $res = $query->row();

                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
                    $totalTime = $res->EhTFtime / 60;
                }
                $HrsLeft = ($limits - $totalTime);
                $minutes = $HrsLeft * 60;
            }
            $HrsLeft = $HrsLeft == ""?0:$HrsLeft;
            $flimit = array("LimitType"=> ($limits . "/" . $frequency . " " . $frequencyType . " "),
                "HoursLeft"=> number_format($HrsLeft, 2));
            $PilotFlightTimeLimits[] = $flimit;
        }

        //Test limits
        foreach ($PilotFlightTimeLimits as $limit)
        {
            if($limit['HoursLeft'] < 0)
            {
                return FALSE;
            }
        }
        return TRUE;
    }


    public function checkFlightEntry2($dleave , $darrival , $capt, $timeBefore) //outdate, indate, pid, timebefore
    {
        $QualificationsCurrencyMedicalIsOk  = TRUE;
        $PilotFlightTimeLimitsIsOk  = TRUE;
        $MaintenceIsOk  = TRUE;

        //Check qualification
        $cmdtext = "select TIMESTAMPDIFF(DAy,now(), due) as untilDay from pilotreminders where TIMESTAMPDIFF(DAy,now(), due) <=0  And pilotid = " . $capt;
        $query = $this->db->query($cmdtext);
        if( $query->num_rows() > 0)
        {
            $QualificationsCurrencyMedicalIsOk = FALSE;
        }

        $PilotFlightTimeLimitsIsOk = $this->CheckFlightTimeLimits2($capt, $dleave, $darrival, $timeBefore );



        if($QualificationsCurrencyMedicalIsOk == FALSE && $PilotFlightTimeLimitsIsOk == TRUE)
        {
            return array("Check"=>FALSE, "Message"=>'One or more of your Limits or Qualifications is past due, press OK to continue and save.');
        }

        if($PilotFlightTimeLimitsIsOk == FALSE && $QualificationsCurrencyMedicalIsOk == TRUE)
        {
            return array("Check"=>FALSE, "Message"=>'Pilot(s) Flight or duty time exceeded');
        }


        if($QualificationsCurrencyMedicalIsOk == FALSE && $PilotFlightTimeLimitsIsOk == TRUE)
        {
            return array("Check"=>FALSE, "Message"=>'Pilot(s) Flight or duty time exceeded and One or more of your Limits or Qualifications is past due, press OK to continue and save.');
        }

        return array("Check"=>TRUE, "Message"=>"Success");

    }


    public function CheckFlightTimeLimits2($pid, $outDate, $inDate, $timeBefore )
    {

        $this->load->model('PilotModel');
        //Get pilot info
        $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$pid))->row();
        $presignuphours12Months = $presignuphours2Quarters = $presignuphours1Quarter = 0;
        $d1 = new DateTime($inDate);
        $d2 = new DateTime($outDate);
        $ddif = $d1->diff($d2);
        $newDuration= ($ddif->i)/60;
        $PilotFlightTimeLimits = array();

        if($pilot->totalrest2monthsprior != null)
        {
            $date = new DateTime($pilot->datecreated);
            $now = new DateTime();

            $ts = $date->diff($now);
            if($ts->days <= 365)
            {
                if($pilot->totalhours12monthsprior != null)
                {

                    $presignuphours12Months = number_format($pilot->totalhours12monthsprior, 2);
                }
            }

            if($ts->days <= (365/2))
            {
                if($pilot->totalhours6monthsprior != null)
                {

                    $presignuphours2Quarters = number_format($pilot->totalhours6monthsprior, 2);
                }
            }

            if($ts->days <= 90)
            {
                if($pilot->totalhours3monthsprior != null)
                {

                    $presignuphours1Quarter = number_format($pilot->totalhours3monthsprior, 2);
                }
            }
        }
        //'END Code to add PRESIGNUP VALUES

        $tlimit = $this->PilotModel->getPilotFlightTimeLimits($pid);

        $totalTime = $HrsLeft = $frequency = $limits = $frequencyType = '';
        foreach ($tlimit as $t )
        {
            $frequency = $t->frequency;
            $limits = $t->limits;
            $frequencyType = $t->frequency_type;
            $minutes = 0;

            If ($frequencyType == "Years" || $frequencyType == "Months" || $frequencyType == "Quarters")
            {
                $NoOfMonths = 1;

                If ($frequencyType == "Years")
                {
                    $NoOfMonths = 12;
                }
                elseif ($frequencyType == "Quarters") {

                    $NoOfMonths = 3;
                }

                $TotalMonths = $NoOfMonths * $frequency;

                $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs where (leg_out_time between ".
                        " DATE_ADD('".$outDate."', INTERVAL -".$TotalMonths." MONTH) AND '".$outDate."' ) and pilotid=".$pid;
                $query = $this->db->query($cmdtext);

                $res = $query->row();

                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
//                    $dhours = ($ddif->days * 24) + $ddif->h;
                    $totalTime =  ($res->EhTFtime/60);
                }
                $totalTime =  $totalTime - $timeBefore;
                If ($frequencyType == "Years")
                {
                    $totalTime = $totalTime + $presignuphours12Months + $newDuration;
                    $HrsLeft = ($limits - $totalTime) * 60;
//                    $minutes = $HrsLeft * 60;
                }
                elseif ($frequencyType == "Quarters") {

                    If ($frequency = 1)
                    {
                        $totalTime = $totalTime + $presignuphours1Quarter + $newDuration;
                    }
                    elseif ($frequency = 2) {
                        $totalTime = $totalTime + $presignuphours2Quarters + $newDuration;
                    }
                    $HrsLeft = ($limits - $totalTime)*60;
//                    $minutes = $HrsLeft * 60;
                }
                else
                {
                    $totalTime = $totalTime + $newDuration;
                    $HrsLeft = ($limits - $totalTime)*60;
//                    $minutes = $HrsLeft * 60;
                }
            }
            elseif ($frequencyType == "Days")
            {

                $frequency = $t->frequency;
                $limits = $t->limits;
                $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs "
                        . " where (leg_out_time between DATE_ADD( '".$outDate."', INTERVAL -".$frequency." DAY) "
                        . " and '".$outDate."')  and pilotid = ".$pid;
                $query = $this->db->query($cmdtext);
                $res = $query->row();
                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
                    $totalTime = ($res->EhTFtime / 60);
                }
                $totalTime = ($totalTime - $timeBefore) + $newDuration;
                $HrsLeft = ($limits - $totalTime)*60;
//                $minutes = $HrsLeft * 60;
            }
            elseif($frequencyType == "Hours")
            {
               $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs "
                        . " where (leg_out_time between DATE_ADD( '".$outDate."', INTERVAL -".$frequency." HOUR) "
                        . " and '".$outDate."')  and pilotid = ".$pid;

                $query = $this->db->query($cmdtext);
                $res = $query->row();

                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
                    $totalTime = $res->EhTFtime / 60;
                }

                $totalTime = ($totalTime - $timeBefore) + $newDuration;
                $HrsLeft = ($limits - $totalTime)*60;
//                $minutes = $HrsLeft * 60;
            }
            $HrsLeft = $HrsLeft == ""?0:$HrsLeft;
            $flimit = array("LimitType"=> ($limits . "/" . $frequency . " " . $frequencyType . " "),
                "HoursLeft"=> number_format($HrsLeft, 2));
            $PilotFlightTimeLimits[] = $flimit;
        }

        //Test limits
        foreach ($PilotFlightTimeLimits as $limit)
        {
            if($limit['HoursLeft'] < 0)
            {
                return FALSE;
            }
        }
        return TRUE;
    }

    public function InsertScheduleFlight($data)
    {
        $this->db->insert('scheduleflight',$data);
        return $this->db->insert_id();
    }


    public function  UpdateScheduleFlight($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("scheduleflight",$data);
    }

     function InsertFlightPassenger($data)
    {
        $this->db->insert('scheduleflightpassenger',$data);
    }
	
	     function InsertFlightCargo($data)
    {
        $this->db->insert('scheduleflightcargo',$data);
    }
	

    function deleteAllFligtPassenger ($id)
    {
        $cmdtext = "delete from scheduleflightpassenger where  scheduleflightid = ".$id;
        $this->db->query($cmdtext);
    }

	function deleteAllFligtCargo ($id)
    {
        $cmdtext = "delete from scheduleflightcargo where  scheduleflightid = ".$id;
        $this->db->query($cmdtext);
    }
		function deleteAllTriplegs ($id)
    {
        $cmdtext = "delete from schedule_trip_legs where  scheduleflightid = ".$id;
        $this->db->query($cmdtext);
    }
    public function getSchedulePassengers($clause)
    {
        $query = $this->db->get_where('scheduleflightpassenger',$clause);
        return $query->result();
    }
	 public function getScheduleCargos($clause)
    {
        $query = $this->db->get_where('scheduleflightcargo',$clause);
        return $query->result();
    }
	
	 public function getScheduleLegs($clause)
    {
        $query = $this->db->get_where('schedule_trip_legs',$clause);
        return $query->result();
    }
	
	
    public function getPassengerSuggestion($text, $custid = null)
    {
        $text = $this->db->escape_like_str($text);
        if ($custid) {
            $custid = (int) $custid;
            $cmdtext = "SELECT p.name,
                               MAX(p.weight)    AS weight,
                               MAX(p.bagweight) AS bagweight
                        FROM scheduleflightpassenger p
                        JOIN scheduleflight s ON s.id = p.scheduleflightid
                        WHERE p.name LIKE '$text%'
                          AND s.custid = $custid
                        GROUP BY p.name
                        ORDER BY p.name
                        LIMIT 20";
        } else {
            $cmdtext = "SELECT name,
                               MAX(weight)    AS weight,
                               MAX(bagweight) AS bagweight
                        FROM scheduleflightpassenger
                        WHERE name LIKE '$text%'
                        GROUP BY name
                        ORDER BY name
                        LIMIT 20";
        }
        return $this->db->query($cmdtext)->result();
    }

    public function generateFlightMessage($data)
    {
        $msg = "Aircraft: ".$data['ACName']." <br/><br/>".
                "Leeaving From: ".$data['leavingfrom']." <br/><br/>".
                "Destination: ".$data['destination']." <br/><br/>".
                "Leaving: ".$data['leavingat']." <br/><br/>".
                "Estimated Time Arrival: ".$data['eta']." <br/><br/>".
                "Captain : ".$data['captain']." <br/><br/>".
                "Additional Crew: ". $data['additionalcrew']." <br/><br/>".
                "Captain Phone: ".$data['captainphone']." <br/><br/>".
                "Lead Passenger: ".$data['LeadName']." <br/><br/>".
                "No Of Passengers: ".$data['noofpassengers']." <br/><br/><br/><br/>".
                "Special Requests: ".$data['notes'];


         return $msg;
    }

    public function GetFlightTimeLimitTypesDetails($TypeID)
    {
        $cmdtext = "select lt.limit_type_name,lt.limit_type_id,ltd.* from limittypes lt,limittypedetails ltd ".
                " where lt.limit_type_id=ltd.limit_type_id and lt.limit_type_id=".$TypeID;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }

    public function GetMedicalFrequecy()
    {
        $types = '<option value="1">Monthly</option>'.
                        '<option value="2">Every Two Months</option>'.
                        '<option value="3">Every Three Months</option>'.
                        '<option value="4">Every Four Months</option>'.
                        '<option value="5">Every Five Months</option>'.
                        '<option value="6">Every Six Months</option>'.
                        '<option value="7">Every Seven Months</option>'.
                        '<option value="8">Every Eight Months</option>'.
                        '<option value="9">Every Nine Months</option>'.
                        '<option value="10">Every Ten Months</option>'.
                        '<option value="11">Every Eleven Months</option>'.
                        '<option value="12">Annually</option>'.
                        '<option value="24">Every Two Years</option>'.
                        '<option value="36">Every Three Years</option>';
        return $types;
    }
    public function deleteFlightLimit($id)
    {
        $cmdtext = "Delete from pilotflighttimelimits Where id = ".$id;
        $this->db->query($cmdtext);
    }

    public function  UpdatePilotFlightLimit($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilotflighttimelimits",$data);
    }

    //The Function checks the availability of the said pilot and aircraft i.e. If there is an existing flight already scheduled
    public function CheckPilotAircraftAvailability($dleave,$darrival,$capt,$aircraft='', $isschedule = 0){

        $cmdtext="SELECT * FROM `pilot_legs` where (	pilotid=".$capt." and isschedule=".$isschedule.") and (('".$dleave.
        "' BETWEEN leg_out_time AND leg_in_time) OR ('".$darrival."' BETWEEN leg_out_time AND leg_in_time) OR (leg_out_time  BETWEEN '".$dleave.
        "' AND '".$darrival."') OR (leg_in_time BETWEEN '".$darrival."' AND '".$dleave."') ) ORDER BY `pilot_legs`.`id` DESC";

		
        $row1=$check = $this->db->query($cmdtext)->row();
        $pilot = isset($check) ? FALSE : TRUE;

        //Aircraft
        $cmdtext="SELECT * FROM `pilot_legs` where (	aircraftid=".$aircraft." and isschedule=".$isschedule.") and (('".$dleave.
        "' BETWEEN leg_out_time AND leg_in_time) OR ('".$darrival."' BETWEEN leg_out_time AND leg_in_time) OR (leg_out_time  BETWEEN '".$dleave.
        "' AND '".$darrival."') OR (leg_in_time BETWEEN '".$darrival."' AND '".$dleave."') ) ORDER BY `pilot_legs`.`id` DESC";

       $row2= $check = $this->db->query($cmdtext)->row();
        $aircraft = isset($check) ? FALSE : TRUE;

        return array('PilotAvailable'=> $pilot,'precord'=>$row1,'acrecord'=>$row2, 'AircraftAvailable' => $aircraft);
    }

public function getSchedules($dleave,$darrival,$capt,$aircraft='', $isschedule = 0)
{
	$d1=explode(' ',$dleave);
	$dleave1 =$dleave ;
   //$formattedDate = DateTime::createFromFormat('m/d/Y', $date)->format('Y-m-d');
	   $cmdtext="SELECT * FROM `pilot_legs` where (	pilotid=".$capt." and 	scheduleflightid!=NULL) and (('".$dleave.
        "' BETWEEN leg_out_time AND leg_in_time) OR ('".$darrival."' BETWEEN leg_out_time AND leg_in_time) OR (leg_out_time  BETWEEN '".$dleave.
        "' AND '".$darrival."') OR (leg_in_time BETWEEN '".$darrival."' AND '".$dleave."') ) ORDER BY `pilot_legs`.`id` DESC";

//echo $cmdtext;
//$cmdtext="SELECT * FROM `pilot_legs` where (	pilotid=".$capt." and 	scheduleflightid>0) and (DATE(leg_out_time)='".$d1[0]."' or DATE(leg_in_time)='".$d1[0]."' ) ORDER BY `pilot_legs`.`leg_out_time` DESC";

		$q=$this->db->query($cmdtext)->result();
		return $q;
		
}
    /*This function is called to verify Limits before creating a flight log.
    It checks for pilot's availability, medical anc currency
    Also checks if airline is available and some other checks, quite bulky to be honest */
    public function VerifyLimits($data){
        $this->load->model('GeneralModel');
        $airc = $data['drpAircraft'];
        $outTime = $this->GeneralModel->FixDateFormat($data['dtOutTime']);
        $inTime = $outTime;


        $notes = $data['txNotes'];
        $perf = $data['drpPerformed'];
        $perfNVG = $data['drpPerformedNVG'];
        $hobStart = $data['txStartMaint'];
        $hobEnd = $data['txEndMaint'];
        $ACCT = $data['txtACTT'];


        $mtype = $data['txMaintType'];
        $tcycle = $data['txTotalCycles'];

        //Get first leg

        $depart = $data['txFrom1'];
        $arrival = $data['txTo1'];
        $ltype = $data['drpLegType1'];
        $block = $data['txBlock1'];

        $craw = $data['txCurrencies'];
        $praw = $data['txPilotCPS'];
	$pilots =  $praw;
	if(!is_array($praw)){
		$pilots = json_decode($praw, TRUE);
	}
        
        //Update OutTime and In time with Time value
        $noutTime = $outTime.' '.$data['tmOut1'];
        $ninTime = $inTime.' '.$data['tmIn1'];
        $cnt = 0;
        $checks = array();

        //Note that there is a posibility of having more than one pilot
        foreach($pilots as $p)
        {
            $check = $this->checkFlightEntryVerification($noutTime , $ninTime , $p['pilot']);
                $checks [] = $check;

            ///check if already scheduled
            $avail=	 $this->CheckSlotFlightTime($airc,$depart, $arrival,$noutTime,$ninTime,$ltype, $perf,$perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,
            $data['custid'],$block, $data['chNDay1'], $tcycle);

            $checks [] = $avail;


            $noutTime1 = DateTime::createFromFormat('Y/m/d H:i', $noutTime);
            $ninTime1= DateTime::createFromFormat('Y/m/d H:i', $ninTime);
            $diff = $ninTime1->diff($noutTime1);
            $hours = $diff->h + ($diff->days * 24);

            //Check pilot's hour limit
            $hrlimit=$this->CheckFlightTimeLimitsHr($p['pilot']);
            if(!empty($hrlimit[0])){
                $HoursLimit=$hrlimit[0]->limits;

                if($hours>$HoursLimit)
                    $checks [0]["hourlimit"]=false;

                else
                    $checks [0]["hourlimit"]=true;
            }

            if(isset($data['txFrom2']) && $data['txFrom2'] !== '' && isset($data['txTo2']) && $data['txTo2']!== '' && isset($data['tmOut2']) && $data['tmOut2'] !== '' && isset($data['tmIn2']) && $data['tmIn2']!== ''){

                $noutTime1 = DateTime::createFromFormat('Y/m/d H:i', ($outTime.' '.$data['tmOut2']));
                $ninTime1= DateTime::createFromFormat('Y/m/d H:i', ($inTime.' '.$data['tmIn2']));
                $diff = $ninTime1->diff($noutTime1);
                $hours = $diff->h + ($diff->days * 24);

                if(!empty($hrlimit[0])){
                    $HoursLimit=$hrlimit[0]->limits;
                    if($hours>$HoursLimit)
                        $checks [0]["hourlimit"]=false;
                    else
                        $checks [0]["hourlimit"]=true;
                }
            }

        }

        // Maintenance (old system: aircraftreminders) — status: ok | overdue | na
        $this->load->model('AircraftModel');
        $maintOldReminders = $this->AircraftModel->GetAllAircraftRemindersByCustIDandairid($data['custid'], 1, $airc);
        $maintOldExists = !empty($maintOldReminders);
        $maintOldOk = $maintOldExists ? $this->AircraftModel->CheckMaintenanceLimit($data['custid'], $airc) : true;
        if (isset($checks[0])) {
            $checks[0]['MaintenanceOld'] = !$maintOldExists ? 'na' : ($maintOldOk ? 'ok' : 'overdue');
            $checks[0]['MaintenanceOldInsight'] = !$maintOldExists ? '' : ($maintOldOk ? '' : 'Aircraft maintenance overdue (old system)');
        }

        // Maintenance (new system: maintenance_inspections) — status: ok | overdue | na
        $this->load->model('MaintenanceModel');
        $maintNew = $this->MaintenanceModel->getTripCheckMaintenance($airc, $data['custid']);
        if (isset($checks[0])) {
            $checks[0]['MaintenanceNew'] = !$maintNew['exists'] ? 'na' : ($maintNew['ok'] ? 'ok' : 'overdue');
            $checks[0]['MaintenanceNewHasBlock'] = $maintNew['has_block'];
            $checks[0]['MaintenanceNewInsight'] = $maintNew['ok'] ? '' : ($maintNew['insight'] ?? '');
        }

        return $checks;

    }

  private function CheckSlotFlightTime($airc,$depart, $arrival,$outTime,$inTime,$ltype, $perf, $perfNVG, $notes,  $pobj, $hobStart, $hobEnd,$ACCT,$custid, $block, $nextDay, $tcycle ) {

        $this->load->model('AircraftModel');
        $this->load->model('LegTypeModel');
        $this->load->model('PilotLeg');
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
            }
        }
        else if ($Aircraft[0]->trackmaintenancetime == 'Off/On time'){
            $diff =  $nOnTime->diff($nOffTime);
            $AircraftTime = ($diff->d * 24*60) + ($diff->h * 60) + $diff->i;
        }
        else{
            if($FlightTotalTime>30){
                $nOffTime->modify('+15 Minute');
                $nOnTime->modify('-15 Minute');
            }
        }

        $legtype = $this->LegTypeModel->getByClause(array("id"=>$ltype))[0];

        $outTime = $noutTime->format('Y-m-d H:i:s');
        $inTime = $ninTime->format('Y-m-d H:i:s');
        $onTime = $nOnTime->format('Y-m-d H:i:s');
        $offTime = $nOffTime->format('Y-m-d H:i:s');

        //Check if record exist
        $clause = array("pilotid"=>$pobj['pilot'], "aircraftid"=>$airc,"holds"=>0, "leg_off_time"=>$offTime, "leg_on_time"=>$onTime,"leg_out_time"=>$outTime);

        $check = $this->PilotLeg->checkSlotAvailable($onTime,$outTime,$pobj['pilot'],$airc);

        if(isset($check))
        {
            return array( "available"=>false );
        }

        return array( "available"=>true);
    }




    //A lot of rubish was cleaned in this function. We might as well use it for the web
    public function SaveLegForAPI($data)
    {
        $this->load->model('GeneralModel');
        $this->load->model('CurrencyModel');
        $this->load->model('PilotModel');
        $this->load->model('AircraftModel');
        $airc = $data['aircraft'];
        $custid = $data['custid'];
        //In format MM/DD/YYYY
        $outTime = $this->GeneralModel->FixDateFormat($data['out_time']);
        $inTime = $outTime;

        $notes = $data['notes'];
        $perf = $data['performed'];
        $perfNVG = $data['performed_nvg'];
        $hobStart = $data['start_maint'];
        $hobEnd = $data['end_maint'];
        $ACCT = $data['actt'];


        $descripancy = $data['descripancy'];
        $retService = $data['ret_service'];
        $maintStatus = $data['maint_status'];
        $mtype = $data['maint_type'];
        $tcycle = $data['total_cycles'];


        //Array of objects
        $legs = $data['legs'];
	if(!is_array($data['legs'])){
		$legs = json_decode($data['legs'], TRUE);
	}
        $currencies = $data['currencies'];
	if(!is_array($data['currencies'])){
		$currencies = json_decode($data['currencies'], TRUE);
	}
        $pilots = $data['pilots'];
	if(!is_array($data['pilots'])){
		$pilots = json_decode($data['pilots'], TRUE);
	}

        if(sizeof($legs) == 0)
            return null;

        $cnt = 0;
        $insert_id=0;

        //Working under the assumption of having more than one pilot, although for now, we only have a single pilot
        foreach($pilots as $p){

            //What's the purpose of this? Be careful of updating aircraft though.......
            $_a["startmaintenence"]=$hobEnd;
            $this->AircraftModel->update($_a,$airc);

            //Iterete through all the legs
            $cnt = 0; //Don't know why only the first insert_id is later used
            foreach($legs as $leg){
                if($leg['from'] != '' && $leg['to'] != '' && $leg['type'] != '' ){

                    $is_id = $this->SaveFlightTime($airc, $leg['from'], $leg['to'],($outTime.' '.$leg['out']),($inTime.' '.$leg['in']),
                    $leg['type'], $perf, $perfNVG, $notes,  $p, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,
                    $custid,$leg['block'],$leg['next_day'], $tcycle );
                    if($cnt == 0)
                        $insert_id = $is_id;
                    $cnt++;
                }
            }
        }

        // Update new maintenance system once per aircraft (parallel to old, does not touch pilot_aircraft)
        $this->load->model('MaintenanceModel');
        $ref = !empty($legs[0]) ? ($legs[0]['from'] . '-' . $legs[0]['to']) : 'API';
        $this->MaintenanceModel->updateMaintenanceAfttFromFlight($airc, $custid, $hobEnd, $ref, $insert_id);

        //First update currency stuff
        //Now this is funny. Why is the insert_id being used the last pilot's first?

        if($insert_id == null){
            return array("Check"=>FALSE, "Message"=> "Records already exist");
        }
        foreach($currencies as $c)
        {
            $pid = $c['pilot'];
            $cname = $c['currency'];
            $freq = $c['number'];

            $_date=date('Y-m-d');
            $currencyDate = DateTime::createFromFormat('m/d/Y', $data['out_time']);
            $cDate= $currencyDate->format('Y-m-d');

            $cmdtext = "insert into  pilot_currency set  pilotid = ".$pid." , aircraftid = '".$airc."' ,  "
            . "  currency_name = '".$cname."', freq=".$freq.",custid=".$custid.",date='".$cDate."',legid=".$insert_id."";
            $query = $this->db->query($cmdtext);



            $date = date('Y-m-d H:i:s');
            if($cname=="90 DAYS TO/LNG")
            {
                // BUG FIX: Always use the same logic regardless of how many TO/LNG in current flight
                // We need to find the 3rd most recent flight across all flights in last 90 days
                // BUG FIX: Count total TO/LNG for pilot across ALL aircraft of same category/class (not just one specific aircraft)
                    // For now, we remove aircraftid filter - TODO: filter by aircraft category/class instead
                    $cmdtext = "SELECT id, currency_name,date,sum(freq) as total FROM `pilot_currency`  where currency_name='90 DAYS TO/LNG' and
                    custid=".$custid." and  pilotid = ".$pid." and date BETWEEN (CURDATE() - INTERVAL 90 DAY) AND CURDATE()";
                    $query = $this->db->query($cmdtext);
                    $result = $query->result();
                    if(!empty($result) && isset($result[0]) && $result[0]->total>=3)
                    {
                        // BUG FIX: Get the 3rd most recent flight (oldest of the 3 most recent)
                        // This is the "anchor date" - currency expires 90 days after this flight
                        // ORDER BY DESC (newest first), then OFFSET 2 to get the 3rd item (index 2)
                        $cmdtext1 = "SELECT date FROM `pilot_currency` 
                                     WHERE currency_name='90 DAYS TO/LNG' 
                                     AND custid=".$custid." 
                                     AND pilotid = ".$pid." 
                                     AND date BETWEEN (CURDATE() - INTERVAL 90 DAY) AND CURDATE() 
                                     ORDER BY date DESC 
                                     LIMIT 1 OFFSET 2";
                        $query1 = $this->db->query($cmdtext1);
                        $result1 = $query1->result();

                        if(!empty($result1) && isset($result1[0])){

                            $nduedate1 = DateTime::createFromFormat('Y-m-d', $result1[0]->date);

                            $nduedate2= $nduedate1->format('Y-m-d H:i:s');
                            $nduedate3 = DateTime::createFromFormat('Y-m-d H:i:s', $nduedate2);
                            //There are some case when frequency is in this format 3,3
                            //Let's parse frequency here

                            $nduedate = $this->calcDueDate($nduedate3, 90,"Days");
                            $duedate = $nduedate->format('Y-m-d');

                            //"completed"=>$nduedate3
                            $data = array("due"=>$duedate, "lastupdated"=>$date,"completed"=>$nduedate2);

                            $CurrencyId=$this->CurrencyModel->getPilotCurrencyIdForAPI($type='90 DAYS TO/LNG',$pid,$custid);

                            if($CurrencyId>0)
                            $this->PilotModel->UpdatePilotReminder($data, $CurrencyId);

                        }
                    }
            }


            $curs = $this->CurrencyModel->getCustomCurrencyForFlight($pid, $cname,'');

            foreach($curs as $cu)
            {

                $cmdtext = "SELECT id, currency_name,date,sum(freq) as total FROM `pilot_currency`  where currency_name='".$cname."' and
                custid=".$custid." and  pilotid = ".$pid." and aircraftid = '".$airc."'";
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
            }

        }


        $res = array("Check"=>TRUE, "Message"=> "Records inserted successfully");

        return $res;
    }


    private function SaveFlightTime($airc,$depart, $arrival,$outTime,$inTime,$ltype, $perf,$perfNVG, $notes,  $pobj, $hobStart, $hobEnd,$ACCT,$descripancy,$retService,$maintStatus,$custid, $block, $nextDay, $tcycle ){

        $this->load->model('AircraftModel');
        $this->load->model('LegTypeModel');
        $this->load->model('PilotLeg');
        $this->load->model('DutyTimeModel');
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
            // return 'Record already exist';
            return null;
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
        "blockd"=>$block, "totalcycles"=>$tcycle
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
        return $insert_id;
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

/****
flightlog draft 
************/

    public function save_draft($user_id, $original_log_id, $form_data) {
        // Check if draft already exists for this log/user
        $existing = $this->db->where('user_id', $user_id)
                            ->where('original_log_id', $original_log_id)
                            ->get('flight_log_drafts')
                            ->row();
        
        if ($existing) {
            // Update existing draft
            return $this->db->where('id', $existing->id)
                          ->update('flight_log_drafts', [
                              'form_data' => $form_data,
                              'updated_at' => date('Y-m-d H:i:s')
                          ]);
        } else {
            // Create new draft
            return $this->db->insert('flight_log_drafts', [
                'user_id' => $user_id,
                'original_log_id' => $original_log_id,
                'form_data' => $form_data
            ]);
        }
    }
    
    public function get_draft($user_id, $original_log_id) {
        return $this->db      ->where('original_log_id', $original_log_id)
                       ->get('flight_log_drafts')
                       ->row();
    }
    
}
