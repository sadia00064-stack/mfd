<?php
class MelModel extends CI_Model {
public function get_catA_interval($id){
    $row = $this->db->select('category_a_interval_days')
             ->get_where('mel_items',['id'=>$id])->row();
    return $row ? (int)$row->category_a_interval_days : null;
}


public function create_deferral($p,$user_id,$operator_id=1){
$data=[
'discrepancy_id'=>$p['discrepancy_id'],
'mel_item_id'=>$p['mel_item_id'],
'tail_number'=>$p['tail_number'],
'category'=>$p['category'],
'start_date'=>$p['start_date'],
'due_date'=>$p['due_date'],
'status'=>'ACTIVE',
'created_by'=>$user_id,
'operator_id'=>$operator_id,
'created_at'=>date('Y-m-d H:i:s')
];
$this->db->insert('mel_deferrals',$data);
return $this->db->insert_id();
}
public function extend_deferral($id,$new_due,$reason,$fsdo_doc,$user_id) {
    // log extension
    $this->db->insert('mel_extensions', [
        'mel_deferral_id'=>$id,
        'reason'=>$reason,
        'fsdo_doc'=>$fsdo_doc,
        'new_due_date'=>$new_due,
        'requested_by'=>$user_id,
        'requested_at'=>date('Y-m-d H:i:s')
    ]);

    // update main deferral
    $this->db->where('id',$id)->update('mel_deferrals', [
        'due_date'=>$new_due,
        'status'=>'EXTENDED',
        'updated_at'=>date('Y-m-d H:i:s'),
        'updated_by'=>$user_id
    ]);
}


public function detail($id){
 $def = $this->db->select('md.*, mi.title as item_title')
        ->from('mel_deferrals md')
        ->join('mel_items mi','mi.id=md.mel_item_id')
        ->where('md.id', $id)
        ->get()
        ->row();

    if ($def) {
        $def->extensions = $this->get_extensions($id);
    }

    return $def;
}
public function close_deferral($id, $notes, $user_id) {
    // Optionally store notes in a separate table or append to extensions
    $this->db->where('id',$id)->update('mel_deferrals', [
        'status'     => 'CLOSED',
        'closed_by'  => $user_id,
        'closed_at'  => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s'),
        'updated_by' => $user_id,
        'close_notes'=> $notes  // add column if you want to persist notes
    ]);
}

public function active_list($operator_id){
    return $this->db->select('md.*, mi.title as item_title')
        ->from('mel_deferrals md')
        ->join('mel_items mi', 'mi.id = md.mel_item_id')
        ->where('md.status', 'ACTIVE')
        ->where('md.operator_id', $operator_id) // 🔑 filter by operator_id
        ->order_by('md.due_date', 'ASC')
        ->get()
        ->result();
}


public function history_list(){
return $this->db->select('md.*,mi.title as item_title')
->from('mel_deferrals md')
->join('mel_items mi','mi.id=md.mel_item_id')
->where('md.status','CLOSED')->get()->result();
}


public function faa_overview(){
return $this->db->select('md.*,mi.title as item_title')
->from('mel_deferrals md')
->join('mel_items mi','mi.id=md.mel_item_id')
->get()->result();
}
public function get_extensions($deferral_id) {
    return $this->db->get_where('mel_extensions', ['mel_deferral_id' => $deferral_id])
                    ->result();
}
}