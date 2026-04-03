<?php 

$year = '2025';

?>
<!DOCTYPE html>
<html>
<head>
    <title>myFLIGHTDATA | Register Account</title>
    <meta charset="utf-8">
	
		  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <meta name="keywords" content="part 135 software, duty time, aviation software, aviation scheduling, part 135 management, electronic pilot and aircraft records, flight and duty time, flight tracking, aviation software, aircraft maintenance monitoring, aircraft maintenance tracking, Part 135 records, flight and duty time, flight time limits, duty limits, pilot qualifications, part 135 recordkeeping, air charter software" />
	
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="favicon.png" rel="shortcut icon">
    <link href="apple-touch-icon.png" rel="apple-touch-icon">

    <link href="https://fonts.googleapis.com/css?family=Rubik:300,400,500" rel="stylesheet" type="text/css">
    <link href="<?php echo base_url(); ?>assets/bower_components/select2/dist/css/select2.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/fullcalendar/dist/fullcalendar.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/perfect-scrollbar/css/perfect-scrollbar.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/slick-carousel/slick/slick.css" rel="stylesheet" />
   <!--- <link href="<?php echo base_url(); ?>assets/css/main.css?version=4.4.0" rel="stylesheet" />--->
   <link href="<?php echo base_url(); ?>assets/css/home/home.css?version=4.4.0" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/Loader/Loader.css" rel="stylesheet" />
    
    
    <script src="<?php echo base_url() ?>assets/js/home/jquery.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>

	    <script src='https://www.google.com/recaptcha/api.js'></script>
		
<style>
.icon {
            position: absolute;
            right: 10px;
            width: 24px;
            height: 24px;
            font-size: 16px;
            font-weight: bold;
            color: white;
            text-align: center;
            line-height: 24px;
            border-radius: 50%;
            display: none; /* Initially hidden */
			top: 35px;
			margin-right: 5px;
        }

        .valid {
            border-color: green;
        }

        .invalid {
            border-color: red;
        }

        .valid-icon {
            background-color: green;
        }

        .invalid-icon {
            background-color: red;
        
		}
		.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: var(--border-radius);
    font-size: 1rem;
    margin-top: 0.5rem;
}



<style>
/* Registration Page Styles */
.auth-wrapper {
    background: #f2f4f8;
}


.auth-header {
    text-align: center;
    color: #0066cc;
    margin-bottom: 5px;
}

.auth-subheader {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.registration-form {
    max-width: 100%;
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.section-title {
    color: #0066cc;
    margin-bottom: 20px;
    font-size: 1.1rem;
}



.form-group {
    margin-bottom: 20px;
    flex: 1 1 100%;
}

.form-group.half {
    flex: 1 1 calc(50% - 10px);
}

.form-group.third {
    flex: 1 1 calc(33.333% - 14px);
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    margin-top: 5px;
}

.form-control:focus {
    outline: none;
    border-color: #0066cc;
    box-shadow: 0 0 0 2px rgba(0, 102, 204, 0.2);
}

select.form-control {
    height: 44px;
}

.plan-options {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
}

.plan-option {
    flex: 1 1 100%;
}

@media (min-width: 768px) {
    .plan-option {
        flex: 1 1 calc(50% - 8px);
    }
}

.plan-option input[type="radio"] {
    display: none;
}

.plan-option label {
    display: block;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.plan-option input[type="radio"]:checked + label {
    border-color: #0066cc;
    background-color: rgba(0, 102, 204, 0.05);
}

.plan-name {
    display: block;
    font-weight: 600;
    color: #0066cc;
    margin-bottom: 5px;
}

.plan-price {
    display: block;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.plan-desc {
    display: block;
    color: #666;
    font-size: 0.9rem;
}



.terms-checkbox {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.terms-checkbox input {
    margin-right: 10px;
}

.captcha-container {
    margin: 20px 0;
    display: flex;
    justify-content: center;
}

.form-actions {
    text-align: center;
    margin-top: 30px;
}

.modern-button {
    display: inline-block;
    background: #0066cc;
    color: white;
    padding: 12px 30px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.2s ease;
}

.modern-button:hover {
    background: #047bf8;
}

.form-links {
    margin-top: 20px;
    color: #666;
    font-size: 0.9rem;
}

.form-links a {
    color: #0066cc;
    text-decoration: none;
}

.form-links a:hover {
    text-decoration: underline;
}

.required {
    color: #e74c3c;
}

.input-with-feedback {
    position: relative;
}

.icon {
    position: absolute;
    right: 10px;
    top: 38px;
    width: 20px;
    height: 20px;
    font-size: 12px;
    font-weight: bold;
    color: white;
    text-align: center;
    line-height: 20px;
    border-radius: 50%;
    display: none;
}

.valid-icon {
    background-color: #2ecc71;
}

.invalid-icon {
    background-color: #e74c3c;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .auth-box-w {
        max-width: 95%;
        padding: 20px;
    }
    
    .form-group.half,
    .form-group.third {
        flex: 1 1 100%;
    }
    
    .plan-option {
        flex: 1 1 100%;
    }
}

@media (max-width: 480px) {
    .auth-header {
        font-size: 1.5rem;
    }
    
    .auth-subheader {
        font-size: 1rem;
    }
}
</style>

<style>
/* Registration Page Styles */
.auth-wrapper {
    background: #f2f4f8;
}

.auth-box-w {
    background: white;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  
    margin: 20px auto;
}

.auth-header {
    text-align: center;
    color: #0066cc;
    margin-bottom: 5px;
}

.auth-subheader {
    text-align: center;
    color: #666;
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.registration-form {
    max-width: 100%;
}

.form-section {
    margin-bottom: 30px;
    padding-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.section-title {
    color: #0066cc;
    margin-bottom: 20px;
    font-size: 1.1rem;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 40px;
    margin-bottom: 15px;
}

.form-group {
    margin-bottom: 20px;
    flex: 1 1 100%;
}

.form-group.half {
    flex: 1 1 calc(50% - 40px);
}

.form-group.third {
    flex: 1 1 calc(33.333% - 14px);
}

.form-control {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 4px;
    font-size: 1rem;
    margin-top: 5px;
}

.form-control:focus {
    outline: none;
    border-color: #0066cc;
    box-shadow: 0 0 0 2px rgba(0, 102, 204, 0.2);
}

select.form-control {
    height: 44px;
}

.plan-options {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 15px;
}

.plan-option {
    flex: 1 1 100%;
}

@media (min-width: 768px) {
    .plan-option {
        flex: 1 1 calc(50% - 8px);
    }
}

.plan-option input[type="radio"] {
    display: none;
}

.plan-option label {
    display: block;
    padding: 20px;
    border: 1px solid #ddd;
    border-radius: 4px;
    cursor: pointer;
    transition: all 0.2s ease;
}

.plan-option input[type="radio"]:checked + label {
    border-color: #0066cc;
    background-color: rgba(0, 102, 204, 0.05);
}

.plan-name {
    display: block;
    font-weight: 600;
    color: #0066cc;
    margin-bottom: 5px;
}

.plan-price {
    display: block;
    font-size: 1.2rem;
    font-weight: 600;
    margin-bottom: 5px;
}

.plan-desc {
    display: block;
    color: #666;
    font-size: 0.9rem;
}

.plan-comparison {
    text-align: center;
    color: #666;
    font-size: 0.9rem;
}

.terms-checkbox {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
}

.terms-checkbox input {
    margin-right: 10px;
}

.captcha-container {
    margin: 20px 0;
    display: flex;
    justify-content: center;
}

.form-actions {
    text-align: center;
    margin-top: 30px;
}

.modern-button {
    display: inline-block;
    background: #0066cc;
    color: white;
    padding: 12px 30px;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    border: none;
    cursor: pointer;
    font-size: 1rem;
    transition: background 0.2s ease;
}

.modern-button:hover {
    background: #047bf8;
}

.form-links {
    margin-top: 20px;
    color: #666;
    font-size: 0.9rem;
}

.form-links a {
    color: #0066cc;
    text-decoration: none;
}

.form-links a:hover {
    text-decoration: underline;
}

.required {
    color: #e74c3c;
}

.input-with-feedback {
    position: relative;
}

.icon {
    position: absolute;
    right: 10px;
    top: 38px;
    width: 20px;
    height: 20px;
    font-size: 12px;
    font-weight: bold;
    color: white;
    text-align: center;
    line-height: 20px;
    border-radius: 50%;
    display: none;
}

.valid-icon {
    background-color: #2ecc71;
}

.invalid-icon {
    background-color: #e74c3c;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .auth-box-w {
        max-width: 95%;
        padding: 20px;
    }
    
    .form-group.half,
    .form-group.third {
        flex: 1 1 100%;
    }
    
    .plan-option {
        flex: 1 1 100%;
    }
}

@media (max-width: 480px) {
    .auth-header {
        font-size: 1.5rem;
    }
    
    .auth-subheader {
        font-size: 1rem;
    }
}

<style>
.plan-container {
    font-family: 'Segoe UI', Roboto, sans-serif;
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
}

.plan-row {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.plan-option {
    position: relative;
    flex: 1;
    min-width: 0;
}

.plan-option input[type="radio"] {
    position: absolute;
    opacity: 0;
}

.plan-option label {
    display: block;
    height: 100%;
    padding: 25px;
    border: 2px solid #e0e0e0;
    border-radius: 12px;
    cursor: pointer;
    transition: all 0.3s;
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.plan-option input[type="radio"]:checked + label {
    border-color: #3f51b5;
    background-color: #f8f9ff;
    box-shadow: 0 5px 15px rgba(63, 81, 181, 0.1);
    transform: translateY(-2px);
}

.plan-option.featured label {
    border-color: #ffc107;
}

.plan-title {
    display: block;
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
}

.plan-price {
    display: block;
    font-size: 24px;
    font-weight: 700;
    color: #3f51b5;
    margin-bottom: 10px;
}

.plan-features {
    display: block;
    font-size: 15px;
    color: #666;
    line-height: 1.5;
}

.plan-badge {
    position: absolute;
    top: -10px;
    right: 15px;
    background: #ffc107;
    color: #333;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
}

.plan-comparison {
    text-align: center;
    margin-top: 60px;
}

.plan-link {
    color: #3f51b5;
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
    font-size: 15px;
}

.plan-link:hover {
    color: #283593;
    text-decoration: underline;
}

.plan-link i {
    margin-right: 8px;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .plan-row {
        flex-direction: column;
    }
    
    .plan-option {
        width: 100%;
    }
}
.form-group.third {
    flex: 1 1 calc(33.333% - 14px);
}
</style>

<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siq05715a11465e357458f31faa136183e40854b167f39535f1d090d5bb6b13b5b9" defer></script>
</head>

<body class="auth-wrapper">
    <div id="loaderwrapper" class="lds-ring" style="display:none"><div></div><div></div><div></div><div></div></div>
	
 <div class="all-wrapper">
        <div class="auth-box-w">
            <div class="auth-header-container">
                <div class="auth-links">
                    <a href="https://www.myflightdata.com/home/plans">SignUp</a> | 
                    <a href="https://www.myflightdata.com/MyAccount/Login">Login</a>
                </div>
                
                <div class="logo-w">
                       <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" style="max-width: 100%;"/></a>
				
				
                </div>
                
                <h1 class="auth-header">
                    myFLIGHTDATA – Create Your Account
                </h1>
            </div>
			<!---
<body class="auth-wrapper">
    <div id="loaderwrapper" class="lds-ring" style="display:none"><div></div><div></div><div></div><div></div></div>
    <div class="all-wrapper menu-side with-pattern">
        <div class="auth-box-w" style="max-width:70%">
            <div class="logo-w" style="padding: 5%;">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" style="max-width: 100%;"/></a>
            </div>
            <h4 class="auth-header">
                Sign Up
            </h4>--->
			            <div class="content-container">
            <form action="<?php echo base_url(); ?>Home/Register" method="POST" role="form" id="frmRegister">
                
                
           <!---
            <div class="row">
                <div class="col-md-12" style="display:none;">
                    <div class="form-group">
                        <input type="radio" name="rdPlanType" value="Simple" checked /> Simple - Electronic Flight Records with Flight and Duty ($30/mo/aircraft)
                    </div>
                </div>
                
               <!--- <div class="col-md-12" >
                    <div class="form-group">
                        <input type="radio" name="rdPlanType" value="Basic"<?  ///if(isset($_GET['price']))echo "Checked";?> /> mFD + eSMS + eCASS ($75/mo)
                    </div>
                </div> --->
                <!--
                <div class="col-md-12">
                    <div class="form-group">
                        <input type="radio" name="rdPlanType" value="Full" <? // if(!(isset($_GET['price'])))echo "Checked";?>   /> eSMS + mFD ($60/mo)
						<br>
						 <p class="">
                Check out the plan features <a href='<?php //echo base_url() ?>Home/Plans'>here</a> 
            </p>
			 </div>
                </div>

            </div>---->
			<div class="form-section">
			<h5 class="section-title">Select Your Plan</h5>
			<div class="plan-container">
    <div class="plan-row">
	  <div class="plan-option featured">
            <input type="radio" name="rdPlanType" id="planFull" value="Full" checked>
            <label for="planFull">
                <span class="plan-title">mFD + eSMS</span>
                <span class="plan-price">$85 / month</span>
                <span class="plan-features">
				myFLIGHTDATA (mFD) Flight Operations Software with integrated aviation Safety Management System (eSMS) for smarter aviation safety, compliance, and operational efficiency.
				</span>
                <span class="plan-badge">Most Popular</span>
            </label>
        </div>
        <div class="plan-option">
            <input type="radio" name="rdPlanType" id="planBasic" value="advance">
            <label for="planBasic">
                <span class="plan-title">mFD + eSMS + eCASS</span>
                <span class="plan-price">$125 / month</span>
                <span class="plan-features">
				
Flight Operations Software with integrated aviation Safety Management System (eSMS) and Continuing Analysis and Surveillance System (eCASS) for complete compliance and safety.

				</span>
            </label>
        </div>
        
      
    </div>
    
    <div class="plan-comparison">
        <a href="https://www.myflightdata.com/Home/Plans" class="plan-link">
            <i class="fas fa-chart-bar"></i> Compare all plan features
        </a>
    </div>
	  <div class="form-group">
            <label>Number of Aircraft</label>
            <input required class="form-control" type="number" name="aircraftCount" id="aircraftCount" min="1" value="1">
            <small class="form-text text-muted">Tier: Up to 3, 4–9, 10+ (Call for pricing)</small>
        </div>
</div>
</div>

                   
			     
             
           
            <div class="row" style="display:none;">
              
				
				<div class="col-md-4">
                    <div class="form-group">
                        <input type="radio" name="rdPaymentType" value="y" checked /> Yearly (discounted)
                    </div>
                </div>
				
				  <div class="col-md-4">
                    <div class="form-group">
                        <input type="radio" name="rdPaymentType" value="m"  /> Monthly
                    </div>
                </div>
				<div class="col-md-4">
                    <div class="form-group">
                        <input type="checkbox" name="trial" value="1"  /> 30 Days Trial
                    </div>
                </div>
				
				</div>
              
			  <div class="form-section">
			    
              <h5 class="section-title">Account Information</h5>
                <legend style="display:none;"><span>Account Type</span></legend>
				
                
                <div class="row" style="display:none;">
                    <div class="col-md-12">
                        <div class="form-group">
                            <input type="radio" name="rdType" value="1" checked /> OPERATOR ACCOUNT - For Part 135 and 91K Businesses ($150/mo)
                        </div>

                    </div>
                    <div class="col-md-12">

                        <div class="form-group">
                             <input type="radio" name="rdType" value="2" /> PILOT ACCOUNT - For the Pilots of an Operator Account (free with Operator Account)
                        </div>
                    </div>
                    <div class="col-md-12">

                        <div class="form-group">
                             <input type="radio" name="rdType" value="4" /> MAINTENANCE USER- Maintence Of Operator Aircraft ($10/month)
                        </div>
                    </div>
                    <div class="col-md-12">

                        <div class="form-group">
                             <input type="radio" name="rdType" value="5" /> FAA USER- FAA Of Operator Account (free with Operator Account)
                        </div>
                    </div>
					
					
                </div>

                <div class="row" id="dvOperator">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Operator or Management Company <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txCompany" name="txCompany"  />
                        </div>

                    </div>
                    <div class="col-md-6" style="display: none">

                        <div class="form-group">
                            
                            <label for=""> Your TimeZone <span class="text-danger" style="display:none;">*</span> </label>
                            <?php echo $TimeZones ?>
                        </div>
                    </div>
                </div>
                <div class="row" id="dvPilot" style="display: none">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Operator ID <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txPOpCode" name="txPOpCode"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Pilot Code <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txPPcode" name="txPPcode"  />
                        </div>
                    </div>
                </div>
                <div class="row" id="dvMaint" style="display: none">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Operator ID <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txMOpCode" name="txMOpCode"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Maintenance Code <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txMaintCode" name="txMaintCode"  />
                        </div>
                    </div>
                </div>
                <div class="row" id="dvFAA" style="display: none">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Operator ID <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txFOpCode" name="txFOpCode"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> FAA Code <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txFAACode" name="txFAACode"  />
                        </div>
                    </div>
                </div>
              
                <div class="form-row">
                    <div class="form-group half">
                        
                            <label for=""> First Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txFName" name="txFName"  />
                       
                    </div>
                   
                        <div class="form-group half">
                            
                            <label for=""> Last Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txLName" name="txLName"  />
                       
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Email <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txEmail" name="txEmail"  />
                        </div>

                    </div>
					  
                </div>
                </div>
				
			  <div class="form-section">
			    
              <h5 class="section-title">Contact Information</h5>
				
				  <div class="form-row">
                    
                        <div class="form-group half">
                            
                            <label for=""> Address 1 <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txAdd1" name="txAdd1"  />
                        </div>
                    
                
				        <div class="form-group half">
                            <label for=""> Address 2 </label>
                            <input type="text" class="form-control" id="txAdd2" name="txAdd2"  />
                        </div>

                    </div>

                <div class="form-row">
                   
				    <div class="form-group half">
                            
                            <label for=""> City <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txCity" name="txCity"  />
                        </div>
                        <div class="form-group half">
                            <label for=""> State <span class="text-danger" style="display:none;">*</span> </label>
                            <?php echo $States ?>
                        </div>

                    
                </div>
                <div class="form-row">
                     <div class="form-group half">
                            <label for=""> Phone <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txPhone" name="txPhone"  />
                        </div>


                        <div class="form-group half">
                            
                            <label for=""> Mobile </label>
                            <input type="text" class="form-control" id="txCell" name="txCell"  />
                        </div>
                    </div>
					
                    
                <div class="form-row">
				 <div class="form-group half">

                       
                            
                            <label for=""> Zip Code </label>
                            <input type="text" class="form-control" id="txZip" name="txZip"  />
                      
                    </div>
					
                    <div class="form-group half">
                      
                            <label for=""> Fax </label>
                            <input type="text" class="form-control" id="txFax" name="txFax"  />
                        

                    </div>
                </div>
                    </div>
				<div class="form-section">
				<h5 class="section-title">Login Credentials</h5>
                <div class="form-row" style="position:relative;">
                   
                        <div class="form-group ">
                            <label for=""> Username <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txUname" name="txUname"  />
								 <span id="tick" class="icon valid-icon">✔</span>
        <span id="cross" class="icon invalid-icon">✖</span>
                        </div>
                        </div>
<div class="form-row">
                 
                        <div class="form-group half">
                            
                            <label for=""> Password <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="password" class="form-control" id="txPass" name="txPass"  />
                        </div>
                
                        <div class="form-group  half">
                            <label for=""> Confirm Password <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="password" class="form-control" id="txCPass" name="txCPass"  />
                        </div>

                    </div>
                    <div class="col-md-6" style="display: none">

                        <div class="form-group">
                            
                            <label for=""> Security Question <span class="text-danger" style="display:none;">*</span> </label>
                            <select id="drpQuestion" name="drpQuestion" class="form-control">
                                <option value="Your mother's maiden name">Your mother's maiden name</option>
                                <option value="City where you were born">City where you were born</option>
                                <option value="Brand of first car">Brand of first car</option>
                                <option value="Name of first pet">Name of first pet</option>
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6"  style="display: none">
                        <div class="form-group">
                            <label for=""> Secret Answer <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txAnswer" name="txAnswer"  />
                        </div>

                    </div>
                    </div>
                  
					
					           
				
                
                                                   
<div class="row"> <div class="col-md-12"><p></p><p></p>
                    <p style="font-weight:bold;"> I acknowledge that I have read, understand and agree to the bound by the following</p> </div>
<br><p></p><p></p>

                    <div class="col-md-12">
                        <div class="form-group">
                         
                            <input type="checkbox" id="chk_qual_audit" name="chk_qual_audit" required> <a href="<?php echo base_url() ?>assets/01-Regulatory%20Downloads/myFLIGHTDATA%20-%20Terms%20of%20Use%20and%20Disclaimer.pdf"
                                                    target="_blank">Terms of Use Policy</a>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                          
                            <input type="checkbox" id="chk_proof_drug" name="chk_proof_drug" required>  <a href="<?php echo base_url() ?>assets/User Responsibility for Data Preservation Policy.pdf"
                                                    target="_blank">User responsibility for Data Preservation</a>
                        </div>
                    
                </div>
					 
                
				
                  <div class="col-md-12"  style="">
                        <div class="form-group">
                           <!--- <div class="g-recaptcha" data-sitekey="6LfQxrUUAAAAAJlirzwFMmheMus2mGl3Fc7yGJyk"></div>--->
                            <div class="g-recaptcha" data-sitekey="6LcptvwdAAAAABotAJNNOMiARX64quU-N41Js082"></div>
          
             
                        </div>

                    </div>   
                    </div>   
                     
                <div style="padding-top: 20px">  
                      <input type="button"  id="btnsubmit" value="I Accept. Create My Account" class="btn btn-outline-info modern-button" style="display: block; margin: 0 auto;">
					
                </div>
                <div style="padding-top: 20px; display:none; ">
                    <a href="<?php echo base_url() ?>Home">more info</a> &nbsp;&nbsp; | &nbsp;&nbsp; 
                    <a href="<?php echo base_url() ?>Home/ContactUs">contact us</a>
                </div>
            </form>
			</div>
        
<!------>
      <nav class="footer-nav">
                <a href="https://www.myflightdata.com/Home/">Home</a>
                <a href="https://www.myflightdata.com/Home/Electronicflightbag">Electronic Flight Bag</a>
                <a href="https://www.myflightdata.com/Home/Flightoperations">Flight Operations Software</a>
                <a href="https://www.myflightdata.com/Home/plans">Plans</a>
                <a  href="https://www.myflightdata.com/Home/ContactUs">Contact us</a>
            </nav>
        </div>
    </div>
	
<style>
	body:before {
	    background: #f2f4f8 !important;
	}
	</style>
  <script>
        const input = document.getElementById("txUname");
        const tick = document.getElementById("tick");
        const cross = document.getElementById("cross");

        input.addEventListener("input", function() {
            let username = input.value.trim();
 
            if (username.length === 0) {
                tick.style.display = "none";
                cross.style.display = "none";
                input.classList.remove("valid", "invalid");
                return;
            }

            // AJAX call to check username existence
            let xhr = new XMLHttpRequest();
            xhr.open("POST", "<?= base_url('MyAccount/check_username'); ?>", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

            xhr.onreadystatechange = function() {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    let response = JSON.parse(xhr.responseText);
                    if (response.exists) {
                        input.classList.add("invalid");
                        input.classList.remove("valid");
                        tick.style.display = "none";
                        cross.style.display = "inline";
                    } else {
                        input.classList.add("valid");
                        input.classList.remove("invalid");
                        tick.style.display = "inline";
                        cross.style.display = "none";
                    }
                }
            };

            xhr.send("username=" + encodeURIComponent(username));
        });
    </script>
	
	<script src="https://js.stripe.com/v3/"></script>
<script>
    
	function PayMonth() {
		stripe.redirectToCheckout({
			// Make the id field from the Checkout Session creation API response
			// available to this file, so you can provide it as parameter here
			// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
			sessionId: '<?php  //echo $Token1 ?>'
		}).then(function (result) {
			swal(result);
		});
	}
		
	function checkForm1()
	{
	
	$.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Home/DoSignUpStripe',
         //   data: frmData,
            data: {},
            success: function (response) {
			var resp=$.parseJSON(response);  
			console.log(resp);
			
                $("#loaderwrapper").hide();
                if(resp.response.status === 'Success')
                {
    
	var stripe = Stripe(resp.response.pkey);
	
stripe.redirectToCheckout({
			// Make the id field from the Checkout Session creation API response
			// available to this file, so you can provide it as parameter here
			// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
			sessionId: resp.response.token,
			
		}).then(function (result) {
			swal(result);
		});

		
	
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
    $(document).ready(function () {

	
   // function checkForm()
    
	$('#btnsubmit').click(function(e) {
	   e.preventDefault();
	//   alert('d');
        if(!validateType())
        {
            return false; 
        }
        
        if(!validateInput())
        {
            return false; 
        }
        var raw = $('#frmRegister').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
		
		 frmData.recaptcha = $('#g-recaptcha-response').val();
    //    console.log(frmData);
    //    return; 
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Home/DoSignUp',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
				var resp=$.parseJSON(response);  
			
	
                if(resp.response.status === 'Success')
                {
					var stripe = Stripe(resp.response.pkey);

					stripe.redirectToCheckout({
					// Make the id field from the Checkout Session creation API response
					// available to this file, so you can provide it as parameter here
					// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
					sessionId: resp.response.token,

					}).then(function (result) {
					swal(result);
					});



                   // alert("Your account was created successfully!\n\n Please login to activate your account.");
                    //window.location.href = "<?php echo base_url() ?>MyAccount/Login";
                }
                else
                {
                    swal(resp.response.msg);
                }

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
        
    });
    
	
	$('input[name=rdType]').change(function() {
            var selected = $("input:radio[name='rdType']:checked").val();
            $('#dvOperator').hide();
            $('#dvPilot').hide();
            $('#dvMaint').hide();
            $('#dvFAA').hide();
            switch(selected)
            {
                case '1':
                    $('#dvOperator').show();
                    break; 
                case '2': 
                    $('#dvPilot').show();
                    break; 
                case '4': 
                    $('#dvMaint').show();
                    break; 
                case '5':
                    $('#dvFAA').show();
                    break;   
            }
        });
    });

    function validateType()
    {
        var selected = $("input:radio[name='rdType']:checked").val();
        
        if(selected == '2' && (  $('#txPOpCode').val() == '' ||  $('#txPPcode').val() == ''  ) )  
        {
            swal('Operator ID and Pilot Code is Required');
            return false; 
        }
        if($('#g-recaptcha-response').val() == '' )
        {
            swal('Please complete the captcha form');
            return; 
        }
        if(selected == '4' && (  $('#txMOpCode').val() == '' ||  $('#txMaintCode').val() == ''  ) )  
        {
            swal('Operator ID and Maintenance Code is required');
            return false; 
        }
        
        if(selected == '5' && (  $('#txFOpCode').val() == '' ||  $('#txFAACode').val() == ''  ) )  
        {
            swal('Operator ID and FAA Code is required');
            return false; 
        }
        return true; 
    }
    
    function validateInput()
    {
        if( $('#txFName').val() == '' )
        {
            swal('First Name is required');
            return false; 
        }
		
        if( $('#txLName').val() == '' )
        {
            swal('Last Name is required');
            return false; 
        }
        if( $('#txEmail').val() == '' )
        {
            swal('Email is required');
            return false; 
        }
        if( $('#txAdd1').val() == '' )
        {
            swal('Address 1 field is required');
            return false; 
        }
        if( $('#txCity').val() == '' )
        {
            swal('City Field is required');
            return false; 
        }
        if( $('#txZip').val() == '' )
        {
            swal('Zip code is required');
            return false; 
        }
        if( $('#txPhone').val() == '' )
        {
            swal('Phone is required');
            return false; 
        }
        if( $('#txUname').val() == '' )
        {
            swal('Username field is required');
            return false; 
        }
        if( $('#txPass').val() == '' || $('#txPass').val() != $('#txCPass').val() )
        {
            swal('Please check the password fields');
            return false; 
        }
		
		if (!$('#chk_qual_audit').is(':checked')) {
		swal("Please agree to the Terms of Use Policy.");
		return false; 
		}
		if (!$('#chk_proof_drug').is(':checked')) {
		swal("Please agree to the User responsibility for Data Preservation.");
		return false; 
		}
        // if( $('#txAnswer').val() == '' )
        // {
        //     swal('Please Answer your security question');
        //     return false; 
        // }
        
        return true; 
        
    }
</script>
<script>
    // Optional UI feedback: warn if 10+ selected
    $(function(){
        $('#aircraftCount').on('input change', function(){
            var v = parseInt($(this).val()) || 0;
            if (v >= 10) {
                swal('For 10+ aircraft please contact us for pricing.');
            }
        });
    });
</script>
</body>
</html>