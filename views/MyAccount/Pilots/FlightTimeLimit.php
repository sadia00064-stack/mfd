<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog modal-centered" role="document">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Flight Limit</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">

            <div class="row" id="dvCurrency">
                <div class="section">
                    <div class="sHeader2">Flight Time Limit</div>
                    <div class="sBody" style="text-align: left;font-size: 12px;">
                       
                        <div class="table-responsive" style="font-size:9px">
                            <table id="tbPilots" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                                 <thead class="theader" style="background-color: #1977cc;color: white;">
                                     <tr>
                                         <th>Limit Type</th>
                                         <th>Frequency Type</th>
                                         <th>Frequency</th>
                                         <th>Limits</th>
                                     </tr>
                                 </thead>
                                 <tbody>
                                     <?php 
                                     
                                        foreach($Limits as $l)
                                        {
                                            $row = '<tr><td>'.$l->limit_type_name.'</td>'.
                                                    '<td>'.$l->frequency_type.'</td>'.
                                                    '<td>'.$l->frequency.'</td>'.
                                                    '<td>'.$l->limits.'</td> </tr>';
                                            echo $row; 
                                            
                                        }
                                     ?>
                                 </tbody>
                             </table>
                         </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
