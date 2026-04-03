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
class MessageModel extends CI_Model {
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
        $query = $this->db->get("vw_messagecenter");
        return $query->result();
    }


    public function getByClause($clause)
    {
       // $query = $this->db->get_where("vw_directoryassignment", $clause);
	   $sql = 'DELETE FROM message_center WHERE _date < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))';
	    $this->db->query( $sql );
        $query = $this->db->get_where("vw_messagecenter", $clause); 
		
        return $query->result();
    }
       public function getByClauseOp($clause)
    {
       // $query = $this->db->get_where("vw_directoryassignment", $clause);
	   $sql = 'DELETE FROM message_center WHERE _date < UNIX_TIMESTAMP(DATE_SUB(NOW(), INTERVAL 30 DAY))';
	    $this->db->query( $sql );
        $query = $this->db->get_where("vw_messagecenter_1", $clause); 
		
        return $query->result();
    }
    


    public function  update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("message_center",$data);
    }
  
    public function delete($id)
    {
         return $this->db->delete("message_center", "id = ".$id);
    }
    
    

}
