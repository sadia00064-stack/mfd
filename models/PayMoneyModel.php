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
class PayMoneyModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function insert($data)
    {
        $this->db->insert('paymoney',$data);
    }
    
    public function update($data, $id)
    {
        $this->db->set($data);
        $this->db->where("custid", $id);
        return $this->db->update("paymoney",$data);
    }

    public function getByClause($clause)
    {
        $query = $this->db->get_where("paymoney", $clause);
        return $query->row();
    }

    public function delete($id)
    {
//         return $this->db->delete("fees", "id = ".$id);
    }

}
