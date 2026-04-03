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
class FeesModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function get()
    {
        $query = $this->db->get("fees");
        return $query->result();
    }
    public function insert($data)
    {
        $this->db->insert('fees',$data);
    }

    public function delete($id)
    {
//         return $this->db->delete("fees", "id = ".$id);
    }
    
    public function getFeeByID($id)
    {
        $cmdtext = "Select * From fees Where id = ".$id;
        $query = $this->db->query($cmdtext);
        return $query->row();
    }
}
