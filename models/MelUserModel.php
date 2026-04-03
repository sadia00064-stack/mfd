<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MelUserModel extends CI_Model {
    protected $table = 'clientinfo';

    public function get_all_by_operator($operator_id){
        return $this->db->where('operator',$operator_id)
                        ->where_in('accounttype',[1,3]) // show operator and MEL managers
                        ->order_by('fullname','ASC')
                        ->get($this->table)->result();
    }

    public function get($id){
        return $this->db->where('custid',$id)->get($this->table)->row();
    }

    public function create($data){
        $now = date('Y-m-d H:i:s');
        $insert = [
            'fullname'    => $data['fullname'],
            'username'    => $data['username'],
            'password'    => password_hash($data['password_plain'], PASSWORD_BCRYPT),
            'email'       => $data['email'],
            'accounttype' => $data['accounttype'], // 3 for MEL
            'operator'    => $data['operator'],
            'datecreated' => $now,
            'date_updated'=> $now
        ];
        $this->db->insert($this->table,$insert);
        return $this->db->insert_id();
    }

    public function update($id,$data){
        $update = [
            'fullname'    => $data['fullname'],
            'email'       => $data['email'],
            'accounttype' => $data['accounttype'],
            'date_updated'=> date('Y-m-d H:i:s')
        ];
        if (!empty($data['password_plain'])){
            $update['password'] = password_hash($data['password_plain'], PASSWORD_BCRYPT);
        }
        $this->db->where('custid',$id)->update($this->table,$update);
        return $this->db->affected_rows()>=0;
    }

    public function delete($id){
        return $this->db->where('custid',$id)->delete($this->table);
    }
}
