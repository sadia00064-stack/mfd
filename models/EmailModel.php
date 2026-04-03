<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Mailing
 *
 * @author CLASSIC
 */
class EmailModel extends CI_Model{
    //put your code here
    var $from;
    var $name; 
    var $notification; 
    public function __construct() {
        parent::__construct();
        
        $this->load->helper(array('email'));
        $this->load->library(array('email'));
        
        
//        $this->from = $this->config->item('FromEmail');
//        $this->name = $this->config->item('FromName');
//        $this->notification = $this->config->item('BookingNotification');
    }
    
    public function SendEmailInfo($from, $to, $cc, $bcc, $subject,$body, $format = "HTML", $priority = "Normal",$attachmentUrl = null)
    {
        //Load email library 
//        $econfig = Array(
//            'protocol' => 'smtp',
//            'smtp_host' => 'mail.myflightdata.com',
//            'smtp_port' => '25',
//            'smtp_user' => 'info@myflightdata.com',
//            'smtp_pass' => 'kcj5J3#1',
//            'mailtype'  => 'html', 
//            'charset'   => 'iso-8859-1'
//        );
         $econfig = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'mail.myflightdata.com',
            'smtp_port' => '25',
            'smtp_user' => 'info@myflightdata.com',
            'smtp_pass' => 'w8K3fv!4',
            'mailtype'  => 'html', 
            'charset'   => 'iso-8859-1'
        );
        $this->load->library('email', $econfig);
        $this->email->set_newline("\r\n");
        $this->email->set_mailtype("html");
          
         //$this->email->from('info@myflightdata.com'); 
		  $this->email->from('info@myflightdata.com', 'myFLIGHTDATA');
         $this->email->to($to);
         $this->email->cc($cc);
         $this->email->bcc($bcc);
         $this->email->subject($subject); 
         $this->email->message($body); 
       // Check if there's an attachment
   // Handle Attachment (if provided)
    $tempFilePath = null;
    if (!empty($attachmentUrl)) {
        $tempFilePath = FCPATH . 'assets/Passenger_Notification_regarding_Hazardous_Materials.pdf'; // Save file temporarily
       // file_put_contents($tempFilePath, file_get_contents($attachmentUrl)); // Download file

        if (file_exists($tempFilePath)) {
            $this->email->attach($tempFilePath);
        }
    }
	//var_dump($file_exists($tempFilePath));
         //Send mail 
         $this->email->send();
         echo $this->email->print_debugger();
    }
    
    public function SendEmails($from, $to, $cc, $bcc, $subject,$body, $format = "HTML", $priority = "Normal", $attachmentPath = null)
    {
        //Load email library 
        $econfig = Array(
            'protocol' => 'smtp',
            'smtp_host' => 'mail.myflightdata.com',
            'smtp_port' => '25',
            'smtp_user' => 'info@myflightdata.com',//'emailverification@myflightdata.com',
            'smtp_pass' => 'w8K3fv!4',
            'mailtype'  => 'html', 
            'charset'   => 'iso-8859-1'
        );
        $this->load->library('email', $econfig);
        $this->email->set_newline("\r\n");
        $this->email->set_mailtype("html");
          
        // $this->email->from('info@myflightdata.com'); 
		 $this->email->from('info@myflightdata.com', 'myFLIGHTDATA');
         $this->email->to($to);
         $this->email->cc($cc);
         $this->email->bcc($bcc);
         $this->email->subject($subject); 
         $this->email->message($body); 
   
         //Send mail 
         $this->email->send();
//         echo $this->email->print_debugger();
    }
}