<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog modal-centered" role="document">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Notification</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">

            <div class="row" id="dvCurrency">
                <div class="section">
                    <div class="sHeader2">Currency</div>
                    <div class="sBody" style="text-align: left;font-size: 12px;">
                        <?php 
                            foreach ($Currency as $c)
                            {
                                $html = '<div class="row" style="padding-bottom: 10px">'.
                                        '<div class="col-md-4">'.$c->pilotname.'</div>'.
                                        '<div class="col-md-4">'.$c->type.'</div>';
                                $due = '';
                                $img = 'Tick.jpg';
                                //Overdue 
                                if($c->daystildue<=0)
                                {
                                    $d = abs($c->daystildue);
                                    $due = '<div class="col-md-2 text-danger">'. $d. ' Days Overdue </div>';
                                    $img = 'Delete.png';
                                }
                                else if($c->daystildue>=30)
                                {
                                    $due = '<div class="col-md-2 text-success">'.$c->daystildue .' Days Left</div>';
                                }
                                else  //Approaching
                                {
                                    $due = '<div class="col-md-2 text-warning">'.$c->daystildue .' Days Left</div>';
                                }
                                $html = $html.$due. '<div class="col-md-2"> <a href="'.base_url().
                                        'MyAccount/EditPilotCrewQaulification/'.$c->id.'"> <img src="'.base_url().
                                        'assets/img/'.$img.'" /> </a> </div>'.
                                        '</div>';
                                echo $html; 
                            }
                            
                        ?>
                    </div>
                </div>
            </div>
            
            
            <div class="row" id="dvLimits">
                <div class="section">
                    <div class="sHeader2">Pilot Hours - By Regulatory Limits</div>
                    <div class="sBody" style="text-align: left;font-size: 12px;">
                        <?php 
                            foreach ($Limits as $l)
                            {
                                $html = '<div class="row" style="padding-bottom: 10px">'.
                                        '<div class="col-md-4">'.$l['PilotName'].'</div>'.
                                        '<div class="col-md-4">'.$l['LimitType'].'</div>';
                                $due = '';
                                $img = 'Tick.jpg';
                                //Overdue 
                                if($l['HoursLeft']<=0)
                                {
                                    $d = abs($l['HoursLeft']);
                                    $due = '<div class="col-md-2 text-danger">'. $d. ' Days Overdue </div>';
                                    $img = 'Delete.png';
                                }
                                else if($l['HoursLeft']>=30.0)
                                {
                                    $due = '<div class="col-md-2 text-success">'.$l['HoursLeft'] .' Days Left</div>';
                                }
                                else  //Approaching
                                {
                                    $due = '<div class="col-md-2 text-warning">'.$l['HoursLeft'] .' Days Left</div>';
                                }
                                $html = $html.$due. '<div class="col-md-2"> <img src="'.base_url().
                                        'assets/img/'.$img.'" /> </div>'.
                                        '</div>';
                                echo $html; 
                            }
                            
                        ?>
                    </div>
                </div>
            </div>
            
            
            
            <div class="row" id="dvPilotQuals">
                <div class="section">
                    <div class="sHeader2">Pilot Qualifications</div>
                    <div class="sBody" style="text-align: left;font-size: 12px;">
                        <?php 
                            foreach ($Qualifications as $q)
                            {
                                $html = '<div class="row" style="padding-bottom: 10px">'.
                                        '<div class="col-md-4">'.$q->pilotname.'</div>'.
                                        '<div class="col-md-4">'.$q->type.'</div>';
                                $due = '';
                                $img = 'Tick.jpg';
                                //Overdue 
                                if($q->daystildue<=0)
                                {
                                    $d = abs($q->daystildue);
                                    $due = '<div class="col-md-2 text-danger">'. $d. ' Days Overdue </div>';
                                    $img = 'Delete.png';
                                }
                                else if($q->daystildue>=30)
                                {
                                    $due = '<div class="col-md-2 text-success">'.$q->daystildue .' Days Left</div>';
                                }
                                else  //Approaching
                                {
                                    $due = '<div class="col-md-2 text-warning">'.$q->daystildue .' Days Left</div>';
                                }
                                $html = $html.$due. '<div class="col-md-2"> <a href="'.base_url().
                                        'MyAccount/EditPilotCrewQaulification/'.$q->id.'"> <img src="'.base_url().
                                        'assets/img/'.$img.'" /> </a> </div>'.
                                        '</div>';
                                echo $html; 
                            }
                            
                        ?>
                    </div>
                </div>
            </div>
            
            <a href="<?php echo base_url() ?>/MyAccount/PilotTrainingRecord">Click For All</a>
        </div>
    </div>
</div>
