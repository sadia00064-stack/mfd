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
class StripeCheckout extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    public function get()
    {
        $this->db->order_by('id', 'desc');
        $query = $this->db->get("strippayment");
        return $query->result();
    }  
	
	public function get_webhook() //stripe webhook
    {
      //  $this->db->order_by('id', 'desc');
       // $query = $this->db->get("stripewebhook");
		$this->db->select('stripewebhook.*, clientinfo.companyname');
		$this->db->from('stripewebhook');
		$this->db->join('clientinfo', 'clientinfo.email = stripewebhook.custEmail', 'left');
		$this->db->order_by('stripewebhook.id', 'desc');
		$this->db->group_by('stripewebhook.id');  // <-- avoid duplicates
		$query = $this->db->get();

        return $query->result();
    }
    public function insert($data)
    {
        $this->db->insert('strippayment',$data);
    }
    
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("id", $id);
        return $this->db->update("strippayment",$data);
    }

    public function getByClause($clause)
    {
        $query = $this->db->get_where("strippayment", $clause);
        return $query->row();
    }

    public function delete($id)
    {
//         return $this->db->delete("fees", "id = ".$id);
    }

}
