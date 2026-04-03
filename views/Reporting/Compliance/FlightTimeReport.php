<?php 
    $date = new Datetime();
    $date->modify('+1 Month');
    $nextmonth = $date->format('m/d/Y');
?>
<style>
    hr{
        margin-top: 0;
    margin-bottom: 1rem;
    }
    .summary{
            border-bottom: 3px black solid;
    font-weight: bold;
    }
</style>
<div class="container-fluid">
    <div class="col-md-12">
        <h4>MONTH PROJECTION -</h4>
        <h4>FLIGHT TIME AND REST PERIODS</h4>
        <hr />
        
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td><strong>REPORT MONTH:</strong> <?php echo date('F Y') ?> </td>
                    <td><strong>CREW MEMBER:</strong> <?php echo $Report['Summary']['PilotName'] ?></td>
                </tr>
            </tbody>
        </table>
        <h6>Previous 11 months of commercial flying</h6>
        <div class="row">
            <div class="col-md-6">
                 <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>MONTH YEAR</th>
                            <th>HOURS</th>
							
							<th>MONTH YEAR</th>
                            <th>HOURS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $Report['Months'][0]['Name'] ?></td>
                            <td><?php echo $Report['Months'][0]['Limit'] ?></td>
							 <td><?php echo $Report['Months'][6]['Name'] ?></td>
                            <td><?php echo $Report['Months'][6]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][1]['Name'] ?></td>
                            <td><?php echo $Report['Months'][1]['Limit'] ?></td>
							 <td><?php echo $Report['Months'][7]['Name'] ?></td>
                            <td><?php echo $Report['Months'][7]['Limit'] ?></td>
							
							
							
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][2]['Name'] ?></td>
                            <td><?php echo $Report['Months'][2]['Limit'] ?></td>
                         <td><?php echo $Report['Months'][8]['Name'] ?></td>
                            <td><?php echo $Report['Months'][8]['Limit'] ?></td>
						</tr>
                        <tr>
                            <td><?php echo $Report['Months'][3]['Name'] ?></td>
                            <td><?php echo $Report['Months'][3]['Limit'] ?></td>
							 <td><?php echo $Report['Months'][9]['Name'] ?></td>
                            <td><?php echo $Report['Months'][9]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][4]['Name'] ?></td>
                            <td><?php echo $Report['Months'][4]['Limit'] ?></td>
							
							 <td><?php echo $Report['Months'][10]['Name'] ?></td>
                            <td><?php echo $Report['Months'][10]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][5]['Name'] ?></td>
                            <td><?php echo $Report['Months'][5]['Limit'] ?></td>
                        </tr>
                    </tbody>
                </table>
            </div>
			<!------
            <div class="col-md-6">
                
                 <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>MONTH YEAR</th>
                            <th>HOURS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?php echo $Report['Months'][6]['Name'] ?></td>
                            <td><?php echo $Report['Months'][6]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][7]['Name'] ?></td>
                            <td><?php echo $Report['Months'][7]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][8]['Name'] ?></td>
                            <td><?php echo $Report['Months'][8]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][9]['Name'] ?></td>
                            <td><?php echo $Report['Months'][9]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td><?php echo $Report['Months'][10]['Name'] ?></td>
                            <td><?php echo $Report['Months'][10]['Limit'] ?></td>
                        </tr>
                        <tr>
                            <td>&zwnj;</td>
                            <td>&zwnj;</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
		---->
        
        <h6>Flight Time and Rest Period Limitations for report month</h6>
        
        <table class="table table-bordered">
           <thead>
               <tr>
                   <th>DESCRIPTION</th>
                   <th>Limits</th>
               </tr>
           </thead>
           <tbody>
               <tr>
                   <td>Maximum hours for 12 month period.</td>
                   <td><?php echo $Report['Summary']['MH12Months'] ?></td>
               </tr>
               <tr>
                   <td>Flight hours for previous 12 months.</td>
                   <td><?php echo $Report['Summary']['FH12Months'] ?></td>
               </tr>
               <tr class="summary">
                   <td>Time remaining this period.</td>
                   <td><?php echo $Report['Summary']['RM12Months'] ?></td>
               </tr>
               
               
               <tr>
                   <td>Maximum hours for two consecutive quarters.</td>
                   <td><?php echo $Report['Summary']['MH2Quarters'] ?></td>
               </tr>
               <tr>
                   <td>Flight hours for 2 previous quarters.</td>
                   <td><?php echo $Report['Summary']['FH2Quarters'] ?></td>
               </tr>
               <tr class="summary">
                   <td>Time remaining for period.</td>
                   <td><?php echo $Report['Summary']['RM2Quarters'] ?></td>
               </tr>
               
               
               <tr>
                   <td>Maximum hours for this quarter.</td>
                   <td><?php echo $Report['Summary']['MH1Quarters'] ?></td>
               </tr>
               <tr>
                   <td>Flight hours for previous quarter.</td>
                   <td><?php echo $Report['Summary']['FH1Quarters'] ?></td>
               </tr>
               <tr class="summary">
                   <td>Time remaining for period.</td>
                   <td><?php echo $Report['Summary']['RM1Quarters'] ?></td>
               </tr>
               <tr class="summary">
                   <td>Most limiting period.</td>
                   <td><?php echo $Report['Summary']['MostLimiting'] ?></td>
               </tr>
               
               
               <tr>
                   <td>Minimum rest periods this quarter.</td>
                   <td><?php echo $Report['Summary']['MinimumRest'] ?></td>
               </tr>
               <tr>
                   <td>Number of 24 hour rest periods the Pilot has had in the previous 2 months.</td>
                   <td><?php echo $Report['Summary']['RPeriod24'] ?></td>
               </tr>
               <tr>
                   <td>Total number of days in this month.</td>
                   <td><?php echo $Report['Summary']['TotalDays'] ?></td>
               </tr>
               
               
               <tr class="summary">
                   <td>Number of days permitted to fly between (<?php echo date('m/d/Y').' and '.$nextmonth ?>)</td>
                   <td><?php echo $Report['Summary']['Permitted'] ?></td>
               </tr>
               <tr class="summary">
                   <td>This is the max hours this pilot may fly in a one pilot crew this month.</td>
                   <td><?php echo $Report['Summary']['MH1Pilot'] ?></td>
               </tr>
               <tr class="summary">
                   <td>This is the max hours this pilot may fly in a two pilot crew this month.</td>
                   <td><?php echo $Report['Summary']['MH2Pilot'] ?></td>
               </tr>
           </tbody>
       </table>
        <label>Note: This report displays the amount of time available to schedule pilot flight time and rest periods.</label>
    </div>
</div>