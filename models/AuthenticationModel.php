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
class AuthenticationModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
	  
	  
	 public function check_username_exists($username) 
	 {
	//$this->db->where('username', $username);
	$this->db->where('LOWER(username)', strtolower($username));
	$query = $this->db->get('clientinfo');

	return $query->num_rows() > 0; // Returns TRUE if username exists, FALSE otherwise
   
   
   
   }  
   
   
   
    public function LoginAdmin($username, $password)
    {
        $query = $this->db->get_where("admin", array("LOWER(ita_name)"=>strtolower($username), "ita_password"=>$password));
        $res =   $query->row_array();
        if($res != null)
        {
            //Update ip and number of logins 
            $date = date('Y-m-d H:i:s');
            $res["lastloginip"] = $this->input->ip_address();
            $res["lastlogintime"] = $date;
            $res["logintimes"] += 1;   
            $this->update($res, $res['id']);
            return $res; 
        }
        return null; 
    }
    
    public function LoginAccount($username, $password)
    {
        $this->load->model('ClientModel');
        $query = $this->db->get_where("clientinfo", array("LOWER(username)"=>strtolower($username),
         "password"=>$password, 'active'=>'1'));
        $res =   $query->row_array();
        if($res != null)
        {
			$cust_id=$res["custid"];
			
			$cmdtext="update clientinfo set lastupdated ='".Date('Y-m-d'). "'  where custid =".$cust_id;

			$query = $this->db->query($cmdtext);

            $client = $this->ClientModel->getWithID($res["custid"]);
            return $client; 
        }
        return null; 
    }
    
    
    public function GetByEmailUsername($uname)
    {
        $cmdtext = "Select * from clientinfo where username = '".$uname."' OR email = '".$uname."' ";
        $query = $this->db->query($cmdtext);
        return $query->row();
    }
    
    public function GenerateRecoveryMessage($data)
    {
        $msg = "Hello ".$data->firstname.", <br />".
                "<br /> Your login details are: <br />".
                "User Name: ".$data->username." <br />".
                "Password: ".$data->password." <br />".
                "<br/>Thanks<br/> Admin";
        return $msg; 
    }
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("admin",$data);
    }
}
