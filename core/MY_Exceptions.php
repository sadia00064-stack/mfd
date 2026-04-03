<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Exceptions extends CI_Exceptions {
    public function __construct() {
        parent::__construct();
        log_message('error', 'MY_Exceptions is Loaded!');
    }

    public function show_exception($exception) {
        set_status_header(500);
		  include(APPPATH . 'views/errors/custom_error.php');
        //echo "Something went wrong. Please try again later.";
        exit;
    }
}
