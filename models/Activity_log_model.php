<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Activity_log_model extends CI_Model
{
    protected $table = 'directory_activity_log';

    /**
     * Insert activity log
     */
    public function add($data)
    {
        return $this->db->insert($this->table, [
            'directory_id' => $data['directory_id'],
         
            'user_id'      => $data['user_id'],
            'user'    => $data['user'], 
            'access_type'    => $data['access_type'], 
            'action'       => $data['action'],
            'description'  => $data['description'],
            
            'created_at'   => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get activity logs by directory
     */
 
    public function get_by_directory($directory_id)
    {
        return $this->db
            ->select("
                DATE_FORMAT(created_at, '%m/%d/%Y') as log_date,
                user as user_display,
                access_type,
                description
            ")
            ->where('directory_id', $directory_id)
            ->order_by('created_at', 'DESC')
            ->get($this->table)
            ->result_array();
    }
    /**
     * Check if any activity exists
     */
    public function has_activity($directory_id)
    {
        return $this->db
            ->where('directory_id', $directory_id)
            ->count_all_results($this->table) > 0;
    }
}
