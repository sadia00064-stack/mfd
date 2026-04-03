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
class OrderModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function get()
    {
        $this->db->order_by("id", "desc");
        $query = $this->db->get("clientorderinfo");
        return $query->result();
    }
    
    public function getWithID($id)
    {
        $query = $this->db->get_where("clientorderinfo", array("id"=>$id));
        return $query->row_array();
    }
    
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("clientorderinfo",$data);
    }
    
    public function insert($data)
    {
        return $this->db->insert("clientorderinfo",$data);
    } 
    
    public function delete($id)
    {
    }
}
