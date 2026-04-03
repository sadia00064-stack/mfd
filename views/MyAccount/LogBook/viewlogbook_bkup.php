<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<?php 

    $btText = "Save Flight Leg Times";
    if($isEntered == 'Yes')
    {
        $btText = 'Flight Enter';
    }
	//var_dump($Logbook);
?>
<style> 
    .section{
        width:100%;
    }
</style>

<div class="modal-dialog " role="document" style="max-width: 800px;">
<div class="modal-dialog " role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
           <h4 class="onboarding-title">
              Flight Log Details
            </h4>
            <!---->

    <div class="view-container printable-area">
        <div class="header-section text-center">
           
            <p class="mb-0">Flight Log #: <strong><?php echo $Logbook->flightlogno; ?></strong></p>
        </div>

        <div class="container-fluid">
            <!-- Action Buttons -->
            <div class="row mb-4">
                <div class="col-md-12 text-end">
                  <!--  <button class="btn btn-primary print-btn printButton" >
                        <i class="bi bi-printer-fill"></i> Print
                    </button>--->
                    <!--<button class="btn btn-success">
                        <i class="bi bi-pencil-square"></i> Edit
                    </button>--->
                </div>
            </div>

            <!-- Pilot Information -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <h4 class="section-title">Pilot Information</h4>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-4 info-label">Pilot Name:</div>
                                    <div class="col-md-8 info-value"><?php echo $Logbook->pilotname; ?></div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 info-label">Crew Position:</div>
                                    <div class="col-md-8 info-value"> <?php echo $CrewPositions ?></div>
                                </div>
                            </div>
                        </div>
                        
                    <!--    <div class="col-md-6">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-4 info-label">Currency:</div>
                                    <div class="col-md-8 info-value">Part 135 - 3 times</div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-md-4 info-label">Takeoffs/Landings:</div>
                                    <div class="col-md-8 info-value">2</div>
                                </div>
                            </div>
                        </div>--->
                    </div>
                </div>
            </div>

            <!-- Aircraft Information -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <h4 class="section-title">Aircraft Information</h4>
                    
                    <div class="row">
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-5 info-label">Registration:</div>
                                    <div class="col-md-7 info-value"> <?php echo $Logbook->aircrafttailnumber; ?></div>
                                </div>
                            </div>
                        </div>
                        
                      <!---  <div class="col-md-4">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-5 info-label">Date Out:</div>
                                    <div class="col-md-7 info-value"></div>
                                </div>
                            </div>
                        </div>--->
                        
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-5 info-label">Date In:</div>
                                    <div class="col-md-7 info-value"><?php echo  date('m/d/Y', strtotime($Logbook->leg_off_time)); ?></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                   <!--- <div class="row mt-3">
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-5 info-label">Start Maint:</div>
                                    <div class="col-md-7 info-value">1250.3</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-5 info-label">End Maint:</div>
                                    <div class="col-md-7 info-value">1253.8</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-4">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-5 info-label">Total Time:</div>
                                    <div class="col-md-7 info-value">3.5</div>
                                </div>
                            </div>
                        </div>
                    </div>--->
                </div>
            </div>

            <!-- Flight Legs -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <h4 class="section-title">Flight Legs</h4>
                    
					<div class="container">
    <?php foreach ($legs as $index => $leg): ?>
        <div class="leg-card">
            <div class="leg-header">
                <h5>Leg <?= $index + 1 ?></h5>
            </div>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="info-label">Leg Type:</div>
                    <div class="info-value"><?= htmlspecialchars($leg['leg_type_name'] ?? 'N/A') ?></div>
                </div>
                
                <div class="col-md-2">
                    <div class="info-label">From:</div>
                    <div class="info-value"><?= htmlspecialchars($leg['departure_airport'] ?? 'N/A') ?></div>
                </div>
                
                <div class="col-md-2">
                    <div class="info-label">To:</div>
                    <div class="info-value"><?= htmlspecialchars($leg['arrival_airport'] ?? 'N/A') ?></div>
                </div>
                
                <div class="col-md-2">
                    <div class="info-label">Out Time:</div>
                    <div class="info-value"><?= !empty($leg['leg_out_time']) ? date('H:i', strtotime($leg['leg_out_time'])) : 'N/A' ?></div>
                </div>
                
                <div class="col-md-2">
                    <div class="info-label">In Time:</div>
                    <div class="info-value"><?= !empty($leg['leg_in_time']) ? date('H:i', strtotime($leg['leg_in_time'])) : 'N/A' ?></div>
                </div>
                
              <!--  <div class="col-md-1">
                    <div class="info-label">Block:</div>
                    <div class="info-value"><? // $leg['block_hours'] ?? 'N/A' ?></div>
                </div>--->
            </div>
            
            <!-- Weight & Balance -->
            <div class="wb-details">
                <h6>Weight &amp; Balance Details</h6>
                <div class="row">
                    <div class="col-md-2">
                        <div class="info-label">MTOW:</div>
                        <div class="info-value"><?= isset($leg['max_takeoff_weight']) ? number_format($leg['max_takeoff_weight']) . ' ' : 'N/A' ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-label">Actual WT:</div>
                        <div class="info-value"><?= isset($leg['actual_takeoff_weight']) ? number_format($leg['actual_takeoff_weight']) . ' ' : 'N/A' ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-label">FWD CG Limit:</div>
                        <div class="info-value"><?= $leg['cg_forward_limit'] ?? 'N/A' ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-label">AFT CG Limit:</div>
                        <div class="info-value"><?= $leg['cg_aft_limit'] ?? 'N/A' ?></div>
                    </div>
                    <div class="col-md-2">
                        <div class="info-label">Actual CG:</div>
                        <div class="info-value"><?= $leg['actual_cg_location'] ?? 'N/A' ?></div>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
 
                   <!--- <div class="row mt-3">
                        <div class="col-md-3">
                            <div class="info-card">
                                <div class="row">
                                    <div class="col-md-6 info-label">Total Cycles:</div>
                                    <div class="col-md-6 info-value"><?php //echo $Logbook->totalcycles  ?></div>
                                </div>
                            </div>
                        </div>
                    </div>--->
                </div>
            </div>

            <!-- Notes -->
            <div class="row mb-4">
                <div class="col-md-12">
                    <h4 class="section-title">Notes</h4>
                    <div class="info-card">
                        <p><?php echo $Logbook->notes  ?></p>
                    </div>
                </div>
            </div>
            
            <!-- Footer Buttons -->
         <!--   <div class="row mb-4">
                <div class="col-md-12 text-center">
                    <button class="btn btn-primary print-btn  printButton" >
                        <i class="bi bi-printer-fill"></i> Print
                    </button>
                 
                </div>
            </div>-->
        </div>
    </div>

   	
			<!---->
      </div>
    </div>
</div>
   <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .view-container {
           /*  max-width: 1200px;
            margin: 30px auto;
            background: white;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden; */
        }
        .header-section {
            background-color: #0d6efd;
            color: white;
            padding: 20px;
            margin-bottom: 30px;
        }
        .section-title {
            color: #0d6efd;
            border-bottom: 2px solid #0d6efd;
            padding-bottom: 8px;
            margin-bottom: 20px;
        }
        .info-card {
            border-left: 4px solid #0d6efd;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #f8f9fa;
            border-radius: 4px;
        }
        .info-label {
            font-weight: 600;
            color: #495057;
        }
        .info-value {
            color: #212529;
            font-size: 1.05rem;
        }
        .leg-card {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 15px;
            margin-bottom: 20px;
            background-color: white;
        }
        .leg-header {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .wb-details {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-top: 15px;
        }
        .print-btn {
            margin-right: 10px;
        }
    </style>
	<script>
// Get all elements with class 'printButton'
 printButtons = document.querySelectorAll('.printButton');

// Add click event to each button
printButtons.forEach(button => {
    button.addEventListener('click', function() {
        // Optional: Hide elements before printing
         elementsToHide = document.querySelectorAll('.no-print');
        elementsToHide.forEach(el => el.style.display = 'none');
        
        // Trigger print dialog
        window.print();
        
        // Optional: Show elements again after printing
        setTimeout(() => {
            elementsToHide.forEach(el => el.style.display = '');
        }, 500); // Small delay to ensure print completes
    });
});
</script>
<style>
@media print {
    /* Reset print margins */
    @page {
        size: auto;
       
    }
    
    /* Ensure leg card prints properly */
    .leg-card {
        width: 95% !important;
        margin: 0 !important;
        padding: 1px !important;
        border: none !important;
        page-break-inside: avoid; /* Prevent splitting across pages */
    }
    
    /* Fix Bootstrap grid for printing */
    .row {
        display: flex !important;
        flex-wrap: wrap !important;
    }
    
     /* Column adjustments */
    [class*="col-"] {
        float: none !important;
        display: block !important;
        width: auto !important;
        flex: 1 !important;
        min-width: 0 !important; /* Prevent overflow */
        padding: 0 5px !important;
        box-sizing: border-box !important;
    }
    
    /* Specific column widths for better fit */
    .col-md-3 { flex: 3 !important; max-width: 20% !important; }
    .col-md-2 { flex: 2 !important; max-width: 16.66% !important; }
    .col-md-1 { flex: 1 !important; max-width: 8.33% !important; }
    
    /* Ensure text is visible */
    body, .leg-card, .info-label, .info-value {
        color: #000 !important;
        background: #fff !important;
        font-size: 12pt !important;
    }
    
    /* Header styles */
    .leg-header h5 {
        font-size: 14pt !important;
       
    }
    
    /* Weight & Balance section */
    .wb-details {
        border-top: 1px solid #000 !important;
        margin-top: 10px !important;
    }
    
    .wb-details h6 {
        font-size: 12pt !important;
    }
    
    /* Hide unnecessary elements */ 
    .no-print, .modal-footer, .close,.element-header,.top-bar,.logo-w,.menu-mobile {
        display: none !important;
    }
}  </style>