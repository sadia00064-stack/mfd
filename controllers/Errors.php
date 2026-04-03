<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Errors extends CI_Controller {
    public function custom_500() {
        $this->output->set_status_header(500);
        $this->load->view('errors/custom_error');
    }
}
