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
    <table class="Inner" width="100%" border="0" cellspacing="0" cellpadding="6">
        <tr>
            <td class="Path" colspan=2><span><a href="<?php echo base_url() ?>Home">HOME</a>&nbsp;&nbsp;>&nbsp;&nbsp;Contact Us</span></td>
        </tr>  
        <tr>
            <td colspan="2">
                
            <div class=SectionHeader>Your Questions Answered</div>
            <hr SIZE=1>
               Fill out the form below and we will respond ussually within an hour.<br>
                <br />
                To speak with a support representative: 561-373-5962.Live Chat is available via the blue icon in the lower right of your screen.  
                <hr SIZE=1>
            </td>
        </tr>
       
            
        <tr>
            <td class="style1" align=right><span class="caps">*</span> First Name:</td>
            <td>
                <input type ="text"  name="txFName" id="txFName" value="<?php echo $fname ?>" />
            </td>
        </tr>
        <tr>
            <td class="style1" align=right><span class="caps">*</span> Last Name:</td>
            <td>
                <input type ="text"  name="txLName" id="txLName" value="<?php echo $lname ?>" />
            </td>
        </tr>
        <tr>
            <td class="style1" align=right><span class="caps" >*</span> Email:</td>
            <td>
                <input type ="text"  name="txEmail" id="txEmail" value="<?php echo $email ?>" />
            </td>
        </tr>
        <tr>
            <td class="style1" align=right> Phone:</td>
            <td>
                <input type ="text"  name="txPhone" id="txPhone" value="<?php echo $phone ?>" />
            </td>
        </tr>
        <tr>
            <td class="style1" align=right>&nbsp;How did you <br>hear about us:</td>
            <td>
                <input type ="text"  name="txHear" id="txHear" value="<?php echo $hear ?>" />
            </td>
        </tr>    

        <tr>
            <td vAlign=top class="style1" align=right>Notes/Questions:</td>
            <td>
                <textarea name="txNotes" id="txNotes" cols="40" rows="5"></textarea>
            </td>
        </tr>
        
		<tr>
            <td vAlign=top class="style1" align=right>Notes/Questions:</td>
            <td>
                 <div class="g-recaptcha" data-sitekey="6LfQxrUUAAAAAJlirzwFMmheMus2mGl3Fc7yGJyk"></div>
            </td>
        </tr>
		
        <tr>
            <td class="style1"></td>
            <td>
                <input ID="btnSubmit" runat="server" value="Submit" type="button" onclick="saveContact()" />
            </td>
        </tr>
    </table>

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
                    swal('Be with you shortly.Thank you for reaching out.');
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