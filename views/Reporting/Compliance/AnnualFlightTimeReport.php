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
<div class="">
    <div class="">
        <h4>PILOT'S ANNUAL FLIGHT TIME</h4>
		 <?php if(!empty($Report['legtitle'])) echo trim("Leg Type : ".$Report['legtitle'],","); ?>
        <hr />
        
        <table class="table table-bordered">
            <tbody>
                <tr>
                    <td><strong>REPORT YEAR:</strong> <?php echo $Report['Year'] ?> </td>
                    <td><strong>CREW MEMBER:</strong> <?php echo $Report['PilotName'] ?></td>
                </tr>
            </tbody>
        </table>
        <div>
            <div class="">
                 <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2">YEAR <?php echo $Report['Year'] ?>  </th>
                            <th colspan="5"><center>MONTHLY RECORD SUMMARY</center></th>
                        </tr>
                        <tr>
                            <th>PIC</th>
                            <!--- <th>SIC</th>---->
                            <th>OTHER</th>
                            <th>TOTAL</th>
                            <th>REST PERIODS</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        
                            foreach($Report['Limits'] as $l)
                            {
                                $rw = '<tr>';
                                if($l['footer']==true)
                                {
                                    $rw = '<tr class="summary">'; 
                                }
                                $rw .= '<td>'.$l['month'].'</td>'.
                                        '<td>'.number_format($l['pic'],1).'</td>'.
                                        //'<td>'.number_format($l['sic'],2).'</td>'.
                                        '<td>'.number_format($l['other'],1).'</td>'.
                                        '<td>'.number_format($l['total'],1).'</td>'.
                                        '<td>'.number_format($l['restperiods'],1).'</td>'.
                                        '</tr>';
                                echo $rw; 
                                        
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>