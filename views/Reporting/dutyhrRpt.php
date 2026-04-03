<style> 

.btnExport{
    color: #5bc0de !important;
    background-color: transparent !important;
    background-image: none !important;
    border-color: #5bc0de !important;
    font-size: 10px !important;
}

 tr.selected {
        background-color: #0a7cf854 !important;
    }

    table tbody tr {
        cursor: pointer;
    }
</style>
 <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/timeline/css/style.min.css" />
<div class="element-wrapper">
    <div class="element-actions"></div>
    <div class="element-header">Currency</div>
    
    <div class="element-box">        
        
         <div class="section" id="dvPilotHour">
            <!--<div class="sHeader2">Pilot & Flight Crew Qualifications</div>-->
                
            <div class="">   <div id="schedule"></div>   <div id="logs" class="table-responsive"></div>             
               <script type="text/javascript" src="<?php echo base_url(); ?>assets/timeline/js/jq.schedule.min.js"></script>
<script type="text/javascript">
    function addLog(type, message){
        var $log = $('<tr />');
        $log.append($('<th />').text(type));
        $log.append($('<td />').text(message ? JSON.stringify(message) : ''));
        $("#logs table").prepend($log);
    }
    $(function(){
        $("#logs").append('<table class="table">');
        var isDraggable = false;
        var isResizable = false;
        var $sc = $("#schedule").timeSchedule({
            startTime: "00:00", // schedule start time(HH:ii)
            endTime: "24:00",   // schedule end time(HH:ii)
            widthTime: 60 * 30,  // cell timestamp example 10 minutes
            timeLineY: 50,       // height(px)
            verticalScrollbar: 30,   // scrollbar (px)
            timeLineBorder: 1,   // border(top and bottom)
            bundleMoveWidth: 6,  // width to move all schedules to the right of the clicked time line cell
            draggable: isDraggable,
            resizable: isResizable,
            resizableLeft: true,
            rows : {
				
				<? $p=1; for($i=0;$i<31;$i++) { ?>
                '<?=$i?>' : {
                    title : '<?=$p?>',
                    schedule:[
                      
                        {
                            start: '11:00',
                            end: '14:00',
                            text: '',
                            data: {
                            }
                        }
                    ]
                },
				<?  $p++; } ?>
          
            },
           /*  onChange: function(node, data){
                addLog('onChange', data);
            },
            onInitRow: function(node, data){
                addLog('onInitRow', data);
            },
            onClick: function(node, data){
                addLog('onClick', data);
            },
            onAppendRow: function(node, data){
                addLog('onAppendRow', data);
            },
            onAppendSchedule: function(node, data){
                addLog('onAppendSchedule', data);
                if(data.data.class){
                    node.addClass(data.data.class);
                }
                if(data.data.image){
                    var $img = $('<div class="photo"><img></div>');
                    $img.find('img').attr('src', data.data.image);
                    node.prepend($img);
                    node.addClass('sc_bar_photo');
                }
            },
            onScheduleClick: function(node, time, timeline){
                var start = time;
                var end = $(this).timeSchedule('formatTime', $(this).timeSchedule('calcStringTime', time) + 3600);
                $(this).timeSchedule('addSchedule', timeline, {
                    start: start,
                    end: end,
                    text:'Insert Schedule',
                    data:{
                        class: 'sc_bar_insert'
                    }
                });
                addLog('onScheduleClick', time + ' ' + timeline);
            }, */
        });
        /* $('#event_timelineData').on('click', function(){
            addLog('timelineData', $sc.timeSchedule('timelineData'));
        });
        $('#event_scheduleData').on('click', function(){
            addLog('scheduleData', $sc.timeSchedule('scheduleData'));
        });
        $('#event_resetData').on('click', function(){
            $sc.timeSchedule('resetData');
            addLog('resetData');
        });
        $('#event_resetRowData').on('click', function(){
            $sc.timeSchedule('resetRowData');
            addLog('resetRowData');
        });
        $('#event_setDraggable').on('click', function(){
            isDraggable = !isDraggable;
            $sc.timeSchedule('setDraggable', isDraggable);
            addLog('setDraggable', isDraggable ? 'enable' : 'disable');
        });
        $('#event_setResizable').on('click', function(){
            isResizable = !isResizable;
            $sc.timeSchedule('setResizable', isResizable);
            addLog('setResizable', isResizable ? 'enable' : 'disable');
        });
        $('.ajax-data').on('click', function(){
            $.ajax({url: './data/'+$(this).attr('data-target')})
                .done( (data) => {
                    addLog('Ajax GetData', data);
                    $sc.timeSchedule('setRows', data);
                });
        });
        $('#clear-logs').on('click', function(){
            $('#logs .table').empty();
        }); */
    });
</script>
            </div>
        </div>
        
    </div>
</div>
