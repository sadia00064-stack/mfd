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
class EmptyLegModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    
    public function getLegsByClause($clause)
    {
        $query = $this->db->get_where("emptylegs", $clause);
        return $query->result();
    }
    
    public function getELegReqsByClause($clause)
    {
        $query = $this->db->get_where("emptylegsrequested", $clause);
        return $query->result();
    }
    
    
    public function insert($data)
    {
        $this->db->insert('emptylegs',$data);
    }

    public function delete($id)
    {
         return $this->db->delete("emptylegs", "id = ".$id);
    }
    
    public function deleteLegRequested($id)
    {
         return $this->db->delete("emptylegsrequested", "id = ".$id);
    }
    
}
