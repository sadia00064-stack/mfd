
<?php 
    $fname=$lname=$email=$phone=$hear = "";
    if(isset($_SESSION['AccountObject']))
    {
        $User = $_SESSION['AccountObject'];
        $fname = $User['firstname'];
        $lname = $User['lastname'];
        $email = $User['email'];
        $phone = $User['phone'];
        $hear = 'Existing Client';
    }
?>

   <div class="content-container">
           
		   <section class="content-section">

		   <h4 class="auth-header">
                Contact Us            </h4>
				
                    <p>Thank you for your interest in myFLIGHTDATA. Please fill out this form, and we will respond as soon as possible.</p>
                    
                    <div class="contact-methods">
                        <div class="contact-method">
                            <strong>Phone Support:</strong> 561-373-5962
                        </div>
                        <div class="contact-method">
                            <strong>Live Chat:</strong> Available via the blue icon in the lower right of your screen
                        </div>
                    </div>
                </section>

           
         
                  <div class="contact-form">
               
          <div class="form-row">
          
                        <div class="form-group half">
                            <label for=""> First Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type ="text"  class="form-control"  name="txFName" id="txFName" value="<?php echo $fname ?>" />
                        </div>

                        <div class="form-group half">
                            
                            <label for=""> Last Name <span class="text-danger" style="display:none;">*</span> </label>
                             <input type ="text"  class="form-control" name="txLName" id="txLName" value="<?php echo $lname ?>" />
                        </div>
                    </div>
                    
					 <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Email <span class="text-danger" style="display:none;">*</span> </label>
                            <input type ="text"   class="form-control" name="txEmail" id="txEmail" value="<?php echo $email ?>" />
                        </div>

                    </div>
					
					    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Phone  </label>
                           <input type ="text"  class="form-control" name="txPhone" id="txPhone" value="<?php echo $phone ?>" />
                        </div>
                    </div>
					<div class="col-md-12">
                        <div class="form-group">
                            <label for=""> How did you 
                            hear about us? </label>
                             <!---<input type ="text"  class="form-control"  name="txHear" id="txHear" value="<?php //echo $hear ?>" />--->
							     <select class="form-control" id="txHear" name="txHear">
          <option selected value="Friend or Colleague">Friend or Colleague (Word of Mouth)</option>
          <option value="Search Engine">Search Engine (e.g., Google, Bing, DuckDuckGo)</option>
          <option value="Social Media">Social Media</option>
          <option value="Advertisement">Advertisement</option>
          <option value="Event or Conference">Event or Conference</option>
          <option value="Email or Newsletter">Email or Newsletter</option>
          <option value="Returning Customer">Returning Customer</option>
          <option value="Other">Other</option>
        </select>
		
                        </div>

                    </div>
					        <div class="col-md-12">

                        <div class="form-group">
                            
                            <label for="">Notes/Questions</label>
                             <textarea name="txNotes" class="form-control" id="txNotes" cols="40" rows="5"></textarea>
                        </div>
                    </div>
					      <div class="col-md-12"  style="">
                        <div class="form-group">
                            <div class="g-recaptcha" data-sitekey="6LfQxrUUAAAAAJlirzwFMmheMus2mGl3Fc7yGJyk"></div>
          
                <input ID="btnSubmit" runat="server" class="btn btn-primary modern-button" value="Submit" type="button" onclick="saveContact()" />
                        </div>

                    </div>                               
              </div>
       

            </div>



<script>
    function saveContact()
    {
        if($('#txFName').val() == '')
        {
            swal('First name is required');
            return; 
        }
        if($('#txLName').val() == '')
        {
            swal('Last name is required');
            return; 
        }
        if($('#txEmail').val() == '')
        {
            swal('Email is required');
            return; 
        }
        if($('#txPhone').val() == '')
        {
            swal('Phone is required');
            return; 
        }
        if($('#txNotes').val() == '')
        {
            swal('Notes/Questions field is required');
            return; 
        }
		
        if($('#g-recaptcha-response').val() == '' )
        {
            swal('Please complete the captcha form');
            return; 
        }
        
        //frmContact
        var raw = $('#frmContact').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        frmData.txFName = $('#txFName').val();
        frmData.txLName = $('#txLName').val();
        
        frmData.txEmail = $('#txEmail').val();
        frmData.txPhone = $('#txPhone').val();
        frmData.txNotes = $('#txNotes').val();
        frmData.txHear = $('#txHear').val();
        frmData.recaptcha = $('#g-recaptcha-response').val();
        console.log(frmData);
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Home/SaveContact',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                  swal(
  "Thank you for contacting myFLIGHTDATA.Your message has been received, and a member of our team will be in touch shortly.\n\nFly safe,\nThe myFLIGHTDATA Team"
);
setTimeout(function() {
    window.location.href = "https://www.myflightdata.com/Home/";
}, 3000);

                    $('#txNotes').text('');
                    $('#txNotes').val('');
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
<Style>
/* Contact Page Styles */
.contact-methods {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin: 1.5rem 0;
}

.contact-method {
    background: var(--light-bg);
    padding: 1rem;
    border-radius: var(--border-radius);
    flex: 1 1 200px;
}

.contact-form {
    max-width: 800px;
    margin: 2rem auto 0;
}

.form-row {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-bottom: 1rem;
}

.form-group {
    margin-bottom: 1.5rem;
    flex: 1 1 100%;
	margin-right:10px;
}

.form-group.half {
    flex: 1 1 calc(50% - 5rem);
}

.form-control {
    width: 100%;
    padding: 0.75rem;
    border: 1px solid #ddd;
    border-radius: var(--border-radius);
    font-size: 1rem;
    margin-top: 0.5rem;
}

.form-control:focus {
    outline: none;
    border-color: var(--primary-color);
    box-shadow: 0 0 0 2px rgba(0, 102, 204, 0.2);
}

textarea.form-control {
    min-height: 120px;
    resize: vertical;
}

.form-submit {
    text-align: center;
    margin-top: 2rem;
}

label {
    font-weight: 600;
    color: var(--text-color);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .form-group.half {
        flex: 1 1 100%;
    }
    
    .contact-methods {
       
		flex:none !important;
    }
}
</style>