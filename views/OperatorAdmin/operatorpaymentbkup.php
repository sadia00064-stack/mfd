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


<h4>Your payment is due, make a payment below or click <a href="<?php echo base_url() ?>">here</a> to proceed anyway
</h4>
<br />
<br />
<div class="pricing-plans row no-gutters">
	<div class="pricing-plan col-sm-4">
		<div class="plan-head">
			<div class="plan-image">
			</div>
			<div class="plan-name">
				SIMPLE PLAN
			</div>
		</div>
		<div class="plan-body">
			<div class="plan-price-w">
				<div class="price-value">
					$25
				</div>
			</div>
			<div class="plan-btn-w">
				<span class="btn btn-primary btn-rounded" onclick="PayMonth()">Pay Now</span>
			</div>
		</div>
		<div class="plan-description">
			<h6>
				Quick Description
			</h6>
			<p>
			Simple – For those that need help with monitoring regulatory limitations and reporting requirements with flight and duty limitations.  Up to 3 aircraft, annual commitment required. 
			</p>
			<h6>
				Features
			</h6>
			<ul>
				<li>
					Monitor pilot regulatory limits for flight and duty time limitations
				</li>
				<li>
					Download, save, print required reports

				</li>
				<li>
					Operator account + up 10 pilot accounts
				</li>
				<li>
					Electronic flight log entry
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
				Basic Plan
			</div>
		</div>
		<div class="plan-body">
			<div class="plan-price-w">
				<div class="price-value">
					$45
				</div>
			</div>
			<div class="plan-btn-w">
				<span class="btn btn-primary btn-rounded" onclick="PayYear()">Pay Now</span>
			</div>
		</div>
		<div class="plan-description">
			<h6>
				Quick Description
			</h6>
			<p>
			Basic – For those with scheduling and legality monitoring needs when operating multiple aircraft and pilots. Includes all the features of the Simple Plan + adds scheduling, pilot legal, and aircraft legal checks.  Price per month per aircraft, up to 10 total. Annual commitment required. 
			</p>
			<h6>
				Features
			</h6>
			<ul>
				<li>
All the features of the Simple Plan + adds scheduling

				</li>

			</ul>

			<h6>
				SCHEDULING
			</h6>
			<ul>
				<li>
				
				Set up and monitor unlimited checks (flight time limits/rest periods etc.) for each pilot; all checked when scheduled




				
				</li>
				<li>
					Monitor pilot currency, qualifications, and training for Part 135 or custom limits; checked when scheduled

				</li>
				<li>
				Aircraft legal check when scheduling trips
				</li>
				<li>
				Trip legality checks for pilots

				</li>
				<li>
					Pilot and Passenger communications tool
				</li>
			</ul>
		</div>
	</div>
	<div class="pricing-plan col-sm-4">
			<div class="plan-head">
			<div class="plan-image">
			</div>
			<div class="plan-name">
				Full Plan
			</div>
		</div>
		<div class="plan-body">
			<div class="plan-price-w">
				<div class="price-value">
					$60
				</div>
			</div>
			<div class="plan-btn-w">
				<span class="btn btn-primary btn-rounded" onclick="PayYear2()">Pay Now</span>
			</div>
		</div>
		
	
		<div class="plan-description">
			<h6>
				Quick Description
			</h6>
			<p>
				Full – All the features of Simple and Basic Plans + adds EFB. Price is per aircraft per month. 
			</p>
			<h6>
				ELECTRONIC FLIGHT BAG
			</h6>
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

</div>

<script src="https://js.stripe.com/v3/"></script>
<script>
	var stripe = Stripe('<?php echo $PKey ?>');

	function PayMonth() {
		stripe.redirectToCheckout({
			// Make the id field from the Checkout Session creation API response
			// available to this file, so you can provide it as parameter here
			// instead of the {{CHECKOUT_SESSION_ID}} placeholder.
			sessionId: '<?php echo $Token1 ?>'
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