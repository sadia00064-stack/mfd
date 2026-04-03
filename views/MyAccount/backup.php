<style> 

    .table tfoot th, .table thead th {
 
    max-width: 5px;
}


</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <div class="element-actions" id="dvAction">
        <!--<button class="btn btn-primary btn-sm" onclick="exportrecord()"><i class="os-icon os-icon-ui-22"></i><span>Export to excel</span></button>-->
    </div>
     <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>

    
    <div class="element-box" style="padding: 1.5rem 0.7rem;">        
        
         <div class="section" id="dvPilotHour">
            <!--<div class="sHeader2">Operator History and Pilot Logbooks</div>-->
                
            <div class="">
            
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group row" >

                            <label class="col-md-4">From</label>
                            <div class="col-md-8">
                               <input type="text" class="form-control dtpicker" id="from" placeholder="Choose a date">
                            </div>
                        </div>
                    </div>
					     <div class="col-md-5">
                        <div class="form-group row" style="padding-left:10px">

                            <label class="col-md-4">To</label>
                            <div class="col-md-8">
                               <input type="text" class="form-control dtpicker" id="to" placeholder="Choose a date">
                            </div>
                        </div>
                    </div>
					   <div class="col-md-5">
				<div class="form-group "> 
                            <label class="checklist-label">    Select </label>
                            <input type="checkbox" id="chk_c1" name="chk_f" checked> Flights &nbsp;&nbsp;
                            <input type="checkbox" id="chk_c2" name="chk_c" checked=""> Customers &nbsp;&nbsp;
                            <input type="checkbox" id="chk_c3" name="chk_d" checked=""> Duty Times
                        </div>
                        </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary" onclick="downloadBkup()">Download</button>
                    </div>
                    <div class="col-md-5">
                    </div>
                </div>
             
            </div>
        </div>
        
    </div>
	
	
</div>    

    <script>
	
	 function downloadBkup()
    {
	 var raw = $('#frmMaintenance').serializeArray({ checkboxesAsBools: true });
    
	var flight,customer,dutytimes;
	var from = $('#from').val();
	var to = $('#to').val();

	if (!($('#chk_c1').is(':checked')) && !($('#chk_c2').is(':checked')) && !($('#chk_c3').is(':checked')) ) 
	{
	console.log('Select one of the options');
	return false;
	}
   

        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
		
	if(($('#chk_c1').is(':checked')))
	frmData['flight']=1;

	if(($('#chk_c2').is(':checked')))
	frmData['customer']=1;

	if(($('#chk_c3').is(':checked')))
	frmData['dutytimes']=1;

	frmData['from']= moment(from, "MM/DD/YYYY").format("YYYY/MM/DD");
	frmData['to']=moment(to, "MM/DD/YYYY").format("YYYY/MM/DD");
       
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
			
            url: '<?=site_url();?>MyAccount/prepareBkup',
            data: frmData,
        xhr: function() {
                        var xhr = new XMLHttpRequest();
                        xhr.responseType = 'blob'; // Set response type to 'blob' for file download
                        return xhr;
                    },
                    success: function(data, status, xhr) {
						  $("#loaderwrapper").hide();
                        var blob = data;
                        var link = document.createElement('a');
                        link.href = window.URL.createObjectURL(blob);
                        link.download = 'backup<?=time();?>.zip'; // Name of the file to be downloaded
                        link.click();
                    },
                    error: function() {
                        alert('An error occurred while downloading the file.');
                    }

        });
     
     
	}

        $(function() {
            // Initialize the datepicker
			var currentDate;
     const today = new Date();
     sixMonthsAgo= new Date();

	 currentDate = new Date();
    sixMonthsAgo.setMonth(today.getMonth() - 6);
    currentDate.setMonth(today.getMonth());

    $("#from").datepicker({
        dateFormat: "mm/dd/yy", // Customize the date format
        changeMonth: true,      // Allow month dropdown
        changeYear: true,       // Allow year dropdown
        yearRange: "2021:2035", // Year range
        defaultDate: sixMonthsAgo // Set default date to 6 months ago
    }).datepicker("setDate", sixMonthsAgo); // Also explicitly set the date in the input field
	
	  $("#to").datepicker({
        dateFormat: "mm/dd/yy", // Customize the date format
        changeMonth: true,      // Allow month dropdown
        changeYear: true,       // Allow year dropdown
        yearRange: "2021:2035", // Year range
        defaultDate: currentDate // Set default date to 6 months ago
    }).datepicker("setDate", currentDate); // Also explicitly set the date in the input field
            // Handle form submission
            $("#submitBtn").on("click", function() {
                const selectedDate = $("#datepicker").val();
                if (selectedDate) {
                    alert("You selected: " + selectedDate);
                } else {
                    alert("Please select a date!");
                }
            });
        });
    </script>
	<style>
	
	     /* Modern Datepicker Styling */
        .ui-datepicker {
            background: #fff;
            border: 1px solid #ddd;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            padding: 10px;
        }
        .ui-datepicker-header {
          background: #fff;
            color: #fff;
            padding: 10px;
            border-radius: 8px 8px 0 0;
        }
        .ui-datepicker-title {
            font-size: 16px;
            font-weight: bold;
        }
        .ui-datepicker table {
            width: 100%;
        }
        .ui-datepicker th {
            color: #555;
            font-weight: bold;
        }
        .ui-datepicker td a {
            display: block;
            padding: 8px;
            text-align: center;
            text-decoration: none;
            color: #333;
            background-color: #f9f9f9;
            border-radius: 4px;
            transition: all 0.2s;
        }
        .ui-datepicker td a:hover {
            background-color: #007bff;
            color: #fff;
        }
        .ui-datepicker .ui-datepicker-current-day a {
            background-color: #007bff !important;
            color: #fff !important;
        }
    </style>
