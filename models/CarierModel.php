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
class CarierModel extends CI_Model {
    //put your code here
    public function __construct() {
        parent::__construct();
    }
    
    public function getByClause($clause)
    {
        $query = $this->db->get_where('carriers', $clause);
        return $query->result();
    }
    
    
    public function getCarrier_WithValue($name, $value, $action)
    {
        $carrier = '<select name = "'.$name.'" id="'.$name.'" onchange="'.$action.'" class="form-control" value="'.$value.'" >';
        $query = $this->db->get_where("carriers", array('active'=>1));
        $result = $query->result();
        $carrier .= '<option value="-1">Select Carrier</option>';
        foreach($result as $r)
        {
            //selected="selected"
            if($r->postfix === $value )
            {
                $carrier .= '<option value="'.$r->postfix.'" selected="selected">'.$r->carrier.'</option>';
            }
            else 
            {
                $carrier .= '<option value="'.$r->postfix.'">'.$r->carrier.'</option>';
            }
        }
        $carrier .= '</select>';
        return $carrier; 
    }
    
    public function delete($id)
    {
    }
}
