<style>
	.planfooter {
		bottom: 0;
		width: 100%;
		padding-top: 20px;
	}
	.pfooter1{
		margin-bottom: -20px;
	}

	.pfooter2{
		position: absolute; 
	}
	.info
	{
		font-size:12px;
	}
</style>
  <style>
  .card-body{
	  background:#fff;
  }
   .tick-list,.card-body p{
	   
	   padding:10px;
   }
    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .card:hover {
      transform: translateY(-10px);
      box-shadow: 0 12px 30px rgba(0, 0, 0, 0.2);
    }
    .card-header {
      font-size: 1.8rem;
      font-weight: bold;
      text-align: center;
      background-color: #007bff;
      color: #fff;
      border-top-left-radius: 12px;
      border-top-right-radius: 12px;
	  padding:10px;
    }
    .price {
      font-size: 2rem;
      font-weight: bold;
      color: #007bff;
      text-align: center;
    }
    .btn-custom {
      display: block;
      margin: 0 auto 1rem auto;
      background: linear-gradient(135deg, #ff7f50, #ff4500);
      color: #fff;
      border: none;
      border-radius: 25px;
      font-size: 1rem;
      font-weight: bold;
      padding: 10px 25px;
      text-transform: uppercase;
      transition: all 0.3s ease;
      box-shadow: 0px 4px 10px rgba(255, 69, 0, 0.4);
    }
    .btn-custom:hover,.btn-custom:active,.btn-custom:focus,.btn:not(:disabled):not(.disabled), .all-wrapper .fc-button:not(:disabled):not(.disabled) {
      background: linear-gradient(135deg, #ff4500, #c61c00) !important;
      transform: scale(1.1);
      box-shadow: 0px 6px 14px rgba(255, 69, 0, 0.6);
    }
    .tick-list {
      list-style: none;
     
      margin-top: 1rem;
    }
    .tick-list li {
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      font-size: 0.95rem;
      color: #555;
    }
    .tick-list li::before {
      content: "✔";
      color: #28a745;
      margin-right: 0.5rem;
      font-weight: bold;
    }
    .subheading {
      font-weight: bold;
      margin-top: 1.5rem;
      margin-bottom: 0.5rem;
      font-size: 1rem;
	  padding:0 10px;
      color: #333;
    }
    .container h1 {
      font-weight: bold;
      margin-bottom: 2rem;
      color: #007bff;
    }
    @media (max-width: 768px) {
      .price {
        font-size: 1.5rem;
      }
      .btn-custom {
        font-size: 0.9rem;
      }
    }
  </style>
  <div class="container py-5">
    <h1 class="text-center">Choose Your Plan</h1>
    <div class="row g-4">
      <!-- eSMS Plan -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">eSMS<p class="info">standalone electronic Safety Management System
</p></div>
          <div class="card-body">
            <p class="price">$30 <small>/ month</small></p>
            <button class="btn btn-custom" onclick="window.open('https://part135sms.com/register/', '_blank')">Sign Up</button>
            <p>Simplifies the complex task of managing your Safety Management Program:</p>
            <ul class="tick-list">
              <li>Risk control management</li>
              <li>Remote user reporting through part135sms.com</li>
              <li>Track and report safety improvements</li>
              <li>Hazard reporting and workflows for analysis</li>
              <li>Automated corrective action and follow-up</li>
              <li>Vendor auditing for compliance (Part 135)</li>
              <li>Reports for monitoring trend and performance</li>
              <li>SMS manual template or FAA custom manual service (additional fee)</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- eSMS + mFD Plan -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">eSMS + mFD<p class="info">add Flight Scheduling, Electronic Records and EFB</p></div>
          <div class="card-body">
            <p class="price">$60 <small>/ month</small></p>
            <button class="btn btn-custom"  onclick="window.open('<?php echo base_url() ?>Home/SignUp','_self')">Sign Up</button>
            <p>myFLIGHTDATA (mFD) simplifies day-to-day tasks for flight operations management activities:</p>
            <div class="subheading">Legal Pilots</div>
            <ul class="tick-list">
              <li>Currency</li>
              <li>Qualifications</li>
              <li>Training</li>
              <li>Flight and duty time monitoring</li>
            </ul>
            <div class="subheading">Legal Aircraft</div>
            <ul class="tick-list">
              <li>Maintenance tracking</li>
              <li>Maintenance reporting and due list</li>
              <li>Automatic checks for legality during scheduling</li>
            </ul>
            <div class="subheading">Electronic Flight Bag</div>
            <ul class="tick-list">
              <li>Use Part 135 preset folders, or make your own custom folders for your manuals</li>
              <li>Automatically distribute manual after revisions are uploaded</li>
            </ul>
            <div class="subheading">Scheduling</div>
            <ul class="tick-list">
              <li>Schedule Analyzer (pilot legal check at time of scheduling)</li>
              <li>PIC Acceptance</li>
              <li>Passenger notification</li>
              <li>Aircraft legal check</li>
              <li>Pilot legal check</li>
            </ul>
            <div class="subheading">Customers</div>
            <ul class="tick-list">
              <li>Simplify scheduling tasks</li>
              <li>Store customer preference information</li>
            </ul>
            <div class="subheading">Reporting</div>
            <ul class="tick-list">
              <li>Flight time projection</li>
              <li>Reports for Part 135 compliance; currency, training, qualification</li>
              <li>Aircraft maintenance due lists</li>
            </ul>
          </div>
        </div>
      </div>
      <!-- eSMS + eCASS Plan -->
      <div class="col-md-4">
        <div class="card">
          <div class="card-header">mFD + eSMS + eCASS <p class="info">add electronic Continuous Analysis and Surveillance System</p></div>
          <div class="card-body">
            <p class="price">$75 <small>/ month</small></p>
            <button class="btn btn-custom"onclick="window.open('<?php echo base_url() ?>Home/SignUp?price=1','_self')">Sign Up</button>
            <p>Add Electronic Continuous Analysis and Surveillance System:</p>
            <ul class="tick-list">
              <li>Simplify compliance with your CASS program</li>
              <li>Monitor maintenance program effectiveness</li>
              <li>Risk control management</li>
              <li>Electronic safety auditing</li>
              <li>FAA compliance assistance for Part 135 (10 or more)</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
<br />
<br />
<h5>
Subscriptions are based on every 3 aircraft, with an additional subscription fee required for each group of 3. An annual commitment is necessary for FAA Electronic Flight Bag approvals.
</h5>
<h6>
	For Custom Plans and Fleet operator pricing <a href='<?php echo base_url() ?>Home/ContactUs'>Contact Us</a> or call 561-373-5962.
</h6>
<div class="col-md-12">
<? include("footer.php"); ?>
</div>
<p>&nbsp;</p>
