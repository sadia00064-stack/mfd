<style>

.full-width{
    width: 100%
}

/* TT History Icon Styling */
.tt-history-icon {
    display: inline-block;
    text-decoration: none;
    padding: 2px 5px;
    vertical-align: middle;
    margin-left: 5px;
}

.tt-history-icon:hover {
    opacity: 0.7;
}

/* Align TT buttons */
.btn-xs {
    vertical-align: middle;
}

</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdAdjust" role="dialog">
    </div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>

    <!-- Modal: TT Full History -->
    <div class="modal fade" id="mdTTFullHistory" tabindex="-1" role="dialog" aria-labelledby="ttFullHistoryTitle" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ttFullHistoryTitle">
                        <i class="os-icon os-icon-ui-92"></i> Total Time Correction History: <span id="historyAircraftTail"></span>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="fullHistoryList" class="table-responsive">
                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Old</th>
                                    <th>New</th>
                                    <th>Change</th>
                                    <th>Reason</th>
                                    <th>Notes</th>
                                    <th>Modified By</th>
                                </tr>
                            </thead>
                            <tbody id="fullHistoryBody">
                                <!-- Populated via AJAX -->
                            </tbody>
                        </table>
                    </div>
                    <div id="noHistoryMessage" style="display:none;" class="text-center text-muted py-4">
                        <i class="os-icon os-icon-inbox" style="font-size: 48px;"></i>
                        <p>No correction history found for this aircraft.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal: TT Correction (Admin or Operator Only) -->
    <div class="modal fade" id="mdTTCorrection" tabindex="-1" role="dialog" aria-labelledby="ttCorrectionTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ttCorrectionTitle">Correct Aircraft Total Time</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form id="frmTTCorrection">
                    <div class="modal-body">
                        <input type="hidden" id="ttAircraftId" name="ttAircraftId" />

                        <!-- Aircraft Info -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Aircraft:</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="ttAircraftTail" readonly style="background-color: #f0f0f0; font-weight: bold;" />
                            </div>
                        </div>

                        <!-- Current TT Display -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Current Total Time:</label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="ttCurrentTT" name="ttCurrentTT" readonly style="background-color: #f0f0f0; font-weight: bold;" />
                            </div>
                        </div>

                        <!-- New TT Input -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">New Total Time: <span class="text-danger">*</span></label>
                            <div class="col-md-8">
                                <input type="number" class="form-control" id="ttNewTT" name="ttNewTT" step="0.1" min="0" required placeholder="Enter corrected TT (e.g., 1442.7)" />
                                <small class="form-text text-muted">Hours (e.g., 1442.7)</small>
                            </div>
                        </div>

                        <!-- Correction Date -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Date of Correction: <span class="text-danger">*</span></label>
                            <div class="col-md-8">
                                <input type="text" class="form-control single-daterange4" id="ttCorrectionDate" name="ttCorrectionDate" required placeholder="mm/dd/yyyy" />
                                <small class="form-text text-muted">When did this correction occur?</small>
                            </div>
                        </div>

                        <!-- Reason (Free Text) -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Reason: <span class="text-danger">*</span></label>
                            <div class="col-md-8">
                                <textarea class="form-control" id="ttReason" name="ttReason" rows="3" required placeholder="e.g., Data entry error, Migration from paper logbook, Hobbs meter replacement..."></textarea>
                                <small class="form-text text-muted">Explain why this correction is needed</small>
                            </div>
                        </div>

                        <!-- Optional Notes -->
                        <div class="form-group row">
                            <label class="col-md-4 col-form-label">Additional Notes:</label>
                            <div class="col-md-8">
                                <textarea class="form-control" id="ttNotes" name="ttNotes" rows="2" placeholder="Optional additional details..."></textarea>
                            </div>
                        </div>

                        <!-- Warning Message -->
                        <div class="alert alert-warning" role="alert">
                            <strong><i class="os-icon os-icon-alert-triangle"></i> Important:</strong>
                            This will update the aircraft's Total Time and affect maintenance forecasting from this point forward.
                            <strong>Historical flight logs will NOT be changed.</strong>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="btnSaveTTCorrection">Save Correction</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- End Modal: TT Correction -->

<?php $this->load->view('MyAccount/flowchart'); ?>  <!-- Include Header -->

    <div class="element-actions"></div>
    <div class="element-header"> Aircraft
		<div class="help-div">
			<!--<A href="#" onclick="$('.thumbnail').slideToggle(700);"  class="help">?</a>--->
				<A href="#" id="openModal"   class="help">?</a></div>

			</div>
		</div>

    <div class="element-box">
        <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add Aircraft" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvAir').slideToggle(700);">
		</div>
         <div class="section" id="dvAir" style="display:none">
            <div class="sHeader2">New Aircraft</div>
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmAircraft" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Aircraft Registration <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txRegNo" name="txRegNo" class="form-control" />
                                </div>
                            </div>
                        </div>
						 <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Start Flight Log numbers at <span class="text-danger" style="display:none;"></span></label>
                                <div class="col-md-8">
                                    <input type="number" id="txFlightLogNo" name="txFlightLogNo" value="10001" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6" style="display:none;">
                            <div class="form-group row">
                                <label class="col-md-4">Type <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input value="0" type="text" id="txType" name="txType" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Category <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
								<select name="txCategory" class="form-control" id="txCategory">
								<option value="airplane">Airplane</option>
								<option value="rotocraft">Rotorcraft</option>

								</select>

                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                               <label class="col-md-4">Class <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">

									<select name="txClass" class="form-control" id="txClass">
									<option value="single-engine-land">Single-engine land</option>
									<option value="multi-engine-land" selected>Multi-engine land</option>
									<option value="single-engine-sea">Single-engine sea</option>
									<option value="multi-engine-sea">Multi-engine sea</option>
									</select>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Default Leg Type <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $LegTypes ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                        </div>
                    </div>
                    <legend><span>Load Manifest Information</span></legend>

					<div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4"> Max Take Off Weight
 <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8"><input type="number" id="txMaxtakeoff" name="txMaxtakeoff" value="" class="form-control">
                                </div>
                            </div>
                        </div>
						 <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">
Max Landing Weight<span class="text-danger" style="display:none;"></span></label>
                                <div class="col-md-8">
                                    <input type="number" id="txMaxlanding" name="txMaxlanding" value="" class="form-control">
                                </div>
                            </div>
                        </div>
                      </div>

					<div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4"> Forward CG Limit
 <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8"><input type="number" id="txFwdCG" name="txFwdCG" value="" class="form-control">
                                </div>
                            </div>
                        </div>
						 <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">
	Aft CG Limit
<span class="text-danger" style="display:none;"></span></label>
                                <div class="col-md-8">
                                    <input type="number" id="txAftCG" name="txAftCG" value="" class="form-control">
                                </div>
                            </div>
                        </div>
                      </div>
                    <legend><span>Approved Operations</span></legend>
                    <div class="row">
                    <div class="col-md-12">
  <div class="mb-3">
            <div class="d-flex flex-wrap gap-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="operations[]" value="VFR" id="vfr">
                    <label class="form-check-label" for="vfr">VFR</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="operations[]" value="IFR" id="ifr">
                    <label class="form-check-label" for="ifr">IFR</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="operations[]" value="RVSM" id="rvsm">
                    <label class="form-check-label" for="rvsm">RVSM</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="operations[]" value="MNSP" id="mnsp">
                    <label class="form-check-label" for="mnsp">MNSP</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="operations[]" value="ETOPS" id="etops">
                    <label class="form-check-label" for="etops">ETOPS</label>
                </div>
            </div>
        </div>



<div class="col-md-12">


                <table id="customOperationsContainer" style="width: 100%; ">

<tbody>

                    <tr id="C1" class="operation-row">
                        <td class="col-md-3">
                            <div class="form-group">

                               <input name="custom_operations[]" type="text" tabindex="14" placeholder="Custom option" class="form-control  operations" autocomplete="">
						 <!--- <select name="txtAddPassengerName[]" class="txtAddPassengerName">
							  </select>---->
                            </div>

                        </td>

						<td>  <div class="form-group">

						<button type="button"  onclick="addCustomOperation()" tabindex="17" class="btn btn-outline-primary btnCargo">+</button>
						</div></td>

                    </tr>
					</tbody>
                </table>

                    </div>


					</div>
					</div>

					<legend><span>Maintenance Tracking</span></legend>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Track Maintenance Time <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $MOptions ?>
                                </div>
                            </div>
                        </div>
                      <!---->
					    <div class="col-md-6  ttb">
					   <div class="form-group row">
                                <label class="col-md-4"> Track Time By <span class="text-danger" style="display:none;">*</span></label>
				

  <div class="col-sm-5">
    <select id="timeSelect" class="form-control">
       <option value="TT" data-label="Aircraft Total Time" data-placeholder="Enter aircraft total time in service (TTIS)">
          Total Time (TT)
        </option>
        <option value="Hobbs" data-label="Hobbs Time" data-placeholder="Enter the current Hobbs time (e.g. 3,521.4)">
          Hobbs Meter
        </option>
        <option value="Tach" data-label="Tach Time" data-placeholder="Enter the current Tach time">
          Tach Time
        </option>
        <option value="Other" data-label="Other Time" data-placeholder="Enter custom/other time">
          Other
        </option>
    </select>
  </div>
  </div>
  </div>


					  <!------>
                    </div>

                    <div class="row" id="dvOptions" style="display: none">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4" id="timeLabel"> Aircraft Total Time</label>
                                <div class="col-md-8">
                                    <input type="text" id="txATime" name="txATime" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Cycles <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="number" id="txCycles" name="txCycles" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>


					   <div class="row" id="dvHobbs"  style="display:none;">
                      <div class="col-md-6">
                          <div class="form-group row">
                              <label class="col-md-4"> Start Maint </label>
                              <div class="col-md-8">
                                  <input type="text"    class="form-control" id="txStartMaint" name="txStartMaint"  />
                              </div>
                          </div>

                      </div>
					  </div>
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddAircraft()">
                    </div>
                </form>
            </div>
        </div>

        <div class="col-md-12">
    <div class="thumbnail" style="display:none;">

        <img src="https://www.myflightdata.com/assets/img/aircraftflow.png" alt="Pilot flow" class="flow" div="">
  </div>


	</div>

         <div class="section">
            <div class="sHeader2">Aircraft List</div>

            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbAircraftList" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                                <th>Registration </th>
                               <th>Approved Operations</th>
                                <!--<th>Category</th>
                                <th>Class</th>-->
                                <th>TOTAL TIME </th>
                                <th>TOTAL CYCLES</th>

                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>


    </div>
</div>
<script type="text/javascript">

    var mp_table = '';
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
    var accountTypeStr = '<?php echo $_SESSION['AccountType'] ?>';
     $(document).ready(function () {
		  $('.ttb').hide();
	    $("#txStartMaint").mask("99999.9");
	    $("#txATime").mask("99999.9");
         loadAircrafts();
        $('#drpMOption').change(function() {
            var selected = $("#drpMOption :selected").val();
            $('#dvOptions').show();
			$('#dvHobbs').hide();
            if(selected === 'Do not track')
            {
                $('#dvOptions').hide();
                $('.ttb').hide();
            }

			 if(selected === 'HOBBS meter')
            {
                $('#dvHobbs').show();
                $('.ttb').show();
            }
        });
     });


     function loadAircrafts()
    {
        $('#tbAircraftList').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Aircraft/GetAircraftList_req";
        ac_table = $("#tbAircraftList").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
               /* {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Edit('+data+')">Edit</span>';
                        }
                    }
                },*/
                { data: 'aircrafttailnumber'},
			     {
            data: 'operations',
            "render": function(data) {
                if (!data) return ""; // If no operations, return empty

                var operations = data.split(','); // Convert string to array
                var icons = {
                    "VFR": "VFR.png",
                    "IFR": "IFR.png",
                    "RVSM": "RVSM.png",
                    "MNSP": "MNSP.png",
                    "ETOPS": "ETOPS.png"
                };

                var output = "";
                operations.forEach(op => {
                    var trimmedOp = op.trim();
                    if (icons[trimmedOp]) {
                        // Show image for predefined operations
                        output += `<img src="<?php echo base_url(); ?>assets/operations/${icons[trimmedOp]}"
                                       alt="${trimmedOp}" title="${trimmedOp}" style="width:30px; height:30px; margin-right:5px;">`;
                    } else {
                        // Show custom operations as text with a border
                        output += `<span class="badge badge-outline-primary" style="border:1px solid #007bff; padding:5px; margin-right:5px;">${trimmedOp}</span>`;
                    }
                });

                return output;
					 }}
	,
		/* { data: 'aircraft_type'},*/
    //            { data: 'category'},
      //          { data: 'class'},
                {
                   // data: 'initialtime',
				   data:'startmaintenence',
                    "render":function(data, type, full)
                    {
                        var ttValue = data > 0 ? parseFloat(data).toFixed(1) : '0.0';
                        var output = ttValue;

                        // Add edit button for admin or operator (actype 1 = Admin, "Operator" = Operator)
                        if(actype == 1 || accountTypeStr === 'Operator') {
                            // Only show for aircraft with HOBBS tracking
                            if(full.trackmaintenancetime == 'HOBBS meter' || full.trackmaintenancetime == 'track by meter') {
                                var escTail = (full.aircrafttailnumber || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'");
                                output += ' <button type="button" class="btn btn-xs btn-link" onclick="openTTCorrectionModal(' +
                                          full.id + ', \'' + escTail + '\', ' + (parseFloat(data) || 0) + ')" title="Correct Total Time">' +
                                          '<i class="os-icon os-icon-edit-32" style="color:#ffc107;"></i></button>';
                                
                                // Add history icon with tooltip
                                output += ' <a href="#" onclick="showFullTTHistory(' + full.id + ', \'' + 
                                          escTail + '\'); return false;" ' +
                                          'class="tt-history-icon" title="View TT Correction History" ' +
                                          'data-aircraft-id="' + full.id + '">' +
                                          '<i class="os-icon os-icon-ui-92" style="color:#17a2b8; font-size:16px;"></i></a>';
                            }
                        }

                        return output;
                    }
                },
                {
                    data:'totalCycles',
                    "render":function(data, type, full)
                    {

                        return parseFloat(data) + parseFloat(full['initialcycles']);
                    }

                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Adjust('+data+')">Adjust</span>';
                        }
                    }
                },

                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Archive('+data+')">Archive</span>';
                        }
                    }
                }
            ],
            "drawCallback": function(settings) {
                // Initialize tooltips for TT history icons
                $('[data-toggle="tooltip"]').tooltip();
                $('.tt-history-icon').tooltip();
            }

        });
    }

    function Adjust(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/GetAdjust/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();

                $('#mdAdjust').html(response);
                $('#mdAdjust').modal('show');

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }

    function Edit(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/GetEdit/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();

                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
    function Archive(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return;
        }

        if(confirm('Are you sure you want to Archive this aircraft?')=== false)
        {
            return;
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>Aircraft/ArchiveAircraft/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Aircraft archived successfully");
                    ac_table.ajax.reload();
                }
                else
                {
                    swal(response);
                }
                $("#loaderwrapper").hide();

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }

    function AddAircraft()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return;
        }

        //Verify input
        if($('#txRegNo').val() === '')
        {
            swal('Please Input Aircraft Registration ');
            return;
        }
        if($('#txType').val() === '')
        {
            swal('Please input aircraft type');
            return;
        }
        if($('#txCategory').val() === '')
        {
            swal('Please input category');
            return;
        }
        if($('#txClass').val() === '')
        {
            swal('Please input Class');
            return;
        }

        if($('#drpLegType :selected').val() === '-1')
        {
            swal('Please select a default leg type');
            return;
        }


        if($('#drpMOption :selected').val() !== 'Do not track' && ($('#txATime').val() === '' || $('#txCycles').val() === ''))
        {
            swal('Please check Aircraft Time / Cycles');
            return;
        }

        var raw = $('#frmAircraft').serializeArray({ checkboxesAsBools: true });
        ////Add operations
		        var selectedOperations = [];
            var customOperations = [];

            // Get checked default operations
            document.querySelectorAll('input[name="operations[]"]:checked').forEach(function (checkbox) {
                selectedOperations.push(checkbox.value);
            });

            // Get custom operations
            document.querySelectorAll('input[name="custom_operations[]"]').forEach(function (input) {
                if (input.value.trim() !== "") {
                    customOperations.push(input.value.trim());
                }
            });

            // Combine both operations
            var allOperations = selectedOperations.concat(customOperations);


		///
        var frmData = {};

        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });

		frmData["operations"]= JSON.stringify(allOperations);
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/SaveAddAircraft',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Aircraft saved successfully');
                    ac_table.ajax.reload();
                    clearField();
                }
                else
                {
                    swal(response);
                }

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }

    function clearField()
    {
        $('#txRegNo').val('');
        $('#txType').val('');
        $('#txCategory').val('');
        $('#txClass').val('');
        $('#txATime').val('');
        $('#txCycles').val('');
    }

        function addCustomOperation() {
            var tableBody = document.querySelector("#customOperationsContainer tbody");

            var newRow = document.createElement("tr");
            newRow.classList.add("operation-row");

            newRow.innerHTML = `
                <td class="col-md-3">
                    <div class="form-group">
                        <input name="custom_operations[]" type="text" class="form-control custom_operations" autocomplete="">
                    </div>
                </td>
                <td><div class="form-group">
                    <button type="button" onclick="removeCustomOperation(this)" class="btn btn-outline-danger">−</button></div>
                </td>
            `;

            tableBody.appendChild(newRow);
        }

        function removeCustomOperation(button) {
            var row = button.closest("tr");
            row.remove();
        }
    </script>
	<style>
	.form-check{
		margin-right:20px;

	}
	</style><script>
$(function() {
  $("#timeSelect").on("change", function() {
    let selected = $(this).find("option:selected");

    let newLabel = selected.data("label");
    let newPlaceholder = selected.data("placeholder");

    // update label text
    $("#timeLabel").html(newLabel + '<span class="text-danger" style="display:none;">*</span>');

    // update input placeholder
    $("#txATime").attr("placeholder", newPlaceholder);
  });
});

// ============= TT Correction Functions =============

function openTTCorrectionModal(aircraftId, tailNumber, currentTT) {
    // Populate modal fields
    $('#ttAircraftId').val(aircraftId);
    $('#ttAircraftTail').val(tailNumber);
    $('#ttCurrentTT').val(parseFloat(currentTT).toFixed(1));
    $('#ttNewTT').val('');
    $('#ttCorrectionDate').val('');
    $('#ttReason').val('');
    $('#ttNotes').val('');

    // Open modal
    $('#mdTTCorrection').modal('show');
}

// Show full TT correction history in separate modal
function showFullTTHistory(aircraftId, tailNumber) {
    if(!aircraftId) {
        // If called from within correction modal without params
        aircraftId = $('#ttAircraftId').val();
        tailNumber = $('#ttAircraftTail').val();
    }
    
    $('#historyAircraftTail').text(tailNumber);
    $('#fullHistoryBody').html('<tr><td colspan="8" class="text-center"><i class="os-icon os-icon-rotate-cw os-icon-spin"></i> Loading...</td></tr>');
    $('#fullHistoryList').show();
    $('#noHistoryMessage').hide();
    
    // Open modal
    $('#mdTTFullHistory').modal('show');
    
    // Load full history
    $.ajax({
        url: '<?php echo base_url(); ?>Aircraft/GetTTCorrections',
        type: 'GET',
        data: { 
            aircraft_id: aircraftId
            // No limit - get all records
        },
        dataType: 'json',
        success: function(response) {
            var tbody = $('#fullHistoryBody');
            tbody.empty();
            
            if(response.success && response.data && response.data.length > 0) {
                response.data.forEach(function(item) {
                    var change = parseFloat(item.new_tt) - parseFloat(item.old_tt);
                    var changeClass = change >= 0 ? 'text-success' : 'text-danger';
                    var changeSign = change >= 0 ? '+' : '';
                    
                    var row = '<tr>' +
                        '<td>' + formatDate(item.correction_date) + '</td>' +
                        '<td>' + parseFloat(item.old_tt).toFixed(1) + '</td>' +
                        '<td>' + parseFloat(item.new_tt).toFixed(1) + '</td>' +
                        '<td class="' + changeClass + '"><strong>' + changeSign + change.toFixed(1) + '</strong></td>' +
                        '<td>' + escapeHtml(item.reason) + '</td>' +
                        '<td>' + (item.notes ? escapeHtml(item.notes) : '-') + '</td>' +
                        '<td>' + escapeHtml(item.created_by_username) + '</td>' +
                        '</tr>';
                    tbody.append(row);
                });
                
                $('#fullHistoryList').show();
                $('#noHistoryMessage').hide();
            } else {
                $('#fullHistoryList').hide();
                $('#noHistoryMessage').show();
            }
        },
        error: function(xhr) {
            tbody.html('<tr><td colspan="8" class="text-center text-danger">Error loading history</td></tr>');
        }
    });
}

// Helper function to format date (MM/DD/YYYY)
function formatDate(dateStr) {
    if(!dateStr) return '-';
    var d = new Date(dateStr);
    return ('0' + (d.getMonth()+1)).slice(-2) + '/' + 
           ('0' + d.getDate()).slice(-2) + '/' + 
           d.getFullYear();
}

// Helper function to escape HTML
function escapeHtml(text) {
    if(!text) return '';
    var map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, function(m) { return map[m]; });
}

// Handle TT Correction form submission
$(document).ready(function() {
    $('#frmTTCorrection').on('submit', function(e) {
        e.preventDefault();

        // Validation
        var newTT = parseFloat($('#ttNewTT').val());
        var currentTT = parseFloat($('#ttCurrentTT').val());
        var reason = $('#ttReason').val().trim();
        var correctionDate = $('#ttCorrectionDate').val();

        if (!newTT || newTT < 0) {
            swal('Error', 'Please enter a valid Total Time value', 'error');
            return;
        }

        if (!correctionDate) {
            swal('Error', 'Please select a correction date', 'error');
            return;
        }

        if (!reason) {
            swal('Error', 'Please provide a reason for this correction', 'error');
            return;
        }

        // Confirmation
        var confirmMsg = 'Are you sure you want to correct the Total Time from ' +
                        currentTT.toFixed(1) + ' to ' + newTT.toFixed(1) + ' hours?\n\n' +
                        'This will affect maintenance forecasting from this point forward.\n' +
                        'Historical flight logs will NOT be changed.';

        if (!confirm(confirmMsg)) {
            return;
        }

        // Collect form data
        var formData = {
            aircraft_id: $('#ttAircraftId').val(),
            old_tt: currentTT,
            new_tt: newTT,
            correction_date: correctionDate,
            reason: reason,
            notes: $('#ttNotes').val()
        };

        // Submit to backend
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Aircraft/SaveTTCorrection',
            data: formData,
            success: function (response) {
                $("#loaderwrapper").hide();

                try {
                    var result = JSON.parse(response);
                    if (result.success) {
                        $('#mdTTCorrection').modal('hide');
                        swal('Success', result.message || 'Total Time corrected successfully', 'success');

                        // Refresh aircraft table
                        ac_table.ajax.reload();
                    } else {
                        swal('Error', result.message || 'Failed to save TT correction', 'error');
                    }
                } catch(ex) {
                    swal('Error', response, 'error');
                }
            },
            error: function (xhr, status, error) {
                $("#loaderwrapper").hide();
                swal('Error', 'An error occurred: ' + error, 'error');
            }
        });
    });
});

</script>