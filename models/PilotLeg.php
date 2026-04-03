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
class PilotLeg extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function insert($data)
    {
        $this->db->insert('pilot_legs',$data);
		 return $this->db->insert_id();
    }
    public function getByClause($clause)
    {
        $query = $this->db->get_where("pilot_legs", $clause);
        return $query->row();
    }

    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilot_legs",$data);
    }
	 public function get_flight($id)
    {
        return $this->db->get_where('pilot_legs', ['id' => $id])->row_array();
    }

    public function getByID_ForEdit($id, $custid)
    {
        $cmdtext = "SELECT a.*, b.aircrafttailnumber, c.firstname, c.lastname, concat(c.firstname, ' ', c.lastname)"
                . "  pilotname FROM pilot_legs a inner join pilot_aircraft b on a.aircraftid = b.id inner"
                . " join pilot_info c on a.pilotid = c.pilotid WHERE  a.id = ".$id;
//        echo $cmdtext;
        $query = $this->db->query($cmdtext);
        return $query->row();
    }
	    public function getByID_ForWEdit($id, $custid)
    {
        $cmdtext = "SELECT * from weight_balance WHERE  leg_id = ".$id;
//        echo $cmdtext;
        $query = $this->db->query($cmdtext);
        return $query->row();
    }
	 public function updateW($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('weight_balance', $data);
    }
	public function createWeight( $data) {
      //  $this->db->where('id', $id);
        return $this->db->insert('weight_balance', $data);
    }
	
	
    public function getPilotLogBook($custid, $pid, $legtype, $crewposition, $from, $to, $aircraft, $type, $scheduled)
    {
        //this is quite stupd
		$pid00=$pid;
        $night = "";
        if($type=== "90 DAYS TO/LNG")
        {
            $night = " and pilot_legs.night=1 ";
        }
        if($aircraft != "" && $aircraft != "-1")
        {
            $aircraft = " and pilot_aircraft.id = ".$aircraft;
        }
        if($pid != "" && $pid != "-1")
        {
            $pid = ' pilot_legs.pilotid = '.$pid;
        }
        else
        {
            $pid = ' 1=1 ';
        }

        if($scheduled !== '')
        {
            $scheduled = " and IFNUll(pilot_legs.isschedule,0)=".$scheduled." ";
           // $scheduled = " and pilot_legs.isschedule=0 ";
        }
        if($legtype == '')
        {
            $legtype = " and pilot_legs.legtype in ( select  legtype.id from legtype ,operatorlegtype where "
                    . " legtype.id = operatorlegtype.legtypeid and operatorlegtype.isactive=1 and "
                    . " operatorlegtype.operatorid = " . $custid . " union all select id from legtype where "
                    . " operatorid=" . $custid . " and isactive=1) ";
        }
        else
        {
            $legtype = " and pilot_legs.legtype = '" .$legtype."' ";
			//  $legtype = " and pilot_legs.legtype in ('".$legtype."') ";
			// echo $legtype;
			
        }
 

        if($crewposition == '')
        {
            $crewposition = " and ( pilot_legs.crewposition in(select crewposition.id from crewposition, "
                    . "operatorcrewposition where crewposition.id = operatorcrewposition.crewpositionid and "
                    . " operatorcrewposition.isactive=1 and operatorcrewposition.operatorid = " . $custid .
                    " union all select id from crewposition where operatorid=". $custid . " and isactive=1)  or pilot_legs.crewposition is NULL) ";
        }
        else
        {
            $crewposition = " and pilot_legs.crewposition = '" .$crewposition."' ";
        }

        $custid = ' and pilot_legs.custid = '.$custid." ";
       /*  $cmdtext = "select pilot_legs.id,pilot_legs.leg_out_time,pilot_legs.leg_off_time,pilot_legs.leg_on_time,pilot_legs.schedule_status, scheduleflightpassenger.name,  "
                . "pilot_legs.leg_in_time,pilot_legs.calculated_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_legs.takeofflanding,crewposition.type "
                . " as crewposition,pilot_legs.crewposition as crewpositionid,legtype.legtype,pilot_legs.legtype "
                . " as legtypeid, pilot_legs.instrumenttimes, pilot_info.firstname, pilot_info.lastname, "
                . " pilot_aircraft.aircrafttailnumber, pilot_aircraft.aircraft_type,pilot_legs.instrumentapproaches, "
                . " pilot_legs.holds, pilot_legs.tracking, pilot_legs.istentative,  clientinfo.rrnumber, pilot_info.pilotid, clientinfo.custid, "
                . " clientinfo.companyname, clientinfo.haslogo, pilot_info.ids, pilot_legs.night, pilot_legs.isschedule,"
                . " pilot_legs.scheduleflightid,  pilot_legs.totalcycles, "
                . " clientinfo.logotest from pilot_legs left join pilot_info on "
                . " pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft on pilot_legs.aircraftid = "
                . "pilot_aircraft.id left join legtype on pilot_legs.legtype=legtype.id left join crewposition "
                . " on pilot_legs.crewposition=crewposition.id left join clientinfo  on pilot_info.custid = "
                . " clientinfo.custid  left join  scheduleflightpassenger on  pilot_legs.scheduleflightid=scheduleflightpassenger.scheduleflightid where  (scheduleflightpassenger.isleadpassenger=1 or scheduleflightpassenger.name='') and   ".$pid.$legtype.$crewposition.
//				"  and DATEDIFF(leg_out_time, '".$from."')>=0  and DATEDIFF(leg_out_time, '".$to."')<=0 ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

             " and      DATE_FORMAT( pilot_legs.leg_out_time, '%Y/%m/%d') between '".$from."' and '".$to."' ".$aircraft.$night.$scheduled.$custid. " group by scheduleflightpassenger.scheduleflightid order by pilot_legs.id DESC "; */ 

			  $cmdtext = "select pilot_legs.id,pilot_legs.leg_out_time,pilot_legs.leg_off_time,pilot_legs.leg_on_time,pilot_legs.schedule_status,  "
                . "pilot_legs.leg_in_time,pilot_legs.calculated_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_legs.takeofflanding,crewposition.type "
                . " as crewposition,pilot_legs.crewposition as crewpositionid,legtype.legtype,pilot_legs.legtype "
                . " as legtypeid, pilot_legs.instrumenttimes, pilot_info.firstname, pilot_info.lastname, "
                . " pilot_aircraft.aircrafttailnumber, pilot_aircraft.aircraft_type,pilot_legs.instrumentapproaches, "
                . " pilot_legs.holds, pilot_legs.tracking, pilot_legs.istentative,  clientinfo.rrnumber, pilot_info.pilotid, clientinfo.custid, "
                . " clientinfo.companyname, clientinfo.haslogo, pilot_info.ids, pilot_legs.night, pilot_legs.isschedule,"
                . " pilot_legs.scheduleflightid,  pilot_legs.totalcycles, "
                . " clientinfo.logotest from pilot_legs left join pilot_info on "
                . " pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft on pilot_legs.aircraftid = "
                . "pilot_aircraft.id left join legtype on pilot_legs.legtype=legtype.id left join crewposition "
                . " on pilot_legs.crewposition=crewposition.id left join clientinfo  on pilot_info.custid = "
                . " clientinfo.custid  where    ".$pid.$legtype.$crewposition.
//				"  and DATEDIFF(leg_out_time, '".$from."')>=0  and DATEDIFF(leg_out_time, '".$to."')<=0 ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

             " and      DATE_FORMAT( pilot_legs.leg_out_time, '%Y/%m/%d') between '".$from."' and '".$to."' ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC ";
		//echo $cmdtext;
		$query = $this->db->query($cmdtext);
        $res = $query->result();
		//print_r($res);
        $NewRes = array();
        foreach($res as $r)
        {
		$time1 =new DateTime($r->leg_out_time);
		$time2 = new DateTime($r->leg_in_time);
		$timediff = $time1->diff($time2);

		$hours = $timediff->h;
		$hours = $hours + ($timediff->days*24);
		$min=$timediff->i;
		$_time= $hours.':'.$min;

             $r->new_calculated_time = str_pad(intval($r->calculated_time / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($r->calculated_time / 60 - (intval($r->calculated_time / 60))) * 60), 2, "0",
                       STR_PAD_LEFT);

			//$r->new_calculated_time=$_time;
            $NewRes[] = $r;
        }
		//echo $cmdtext;
		//print_r($NewRes);
        return $NewRes;
    }
	///
	public function getCustomers($custid)
    {
		$cmdtext="select * from customer where userid=".$custid;
		$query = $this->db->query($cmdtext);
        $res = $query->result();
		return $res;
	}
	
	///
    public function getPilotLogBookHistory($custid, $pid, $legtype, $crewposition, $from, $to, $aircraft, $type, $scheduled)
    {
        //this is quite stupd
		$pid00=$pid;
        $night = "";
        if($type=== "90 DAYS TO/LNG")
        {
            $night = " and pilot_legs.night=1 ";
        }
        if($aircraft != "" && $aircraft != "-1")
        {
            $aircraft = " and pilot_aircraft.id = ".$aircraft;
        }
        if($pid != "" && $pid != "-1")
        {
            $pid = ' pilot_legs.pilotid = '.$pid;
        }
        else
        {
            $pid = ' 1=1 ';
        }

        if($scheduled !== '')
        {
            $scheduled = " and IFNUll(pilot_legs.isschedule,0)=".$scheduled." ";
            $scheduled = " and pilot_legs.isschedule=0 ";
        }
        if($legtype == '')
        {
            $legtype = " and pilot_legs.legtype in ( select  legtype.id from legtype ,operatorlegtype where "
                    . " legtype.id = operatorlegtype.legtypeid and operatorlegtype.isactive=1 and "
                    . " operatorlegtype.operatorid = " . $custid . " union all select id from legtype where "
                    . " operatorid=" . $custid . " and isactive=1) ";
        }
        else
        {
            $legtype = " and pilot_legs.legtype = '" .$legtype."' ";
			//  $legtype = " and pilot_legs.legtype in ('".$legtype."') ";
			// echo $legtype;
			
        }
 

        if($crewposition == '')
        {
            $crewposition = " and ( pilot_legs.crewposition in(select crewposition.id from crewposition, "
                    . "operatorcrewposition where crewposition.id = operatorcrewposition.crewpositionid and "
                    . " operatorcrewposition.isactive=1 and operatorcrewposition.operatorid = " . $custid .
                    " union all select id from crewposition where operatorid=". $custid . " and isactive=1)  or pilot_legs.crewposition is NULL) ";
        }
        else
        {
            $crewposition = " and pilot_legs.crewposition = '" .$crewposition."' ";
        }

        $custid = ' and pilot_legs.custid = '.$custid." ";
       /*  $cmdtext = "select pilot_legs.id,pilot_legs.leg_out_time,pilot_legs.leg_off_time,pilot_legs.leg_on_time,pilot_legs.schedule_status, scheduleflightpassenger.name,  "
                . "pilot_legs.leg_in_time,pilot_legs.calculated_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_legs.takeofflanding,crewposition.type "
                . " as crewposition,pilot_legs.crewposition as crewpositionid,legtype.legtype,pilot_legs.legtype "
                . " as legtypeid, pilot_legs.instrumenttimes, pilot_info.firstname, pilot_info.lastname, "
                . " pilot_aircraft.aircrafttailnumber, pilot_aircraft.aircraft_type,pilot_legs.instrumentapproaches, "
                . " pilot_legs.holds, pilot_legs.tracking, pilot_legs.istentative,  clientinfo.rrnumber, pilot_info.pilotid, clientinfo.custid, "
                . " clientinfo.companyname, clientinfo.haslogo, pilot_info.ids, pilot_legs.night, pilot_legs.isschedule,"
                . " pilot_legs.scheduleflightid,  pilot_legs.totalcycles, "
                . " clientinfo.logotest from pilot_legs left join pilot_info on "
                . " pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft on pilot_legs.aircraftid = "
                . "pilot_aircraft.id left join legtype on pilot_legs.legtype=legtype.id left join crewposition "
                . " on pilot_legs.crewposition=crewposition.id left join clientinfo  on pilot_info.custid = "
                . " clientinfo.custid  left join  scheduleflightpassenger on  pilot_legs.scheduleflightid=scheduleflightpassenger.scheduleflightid where  (scheduleflightpassenger.isleadpassenger=1 or scheduleflightpassenger.name='') and   ".$pid.$legtype.$crewposition.
//				"  and DATEDIFF(leg_out_time, '".$from."')>=0  and DATEDIFF(leg_out_time, '".$to."')<=0 ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

             " and      DATE_FORMAT( pilot_legs.leg_out_time, '%Y/%m/%d') between '".$from."' and '".$to."' ".$aircraft.$night.$scheduled.$custid. " group by scheduleflightpassenger.scheduleflightid order by pilot_legs.id DESC "; */ 
/**
			  $cmdtext = "select pilot_legs.id,UNIX_TIMESTAMP(pilot_legs.leg_out_time) AS DATE ,pilot_legs.leg_out_time,pilot_legs.leg_off_time,pilot_legs.leg_on_time,pilot_legs.schedule_status,  "
                . "pilot_legs.leg_in_time,pilot_legs.calculated_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_legs.takeofflanding,crewposition.type "
                . " as crewposition,pilot_legs.crewposition as crewpositionid,legtype.legtype,pilot_legs.legtype "
                . " as legtypeid, pilot_legs.instrumenttimes, pilot_info.firstname, pilot_info.lastname, "
                . " pilot_aircraft.aircrafttailnumber, pilot_aircraft.aircraft_type,pilot_legs.instrumentapproaches, "
                . " pilot_legs.holds, pilot_legs.tracking, pilot_legs.istentative,  clientinfo.rrnumber, pilot_info.pilotid, clientinfo.custid, "
                . " clientinfo.companyname, clientinfo.haslogo, pilot_info.ids, pilot_legs.night, pilot_legs.isschedule,"
                . " pilot_legs.scheduleflightid,  pilot_legs.totalcycles, "
                . " clientinfo.logotest from pilot_legs left join pilot_info on "
                . " pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft on pilot_legs.aircraftid = "
                . "pilot_aircraft.id left join legtype on pilot_legs.legtype=legtype.id left join crewposition "
                . " on pilot_legs.crewposition=crewposition.id left join clientinfo  on pilot_info.custid = "
                . " clientinfo.custid  where    ".$pid.$legtype.$crewposition.
//				"  and DATEDIFF(leg_out_time, '".$from."')>=0  and DATEDIFF(leg_out_time, '".$to."')<=0 ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

             " and      DATE_FORMAT( pilot_legs.leg_out_time, '%Y/%m/%d') between '".$from."' and '".$to."' ".$aircraft.$night.$scheduled.$custid. " ORDER BY date(pilot_legs.leg_out_time) DESC; ";
*/
$cmdtext = "SELECT pl.* FROM (
    SELECT 
        pilot_legs.id,
        UNIX_TIMESTAMP(pilot_legs.leg_out_time) AS DATE,
        pilot_legs.flightlogno,
        pilot_legs.leg_out_time,
        pilot_legs.leg_off_time,
        pilot_legs.leg_on_time,
        pilot_legs.schedule_status,
        pilot_legs.leg_in_time,
        pilot_legs.calculated_time,
        pilot_legs.departure_airport,
        pilot_legs.arrival_airport,
        pilot_legs.notes,
        pilot_legs.takeofflanding,
        crewposition.type as crewposition,
        pilot_legs.crewposition as crewpositionid,
        legtype.legtype,
        pilot_legs.legtype as legtypeid,
        pilot_legs.instrumenttimes,
        pilot_info.firstname,
        pilot_info.lastname,
        pilot_aircraft.aircrafttailnumber,
        pilot_aircraft.aircraft_type,
        pilot_legs.instrumentapproaches,
        pilot_legs.holds,
        pilot_legs.tracking,
        pilot_legs.istentative,
        clientinfo.rrnumber,
        pilot_info.pilotid,
        clientinfo.custid,
        clientinfo.companyname,
        clientinfo.haslogo,
        pilot_info.ids,
        pilot_legs.night,
        pilot_legs.isschedule,
        pilot_legs.scheduleflightid,
        pilot_legs.totalcycles,
        clientinfo.logotest,
        CASE 
            WHEN pilot_legs.flightlogno IS NULL OR pilot_legs.flightlogno = '' THEN 1
            ELSE ROW_NUMBER() OVER (
                PARTITION BY 
                    CASE 
                        WHEN pilot_legs.flightlogno IS NULL OR pilot_legs.flightlogno = '' THEN CONCAT('empty-', pilot_legs.id)
                        ELSE pilot_legs.flightlogno
                    END
                ORDER BY pilot_legs.leg_out_time ASC
            )
        END as row_num
    FROM 
        pilot_legs
    LEFT JOIN pilot_info ON pilot_legs.pilotid=pilot_info.pilotid
    LEFT JOIN pilot_aircraft ON pilot_legs.aircraftid = pilot_aircraft.id
    LEFT JOIN legtype ON pilot_legs.legtype=legtype.id
    LEFT JOIN crewposition ON pilot_legs.crewposition=crewposition.id
    LEFT JOIN clientinfo ON pilot_info.custid = clientinfo.custid
    WHERE " . $pid . $legtype . $crewposition . 
    " AND DATE_FORMAT(pilot_legs.leg_out_time, '%Y/%m/%d') between '" . $from . "' and '" . $to . "' " . 
    $aircraft . $night . $scheduled . $custid . "
) pl
WHERE pl.row_num = 1
ORDER BY date(pl.leg_out_time) DESC;";	

	//echo $cmdtext;
		$query = $this->db->query($cmdtext);
        $res = $query->result();
		//print_r($res);
        $NewRes = array();
        foreach($res as $r)
        {
		$time1 =new DateTime($r->leg_out_time);
		$time2 = new DateTime($r->leg_in_time);
		$timediff = $time1->diff($time2);

		$hours = $timediff->h;
		$hours = $hours + ($timediff->days*24);
		$min=$timediff->i;
		$_time= $hours.':'.$min;

             $r->new_calculated_time = str_pad(intval($r->calculated_time / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($r->calculated_time / 60 - (intval($r->calculated_time / 60))) * 60), 2, "0",
                       STR_PAD_LEFT);

			//$r->new_calculated_time=$_time;
            $NewRes[] = $r;
        }
		//echo $cmdtext;
		//print_r($NewRes);
        return $NewRes;
    }
	/********
	Pilot pending status	
		 
	************/
	 public function getPassengerPendingLogBook($custid, $pid, $legtype, $crewposition, $from, $to, $aircraft, $type, $scheduled,$pilotStatus='')
    {
        //this is quite stupd
		$pid00=$pid;
        $night = "";
		$qpilotStatus = "  (pilot_legs.pilot_status is NULL or pilot_legs.pilot_status=0 or pilot_legs.pilot_status=1)  and "; 
		
		if($type==1)
			$qpilotStatus = "  (pilot_legs.pilot_status is NULL or pilot_legs.pilot_status=0 or pilot_legs.pilot_status=1 or  pilot_legs.pilot_status=2)  and "; 
		
		else 
			$qpilotStatus = "  (pilot_legs.pilot_status=1 or  pilot_legs.pilot_status is NULL   )  and ";
		
		if($pilotStatus!='')
		{ 
			$qpilotStatus = "  (pilot_legs.pilot_status=".$pilotStatus."  )  and ";
			
		}
		else 
		{
			}
		
        if($type=== "90 DAYS TO/LNG")
        {
            $night = " and pilot_legs.night=1 ";
        }
        if($aircraft != "" && $aircraft != "-1")
        {
            $aircraft = " and pilot_aircraft.id = ".$aircraft;
        }
        if($pid != "" && $pid != "-1")
        {
            $pid = ' pilot_legs.pilotid = '.$pid;
        }
        else
        {
            $pid = ' 1=1 ';
        }

        if($scheduled !== '')
        {
            $scheduled = " and IFNUll(pilot_legs.isschedule,0)=".$scheduled." ";
        }
        if($legtype == '')
        {
            $legtype = " and pilot_legs.legtype in ( select  legtype.id from legtype ,operatorlegtype where "
                    . " legtype.id = operatorlegtype.legtypeid and operatorlegtype.isactive=1 and "
                    . " operatorlegtype.operatorid = " . $custid . " union all select id from legtype where "
                    . " operatorid=" . $custid . " and isactive=1) ";
        }
        else
        {
            $legtype = " and pilot_legs.legtype = '" .$legtype."' ";
			//  $legtype = " and pilot_legs.legtype in ('".$legtype."') ";
			  //echo $legtype;
        }


        if($crewposition == '')
        {
            $crewposition = " and ( pilot_legs.crewposition in(select crewposition.id from crewposition, "
                    . "operatorcrewposition where crewposition.id = operatorcrewposition.crewpositionid and "
                    . " operatorcrewposition.isactive=1 and operatorcrewposition.operatorid = " . $custid .
                    " union all select id from crewposition where operatorid=". $custid . " and isactive=1)  or pilot_legs.crewposition is NULL) ";
        }
        else
        {
            $crewposition = " and pilot_legs.crewposition = '" .$crewposition."' ";
        }

        $custid = ' and pilot_legs.custid = '.$custid." ";
        $cmdtext = "select scheduleflightpassenger.name as passenger_name, scheduleflight.emailto,scheduleflight.pnotes,pilot_legs.id,pilot_legs.leg_out_time,pilot_legs.leg_off_time,pilot_legs.leg_on_time,pilot_legs.schedule_status,pilot_legs.pilot_status  ,pilot_legs._date, "
                . "pilot_legs.leg_in_time,pilot_legs.calculated_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_legs.takeofflanding,crewposition.type "
                . " as crewposition,pilot_legs.crewposition as crewpositionid,legtype.legtype,pilot_legs.legtype "
                . " as legtypeid, pilot_legs.instrumenttimes, pilot_info.firstname, pilot_info.lastname, "
                . " pilot_aircraft.aircrafttailnumber, pilot_aircraft.aircraft_type,pilot_legs.instrumentapproaches, "
                . " pilot_legs.holds, pilot_legs.tracking, pilot_legs.istentative,pilot_info.email,  clientinfo.rrnumber, pilot_info.pilotid, clientinfo.custid, " 
                . " clientinfo.companyname, clientinfo.haslogo, pilot_info.ids, pilot_legs.night, pilot_legs.isschedule,"
                . " pilot_legs.scheduleflightid,  pilot_legs.totalcycles, "
                . " clientinfo.logotest from pilot_legs left join pilot_info on " 
                . " pilot_legs.pilotid=pilot_info.pilotid left join scheduleflight on scheduleflight.id = pilot_legs.scheduleflightid   LEFT JOIN scheduleflightpassenger ON scheduleflight.id = scheduleflightpassenger.scheduleflightid AND scheduleflightpassenger.isleadpassenger = 1  left join pilot_aircraft on pilot_legs.aircraftid = "
                . "pilot_aircraft.id left join legtype on pilot_legs.legtype=legtype.id left join crewposition "
                . " on pilot_legs.crewposition=crewposition.id left join clientinfo  on pilot_info.custid = "
                . " clientinfo.custid where   ".$qpilotStatus.$pid.$legtype.$crewposition.
//				"  and DATEDIFF(leg_out_time, '".$from."')>=0  and DATEDIFF(leg_out_time, '".$to."')<=0 ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

             " and      DATE_FORMAT( pilot_legs.leg_out_time, '%Y/%m/%d %H:%i:%s') between '".$from."' and '".$to."' ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

	//echo $cmdtext;
		$query = $this->db->query($cmdtext);
        $res = $query->result();
		//print_r($res);
        $NewRes = array();
        foreach($res as $r)
        {
		$time1 =new DateTime($r->leg_out_time);
		$time2 = new DateTime($r->leg_in_time);
		$timediff = $time1->diff($time2);

		$hours = $timediff->h;
		$hours = $hours + ($timediff->days*24);
		$min=$timediff->i;
		$_time= $hours.':'.$min;

             $r->new_calculated_time = str_pad(intval($r->calculated_time / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($r->calculated_time / 60 - (intval($r->calculated_time / 60))) * 60), 2, "0",
                       STR_PAD_LEFT);

			//$r->new_calculated_time=$_time;
            $NewRes[] = $r;
        }
		//echo $cmdtext;
		///print_r($NewRes);
        return $NewRes;
    }
	
	
	 public function getPilotPendingLogBook($custid, $pid, $legtype, $crewposition, $from, $to, $aircraft, $type, $scheduled,$pilotStatus='')
    {
        //this is quite stupd
		$pid00=$pid;
        $night = "";
		$qpilotStatus = "  (pilot_legs.pilot_status is NULL or pilot_legs.pilot_status=0 or pilot_legs.pilot_status=1)  and "; 
		
		if($type==1)
			$qpilotStatus = "  (pilot_legs.pilot_status is NULL or pilot_legs.pilot_status=0 or pilot_legs.pilot_status=1 or  pilot_legs.pilot_status=2)  and "; 
		
			else 
			$qpilotStatus = "  (pilot_legs.pilot_status=1 or pilot_legs.pilot_status=0 or  pilot_legs.pilot_status is NULL   )  and ";
		if($pilotStatus!='')
		{ 
			$qpilotStatus = "  (pilot_legs.pilot_status=".$pilotStatus."  )  and ";
			
		}
		else 
		{
			}
		
        if($type=== "90 DAYS TO/LNG")
        {
            $night = " and pilot_legs.night=1 ";
        }
        if($aircraft != "" && $aircraft != "-1")
        {
            $aircraft = " and pilot_aircraft.id = ".$aircraft;
        }
        if($pid != "" && $pid != "-1")
        {
            $pid = ' pilot_legs.pilotid = '.$pid;
        }
        else
        {
            $pid = ' 1=1 ';
        }

        if($scheduled !== '')
        {
            $scheduled = " and IFNUll(pilot_legs.isschedule,0)=".$scheduled." ";
        }
        if($legtype == '')
        {
            $legtype = " and pilot_legs.legtype in ( select  legtype.id from legtype ,operatorlegtype where "
                    . " legtype.id = operatorlegtype.legtypeid and operatorlegtype.isactive=1 and "
                    . " operatorlegtype.operatorid = " . $custid . " union all select id from legtype where "
                    . " operatorid=" . $custid . " and isactive=1) ";
        }
        else
        {
            $legtype = " and pilot_legs.legtype = '" .$legtype."' ";
			//  $legtype = " and pilot_legs.legtype in ('".$legtype."') ";
			  //echo $legtype;
        }


        if($crewposition == '')
        {
            $crewposition = " and ( pilot_legs.crewposition in(select crewposition.id from crewposition, "
                    . "operatorcrewposition where crewposition.id = operatorcrewposition.crewpositionid and "
                    . " operatorcrewposition.isactive=1 and operatorcrewposition.operatorid = " . $custid .
                    " union all select id from crewposition where operatorid=". $custid . " and isactive=1)  or pilot_legs.crewposition is NULL) ";
        }
        else
        {
            $crewposition = " and pilot_legs.crewposition = '" .$crewposition."' ";
        }

        $custid = ' and pilot_legs.custid = '.$custid." ";
        $cmdtext = "select pilot_legs.id,pilot_legs.leg_out_time,pilot_legs.leg_off_time,pilot_legs.leg_on_time,pilot_legs.schedule_status,pilot_legs.pilot_status  ,pilot_legs._date, "
                . "pilot_legs.leg_in_time,pilot_legs.calculated_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_legs.takeofflanding,crewposition.type "
                . " as crewposition,pilot_legs.crewposition as crewpositionid,legtype.legtype,pilot_legs.legtype "
                . " as legtypeid, pilot_legs.instrumenttimes, pilot_info.firstname, pilot_info.lastname, "
                . " pilot_aircraft.aircrafttailnumber, pilot_aircraft.aircraft_type,pilot_legs.instrumentapproaches, "
                . " pilot_legs.holds, pilot_legs.tracking, pilot_legs.istentative,pilot_info.email,  clientinfo.rrnumber, pilot_info.pilotid, clientinfo.custid, " 
                . " clientinfo.companyname, clientinfo.haslogo, pilot_info.ids, pilot_legs.night, pilot_legs.isschedule,"
                . " pilot_legs.scheduleflightid,  pilot_legs.totalcycles, "
                . " clientinfo.logotest from pilot_legs left join pilot_info on "
                . " pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft on pilot_legs.aircraftid = "
                . "pilot_aircraft.id left join legtype on pilot_legs.legtype=legtype.id left join crewposition "
                . " on pilot_legs.crewposition=crewposition.id left join clientinfo  on pilot_info.custid = "
                . " clientinfo.custid where   ".$qpilotStatus.$pid.$legtype.$crewposition.
//				"  and DATEDIFF(leg_out_time, '".$from."')>=0  and DATEDIFF(leg_out_time, '".$to."')<=0 ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

             " and      DATE_FORMAT( pilot_legs.leg_out_time, '%Y/%m/%d') between '".$from."' and '".$to."' ".$aircraft.$night.$scheduled.$custid. " order by pilot_legs.id DESC";

	//echo $cmdtext;
		$query = $this->db->query($cmdtext);
        $res = $query->result();
		//print_r($res);
        $NewRes = array();
        foreach($res as $r)
        {
		$time1 =new DateTime($r->leg_out_time);
		$time2 = new DateTime($r->leg_in_time);
		$timediff = $time1->diff($time2);

		$hours = $timediff->h;
		$hours = $hours + ($timediff->days*24);
		$min=$timediff->i;
		$_time= $hours.':'.$min;

             $r->new_calculated_time = str_pad(intval($r->calculated_time / 60), 2, "0", STR_PAD_LEFT) . ":"
                       . str_pad(round(($r->calculated_time / 60 - (intval($r->calculated_time / 60))) * 60), 2, "0",
                       STR_PAD_LEFT);

			//$r->new_calculated_time=$_time;
            $NewRes[] = $r;
        }
		//echo $cmdtext;
		///print_r($NewRes);
        $this->_attachFullRouteToScheduledRows($NewRes);
        return $NewRes;
    }

    /**
     * Build display chain "DEP > … > ARR" for scheduled trips (multi-leg).
     * Uses schedule_trip_legs; falls back to scheduled pilot_legs if no trip rows.
     *
     * @param array $rows Query result rows (stdClass), mutated with ->full_route
     */
    private function _attachFullRouteToScheduledRows(array $rows)
    {
        $sfIds = [];
        foreach ($rows as $r) {
            $sid = isset($r->scheduleflightid) ? (int) $r->scheduleflightid : 0;
            if ($sid > 0) {
                $sfIds[$sid] = true;
            }
        }
        foreach ($rows as $r) {
            $r->full_route = '';
        }
        if (empty($sfIds)) {
            return;
        }
        $idsList = implode(',', array_map('intval', array_keys($sfIds)));
        $routeMap = [];

        $q = $this->db->query(
            'SELECT scheduleflightid, from_location, to_location, id FROM schedule_trip_legs '
            . 'WHERE scheduleflightid IN (' . $idsList . ') ORDER BY scheduleflightid ASC, id ASC'
        );
        $bySf = [];
        foreach ($q->result() as $row) {
            $sid = (int) $row->scheduleflightid;
            if (!isset($bySf[$sid])) {
                $bySf[$sid] = [];
            }
            $bySf[$sid][] = $row;
        }
        foreach ($bySf as $sid => $legs) {
            $chain = $this->_buildAirportChainFromTripLegs($legs);
            if ($chain !== '') {
                $routeMap[$sid] = $chain;
            }
        }

        $missing = array_diff(array_keys($sfIds), array_keys($routeMap));
        if (!empty($missing)) {
            $missList = implode(',', array_map('intval', $missing));
            $plQ = $this->db->query(
                'SELECT scheduleflightid, departure_airport, arrival_airport, leg_out_time, id '
                . 'FROM pilot_legs WHERE scheduleflightid IN (' . $missList . ') AND IFNULL(isschedule,0)=1 '
                . 'ORDER BY scheduleflightid ASC, leg_out_time ASC, id ASC'
            );
            $byPl = [];
            foreach ($plQ->result() as $row) {
                $sid = (int) $row->scheduleflightid;
                if (!isset($byPl[$sid])) {
                    $byPl[$sid] = [];
                }
                $byPl[$sid][] = $row;
            }
            foreach ($missing as $sid) {
                if (empty($routeMap[$sid]) && !empty($byPl[$sid])) {
                    $routeMap[$sid] = $this->_buildAirportChainFromPilotLegs($byPl[$sid]);
                }
            }
        }

        foreach ($rows as $r) {
            $sid = isset($r->scheduleflightid) ? (int) $r->scheduleflightid : 0;
            if ($sid > 0 && !empty($routeMap[$sid])) {
                $r->full_route = $routeMap[$sid];
            }
        }
    }

    /**
     * @param array $legs rows with from_location, to_location
     * @return string e.g. "MIA > MCO > MIA"
     */
    private function _buildAirportChainFromTripLegs(array $legs)
    {
        $chain = [];
        foreach ($legs as $leg) {
            $f = trim((string) ($leg->from_location ?? ''));
            $t = trim((string) ($leg->to_location ?? ''));
            if ($f === '' && $t === '') {
                continue;
            }
            if (empty($chain)) {
                if ($f !== '') {
                    $chain[] = $f;
                }
            } elseif ($f !== '' && end($chain) !== $f) {
                $chain[] = $f;
            }
            if ($t !== '') {
                $chain[] = $t;
            }
        }
        return implode(' > ', $chain);
    }

    /**
     * @param array $legs rows with departure_airport, arrival_airport
     * @return string e.g. "MIA > MCO > MIA"
     */
    private function _buildAirportChainFromPilotLegs(array $legs)
    {
        $chain = [];
        foreach ($legs as $leg) {
            $f = trim((string) ($leg->departure_airport ?? ''));
            $t = trim((string) ($leg->arrival_airport ?? ''));
            if ($f === '' && $t === '') {
                continue;
            }
            if (empty($chain)) {
                if ($f !== '') {
                    $chain[] = $f;
                }
            } elseif ($f !== '' && end($chain) !== $f) {
                $chain[] = $f;
            }
            if ($t !== '') {
                $chain[] = $t;
            }
        }
        return implode(' > ', $chain);
    }
	
	/***********/
    public function delete($id)
    {
		$this->db->delete("pilot_currency", "legid = ".$id);
		$this->db->delete("pilot_duty_times", "flightlegid = ".$id);
         return $this->db->delete("pilot_legs", "id = ".$id);
    }


    public function getScheduledFlightTimes($custid, $pilotid)
    {

        $clause = " where pl.pilotid in (select pilotid from pilot_info where custid = ".$custid.") ";
        if($pilotid != '' && $pilotid != null)
        {
            $clause = " where pl.pilotid = ".$pilotid."  ";
        }

        $cmdtext = "SELECT concat(p.firstname , ' ' , p.lastname ) pilotname,pl.*   FROM pilot_legs pl  inner join pilot_info p "
                . "  on pl.pilotid=p.pilotid ".$clause." ORDER BY pl.scheduled_leg_out_time";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }

      public function getScheduledFlightName_Data($custid, $pilotid)
    {

        $clause = "  pilot_legs.pilotid in (select pilotid from pilot_info where custid = ".$custid.") ";
        if($pilotid != '' && $pilotid != null)
        {
            $clause = "  pilot_legs.pilotid = ".$pilotid."  ";
        }
		/*
        $cmdtext = "select pilot_legs.id,pilot_legs.scheduleflightid,pilot_legs.leg_out_time,pilot_legs.leg_off_time,"
                . "pilot_legs.leg_on_time,pilot_legs.leg_in_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes,  pilot_info.firstname, pilot_info.lastname, "
                . "pilot_aircraft.aircrafttailnumber, pilot_info.pilotid, clientinfo.custid , pilot_info.ids, "
                . "sf.noofpassengers  from pilot_legs pilot_legs left join pilot_info pilot_info on "
                . "pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft pilot_aircraft on "
                . "pilot_legs.aircraftid=pilot_aircraft.id left join legtype legtype on "
                . "pilot_legs.legtype=legtype.id left join crewposition crewposition on pilot_legs.crewposition="
                . "crewposition.id left join clientinfo clientinfo on pilot_info.custid=clientinfo.custid   "
                . "inner join scheduleflight sf on sf.captain = pilot_legs.pilotid and sf.aircraftid = "
                . "pilot_legs.aircraftid and sf.leavingat = pilot_legs.leg_out_time and pilot_legs.departure_airport"
                . " = sf.depart   where ".$clause." and pilot_legs.isschedule=1 and "
                . "TIMESTAMPDIFF(Day,DATE_ADD( now(), INTERVAL +6 Month),pilot_legs.leg_out_time)>=0 and "
                . "(pilot_aircraft.active=1 or aircraft_type='pilot specified') and pilot_legs.crewposition "
                . "in(select crewposition.id from crewposition,operatorcrewposition where crewposition.id = "
                . "operatorcrewposition.crewpositionid    and operatorcrewposition.isactive=1 and "
                . "operatorcrewposition.operatorid = ".$custid." union all select id from crewposition where operatorid=2 and "
                . "isactive=1) and pilot_legs.legtype in ( select  legtype.id from legtype ,operatorlegtype where"
                . " legtype.id = operatorlegtype.legtypeid and operatorlegtype.isactive=1 and "
                . "operatorlegtype.operatorid = ".$custid." union all select id from legtype where operatorid=".
                $custid." and isactive=1)"
                . "order by clientinfo.custid ,pilot_legs.leg_out_time desc";
        */
		/*
 commented on 14/11/2024 
		$cmdtext = "select pilot_legs.id,pilot_legs.scheduleflightid,pilot_legs.leg_out_time,pilot_legs.leg_off_time,"
                . "pilot_legs.leg_on_time,pilot_legs.leg_in_time,pilot_legs.departure_airport, "
                . "pilot_legs.arrival_airport, pilot_legs.notes,  pilot_info.firstname, pilot_info.lastname, "
                . "pilot_aircraft.aircrafttailnumber, pilot_info.pilotid, clientinfo.custid , pilot_info.ids, "
                . "sf.noofpassengers  from pilot_legs pilot_legs left join pilot_info pilot_info on "
                . "pilot_legs.pilotid=pilot_info.pilotid left join pilot_aircraft pilot_aircraft on "
                . "pilot_legs.aircraftid=pilot_aircraft.id left join legtype legtype on "
                . "pilot_legs.legtype=legtype.id left join crewposition crewposition on pilot_legs.crewposition="
                . "crewposition.id left join clientinfo clientinfo on pilot_info.custid=clientinfo.custid   "
                . "inner join scheduleflight sf on sf.captain = pilot_legs.pilotid and sf.aircraftid = "
                . "pilot_legs.aircraftid and sf.leavingat = pilot_legs.leg_out_time and pilot_legs.departure_airport"
                . " = sf.depart   where ".$clause." and pilot_legs.isschedule=1 and "
                . "(pilot_legs.leg_out_time  BETWEEN NOW() AND NOW()+INTERVAL 6 MONTH) and "
                . "(pilot_aircraft.active=1 or aircraft_type='pilot specified') and pilot_legs.crewposition "
                . "in(select crewposition.id from crewposition,operatorcrewposition where crewposition.id = "
                . "operatorcrewposition.crewpositionid    and operatorcrewposition.isactive=1 and "
                . "operatorcrewposition.operatorid = ".$custid." union all select id from crewposition where operatorid= ".$custid." and "
                . "isactive=1) and pilot_legs.legtype in ( select  legtype.id from legtype ,operatorlegtype where"
                . " legtype.id = operatorlegtype.legtypeid and operatorlegtype.isactive=1 and "
                . "operatorlegtype.operatorid = ".$custid." union all select id from legtype where operatorid=".
                $custid." and isactive=1)"
                . "order by clientinfo.custid ,pilot_legs.leg_out_time desc"; */
       // echo $cmdtext;
	  /*  $cmdtext = "SELECT DISTINCT pilot_legs.id, pilot_legs.scheduleflightid, pilot_legs.leg_out_time, pilot_legs.leg_off_time, "
    . "pilot_legs.leg_on_time, pilot_legs.leg_in_time, pilot_legs.departure_airport, "
    . "pilot_legs.arrival_airport, pilot_legs.notes, pilot_info.firstname, pilot_info.lastname, "
    . "pilot_aircraft.aircrafttailnumber, pilot_info.pilotid, clientinfo.custid, pilot_info.ids, "
    . "sf.noofpassengers FROM pilot_legs pilot_legs "
    . "LEFT JOIN pilot_info pilot_info ON pilot_legs.pilotid = pilot_info.pilotid "
    . "LEFT JOIN pilot_aircraft pilot_aircraft ON pilot_legs.aircraftid = pilot_aircraft.id "
    . "LEFT JOIN legtype legtype ON pilot_legs.legtype = legtype.id "
    . "LEFT JOIN crewposition crewposition ON pilot_legs.crewposition = crewposition.id "
    . "LEFT JOIN clientinfo clientinfo ON pilot_info.custid = clientinfo.custid "
    . "INNER JOIN scheduleflight sf ON sf.captain = pilot_legs.pilotid "
    . "AND sf.aircraftid = pilot_legs.aircraftid "
    . "AND sf.leavingat = pilot_legs.leg_out_time "
    . "AND pilot_legs.departure_airport = sf.depart "
    . "WHERE " . $clause . " "
    . "AND pilot_legs.isschedule = 1 "
    . "AND (DATE(pilot_legs.leg_out_time) BETWEEN CURDATE() AND NOW() + INTERVAL 6 MONTH) "
    . "AND (pilot_aircraft.active = 1 OR aircraft_type = 'pilot specified') "
    . "AND pilot_legs.crewposition IN ("
    . "SELECT crewposition.id FROM crewposition, operatorcrewposition "
    . "WHERE crewposition.id = operatorcrewposition.crewpositionid "
    . "AND operatorcrewposition.isactive = 1 "
    . "AND operatorcrewposition.operatorid = " . $custid . " "
    . "UNION ALL "
    . "SELECT id FROM crewposition "
    . "WHERE operatorid = " . $custid . " AND isactive = 1) "
    . "AND pilot_legs.legtype IN ("
    . "SELECT legtype.id FROM legtype, operatorlegtype "
    . "WHERE legtype.id = operatorlegtype.legtypeid "
    . "AND operatorlegtype.isactive = 1 "
    . "AND operatorlegtype.operatorid = " . $custid . " "
    . "UNION ALL "
    . "SELECT id FROM legtype "
    . "WHERE operatorid = " . $custid . " AND isactive = 1) "
    . "ORDER BY clientinfo.custid, pilot_legs.leg_out_time DESC"; */
$pilotFilter = '';
$clause = " pl.pilotid IN (
    SELECT pilotid FROM pilot_info WHERE custid = " . (int)$custid . "
)";

if (!empty($pilotid)) { // specific pilot selected
    $pilotFilter = " AND pl.pilotid = " . (int)$pilotid;
}
/* $cmdtext = "
SELECT DISTINCT
    pl.id AS leg_id,
    pl.scheduleflightid,
    pl.leg_out_time,
    pl.leg_off_time,
    pl.leg_on_time,
    pl.leg_in_time,
    pl.departure_airport,
    pl.arrival_airport,
    pl.notes,
    pi.pilotid,
    pi.firstname,
    pi.lastname

FROM pilot_legs pl
LEFT JOIN pilot_info pi
    ON pl.pilotid = pi.pilotid

WHERE
    $clause
    AND pl.isschedule = 1
    AND pl.pilot_status = 1
    

ORDER BY
    pi.lastname,
    pl.leg_out_time DESC
"; */
$pilotFilter = '';
if (!empty($pilotid)) { // specific pilot selected
    $pilotFilter = " AND pl.pilotid = " . (int)$pilotid;
}

$cmdtext = "
SELECT
    pl.id AS leg_id,
    pl.scheduleflightid,
    pl.leg_out_time,
    pl.leg_off_time,
    pl.leg_on_time,
    pl.leg_in_time,
    pl.departure_airport,
    pl.arrival_airport,
    pl.notes,
 pl.pilot_status,
    pi.pilotid,
    pi.firstname,
    pi.lastname,

    CONCAT(
        MIN(stl.from_location),
        ' > ',
        GROUP_CONCAT(stl.to_location ORDER BY stl.id SEPARATOR ' > ')
    ) AS trip_route

FROM pilot_legs pl

LEFT JOIN pilot_info pi
    ON pl.pilotid = pi.pilotid

LEFT JOIN schedule_trip_legs stl
    ON stl.scheduleflightid = pl.scheduleflightid

WHERE
    $clause
    AND pl.isschedule = 1
   
    $pilotFilter

GROUP BY
    pl.id

ORDER BY
    pi.lastname,
    pl.leg_out_time DESC
";

//echo $cmdtext;
		$query = $this->db->query($cmdtext);
        return $query->result();
    }
   public function aircraftInfoFromPilotLeg($id)
    {
        $cmdtext = "select pl.id as PilotLegID,pl.calculated_time,pa.id as AircraftID, pa.initialtime,"
                . "pa.trackmaintenancetime from pilot_aircraft as pa,pilot_legs as pl where pl.aircraftiD "
                . "=pa.iD and pl.id =".$id;
        $query = $this->db->query($cmdtext);
        return $query->row_array();
    }

    public function getLimitByDate($pid, $month, $year)
    {
        $cmdtext =  "select ifNull(sum(calculated_time)/60,0.00) as sumtime from pilot_legs where pilotid =  ".$pid.
                    " and month(leg_off_time) = ".(int)$month.
                    " and year(leg_off_time) = ".$year;
        $query = $this->db->query($cmdtext);
        return number_format((float)$query->row()->sumtime, 1, '.', ''); //changed to 1for decimal position
    }
	public function checkSlotAvailable($dleave,$darrival,$capt,$aircraft='')
	{

		$cmdFlightSlot="SELECT * FROM `pilot_legs` where (	pilotid=".$capt." and isschedule=0) and (('".$dleave."' BETWEEN leg_out_time AND leg_in_time) OR ('".$darrival."' BETWEEN leg_out_time AND leg_in_time) OR (leg_out_time  BETWEEN '".$dleave."' AND '".$darrival."') OR (leg_in_time BETWEEN '".$darrival."' AND '".$dleave."') ) ORDER BY `pilot_legs`.`id` DESC";

		///echo $cmdFlightSlot;

		$query = $this->db->query($cmdFlightSlot);
		return $query->row();
    }
}
