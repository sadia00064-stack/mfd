   <div class="col-md-12">
        <div class="header">
            <h1># HTDATA</h1>
            <h2>## 6SSBA</h2>
        </div>
        
        <div class="aircraft-info">
            <div class="info-item">
                <span class="info-label">AIRCRAFT</span>
                <span class="info-value">62DB</span>
            </div>
            <div class="info-item">
                <span class="info-label">FIGITATOh</span>
                <span class="info-value">Citation CJ4</span>
            </div>
            <div class="info-item">
                <span class="info-label">FLATT LOG</span>
                <span class="info-value">1008</span>
            </div>
        </div>
        
        <div class="maintenance-hold">
            MAINTENANCE HOLD APPLIED
        </div>
        
        <div class="tabs">
            <div class="tab active" data-tab="discrepancies">Discrepancies</div>
            <div class="tab" data-tab="history">Spancy History</div>
            <div class="tab" data-tab="deferred">Deferred Item Sheet</div>
            <div class="tab" data-tab="damage">Damage Log / Notes</div>
            <div class="tab" data-tab="contacts">Special Contact</div>
        </div>
        
        <div class="tab-content active" id="discrepancies">
            <h3>Discrepancies</h3>
            <table class="discrepancies-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>ATA</th>
                        <th>Status</th>
                        <th>Location</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="discrepancies-body">
                    <!-- Discrepancies will be populated here -->
                </tbody>
            </table>
            
         
			 <button class="btn btn-primary add-discrepancy-btn" id="addDiscrepanciesBtn">  <span>+</span> Add New Discrepancy</button>
        </div>
        
        <div class="tab-content" id="history">
            <h3>Spancy History</h3>
            <p>History of maintenance actions and inspections will appear here.</p>
        </div>
        
        <div class="tab-content" id="deferred">
            <h3>Deferred Item Sheet</h3>
            <p>List of deferred maintenance items will appear here.</p>
        </div>
        
        <div class="tab-content" id="damage">
            <h3>Damage Log / Notes</h3>
            <p>Record of aircraft damage and maintenance notes will appear here.</p>
        </div>
        
        <div class="tab-content" id="contacts">
            <h3>Special Contact</h3>
            <p>Emergency and special contacts will appear here.</p>
        </div>
        
        <div class="footer-links">
            <div class="footer-link">Spancy History</div>
            <div class="footer-link">Deferred Item Sheet</div>
            <div class="footer-link">Damage Log / Notes</div>
            <div class="footer-link">Special Contact</div>
        </div>
    </div>
    

    <script>
     
$(document).ready(function() {
    // =========================
    // TAB SWITCHING
    // =========================
    $(".tab").on("click", function() {
        var tabId = $(this).data("tab");

        // Remove active from all
        $(".tab").removeClass("active");
        $(".tab-content").removeClass("active");

        // Add active to clicked tab + content
        $(this).addClass("active");
        $("#" + tabId).addClass("active");
    });

    // =========================
    // ADD DISCREPANCY BUTTON -> LOAD FORM VIA AJAX
    // =========================
    $("#addDiscrepanciesBtn").on("click", function(e) {
        e.preventDefault();
        $("#modalBody").html('<div class="text-center p-3">Loading...</div>');

        // Show bootstrap modal 
        
        $("#addDiscrepancyModal").modal("show");
$("#discrepanciesModal").modal("hide");
        $.ajax({
            url: "<?php echo site_url('discrepancies/create_form'); ?>",
            type: "GET",
            success: function(html) {
                $("#modalBody").html(html);
            },
            error: function() {
                $("#modalBody").html('<div class="alert alert-danger">Failed to load form.</div>');
            }
        });
    });

    // =========================
    // CANCEL BUTTON (close modal)
    // =========================
    $(document).on("click", "#cancelBtn", function() {
        $("#addDiscrepancyModal").modal("hide");
    });
});



    </script>
    <style>
    
      
        
        .header h2 {
            font-size: 18px;
            font-weight: normal;
            opacity: 0.9;
        }
        
        .aircraft-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-size: 12px;
            color: #666;
            margin-bottom: 5px;
        }
        
        .info-value {
            font-size: 18px;
            font-weight: bold;
            color: #1a2a6c;
        }
        
        .maintenance-hold {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            padding: 15px;
            margin: 0 20px;
            font-weight: bold;
        }
        
        .tabs {
            display: flex;
            border-bottom: 1px solid #e0e0e0;
            margin: 0 20px;
        }
        
        .tab {
            padding: 12px 20px;
            cursor: pointer;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }
        
        .tab.active {
            border-bottom: 3px solid #1a2a6c;
            color: #1a2a6c;
            font-weight: bold;
        }
        
        .tab-content {
            padding: 20px;
            display: none;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .discrepancies-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        .discrepancies-table th {
            background: #f8f9fa;
            padding: 12px 15px;
            text-align: left;
            border-bottom: 2px solid #e0e0e0;
            font-weight: 600;
            color: #555;
        }
        
        .discrepancies-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .status-open {
            color: #dc3545;
            font-weight: bold;
        }
        
        .status-closed {
            color: #28a745;
            font-weight: bold;
        }
        
        .add-discrepancy-btn {
            background: #1a2a6c;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            margin-top: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .add-discrepancy-btn:hover {
            background: #0d1a4a;
        }
        
        
        .modal h2 {
            color: #1a2a6c;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        
        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 20px;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: #1a2a6c;
            color: white;
        }
        
        .btn-primary:hover {
            background: #0d1a4a;
        }
        
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-secondary:hover {
            background: #d0d0d0;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .footer-links {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 30px;
        }
        
        .footer-link {
            padding: 10px 15px;
            background: #f8f9fa;
            border-radius: 4px;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .footer-link:hover {
            background: #e9ecef;
        }
    </style>