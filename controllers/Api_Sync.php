<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api_Sync extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
     //   $this->load->library('form_validation');
    }

    /**
     * Update MFD password when SMS password is changed
     * Expects: mfd_id, new_password in POST
     */
    public function update_mfd_password() {
        // Validate input
        $this->form_validation->set_rules('mfd_id', 'MFD ID', 'required|numeric');
        $this->form_validation->set_rules('new_password', 'New Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['error' => validation_errors()]));
            return;
        }

        $mfd_id = $this->input->post('mfd_id');
        $new_password = $this->input->post('new_password');

        // Hash the password (use your MFD website's hashing method)
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password in clientinfo table
        $this->db->where('custid', $mfd_id);
        $result = $this->db->update('clientinfo', ['password' => $new_password]);

        if ($result) {
            $response = ['success' => true, 'message' => 'MFD password updated successfully'];
            $status_code = 200;
        } else {
            $response = ['error' => 'Failed to update MFD password'];
            $status_code = 500;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status_code)
            ->set_output(json_encode($response));
    }

    /**
     * Update SMS password when MFD password is changed
     * Expects: custid, new_password in POST
     */
    public function update_sms_password() {
        // Validate input
        $this->form_validation->set_rules('custid', 'Customer ID', 'required|numeric');
        $this->form_validation->set_rules('new_password', 'New Password', 'required');

        if ($this->form_validation->run() === FALSE) {
            $this->output
                ->set_content_type('application/json')
                ->set_status_header(400)
                ->set_output(json_encode(['error' => validation_errors()]));
            return;
        }

        $custid = $this->input->post('custid');
        $new_password = $this->input->post('new_password');

        // Hash the password (use your SMS website's hashing method)
        $hashed_password = password_hash($new_password, PASSWORD_BCRYPT);

        // Update password in users table
        $this->db->where('mfd_id', $custid);
        $result = $this->db->update('users', ['password' => $hashed_password]);

        if ($result) {
            $response = ['success' => true, 'message' => 'SMS password updated successfully'];
            $status_code = 200;
        } else {
            $response = ['error' => 'Failed to update SMS password'];
            $status_code = 500;
        }

        $this->output
            ->set_content_type('application/json')
            ->set_status_header($status_code)
            ->set_output(json_encode($response));
    }
}