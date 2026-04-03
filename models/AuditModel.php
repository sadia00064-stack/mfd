<?php
class AuditModel extends CI_Model {
public function log($entity,$id,$action,$meta,$user){
$this->db->insert('audit_log',[
'entity_type'=>$entity,'entity_id'=>$id,'action'=>$action,
'meta'=>json_encode($meta),'user_id'=>$user,'created_at'=>date('Y-m-d H:i:s')
]);
}
}