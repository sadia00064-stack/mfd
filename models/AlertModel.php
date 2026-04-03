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
class AlertModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function getByClause($clause)
    {
        $query = $this->db->get_where('newalerts', $clause);
        return $query->result();
    }
    
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("newalerts",$data);
    }
    
    public function insert($data)
    {
        return $this->db->insert("newalerts",$data);
    } 
    
    public function delete($id)
    {
         return $this->db->delete("newalerts", "id = ".$id);
    }
}
