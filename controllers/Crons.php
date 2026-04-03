<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crons extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('ClientModel');
        $this->load->model('PilotLeg');
        $this->load->model('PilotModel');
        $this->load->model('AlertModel');
        $this->load->model('EmailModel');
        $this->load->model('AircraftModel');
        //EncryptionModel
    }
    
    public function Index()
    {
        redirect('Crons/Daily');
    }
    
    public function Daily()
    {	error_reporting(-1);
		ini_set('display_errors', 1);
        $clients = $this->ClientModel->getByClause(array("active"=>1, "accounttype"=>1));
		
        foreach($clients as $c)
        {
            $setup = $this->AlertModel->getByClause(array("custid"=>$c->custid));
		//	var_dump($setup);
            if(sizeof($setup) ==0)
            {
                continue; 
            }
            $this->Training($setup[0]);
            $this->Currency($setup[0]);
            $this->DailyMaintenance($setup[0]);  
				
            $this->schedule_reminder($setup[0]);   
           
            $this->schedule_passenger($setup[0]);  
            $this->schedule_pic($setup[0]);   
        }
        log_message('error', 'Done Running Daily Script.');
    }
    
	public function Test()
	{
		 
	 $setup = $this->AlertModel->getByClause(array("custid"=>92209  ));
        
		          $this->schedule_reminder($setup[0]);   
          // $this->schedule_passenger($setup[0]);  
         //   $this->schedule_pic($setup[0]);  
		//log_message('error', 'This is just a test.');
	}
    public function Hourly()
    {
        //, "custid"=>91858
        $clients = $this->ClientModel->getByClause(array("active"=>1, "accounttype"=>1));
        foreach($clients as $c)
        {
            $setup = $this->AlertModel->getByClause(array("custid"=>$c->custid));
            if(sizeof($setup) ==0)
            {
                continue; 
            }
            //Hourly maintenance 
            $this->HourlyMaitenance($setup[0]);
        }
		log_message('error', 'Done Running Hourly Script.');
    }
    
    
    private function Training($setup)
    {
        $all = $this->PilotModel->getPilotRemindersForAlert($setup->custid, 'Pilot Qualifications');
        //30 days 
        if($setup->training30days == 1)
        {
            $res = $this->FilterArray('daystildue', '30', $all);
            //Iterate through and send mail 
            $subject = "Training Notification";
            foreach($res as $r)
            {
                $msg = "Hi ".$r->firstname.", ".$r->type." is due in 30 days";
                $msg2 = "Hi <br /> ".$r->type." for pilot <strong>".$r->pilotname."</strong> is due in 30 days";
                
                //To pilot
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $r->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg2,
                        "HTML",  "Normal");
            }
        }
        
        //15 days 
        if($setup->training15days == 1)
        {
            $res = $this->FilterArray('daystildue', '15', $all);
            //Iterate through and send mail 
            $subject = "Training Notification";
            foreach($res as $r)
            {
                $msg = "Hi ".$r->firstname.", ".$r->type." is due in 15 days";
                $msg2 = "Hi <br />".$r->type." for pilot <strong>".$r->pilotname."</strong> is due in 15 days";
                
                //To pilot
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $r->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg2,
                        "HTML",  "Normal");
            }
        }
        
        //15 days 
        if($setup->trainingdue == 1)
        {
            $res = $this->FilterArray('daystildue', '0', $all);
            //Iterate through and send mail 
            $subject = "Training Notification";
            foreach($res as $r)
            {
                $msg = "Hi ".$r->firstname.", ".$r->type." is due";
                $msg2 = "Hi <br /> ".$r->type." for pilot <strong>".$r->pilotname."</strong> is due";
                
                //To pilot
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $r->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg2,
                        "HTML",  "Normal");
            }
        }
        
    }
    
    
    private function Currency($setup)
    {
        $all = $this->PilotModel->getPilotRemindersForAlert($setup->custid, 'Pilot Currency');
        //30 days 
        if($setup->currency30days == 1)
        {
            $res = $this->FilterArray('daystildue', '30', $all);
            //Iterate through and send mail 
            $subject = "Currency Notification";
            foreach($res as $r)
            {
                $msg = "Hi ".$r->firstname.", ".$r->type." is due in 30 days";
                $msg2 = "Hi <br /> ".$r->type." for pilot <strong>".$r->pilotname."</strong> is due in 30 days";
                
                //To pilot
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $r->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg2,
                        "HTML",  "Normal");
            }
        }
        
        //15 days 
        if($setup->currency15days == 1)
        {
            $res = $this->FilterArray('daystildue', '15', $all);
            //Iterate through and send mail 
            $subject = "Currency Notification";
            foreach($res as $r)
            {
                $msg = "Hi ".$r->firstname.", ".$r->type." is due in 15 days";
                $msg2 = "Hi <br /> ".$r->type." for pilot <strong>".$r->pilotname."</strong> is due in 15 days";
                
                //To pilot
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $r->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg2,
                        "HTML",  "Normal");
            }
        }
        
        //15 days 
        if($setup->currencydue == 1)
        {
            $res = $this->FilterArray('daystildue', '0', $all);
            //Iterate through and send mail 
            $subject = "Currency Notification";
            foreach($res as $r)
            {
                $msg = "Hi ".$r->firstname.", ".$r->type." is due";
                $msg2 = "Hi <br /> ".$r->type." for pilot <strong>".$r->pilotname."</strong> is due";
                
                //To pilot
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $r->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg2,
                        "HTML",  "Normal");
            }
        }
        
    }
    
    
    private function DailyMaintenance($setup)
    {
        $all = $this->AircraftModel->GetAircraftDateReminderforAlert($setup->custid);
        //30 days 
        if($setup->maintenance30days == 1)
        {
            $res = $this->FilterArray('daystildue', '30', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Due Notification";
            foreach($res as $r)
            {
                $msg = "Hi,  <br /> ".$r->type." is due in 30 days";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
        //15 days 
        if($setup->maintenance15days == 1)
        {
            $res = $this->FilterArray('daystildue', '15', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Due Notification";
            foreach($res as $r)
            {
                $msg = "Hi, <br /> ".$r->type." is due in 15 days";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
        //15 days 
        if($setup->maintenancedue == 1)
        {
            $res = $this->FilterArray('daystildue', '0', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Notification";
            foreach($res as $r)
            {
                $msg = "Hi, <br /> ".$r->type." is due";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
    }
    
    
     
    private function HourlyMaitenance($setup)
    {
        $all = $this->AircraftModel->GetAircraftHourReminderforAlert($setup->custid);
        //25 hours
        if($setup->maintenance25hours == 1)
        {
            $res = $this->FilterArray('nextinspectiondue', '25', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Due Notification";
            foreach($res as $r)
            {
                $msg = "Hi,  <br /> ".$r->type." is due in 25 hours";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
        //10 hours 
        if($setup->maintenance10hours == 1)
        {
            $res = $this->FilterArray('nextinspectiondue', '10', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Due Notification";
            foreach($res as $r)
            {
                $msg = "Hi, <br /> ".$r->type." is due in 10 hours";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
        //5 hours 
        if($setup->maintenance5hours == 1)
        {
            $res = $this->FilterArray('nextinspectiondue', '5', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Notification";
            foreach($res as $r)
            {
                $msg = "Hi, <br /> ".$r->type." is due in 5 hours";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
        
        if($setup->maintenancehoursdue == 1)
        {
            $res = $this->FilterArray('nextinspectiondue', '0', $all);
            //Iterate through and send mail 
            $subject = "Maintenance Notification";
            foreach($res as $r)
            {
                $msg = "Hi, <br /> ".$r->type." is due";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $setup->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
            }
        }
        
    }
    
    
    public function FilterArray($aFilterKey, $aFilterValue, $array) 
    {
        $filtered_array = array();
        foreach ($array as $value) {
            if (isset($value->$aFilterKey)) {
                if ($value->$aFilterKey == $aFilterValue) {
                    $filtered_array[] = $value;
                }
            }
        }

        return $filtered_array;
    }


    //New addition 19/11/2019
    public function FulfillPayments()
    {
        $this->load->model('StripeCheckout');
        $this->load->library('stripe_lib'); 
        $checkouts = $this->stripe_lib->FullfillCheckout('');
        $date = date('Y-m-d H:i:s');
        foreach($checkouts as $c)
        {
            //Cross the database for duplicate 
            $ck = $this->StripeCheckout->getByClause(array('refid'=>$c->id));
            if($ck)
                continue; 
            $line = $c->display_items[0];
            //var_dump($c);
            $ck = array('custid'=>$c->client_reference_id, 'refid'=>$c->id, 'email'=>$c->customer_email, 
            'amount'=>$line->amount/100, 'currency'=>$line->currency, 'description'=>$line->custom->description, 
            'paymenttype'=>$c->payment_method_types[0], 'datefetched'=>$date);
            $this->StripeCheckout->insert($ck);
        }
    }
/********************/

    public function schedule_reminder($setup) {
        // Fetch flights where ETA has passed 30 minutes and notification not sent
		
			///for pending status
			 if($setup->schedulependinglog == 1)
        {
			$from = date('Y/m/d', strtotime('-2 days'));
			$to = date('Y/m/d');
        $pilotlegs1 = $this->PilotLeg->getPilotPendingLogBook($setup->custid, '', '', '', $from, $to, '','',1, '');
	//	var_dump($pilotlegs1);
		if(!(empty($pilotlegs1[0]))){
		
		//$pilotlegs[0]->email="afshan.mukhtar@gmail.com";
		$subject="Action Required: Complete Your Flight Log ";
		$firstname=$pilotlegs1[0]->firstname;
		$companyname=$pilotlegs1[0]->companyname;
		$url=site_url().'/MyAccount/Login/?sfid='.$pilotlegs1[0]->id.'&tripId='.$pilotlegs1[0]->scheduleflightid.'&pilotid='.$pilotlegs1[0]->pilotid; 
		$msg='Hello '.$firstname.', <br><br>A flight log is still pending completion. Please follow the link below to review and complete the entry. <br><br><a href="'.$url.'" style="
    background-color: #047bf8;
    border: 0;
    border-radius: 5px;
    color: #fff;
    cursor: pointer;
    font-size: 18px;
 
    outline: 0;
    padding: 5px 11px;
 
    text-align: center;
    text-decoration: none;


    font-size: 16px;
">Click here</a><br><p>If you’ve already completed it, no action is needed. 
<br>
 <br>

Thank you,<br> '.$companyname.'</p><br><br>';
		//$msg = "Hi, <br /> ".$pilotlegs[0]->type." is due";              
		//$msg = "Hi, <br /> ".$pilotlegs[0]->type." is due";              
                
                $this->EmailModel->SendEmailInfo("info@myFLIGHTDATA.com", $pilotlegs1[0]->email, "", "", $subject,$msg,
                        "HTML",  "Normal");
						
		}}
		
    }	
	
	////Prior 24 hours mail 
	public function schedule_passenger($setup) 
	{	
        // Fetch flights where ETA has passed 30 minutes and notification not sent
		
		//var_dump($setup);
		
			///for pending status
			 if($setup->passengerreminder == 1)
        {
			//$from = date('Y/m/d', strtotime('-2 days'));
			//$to = date('Y/m/d');
			$from = date("Y/m/d H:i:s"); // Current date and time
			$to = date("Y/m/d H:i:s", strtotime("+24 hours")); // 24 hours ahead

			$pilotlegs1 = $this->PilotLeg->getPassengerPendingLogBook($setup->custid, '', '', '', $from, $to, '','',1, '');
			
			//var_dump($pilotlegs1); die;
			$cmdtext="SELECT * FROM `clientinfo` where custid=".$setup->custid; 
			$query = $this->db->query($cmdtext);
			$res = $query->result();
			$operatorName=$res[0]->firstname;
			$operatorAddress=$res[0]->address1;
			$operatorPhone=$res[0]->phone;
			$operatorCity=$res[0]->city;
			$operatorStateZip=$res[0]->state;
			
			
			//if(!(empty($pilotlegs[0]))){
			foreach($pilotlegs1 as $pilotleg)
			{
	
				$customerName=$pasengerEmail=$pilotleg->emailto;
				$__customerName=$pilotleg->passenger_name;
				$pilotName=$pilotleg->firstname;
				$pilotEmail=$pilotleg->email;

				$flightNotes=$pilotleg->pnotes;

				$departureAirport=strtoupper($pilotleg->departure_airport);
				$arrivalAirport=strtoupper($pilotleg->arrival_airport);

				//$date = DateTime::createFromFormat("Y-m-d ", $pilotleg->leg_in_time);
				//$formattedDate = $date->format("m-d-Y"); // Example format: 01-03-2025 09:00

				$time=explode(' ',$pilotleg->leg_in_time);
				$formattedDate = date("m-d-Y", strtotime($time[0])); // Convert format
				
				$departureDate= $formattedDate;//$pilotleg->formattedDate;
				$departureTime=$time[1];
				$aircraftType=$pilotleg->aircraft_type;
				$aircraftTailNumber=$pilotleg->aircrafttailnumber;
		
		
			$time1 = $departureTime; // Example time in 24-hour format
			$_formatted_time = date("h:i A", strtotime($time1));

		
		//$subject = "Reminder: Your Flight with $operatorName is Tomorrow!";
		$subject = "Important Information about your Flight Tomorrow ";

		$message = "<html>
		<head>
			<title></title>
		</head>
		<body>
			<p>Dear $customerName,</p><br>
			<p>This is a friendly reminder that your flight with <strong>$operatorName</strong> departs tomorrow! We're excited to have you on board and will see you at the location listed below.</p>
			
			<p><strong>$operatorAddress</strong><br>
			$operatorCity, $operatorStateZip</p>
			
			<p><strong>Notes:</strong> $flightNotes</p>

			<p><strong>Flight Details:</strong></p>
			<p>Departure Airport: <strong>$departureAirport</strong></p>
			<p>Arrival Airport: <strong>$arrivalAirport</strong></p>
			<p>Departure Date: <strong>$departureDate</strong></p>
			<p>Departure Time: <strong>$_formatted_time</strong></p>
			<p>Aircraft: <strong>$aircraftType</strong> (Tail Number: <strong>$aircraftTailNumber</strong>)</p>

			<p><strong>Pilot Contact Information:</strong></p>
			<p>Pilot Name: <strong>$pilotName</strong></p>
		  
			<p>Email: <a href='mailto:$pilotEmail'>$pilotEmail</a></p>

			<p>As a safety reminder, please review our previous email regarding hazardous materials to ensure you are not carrying any prohibited items on board.</p>

			<p>We look forward to seeing you tomorrow!</p>

			<p>Sincerely,</p>
			<p>The <strong>$operatorName</strong> Team</p>
		</body>
		</html>";
	$message='<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Dear '.$__customerName.',</p><br>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Thank you for booking your upcoming charter flight with us. We want to take this opportunity to inform you about our Passenger Notification System, which ensures compliance with FAA regulations regarding the transportation of hazardous materials.</p><br>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>&nbsp;</strong></p>
<p style="text-align: center; margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Prohibited Hazardous Materials on Aircraft</strong></p>
<p style="text-align: center; margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>&nbsp;</strong></p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Certain hazardous materials are not permitted to be loaded onto the aircraft.</strong> A detailed list of these items, along with additional safety information, can be found at the FAA website here: <a href="http://www.faa.gov/go/packsafe">www.faa.gov/go/packsafe</a>.</p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Lithium batteries present a risk of both igniting and fueling fires in aircraft cargo/baggage compartments.</strong> To reduce the risk of lithium battery fires, and comply with the regulations please review the following. Ask your pilot if you have any questions.</p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">You may carry on certain batteries and certain other materials if in compliance with <a href="https://www.ecfr.gov/current/title-49/subtitle-B/chapter-I/subchapter-C/part-175/subpart-A/section-175.10" target="_blank">49 CFR 175.10 Exceptions for passengers, crewmembers, and air operators.</a></p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Do not pack lithium batteries bags that will be out of reach in our cargo area of the aircraft. Keep them within reach.</p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>FAA SAFO 15003 Fire Risk of Electronic Cigarettes</strong></p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><a href="https://www.faa.gov/sites/faa.gov/files/other_visit/aviation_industry/airline_operators/airline_safety/SAFO15003.pdf" target="_blank">https://www.faa.gov/sites/faa.gov/files/other_visit/aviation_industry/airline_operators/airline_safety/SAFO15003.pdf</a></p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>&nbsp;</strong></p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>&nbsp;</strong></p>
<p style="text-align: center; margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><strong>Verbal Confirmation Before Boarding</strong></p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Upon arrival and before boarding, the Pilot in Command (PIC) will:</p>
<ol style="margin-top: 0cm; margin-bottom: 0cm;" start="1" type="1">
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Confirm with you that you have been notified about the restrictions.</li>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Answer any questions you may have about hazardous materials.</li>
  <li style="margin-top: 0cm; margin-right: 0cm; margin-bottom: 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Ensure you have reviewed the visual examples provided at the boarding location.</li>
</ol>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">If you have any questions prior to your flight, feel free to contact us. Your safety is our top priority, and we appreciate your cooperation in adhering to these important guidelines.</p>
<p style="margin: 0cm 0cm 10pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;">Thank you for flying with us. We look forward to providing you with a safe and comfortable journey.</p>
<p style="margin: 0cm 0cm 8pt; line-height: 115%; font-size: 12pt; font-family: Aptos, sans-serif;"><span style="font-size: 12.0pt; line-height: 115%; font-family: Aptos, sans-serif;">Best regards,</span></p><p>'.$operatorName.'</p><p>'.$operatorPhone.'</p>';
	//$this->EmailModel->SendEmailInfo("", $pasengerEmail, "", "", $subject, $message, "HTMl", "Normal","https://myflightdata.com/assets/Passenger_Notification_regarding_Hazardous_Materials.pdf");
	$this->EmailModel->SendEmailInfo("", $pasengerEmail, "", "", $subject, $message, "HTMl", "Normal");
		}}
		
    }	
	
	////Prior 24 hours mail 
	public function schedule_pic($setup) 
	{	
        // Fetch flights where ETA has passed 30 minutes and notification not sent
		
		//var_dump($setup);
		
			///for pending status
			 if($setup->picreminder == 1)
        {
			//$from = date('Y/m/d', strtotime('-2 days'));
			//$to = date('Y/m/d');
			$from = date("Y/m/d H:i:s"); // Current date and time
			$to = date("Y/m/d H:i:s", strtotime("+24 hours")); // 24 hours ahead

			$pilotlegs1 = $this->PilotLeg->getPassengerPendingLogBook($setup->custid, '', '', '', $from, $to, '','',1, '');
			
			
			$cmdtext="SELECT * FROM `clientinfo` where custid=".$setup->custid; 
			$query = $this->db->query($cmdtext);
			$res = $query->result();
			$operatorName=$res[0]->firstname;
			$operatorAddress=$res[0]->address1;
			$operatorCity=$res[0]->city;
			$operatorStateZip=$res[0]->state;
			
			
			//if(!(empty($pilotlegs[0]))){
			foreach($pilotlegs1 as $pilotleg)
			{
	
				$customerName=$pasengerEmail=$pilotleg->emailto;
				$pilotName=$pilotleg->firstname;
				$pilotEmail= $pilotleg->email;

				$flightNotes=$pilotleg->pnotes;
				$flightNotes2=$pilotleg->notes;

				$departureAirport=strtoupper($pilotleg->departure_airport);
				$arrivalAirport=strtoupper($pilotleg->arrival_airport);
				
				$cmdtext="SELECT * FROM `scheduleflightpassenger` where scheduleflightid =".$pilotleg->scheduleflightid ; 
			$query = $this->db->query($cmdtext);
			$res = $query->result();
			$Additionalpassengers='';
			$first=true;
			
			///fetch phone no for lead passenger
			$this->db->select('phone');
			$this->db->from('customer');
			$this->db->where('email', $email); // Replace $email with the actual email variable
			$this->db->order_by('id', 'ASC'); // Ensure it gets the first record
			$this->db->limit(1);
			$query = $this->db->get();

			$phone = ($query->num_rows() > 0) ? $query->row()->phone : null;
			///

			foreach($res as $r)
				if ($first) {
				$Additionalpassengers .= '<p>' . $r->name .'</p><p>'.$phone.'</p><p>'.$pasengerEmail.'</p>';
				$first = false; // Ensure only the first record gets the email
				} else {
				$Additionalpassengers .= '<p>' . $r->name . '</p>';
			//$Additionalpassengers .='<p>'.$r->name.'</p>';
			

				//$date = DateTime::createFromFormat("Y-m-d ", $pilotleg->leg_in_time);
				//$formattedDate = $date->format("m-d-Y"); // Example format: 01-03-2025 09:00

				$time=explode(' ',$pilotleg->leg_in_time);
				$formattedDate = date("m-d-Y", strtotime($time[0])); // Convert format
				
				$departureDate= $formattedDate;//$pilotleg->formattedDate;
				$departureTime=$time[1];
				$aircraftType=$pilotleg->aircraft_type;
				$aircraftTailNumber=$pilotleg->aircrafttailnumber;
		
		
		$subject = "$departureAirport to $arrivalAirport";

		$message = "<html>
		<head>
			<title></title>
		</head>
		<body>
			<p>Dear $pilotName,</p>
			<br>

			<p>Scheduled departure from $departureAirport tomorrow at $departureDate $departureTime. </p>
			<br>
			<p><strong>Passenger Information:</strong></p>
			$Additionalpassengers

			<p>$flightNotes2</p>
			<p>$flightNotes</p>
<p></p>


			
		</body>
		</html>";

	$this->EmailModel->SendEmailInfo("", $pilotEmail, "", "", $subject, $message, "HTMl", "Normal");
		}}
		
    }	
}
	}