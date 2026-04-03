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
class DirectoryAssignment extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('fl_directoryassignment',$data);
        return $this->db->insert_id();
    }

    
    public function get()
    {
        $query = $this->db->get("vw_directoryassignment");
        return $query->result();
    }


    public function getByClause($clause)
    {
       // $query = $this->db->get_where("vw_directoryassignment", $clause);
        $query = $this->db->get_where("vw_dir_assigned_1", $clause); 
		
        return $query->result();
    }
    
	public function directoryFileRead($id)
	{ 
		
	    //update download time
		$cmdtext="UPDATE `fl_files` SET `ifread` =1 WHERE id = ".$id."  ";
	
		$this->db->query($cmdtext);
		return true;
		
	}

    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("fl_directoryassignment",$data);
    }
	
	
	public function directoryFileDownoload($folder,$pilot)
	{
	
	    //update download time
		$cmdtext="UPDATE `fl_directoryassignment` SET `datedownload` = '".DATE('Y-m-d')."' WHERE directoryid = ".$folder." and pilotid=".$pilot."  ";
	
		$this->db->query($cmdtext);
		return true;
		
	}
  
    public function delete($id)
    {
         return $this->db->delete("fl_directoryassignment", "id = ".$id);
    }
    
    
}
