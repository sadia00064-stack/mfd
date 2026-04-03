<?php 
defined('BASEPATH') OR exit('No direct script access allowed'); 
 
/** 
 * Stripe Library for CodeIgniter 3.x 

 * This library requires the Stripe PHP bindings and it should be placed in the third_party folder. 
 * It also requires Stripe API configuration file and it should be placed in the config directory. 
 * 

 */ 

class Change_tracker {

    protected $CI;

    public function __construct()
    {
        $this->CI =& get_instance();
    }

    /**
     * Track changes to a record
     */
    public function track($table_name, $record_id, $old_data, $new_data, $change_reason = null)
    {
        $changes = [];
        $user_id = $this->CI->session->userdata('user_id') ?? 0;

        foreach ($old_data as $field => $old_value) {
            if (array_key_exists($field, $new_data) && $old_value != $new_data[$field]) {
                $changes[] = [
                    'table_name' => $table_name,
                    'record_id' => $record_id,
                    'field_name' => $field,
                    'old_value' => $old_value,
                    'new_value' => $new_data[$field],
                    'changed_by' => $user_id,
                    'change_date' => date('Y-m-d H:i:s')
                   
                ];
            }
        }

        if (!empty($changes)) {
            $this->CI->db->insert_batch('change_logs', $changes);
        }
    }

    /**
     * Get change history for a record
     */
    public function get_history($table_name, $record_id)
    {
        $this->CI->db->select('cl.*, u.username as changed_by_name');
        $this->CI->db->from('change_logs cl');
        $this->CI->db->join('users u', 'cl.changed_by = u.id', 'left');
        $this->CI->db->where('cl.table_name', $table_name);
        $this->CI->db->where('cl.record_id', $record_id);
        $this->CI->db->order_by('cl.change_date', 'DESC');
        return $this->CI->db->get()->result_array();
    }
}