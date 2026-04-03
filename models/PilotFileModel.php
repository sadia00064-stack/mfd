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
class PilotFileModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('fl_pilot_files',$data);
        return $this->db->insert_id();
    }

    
    public function get()
    {
        $query = $this->db->get("fl_pilot_files");
        return $query->result();
    }


    public function getByClause($clause)
    {
        $query = $this->db->get_where("fl_pilot_files", $clause);
        return $query->result();
    }
    
    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("fl_pilot_files",$data);
    }
  
    public function delete($id)
    {
         return $this->db->delete("fl_pilot_files", "id = ".$id);
    }

     //This function performs cleanup after file deletion 
    public function fileDeleted($fid, $opid)
    {
        //Delete file assignments
       // $cmdtext = "Delete from fl_fileassignment Where operatorid = ".$opid." and fileid = ".$fid; 
        $cmdtext = "Delete from fl_fileassignment Where  fileid = ".$fid; 
        $this->db->query($cmdtext);
    }
    
    
}
