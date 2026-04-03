<?php
    $fname=$lname=$expires=$cnum=$add1=$add2=$city=$state=$zip=$phone="";
    if($ClientOrder != null)
    {
        $fname = $ClientOrder->firstname; 
        $lname = $ClientOrder->lastname; 
        $expires = $ClientOrder->expirationdate; 
        $add1 = $ClientOrder->address1; 
        $add2 = $ClientOrder->address2; 
        $city = $ClientOrder->city; 
        $state = $ClientOrder->state; 
        $zip = $ClientOrder->zip; 
        $phone = $ClientOrder->phone; 
        $cnum = $newcardnumber;
    }
?>
<style>
	.pay
	{
	text-align: center;
    font-size: 20px;
	}
	.btnpay{
	 font-size: 22px;
	
	}
	</style>

<h4 class="pay">Account payment due. <span class="btn btn-primary btn-rounded btnpay" onclick="PayYear2()">Update</span> or <a href="<?=site_url();?>MyAccount/myaccounthome">Log in</a> and pay later.
</h4>
<br />
<br />
<div class="pricing-plans row no-gutters">
	<div class="pricing-plan col-sm-4">
		<div class="plan-head">
			<div class="plan-image">
			</div>
			<div class="plan-name">
			ACCOUNTS
			</div>
		</div>
		<div class="plan-body">
		
			<!--<div class="plan-btn-w">
				<span class="btn btn-primary btn-rounded" onclick="PayMonth()">Pay Now</span>
			</div>--->
		</div>
		<div class="plan-description">
			<h6>
				
			</h6>
			<p>
			FAR 135 flight and duty time compliance. Monitor qualifications, training, and currencies.
			</p>
			<h6>
				
			</h6>
			<ul>
				<li>
					Monitor pilot regulatory limits for flight and duty time limitations
				</li>
				<li>
					Download, save, print required reports

				</li>
				<li>
				Operator account + unlimited pilot (logbook) accounts
				</li>
				<li>
				Electronic flight log entry to operator account

				</li>
				<li>
					Monitor pilot currency, qualifications, and training for Part 135 or custom limits
				</li>
				
				<li>
					Flight and duty time limits monitoring and reports
				</li>
				<li>
					Electronic logbook (separate account from the operator account) for each pilot
				</li>
				<li>
					Monitor aircraft maintenance and inspections
				</li>
				<li>
					Complete your Part 135 reporting requirements with FAR compliant reports
				</li>

			</ul>
		</div>
	</div>
	<div class="pricing-plan col-sm-4 highlight">
		<div class="plan-head">
			<div class="plan-image">
			</div>
			<div class="plan-name">
				SCHEDULING
			</div>
		</div>
		<div class="plan-body">
		
			<!--<div class="plan-btn-w">
				<span class="btn btn-primary btn-rounded" onclick="PayYear()">Pay Now</span>
			</div>--->
		</div>
		<div class="plan-description">
			<h6>
				
			</h6>
			<p>
			Aircraft and pilot scheduling as well as aircraft maintenance.	</p>
			<h6>
				
			</h6>
				
			<ul>
				<li>
				
				Set up and monitor unlimited checks (flight time limits/rest periods etc.) for each pilot; all checked when scheduled




				
				</li>
				<li>
			Trip legality checks for pilots

				</li>
				<li>
				Aircraft legal check when scheduling trips
				</li>
				
				<li>
					Operator to pilot communications tool
				</li>
				<li>Pilot and Passenger communications tool</li>
			</ul>
		</div>
	</div>
	<div class="pricing-plan col-sm-4">
			<div class="plan-head">
			<div class="plan-image">
			</div>
			<div class="plan-name">
			EFB
			</div>
		</div>
		<div class="plan-body">
			
			<!---
			<div class="plan-btn-w">
				<span class="btn btn-primary btn-rounded" onclick="PayYear2()">Pay Now</span>
			</div>
			---->		
		</div>
		
	
		<div class="plan-description">
			
			<ul>
				<li>
					Part 135 Electronic Flight Bag certification and FAA approval
				</li>
				
				<li>Manual storage and distribution tool for GOM, TM, Operations Specifications and air carrier required operating documents</li>
				<li>
Set up, share, and organize your manual system with Apple iPad user access 24/7 
</li>
			</ul>
		</div>
	</div>
<p></p>
	<h5><br><br>
	Subscriptions based on per month per aircraft, annual commitment required for Electronic Flight Bag FAA approvals. </h5>
</div>


<script src="https://js.stripe.com/v3/"></script>
<script>
	var stripe = Stripe('<?php echo $PKey ?>');
	var token1='<?php echo $Token1 ?>';
	var token2='<?php echo $Token1 ?>';
	var token3='<?php echo $Token3 ?>';

	function PayMonth() {
		stripe.redirectToCheckout({
			// Make the id field from the Checkout Session creation API response
			// available to this file, so you can provide it as parameter here
			// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
			sessionId: ''
		}).then(function (result) {
			swal(result);
		});
	}

	function PayYear() {
		stripe.redirectToCheckout({
			// Make the id field from the Checkout Session creation API response
			// available to this file, so you can provide it as parameter here
			// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
			sessionId: '<?php echo $Token2 ?>'
		}).then(function (result) {
			swal(result);
		});
	}
	
	function PayYear2() {
		stripe.redirectToCheckout({
			// Make the id field from the Checkout Session creation API response
			// available to this file, so you can provide it as parameter here
			// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
			sessionId: '<?php echo $Token3 ?>'
		}).then(function (result) {
			swal(result);
		});
	}
</script>