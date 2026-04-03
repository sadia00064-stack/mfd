<?php
class DiscrepancyModel extends CI_Model {
public function create($data,$user_id,$opId) {
$data['created_by']=$user_id;
$data['operator_id']=$opId;
$this->db->insert('discrepancies',$data);
return $this->db->insert_id();
}
public function find($id){
return $this->db->get_where('discrepancies',['id'=>$id])->row();
}
public function all_open($user_id=0) {
	return $this->db->get_where('discrepancies',['status'=>'OPEN','created_by'=>$user_id])->result();
  //  return $this->db->where('status','OPEN')->get('discrepancies')->result();
}
public function all_open_op($user_id=0) {
	return $this->db->get_where('discrepancies',['status'=>'OPEN','operator_id'=>$user_id])->result();
  //  return $this->db->where('status','OPEN')->get('discrepancies')->result();
}

}