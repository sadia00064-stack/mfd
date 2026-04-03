<!-- Pilot Legality Timeline - §135.267 -->
<style>
    .status-badge {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 4px;
        font-weight: 600;
        font-size: 13px;
        margin-left: 10px;
    }
    
    .status-badge.legal {
        background: #d4edda;
        color: #155724;
        border: 1px solid #c3e6cb;
    }
    
    .status-badge.warn {
        background: #fff3cd;
        color: #856404;
        border: 1px solid #ffeeba;
    }
    
    .status-badge.not-legal {
        background: #f8d7da;
        color: #721c24;
        border: 1px solid #f5c6cb;
    }
    
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
        gap: 12px;
        margin-bottom: 10px;
    }
    
    .summary-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 4px;
        padding: 10px 12px;
        text-align: center;
    }
    
    .summary-card .label {
        color: #6c757d;
        font-size: 11px;
        text-transform: uppercase;
        margin-bottom: 4px;
        font-weight: 600;
    }
    
    .summary-card .value {
        font-size: 16px;
        font-weight: 700;
        color: #212529;
    }
    
    .summary-note {
        margin-top: 12px;
        padding-top: 12px;
        border-top: 1px solid #dee2e6;
        font-size: 11px;
        color: #6c757d;
    }
    
    .timeline-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        padding: 10px 15px;
        background: #f8f9fa;
        border-bottom: 1px solid #dee2e6;
        font-size: 12px;
        align-items: center;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .legend-swatch {
        width: 12px;
        height: 12px;
        border-radius: 2px;
        border: 1px solid rgba(0,0,0,0.15);
    }
    
    .swatch-duty { background: rgba(148, 163, 184, 0.3); }
    .swatch-p135 { background: #28a745; }
    .swatch-p91 { background: #007bff; }
    .swatch-admin { background: #6f42c1; }
    .swatch-rest { background: #6c757d; }
    .swatch-off { background: #dc3545; }
    
    .timeline-body {
        padding: 20px;
    }
    
    .timeline-placeholder {
        min-height: 400px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f8f9fa;
        border: 2px dashed #dee2e6;
        border-radius: 4px;
        color: #6c757d;
    }
    
    .timeline-chart {
        min-height: 400px;
        overflow-x: auto;
    }
    
    .day-row {
        display: flex;
        align-items: center;
        min-height: 32px;
        border-bottom: 1px solid #e9ecef;
        position: relative;
    }
    
    .day-row:last-child {
        border-bottom: none;
    }
    
    .day-label {
        width: 50px;
        padding: 8px 10px;
        font-size: 12px;
        font-weight: 700;
        color: #495057;
        text-align: center;
        flex-shrink: 0;
        background: #f8f9fa;
    }
    
    .day-content {
        flex: 1;
        position: relative;
        height: 32px;
        min-width: 800px;
    }
    
    .day-row .day-content {
        background: repeating-linear-gradient(
            90deg,
            #e9ecef 0px,
            #e9ecef 1px,
            transparent 1px,
            transparent calc(100% / 8)
        );
    }
    
    .segment {
        position: absolute;
        height: 22px;
        top: 5px;
        border-radius: 3px;
        border: 1px solid rgba(0,0,0,0.15);
        cursor: pointer;
        transition: all 0.2s;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
        font-size: 10px;
        padding: 4px 6px;
        color: rgba(0, 0, 0, 0.8);
        font-weight: 600;
    }
    
    .segment:hover {
        opacity: 0.9;
        border-color: rgba(0,0,0,0.4);
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }
    
    .segment.duty { 
        background: rgba(148, 163, 184, 0.25); 
        z-index: 1;
        color: #495057;
    }
    .segment.p135 { 
        background: #28a745; 
        z-index: 2;
        color: white;
    }
    .segment.p91 { 
        background: #007bff; 
        z-index: 2;
        color: white;
    }
    .segment.admin { 
        background: #6f42c1; 
        z-index: 2;
        color: white;
    }
    .segment.rest { 
        background: #6c757d; 
        z-index: 1;
        color: white;
    }
    .segment.off { 
        background: #dc3545; 
        z-index: 1;
        color: white;
    }
    
    .day-stats {
        display: flex;
        gap: 15px;
        padding: 0 15px;
        flex-shrink: 0;
        min-width: 120px;
        font-size: 12px;
    }
    
    .day-stats .stat {
        text-align: center;
    }
    
    .day-stats .stat-label {
        font-size: 10px;
        color: #6c757d;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    
    .time-axis {
        display: flex;
        align-items: center;
        border-bottom: 2px solid #dee2e6;
        background: #f8f9fa;
        font-weight: 700;
    }
    
    .time-axis .day-label {
        background: #e9ecef;
    }
    
    .time-axis .day-content {
        display: flex;
        justify-content: space-between;
        padding: 8px 0;
        background: transparent;
    }
    
    .time-axis .hour-mark {
        font-size: 11px;
        color: #495057;
        text-align: center;
        width: 40px;
    }
    
    .time-axis .day-stats {
        color: #6c757d;
        font-size: 11px;
    }
    
    #timelineTooltip {
        position: absolute;
        display: none;
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        line-height: 1.5;
        pointer-events: none;
        z-index: 9999;
        max-width: 250px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    }
    
    .day-stats {
        width: 140px;
        padding: 8px;
        font-size: 11px;
        color: #6c757d;
        flex-shrink: 0;
        display: flex;
        justify-content: space-around;
    }
    
    .day-stats .stat {
        text-align: center;
    }
    
    .day-stats .stat-label {
        font-size: 9px;
        color: #adb5bd;
    }
    
    .timeline-tooltip {
        position: fixed;
        background: rgba(0, 0, 0, 0.9);
        color: white;
        padding: 8px 12px;
        border-radius: 4px;
        font-size: 12px;
        pointer-events: none;
        z-index: 9999;
        display: none;
        max-width: 250px;
    }
    
    .timeline-tooltip strong {
        display: block;
        margin-bottom: 4px;
    }
    
    .rules-section-header {
        font-size: 13px;
        font-weight: 700;
        color: #212529;
        margin: 15px 0 8px 0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .rules-section-header:first-of-type {
        margin-top: 0;
    }
    
    .rule-item {
        display: flex;
        align-items: flex-start;
        padding: 10px 12px;
        margin-bottom: 6px;
        background: #f8f9fa;
        border-radius: 4px;
        border-left: 3px solid #dee2e6;
        transition: background 0.2s;
    }
    
    .rule-item:hover {
        background: #e9ecef;
    }
    
    .rule-item.pass {
        border-left-color: #28a745;
        background: rgba(40, 167, 69, 0.05);
    }
    
    .rule-item.warn {
        border-left-color: #ffc107;
        background: rgba(255, 193, 7, 0.05);
    }
    
    .rule-item.fail {
        border-left-color: #dc3545;
        background: rgba(220, 53, 69, 0.05);
    }
    
    .rule-icon {
        font-size: 16px;
        margin-right: 10px;
        line-height: 1.4;
        flex-shrink: 0;
    }
    
    .rule-content {
        flex: 1;
    }
    
    .rule-content .rule-title {
        font-weight: 600;
        color: #212529;
        margin-bottom: 2px;
        font-size: 13px;
    }
    
    .rule-content .rule-detail {
        font-size: 12px;
        color: #6c757d;
    }
    
    .callout-box {
        background: #d1ecf1;
        border: 1px solid #bee5eb;
        border-radius: 4px;
        padding: 12px 15px;
        margin-top: 15px;
        font-size: 13px;
    }
    
    .callout-box strong {
        color: #0c5460;
    }
</style>

<div class="element-wrapper">
    <div class="element-actions"></div>
    <div class="element-header">
        Pilot Legality Timeline
        <span class="status-badge" id="statusBadge" style="display: none;">—</span>
    </div>
    
    <div class="element-box-tp">
        
        <!-- Quick Summary Section -->
        <div class="section" style="margin-bottom: 20px;">
            <div class="sHeader2">Quick Summary
                <small style="font-weight: normal; opacity: 0.8; margin-left: 8px;">
                    (derived from proposed/last duty period)
                </small>
            </div>
            <div class="sBody">
                <div class="summary-grid">
                    <div class="summary-card">
                        <div class="label">Crew Mode</div>
                        <div class="value" id="summaryCrewMode">—</div>
                    </div>
                    <div class="summary-card">
                        <div class="label">24-hr Flight</div>
                        <div class="value" id="summaryFlight24">— / —</div>
                    </div>
                    <div class="summary-card">
                        <div class="label">Duty Used</div>
                        <div class="value" id="summaryDuty">— / —</div>
                    </div>
                    <div class="summary-card">
                        <div class="label">Rest Prior</div>
                        <div class="value" id="summaryRest">— / —</div>
                    </div>
                    <div class="summary-card">
                        <div class="label">Earliest Legal <span id="tzIndicator" style="font-size: 9px; opacity: 0.7;"></span></div>
                        <div class="value" id="summaryEarliest">—</div>
                    </div>
                </div>
                <div class="summary-note">
                    <em>Note:</em> "24 consecutive hours" is anchored to the proposed duty end.
                </div>
            </div>
        </div>
        
        <!-- Filters Section -->
        <div class="section" style="margin-bottom: 20px;">
            <div class="sHeader2">Filters</div>
            <div class="sBody">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group row">
                            <label class="col-md-4">Pilot:</label>
                            <div class="col-md-8">
                                <?php if($isPilotAccount): ?>
                                    <?php echo str_replace('<select', '<select disabled', $Pilots); ?>
                                <?php else: ?>
                                    <?php echo $Pilots; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group row">
                            <label class="col-md-4">Crew:</label>
                            <div class="col-md-8">
                                <select class="form-control" id="drpCrewMode">
                                    <option value="1">Single Pilot (8:00)</option>
                                    <option value="2">Two Pilots (10:00)</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group row">
                            <label class="col-md-4">Range:</label>
                            <div class="col-md-8">
                                <select class="form-control" id="drpDateRange">
                                    <option value="7" selected>Last 7 days</option>
                                    <option value="10">Last 10 days</option>
                                    <option value="14">Last 14 days</option>
                                    <option value="30">Last 30 days</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-3">
                        <div class="form-group row">
                            <label class="col-md-4">Time:</label>
                            <div class="col-md-8">
                                <select class="form-control" id="drpTimeZone">
                                    <option value="utc">UTC (Zulu)</option>
                                    <option value="local" selected>Local Time</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Main Content Grid -->
        <div class="row">
            <!-- Timeline (Left) -->
            <div class="col-md-9">
                <div class="section">
                    <div class="sHeader2">Activity Timeline
                        <small style="font-weight: normal; opacity: 0.7; margin-left: 8px; font-size: 11px;">
                            (Days 1-<span id="dayCountLabel">10</span> = selected date range)
                        </small>
                    </div>
                    
                    <!-- Timeline Legend -->
                    <div class="timeline-legend">
                        <div class="legend-item">
                            <span class="legend-swatch swatch-duty"></span>
                            <span>Duty band</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-swatch swatch-p135"></span>
                            <span>Part 135</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-swatch swatch-p91"></span>
                            <span>Part 91</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-swatch swatch-admin"></span>
                            <span>Admin/Training</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-swatch swatch-rest"></span>
                            <span>Rest</span>
                        </div>
                        <div class="legend-item">
                            <span class="legend-swatch swatch-off"></span>
                            <span>Day off</span>
                        </div>
                    </div>
                    
                    <!-- Timeline Body -->
                    <div class="timeline-body">
                        <div class="timeline-placeholder" id="timelineChart">
                            <div class="text-center">
                                <i class="fa fa-calendar fa-3x" style="opacity: 0.3; margin-bottom: 15px;"></i>
                                <p style="margin: 0; font-size: 15px;">Select a pilot to view timeline</p>
                                <p style="margin: 5px 0 0 0; font-size: 12px; color: #6c757d;">
                                    <?php if($isPilotAccount): ?>
                                        Loading your flight activity data...
                                    <?php else: ?>
                                        Choose a pilot from the dropdown above
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Timeline Tooltip -->
            <div id="timelineTooltip"></div>
            
            <!-- Trip Check Panel (Right) -->
            <div class="col-md-3">
                <div class="section">
                    <div class="sHeader2">Trip Check
                        <small style="font-weight: normal; opacity: 0.8; margin-left: 8px;">
                            (compliance signals)
                        </small>
                    </div>
                    <div class="sBody">
                        
                        <!-- Flight Time Rules -->
                        <div class="rules-section-header">Flight Time</div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">24-hr flight limit (single-pilot 8:00)</div>
                                <div class="rule-detail">— / — (—)</div>
                            </div>
                        </div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">Flight within duty (single-pilot 8:00)</div>
                                <div class="rule-detail">— / — (—)</div>
                            </div>
                        </div>
                        
                        <!-- Duty Period Rules -->
                        <div class="rules-section-header">Duty Period</div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">Duty period limit (14:00)</div>
                                <div class="rule-detail">— / —</div>
                            </div>
                        </div>
                        
                        <!-- Rest Rules -->
                        <div class="rules-section-header">Rest</div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">Rest prior (10:00 consecutive)</div>
                                <div class="rule-detail">— / —</div>
                            </div>
                        </div>
                        
                        <!-- Calendar-Based Limits -->
                        <div class="rules-section-header">Flight Time Limits</div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">Calendar quarter (500:00)</div>
                                <div class="rule-detail">— / — (—)</div>
                            </div>
                        </div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">Two consecutive quarters (800:00)</div>
                                <div class="rule-detail">— / — (—)</div>
                            </div>
                        </div>
                        
                        <div class="rule-item pass">
                            <div class="rule-icon">—</div>
                            <div class="rule-content">
                                <div class="rule-title">Calendar year (1,400:00)</div>
                                <div class="rule-detail">— / — (—)</div>
                            </div>
                        </div>
                        
                        <div class="callout-box" id="limitCallout">
                            <strong>First limiting factor:</strong> —<br>
                            Earliest legal report time: <strong>Now</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
    </div>
</div>

<div class="timeline-tooltip" id="timelineTooltip"></div>

<script>
$(document).ready(function() {
    
    // Global variables
    var currentPilot = null;
    var currentCrewMode = '1';
    var currentTimezone = 'local'; // 'utc' or 'local'
    var warnThresholdPercent = 85; // Default, will be updated from operator settings
    
    /**
     * Update URL with current filter parameters
     */
    function updateURL() {
        var params = new URLSearchParams();
        
        if (currentPilot) {
            params.set('pilotId', currentPilot);
        }
        params.set('crewMode', currentCrewMode);
        params.set('days', $('#drpDateRange').val());
        params.set('timezone', currentTimezone);
        
        var newUrl = window.location.pathname + '?' + params.toString();
        history.pushState({}, '', newUrl);
    }
    
    /**
     * Read parameters from URL
     */
    function readURLParams() {
        var params = new URLSearchParams(window.location.search);
        
        return {
            pilotId: params.get('pilotId'),
            crewMode: params.get('crewMode') || '1',
            days: params.get('days') || '7',
            timezone: params.get('timezone') || 'local'
        };
    }
    
    // Format minutes to HH:MM
    function formatMinutes(min) {
        var h = Math.floor(min / 60);
        var m = min % 60;
        return String(h).padStart(2, '0') + ':' + String(m).padStart(2, '0');
    }
    
    /**
     * Convert UTC datetime string to selected timezone
     * @param {string} utcDateString - UTC datetime (e.g., "2025-12-30 14:30:00")
     * @param {string} format - 'full' (with date), 'time' (HH:MM only), or 'decimal' (hours as decimal for timeline positioning)
     * @return {string|number} Formatted time or decimal hour
     */
    function convertTime(utcDateString, format) {
        if (!utcDateString) return '—';
        
        format = format || 'time';
        var tz = currentTimezone;
        
        // Parse UTC time (add Z to force UTC interpretation)
        var date = new Date(utcDateString.replace(' ', 'T') + 'Z');
        
        if (isNaN(date.getTime())) {
            return '—';
        }
        
        var hours, minutes, dateStr;
        
        if (tz === 'utc') {
            // Display as UTC
            hours = date.getUTCHours();
            minutes = date.getUTCMinutes();
            dateStr = date.getUTCFullYear() + '-' + 
                     String(date.getUTCMonth() + 1).padStart(2, '0') + '-' + 
                     String(date.getUTCDate()).padStart(2, '0');
        } else {
            // Display as local browser time
            hours = date.getHours();
            minutes = date.getMinutes();
            dateStr = date.getFullYear() + '-' + 
                     String(date.getMonth() + 1).padStart(2, '0') + '-' + 
                     String(date.getDate()).padStart(2, '0');
        }
        
        if (format === 'decimal') {
            // Return hours as decimal for timeline positioning
            return hours + (minutes / 60);
        } else if (format === 'time') {
            // Return HH:MM
            return String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
        } else if (format === 'full') {
            // Return full datetime
            return dateStr + ' ' + String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
        }
        
        return String(hours).padStart(2, '0') + ':' + String(minutes).padStart(2, '0');
    }
    
    /**
     * Get day offset when switching timezones
     * Used to determine if a time falls on a different day in local timezone
     */
    function getDayOffset(utcDateString) {
        if (!utcDateString || currentTimezone === 'utc') return 0;
        
        var date = new Date(utcDateString.replace(' ', 'T') + 'Z');
        var utcDay = date.getUTCDate();
        var localDay = date.getDate();
        
        return localDay - utcDay;
    }
    
    // Load real data from server
    function loadPilotData(pilotId, crewMode, days) {
        if (!pilotId) {
            return;
        }
        
        // Show loading state
        $('#timelineChart').html(
            '<div class="text-center" style="padding: 60px 20px;">' +
            '<i class="fa fa-spinner fa-spin fa-3x" style="opacity: 0.5;"></i>' +
            '<p style="margin-top: 15px; font-size: 14px; color: #6c757d;">Loading pilot data...</p>' +
            '</div>'
        );
        
        $.ajax({
            url: '<?php echo base_url(); ?>Reporting/GetPilotLegalityData',
            type: 'POST',
            data: {
                pilotid: pilotId,
                days: days,
                crew_mode: crewMode
            },
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    // Store data globally
                    window.currentTimelineData = response.timeline;
                    window.currentLegalityData = response.legality;
                    
                    // Update warn threshold from operator settings
                    if (response.limits && response.limits.warn_threshold_percent) {
                        warnThresholdPercent = response.limits.warn_threshold_percent;
                    }
                    
                    // Render timeline with real data
                    if (response.timeline && response.timeline.days) {
                        renderTimelineFromData(response.timeline.days);
                    }
                    
                    // Update summary and trip check
                    updateSummaryPanels(response.timeline.summary, crewMode);
                    updateTripCheckPanel(response.legality, crewMode);
                } else {
                    $('#timelineChart').html(
                        '<div class="alert alert-danger">' +
                        '<i class="fa fa-exclamation-triangle"></i> ' +
                        (response.error || 'Error loading data') +
                        '</div>'
                    );
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
                $('#timelineChart').html(
                    '<div class="alert alert-danger">' +
                    '<i class="fa fa-exclamation-triangle"></i> Error loading pilot data. Please try again.' +
                    '</div>'
                );
            }
        });
    }
    
    // Render timeline from real data
    function renderTimelineFromData(days) {
        if (!days || days.length == 0) {
            $('#timelineChart').html(
                '<div class="alert alert-info">No flight data found for this period.</div>'
            );
            return;
        }
        
        var html = '<div class="timeline-chart">';
        
        // Add time axis header with timezone indicator
        var tzLabel = currentTimezone === 'utc' ? ' (UTC)' : ' (Local)';
        html += '<div class="time-axis">';
        html += '<div class="day-label">Time' + tzLabel + '</div>';
        html += '<div class="day-content">';
        for (var h = 0; h <= 24; h += 3) {
            html += '<div class="hour-mark">' + ('0' + h).slice(-2) + ':00</div>';
        }
        html += '</div>';
        html += '<div class="day-stats"><div>DUTY</div><div style="margin-left: 10px;">FLIGHT</div></div>';
        html += '</div>';
        
        // Storage for overflow segments (segments that cross midnight)
        var overflowSegments = {};
        
        // Render days
        days.forEach(function(day, dayIndex) {
            html += '<div class="day-row">';
            html += '<div class="day-label">Day ' + day.day + '</div>';
            html += '<div class="day-content">';
            
            // First, render any overflow segments from previous day
            var hasOverflow = overflowSegments[dayIndex] && overflowSegments[dayIndex].length > 0;
            if (hasOverflow) {
                overflowSegments[dayIndex].forEach(function(overflowSeg) {
                    html += overflowSeg.html;
                });
            }
            
            // Don't show "Day Off" or "Rest Day" if there are overflow segments
            if (day.type === 'off' && !hasOverflow) {
                html += '<div class="segment off" style="left: 0%; width: 100%;" data-info="Day Off"></div>';
            } else if (day.type === 'rest' && day.segments.length == 0 && !hasOverflow) {
                html += '<div class="segment rest" style="left: 0%; width: 100%;" data-info="Rest Day"></div>';
            } else if (day.segments || hasOverflow) {
                day.segments.forEach(function(seg) {
                    var label = '';
                    if (seg.type === 'p135') label = 'Part 135 Flight';
                    else if (seg.type === 'p91') label = 'Part 91 Flight';
                    else if (seg.type === 'admin') label = 'Admin/Training';
                    else if (seg.type === 'duty') label = 'Duty Period';
                    else if (seg.type === 'rest') label = 'Rest';
                    else if (seg.type === 'off') label = 'Off';
                    
                    // Reconstruct UTC datetime for conversion
                    var startHour = Math.floor(seg.start);
                    var startMin = Math.floor((seg.start % 1) * 60);
                    var endTime = seg.start + seg.duration;
                    var endHour = Math.floor(endTime);
                    var endMin = Math.floor((endTime % 1) * 60);
                    
                    // Create UTC datetime strings for conversion
                    var startUTC = day.date + ' ' + 
                                  String(startHour).padStart(2, '0') + ':' + 
                                  String(startMin).padStart(2, '0') + ':00';
                    var endUTC = day.date + ' ' + 
                                String(endHour).padStart(2, '0') + ':' + 
                                String(endMin).padStart(2, '0') + ':00';
                    
                    // Convert times based on selected timezone (for display and positioning)
                    var startTimeDisplay = convertTime(startUTC, 'time');
                    var endTimeDisplay = convertTime(endUTC, 'time');
                    
                    // Calculate position based on timezone
                    var startDecimal, endDecimal;
                    if (currentTimezone === 'utc') {
                        // Use original UTC positions
                        startDecimal = seg.start;
                        endDecimal = endTime;
                    } else {
                        // Convert to local time and calculate decimal hours
                        startDecimal = convertTime(startUTC, 'decimal');
                        endDecimal = convertTime(endUTC, 'decimal');
                    }
                    
                    // Handle day overflow (when segment crosses midnight in local timezone)
                    if (endDecimal < startDecimal) {
                        endDecimal += 24; // Next day
                    }
                    
                    var info = label + '|' + startTimeDisplay + ' - ' + endTimeDisplay + '|Duration: ' + seg.duration.toFixed(1) + 'h';
                    
                    // Check if segment crosses midnight (endDecimal > 24)
                    if (endDecimal > 24 && startDecimal < 24) {
                        // Split into two segments
                        
                        // Part 1: From start to midnight (in current day)
                        var displayStart1 = Math.max(0, startDecimal);
                        var displayEnd1 = 24;
                        var leftPct1 = (displayStart1 / 24) * 100;
                        var widthPct1 = ((displayEnd1 - displayStart1) / 24) * 100;
                        
                        if (widthPct1 > 0) {
                            html += '<div class="segment ' + seg.type + '" style="left: ' + leftPct1.toFixed(2) + '%; width: ' + widthPct1.toFixed(2) + '%;" data-info="' + info + '"></div>';
                        }
                        
                        // Part 2: From midnight to end (in next day)
                        var displayStart2 = 0;
                        var displayEnd2 = Math.min(24, endDecimal - 24);
                        var leftPct2 = 0;
                        var widthPct2 = (displayEnd2 / 24) * 100;
                        
                        if (widthPct2 > 0 && dayIndex < days.length - 1) {
                            // Store overflow segment for next day
                            var nextDayIndex = dayIndex + 1;
                            if (!overflowSegments[nextDayIndex]) {
                                overflowSegments[nextDayIndex] = [];
                            }
                            
                            var overflowHtml = '<div class="segment ' + seg.type + '" style="left: ' + leftPct2.toFixed(2) + '%; width: ' + widthPct2.toFixed(2) + '%;" data-info="' + info + ' (continued)"></div>';
                            overflowSegments[nextDayIndex].push({
                                html: overflowHtml,
                                type: seg.type
                            });
                        }
                    } else {
                        // Normal segment (doesn't cross midnight)
                        // Clip to 24-hour display (0-24)
                        var displayStart = Math.max(0, Math.min(24, startDecimal));
                        var displayEnd = Math.max(0, Math.min(24, endDecimal));
                        
                        // Calculate position percentages
                        var leftPct = (displayStart / 24) * 100;
                        var widthPct = ((displayEnd - displayStart) / 24) * 100;
                        
                        // Skip if segment is completely outside visible range
                        if (widthPct > 0 && displayStart < 24) {
                            html += '<div class="segment ' + seg.type + '" style="left: ' + leftPct.toFixed(2) + '%; width: ' + widthPct.toFixed(2) + '%;" data-info="' + info + '"></div>';
                        }
                    }
                });
            }
            
            html += '</div>';
            html += '<div class="day-stats">';
            if (day.dutyMin > 0) {
                html += '<div class="stat"><div class="stat-label">Duty</div>' + formatMinutes(day.dutyMin) + '</div>';
                html += '<div class="stat"><div class="stat-label">Flight</div>' + formatMinutes(day.flightMin) + '</div>';
            } else {
                html += '<div class="stat" style="color: #adb5bd;">—</div>';
            }
            html += '</div>';
            html += '</div>';
        });
        
        html += '</div>';
        $('#timelineChart').html(html);
        
        // Re-attach tooltip handlers
        attachTooltipHandlers();
    }
    
    // Attach tooltip handlers
    function attachTooltipHandlers() {
        $('.segment[data-info]').on('mouseenter', function(e) {
            var info = $(this).data('info').split('|');
            var tooltipHtml = '<strong>' + info[0] + '</strong>';
            if (info[1]) tooltipHtml += '<br>' + info[1];
            if (info[2]) tooltipHtml += '<br>' + info[2];
            $('#timelineTooltip').html(tooltipHtml).show();
        }).on('mousemove', function(e) {
            $('#timelineTooltip').css({
                left: e.pageX + 15 + 'px',
                top: e.pageY + 10 + 'px'
            });
        }).on('mouseleave', function() {
            $('#timelineTooltip').hide();
        });
    }
    
    // Reset all panels to empty state
    function resetAllPanels() {
        // Reset summary
        $('#summaryCrewMode').text('—');
        $('#summaryFlight24').text('— / —');
        $('#summaryDuty').text('— / —');
        $('#summaryRest').text('— / —');
        $('#summaryEarliest').text('—');
        $('#tzIndicator').text('');
        
        // Reset trip check rules
        var ruleItems = $('.rule-item');
        ruleItems.each(function() {
            $(this).removeClass('pass fail warn').addClass('pass');
            $(this).find('.rule-icon').text('—');
            $(this).find('.rule-detail').text('— / — (—)');
        });
        
        // Reset status badge
        $('#statusBadge').hide().removeClass('legal warn not-legal').text('—');
        
        // Reset limiting factor callout
        $('#limitCallout').html(
            '<strong>First limiting factor:</strong> —<br>' +
            'Earliest legal report time: <strong>—</strong>'
        );
    }
    
    // Update summary panels
    function updateSummaryPanels(summary, crewMode) {
        var crewText = crewMode == '2' ? 'Two Pilots' : 'Single Pilot';
        
        $('#summaryCrewMode').text(crewText);
        
        if (window.currentLegalityData && window.currentLegalityData.checks) {
            var checks = window.currentLegalityData.checks;
            
            if (checks.flight_24h) {
                $('#summaryFlight24').text(formatMinutes(checks.flight_24h.current) + ' / ' + formatMinutes(checks.flight_24h.limit));
            } else {
                $('#summaryFlight24').text('—');
            }
            
            if (checks.duty_length) {
                $('#summaryDuty').text(formatMinutes(checks.duty_length.current) + ' / ' + formatMinutes(checks.duty_length.limit));
            } else {
                $('#summaryDuty').text('—');
            }
            
            if (checks.rest_prior) {
                if (checks.rest_prior.pass && checks.rest_prior.current > checks.rest_prior.limit) {
                    $('#summaryRest').text('≥ ' + formatMinutes(checks.rest_prior.limit) + ' hours');
                } else {
                    $('#summaryRest').text(formatMinutes(checks.rest_prior.current) + ' / ' + formatMinutes(checks.rest_prior.limit));
                }
            } else {
                $('#summaryRest').text('—');
            }
        } else {
            $('#summaryFlight24').text('—');
            $('#summaryDuty').text('—');
            $('#summaryRest').text('—');
        }
        
        // Update timezone indicator
        var tzText = currentTimezone === 'utc' ? '(UTC)' : '(Local)';
        $('#tzIndicator').text(tzText);
        
        // Update earliest legal time if available from legality check
        var earliestTime = 'Now';
        if (window.currentLegalityData && window.currentLegalityData.earliest_legal_time) {
            earliestTime = convertTime(window.currentLegalityData.earliest_legal_time, 'full');
        }
        $('#summaryEarliest').text(earliestTime);
    }
    
    // Update trip check panel
    function updateTripCheckPanel(legality, crewMode) {
        if (!legality || !legality.checks) {
            return;
        }
        
        var crewText = crewMode == '2' ? 'two pilots' : 'single-pilot';
        var checks = legality.checks;
        
        // Update each rule item
        var ruleItems = $('.rule-item');
        
        // Flight 24h (maximum limit - WARN applies)
        updateRuleItem(ruleItems.eq(0), checks.flight_24h, crewText, false);
        
        // Flight in duty (maximum limit - WARN applies)
        updateRuleItem(ruleItems.eq(1), checks.flight_in_duty, crewText, false);
        
        // Duty period (maximum limit - WARN applies)
        updateRuleItem(ruleItems.eq(2), checks.duty_length, crewText, false);
        
        // Rest prior (MINIMUM requirement - WARN does NOT apply)
        updateRuleItem(ruleItems.eq(3), checks.rest_prior, crewText, true);
        
        // Calendar quarter (maximum limit - WARN applies)
        if (checks.calendar_quarter) {
            updateRuleItem(ruleItems.eq(4), checks.calendar_quarter, crewText, false);
        }
        
        // Two consecutive quarters (maximum limit - WARN applies)
        if (checks.two_quarters) {
            updateRuleItem(ruleItems.eq(5), checks.two_quarters, crewText, false);
        }
        
        // Calendar year (maximum limit - WARN applies)
        if (checks.calendar_year) {
            updateRuleItem(ruleItems.eq(6), checks.calendar_year, crewText, false);
        }
        
        // Update status badge based on actual check results
        var badge = $('#statusBadge');
        var hasFailure = false;
        var hasWarning = false;
        
        // Check all rules for failures and warnings
        Object.keys(checks).forEach(function(key) {
            if (!checks[key].pass) {
                hasFailure = true;
            }
            // Check for WARN status (threshold% of limit) - but exclude rest_prior (minimum requirement)
            if (checks[key].pass && key !== 'rest_prior') {
                var percentage = checks[key].current / checks[key].limit;
                if (percentage >= (warnThresholdPercent / 100)) {
                    hasWarning = true;
                }
            }
        });
        
        if (hasFailure) {
            badge.show().removeClass('legal warn').addClass('not-legal').html('❌ NOT LEGAL');
        } else if (hasWarning) {
            badge.show().removeClass('legal not-legal').addClass('warn').html('⚠️ WARN');
        } else {
            badge.show().removeClass('not-legal warn').addClass('legal').html('✅ LEGAL');
        }
        
        // Update limiting factor callout
        if (legality.first_limiting_factor) {
            var limitText = checks[legality.first_limiting_factor].title || legality.first_limiting_factor;
            var earliestTime = legality.earliest_legal_time ? convertTime(legality.earliest_legal_time, 'full') : 'Now';
            $('#limitCallout').html(
                '<b>First limiting factor:</b> ' + limitText + '<br/>' +
                'Earliest legal report time: <b>' + earliestTime + '</b>'
            );
        } else {
            $('#limitCallout').html(
                '<b>First limiting factor:</b> —<br/>' +
                'Earliest legal report time: <b>Now</b>'
            );
        }
    }
    
    // Helper to update individual rule item
    function updateRuleItem(item, check, crewText, isMinimumCheck) {
        if (!check) return;
        
        // Calculate warning threshold from operator settings (default 85% of limit)
        // WARN only applies to MAXIMUM limits, not minimum rest requirements
        var warnThreshold = check.limit * (warnThresholdPercent / 100);
        var isWarning = !isMinimumCheck && check.pass && check.current >= warnThreshold;
        
        var icon, cssClass;
        
        if (!check.pass) {
            // FAIL (over limit or under minimum)
            icon = '❌';
            cssClass = 'fail';
        } else if (isWarning) {
            // WARN (85%+ of maximum limit)
            icon = '⚠️';
            cssClass = 'warn';
        } else {
            // PASS
            icon = '✅';
            cssClass = 'pass';
        }
        
        item.removeClass('pass fail warn').addClass(cssClass);
        item.find('.rule-icon').text(icon);
        
        // Update title with dynamic limit from backend
        if (check.title) {
            item.find('.rule-title').text(check.title);
        }
        
        var currentStr = formatMinutes(check.current);
        var limitStr = formatMinutes(check.limit);
        var percentage = Math.round((check.current / check.limit) * 100);
        
        // Special display for minimum requirements (rest_prior) when exceeded significantly
        if (isMinimumCheck && check.pass && check.current > check.limit) {
            // Rest exceeds minimum - just show confirmation
            item.find('.rule-detail').text('≥ ' + limitStr + ' consecutive hours');
        } else if (percentage > 100) {
            // For maximum limits - if somehow over 100% but passed (shouldn't happen in normal flow)
            // Just show the values without percentage
            item.find('.rule-detail').text(currentStr + ' / ' + limitStr);
        } else {
            // Normal display with percentage (0-100%)
            item.find('.rule-detail').text(currentStr + ' / ' + limitStr + ' (' + percentage + '%)');
        }
    }
    
    // Initialize Select2 for pilot dropdown (if not disabled)
    <?php if(!$isPilotAccount): ?>
    $('#drpPilot').select2({
        placeholder: 'Select a pilot',
        allowClear: true
    });
    <?php endif; ?>
    
    // Handle pilot selection change
    $('#drpPilot').on('change', function() {
        var pilotId = $(this).val();
        var pilotName = $(this).find('option:selected').text();
        console.log('Pilot changed:', pilotId, pilotName);
        
        if(pilotId && pilotId != '-1') {
            currentPilot = pilotId;
            var days = parseInt($('#drpDateRange').val(), 10);
            loadPilotData(pilotId, currentCrewMode, days);
            updateURL(); // Update URL with new parameters
        } else {
            // Reset to empty state
            currentPilot = null;
            $('#timelineChart').html(
                '<div class="timeline-placeholder">' +
                '<div class="text-center">' +
                '<i class="fa fa-calendar fa-3x" style="opacity: 0.3; margin-bottom: 15px;"></i>' +
                '<p style="margin: 0; font-size: 15px;">Select a pilot to view timeline</p>' +
                '<p style="margin: 5px 0 0 0; font-size: 12px; color: #6c757d;">Choose a pilot from the dropdown above</p>' +
                '</div>' +
                '</div>'
            );
            
            // Reset all summary and trip check panels
            resetAllPanels();
        }
    });
    
    // Handle crew mode change
    $('#drpCrewMode').on('change', function() {
        currentCrewMode = $(this).val();
        console.log('Crew mode changed:', currentCrewMode);
        
        if (currentPilot) {
            var days = parseInt($('#drpDateRange').val(), 10);
            loadPilotData(currentPilot, currentCrewMode, days);
            updateURL(); // Update URL with new parameters
        }
    });
    
    // Handle date range change
    $('#drpDateRange').on('change', function() {
        var days = parseInt($(this).val(), 10);
        console.log('Date range changed:', days + ' days');
        
        // Update day count label
        $('#dayCountLabel').text(days);
        
        if (currentPilot) {
            loadPilotData(currentPilot, currentCrewMode, days);
        }
        updateURL(); // Update URL with new parameters
    });
    
    // Handle timezone change
    $('#drpTimeZone').on('change', function() {
        currentTimezone = $(this).val();
        console.log('Timezone changed to:', currentTimezone);
        
        // Re-render timeline with new timezone
        if (window.currentTimelineData && window.currentTimelineData.days) {
            renderTimelineFromData(window.currentTimelineData.days);
        }
        
        // Re-render summary with new timezone
        if (window.currentTimelineData && window.currentTimelineData.summary) {
            updateSummaryPanels(window.currentTimelineData.summary, currentCrewMode);
        }
        
        // Re-render trip check with new timezone
        if (window.currentLegalityData) {
            updateTripCheckPanel(window.currentLegalityData, currentCrewMode);
        }
        
        updateURL(); // Update URL with new parameters
    });
    
    // Initialize day count label
    $('#dayCountLabel').text($('#drpDateRange').val());
    
    // Apply parameters from URL if present
    var urlParams = readURLParams();
    
    if (urlParams.crewMode) {
        currentCrewMode = urlParams.crewMode;
        $('#drpCrewMode').val(urlParams.crewMode);
    }
    
    if (urlParams.days) {
        $('#drpDateRange').val(urlParams.days);
        $('#dayCountLabel').text(urlParams.days);
    }
    
    if (urlParams.timezone) {
        currentTimezone = urlParams.timezone;
        $('#drpTimeZone').val(urlParams.timezone);
    }
    
    <?php if($isPilotAccount && $currentPilotId): ?>
    // Auto-load data for pilot account
    setTimeout(function() {
        console.log('Auto-loading data for pilot:', <?php echo $currentPilotId; ?>);
        $('#drpPilot').trigger('change');
    }, 500);
    <?php elseif(!$isPilotAccount && $selectedPilotId): ?>
    // Auto-load data for operator account when pilotId passed via GET
    setTimeout(function() {
        console.log('Auto-loading data for selected pilot:', <?php echo $selectedPilotId; ?>);
        $('#drpPilot').val('<?php echo $selectedPilotId; ?>').trigger('change');
    }, 500);
    <?php elseif(!$isPilotAccount): ?>
    // Auto-load data from URL parameter if present, otherwise select first pilot
    setTimeout(function() {
        if (urlParams.pilotId) {
            console.log('Auto-loading data from URL parameter:', urlParams.pilotId);
            $('#drpPilot').val(urlParams.pilotId).trigger('change');
        } else {
            // Auto-select first pilot from list
            var firstPilot = $('#drpPilot option').filter(function() {
                return $(this).val() && $(this).val() != '-1' && $(this).val() != '';
            }).first().val();
            
            if (firstPilot) {
                console.log('Auto-selecting first pilot:', firstPilot);
                $('#drpPilot').val(firstPilot).trigger('change');
            }
        }
    }, 500);
    <?php endif; ?>
});
</script>

