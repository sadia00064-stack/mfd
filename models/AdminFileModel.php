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
class AdminFileModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function insert($data)
    {
        $this->db->insert('admin_files',$data);
        return $this->db->insert_id();
    }


    public function get()
    {
        $query = $this->db->get("admin_files");
        $res =  $query->result();
        if(sizeof($res) == 0){
            $this->insert(array('pilot_details'=> ''));
            $query = $this->db->get("admin_files");
            $res =  $query->result();
        }
        return $res;
    }


    public function getByClause($clause)
    {
        $query = $this->db->get_where("admin_files", $clause);
        return $query->result();
    }

    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("admin_files",$data);
    }

    public function delete($id)
    {
         return $this->db->delete("admin_files", "id = ".$id);
    }



}
