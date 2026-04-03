<style>
    .dvSection {
        border: 1px solid #047bf8;
        padding: 15px;
        padding-top: 20px;
        margin-top: 20px;
    }
    
    .form-desc {
        border-bottom: 0px;
        padding-bottom: 0.3rem;
        margin-bottom: 0px;
    }
    
    fieldset {
        margin-top: 0px;
    }
    
    .help-text {
        font-size: 0.85rem;
        color: #6c757d;
        margin-top: 5px;
    }
</style>

<div class="element-wrapper">
    <div class="element-header">
        <?php echo render_breadcrumbs($breadcrumbs); ?>
    </div>
    
    <!-- Alert Messages -->
    <div id="alertContainer"></div>
    
    <div class="element-box">
        <h5 class="form-desc">Pilot Legality Limits Configuration</h5>
        <p style="color: #6c757d; margin-bottom: 20px;">
            Configure flight and duty time limits for your operation. These settings apply to all pilots in your organization.
        </p>
        
        <form id="frmLimits" name="frmLimits" action="" method="post">
            
            <!-- Flight Time Limits -->
            <div class="dvSection">
                <legend><span>Flight Time Limits</span></legend>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Single Pilot (24-hr):</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="single_pilot_hours" 
                                       min="1" 
                                       max="16" 
                                       value="<?php echo floor($limits['single_pilot_flight_24h'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="single_pilot_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['single_pilot_flight_24h'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 8:00 hours</small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Two Pilots (24-hr):</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="two_pilot_hours" 
                                       min="1" 
                                       max="16" 
                                       value="<?php echo floor($limits['two_pilot_flight_24h'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="two_pilot_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['two_pilot_flight_24h'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 10:00 hours</small>
                    </div>
                </div>
                
                <input type="hidden" id="single_pilot_flight_24h" name="single_pilot_flight_24h" value="<?php echo $limits['single_pilot_flight_24h']; ?>">
                <input type="hidden" id="two_pilot_flight_24h" name="two_pilot_flight_24h" value="<?php echo $limits['two_pilot_flight_24h']; ?>">
            </div>
            
            <!-- Duty Period Limit -->
            <div class="dvSection">
                <legend><span>Duty Period Limit</span></legend>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Maximum Duty Length:</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="duty_hours" 
                                       min="1" 
                                       max="24" 
                                       value="<?php echo floor($limits['duty_period_max'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="duty_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['duty_period_max'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 14:00 hours</small>
                    </div>
                </div>
                
                <input type="hidden" id="duty_period_max" name="duty_period_max" value="<?php echo $limits['duty_period_max']; ?>">
            </div>
            
            <!-- Required Rest -->
            <div class="dvSection">
                <legend><span>Required Rest Prior to Duty</span></legend>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Minimum Rest:</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="rest_hours" 
                                       min="1" 
                                       max="24" 
                                       value="<?php echo floor($limits['required_rest_prior'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="rest_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['required_rest_prior'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 16:00 hours consecutive</small>
                    </div>
                </div>
                
                <input type="hidden" id="required_rest_prior" name="required_rest_prior" value="<?php echo $limits['required_rest_prior']; ?>">
            </div>
            
            <!-- Calendar-Based Limits -->
            <div class="dvSection">
                <legend><span>Calendar-Based Flight Time Limits</span></legend>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Calendar Quarter:</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="quarter_hours" 
                                       min="1" 
                                       max="1000" 
                                       value="<?php echo floor($limits['calendar_quarter_limit'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="quarter_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['calendar_quarter_limit'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 500:00 hours per quarter</small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Two Consecutive Quarters:</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="two_quarters_hours" 
                                       min="1" 
                                       max="1500" 
                                       value="<?php echo floor($limits['two_quarters_limit'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="two_quarters_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['two_quarters_limit'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 800:00 hours per 2 quarters</small>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Calendar Year:</label>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="year_hours" 
                                       min="1" 
                                       max="2500" 
                                       value="<?php echo floor($limits['calendar_year_limit'] / 60); ?>">
                                <small class="help-text">hours</small>
                            </div>
                            <div class="col-md-4">
                                <input type="number" 
                                       class="form-control" 
                                       id="year_minutes" 
                                       min="0" 
                                       max="59" 
                                       value="<?php echo $limits['calendar_year_limit'] % 60; ?>">
                                <small class="help-text">minutes</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">FAA Default: 1,400:00 hours per year</small>
                    </div>
                </div>
                
                <input type="hidden" id="calendar_quarter_limit" name="calendar_quarter_limit" value="<?php echo $limits['calendar_quarter_limit']; ?>">
                <input type="hidden" id="two_quarters_limit" name="two_quarters_limit" value="<?php echo $limits['two_quarters_limit']; ?>">
                <input type="hidden" id="calendar_year_limit" name="calendar_year_limit" value="<?php echo $limits['calendar_year_limit']; ?>">
            </div>
            
            <!-- Warning Threshold -->
            <div class="dvSection">
                <legend><span>Warning Threshold</span></legend>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4">Warning at:</label>
                            <div class="col-md-8">
                                <div style="display: flex; align-items: center;">
                                    <input type="number" 
                                           class="form-control" 
                                           id="warn_threshold_percent" 
                                           name="warn_threshold_percent" 
                                           min="50" 
                                           max="100" 
                                           value="<?php echo $limits['warn_threshold_percent']; ?>"
                                           style="width: 100px; display: inline-block;">
                                    <span style="margin-left: 10px;">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <small class="help-text">System will warn when reaching this percentage of the limit. Default: 85%</small>
                    </div>
                </div>
            </div>
            
            <!-- Buttons -->
            <div style="padding-top: 20px; text-align: center;">
                <button type="button" class="btn btn-primary" id="btnSave" style="margin-right: 10px;">
                    Save Configuration
                </button>
                <button type="button" class="btn btn-warning" id="btnReset">
                    Reset to FAA Defaults
                </button>
            </div>
            
        </form>
    </div>
</div>

<script>
$(document).ready(function() {
    
    // Convert hours+minutes to total minutes on input change
    function updateHiddenField(hoursId, minutesId, hiddenId) {
        const hours = parseInt($('#' + hoursId).val()) || 0;
        const minutes = parseInt($('#' + minutesId).val()) || 0;
        const totalMinutes = (hours * 60) + minutes;
        $('#' + hiddenId).val(totalMinutes);
    }
    
    // Single pilot
    $('#single_pilot_hours, #single_pilot_minutes').on('change', function() {
        updateHiddenField('single_pilot_hours', 'single_pilot_minutes', 'single_pilot_flight_24h');
    });
    
    // Two pilot
    $('#two_pilot_hours, #two_pilot_minutes').on('change', function() {
        updateHiddenField('two_pilot_hours', 'two_pilot_minutes', 'two_pilot_flight_24h');
    });
    
    // Duty period
    $('#duty_hours, #duty_minutes').on('change', function() {
        updateHiddenField('duty_hours', 'duty_minutes', 'duty_period_max');
    });
    
    // Rest prior
    $('#rest_hours, #rest_minutes').on('change', function() {
        updateHiddenField('rest_hours', 'rest_minutes', 'required_rest_prior');
    });
    
    // Calendar quarter
    $('#quarter_hours, #quarter_minutes').on('change', function() {
        updateHiddenField('quarter_hours', 'quarter_minutes', 'calendar_quarter_limit');
    });
    
    // Two quarters
    $('#two_quarters_hours, #two_quarters_minutes').on('change', function() {
        updateHiddenField('two_quarters_hours', 'two_quarters_minutes', 'two_quarters_limit');
    });
    
    // Calendar year
    $('#year_hours, #year_minutes').on('change', function() {
        updateHiddenField('year_hours', 'year_minutes', 'calendar_year_limit');
    });
    
    // Show alert message
    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alertHtml = '<div class="alert ' + alertClass + ' alert-dismissible" role="alert" style="margin: 20px;">' +
            '<button type="button" class="close" data-dismiss="alert" aria-label="Close">' +
            '<span aria-hidden="true">&times;</span></button>' +
            message +
            '</div>';
        $('#alertContainer').html(alertHtml);
        
        // Scroll to top
        $('html, body').animate({ scrollTop: 0 }, 300);
        
        // Auto-dismiss after 5 seconds
        setTimeout(function() {
            $('#alertContainer .alert').fadeOut(300, function() {
                $(this).remove();
            });
        }, 5000);
    }
    
    // Save button click
    $('#btnSave').on('click', function() {
        // Update all hidden fields before submit
        updateHiddenField('single_pilot_hours', 'single_pilot_minutes', 'single_pilot_flight_24h');
        updateHiddenField('two_pilot_hours', 'two_pilot_minutes', 'two_pilot_flight_24h');
        updateHiddenField('duty_hours', 'duty_minutes', 'duty_period_max');
        updateHiddenField('rest_hours', 'rest_minutes', 'required_rest_prior');
        updateHiddenField('quarter_hours', 'quarter_minutes', 'calendar_quarter_limit');
        updateHiddenField('two_quarters_hours', 'two_quarters_minutes', 'two_quarters_limit');
        updateHiddenField('year_hours', 'year_minutes', 'calendar_year_limit');
        
        const formData = {
            single_pilot_flight_24h: $('#single_pilot_flight_24h').val(),
            two_pilot_flight_24h: $('#two_pilot_flight_24h').val(),
            duty_period_max: $('#duty_period_max').val(),
            required_rest_prior: $('#required_rest_prior').val(),
            calendar_quarter_limit: $('#calendar_quarter_limit').val(),
            two_quarters_limit: $('#two_quarters_limit').val(),
            calendar_year_limit: $('#calendar_year_limit').val(),
            warn_threshold_percent: $('#warn_threshold_percent').val()
        };
        
        $("#loaderwrapper").show();
        $.ajax({
            url: '<?php echo site_url('OperatorAdmin/SaveLegalityLimits'); ?>',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                $("#loaderwrapper").hide();
                if (response.success) {
                    swal('Configuration saved successfully');
                } else {
                    swal('Error: ' + response.message);
                }
            },
            error: function() {
                $("#loaderwrapper").hide();
                swal('Failed to save configuration. Please try again.');
            }
        });
    });
    
    // Reset button click
    $('#btnReset').on('click', function() {
        if (!confirm('Are you sure you want to reset all limits to FAA Part 135.267 defaults?\n\nThis will reset:\n- Single pilot: 8:00 hours\n- Two pilots: 10:00 hours\n- Duty period: 14:00 hours\n- Required rest: 16:00 hours\n- Calendar quarter: 500:00 hours\n- Two quarters: 800:00 hours\n- Calendar year: 1,400:00 hours\n- Warning threshold: 85%')) {
            return;
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            url: '<?php echo site_url('OperatorAdmin/ResetLegalityLimits'); ?>',
            type: 'POST',
            dataType: 'json',
            success: function(response) {
                $("#loaderwrapper").hide();
                if (response.success) {
                    swal('Limits have been reset to FAA defaults');
                    setTimeout(function() {
                        location.reload();
                    }, 1500);
                } else {
                    swal('Error: ' + response.message);
                }
            },
            error: function(xhr, status, error) {
                $("#loaderwrapper").hide();
                console.error('Reset error:', xhr.responseText);
                swal('Failed to reset configuration. Please try again.');
            }
        });
    });
    
});
</script>
