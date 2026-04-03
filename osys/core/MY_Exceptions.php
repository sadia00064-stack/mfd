<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Exceptions extends CI_Exceptions {

    public function show_404($page = '', $log_error = TRUE) {
        // Log 404 error
        if ($log_error) {
            log_message('error', "404 Page Not Found: {$page}");
        }

        // Show a friendly custom 404 page
        header("HTTP/1.0 404 Not Found");
        include(APPPATH . 'views/errors/custom_404.php');
        exit;
    }

    public function show_error($heading, $message, $template = 'error_general', $status_code = 500) {
		
        $CI =& get_instance();
        $CI->load->helper('email');

        $error_message = is_array($message) ? implode("\n", $message) : $message;

        // Log error message
        log_message('error', "Error:9990 {$heading}\n{$error_message}");/
//var_dump(APPPATH);
//include(APPPATH . 'views/errors/custom_error.php');

        // Send error email notification
        //$this->send_error_email($heading, $error_message);

        // Load custom error page
        header("HTTP/1.0 {$status_code} Internal Server Error");
        include(APPPATH . 'views/errors/custom_error.php');
        exit;
    }

    private function send_error_email($heading, $message) {
        $to = "you@example.com, ray@example.com"; // Change this to your emails
        $subject = "Website Error: {$heading}";
        $body = "An error occurred on the website:\n\n{$message}\n\nDate: " . date('Y-m-d H:i:s');

  //      mail($to, $subject, $body); // Use PHP mail() or integrate CI email library
    }
}
?>