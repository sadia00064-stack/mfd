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
class DutyTimeModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function get()
    {
        $query = $this->db->get("pilot_duty_times");
        return $query->result();
    }
    
    public function getByID($id)
    {
        $query = $this->db->get_where("pilot_duty_times", array("id"=>$id));
        return $query->row();
    }
    
    
    public function getNumber_Options()
    {
        $res = '<option value="0">0</option>'.
                '<option value="1">1</option>'.
                '<option value="2">2</option>'.
                '<option value="3">3</option>'.
                '<option value="4">4</option>'.
                '<option value="5">5</option>'.
                '<option value="6">6</option>'.
                '<option value="7">7</option>'.
                '<option value="8">8</option>'.
                '<option value="9">9</option>';
        return $res; 
    }
    public function getPDutyTimesByCustID($custid)
    {
        $cmdtext = "select pilot_duty_times.id, pilot_duty_times.pilotid, pilot_duty_times.flightlegid, "
                . " pilot_duty_times.start_time,  pilot_duty_times.end_time, pilot_duty_times.duty_time , "
                . " pilot_duty_times.custid, pilot_info.ids, Concat(pilot_info.firstname, ' ', pilot_info.lastname) "
                . " as pilotname  from pilot_info inner join  pilot_duty_times on pilot_info.pilotid = "
                . " pilot_duty_times.pilotid where pilot_info.custid = ".$custid;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
    
    public function getPDutyTimesByPilotID($pid)
    {
        $cmdtext = "select pilot_duty_times.id, pilot_duty_times.pilotid, pilot_duty_times.flightlegid, "
                . " pilot_duty_times.start_time,  pilot_duty_times.end_time, pilot_duty_times.duty_time , "
                . " pilot_duty_times.custid, pilot_info.ids, Concat(pilot_info.firstname, ' ', pilot_info.lastname) "
                . " as pilotname  from pilot_info inner join  pilot_duty_times on pilot_info.pilotid = "
                . " pilot_duty_times.pilotid where pilot_duty_times.pilotid = ".$pid;
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
    
    public function getDutyTimeForReport($pid, $month, $year,$leg='')
    {
		$l='pilot_legs.legtype=2';
		if(!empty($leg))
		$l='pilot_legs.legtype in('.$leg.')';
        $cmdtext = "SELECT 0 as id, 'duty' AS type, start_time AS leg_out_time, end_time AS leg_in_time, ' ' ".
                " AS crewposition, day(start_time) as theday, (duty_time*60) as seconds FROM pilot_duty_times ".
                " WHERE pilot_duty_times.pilotid = ".$pid." AND month(start_time) = ".$month.
                "  AND year(start_time) = ".$year.
                "  UNION SELECT   id, 'flight' AS type, leg_out_time, leg_in_time, crewposition, ".
                " day(leg_out_time) as theday, TIMESTAMPDIFF(Second,leg_out_time,leg_in_time) as seconds ".
                //" FROM pilot_legs WHERE pilot_legs.isschedule = 0 and pilot_legs.legtype = '2' and pilot_legs.pilotID = ".$pid." AND ".
				" FROM pilot_legs WHERE pilot_legs.isschedule = 0 and ".$l." and pilot_legs.pilotID = ".$pid." AND ".
                " month(leg_out_time) = ".$month." AND year(leg_out_time) = ".$year." ORDER BY 3";

				//echo ($cmdtext);
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilot_duty_times",$data);
    }
    
    public function insert($data)
    {
        return $this->db->insert("pilot_duty_times",$data);
    } 
    
    public function delete($id)
    {
         $this->db->delete("pilot_duty_times", "id = ".$id);
    }
}
