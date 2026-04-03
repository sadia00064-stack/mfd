<style> 

.btnExport{
    color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
}
.fc-day-grid-event .fc-content {
    white-space: pre-wrap;
    overflow: hidden;
}

</style>
<div class="element-wrapper">
    <div class="element-actions"></div>
    <!--<div class="element-header">Schedule Calender</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <!--<div class="sHeader2">Flight Time Entry</div>-->
            <div class="sHeader2">Schedule Calender</div>
                
            <div class="sBody">
                
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group row" >
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8">
                                <?php echo $Pilots ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="dvCalender">
                    
                </div>
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         MyCalendar.InitializeFullCalender('dvCalender', 'month', []);
         loadCalender();
     });
     
     function loadCalender()
     {
        var pilot = $('#drpPilot :selected').val();
        pilot = (pilot==='-1'?'':pilot);
        //Get data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/GetCalender_req',
            data: {pilot:pilot},
            success: function (response) {
                $("#loaderwrapper").hide();
                    msg = JSON.parse(response);
                    var eventArray = [];
                    //build events 
                    for (i = 0; i < msg.length; i++) {
                            var sttime = msg[i].leg_out_time.split(" "); 
                            var Edtime = msg[i].leg_in_time.split(" ");   
                          
                            eventArray.push({
                                id: msg[i].id,
                                title: msg[i].firstname + " "+ msg[i].lastname + " " + msg[i].departure_airport +
                                        "->" + msg[i].arrival_airport + "\n" + sttime[1].slice(0, -3) + " -> " +
                                        Edtime[1].slice(0, -3) + "\n" + msg[i].noofpassengers + " pax " ,
										 url: '<?php echo base_url();; ?>MyAccount/AddTrip?TripID='+msg[i].id+'&SFID='+msg[i].scheduleflightid,
                                start: sttime[0], 
                                end: Edtime[0],
//                                color: msg.Color,
                                allDay: false
                            });
                    }
                    $('#dvCalender').fullCalendar('removeEvents');
                    $('#dvCalender').fullCalendar('addEventSource', eventArray);         
                    $('#dvCalender').fullCalendar('rerenderEvents' );

                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
     }
     
</script>