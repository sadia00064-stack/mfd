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
class PilotAircraft extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function getByID($id)
    {
        $query =  $this->db->get_where("pilot_aircraft", array("id"=>$id));
        return $query->row();
    }
    
    public function getByClause($clause)
    {
        $query =  $this->db->get_where("pilot_aircraft", $clause);
        return $query->result();
    }
    public function delete($id)
    {
    }
    
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("pilot_aircraft",$data);
    }
	    public function updatePilotStatus($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return  $this->db->update("pilot_legs",$data);
    }
}
