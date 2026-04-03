
<?php 
    $actype = 'Operator'; // 
    if($_SESSION['AccountObject']['username'] == 3)
    {
        $actype = 'Operating Pilot';
    }
    
    $logo = base_url().'assets/images/logo.gif';
    if($_SESSION['AccountObject']['logos'] != null)
    {
         $logo = base_url().'assets/'.(str_replace('~/','',$_SESSION['AccountObject']['logos']));
    }
?>
<style> 
    .full-width{
        width:100%;
    }
    .form-desc{
        border-bottom: 0px;
        padding-bottom: 0.3rem;
        margin-bottom: 0px;
    }
    fieldset{
        margin-top: 0px;
    }
    
    .table tfoot th, .table thead th {
    font-size: 0.53rem;
    text-transform: uppercase;
    border-top: none;
}

    .dvSection{
        border: 1px solid #047bf8;
        padding: 15px;
        padding-top: 20px;
        margin-top: 20px
    }
    #tbTasks_wrapper .row:first-child {
        display: none;
    }
    
    #tbTasks_wrapper{
        padding-left: 0px
    }
    
    .imgLogo{
        height: 96px;
        width:192px;
        border: solid 1px black;
    }

</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <h6 class="element-header">
        Manage Profile
    </h6>
    <div class="element-box">
        <div class="dvSection"  style="display:none;">
            
            <legend><span>Administrative and Setup Tasks </span></legend>   
                
            <div class="table-responsive" style="font-size:0.9rem">
                <table id="tbTasks" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                     <thead class="theader" style="background-color: #1977cc;color: white;">
                         <tr>
                             <th></th>
                             <th>DESCRIPTION</th>
                             <th>STATUS</th>
                         </tr>
                     </thead>
                     <tbody></tbody>
                 </table>
             </div>
        </div>
        
        <div class="dvSection">
            <legend><span>Create Your Company Management Account</span></legend>
            <form id="frmProfile" name="frmProfile" action="" method="post">
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-3"> Username: </label>
                            <label for="" class="col-md-8"> <strong><?php echo $_SESSION['AccountObject']['username'] ?></strong> </label>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-3"> Account Type: </label>
                            <label for="" class="col-md-8"> <strong><?php echo $actype ?></strong> </label>
                        </div>
                    </div>
                </div>
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-3"> Operator ID: </label>
                            <label for="" class="col-md-8"> <strong><?php echo $_SESSION['AccountObject']['custid'] ?></strong> </label>
                        </div>

                    </div>
                    <div class="col-md-6">
                        <div class="form-group row" style="display:none;">
                            <div class="col-md-6">
                                <a href="<?php echo base_url() ?>OperatorAdmin/PayNow">Update Credit Card</a>
                            </div>
                            <div class="col-md-6">
                                <a href="#">View Order</a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Company Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txCName" name="txCName" value="<?php echo $_SESSION['AccountObject']['companyname'] ?>" />
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> FAA Certificate #: </label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="txFaaCertNumber" name="txFaaCertNumber"
                                       maxlength="20" placeholder="e.g. ABCD123456"
                                       value="<?php echo htmlspecialchars($_SESSION['AccountObject']['faa_cert_number'] ?? '') ?>" />
                                <small class="form-text text-muted">Alphanumeric, 10–12 characters</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row" style="display:none;">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Your TimeZone: </label>
                            <div class="col-md-8">
                                <?php echo $TimeZones ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> First Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txFirstName" value="<?php echo $_SESSION['AccountObject']['firstname'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Last Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txLastName" value="<?php echo $_SESSION['AccountObject']['lastname'] ?>" />
                            </div>
                        </div>
                    </div>
                </div>
				        <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Email: </label>
                            <div class="col-md-8">
                                <input type="text" class="form-control" id="txEmail" name="txEmail" value="<?php echo $_SESSION['AccountObject']['email'] ?>" />
                            </div>
                            
                        </div>
                    </div>
<div class="col-md-6">

                        <div class="form-group" style="margin-top:10px;" >
                            <input type="checkbox" tabindex="24" id="chPilotAcc" name="chPilotAcc"> Also create a Pilot Account associated with this email<label id="lblLeadEmail"></label>
                            <br>
                            
                        </div>
                    </div>
                </div>
				
                <!--Pilot acct-->
				<div id="dvPl" style="">
		

			
            <input type="hidden" id="txCustomLimit" name="txCustomLimit">
            <legend> <span>Please enter your username and company information (name and address) to set up your primary management account</span></legend>
            <div class="row">
           
				 <div class="col-md-4">

                    <div class="form-group">
                        <label for="">Department  <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="text" class="form-control" id="txDepartment" name="txDepartment" value="Flight Department ">
                    </div>
                </div>
				 <div class="col-md-4">

                    <div class="form-group">
                        <label for=""> Employee ID  <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="text" class="form-control" id="txEmployee" name="txEmployee">
                    </div>
                </div>
           
				     <div class="col-md-4">

                    <div class="form-group">
                        <label for=""> Username</label> <div class="help-div">
			<a href="#" class="help" data-toggle="modal" data-target="#pilot_info">?</a></div>
                        <input type="text" class="form-control" id="username" name="username">
                    </div>
                </div>
				     <div class="col-md-4">

                    <div class="form-group">
                        <label for=""> Password</label>
                        <input type="password" class="form-control" id="pass" name="pass">
                    </div>
                </div>
				 <div class="col-md-4">

                    <div class="form-group">
                        <label for=""> Confirm Password</label>
                        <input type="password" class="form-control" id="confpass" name="confpass">
                    </div>
                </div>
            </div>
            <div class="row" style="display:none;">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for=""> Document </label>
                        <input type="file" id="flPilot" name="flPilot" class="form-control">
                    </div>

                </div>
            </div>
            
            <legend style="display: none"> <span>Pre-Signup Details</span> </legend>
            <div class="row" style="display: none;">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for=""> Total Flight Time Prior to Sign Up: <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="number" class="form-control" id="txTTPrior" name="txTTPrior">
                    </div>

                </div>
                <div class="col-md-4">
                        
                    <div class="form-group">
                        <label for=""> Total Rest Periods for Previous 2 Months <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="number" class="form-control" id="txTR2Months" name="txTR2Months">
                    </div>
                </div>
                <div class="col-md-4">

                    <div class="form-group">
                        <label for=""> Total Hours Flown in previous 12 Months: <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="number" class="form-control" id="txHF12Months" name="txHF12Months">
                    </div>
                </div>
            </div>
            
            <div class="row" style="display: none">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for=""> Total Hours Flown in previous 2 consequetive quarters (6 Months): <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="number" class="form-control" id="txHF6Months" name="txHF6Months">
                    </div>

                </div>
                <div class="col-md-4">
                        
                    <div class="form-group">
                        <label for="" style="    letter-spacing: 2px;"> Total Hours Flown in previous quarter: <span class="text-danger" style="display:none;">*</span> </label>
                        <input type="number" class="form-control" id="txHF3Months" name="txHF3Months">
                    </div>
                </div>
                <div class="col-md-4">
                </div>
            </div>
            
            <legend style="display: none"> <span>Flight Time Limits:</span> </legend>
            <div class="row" style="display: none">
                <div class="col-md-12">
                    <div class="form-group">
                        <fieldset>
                            <input type="radio" value="1" name="rdFlightType" checked=""> Use PART 135 Scheduled Limits  <br> <br>
                            <input type="radio" value="2" name="rdFlightType"> Use PART 135 Non Scheduled Limits <br> <br>
                            <div id="rdUserDefined" style="display:none;">
                                <input type="radio" value="3" name="rdFlightType"> User Defined  
                            </div><br> <br>
                        </fieldset>
                    </div>
                </div>
            </div>
            <div class="row" id="dvFlightLimit" style="display: none">
                <div class="col-md-12">
                    <div class="table-responsive" style="font-size:11px">
                        <table id="tbFlightLimits" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px; margin-bottom: 35px;">
                            <thead class="theader" style="background-color: #1977cc;color: white;">
                                <tr>
                                    <th>Limit Type</th>
                                    <th>Frequency Type</th>
                                    <th>Frequency</th>
                                    <th>Limits</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row" id="dvCustomLimit" style="display: none"> 
                <div class="col-md-11">
                    
                    <table id="tbCustomLimit" style="width: 100%">
                        <tbody><tr class="row">
                            <td class="col-md-4">
                                <div class="form-group">
                                    <label for="" s=""> Frequency Type</label>
                                     <select class="form-control txCFtype" id="txCFtype" name="txCFtype">
                                        <option value="Years">Years</option>
                                        <option value="Months">Months</option>
                                        <option value="Quarters">Quarters</option>
                                        <option value="Days">Days</option>
                                        <option value="Hours">Hours</option>
                                    </select>
                                </div>

                            </td>
                            <td class="col-md-4">

                                <div class="form-group">
                                    <label for=""> Frequency </label>
                                    <input type="number" class="form-control txCFreq" id="txCFreq">
                                </div>
                            </td>
                            <td class="col-md-4">

                                <div class="form-group">
                                    <label for=""> Limit(Hrs.)</label>
                                    <input type="number" class="form-control txLimit" id="txLimit">
                                </div>
                            </td>
                        </tr>
                    </tbody></table> 
                </div>
                <div class="col-md-1">
                    <button class="btn btn-outline-info full-width" type="button" style="margin-top: 30px;" onclick="addCustomLimit()">+</button>
                </div>
            </div>
            <legend style="display: none"> <span>Pilot Medical</span> </legend>
            <div class="form-desc" style="display: none">
                <p>
                    IT IS THE RESPONSIBILITY OF THE PILOT TO COMPLETE AN FAA MEDICAL AND PROVIDE THE NECESSARY INFORMATION TO THE COMPANY BEFORE THE 20TH DAY OF THE DUE MONTH. IF BY THE 20TH DAY OF THE DUE MONTH THE EXAMINATION IS NOT COMPLETED CREWMEMBERS MUST INFORM THEIR CHIEF PILOT. 
                    ALSO REMEMBER AFTER A PILOT RECEIVES HIS MEDICAL, HE MUST ENTER THE INFORMATION INTO myFLIGHTDATA. IF YOU HAVE ANY QUESTIONS PLEASE CONTACT YOUR CHIEF PILOT.
                </p>
            </div>
            <div class="row">
                <div class="col-md-6" style="display:none;">
                    <label for="">Frequency Type</label>
                     <fieldset>
                         <input type="radio" value="Calender" name="rdFreqType" checked=""> Calender Month &nbsp;&nbsp;&nbsp;
                        <input type="radio" value="NextDue" name="rdFreqType"> Next Due Date
                    </fieldset>
                </div>
            </div>
            
            
            <div class="row" style="display: none">
                
                <div class="col-md-6">
                    <label for="" style="    letter-spacing: 2px;">Last Complied With : </label>
                    <input type="text" class="form-control single-daterange-new1" id="dtMDuedate" name="dtMDuedate">
                </div>
				
                <div class="col-md-6">
                    <label for="" style="    letter-spacing: 2px;"> Frequency</label>
                    <select id="medFrequecyType" name="medFrequecyType" class="form-control">
                        <option value="1">Monthly</option><option value="2">Every Two Months</option><option value="3">Every Three Months</option><option value="4">Every Four Months</option><option value="5">Every Five Months</option><option value="6">Every Six Months</option><option value="7">Every Seven Months</option><option value="8">Every Eight Months</option><option value="9">Every Nine Months</option><option value="10">Every Ten Months</option><option value="11">Every Eleven Months</option><option value="12">Annually</option><option value="24">Every Two Years</option><option value="36">Every Three Years</option>                    </select>
                </div>
                <div class="col-md-6">
                    <label for="" style="    letter-spacing: 2px;"> Comments </label>
                    <input type="text" class="form-control" id="txComments" name="txComments">
                </div>
            </div>
         
  
  
		</div>
		
				
				<!---->
                         <legend><span>Change Password</span></legend>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> New Password: </label>
                            <div class="col-md-8">
                                <input type="password" class="form-control" id="txPassword" name="txPassword" value="<?php echo $_SESSION['AccountObject']['password'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Retype Password: </label>
                            <div class="col-md-8">
                                <input type="password" class="form-control" id="txRetype" name="txRetype" value="<?php echo $_SESSION['AccountObject']['password'] ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
                <legend><span>Address/Contact Information</span></legend>
                
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Address 1: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txAddress1" name="txAddress1" value="<?php echo $_SESSION['AccountObject']['address1'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Address 2: </label>
                            <div class="col-md-8">
                                <input  type="text" class="form-control" id="txAddress2" name="txAddress2" value="<?php echo $_SESSION['AccountObject']['address2'] ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> City: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txCity" name="txCity" value="<?php echo $_SESSION['AccountObject']['city'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> State: </label>
                            <div class="col-md-8">
                                <?php echo $States ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Zip: </label>
                            <div class="col-md-8">
                                <input class="form-control" type="text"  id="txZip" name="txZip" value="<?php echo $_SESSION['AccountObject']['zip'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Phone: </label>
                            <div class="col-md-8">
                                <input class="form-control" id="txPhone" name="txPhone" value="<?php echo $_SESSION['AccountObject']['phone'] ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Mobile: </label>
                            <div class="col-md-8">
                                <input class="form-control" type="text"  id="txMobile" name="txMobile" value="<?php echo $_SESSION['AccountObject']['cell'] ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Fax: </label>
                            <div class="col-md-8">
                                <input class="form-control" type="text" id="txFax" name="txFax" value="<?php echo $_SESSION['AccountObject']['fax'] ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
        
       
                 <div style="padding-top: 20px">
                    <input type="button" value="Save" class="bluebtn btn-outline-info btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveProfile()">
                </div>
                
            </form>
			<? if($_SESSION['AccountObject']['accounttype']==1){ ?>
			     <legend><span>Make payment</span></legend>
				 
				 
				 		 <div class="row">
                    <div class="col-md-6">
    
	<span class="btn btn-primary btn-rounded btnpay" onclick="PayYear2()">Update</span>
        <form id="payment-form" style="display:none;">
            <div class="form-row">
            <label for="" class="col-md-4"> Credit / Debit card </label>
                <div id="card-element"></div>
                <div id="card-errors" role="alert"></div>
            </div>
            <button type="submit">Pay $60.00</button>
        </form>
		
<!-- ✨ Styling -->
<style>
.chat-support-wrapper {
	float:right
  text-align: right;
  margin-top: 10px;
}
#customZohoChatBtn {
  background-color: #047bf8;
    color: #f1f1f1;
  font-size: 14px;
  font-weight: 600;
  padding: 6px 14px;
  border: none;
  border-radius: 4px;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
  box-shadow: 0 2px 4px rgba(0,0,0,0.1);
  transition: all 0.2s ease;
}
#customZohoChatBtn:hover {
  background-color: #e6ab09;
  color: #fff;
  transform: translateY(-1px);
}
#customZohoChatBtn i {
  font-size: 14px;
}
</style>


    </div>
	
<!-- ✅ Add your custom chat button anywhere -->
<!-- 💬 Compact Chat Button -->
<div class="chat-support-wrapper">
  <button id="customZohoChatBtn">
     Need to update payment details?
  </button>
</div>
<!-- JS to trigger Zoho chat window -->
<script>
document.getElementById("customZohoChatBtn").addEventListener("click", function() {
  try {
    if (window.$zoho && $zoho.salesiq && $zoho.salesiq.floatwindow) {
      $zoho.salesiq.floatwindow.visible("show");
    } else {
      console.warn("Zoho SalesIQ not ready yet.");
    }
  } catch (err) {
    console.error("Zoho SalesIQ error:", err);
  }
});
</script>


    </div> 
			<? } ?>
	
	
        </div>
        
	

	
    <script>
      /*   const stripe = Stripe("pk_live_6McwQg7rYvV2jNY4EyIi18F1009p7zd68M"); // Replace with your Stripe publishable key
        const elements = stripe.elements();

        // Create a card element
        const card = elements.create("card", {
            style: {
                base: {
                    fontSize: "16px",
                    color: "#32325d",
                    "::placeholder": {
                        color: "#aab7c4",
                    },
                },
                invalid: {
                    color: "#fa755a",
                },
            },
        });

        card.mount("#card-element");

        // Handle form submission
        const form = document.getElementById("payment-form");
        form.addEventListener("submit", async (event) => {
            event.preventDefault();

            const { error, paymentMethod } = await stripe.createPaymentMethod({
                type: "card",
                card: card,
            });

            if (error) {
                // Display error message
                document.getElementById("card-errors").textContent = error.message;
            } else {
                // Send payment method ID to the server
                fetch("<?=site_url();?>OperatorAdmin/collectPayment", {
                    method: "POST",
                    headers: { "Content-Type": "application/json" },
                    body: JSON.stringify({ paymentMethodId: paymentMethod.id }),
                })
                    .then((response) => response.json())
                    .then((data) => {
                        if (data.success) {
                            alert("Payment successful!");
                        } else {
                            alert("Payment failed. Please try again.");
                        }
                    });
            }
        }); */
    </script>
        <div class="dvSection" style="display:none;">
                <legend><span>Report Configuration</span></legend>
                <div class="form-desc">
                    <p> 
                        Below you can customize your myFLIGHTDATA reports by uploading your custom logo and/or specifying your current revision number. Please note, your logo must be a 2 inch wide by 1 inch tall image or clipping will occur.
                        If you are unhappy with your uploaded logo, simply click the "Delete Logo" button below and the default myFLIGHTDATA logo will be used on your reports. All logos are displayed in the upper right hand corner of your reports while the revision number is displayed in the bottom left hand corner.
                    </p>
                </div>
                <form id="frmReport" method="post" action="">
                     <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-4"> Report Version: </label>
                                <div class="col-md-8">
                                    <select class="form-control" id="drpRepVersion" name="drpRepVersion">
                                        <option value="0">Default</option>
                                        <option value="1" <?php echo $_SESSION['AccountObject']['reportversion']==='1'?'selected':''  ?> >v1</option>
                                    </select>
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-4"> Current Report Revision Number: : </label>
                                <div class="col-md-8">
                                    <input type="text" class="form-control" id="txVersionNumber" name="txVersionNumber" value="<?php echo $_SESSION['AccountObject']['rrnumber'] ?>" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="    margin-top: -15px;">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-4"></label>
                                <div class="col-md-8">
                                    <input type="button" value="Update"  class="btn btn-outline-info" onclick="UpdateReport()">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                        </div>
                    </div>
                </form>
               
			

	
                <?php echo form_open_multipart('OperatorAdmin/UploadLogo','id="frmUploadLogo"');?> 
                <form id="frmUploadLogo" enctype="form/multipart" >
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label for="" class="col-md-4"> Update/Add a Logo: </label>
                                <div class="col-md-8">
                                    <input type="file" id="flLogo" name="flLogo" accept="image/*" class="form-control" />
                                </div>
                                <label for="" class="col-md-4"> </label>
                                <div class="col-md-8" style="padding-top: 10px">
                                    <input type="submit" value="Upload"  class="btn btn-outline-info">
                                </div>

                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <div class="col-md-6"> 
                                    <img src="<?php echo $logo ?>" class="imgLogo" id="imgLogo" />
                                </div>
                                <div class="col-md-6">
                                    <input type="button" value="Delete"  class="btn btn-outline-danger" onclick="DeletePicture()">
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
        </div>   
    </div>
</div>

<script type="text/javascript">
    
    var a_table = "";
     jQuery("#dvPl").hide();
	 
    $(document).ready(function ($) {
		jQuery("#chPilotAcc").click(function() {
    if(jQuery(this).is(":checked")) {
        jQuery("#dvPl").show(300);
    } else {
        jQuery("#dvPl").hide(200);
    }
});

        /// loadAdminTasks(); as its hidden 
    });
    function loadAdminTasks()
    {
        $('#tbTasks').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>OperatorAdmin/GetAdminTasks_req";
        a_table = $("#tbTasks").DataTable({
           //"bRetrieve": true,
           searching: false, "bLengthChange": false,"bInfo": false,
           "pageLength": 25,paging: false,
           "sAjaxSource": lurl,
           
            "order": [[ 0, 'asc' ]],
           "aoColumns": [
                {
                        "data": 'SN',
                        "targets": [0],
                        "visible": false,
                        "searchable": false
                },  
               { 
                    data: 'Title',
                    width: '20%',
                    "render":function(data){
                            return loadTitle(data);
                    }
               },
               { 
                    data: 'Value',
                    width: '80%',
                    "render":function(data)
                    {
                        if(data =='Completed')
                        {
                            return data;
                        }
                        return '<span class="text-danger">'+data+'</span>';
                    }
                }
           ]

       });
    }
    
    function loadTitle(title)
    {
        switch(title)
        {
            case 'Signup':
                return '<a href="<?php echo base_url() ?>OperatorAdmin/MyProfile">Sign Up </a>';
                break; 
            case 'Aircraft':
                return '<a href="<?php echo base_url() ?>Aircraft/Index">Add Aircraft</a>';
                break; 
                
            case 'AircraftStatus':
                return '<a href="<?php echo base_url() ?>Aircraft/StatusData">Aircraft Status Data</a>';
                break; 
                
            case 'Alert':
                return '<a href="<?php echo base_url() ?>OperatorAdmin/ManageAlerts">Manage Alerts</a>';
                break; 
                
            case 'Pilot':
                return '<a href="<?php echo base_url() ?>MyAccount/Pilots">Manage Pilots</a>';
                break; 
            case 'Report':
                return '<a href="#">Customize Reports</a>';
                break; 
            default:
                return '';
                break;
        }
    }
    
    function SaveProfile()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Validate inputs 
        if($('#txFirstName').val() === '')
        {
            swal('First name is required');
            return; 
        }
        if($('#txLastName').val() === '')
        {
            swal('Last name is required');
            return; 
        }
        
        if($('#txAddress1').val() === '')
        {
            swal('Addres 1 is required');
            return; 
        }
        
        
        if($('#txCity').val() === '')
        {
            swal('City field is required');
            return; 
        }
        if($('#txZip').val() === '')
        {
            swal('Zip field is required');
            return; 
        }
        
        if($('#txPhone').val() === '')
        {
            swal('Phone field is required');
            return; 
        }
        
        
        if($('#txPassword').val() === '')
        {
            swal('Password field is required');
            return; 
        }
        
        
        if($('#txPassword').val() !== $('#txRetype').val())
        {
            swal('The two password fields must match');
            return; 
        }
		
		
		
		////Pilot details
		  //Check details 
		  if(jQuery('#chPilotAcc').is(":checked")) 
		  {
     
        if( $('#username').val() == '' || $('#pass').val() == '')
        {
            swal('Pilot username / password is required');
            return; 
        }

			var pass1 = $('#pass').val();
			var pass2 = $('#confpass').val();
			if(pass1 != '' && pass1 != pass2) {
			swal('Password  and confirm password should be same');
			return; 
			}

		  }
		if (!($('#pass').attr('value') == $('#confpass').attr('value'))) {
		  swal('Password  and confirm password should be same');
            return; 
		
		} 
		
		
		
		////
        
        var raw = $('#frmProfile').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveProfile',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Profile updated successfully');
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
    
    
    function UpdateReport()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
     
        var raw = $('#frmReport').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveReport',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Profile updated successfully');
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
    
    function DeletePicture()
    {
         
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/DeleteLogo',
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Profile updated successfully');
                    //Change src 
                    $("#imgLogo").attr("src","<?php echo base_url(); ?>assets/images/logo.gif");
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
    
    
</script>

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