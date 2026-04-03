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
class ApiKeyModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('apikeys',$data);
        return $this->db->insert_id();
    }

    
    public function get()
    {
        $query = $this->db->get("apikeys");
        return $query->result();
    }


    public function getByClause($clause)
    {
        $query = $this->db->get_where("apikeys", $clause);
        return $query->result();
    }
    
    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("apikeys",$data);
    }
  
    public function delete($id)
    {
         return $this->db->delete("apikeys", "id = ".$id);
    }
    
    
}
