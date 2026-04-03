<?php
class AircraftStatusModel extends CI_Model {
public function set_status($tail,$status){
$this->db->replace('aircraft_status',['tail_number'=>$tail,'status'=>$status,'updated_at'=>date('Y-m-d H:i:s')]);
}
}