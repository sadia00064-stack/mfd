<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<?php 
    $btText = "Save Flight Leg Times";
    if($isEntered == 'Yes') {
        $btText = 'Flight Enter';
    }
?><style>
    /* Base styles for both web and PDF */
	.company-name {
            font-weight: bold;
            text-align: right;
            font-size: 12pt;
            font-family: Calibri, sans-serif;
        }
    .pdf-container {
        width: 100%;
        font-family: Arial, sans-serif;
        font-size: 12px;
        padding: 15px;
    }
    
    .pdf-header {
     
        color: black;
        padding: 10px;
        text-align: center;
        margin-bottom: 15px;
    }
    
    .pdf-section-title {
        color: #0d6efd;
        border-bottom: 1px solid #0d6efd;
        padding-bottom: 5px;
        margin: 15px 0 10px 0;
        font-size: 14px;
    }
    
    .pdf-info-card {
        border-left: 3px solid #0d6efd;
        padding: 8px;
        margin-bottom: 10px;
        background-color: #f8f9fa;
    }
    
    .pdf-leg-card {
        border: 1px solid #dee2e6;
        padding: 10px;
        margin-bottom: 15px;
        page-break-inside: avoid;
        width: 100%;
        overflow: visible;
    }
    
    .pdf-leg-header {
        background-color: #e9ecef;
        padding: 5px;
        margin-bottom: 8px;
        font-weight: bold;
    }
    
    .pdf-wb-details {
        background-color: #f8f9fa;
        padding: 8px;
        margin-top: 8px;
        font-size: 11px;
        width: 100%;
    }
    
    .pdf-row {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 5px;
        width: 100%;
    }
    
    .pdf-col {
        padding: 0 5px;
        box-sizing: border-box;
    }
    
    .pdf-col-2 { flex: 0 0 16.66%; max-width: 16.66%; }
    .pdf-col-3 { flex: 0 0 25%; max-width: 25%; }
    .pdf-col-4 { flex: 0 0 33.33%; max-width: 33.33%; }
    .pdf-col-6 { flex: 0 0 50%; max-width: 50%; }
    .pdf-col-8 { flex: 0 0 66.66%; max-width: 66.66%; }
    .pdf-col-12 { flex: 0 0 100%; max-width: 100%; }
    
    .pdf-info-label {
        font-weight: bold;
        color: #495057;
        font-size: 11px;
        white-space: nowrap;
    }
    
    .pdf-info-value {
        color: #212529;
        word-break: break-word;
    }
    
    /* Aircraft info row fix */
    .pdf-aircraft-row {
        display: flex;
        width: 100%;
        gap: 10px;
		
    }
    
    .pdf-aircraft-col {
        flex: 1;
        min-width: 0;
    }
    
    /* Web-only styles */
    @media screen {
        .pdf-container {
            max-width: 800px;
            margin: 0 auto;
            font-size: 14px;
        }
        
        .pdf-header {
            padding: 15px;
        }
        
        .pdf-section-title {
            font-size: 18px;
        }
        
        .pdf-info-card {
            padding: 12px;
        }
        
        .pdf-leg-card {
            padding: 15px;
        }
        
        .pdf-info-label, .pdf-info-value {
            font-size: 14px;
        }
        
        .pdf-aircraft-row {
            gap: 20px;
        }
    }
    
    /* Print/PDF specific styles */
    @media print {
        @page {
            margin: 1cm;
        }
        
        body {
            font-size: 12pt;
            background: white;
        }
        
        .no-print {
            display: none !important;
        }
        
        .pdf-container {
            padding: 0;
        }
        
        .pdf-leg-card {
            page-break-inside: avoid;
            break-inside: avoid;
        }
        
        .pdf-row {
            display: flex !important;
            flex-wrap: wrap !important;
        }
        
        .pdf-aircraft-row {
            display: flex !important;
            gap: 5px !important;
        }
    }
</style>

<div class="modal-dialog no-print" role="document" style="max-width: 800px;">
    <div class="modal-content text-center no-print"> 
       
        <div class="onboarding-content with-gradient no-print" style="padding: 60px 30px;">
            
              
            <!-- Main PDF Content Starts Here -->
            <div class="pdf-container printable-area">
              
   <table style="    border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;">
        <tr> 
            <td class="header">Flight Log & Load Manifest  <?php echo $Logbook->flightlogno; ?></td>
            <td class="company-name" style="text-align:center !important;"><?php echo $_SESSION['AccountObject']['companyname'] ?></td>
        </tr>
    </table>

                <!-- Pilot Information -->
                <div class="pdf-section-title">Pilot Information</div>
                
<div class="pdf-aircraft-row" style="clear:both;">
    <div class="pdf-aircraft-col" style="width:50%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Pilot Name:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value"><?php echo $Logbook->pilotname; ?></div>
            </div>
        </div>
    </div>
    
    <div class="pdf-aircraft-col" style="width:50%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Crew Position:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value"><?php echo $CrewPositions ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Aircraft Information -->
<div class="pdf-section-title" style="clear:both;">Aircraft Information</div>

<div class="pdf-aircraft-row" style="clear:both;">
    <div class="pdf-aircraft-col" style="width:50%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Registration:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value"><?php echo $Logbook->aircrafttailnumber; ?></div>
            </div>
        </div>
    </div>
    
    <div class="pdf-aircraft-col" style="width:50%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Flight Date:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value"><?php echo date('m/d/Y', strtotime($Logbook->leg_off_time)); ?></div>
            </div>
        </div>
    </div>
</div>


<div class="pdf-aircraft-row" style="clear:both;">
    <div class="pdf-aircraft-col" style="width:30%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Maint Start:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value"><?php echo $Logbook->hobbsstartreading;  ?></div>
            </div>
        </div>
    </div> <div class="pdf-aircraft-col" style="width:35%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Maint End:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value">
			        <?php echo $Logbook->hobbsstopreading; ?></div>
            </div>
        </div>
    </div>
    
    <div class="pdf-aircraft-col" style="width:35%; float:left">
        <div class="pdf-info-card">
            <div class="pdf-row">
                <div class="pdf-col pdf-col-5 pdf-info-label">Total Flight/ACTT:</div>
                <div class="pdf-col pdf-col-7 pdf-info-value">
					<?php 
				
					$maintStart = (float) $Logbook->hobbsstartreading;
					$maintEnd   = (float) $Logbook->hobbsstopreading;

					$maintTotal = $maintEnd - $maintStart;
				     echo round($maintTotal, 2); 
			 ?>
				
				<?php //echo $Logbook->totalcycles  ?></div>
            </div>
        </div>
    </div>
</div>
				
				
				
				
				<style>
    /* PDF Table Styles */
    .pdf-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 15px;
        page-break-inside: avoid;
    }
    
    .pdf-table th {
       
        color: black;
        padding: 6px;
        text-align: left;
        font-size: 12px;
    }
    
    .pdf-table td {
        padding: 6px;
        border: 1px solid #dee2e6;
        vertical-align: top;
        font-size: 11px;
    }
    
    .pdf-leg-header {
        background-color: #e9ecef;
        font-weight: bold;
    }
    
    .pdf-wb-table {
        width: 100%;
        margin-top: 8px;
        border-collapse: collapse;
    }
    
    .pdf-wb-table th {
        background-color: #f8f9fa;
        padding: 4px;
		color:black;
        text-align: left;
        font-size: 10px;
        border: 1px solid #dee2e6;
    }
    
    .pdf-wb-table td {
        padding: 4px;
        border: 1px solid #dee2e6;
        font-size: 10px;
    }
    
    .pdf-info-label {
        font-weight: bold;
        color: #495057;
    }
	 /* Legs Table Section */
    .pdf-legs-container {
        clear: both;
        width: 100%;
    }
    
    /* Web vs Print differences */
    @media screen {
        .pdf-table th, .pdf-table td {
            padding: 8px;
            font-size: 14px;
        }
        
        .pdf-wb-table th, .pdf-wb-table td {
            padding: 6px;
            font-size: 12px;
        }
    }
    
    @media print {
        .pdf-table {
            page-break-inside: avoid;
        }
        
        .pdf-table td {
            page-break-inside: avoid;
        }
    }
</style>

                <!-- Flight Legs -->
              
<div class="pdf-aircraft-row" style="clear:both;">
  <div class="pdf-section-title">Flight Legs</div>
  <?php $totalFlightMinutes = 0; ?>
<?php foreach ($legs as $index => $leg): ?>
    <table class="pdf-table">
        <thead>
            <tr class="pdf-leg-header">
                <th colspan="6">Leg <?= $index + 1 ?></th>
            </tr>
            <tr>
                <th>Leg Type</th>
                <th>From</th>
                <th>To</th>
                <th>Out Time</th>
                <th>In Time</th>
                  <th>Block Time</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?= htmlspecialchars($leg['leg_type_name'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($leg['departure_airport'] ?? 'N/A') ?></td>
                <td><?= htmlspecialchars($leg['arrival_airport'] ?? 'N/A') ?></td>
                <td><?= !empty($leg['leg_out_time']) ? date('H:i', strtotime($leg['leg_out_time'])) : 'N/A' ?></td>
                <td><?= !empty($leg['leg_in_time']) ? date('H:i', strtotime($leg['leg_in_time'])) : 'N/A' ?></td>
				
    <!-- BLOCK TIME -->
    <td>
        <?php
            $blockMinutes = 0;

            if(!empty($leg['leg_out_time']) && !empty($leg['leg_in_time'])){
                $out = strtotime($leg['leg_out_time']);
                $in  = strtotime($leg['leg_in_time']);
                if($in > $out){
                    $blockMinutes = round(($in - $out) / 60);
                }
            }

            $totalFlightMinutes += $blockMinutes;

            $bh = floor($blockMinutes / 60);
            $bm = $blockMinutes % 60;

            echo sprintf("%02d:%02d",$bh,$bm);
        ?>
    </td>
            </tr>
            <tr>
                <td colspan="6">
                    <div class="pdf-info-label">Weight & Balance Details</div>
                    <table class="pdf-wb-table">
                        <tr>
                            <th>MTOW</th>
                            <th>Actual WT</th>
                            <th>FWD CG Limit</th>
                            <th>AFT CG Limit</th>
                            <th>Actual CG</th>
                        </tr>
                        <tr>
                            <td><?= isset($leg['max_takeoff_weight']) ? number_format($leg['max_takeoff_weight']) . ' ' : 'N/A' ?></td>
                            <td><?= isset($leg['actual_takeoff_weight']) ? number_format($leg['actual_takeoff_weight']) . ' ' : 'N/A' ?></td>
                            <td><?= $leg['cg_forward_limit'] ?? 'N/A' ?></td>
                            <td><?= $leg['cg_aft_limit'] ?? 'N/A' ?></td>
                            <td><?= $leg['actual_cg_location'] ?? 'N/A' ?></td>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>
<?php endforeach; ?>


<?php
$totalH = floor($totalFlightMinutes / 60);
$totalM = $totalFlightMinutes % 60;
?>

<table class="pdf-table">
    <tr>
        <td colspan="6" style="text-align:right;">
            <strong>Total Flight Time</strong>
        </td>
        <td>
            <strong><?= sprintf("%02d:%02d",$totalH,$totalM) ?></strong>
        </td>
    </tr>
</table>

</div>
      <!-- Notes -->
                <div class="pdf-section-title">Notes</div>
                <div class="pdf-info-card">
                    <p><?php echo $Logbook->notes ?></p>
                </div>
            </div>
            <!-- Main PDF Content Ends Here -->
            
        </div>
    </div>
</div>

<script>
    // Print functionality
    document.querySelectorAll('.printButton').forEach(button => {
        button.addEventListener('click', function() {
            window.print();
        });
    });

 
</script> 