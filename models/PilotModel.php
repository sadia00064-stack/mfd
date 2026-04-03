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
class PilotModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    /**
     * Get pilotids to exclude from dropdowns: pilots whose clientinfo (login) has active=0.
     * When user is deactivated, they must not appear in any dropdowns.
     *
     * @param int $custid Operator ID (pilot_info.custid)
     * @return array pilotids to exclude
     */
    private function _getExcludedPilotidsByInactiveClient($custid) {
        if ($custid <= 0 || !$this->db->table_exists('clientinfo')) {
            return [];
        }
        $custid = (int) $custid;
        $rows = $this->db->select('c.pilotid')
            ->from('clientinfo c')
            ->join('pilot_info p', 'p.pilotid = c.pilotid')
            ->where('c.active', 0)
            ->where('p.custid', $custid)
            ->get()->result_array();
        return array_filter(array_column($rows, 'pilotid'));
    }
  public function getByID($id)
    {
        $query = $this->db->get_where("clientinfo", array("pilotid"=>$id));
        return $query->row();
    }
    public function getPilotsByCustID($custid, $clause)
    {
        $query = $this->db->get_where("pilot_info", $clause);
        return $query->result_array();
    }

    public function getPilotByClause($clause)
    {
        $query = $this->db->get_where("pilot_info", $clause);
        return $query->row();
    }

    public function getOPIDOfPilot($pid)
    {
        $operator  = $this->getPilotByClause(array("pilotid"=>$pid));
        $opid = 0;
        if($operator != null)
        {
            $opid = $operator->custid;
        }
        return $opid;
    }

    public function getOperatorPilots($custid, $archive, $order)
    {
        $showFilter = $this->db->field_exists('show_in_pilot_list', 'pilot_info')
            ? ' AND COALESCE(pilot_info.show_in_pilot_list, 1) = 1' : '';
        $cmdtext = "select (case when IFNull(clientinfo.pilotid,0) = 0 then 0 else 1 end) as signedup, ".
                " pilot_info.*, (case when IFNull(pilot_info.isarchived,0) = 0 then 'Archive' else 'UnArchive' ".
                " End) as ArchivedStatus from pilot_info left outer join clientinfo on pilot_info.pilotid = ".
                " clientinfo.pilotid  where  pilot_info.custid =  ".$custid.$showFilter.
                " order by ".$order;
        $query = $this->db->query($cmdtext);
        return $query->result_array();
    }

    public function getOperatorPilots2($custid, $archive, $order, $active)
    {

        if($active != '' )
        {
            $active = " And pilot_info.active = ".$active;
        }
        if($archive != '' )
        {
            $archive = " And pilot_info.isarchived = ".$archive;
        }
        $showFilter = $this->db->field_exists('show_in_pilot_list', 'pilot_info')
            ? ' AND COALESCE(pilot_info.show_in_pilot_list, 1) = 1' : '';
        $cmdtext = "select (case when IFNull(clientinfo.pilotid,0) = 0 then 0 else 1 end) as signedup, r.due,".
                " pilot_info.*, clientinfo.username, clientinfo.custid as user_custid, (case when IFNull(pilot_info.isarchived,0) = 0 then 'Archive' else 'UnArchive' ".
                " End) as ArchivedStatus from pilot_info LEFT JOIN pilotreminders r ON  r.pilotid = pilot_info.pilotid  and r.itemtype='Pilot Medical' ".
				"left outer join clientinfo on pilot_info.pilotid = ".
                " clientinfo.pilotid  where  pilot_info.custid =  ".$custid.$active.$archive.$showFilter.
                " group by  pilot_info.pilotid order by ".$order;

				//echo $cmdtext;
        $query = $this->db->query($cmdtext);
        return $query->result_array();
    }

   /*  public function CheckPilotFlightTimeLimits($pid)
    {

        //Get pilot info
        $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$pid))->row();
        $presignuphours12Months = $presignuphours2Quarters = $presignuphours1Quarter = 0;
        $PilotFlightTimeLimits = array();

        $pilotname = $pilot->firstname . " " . $pilot->lastname;
        if($pilot->totalrest2monthsprior != null)
        {
            $date = new DateTime($pilot->datecreated);
            $now = new DateTime();

            $ts = $date->diff($now);
            if($ts->days <= 365)
            {
                if($pilot->totalhours12monthsprior != null)
                {

                  //  $presignuphours12Months = number_format($pilot->totalhours12monthsprior, 1);
					$presignuphours12Months = $pilot->totalhours12monthsprior;
                }
            }

            if($ts->days <= (365/2))
            {
                if($pilot->totalhours6monthsprior != null)
                {

                    $presignuphours2Quarters = number_format($pilot->totalhours6monthsprior, 1);
                }
            }

            if($ts->days <= 90)
            {
                if($pilot->totalhours3monthsprior != null)
                {

                    $presignuphours1Quarter = number_format($pilot->totalhours3monthsprior, 1);
                }
            }
        }
        //'END Code to add PRESIGNUP VALUES

        $tlimit = $this->getPilotFlightTimeLimits($pid);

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

                $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs where (leg_off_time between ".
                        " DATE_ADD(now(), INTERVAL -".$TotalMonths." MONTH) and now() ) and pilotid=".$pid;
                $query = $this->db->query($cmdtext);


                $res = $query->row();


                if($res->EhTFtime == null)
                {
                    $totalTime = 0;
                }
                else
                {
                    $totalTime =  ($res->EhTFtime/60);
                }

                If ($frequencyType == "Years")
                {
				//echo $totalTime;
				//echo $presignuphours12Months;
                    $totalTime = $totalTime + $presignuphours12Months;

                    $HrsLeft = ($limits - $totalTime);
                    $minutes = $HrsLeft * 60;

                }
                elseif ($frequencyType == "Quarters") {

                    If ($frequency == 1)
                    {
                        $totalTime == $totalTime + $presignuphours1Quarter;
                    }
                    elseif ($frequency == 2) {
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
                $cmdtext = "SELECT IFNull(SUM(pilot_legs.calculated_time),0) AS EhTFtime FROM pilot_legs "
                        . " where (leg_off_time between DATE_ADD( now(), INTERVAL -".$frequency." DAY) and now()) "
                        . " and pilotid = ".$pid;

                $query = $this->db->query($cmdtext);
                $res = $query->row();
                if($res->EhTFtime === -1)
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
                        . " (leg_off_time   between DATE_ADD( now(), INTERVAL -".$frequency." Hour)  and now() ) ".
                        " and pilotid= ".$pid;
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
            $flimit = array( "PilotName"=>$pilotname, "LimitType"=> ($limits . "/" . $frequency . " " .
                    $frequencyType . " "),"HoursFlown"=> number_format((double)($totalTime), 1) ,
                "HoursLeft"=> number_format((double)$HrsLeft, 1), "id"=>$t->id);
            $PilotFlightTimeLimits[] = $flimit;
        }

        return $PilotFlightTimeLimits;
    }
 */
/*******

Proper Q1/Q2/Q3/Q4 detection
 Correct SQL for calendar quarter
 Minutes → HH:MM handling

**********/
   public function CheckPilotFlightTimeLimits($pid)
{
    // Get pilot info
    $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$pid))->row();

    $PilotFlightTimeLimits = array();
    $pilotname = $pilot->firstname . " " . $pilot->lastname;

    // Helper for HH:MM
    $formatHM = function($minutes){
        if(!$minutes || $minutes <= 0) return "0:00";
        $h = floor($minutes / 60);
        $m = $minutes % 60;
        return sprintf("%d:%02d",$h,$m);
    };

    // Get assigned limits
    $tlimit = $this->getPilotFlightTimeLimits($pid);

    foreach ($tlimit as $t)
    {
        $frequency     = $t->frequency;
        $limitsHours   = $t->limits;
        $frequencyType = $t->frequency_type;

        $totalMinutes = 0;

        /* =========================
           YEARS (Calendar Year)
        ========================= */
        if($frequencyType == "Years")
        {
            $cmdtext = "
                SELECT SUM(calculated_time) AS EhTFtime
                FROM pilot_legs
                WHERE leg_off_time >= CONCAT(YEAR(CURDATE()),'-01-01')
                AND pilotid = ".$pid;
        }

        /* =========================
           MONTHS (Calendar Month)
        ========================= */
        elseif($frequencyType == "Months")
        {
            $cmdtext = "
                SELECT SUM(calculated_time) AS EhTFtime
                FROM pilot_legs
                WHERE YEAR(leg_off_time)=YEAR(CURDATE())
                AND MONTH(leg_off_time)=MONTH(CURDATE())
                AND pilotid = ".$pid;
        }

        /* =========================
           QUARTERS (Calendar)
        ========================= */
        elseif($frequencyType == "Quarters")
        {
            // Calendar quarter: N consecutive quarters ending in current quarter
            $now = new DateTime('now');
            $year = (int)$now->format('Y');
            $month = (int)$now->format('n');

            $currentQuarter = (int)floor(($month - 1) / 3) + 1;
            $startMonth = (($currentQuarter - 1) * 3) + 1;

            $currentQuarterStart = new DateTime(sprintf('%04d-%02d-01 00:00:00', $year, $startMonth));
            $start = clone $currentQuarterStart;
            $start->modify('-' . (($frequency - 1) * 3) . ' months');

            $end = clone $currentQuarterStart;
            $end->modify('+3 months');

            $cmdtext = "
                SELECT SUM(calculated_time) AS EhTFtime
                FROM pilot_legs
                WHERE leg_off_time >= '" . $start->format('Y-m-d H:i:s') . "'
                AND leg_off_time < '" . $end->format('Y-m-d H:i:s') . "'
                AND pilotid = ".$pid;
        }

        /* =========================
           DAYS (Rolling)
        ========================= */
        elseif($frequencyType == "Days")
        {
            $cmdtext = "
                SELECT SUM(calculated_time) AS EhTFtime
                FROM pilot_legs
                WHERE leg_off_time >= DATE_SUB(NOW(), INTERVAL ".$frequency." DAY)
                AND pilotid = ".$pid;
        }

        /* =========================
           HOURS (Rolling)
        ========================= */
        elseif($frequencyType == "Hours")
        {
            $cmdtext = "
                SELECT SUM(calculated_time) AS EhTFtime
                FROM pilot_legs
                WHERE leg_off_time >= DATE_SUB(NOW(), INTERVAL ".$frequency." HOUR)
                AND pilotid = ".$pid;
        }

        $query = $this->db->query($cmdtext);
        $row = $query->row();

        $totalMinutes = ($row && $row->EhTFtime) ? $row->EhTFtime : 0;

        $limitMinutes = $limitsHours * 60;
        $remainingMinutes = $limitMinutes - $totalMinutes;

        $flimit = array(
            "PilotName"   => $pilotname,
            "LimitType"   => $limitsHours."/".$frequency." ".$frequencyType,
            "HoursFlown" => $formatHM($totalMinutes),
            "HoursLeft"  => $formatHM($remainingMinutes),
            "id"         => $t->id
        );

        $PilotFlightTimeLimits[] = $flimit;
    }

    return $PilotFlightTimeLimits;
}

    public function getPilotReminder($pid, $type)
    {
        $cmdtext = "select pilotreminders.*,pilot_info.ids, Concat(pilot_info.firstname,' ', pilot_info.lastname) ".
                " as pilotname,TIMESTAMPDIFF(Day,now(),pilotreminders.due) as daystildue FROM pilotreminders  ".
                " inner join pilot_info on pilotreminders.pilotid = pilot_info.pilotid WHERE ".
                " (pilotreminders.pilotid = ".$pid.") and (UPPER(itemtype)=UPPER('".$type."')) ".
                " order by pilotreminders.due";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }

    public function getPilotRemindersByCustID($custid)
    {
        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  where pilotreminders.itemtype in ('Pilot Qualifications', 'Pilot Currency') and   clientinfo.custid=".$custid;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getPilotRemindersByClauses($custid, $pilotid, $type)
    {

        if($custid != '')
        {
            $custid = " where clientinfo.custid=".$custid." ";
        }
        else
        {
            $custid = " where 1 = 1 ";
        }

        if($pilotid != '')
        {
            $pilotid = " and pilotreminders.pilotid=".$pilotid." ";
        }

        if($type != '')
        {
            $type = " and pilotreminders.itemtype='".$type."' ";
        }
        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  ".$custid.$pilotid.$type;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }

//
public function getPilotRecordCurrency($custid = null, $pilotid = null, $type = null)
{
	error_reporting(-1);
		ini_set('display_errors', 1);
	$this->db->select('
    pilot_currency.*,
    pilot_info.ids,
    CONCAT(pilot_info.firstname, " ", pilot_info.lastname) AS pilotname
', false);

$this->db->from('pilot_currency');

$this->db->join(
    'pilot_info',
    'pilot_currency.pilotid = pilot_info.pilotid',
    'inner'
);

if (!empty($type)) {
    $this->db->where(
        "EXISTS (
            SELECT 1
            FROM pilotreminders pr
            WHERE pr.pilotid = pilot_currency.pilotid
              AND pr.custid = pilot_currency.custid
              AND pr.itemtype = " . $this->db->escape($type) . "
        )",
        null,
        false
    );
}


   
/*****
   $this->db->select('pilot_currency.*, pilot_info.ids, CONCAT(pilot_info.firstname, " ", pilot_info.lastname) AS pilotname', false);
    $this->db->from('pilot_currency');
    $this->db->join('pilot_info', 'pilot_currency.pilotid = pilot_info.pilotid', 'inner');

    // JOIN pilotreminders only if $type is supplied
    if (!empty($type)) {
        // change join keys if your schema is different
        $this->db->join('pilotreminders', 'pilotreminders.pilotid = pilot_currency.pilotid AND pilotreminders.custid = pilot_currency.custid', 'left');
        $this->db->where('pilotreminders.itemtype', $type);
        // If this creates duplicates due to multiple reminders, consider:
        // $this->db->group_by('pilot_currency.id'); // or the correct PK of pilot_currency
    }
***/
    // custid filter
    if ($custid !== '' && $custid !== null) {
        $this->db->where('pilot_currency.custid', (int)$custid);
    }

    // pilot filter: skip when "all", 0, or -1
    $pilotAsString = strtolower((string)$pilotid);
    if ($pilotid !== '' && $pilotid !== null && $pilotAsString !== 'all' && (int)$pilotid > 0) {
        $this->db->where('pilot_currency.pilotid', (int)$pilotid);
    }

    $query = $this->db->get();
    return $query->result();
}


    public function getPilotRecordCurrency_pilot($custid, $pilotid, $type)
    {

        if($custid != '')
        {
            $custid = " where pilot_currency.custid=".$custid." ";
        }
        else
        {
            $custid = " where 1 = 1 ";
        }

        if($pilotid != '')
        {
            $pilotid = " and pilot_currency.pilotid=".$pilotid." ";
        }

        if($type != '')
        {
            $type = " and pilotreminders.itemtype='".$type."' ";
        }
        $cmdtext = "SELECT  pilot_currency.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname ".
               " FROM pilot_currency ".
                " INNER JOIN pilot_info ON pilot_currency.pilotid = pilot_info.pilotid  ".
                " ".$custid.$pilotid;

        $query = $this->db->query($cmdtext);
        return $query->result();
    }



    public function getPilotRemindersForDashBoard($custid, $pilotid, $type)
    {

        if($custid != '')
        {
            $custid = " where clientinfo.custid=".$custid." ";
        }
        else
        {
            $custid = " where 1 = 1 ";
        }

        if($pilotid != '')
        {
            $pilotid = " and pilotreminders.pilotid=".$pilotid." ";
        }

        if($type != '')
        {
            $type = " and pilotreminders.itemtype='".$type."' ";
        }

        //15 Days till due and OverDues

        $tdue = ' and ( (TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) BETWEEN 1 AND 15 )  '.
                '  OR TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due))  <= 0 ) ';
        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  ".$custid.$pilotid.$type.$tdue;
                //echo $cmdtext;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }

    public function getPilotRemindersForAlert($custid, $type)
    {

        if($custid != '')
        {
            $custid = " where pilot_info.custid=".$custid." ";
        }
        else
        {
            $custid = " where 1 = 1 ";
        }

        if($type != '')
        {
            $type = " and pilotreminders.itemtype='".$type."' ";
        }
        $cmdtext = "SELECT  pilotreminders.*,pilot_info.pilotid,pilot_info.firstname, pilot_info.lastname, ".
                "pilot_info.email, ".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid ".
                $custid.$type. " And pilot_info.email is Not Null And ".
                "TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) between 0 and 35";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getPilotRemindersByPilotID($pid)
    {
        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,date(now()),date(pilotreminders.due)) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  where pilotreminders.pilotid=".$pid;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
    public function getPilotReminders_Rep($custid, $pilot, $type, $status)
    {
        if($pilot != '')
        {
            $pilot = " and pilot_info.pilotid = ".$pilot;
        }

        if($type != '')
        {
            $type = " and UPPER(pilotreminders.type) = '".strtoupper($type)."' ";
        }

        if($status != '')
        {
            switch($status)
            {
                case '1': //overdue
                    $status = " and TIMESTAMPDIFF(Day,now(),pilotreminders.due) <=0 ";
                    break;
                case '2': //Upcoming
                    $status = " and (TIMESTAMPDIFF(Day,now(),pilotreminders.due) between 1 and 30 ) ";
                    break;
                case '3': //Future
                    $status = " and TIMESTAMPDIFF(Day,now(),pilotreminders.due) >30 ";
                    break;
                default:
                    $status = '';
                    break;
            }
        }

        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,now(),pilotreminders.due) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  where clientinfo.custid=".$custid.
                $pilot.$type.$status;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getPilotRemindersCompliance_Rep($custid, $pilot, $type, $status)
    {
        if($pilot != '')
        {
            $pilot = " and pilot_info.pilotid = ".$pilot;
        }

        if($type != '')
        {
            $type = " and UPPER(pilotreminders.type) = '".strtoupper($type)."' ";
        }

        if($status != '')
        {
            switch($status)
            {
                case '1': //overdue
                    $status = " and TIMESTAMPDIFF(Day,now(),pilotreminders.due) <=0 ";
                    break;
                case '2': //Upcoming
                    $status = " and (TIMESTAMPDIFF(Day,now(),pilotreminders.due) between 1 and 30 ) ";
                    break;
                case '3': //Future
                    $status = " and TIMESTAMPDIFF(Day,now(),pilotreminders.due) >30 ";
                    break;
                default:
                    $status = '';
                    break;
            }
        }

        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,now(),pilotreminders.due) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  where clientinfo.custid=".$custid.
                " And pilotreminders.itemtype in ('Pilot Qualifications', 'Pilot Currency') ".$pilot.$type.$status;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getPilotReminders_PIC($pilot, $type, $status)
    {
        if($pilot != '')
        {
            $pilot = " Where pilot_info.pilotid = ".$pilot;
        }
        else
        {
            $pilot = ' Where 1=1 ';
        }

        if($type != '')
        {
            $type = " and UPPER(pilotreminders.type) = '".strtoupper($type)."' ";
        }

        if($status != '')
        {
            switch($status)
            {
                case '1': //overdue
                    $status = " and TIMESTAMPDIFF(Day,now(),pilotreminders.due) <=0 ";
                    break;
                case '2': //Upcoming
                    $status = " and (TIMESTAMPDIFF(Day,now(),pilotreminders.due) between 1 and 30 ) ";
                    break;
                case '3': //Future
                    $status = " and TIMESTAMPDIFF(Day,now(),pilotreminders.due) >30 ";
                    break;
                default:
                    $status = '';
                    break;
            }
        }

        $cmdtext = "SELECT pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,now(),pilotreminders.due) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid ".
                $pilot.$type.$status;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }



    public function getPilotReminderByID($id)
    {
        $cmdtext = "SELECT clientinfo.custid AS Expr1, pilotreminders.*,pilot_info.ids,".
                "Concat(pilot_info.firstname, ' ', pilot_info.lastname) as pilotname, ".
                "TIMESTAMPDIFF(Day,now(),pilotreminders.due) as daystildue FROM pilotreminders ".
                " INNER JOIN pilot_info ON pilotreminders.pilotid = pilot_info.pilotid LEFT OUTER ".
                " JOIN clientinfo ON pilot_info.custid = clientinfo.custid  where pilotreminders.id=".$id;
        $query = $this->db->query($cmdtext);
        return $query->row();
    }

    public function getReminderType_Drp($name)
    {
		
		 

        $res = '<select class="form-control" id="'.$name.'" name = "'.$name.'" >'.
                '<option value="-1">Select</option>'.

                '<option value="Emergency (Situation and Drill)">Emergency (Situation and Drill)</option>'.
								
				'<option value="Basic Indoc">Basic Indoc</option>' .

				'<option value="Ground Training">Ground Training</option>'. 

				'<option value="Flight Training">Flight Training</option>'. 

				'<option value="HAZMAT">HAZMAT</option>' . 

				'<option value="Special Segment Training">Special Segment Training</option>'. 

				'<option value="Flight Maneuvers">Flight Maneuvers</option>'. 

				'<option value="Instructor (Ground)">Instructor (Ground)</option>' .

				'<option value="Instructor (Flight)">Instructor (Flight)</option>' .

				'<option value="Check Airman">Check Airman</option>' .
                '<option value="Emergency (Hands-On Drill)">Emergency (Hands-On Drill)</option>'.
                '<option value="Instrument proficiency check (135.297)">Instrument proficiency check (135.297)</option>'.
                '<option value="Autopilot Check (Single Pilot IFR Ops)">Autopilot Check (Single Pilot IFR Ops)</option>'.
                '<option value="Recurrent Ground (135.293)">Recurrent Ground (135.293)</option>'.
                '<option value="Recurrent Flight (135.293)">Recurrent Flight (135.293)</option>'.
                '<option value="PIC Line Check (135.299)">PIC Line Check (135.299)</option>'.
                '<option value="HAZMAT">HAZMAT</option>'.
                '<option value="Seat Removal">Seat Removal</option>'.
                '<option value="Instructor – Ground">Instructor – Ground</option>'.
                '<option value="Instructor – Flight">Instructor – Flight</option>'.
                '<option value="Check Airman – Ground">Check Airman – Ground</option>'.
                '<option value="Check Airman – Flight">Check Airman – Flight</option>'.
                '<option value="Aircraft Transition">Aircraft Transition</option>'.
                '<option value="Aircraft Upgrade">Aircraft Upgrade</option>'.
                '<option value="Requalification">Requalification</option>'.
                '<option value="Drug and Alcohol Program">Drug and Alcohol Program</option>'.
                '<option value="Autopilot Authorization">Autopilot Authorization</option>'.
                '<option value="Security Program">Security Program</option>'.
                '</select>';
        return $res;
    }
    public function getPilotFlightTimeLimits($pid)
    {
        $cmdtext = "select lt.limit_type_name, pftl.* from limittypes as lt, pilotflighttimelimits as pftl where lt.limit_type_id=pftl.limit_type_id and pilot_id=".$pid;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }

    public function GroundPilot($pid)
    {
        $cmdtext = "update  clientinfo set active=0 where pilotid= ".$pid;
        $this->db->query($cmdtext);
        $cmdtext = "update  pilot_info set active=0 where pilotid= ".$pid;
        return $this->db->query($cmdtext);
    }

    public function ActivatePilot($pid)
    {
        $cmdtext = "update  clientinfo set active=1 where pilotid= ".$pid;
        $this->db->query($cmdtext);
        $cmdtext = "update  pilot_info set active=1 where pilotid= ".$pid;
        return $this->db->query($cmdtext);
    }
	
	 public function getCaptains($custid, $name, $value, $action,$text='Select')
    {
		 $clause = array('custid'=>$custid, 'active'=>1, 'isarchived'=>0);
		 if ($this->db->field_exists('show_in_pilot_list', 'pilot_info')) $clause['show_in_pilot_list'] = 1;
		 $exclude = $this->_getExcludedPilotidsByInactiveClient($custid);
		 if (!empty($exclude)) {
			 $this->db->where_not_in('pilotid', $exclude);
		 }
		 $query = $this->db->get_where("pilot_info", $clause);
        $result = $query->result();

$captains='';

        foreach($result as $r)
        {
            //selected="selected"
            if($r->pilotid === $value )
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
		
	}
    public function getCaptainDrp_WithValue($custid, $name, $value, $action,$text='Select',$_value='-1')
    {
        $captains = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
		$clause = array('custid'=>$custid, 'active'=>1, 'isarchived'=>0);
		if ($this->db->field_exists('show_in_pilot_list', 'pilot_info')) $clause['show_in_pilot_list'] = 1;
        $exclude = $this->_getExcludedPilotidsByInactiveClient($custid);
        if (!empty($exclude)) {
            $this->db->where_not_in('pilotid', $exclude);
        }
        $query = $this->db->get_where("pilot_info", $clause);
        $result = $query->result();
        $captains .= '<option data-email="" value="'.$_value.'">'.$text.'</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->pilotid === $value )
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
    }

    public function getCaptainDrp2_WithValue($pid, $name, $value, $action,$text='Select')
    {
        $captains = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $query = $this->db->get_where("pilot_info", array('pilotid'=>$pid));
        $result = $query->result();
        foreach($result as $r)
        {
            //selected="selected"
            if($r->pilotid === $value )
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
    }

    public function getCaptainDrpName_WithValue($custid, $name, $value, $action,$text='Select')
    {
        $captains = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $clause = array('custid'=>$custid, 'active'=>1, 'isarchived'=>0);
        if ($this->db->field_exists('show_in_pilot_list', 'pilot_info')) $clause['show_in_pilot_list'] = 1;
        $exclude = $this->_getExcludedPilotidsByInactiveClient($custid);
        if (!empty($exclude)) {
            $this->db->where_not_in('pilotid', $exclude);
        }
        $query = $this->db->get_where("pilot_info", $clause);
        $result = $query->result();
        $captains .= '<option value="">'.$text.'</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if( ($r->firstname.' '.$r->lastname) === $value )
            {
                $captains .= '<option  value="'.$r->firstname.' '.$r->lastname.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option  value="'.$r->firstname.' '.$r->lastname.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
    }

      public function getCaptainDrpName2_WithValue($pid, $name, $value, $action)
    {
        $captains = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $query = $this->db->get_where("pilot_info", array('pilotid'=>$pid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
        foreach($result as $r)
        {
            //selected="selected"
            if( ($r->firstname.' '.$r->lastname) === $value )
            {
                $captains .= '<option  value="'.$r->firstname.' '.$r->lastname.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option  value="'.$r->firstname.' '.$r->lastname.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
    }

    public function getCaptainDrp_WithValueClass($custid, $name, $value, $action,$text='Select')
    {
        $captains = '<select name = "'.$name.'" onchange="'.$action.'" class="form-control '.$name.'" value="'.$value.'" >';
        $clause = array('custid'=>$custid, 'active'=>1, 'isarchived'=>0);
        if ($this->db->field_exists('show_in_pilot_list', 'pilot_info')) $clause['show_in_pilot_list'] = 1;
        $exclude = $this->_getExcludedPilotidsByInactiveClient($custid);
        if (!empty($exclude)) {
            $this->db->where_not_in('pilotid', $exclude);
        }
        $query = $this->db->get_where("pilot_info", $clause);
        $result = $query->result();
        $captains .= '<option data-email="" value="-1">'.$text.'</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->pilotid === $value )
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
    }

     public function getCaptainDrp2_WithValueClass($pid, $name, $value, $action)
    {
        $captains = '<select name = "" onchange="'.$action.'" class="form-control '.$name.'" value="'.$value.'" >';
        $query = $this->db->get_where("pilot_info", array('pilotid'=>$pid));
        $result = $query->result();
        foreach($result as $r)
        {
            //selected="selected"
            if($r->pilotid === $value )
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        $captains .= '</select>';
        return $captains;
    }


    public function getCaptainDrp_List($custid, $value,$text='Select')
    {
        $clause = array('custid'=>$custid, 'active'=>1, 'isarchived'=>0);
        if ($this->db->field_exists('show_in_pilot_list', 'pilot_info')) $clause['show_in_pilot_list'] = 1;
        $exclude = $this->_getExcludedPilotidsByInactiveClient($custid);
        if (!empty($exclude)) {
            $this->db->where_not_in('pilotid', $exclude);
        }
        $query = $this->db->get_where("pilot_info", $clause);
        $result = $query->result();
        $captains = '<option data-email="" value="-1">'.$text.'</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->pilotid === $value )
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'" selected="selected">'.$r->firstname.' '.$r->lastname.'</option>';
            }
            else
            {
                $captains .= '<option data-email= "'.$r->email.'" value="'.$r->pilotid.'">'.$r->firstname.' '.$r->lastname.'</option>';
            }
        }
        return $captains;
    }

    public function getFrequencyType_Drp($name, $action)
    {
        $res = '<select class="form-control" id="'.$name.'" name = "'.$name.'" >'.
                '<option value="Calendar Month">Calendar Month</option>'.
                '<option value="Days">Days</option>'.
                '<option value="Next Due Date">Next Due Date</option>'.
                '</select>';
        return $res;
    }
    public function getMaxID($custid)
    {
        $cmdtext = "select IFNUll(max(ids),-1) as lastPilotID from  pilot_info where custid=".$custid;
        $res = $this->db->query($cmdtext)->row_array();
        return $res['lastPilotID'];
    }
    public function getPilotQuals($custid)
    {
        $query = $this->db->get_where("vw_pilotquals", array("custid"=>$custid));
        return $query->result_array();
    }
    public function getPilotQuals2($custid)
    {
        $query = $this->db->get_where("vw_pilotquals_2", array("custid"=>$custid));
        return $query->result_array();
    }

    public function getPilotQualsByClause($clause)
    {
        $query = $this->db->get_where("vw_pilotquals", $clause);
        return $query->result_array();
    }


	public function getPilotCurrByClause($clause)
    {
        $query = $this->db->get_where("vw_pilotcurr", $clause);
        return $query->result_array();
    }

    public function getPilotHours_Activity($custid)
    {
        //First get all pilots
        $pilots = $this->getPilotsByCustID($custid, array("custid"=>$custid, "active"=>1, "isarchived"=> 0));

        $Records = array();
        foreach ($pilots as $p) {
            $EhTFtime = $TmTFtime = $SmTFtime = $OyTFtime = '';
            $pID = $p['pilotid'];

            //This is quite stupid, but let's flow with the logic for now

            $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS EhTFtime FROM pilot_legs where TIMESTAMPDIFF(Hour,leg_off_time,now())<=8  And pilotid = " . $pID;

            $res = $this->db->query($cmdtext)->row_array();

            if($res['EhTFtime'] == null)
            {
                $EhTFtime = "00:00";
            }
            else
            {
               $EhTFtime =  str_pad(intval($res['EhTFtime'] / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($res['EhTFtime'] / 60 - (intval($res['EhTFtime'] / 60))) * 60), 2, "0", STR_PAD_LEFT);
            }

            $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS TmTFtime FROM pilot_legs where TIMESTAMPDIFF(MONTH,leg_off_time, now())<=3 And pilotid = " . $pID;
            $res = $this->db->query($cmdtext)->row_array();

            if($res['TmTFtime'] == null)
            {
                $TmTFtime = "00:00";
            }
            else
            {
               $TmTFtime =  str_pad(intval($res['TmTFtime'] / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($res['TmTFtime'] / 60 - (intval($res['TmTFtime'] / 60))) * 60), 2, "0", STR_PAD_LEFT);
            }

            $cmdtext = "SELECT SUM(pilot_legs.calculated_time) AS SmTFtime FROM pilot_legs where TIMESTAMPDIFF(MONTH,leg_off_time, now())<=6 And pilotid = " . $pID;
            $res = $this->db->query($cmdtext)->row_array();
            if($res['SmTFtime'] == null)
            {
                $SmTFtime = "00:00";
            }
            else
            {
               $SmTFtime =  str_pad(intval($res['SmTFtime'] / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($res['SmTFtime'] / 60 - (intval($res['SmTFtime'] / 60))) * 60), 2, "0", STR_PAD_LEFT);
            }

            $cmdtext="SELECT SUM(pilot_legs.calculated_time) AS OyTFtime FROM pilot_legs where TIMESTAMPDIFF(MONTH,leg_off_time,now())<=12 And pilotid = " . $pID;
            $res = $this->db->query($cmdtext)->row_array();
            if($res['OyTFtime'] == null)
            {
                $OyTFtime = "00:00";
            }
            else
            {
               $OyTFtime =  str_pad(intval($res['OyTFtime'] / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($res['OyTFtime'] / 60 - (intval($res['OyTFtime'] / 60))) * 60), 2, "0", STR_PAD_LEFT);
            }

            $rec = array("pilotid"=>$p['pilotid'],"firstname"=>$p['firstname'], "lastname"=>$p['lastname'],
                "custid"=>$p['custid'], "pilotname" => $p['firstname'] . ' ' . $p['lastname'],
                "EhTFtime"=>$EhTFtime, "TmTFtime"=>$TmTFtime, "SmTFtime"=>$SmTFtime, "OyTFtime" => $OyTFtime );
            $Records[] = $rec;
        }
        return $Records;
    }

    public function updatePilotInfo($data, $id)
    {
        $this->db->set($data);
        $this->db->where("pilotid", $id);
        return $this->db->update("pilot_info",$data);
    }

    public function generatePilotCode($custid)
    {
        $code = (int)substr($custid, 0, strlen($custid)-1 );
        $parent = $this->generateRandom($code, $custid);
        $left = $this->generateRandom(65, 80);
        $right = $this->generateRandom(81, 90);
        $cleft = chr($left);
        $cright = chr($right);
        return $cleft.$parent.$cright;
    }

    function generateRandom($min, $max) {
        if (function_exists('random_int')):
            return random_int($min, $max); // more secure
        elseif (function_exists('mt_rand')):
            return mt_rand($min, $max); // faster
        endif;
        return rand($min, $max); // old
    }
    public function insertPilot($data)
    {
        $this->db->insert('pilot_info',$data);
        return $this->db->insert_id();
    }

    public function InsertPredefinedFLimit($pid, $type)
    {
        //pilot_id,limit_type_id,frequency_type,frequency,limits
        $cmdtext = "Insert Into pilotflighttimelimits(pilot_id,limit_type_id,frequency_type,frequency,limits,label) ".
                "Select ".$pid.", limit_type_id, frequency_type, frequency, limits,label From limittypedetails ".
                "where limit_type_id = ".$type;
        $this->db->query($cmdtext);
    }

    public function InsertFlightLimit($data)
    {
        $this->db->insert('pilotflighttimelimits',$data);
    }

    public function UpdateFlightTime($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilotflighttimelimits",$data);
    }

    public function DeleteFlightLimit($id)
    {
        return $this->db->delete("pilotflighttimelimits", "id = ".$id);
    }


    public function getFlightLimitByClause($clause)
    {
        $query = $this->db->get_where("pilotflighttimelimits", $clause);
        return $query->row();
    }
    public function InsertPilotReminder($data)
    {
        $this->db->insert('pilotreminders',$data);
        return $this->db->insert_id();
    }

    public function UpdatePilotReminder($data, $id)
    {

		//var_dump($data);
		//var_dump($id);
		
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilotreminders",$data);
    }

    public function DeletePilotReminder($id)
    {
        return $this->db->delete("pilotreminders", "id = ".$id);
    }

	 public function DeletePilotCurr($id)
    {
        return $this->db->delete("pilot_currency", "id = ".$id);
    }

	public function getOffDuty($pid, $from, $to)
    {
		$pid = $pid == null?-1:$pid;
        $cmdtext = "call proc_OffDuty( '".$from."', '".$to."', ".$pid." )";
        return $this->db->query($cmdtext)->result();
    }


    public function getPilotPresignUp($pid)
    {
        //        $this->load->model('PilotModel');
        //Get pilot info
        $pilot = $this->db->get_where("pilot_info", array("pilotid"=>$pid))->row();
        $presignuphours2Months=$presignuphours12Months = $presignuphours2Quarters = $presignuphours1Quarter = 0;
        $presignuphours2Months = null;

        $pilotname = $pilot->firstname . " " . $pilot->lastname;
        if($pilot->totalrest2monthsprior != null)
        {
            $date = new DateTime($pilot->datecreated);
            $now = new DateTime();

            $ts = $date->diff($now);

            if($ts->days <= 60)
            {
                if($pilot->totalrest2monthsprior != null)
                {

                    $presignuphours2Months = number_format($pilot->totalrest2monthsprior, 1);
                }
            }

            if($ts->days <= 365)
            {
                if($pilot->totalhours12monthsprior != null)
                {

                    $presignuphours12Months = number_format($pilot->totalhours12monthsprior, 1);
                }
            }

            if($ts->days <= (365/2))
            {
                if($pilot->totalhours6monthsprior != null)
                {

                    $presignuphours2Quarters = number_format($pilot->totalhours6monthsprior, 1);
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
        $pre = array( "PilotName"=>$pilotname, "Months2"=> $presignuphours2Months,
             "Months12"=> $presignuphours12Months , "Quarters2"=> $presignuphours2Quarters,
             "Quarters1"=> $presignuphours1Quarter);
        return $pre;

    }


    public function getAnnualFlightLimit($pid, $year, $leg)
    {

        $this->load->model('ClientModel');
        $opid  = $this->PilotModel->getOPIDOfPilot($pid);
        $operator = $this->ClientModel->getByClause(array("custid"=>$opid))[0];
        $cname = $operator->companyname;
        $legquery=$l="";
		if(!empty($leg))
		if(count($leg))
		{
			foreach($leg as $i => $item)
			{
				$leg_item= $leg[$i];
				$legq[]=("  legtype = '".$leg_item."'");
			}
			$l= implode('or', $legq);
			$legquery='('.$l.') and';
		}


        //if($leg != "")
        //{
          //   $legquery=("  legtype = '".$leg."' and ");
       // }

        $ptotals = array();
        $stotals = array();
        $ototals = array();
        $ftotals = array();
        $rtotals = array();

        //Initialize array
        for($j=0; $j<5; $j++)
        {
            $ptotals[] = 0;
            $stotals[] = 0;
            $ototals[] = 0;
            $ftotals[] = 0;
            $rtotals[] = 0;
        }
        $Limits = array();
        for($i = 1; $i<=12; $i++)
        {
            $cmdtext = "SELECT   id, 'flight' AS type, leg_out_time, leg_in_time, crewposition, ".
                " day(leg_out_time) as theday, TIMESTAMPDIFF(Second,leg_out_time,leg_in_time) as seconds ".
                " FROM pilot_legs WHERE  pilot_legs.pilotID = ".$pid." AND ".$legquery.
                " month(leg_out_time) = ".$i." AND year(leg_out_time) = ".$year." ORDER BY 3";
            $query = $this->db->query($cmdtext);
            $res = $query->result();

            $frec = false;
            $pic=$sic=$other=0;
            foreach($res as $r)
            {
                switch($r->crewposition)
                {
                    case "1":
                        $pic += (float)$r->seconds;
                        break;
                    case "3":
                        $sic += (float)$r->seconds;
                        break;
                    default:
                        $other += (float)$r->seconds;
                        break;
                }
            }

            //get rest period count by gathering distinct flight record count and deducting from number of days in month
            $cmdtext = "select count(*) as cnt, day(leg_out_time) as leg_out_time from pilot_legs "
                    . "where pilotid=".$pid." and month(leg_out_time) = ".$i." and year(leg_out_time) = ".$year.
                    " group by day(leg_out_time)";
            $query = $this->db->query($cmdtext);
            $res = $query->result();

            $dt = new DateTime( date($year."-".$i."-1")  );
            $range1 = $dt;
            $range2 = clone $range1;
            $range2 = new DateTime( date($dt->format('Y-m-t')) );

            $restperiods = 0;
            if($year <= (int)date('Y') )
            {
                $restperiods = (int)$range2->format('d') - sizeof($res);
            }

            $pic =  $pic/3600;
            $sic = $sic/3600;
            $other = $other/3600;
            //$restperiods = $restperiods/60;


            $limit = array("month"=>$range1->format('F'), "pic"=>$pic, "sic"=>$sic, "other"=>$other,
                        "total"=>$pic+$sic+$other, "restperiods"=>$restperiods, "logo"=>"",
                         "companyname"=>$cname, "haslogo"=>0, "footer"=>false);
            $Limits[] = $limit;

            //update annual totals
            $ptotals[4] += $pic;
            $stotals[4] += $sic;
            $ototals[4] += $other;
            $ftotals[4] += ($pic + $sic + $other) ;
            $rtotals[4] += $restperiods;

            switch($i)
            {
                case 1:  //First quater
                case 2:
                case 3:
                    $ptotals[0] += $pic;
                    $stotals[0] += $sic;
                    $ototals[0] += $other;
                    $ftotals[0] += ($pic + $sic + $other) ;
                    $rtotals[0] += $restperiods;

                    //insert 1st qtr totals in report
                    if($i ==3)
                    {
                        $limit = array("month"=>"<b>1st Qtr. Totals</b>", "pic"=>$ptotals[0], "sic"=>$stotals[0],
                            "other"=>$ototals[0],
                            "total"=>$ftotals[0], "restperiods"=>$rtotals[0], "logo"=>"",
                            "companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;
                    }
                break;

                //Second Quarter
                case 4:
                case 5:
                case 6:
                    $ptotals[1] += $pic;
                    $stotals[1] += $sic;
                    $ototals[1] += $other;
                    $ftotals[1] += ($pic + $sic + $other) ;
                    $rtotals[1] += $restperiods;

                    //insert 1st qtr totals in report
                    if($i ==6)
                    {
                        //Second qtr totals
                        $limit = array("month"=>"<b>2nd Qtr. Totals</b>", "pic"=>$ptotals[1], "sic"=>$stotals[1],
                            "other"=>$ototals[1],
                            "total"=>$ftotals[1], "restperiods"=>$rtotals[1], "logo"=>"",
                            "companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;

                        //First semester totals
                        $limit = array("month"=>"<b>1st Sem. Totals</b>", "pic"=>$ptotals[0]+$ptotals[1],
                            "sic"=>$stotals[0] + $stotals[1], "other"=>$ototals[0] + $ototals[1],
                            "total"=>$ftotals[0]+$ftotals[1], "restperiods"=>$rtotals[0]+$rtotals[1],
                            "logo"=>"","companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;
                    }
                break;

                case 7:
                case 8:
                case 9:
                    $ptotals[2] += $pic;
                    $stotals[2] += $sic;
                    $ototals[2] += $other;
                    $ftotals[2] += ($pic + $sic + $other) ;
                    $rtotals[2] += $restperiods;

                    //insert 3rd qtr totals in reportrt
                    if($i ==9)
                    {
                        $limit = array("month"=>"<b>3rd Qtr. Totals</b>", "pic"=>$ptotals[2], "sic"=>$stotals[2],
                            "other"=>$ototals[2],"total"=>$ftotals[2], "restperiods"=>$rtotals[2], "logo"=>"",
                            "companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;
                    }
                break;

                case 10:
                case 11:
                case 12:
                    $ptotals[3] += $pic;
                    $stotals[3] += $sic;
                    $ototals[3] += $other;
                    $ftotals[3] += ($pic + $sic + $other) ;
                    $rtotals[3] += $restperiods;

                    //insert 4th qtr totals
                    if($i ==12)
                    {
                        $limit = array("month"=>"<b>4th Qtr. Totals</b>", "pic"=>$ptotals[3], "sic"=>$stotals[3],
                            "other"=>$ototals[3],"total"=>$ftotals[3], "restperiods"=>$rtotals[3], "logo"=>"",
                            "companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;

                        //insert 2nd semester totals
                        $limit = array("month"=>"<b><b>2nd Sem. Totals</b></b>", "pic"=>$ptotals[2]+$ptotals[3],
                            "sic"=>$stotals[2] + $stotals[3], "other"=>$ototals[2] + $ototals[3],
                            "total"=>$ftotals[2]+$ftotals[3], "restperiods"=>$rtotals[2]+$rtotals[3],
                            "logo"=>"","companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;


                        //now insert annual totals
                        $limit = array("month"=>"<b>Totals</b>", "pic"=>$ptotals[4], "sic"=>$stotals[4],
                            "other"=>$ototals[4],"total"=>$ftotals[4], "restperiods"=>$rtotals[4], "logo"=>"",
                            "companyname"=>$cname, "haslogo"=>0, "footer"=>true);
                        $Limits[] = $limit;
                    }
                break;
            }

        }
        $pilot = $this->getPilotByClause(array("pilotid"=>$pid));
        $Reports = array("PilotName"=>$pilot->firstname.' '.$pilot->lastname, "Year"=>$year,
            "Limits"=>$Limits);
        return $Reports;
    }

    public function getPilotChecklist($id)
    {
        $query = $this->db->get_where("pilot_checklists", array('pilotid'=>$id));
        $checklist = $query->result();
        if(sizeof($checklist) == 0)
        {
            $data = array('pilotid' => $id);
            $this->db->insert('pilot_checklists',$data);
            $query = $this->db->get_where("pilot_checklists", array('pilotid'=>$id));
            $checklist = $query->result();
        }
        return $checklist[0];
    }

    public function updateCheckList($data, $pilotid){

        $this->db->set($data);
        $this->db->where("pilotid", $pilotid);
        return $this->db->update("pilot_checklists",$data);
    }

    public function delete($id)
    {
    }
	
	 public function getCompanySuggestions($custId,$term, $limit = 10,$type="lastname")
    {
	 	$this->db->select("custid as id,email,phone, display_name as text", FALSE);
        //$this->db->where(" (LOWER(company) LIKE '%".$term."%' ) ");
		$this->db->where("LOWER(display_name) LIKE LOWER('%".$term."%')"); // Make the comparison case-insensitive
		//$this->db->where("LOWER(display_name) LIKE", "" . strtolower($term) . "%");
        $q = $this->db->get_where('customer', array('userid'=>$custId), $limit);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            } 

		
		
            return $data;
        }
    }
    public function getCustomerSuggestions($custId,$term, $limit = 10,$type="lastname")
    {
		/* $this->db->select("custid as id,email,phone, (CONCAT(firstname, ' ', lastname, '') ) as text", FALSE);
        $this->db->where(" (LOWER(firstname) LIKE LOWER('%".$term."%') OR LOWER(lastname) LIKE LOWER('%" . $term . "%') OR LOWER(email) LIKE '%" . $term . "%') ");
        $q = $this->db->get_where('customer', array('userid'=>$custId), $limit);
        if ($q->num_rows() > 0) {
            foreach (($q->result()) as $row) {
                $data[] = $row;
            }

            return $data;
        } */
			
			
		$this->db->select("custid as id, email, phone,weight, display_name as text", FALSE);

		// Split the search term into words
		$terms = explode(' ', $term);

		// Start grouping conditions
		$this->db->group_start();
		foreach ($terms as $word) {
		//$this->db->or_where("LOWER(firstname) LIKE", "%" . strtolower($word) . "%");
		//$this->db->or_where("LOWER(lastname) LIKE", "%" . strtolower($word) . "%");
		$this->db->where("LOWER(display_name) LIKE", "%" . strtolower($term) . "%");
		}
		//$this->db->or_where("LOWER(email) LIKE", "%" . strtolower($term) . "%");
		$this->db->group_end();

		// Add user ID condition and limit
		$this->db->where('userid', $custId);
		$this->db->limit($limit);
		$q = $this->db->get('customer');

		if ($q->num_rows() > 0) {
		$data = [];
		foreach ($q->result() as $row) {
		$data[] = $row;
		}
		return $data;
		}

		return [];


    }
	  public function getCustomers($custid)
    {

       $cmdtext = "select * from customer where ".
                "userid =  ".$custid.
                " order by custid";

				//echo $cmdtext;
        $query = $this->db->query($cmdtext);
        return $query->result_array();
    }
	public function editCustomer($id)
	{
	  $cmdtext = "SELECT   * from customer where custid=".$id;
            $query = $this->db->query($cmdtext);
            $res = $query->result();

			return $res;

	
	}
	public function delCustomer($id)
	{
		
	
        return $this->db->delete("customer", "custid = ".$id);
 
	}
	
}
