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
 <div class="timeline-container">
        <!-- Time labels -->
        <div class="time-labels">
            <span>00:00</span>
            <span>02:00</span>
            <span>04:00</span>
            <span>06:00</span>
            <span>08:00</span>
            <span>10:00</span>
            <span>12:00</span>
            <span>14:00</span>
            <span>16:00</span>
            <span>18:00</span>
            <span>20:00</span>
            <span>22:00</span>
            <span>23:59</span>
        </div>

        <!-- Timeline and rest period side by side -->
        <div class="timeline-wrapper">
            <div class="timeline-bar" id="timeline">
                <!-- Dynamic elements will be added here -->
            </div>
        </div>
    </div>
	
	<script>
        // Sample schedule data with multiple ETD and ETA times
        const schedules = [
            { etd: "09:00", eta: "12:00" },
            { etd: "14:00", eta: "16:00" },
            { etd: "16:30", eta: "19:00" },
            { etd: "20:00", eta: "22:00" },
            { etd: "12:00", eta: "23:44" },
            { etd: "23:45", eta: "23:59" }
        ];

        // Function to calculate percentage position based on time
        function calculatePosition(time) {
            const [hours, minutes] = time.split(":").map(Number);
            const totalMinutes = hours * 60 + minutes;
            const totalDayMinutes = 24 * 60;
            return (totalMinutes / totalDayMinutes) * 100; // Returns position in percentage
        }

        // Function to check if two events overlap in time
        function isOverlap(event1, event2) {
            return !(event1.end <= event2.start || event1.start >= event2.end);
        }

        // Function to draw all schedules on the timeline
        function drawTimeline() {
            const timeline = document.getElementById("timeline");
            const eventRows = []; // Array to track rows of events

            // Iterate through each schedule and create a blue box for each ETD to ETA period
            schedules.forEach((schedule) => {
                const etdPosition = calculatePosition(schedule.etd);
                const etaPosition = calculatePosition(schedule.eta);
                const duration = etaPosition - etdPosition;

                // Determine the row this event should be in to avoid overlapping
                let row = 0;
                while (eventRows[row] && eventRows[row].some(event => isOverlap(event, { start: etdPosition, end: etaPosition }))) {
                    row++;
                }

                if (!eventRows[row]) eventRows[row] = []; // Create new row if it doesn't exist
                eventRows[row].push({ start: etdPosition, end: etaPosition });

                // Create the blue box for ETD to ETA
                const blueBox = document.createElement("div");
                blueBox.classList.add("event", "blue-box");
                blueBox.style.left = etdPosition + "%";
                blueBox.style.width = duration + "%";
                blueBox.style.top = row * 45 + 5 + "px"; // Stacking rows with spacing
                blueBox.innerHTML = `ETD: ${schedule.etd}<br>ETA: ${schedule.eta}`;

                // Append to timeline
                timeline.appendChild(blueBox);
            });

            // Adjust the height of the timeline bar to fit all rows
            timeline.style.height = (eventRows.length * 45 + 10) + "px";
        }

        // Draw all schedules on page load
        drawTimeline();
    </script>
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
        /* Basic layout */
        .timeline-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-family: Arial, sans-serif;
            width: 90%;
            margin: 10px auto;
			float:left;
        }
		    .timeline-container1 {
            display: flex;
            flex-direction: column;
            align-items: center;
            font-family: Arial, sans-serif;
            width: 10%;
            margin: 10px auto;
			float:right;
        }

        /* Time labels */
        .time-labels {
            display: flex;
            width: 100%;
            justify-content: space-between;
            font-size: 12px;
            font-weight: bold;
            padding-left: 2%;
        }

        /* Timeline and rest period wrapper */
        .timeline-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            position: relative;
        }

        /* Timeline bar */
        .timeline-bar {
            position: relative;
            width: 100%;
            height: auto; /* Adjust dynamically based on rows */
            margin-top: 10px;
            border-top: 2px solid #333;
            border-bottom: 2px solid #333;
            background-color: #f5f5f5;
            padding-bottom: 10px; /* Adds spacing below */
        }

        /* Event box styles */
        .event {
            position: absolute;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 12px;
            border-radius: 4px;
            padding: 0 5px;
            white-space: nowrap;
        }

        .blue-box {
            background-color: #007bff;
            border: 2px solid blue;
        }

        /* Rest period box */
        .rest-period {
           
            height: 80px;
            border: 2px solid red;
            color: red;
            font-weight: bold;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            background-color: #ffe6e6;
            white-space: nowrap;
        }
    </style>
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