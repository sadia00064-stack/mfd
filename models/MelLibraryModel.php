<?php

class MelLibraryModel extends CI_Model {
public function current_items(){
return $this->db->select('mi.*')
->from('mel_items mi')
//->join('mel_libraries ml','ml.id=mi.library_id')
//->where('ml.is_active',1)
->get()->result();
}
}