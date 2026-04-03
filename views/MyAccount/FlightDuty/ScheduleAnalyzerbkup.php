<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 700px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
               Schedule Analyzer
            </h4>
<p><?=$dtLeaving;?></p>
</head>
<body>
<?

$timepart=$details["precord"]->leg_in_time;

    $timeIn = date("H:i", strtotime($timepart));
	
	
$timepart=$details["precord"]->leg_out_time ;

    $timeOut = date("H:i", strtotime($timepart));
	
	?>
<!---<div class="vertLine">4444</div>
<div class="analyzerwarp"> work Block-Pilot legal<div class="vertLine1">444</div></div>
---->
<div class="box1">
  <!----<div class="left"><span><?=$timeIn;?></span></div>---->
 <div class="box11">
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
 <div class="box12">ETD:<?php  $time=explode(' ',$f->leg_out_time); $t1=explode(':',$time[1]); echo $t1[0]."".$t1[1];?><br>
 ETA:<?php  $time=explode(' ',$f->leg_in_time); $t1=explode(':',$time[1]); echo $t1[0]."".$t1[1];?>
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
  <div class="box12">ETD:<?php    echo $dleave['to'];?><br>
 ETA:<?php   echo $dleave['from'];?>
 </div>
</div>

  <!---<div class="right"><span><?=$timeOut?></span></div>--->
   <div class="box22">
  <span style="font-size:12px;">8 hour rest period required</span>
  
</div>
</div>
     
        </div>
		<p>
		<p>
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


echo "<span style='color:blue;'>Total Flight Time $adjustedTime </span><br>";
echo "<span style='color:green;'>Duty Time $_adjustedTime1 - $_adjustedTime2= $totalHours:$totalMinutes"." hours total</span>";
		
		?></p>
		<!----<table class="table table-striped table-lightfont dataTable">
		<tr><td> Limit</td><td>Remaining Time</td></tr>
		<?

 foreach($Limit as $l)
                {
            //    echo "	<tr><td> ".$l["LimitType"]."<br></td><td><span style='font-weight:bold'>".$l["HoursLeft"]."</span> </td></tr>";
				
				}
?></table>----></p>
    </div>
</div>



<style>
			
	.modal-dialog 
	{
	max-width: 700px;
	margin: 1.75rem auto;
	}
	
	.analyzerwarp

	{
	border-style: solid;
	padding:20px;
	text-align: center;
	}
	
	.vertLine
	{
	border-left: 5px solid black;
	height: 200px;
	}
	
	.vertLine1
	{
	border-left: 5px solid black;
	height: 200px;
	float:right;
	}
	
	.box11 
	{
	width: 80%;
	height: 200px;
	position: relative;
	border-style: solid;
	text-align:center;
	float: left;
	}
	.box12
	{
	width: 15%;
	height: 195px;
	position: relative;
	border-style: solid;
	text-align:center;
	float: left;
	margin-left:15px;
	border:3px solid blue;
	    font-size: 12px;
	}

	.box22 {
	width: 15%;
	height: 200px;
	position: relative;
	border-style: solid;
	text-align:center;
	float: left;
	border:2px solid red;
	margin-left: 20px;

	}
	
	.box1 {
	width: 100%;
	
	position: relative;
	float:left
	}

	.left, .right 
	{
	width: 2px;
	height: 250px;
	position: absolute;
	top: -20px;
	bottom: 0;
	}

	.left {
	left: 30px;
	background-color: red;
	}

	.right {
	left: 350px;
	background-color: red;
	}
	.time{


	}
</style>