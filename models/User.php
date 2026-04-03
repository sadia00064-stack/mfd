<?php 
if ( ! defined('BASEPATH')) exit('No direct script access allowed'); 
 
class User extends CI_Model { 
    function __construct(){ 
        $this->subscripTbl    = 'user_subscriptions'; 
    } 
     
    public function insertSubscription($data){ 
        $insert = $this->db->insert($this->subscripTbl,$data); 
        return $insert?$this->db->insert_id():false; 
    } 
     
}