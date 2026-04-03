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
class ClientModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }

    public function get()
    {
         $this->db->order_by('custid', 'desc');
        $this->db->select('custid,companyname,firstname,lastname,address1,address2,city,state,zip,phone,cell,fax,active,username,password,operator,pilotid,fullname,loginip,haslogo,logos,rrnumber,timezone,email,permitlogin,accounttype,reportversion,useflightaware,maintusr,faausr,manitcode,faacode,operatoridd,manitregtr,tempemail,faaregtr,showinemptyleg, plan');

        $query = $this->db->get("clientinfo");
        return $query->result();
    }

    public function get_operators()
	{
		 $this->db->select('custid,companyname,firstname,lastname,address1,address2,city,state,zip,phone,cell,fax,active,username,password,operator,pilotid,fullname,loginip,haslogo,logos,rrnumber,timezone,email,permitlogin,accounttype,reportversion,useflightaware,maintusr,faausr,manitcode,faacode,operatoridd,manitregtr,tempemail,faaregtr,showinemptyleg, plan');
		   $this->db->order_by('username', 'asc');
        $this->db->where("accounttype", 1);
        $query = $this->db->get("clientinfo");
        return $query->result();

		}

    public function get2()
    {
         //$this->db->order_by('custid', 'desc');
        $cmdtext = 'Select c.custid, c.companyname, c.firstname, c.lastname, c.address1, c.address2, c.city,
                    c.state, c.zip, c.phone, c.cell, c.fax, c.active, c.username, c.password, c.operator,
                    c.pilotid, c.fullname, c.loginip, c.haslogo, c.logos, c.rrnumber, c.timezone, c.email,
                    c.permitlogin, c.accounttype, c.reportversion, c.useflightaware, c.maintusr, c.faausr,
                    c.manitcode, c.faacode, c.operatoridd, c.manitregtr, c.tempemail, c.faaregtr,
                    c.showinemptyleg, c.datecreated, p.signupfeepaid,c.lastupdated from clientinfo c left outer join
                    paymoney p on c.custid = p.custid where c.accounttype=1';

        $query = $this->db->query($cmdtext);
        return $query->result();
    }


    public function getNotes($custID)
    {
         //$this->db->order_by('custid', 'desc');
        $cmdtext = 'Select * from notes where cust_id= '.$custID;

        $query = $this->db->query($cmdtext);
        return $query->result();
    }



    public function op2($from,$to) //GET All operators for admin
    {
         //$this->db->order_by('custid', 'desc');
        $cmdtext = "Select c.datecreated,c.custid, c.companyname, c.firstname, c.lastname, c.address1, c.address2, c.city,
                    c.state, c.zip, c.phone, c.cell, c.fax, c.active, c.username, c.password, c.operator,
                    c.pilotid, c.fullname, c.loginip, c.haslogo, c.logos, c.rrnumber, c.timezone, c.email,
                    c.permitlogin, c.accounttype, c.reportversion, c.useflightaware, c.maintusr, c.faausr,
                    c.manitcode, c.faacode, c.operatoridd, c.manitregtr, c.tempemail, c.faaregtr,
                    c.showinemptyleg, c.datecreated, p.signupfeepaid,p.transactionidn from clientinfo c left outer join
                    paymoney p on c.custid = p.custid where c.accounttype=1 and 
					DATE_FORMAT(c.datecreated, '%Y/%m/%d') between '".$from."' and '".$to."'";

        $query = $this->db->query($cmdtext);
        return $query->result();
    }

        public function deleteCust($id)
    {
        if ($this->db->delete("clientinfo", array('custid' => $id))) {
			$this->db->delete("pilot_aircraft", array('custid' => $id));
			$this->db->delete("message_center", array('operatorid' => $id));
			$this->db->delete("pilot_legs", array('custid' => $id));
			$this->db->delete("pilot_info", array('custid' => $id));
			//$this->db->delete("pilot_aircraft", array('custid' => $id));
			
            return true;
        }
        return FALSE;
    }

	     public function deletePilot($id)
    {
        if ($this->db->delete("clientinfo", array('pilotid' => $id))) {
		$this->db->delete("pilot_info", array('pilotid' => $id));
            return true;
        }
        return FALSE;
    }

    public function UpdateShowEmptyLeg($flag, $id)
    {
        $cmdtext = "Update clientinfo set showinemptyleg = ? where custid = ? ";
        return $this->db->query($cmdtext, array( ($flag==1?0:1), $id));

    }

    public function UpdateClientStatus($flag, $id)
    {
        $cmdtext = "Update clientinfo set active = ? where custid = ? ";
        return $this->db->query($cmdtext, array( ($flag==1?0:1), $id));

    }

    //UpdateFlightAware
    public function UpdateFlightAware($flag, $id)
    {
        $cmdtext = "Update clientinfo set useflightaware = ? where custid = ? ";
        return $this->db->query($cmdtext, array( ($flag==1?0:1), $id));

    }
    public function getWithID($id)
    {
        $this->db->select('custid,companyname,firstname,lastname,address1,address2,city,state,zip,phone,cell,fax,active,username,password,operator,pilotid,fullname,loginip,haslogo,logos,rrnumber,timezone,email,permitlogin,accounttype,reportversion,useflightaware,maintusr,faausr,manitcode,faacode,operatoridd,faa_cert_number,manitregtr,tempemail,faaregtr,showinemptyleg, datecreated, plan,paymnt_type,is_new_user,policy_accepted');
        $query = $this->db->get_where("clientinfo", array("custid"=>$id));
        return $query->row_array();
    }

	 public function getWithPilotID($id)
    {
        $this->db->select('custid,companyname,firstname,lastname,address1,address2,city,state,zip,phone,cell,fax,active,username,password,operator,pilotid,fullname,loginip,haslogo,logos,rrnumber,timezone,email,permitlogin,accounttype,reportversion,useflightaware,maintusr,faausr,manitcode,faacode,operatoridd,manitregtr,tempemail,faaregtr,showinemptyleg, datecreated, plan');
        $query = $this->db->get_where("clientinfo", array("pilotid"=>$id));
        return $query->row_array();
    }
    public function getByClause($clause)
    {
        $this->db->select('custid,companyname,firstname,lastname,address1,address2,city,state,zip,phone,cell,fax,active,username,password,operator,pilotid,fullname,loginip,haslogo,logos,rrnumber,timezone,email,permitlogin,accounttype,reportversion,useflightaware,maintusr,faausr,manitcode,faacode,operatoridd,manitregtr,tempemail,faaregtr,showinemptyleg, datecreated, plan');
        $query = $this->db->get_where("clientinfo", $clause);
        return $query->result();
    }

    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("custid", $id);
		/**
		API CALL 
		*******/
		
		
        return $this->db->update("clientinfo",$data);
    }

	 public function sync_password($new_password, $custid)
    {
		  $api_url = 'https://part135sms.com/Api_Sync/update_sms_password';
        $post_data = [
            'custid' => $custid,
            'new_password' => $new_password
        ];
        
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        $response = curl_exec($ch);
        curl_close($ch);
        
		$api_url = 'https://part135cass.com/Api_Sync/update_cass_password';
        $post_data = [
            'custid' => $custid,
            'new_password' => $new_password
        ];
        
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);
        $response = curl_exec($ch);
        curl_close($ch);
		
        return json_decode($response, true);
		
		
	}
       public function updateByPilotId($data, $id)
    {
        $this->db->set($data);
        $this->db->where("pilotid", $id);
        return $this->db->update("clientinfo",$data);
		}


    public function insert($data)
    {
        $this->db->insert("clientinfo",$data);
        return $this->db->insert_id();
    }

    public function GenerateMaintMessage($data)
    {
        $linktext = base_url()."Home/SignUp";
        $message = "Hi, ".$data['firstname'].",<br /><br />A Maintenance account has been created for you at "
                . " myFLIGHTDATA.com.  In order to sign into your account you must first create a username and "
                . " password.  Please visit the following link to setup your credentials and start using "
                . " myFLIGHTDATA's many beneficial features.  <br /><br /><i>Please note, in order to sign "
                . " up you must have an \"Operator ID\" and \"Maintenance Code\".  For your convenience this "
                . " information has been included below.  By clicking the following the link your Operator ID and "
                . " Maintenance Code will be filled in Automatically.</i><br /><br />".
                "<strong>Maintenance User Information</strong><br />First Name: ".$data['firstname'].
                "<br />Last Name: ".$data['lastname']."<br/>Password: abc123  (This is your default password. you may"
                . " change this if it required.) <br/> Operator ID: ".$data['operatoridd']."<br />Maintenance Code: "
                .$data['manitcode']."<br />Sign Up: ".$linktext."<br /><br />".
                 "<br /><br />Thank you,<br /><br />myFLIGHTDATA.com";
        return $message;
    }

    public function GenerateFAAMessage($data)
    {
        $linktext = base_url()."Home/SignUp";
        $message = "Hi, ".$data['firstname'].",<br /><br />A FAA account has been created for you at "
                . " myFLIGHTDATA.com.  In order to sign into your account you must first create a username and "
                . " password.  Please visit the following link to setup your credentials and start using "
                . " myFLIGHTDATA's many beneficial features.  <br /><br /><i>Please note, in order to sign "
                . " up you must have an \"Operator ID\" and \"FAA Code\".  For your convenience this "
                . " information has been included below.  By clicking the following the link your Operator ID and "
                . " FAA Code will be filled in Automatically.</i><br /><br />".
                "<strong>FAA User Information</strong><br />First Name: ".$data['firstname'].
                "<br />Last Name: ".$data['lastname']."<br/>Password: abc123  (This is your default password. you may"
                . " change this if it required.) <br/> Operator ID: ".$data['operatoridd']."<br />FAA Code: "
                .$data['faacode']."<br />Sign Up: ".$linktext."<br /><br />".
                 "<br /><br />Thank you,<br /><br />myFLIGHTDATA.com";
        return $message;
    }

    public function delete($id)
    {
    }

	public function getStaff($custid,$type)
	{
		
		$cmdtext="select * from staff where custid =".$custid." and type ='".$type."'";
		
		$query = $this->db->query($cmdtext);
        return $query->result();
		
	}
    
	public function insertStaff($data)
    {
        $this->db->insert("staff",$data);
        return $this->db->insert_id();
    }
	
	
	public function updateStaff($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("staff",$data);
		}



    public function ApiLogin($identifier, $password)
    {
        $cmdtext = "select custid,companyname,firstname,lastname,address1,address2,city,state,zip,phone,cell,fax,active,username,password,operator,
        pilotid,fullname,loginip,haslogo,logos,rrnumber,timezone,email,permitlogin,accounttype,reportversion,useflightaware,maintusr,faausr,
        manitcode,faacode,operatoridd,manitregtr,tempemail,faaregtr,showinemptyleg, datecreated, plan from clientinfo where accounttype=2 and 
        ( LOWER(email) = '".strtolower($identifier)."' OR  LOWER(username) = '".strtolower($identifier)."') AND password = '$password' ";
        $query = $this->db->query($cmdtext);
        return $query->result();
    }
	
	 public function accept_policy($id) {
        return $this->db->where('custid', $id)
                        ->update('clientinfo', ['policy_accepted' => 1]);
    }

}
