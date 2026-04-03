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
class FlightLogModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('flight_log',$data);
    }
    public function getByClause($clause)
    {
        $query = $this->db->get_where("flight_log", $clause);
        return $query->row();
    }
    
    public function getFlightLogBook($custid, $pname, $legtype, $from, $to, $aircraft, $dairpot, $aairport, $actype)
    {
        if($aircraft != "")
        {
            $aircraft = " and flight_log.aircraft = '".$aircraft."' "; 
        }
        if($pname != "")
        {
            $pname = " flight_log.pilotname = '".$pname."' "; 
        }
        else 
        {
            $pname = ' 1=1 ';
        }
        if($legtype != '')
        {
            if($legtype =='Part 91')
            {
                $legtype = " and flight_log.far91 = 1 and flight_log.far135=1 ";
            }
        }
        
        if($dairpot != '')
        {
            $dairpot = " and flight_log.from = '".$dairpot."' ";
        }
        
        
        if($aairport != '')
        {
            $aairport = " and flight_log.to = '".$aairport."' ";
        }
        
//        if($actype == 2)
//        {
//            $custid = ' and custid ='.$custid." order by id ";
//        }
//        else 
//        {
//            $custid = " order by id ";
//        }
        $custid = ' and custid ='.$custid." order by id ";
        $cmdtext = "select * from flight_log where   ".$pname.$aircraft.$legtype.$dairpot.$aairport.
                " and STR_TO_DATE(flight_log.dateflight, '%m/%d/%Y') between '".$from."' and '".$to."' ".$custid;
        
        $query = $this->db->query($cmdtext);
        return $query->result();
        
    }
    
    public function getOrigin_Drp($name, $value, $action)
    {
        $origin = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $cmdtext = "select distinct `from` origin from flight_log";
        $result = $this->db->query($cmdtext)->result();
        $origin .= '<option value="">Select All</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->origin === $value )
            {
                $origin .= '<option value="'.$r->origin.'" selected="selected">'.$r->origin.'</option>';
            }
            else 
            {
                $origin .= '<option value="'.$r->origin.'">'.$r->origin.'</option>';
            }
        }
        $origin .= '</select>';
        return $origin; 
    }
    
      
    public function getDestination_Drp($name, $value, $action)
    {
        $destination = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $cmdtext = "select distinct `to` destination from flight_log";
        $result = $this->db->query($cmdtext)->result();
        $destination .= '<option value="">Select All</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->destination === $value )
            {
                $destination .= '<option value="'.$r->destination.'" selected="selected">'.$r->destination.'</option>';
            }
            else 
            {
                $destination .= '<option value="'.$r->destination.'">'.$r->destination.'</option>';
            }
        }
        $destination .= '</select>';
        return $destination; 
    }
    
    public function delete($id)
    {
         return $this->db->delete("pilot_legs", "id = ".$id);
    }
    
    public function aircraftInfoFromPilotLeg($id)
    {
        $cmdtext = "select pl.id as PilotLegID,pl.calculated_time,pa.id as AircraftID, pa.initialtime,"
                . "pa.trackmaintenancetime from pilot_aircraft as pa,pilot_legs as pl where pl.aircraftiD "
                . "=pa.iD and pl.id =".$id;
        $query = $this->db->query($cmdtext);
        return $query->row_array();
    }
}
