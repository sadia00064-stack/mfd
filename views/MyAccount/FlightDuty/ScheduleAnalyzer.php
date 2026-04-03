<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


<div class="modal-dialog modal-centered" role="document" style="max-width: 700px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 20px 10px;">
        

<?

$timepart=$details["precord"]->leg_in_time;

    $timeIn = date("H:i", strtotime($timepart));
	
	
$timepart=$details["precord"]->leg_out_time ;

    $timeOut = date("H:i", strtotime($timepart));
	
	?>
<!---<div class="vertLine">4444</div>
<div class="analyzerwarp"> work Block-Pilot legal<div class="vertLine1">444</div></div>
---->

        </div>
		



 <div class="container">
        <h2 class="text-center"><i class="fas fa-clock"></i> Flight Timeline <?=$dtLeaving;?></h2>
        
        <div class="timeline d-flex justify-content-between">
            <div class="timeline-item">
                <i class="fas fa-moon timeline-icon"></i>
                <p class="timeline-label">00:00<br> Duty Start</p>
            </div>
            
			 <? 
$timeArray = array();
$timeArray1 = array();
$startMinTime=$endMaxTime=array();
if(count($flights)>0)
 foreach($flights as $f) { 
 $startDateTime1 = new DateTime($f->leg_out_time);
 $startDateTime2 = new DateTime($f->leg_in_time);
 $interval = $startDateTime1->diff($startDateTime2);


$startMinTime[]= $startDateTime1->format('H:i');
$endMaxTime[]= $startDateTime2->format('H:i');
// Access the difference in hours and minutes
$hours = $interval->h;
$minutes = $interval->i;

 $timeArray[]=array('hours' => $hours, 'minutes' => $minutes);
 $timeArray1[]=array('hours' => $hours, 'minutes' => $minutes);
 ?>
 
 <div class="timeline-item flight">
                <i class="fa-solid fa-plane timeline-icon"></i>
                <p class="timeline-label"><?php  $time=explode(' ',$f->leg_out_time); $t1=explode(':',$time[1]); echo $t1[0]."".$t1[1];?> - <?php  $time=explode(' ',$f->leg_in_time); $t1=explode(':',$time[1]); echo $t1[0]."".$t1[1];?></p>
            </div>
 <? } 
 $startDateTime = new DateTime($dtLeaving." ".$dleave['to']);
$endDateTime = new DateTime($dtLeaving." ".$dleave['from']);
 
 
$startMinTime[]= $startDateTime->format('H:i');
$endMaxTime[]= $endDateTime->format('H:i');

// Adjust start time to be one hour earlier
$startDateTime->modify('-1 hour');

// Add 30 minutes to the end time
$endDateTime->modify('+30 minutes');

// Calculate the difference
$interval = $startDateTime->diff($endDateTime);

// Access the difference in hours and minutes
$hours = $interval->h;
$minutes = $interval->i;
 $timeArray[]=array('hours' => $hours, 'minutes' => $minutes);
// echo "Adjusted Start Time: " . $startDateTime->format('Y-m-d H:i:s') . "<br>";
//echo "Adjusted End Time: " . $endDateTime->format('Y-m-d H:i:s') . "<br>";
//echo "Difference: $hours hours, $minutes minutes";
 ?>
	
			<div class="timeline-item flight">
                <i class="fa-solid fa-plane timeline-icon"></i>
                <p class="timeline-label"><?php    echo $dleave['to'];?>- <?php   echo $dleave['from'];?></p>
            </div>
          
            <div class="timeline-item">
                <i class="fas fa-sun timeline-icon"></i>
                <p class="timeline-label">23:59<br> Duty End</p>
            </div>
        </div>
	<?php 
		   
			 $_timestart = $startMinTime; //ETD ETA

// Convert time strings to timestamps
$timestamps = array_map('strtotime', $_timestart);

// Find the minimum timestamp
$minTimestamp = min($timestamps);

// Add half an hour (1800 seconds) to the minimum timestamp
$minTimestamp -= 3600;

// Convert the adjusted timestamp back to time string
$_adjustedTime1 = date("H:i", $minTimestamp);



 $_timestart = $endMaxTime; //array("10:30", "08:45", "12:15", "09:00");

// Convert time strings to timestamps
$timestamps = array_map('strtotime', $_timestart);

// Find the minimum timestamp
$minTimestamp = min($timestamps);

// Add half an hour (1800 seconds) to the minimum timestamp
$minTimestamp += 1800;

// Convert the adjusted timestamp back to time string
$_adjustedTime2 = date("H:i", $minTimestamp);
//echo "The minimum time in the array plus half an hour is: " . $adjustedTime; 

		foreach ($timeArray as $time) {
    $totalHours += $time['hours'];
    $totalMinutes += $time['minutes'];
}

// Adjust total if minutes exceed 60
$totalHours += floor($totalMinutes / 60);
$totalMinutes = $totalMinutes % 60;

$_time = $totalHours.":".$totalMinutes;

// Create DateTime object from the time string
$dateTime_ = DateTime::createFromFormat('H:i', $_time);

// Subtract 1 hour and 30 minutes
$dateTime_->sub(new DateInterval('PT1H30M'));

// Get the adjusted time
$adjustedTime = $dateTime_->format('H:i');

		
		?>
        <div class="summary">
            <p><strong>Total Flight Time:</strong> <?=$adjustedTime?></p>
            <p><strong>Duty Period:</strong> <? echo "<span >Start $_adjustedTime1 End $_adjustedTime2= $totalHours:$totalMinutes"." hours total</span>"; ?></p>
        </div>
    </div>
	
	
	
    </div>
</div>


    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1100px;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin: auto;
        }
        .timeline {
            position: relative;
            width: 100%;
            background: #e0e0e0;
            border-radius: 8px;
            margin: 20px 0;
            padding: 20px;
        }
        .timeline::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: #007bff;
            transform: translateY(-50%);
        }
        .timeline-item {
            position: relative;
            display: inline-block;
            width: 15%;
            text-align: center;
            padding: 8px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            margin: 5px;
        }
        .timeline-item.flight {
            background: #f8f9fa;
            border: 2px solid #007bff;
        }
        .timeline-icon {
            font-size: 18px;
            color: #007bff;
            margin-bottom: 5px;
        }
        .timeline-label {
            font-weight: bold;
            font-size: 12px;
            color: #333;
        }
		    .summary {
            margin-top: 20px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .summary p {
            margin: 5px 0;
            font-size: 14px;
        }
    </style>