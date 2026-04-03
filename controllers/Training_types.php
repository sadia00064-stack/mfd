<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
class Training_types extends CI_Controller{

 public function __construct(){
	 
   parent::__construct();
    $this->load->library('session');
   $this->load->model('Training_type_model','m');
 }
 
               
 public function load(){
	      $operator_id = $_SESSION['AccountObject']['custid'];
   echo json_encode($this->m->get_all($operator_id));
 }

 public function add(){
	  $operator_id = $_SESSION['AccountObject']['custid'];
	  $title = $this->input->post('title');
	    $id = $this->m->insert($operator_id,$title);
  // $id = $this->m->insert($this->input->post('title'));
   echo json_encode([
     "id"=>"c".$id,
     "text"=>$this->input->post('title')
   ]);
 }

 public function update(){
   $id=str_replace("c","",$this->input->post('id'));
   $this->m->update($id,$this->input->post('title'));
 }

 public function delete(){
   $id=str_replace("c","",$this->input->post('id'));
   $this->m->delete($id);
 }

}
