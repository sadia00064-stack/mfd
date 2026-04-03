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
 */class Training_type_model extends CI_Model{

 

    public function get_all($operator_id){
        return $this->db
            ->where("operator_id",$operator_id)
            ->order_by("title","ASC")
            ->get("training_type_custom")
            ->result();
    }

    // INSERT (PREVENT DUPLICATE)
    public function insert($operator_id,$title){

        $exist = $this->db
            ->where("operator_id",$operator_id)
            ->where("title",$title)
            ->get("training_type_custom")
            ->row();

        if($exist) return $exist->id;

        $this->db->insert("training_type_custom",[
            "operator_id"=>$operator_id,
            "title"=>$title
        ]);

        return $this->db->insert_id();
    }

 public function update($id,$title){
   return $this->db
     ->where('id',$id)
     ->update('training_type_custom',['title'=>$title]);
 }

 public function delete($id){
   return $this->db
     ->where('id',$id)
     ->delete('training_type_custom');
 }

}
