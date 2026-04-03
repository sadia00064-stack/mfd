<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of aircraft
 *
 * @author CLASSIC
 */
class AircraftModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
	public function getByID($id)
	{
		
		 $query = $this->db->get_where("pilot_aircraft", array('id'=>$id));
        return $query->result();
		
	}
  public function get_operations($aircraft_id) {
        return $this->db->where('aircraft_id', $aircraft_id)
                        ->get('aircraft_operations')
                        ->result_array();
    }
    public function getView()
    {
        $query = $this->db->get("vw_admaircrafts");
        return $query->result();
    }

    public function getPilotAircraftsClause($clause)
    {
        $query = $this->db->get_where("pilot_aircraft", $clause);
        return $query->result();
    }


    public function getAircraftAdjustByID($id)
    {
        $cmdtext = "Select pa.*, IFNull(lo.max_leg_off,'1900/1/1') max_leg_off, IFNull(pa.status, 'Good') nstatus, "
                . " tc.totalCycles from "
                . "pilot_aircraft pa left outer join (SELECT aircraftid,  max(leg_off_time) max_leg_off "
                . "FROM pilot_legs group by aircraftid ) lo on pa.id = lo.aircraftid ".
                " left outer join (select aircraftid, count(*) as totalCycles from pilot_legs group by aircraftid) tc"
                . " on pa.id = tc.aircraftid ".
                " where pa.id=".$id;
        $query = $this->db->query($cmdtext);
        return $query->row();
    }
	
	public function getAircraftMel($custId,$airc='')
    {
		$cmdtext="SELECT aircraft_mel.*,pilot_aircraft.aircrafttailnumber FROM `aircraft_mel` left join pilot_aircraft on 
aircraft_mel.aircraftid=pilot_aircraft.id where     aircraft_mel.custid=".$custId;
       
	   $query = $this->db->query($cmdtext);
        return $query->result();
	}
    public function getPilotAircraftMapping($custid, $active, $archived)
    {
        $cmdtext = "Select pa.*, IFNull(lo.max_leg_off,'1900/1/1') max_leg_off, IFNull(pa.status, 'Good') nstatus from "
                . "pilot_aircraft pa left outer join (SELECT aircraftid,  max(leg_off_time) max_leg_off "
                . "FROM pilot_legs group by aircraftid ) lo on pa.id = lo.aircraftid ".
                " where pa.active=".$active." and pa.isarchived=".$archived." and pa.custid = " .$custid;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getAircraftList($custid, $archived)
    {
    /*     $cmdtext = "Select pa.*, IFNull(lo.max_leg_off,'1900/1/1') max_leg_off, IFNull(pa.status, 'Good') nstatus, "
                . " iFNull(tc.totalCycles,0) totalCycles from "
                . "pilot_aircraft pa left outer join (SELECT aircraftid,  max(leg_off_time) max_leg_off "
                . "FROM pilot_legs group by aircraftid ) lo on pa.id = lo.aircraftid ".
                " left outer join (select aircraftid, count(*) as totalCycles from pilot_legs group by aircraftid) tc"
                . " on pa.id = tc.aircraftid ".
                " where pa.isarchived=".$archived." and pa.custid = " .$custid; */
		$cmdtext = "SELECT 
                pa.*, 
                IFNULL(lo.max_leg_off, '1900/1/1') max_leg_off, 
                IFNULL(pa.status, 'Good') nstatus, 
                IFNULL(tc.totalCycles, 0) totalCycles, 
                IFNULL(op.operations, '') as operations
            FROM pilot_aircraft pa 
            LEFT OUTER JOIN (
                SELECT aircraftid, MAX(leg_off_time) max_leg_off 
                FROM pilot_legs 
                GROUP BY aircraftid 
            ) lo ON pa.id = lo.aircraftid 
            LEFT OUTER JOIN (
                SELECT aircraftid, COUNT(*) as totalCycles 
                FROM pilot_legs where scheduleflightid is Null
                GROUP BY aircraftid
            ) tc ON pa.id = tc.aircraftid 
            LEFT OUTER JOIN (
                SELECT aircraft_id, GROUP_CONCAT(operation_name SEPARATOR ', ') as operations 
                FROM aircraft_operations 
                GROUP BY aircraft_id
            ) op ON pa.id = op.aircraft_id 
            WHERE pa.isarchived = $archived AND pa.custid = $custid";

        $query = $this->db->query($cmdtext);
        return $query->result();
    }
    public function insertPilotAircraft($data)
    {
        $this->db->insert('pilot_aircraft',$data);
        return $this->db->insert_id();
    }



    public function InsertAircraftReminder($data)
    {
        $this->db->insert('aircraftreminders',$data);
        return $this->db->insert_id();
    }


  public function InsertAircraftMEL($data)
    {
        $this->db->insert('aircraft_mel',$data);
        return $this->db->insert_id();
    }


    public function UpdateAircraftReminder($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("aircraftreminders",$data);
    }


    public function DeleteAircraftReminder($id)
    {
        $this->db->delete("aircraftreminders", "id = ".$id);
    }
    public function UpdateAircraftStatus($flag, $id)
    {
        $cmdtext = "Update pilot_aircraft set active = ? where id = ? ";
        return $this->db->query($cmdtext, array( ($flag==1?0:1), $id));

    }

    public function GetAllAircraftRemindersByCustID2($custid, $reportid)
    {
        $this->db->query('SET @rn1 = 0; ');
        $this->db->query('SET @rn2 = 0;');
        $cmdtext = "select ct.aircrafttailnumber, ct.type, ct.duedate, cs.hourcompliedwith from  ".
                "( Select pa.aircrafttailnumber, ar.type, MIN(duedate) as duedate, (@rn1:=@rn1+1 )  rn FROM aircraftreminders ".
                " ar, pilot_aircraft pa where custid = ?  and ar.aircraftid = pa.id and ar.reportid = ? AND pa.isarchived ".
                " = 0 AND frequencytype LIKE '%Date%' GROUP BY pa.aircrafttailnumber, ar.type, ar.frequencytype, ar.duedate , ".
                " custid, pa.isarchived, pa.id,  pa.aircrafttailnumber ORDER by pa.aircrafttailnumber ) as ct Left Outer JOIN ".
                "(SELECT pa.aircrafttailnumber, CONCAT(ar.type, '                 ', ar.hourcompliedwith) as hourcompliedwith, ".
                " (@rn2:=@rn2+1 )  rn FROM aircraftreminders ar Left outer Join pilot_aircraft pa on  ar.aircraftid = pa.id where custid = ?  and  ".
                "   ar.reportid = ? AND pa.isarchived = 0 AND ar.frequencytype = 'Hours'  ORDER by pa.aircrafttailnumber)".
                "  cs on ct.aircrafttailnumber = cs.aircrafttailnumber where ct.rn = 1 and cs.rn = 1";
        $query = $this->db->query($cmdtext, array($custid, $reportid, $custid, $reportid));
        return $query->result_array();

    }

    public function GetAllAircraftRemindersByCustID3($custid, $reportid,$limit='')
    {
        $l='';
        if($limit!='')
		$l="limit ".$limit;
        $this->db->query('SET @rn1 = 0; ');
        $this->db->query('SET @rn2 = 0;');
        $cmdtext = "select ct.aircrafttailnumber, ct.type, ct.duedate, cs.hourcompliedwith from  ".
                "( Select pa.aircrafttailnumber, ar.type, MIN(duedate) as duedate, (@rn1:=@rn1+1 )  rn FROM aircraftreminders ".
                " ar, pilot_aircraft pa where custid = ?  and ar.aircraftid = pa.id and ar.reportid = ? AND pa.isarchived ".
                " = 0  GROUP BY pa.aircrafttailnumber, ar.type, ar.frequencytype, ar.duedate , ".
                " custid, pa.isarchived, pa.id,  pa.aircrafttailnumber ORDER by pa.aircrafttailnumber ) as ct Left Outer JOIN ".
                "(SELECT pa.aircrafttailnumber, CONCAT(ar.type, '                 ', ar.hourcompliedwith) as hourcompliedwith, ".
                " (@rn2:=@rn2+1 )  rn FROM aircraftreminders ar Left outer Join pilot_aircraft pa on  ar.aircraftid = pa.id where custid = ?  and  ".
                "   ar.reportid = ? AND pa.isarchived = 0  and ar.id = ("
                . "select Max(id) From aircraftreminders where aircraftid = pa.id and frequencytype = 'Hours' )  "
                . "ORDER by pa.aircrafttailnumber)".
                "  cs on ct.aircrafttailnumber = cs.aircrafttailnumber  ".$l;
        $query = $this->db->query($cmdtext, array($custid, $reportid, $custid, $reportid));
        return $query->result_array();

    }

    // public function GetAllAircraftReminderForDashBoard($custid, $reportid,$limit='')
    // {
    //     $l='';
    //     if($limit!='')
	// 	$l="limit ".$limit;
    //     $this->db->query('SET @rn1 = 0; ');
    //     $this->db->query('SET @rn2 = 0;');
    //     $cmdtext = "select ct.aircrafttailnumber, ct.type, ct.duedate, cs.hourcompliedwith, ".
    //                 " TIMESTAMPDIFF(Day,date(now()),date(ct.duedate)) as daystildue  from  ".
    //                 "( Select pa.aircrafttailnumber, ar.type, MIN(duedate) as duedate, (@rn1:=@rn1+1 )  rn FROM aircraftreminders ".
    //                 " ar, pilot_aircraft pa where custid = ?  and ar.aircraftid = pa.id and ar.reportid = ? AND pa.isarchived ".
    //                 " = 0  GROUP BY pa.aircrafttailnumber, ar.type, ar.frequencytype, ar.duedate , ".
    //                 " custid, pa.isarchived, pa.id,  pa.aircrafttailnumber ORDER by pa.aircrafttailnumber ) as ct Left Outer JOIN ".
    //                 "(SELECT pa.aircrafttailnumber, CONCAT(ar.type, '                 ', ar.hourcompliedwith) as hourcompliedwith, ".
    //                 " (@rn2:=@rn2+1 )  rn FROM aircraftreminders ar Left outer Join pilot_aircraft pa on  ar.aircraftid = pa.id where custid = ?  and  ".
    //                 "   ar.reportid = ? AND pa.isarchived = 0  and ar.id = ("
    //                 . "select Max(id) From aircraftreminders where aircraftid = pa.id and frequencytype = 'Hours' )  "
    //                 . "ORDER by pa.aircrafttailnumber)".
    //                 "  cs on ct.aircrafttailnumber = cs.aircrafttailnumber  ".
    //                 " and ( (TIMESTAMPDIFF(Day,date(now()),date(ct.duedate)) BETWEEN 1 AND 15 ) ".
    //                 "  OR TIMESTAMPDIFF(Day,date(now()),date(ct.duedate))  <= 0 ) ";
    //                 $l;
    //     $query = $this->db->query($cmdtext, array($custid, $reportid, $custid, $reportid));
    //     return $query->result_array();

    // }
	
	public function getAircraft($custid,$id)
	{
		
		 $query = $this->db->get_where("pilot_aircraft", array('custid'=>$custid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
		
	}
    public function getAircraftDrp_WithValue($custid, $name, $value, $action,$text="Select")
    {
        $aircrafts = '<select onchange="'.$action.'" name = "'.$name.'" id="'.$name.'" class="form-control" >';
        $query = $this->db->get_where("pilot_aircraft", array('custid'=>$custid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
        $aircrafts .= '<option value="-1">'.$text.'</option>';
        foreach($result as $r)
        {

            //selected="selected"
            if($r->id === $value )
            {
                $aircrafts .= '<option value="'.$r->id.'"  data-legtype="' . $r->legtype . '" selected="selected">'.$r->aircrafttailnumber.'</option>';
            }
            else
            {
                $aircrafts .= '<option   data-legtype="' . $r->legtype . '" value="'.$r->id.'">'.$r->aircrafttailnumber.'</option>';
            }
        }
        $aircrafts .= '</select>';
        return $aircrafts;
    }

    /**
     * Multi-select aircraft dropdown for currency (applies to multiple aircraft).
     * $selectedIds: comma-separated string "1,2,3" or single "1", or empty string.
     *
     * @param int $custid
     * @param string $name e.g. 'drpAircraft'
     * @param string $selectedIds comma-separated aircraft IDs
     * @param string $action onchange handler (optional)
     * @param string $text placeholder
     * @return string HTML select with multiple attribute
     */
    public function getAircraftDrpMulti_WithValue($custid, $name, $selectedIds, $action = '', $text = 'Select aircraft...')
    {
        $ids = array_filter(array_map('trim', explode(',', (string) $selectedIds)));
        $aircrafts = '<select name="' . $name . '[]" id="' . $name . '" class="form-control select2-multi" multiple="multiple" '
            . ($action ? 'onchange="' . $action . '"' : '') . '>';
        $query = $this->db->get_where('pilot_aircraft', array('custid' => $custid, 'active' => 1, 'isarchived' => 0));
        $result = $query->result();
        foreach ($result as $r) {
            $sel = in_array((string) $r->id, $ids) ? ' selected="selected"' : '';
            $aircrafts .= '<option value="' . (int) $r->id . '"' . $sel . '>' . htmlspecialchars($r->aircrafttailnumber) . '</option>';
        }
        $aircrafts .= '</select>';
        return $aircrafts;
    }

  public function getAircraftDrpDescp_WithValue($custid, $name, $value, $action,$text="Select")
    {
        $aircrafts = '<select onchange="'.$action.'" name = "'.$name.'" id="'.$name.'" class="form-control" value="'.$value.'" >';
        $query = $this->db->get_where("pilot_aircraft", array('custid'=>$custid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
        $aircrafts .= '<option value="-1">'.$text.'</option>';
        foreach($result as $r)
        {

            //selected="selected"
            if($r->id === $value )
            {
                $aircrafts .= '<option value="'.$r->aircrafttailnumber.'"  data-legtype="' . $r->legtype . '" selected="selected">'.$r->aircrafttailnumber.'</option>';
            }
            else
            {
                $aircrafts .= '<option   data-legtype="' . $r->legtype . '" value="'.$r->aircrafttailnumber.'">'.$r->aircrafttailnumber.'</option>';
            }
        }
        $aircrafts .= '</select>';
        return $aircrafts;
    }
    public function getAircraftDrp2_WithValue($custid, $name, $value, $action)
    {
        $aircrafts = '<select onchange="'.$action.'" name = "'.$name.'" id="'.$name.'" class="form-control" value="'.$value.'" >';
        $query = $this->db->get_where("pilot_aircraft", array('custid'=>$custid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
        foreach($result as $r)
        {

            //selected="selected"
            if($r->id === $value )
            {
                $aircrafts .= '<option value="'.$r->id.'" selected="selected">'.$r->aircrafttailnumber.'</option>';
            }
            else
            {
                $aircrafts .= '<option value="'.$r->id.'">'.$r->aircrafttailnumber.'</option>';
            }
        }
        $aircrafts .= '</select>';
        return $aircrafts;
    }



    public function getAircraftDrpName_WithValue($custid, $name, $value, $action,$text="Select")
    {
        $aircrafts = '<select onchange="'.$action.'" name = "'.$name.'" id="'.$name.'" class="form-control" value="'.$value.'" >';
        $query = $this->db->get_where("pilot_aircraft", array('custid'=>$custid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
        $aircrafts .= '<option value="">'.$text.'</option>';
        foreach($result as $r)
        {

            //selected="selected"
            if($r->aircrafttailnumber === $value )
            {
                $aircrafts .= '<option value="'.$r->aircrafttailnumber.'" selected="selected">'.$r->aircrafttailnumber.'</option>';
            }
            else
            {
                $aircrafts .= '<option value="'.$r->aircrafttailnumber.'">'.$r->aircrafttailnumber.'</option>';
            }
        }
        $aircrafts .= '</select>';
        return $aircrafts;
    }
    public function getAircraftRemindersByClause($clause)
    {
        $query = $this->db->get_where("aircraftreminders", $clause);
        return $query->result();
    }
    public function getAircraftType_Drp($name)
    {
        $res = '<select class="form-control" name="'.$name.'" id="'.$name.'"> '.
                '<option value="1">Single Engine</option>'.
                '<option value="2">Light Twin</option>'.
                '<option value="3">Jet</option>'.
                '<option value="4">Any</option>'.
                '</select>';
        return $res;
    }

    public function getInspectionType_Drp($name)
    {
        $res = '<select class="form-control" name="'.$name.'" id="'.$name.'"> '.
                    '<option value="-1">Select..</option>'.
                    '<option value="Annual Inspection">Annual Inspection</option>'.
                    '<option value="100 Hour Inspection">100 Hour Inspection</option>'.
                    '<option value="Avionics Inspection">Avionics Inspection</option>'.
                    '<option value="ELT Battery">ELT Battery</option>'.
                    '<option value="Left Engine">Left Engine</option>'.
                    '<option value="Right Engine">Right Engine</option>'.
                    '<option value="Left Propeller">Left Propeller</option>'.
                    '<option value="Right Propeller">Right Propeller</option>'.
                    '<option value="Left Governor">Left Governor</option>'.
                    '<option value="Right Governor">Right Governor</option>'.
                    '<option value="Transponder #1">Transponder #1</option>'.
                    '<option value="Transponder #2">Transponder #2</option>'.
                    '<option value="Altimeter (left) & Encoder Check">Altimeter (left) & Encoder Check</option>'.
                    '<option value="Altimeter (right) & Encoder">Altimeter (right) & Encoder</option>'.
                    '<option value="Altimeter (supplemental)">Altimeter (supplemental)</option>'.
                    '<option value="Pitot Static System">Pitot Static System</option>'.
                    '<option value="Air Data Computer">Air Data Computer</option>'.
                    '<option value="Fire Extinguisher (front) Refill or Re-inspection">Fire Extinguisher (front) Refill or Re-inspection</option>'.
                    '<option value="Fire Extinguisher (rear) Refill or Re-inspection">Fire Extinguisher (rear) Refill or Re-inspection</option>'.
                    '<option value="Life Vests">Life Vests</option>'.
                    '<option value="Life Rafts">Life Rafts</option>'.
                    '<option value="First Aid Kits">First Aid Kits</option>'.
                    '<option value="Reweighing">Reweighing</option>'.
                    '<option value="VOR Checks">VOR Checks</option>'.
                '</select>';
        return $res;
    }

    public function getMFrequency_Drp($name)
    {
        $res = '<select class="form-control" name="'.$name.'" id="'.$name.'"> '.
                    '<option value="1">Monthly</option>'.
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
                    '<option value="36">Every Three Years</option>'.
                    '<option value="48">Every Four Years</option>'.
                    '<option value="60">Every Five Years</option>'.
                    '<option value="72">Every Six Years</option>'.
                    '<option value="84">Every Seven Years</option>'.
                    '<option value="96">Every Eight Years</option>'.
                    '<option value="108">Every Nine Years</option>'.
                    '<option value="120">Every Ten Years</option>'.
                '</select>';
        return $res;
    }


    public function GetAllAircraftRemindersByCustIDandairid($custid, $repid, $airc)
    {

        if($airc != '')
        {
            $airc = " and ar.aircraftid = ".$airc." ";
        }
        $cmdtext = 'select ar.id,pa.custid,ar.schedule_date, ar.aircraftid, pa.aircrafttailnumber, ar.type, ar.reference,'
            . 'ar.frequencytype, ar.frequency, ar.alerttime, ar.compliedwith, ar.hourcompliedwith,'
                . 'ar.duedate , pa.initialtime, ar.nextinspectiondue, iFNull(tc.totalCycles,0) totalCycles '
                .', pa.initialcycles '
                . ' from aircraftreminders ar inner join  pilot_aircraft pa on ar.aircraftid = pa.id '.
                ' left outer join (select aircraftid, count(*) as totalCycles from pilot_legs group by aircraftid) tc '.
                ' on tc.aircraftid = pa.id  where pa.custid = '.$custid.' and '
                . ' reportid = '.$repid.$airc.' and pa.isarchived = 0 order by compliedwith desc';
        return $this->db->query($cmdtext)->result();
    }


    public function GetAllAircraftReminder_ForDashboard($custid, $repid)
    {


		//ar.compliedwith >>removed
        $cmdtext = 'select ar.id,pa.custid,ar.schedule_date, ar.aircraftid, pa.aircrafttailnumber, ar.type, ar.reference,pa.startmaintenence,'
            . 'ar.frequencytype, ar.frequency, ar.alerttime, ar.hourcompliedwith,'
                . 'ar.duedate , pa.initialtime, ar.nextinspectiondue, iFNull(tc.totalCycles,0) totalCycles '
                .', pa.initialcycles, '.
                'TIMESTAMPDIFF(Day,date(now()),date(ar.duedate)) as daystildue '
                . ' from aircraftreminders ar inner join  pilot_aircraft pa on ar.aircraftid = pa.id '.
                ' left outer join (select aircraftid, count(*) as totalCycles from pilot_legs group by aircraftid) tc '.
                ' on tc.aircraftid = pa.id  where pa.custid = '.$custid.' and '
                . ' reportid = '.$repid.' and pa.isarchived = 0 '.
                ' and ( (TIMESTAMPDIFF(Day,date(now()),date(ar.duedate)) BETWEEN 1 AND 150 )  '.
                '  OR TIMESTAMPDIFF(Day,date(now()),date(ar.duedate))  <= 0 ) '.
                ' order by compliedwith desc';
        return $this->db->query($cmdtext)->result();
    }


    public function GetAircraftHourReminderforAlert($custid)
    {
        $cmdtext = "select ar.id,pa.custid, ar.aircraftid, pa.aircrafttailnumber, ar.type, ar.reference,"
            . "ar.frequencytype, ar.frequency, ar.alerttime, ar.compliedwith, ar.hourcompliedwith,"
                . "ar.duedate , TIMESTAMPDIFF(Day,date(now()),date(ar.duedate)) as daystildue,"
                . " pa.initialtime, ar.nextinspectiondue , pa.initialcycles "
                . " from aircraftreminders ar inner join  pilot_aircraft pa on ar.aircraftid = pa.id ".
                "   where pa.custid = ".$custid."  and pa.isarchived = 0 and ar.nextinspectiondue is not null and "
                ." ar.frequencytype = 'Hours' And ar.nextinspectiondue  between 0 and 30 ";
        return $this->db->query($cmdtext)->result();
    }


    public function GetAircraftDateReminderforAlert($custid)
    {
        $cmdtext = "select ar.id,pa.custid, ar.aircraftid, pa.aircrafttailnumber, ar.type, ar.reference,"
            . "ar.frequencytype, ar.frequency, ar.alerttime, ar.compliedwith, ar.hourcompliedwith,"
                . "ar.duedate , TIMESTAMPDIFF(Day,date(now()),date(ar.duedate)) as daystildue,"
                . " pa.initialtime, ar.nextinspectiondue , pa.initialcycles "
                . " from aircraftreminders ar inner join  pilot_aircraft pa on ar.aircraftid = pa.id ".
                "   where pa.custid = ".$custid."  and pa.isarchived = 0 and ar.duedate is not null and "
                ." ar.frequencytype in ('Date', 'Days', 'Due Date') And "
                ." TIMESTAMPDIFF(Day,date(now()),date(ar.duedate)) between 0 and 35 ";
        return $this->db->query($cmdtext)->result();
    }


    public function DeleteReminder($id)
    {
         return $this->db->delete("aircraftreminders", "id = ".$id);
    }
	
	public function DeleteMel($id)
    {
         return $this->db->delete("aircraft_mel", "id = ".$id);
    }
    public function CheckMaintenanceLimit ($custid, $aircraft)
    {
        $reminders = $this->GetAllAircraftRemindersByCustIDandairid($custid, 1, $aircraft);
        foreach($reminders as $r)
        {

            $ftype = $r->frequencytype;

            switch($ftype)
            {
                case 'Hours':
                    $totalTime = $r->initialtime/60;
                    $ndue = $r->hourcompliedwith + $r->frequency;
                    if($totalTime > $ndue)
                    {
                        return FALSE;
                    }
                    break;
                case 'Cycles':
                    $tcycle = $r->totalCycles + $r->initialcycles;
                    $ndue = $r->hourcompliedwith + $r->frequency;
                    if($tcycle > $ndue)
                    {
                        return FALSE;
                    }
                    break;
                case 'Date':
                case 'Month':
                    if($r->duedate != null)
                    {
                        $today = new DateTime();
                        $duedate = DateTime::createFromFormat('Y-m-d H:i:s', $r->duedate );
                        if($today > $duedate)
                        {
                            return FALSE;
                        }
                    }
                    break;

                default:   //Days and due date
                    if($r->duedate != null)
                    {
                        $today = new DateTime();
                        $duedate = DateTime::createFromFormat('Y-m-d H:i:s', $r->duedate );
                        if($today > $duedate)
                        {
                            return FALSE;
                        }
                    }
                    break;
            }
        }

        return TRUE;
    }

    public function getAircraftForAPI($custid)
    {
        $query = $this->db->get_where("pilot_aircraft", array('custid'=>$custid, 'active'=>1, 'isarchived'=>0));
        $result = $query->result();
        return $result;
    }

    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilot_aircraft",$data);
    }

    public function delete($id)
    {
    }
	  public function save_operations($aircraft_id, $operations) {
        // Remove existing operations for the aircraft before inserting new ones
        $this->db->where('aircraft_id', $aircraft_id)->delete('aircraft_operations');

        // Insert each operation as a new row
        foreach ($operations as $operation) {
            $data = [
                'aircraft_id' => $aircraft_id,
                'operation_name' => $operation
            ];
            $this->db->insert('aircraft_operations', $data);
        }
    }
	
    /**
     * Save Aircraft Total Time Correction to audit trail
     * @param array $data - audit trail data
     * @return int - inserted ID
     */
    public function saveTTCorrection($data)
    {
        $this->db->insert('aircraft_tt_corrections', $data);
        return $this->db->insert_id();
    }
    
    /**
     * Get TT correction history for an aircraft
     * @param int $aircraft_id
     * @return array - list of corrections
     */
    public function getTTCorrections($aircraft_id, $limit = null)
    {
        $this->db->select('*');
        $this->db->from('aircraft_tt_corrections');
        $this->db->where('aircraft_id', $aircraft_id);
        $this->db->order_by('created_at', 'DESC');
        
        // Apply limit if provided (for preview in modal)
        if($limit !== null && is_numeric($limit)) {
            $this->db->limit($limit);
        }
        
        $query = $this->db->get();
        return $query->result();
    }
    
    /**
     * Get TT correction history for all aircraft (for dashboard/reports)
     * @param int $custid - customer ID to filter by
     * @return array - list of corrections with aircraft info
     */
    public function getAllTTCorrections($custid)
    {
        $cmdtext = "SELECT tc.*, pa.aircrafttailnumber, pa.aircraft_type 
                    FROM aircraft_tt_corrections tc
                    INNER JOIN pilot_aircraft pa ON tc.aircraft_id = pa.id
                    WHERE pa.custid = ? AND pa.isarchived = 0
                    ORDER BY tc.created_at DESC";
        $query = $this->db->query($cmdtext, array($custid));
        return $query->result();
    }
	
}
