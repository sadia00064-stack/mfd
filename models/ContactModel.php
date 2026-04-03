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
class ContactModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function get()
    {
        $this->db->order_by('id', 'desc');
        $query = $this->db->get("contactus");
        return $query->result();
    }
    
    public function delete($id)
    {
        $this->db->delete("contactus", "id = ".$id);
    }
    public function insert($data)
    {
        $this->db->insert('contactus',$data);
    }
    
    public function generateContactMessage($data)
    {
           $msg = "First Name: ".$data["firstname"]."<br />".
           "Last Name: ".$data["lastname"]."<br />".
          
		   "Hear about us: ".$data["hearedus"]."<br />".
           "Notes/Questions: ".$data["notes"]."<br />".
           "Phone: ".$data["phone"]."<br />".
           "Email: ".$data["email"]."<br />";
           return $msg;
    }
}
