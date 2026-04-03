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
class TokenModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('user_token',$data);
        return $this->db->insert_id();
    }
 
	public function getToken($clause)
    {
		$this->db->where("expires_at >", date('Y-m-d H:i:s'));
		  $query = $this->db->get_where("user_token", $clause);
        return $query->result();
        //return $this->db->where('user_token', $token)
                //    ->where('expires_at >', date('Y-m-d H:i:s'))
                 //   ->first();
    }	
	
	public function validateToken($clause)
    {
		$this->db->where("expires_at >", date('Y-m-d H:i:s'));
		  $query = $this->db->get_where("user_token", $clause);
        return $query->result();
        //return $this->db->where('user_token', $token)
                //    ->where('expires_at >', date('Y-m-d H:i:s'))
                 //   ->first();
    }	
    public function clientInfo($clause)
    {
		//$this->db->where("expires_at >", date('Y-m-d H:i:s'));
		  $query = $this->db->get_where("clientinfo", array("custid"=>$clause));
        return $query->result();
        //return $this->db->where('user_token', $token)
                //    ->where('expires_at >', date('Y-m-d H:i:s'))
                 //   ->first();
    }	
	
    public function get()
    {
        $query = $this->db->get("fl_files");
        return $query->result();
    }


    public function getByClause($clause)
    {
        $query = $this->db->get_where("fl_files", $clause);
        return $query->result();
    }
    
 
    
}
