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

    .table tfoot th, .table thead th {
    font-size: 0.53rem;
}
.full-width{
    width: 100% 
}
.btn-link{
    font-size: 12px
}

    .dvSection{
        border: 1px solid #047bf8;
        padding: 15px;
        padding-top: 20px;
        margin-top: 20px
    }
</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header">Update Account</div>
    
    <div class="element-box-tp">        
        
         <div class="section">
            <div class="sHeader2">Update Account</div>
                
            <div class="sBody">
                <div class="dvUpdate"> 
                    <p>NOTE: You're Card Will <u>NOT</u> be processed during this step. </p>
                    <strong>Card Number: </strong><strong ID="lblCardNumber"><?php echo $cnum ?></strong> <br />
                    <strong>Expires: </strong><strong ID="lblExpires"><?php echo date('m/d/Y', strtotime($expires)) ?> </strong> <br />
                    <label><?php echo $fname . ' ' . $lname ?> </label> <br />
                    <label><?php echo $add1 . ' ' . $add2 ?> </label> <br />
                    <label><?php echo $city . ', ' . $state.' '.$zip ?> </label> <br />
                    <label><?php echo $phone ?> </label> <br />
                </div>
                <?php 
                
                    if($ClientOrder == null)
                    {
                        echo "<p>NOTE: Your Card Will <u>NOT</u>  be processed during this step. Verification of your Order Amount and Payment Processing is up next. ";
                    }
                ?>
                
                <form id="frmAccount" name="frmAccount" action="">
                    
                    <div class="dvSection">

                        <div class="row">
                             <div class="col-md-6">
                                <div class="form-group row" id="cc_number_row">
                                    <label class="col-md-4">Card Number :</label>
                                    <div class="col-md-8">
                                        <input type="hidden" name="creditcard.lastdigits" value="" id="creditcard.lastdigits">
                                        <input type="hidden" name="creditcard.type" value="" id="creditcard.type">
                                        <input type="hidden" name="creditcard.cardBrand" id="creditcard.cardBrand">
                                        <div class="errorbox-good">
                                            <input type="text" class="form-control" name="creditcardcardNumber" id="creditcard.CreditCardNumberTextField" maxlength="23" style="width:100%" onblur="_CC_manageCreditCard(CC_scope_container['CC_context_creditcard']);" autocomplete="off" size="25">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group row" id="cc_logo_row">
                                    <div class="col-md-12">
                                        <img src="<?php echo base_url()  ?>assets/images/transparent.gif" width="33" height="21" align="middle" border="0" id="cc_img_VISA" alt="Visa">
                                        <img src="<?php echo base_url()  ?>assets/images/transparent.gif" width="33" height="21" align="middle" border="0" id="cc_img_MC" alt="MasterCard">
                                        <img src="<?php echo base_url()  ?>assets/images/transparent.gif" width="33" height="21" align="middle" border="0" id="cc_img_AMEX" alt="No AMEX">
                                        <img src="<?php echo base_url()  ?>assets/images/transparent.gif" width="33" height="21" align="middle" border="0" id="cc_img_DISC" alt="Discover">
                                        <div id="cc_error" style="font-size:smaller; color:red; display:none; white-space:nowrap;">Re-enter your card number</div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div class="row" id="cc_extra_row">
                             <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-md-4">Expiry Date :</label>
                                    <div class="col-md-8 row" style="padding-right: 0px">

                                        <div class="col-md-6">
                                            <input type="number" class="form-control" placeholder="Month e.g. (01)" name="creditcardexpmonth" value="mm" id="creditcard.ccExpMonth" maxlength="2" style="color:gray;" onblur="_CC_checkMonth(this)" onfocus="_clearIfDefault(this, CC_mm_localized); this.style.color=&quot;black&quot;;" size="2">
                                        </div>
                                        <div class="col-md-6" style="padding-right: 0px">
                                            <input  type="number" class="form-control" placeholder="Year e.g. (2019)" name="creditcardexpyear" value="yyyy" id="creditcard.ccExpYear" maxlength="4" style="color:gray;" onblur="_CC_checkYear(this)" onfocus="_clearIfDefault(this, CC_yyyy_localized); this.style.color=&quot;black&quot;;" size="4">
                                        </div>
                                    </div>
                                    <br />
                                    <br />


                                </div>
                            </div>                          
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-md-2">CVC :</label>
                                    <div class="col-md-4">
                                        <input type="number"  class="form-control" name="creditcardcvc" id="creditcard.CreditCardCvvTextField" maxlength="4" autocomplete="off" size="4">
                                    </div>
                                </div>
                            </div>

                        </div>


                        <div class="row" id="cc_extra_row">
                             <div class="col-md-6">
                                <div class="form-group row">
                                    <label class="col-md-4">My Billing Address is:</label>
                                    <div class="col-md-8" >
                                        <input type ="radio" name="rdAddress" value="setup" onclick="toggle('dvAddress', false);" checked /> My Setup Address 
                                        <input type ="radio" name="rdAddress" value="different" onclick="toggle('dvAddress', true);" /> A different address 
                                    </div>                                
                                </div>
                            </div>                          
                            <div class="col-md-6">
                            </div>

                        </div>

                        <div id="dvAddress" style="display: none">
                            <legend><span>Billing Address</span></legend>
                            <div class="row">
                                <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">First Name</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txFirstName" name="txFirstName" class="form-control" value="<?php echo $fname ?>" />
                                       </div>                                
                                   </div>
                               </div>                          
                               <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">Last Name</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txLastName" name="txLastName" class="form-control" value="<?php echo $lname ?>"  />
                                       </div>                                
                                   </div>
                               </div>

                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">Address 1</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txAddress1" name="txAddress1"  value="<?php echo $add1 ?>"  class="form-control" />
                                       </div>                                
                                   </div>
                               </div>                          
                               <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">Address 2</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txAddress2" name="txAddress2" class="form-control"  value="<?php echo $add2 ?>"  />
                                       </div>                                
                                   </div>
                               </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">City</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txCity" name="txCity" class="form-control"  value="<?php echo $city ?>"  />
                                       </div>                                
                                   </div>
                               </div>                          
                               <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">State</label>
                                       <div class="col-md-8" >  
                                           <?php echo $States ?>
                                       </div>                                
                                   </div>
                               </div>

                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">Zip</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txZip" name="txZip"  value="<?php echo $city ?>"  class="form-control" />
                                       </div>                                
                                   </div>
                               </div>                          
                               <div class="col-md-6">
                                   <div class="form-group row">
                                       <label class="col-md-4">Phone</label>
                                       <div class="col-md-8" >
                                           <input type="text" id="txPhone" name="txPhone"  value="<?php echo $phone ?>"  class="form-control" />
                                       </div>                                
                                   </div>
                               </div>

                            </div>
                       


                        </div>
                         <div class="row">
                            <div class="col-md-6">
                                <div class="form-group row">
                                    <div class="col-md-4"></div>
                                    <div class="col-md-6">
                                        <input type="button" value="Update" class="btn btn-outline-info" onclick="SaveAccount()">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-2">
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        
        
    </div>
</div>

<script>
    var CC_img_loc = "<?php echo base_url()  ?>assets/images/";
    var CC_mm_localized = 'mm';
    var CC_yyyy_localized = 'yyyy';    
</script>
<script src="<?php echo base_url(); ?>assets/js/2674793603-js_creditcard.js" type="text/javascript"></script>
<script type="text/javascript">
    
    var mt_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
  
    if (!CC_scope_container) {
        var CC_scope_container = {};
    }
    $(document).ready(function () {
       
        CC_scope_container["CC_context_creditcard"]  = {};
        CC_scope_container["CC_context_creditcard"].ccFieldId = "creditcard.CreditCardNumberTextField";
        CC_scope_container["CC_context_creditcard"].cvcFieldId = "creditcard.CreditCardCvvTextField";
        CC_scope_container["CC_context_creditcard"].cvcHelpId = "creditcard.cvcHelp";
        CC_scope_container["CC_context_creditcard"].cvcExpId = "creditcard.cvcExp";
        CC_scope_container["CC_context_creditcard"].ukCCDivId = "creditcard.ukdebitfields";
        CC_scope_container["CC_context_creditcard"].CC_typeFieldId = "creditcard.type";
        CC_scope_container["CC_context_creditcard"].CC_cardBrandFieldId = "creditcard.cardBrand";
        CC_scope_container["CC_context_creditcard"].CC_lastdigitsFieldId = "creditcard.lastdigits";
        CC_scope_container["CC_context_creditcard"].CC_selected =  _CC_getCCSelectedFromCCName("");
        CC_scope_container["CC_context_creditcard"].CC_lastSelected = null;
        CC_scope_container["CC_context_creditcard"].ccExpMonth = "creditcard.ccExpMonth";
        CC_scope_container["CC_context_creditcard"].ccExpYear = "creditcard.ccExpYear";
        CC_scope_container["CC_context_creditcard"].ccStartMonth = "creditcard.ccStartMonth";
        CC_scope_container["CC_context_creditcard"].ccStartYear = "creditcard.ccStartYear";
        CC_scope_container["CC_context_creditcard"].ccIssueId = "creditcard.ccIssueId";
        CC_scope_container["CC_context_creditcard"].ccSummaryRow = "cc_summary_row";
        CC_scope_container["CC_context_creditcard"].ccNumberRow = "cc_number_row";
        CC_scope_container["CC_context_creditcard"].ccLogoRow = "cc_logo_row";
        CC_scope_container["CC_context_creditcard"].ccExtraRow = "cc_extra_row";
        CC_scope_container["CC_context_creditcard"].ukCcExtraRow = "uk_cc_extra_row";
        CC_scope_container["CC_context_creditcard"].formId = "createaccount";
        CC_scope_container["CC_context_creditcard"].cc_mm_localized = CC_mm_localized;
        CC_scope_container["CC_context_creditcard"].cc_yyyy_localized = CC_yyyy_localized;

        CC_Types[CC_Visa].isValid = true;
        CC_Types[CC_Mc].isValid = true;
        CC_Types[CC_Amex].isValid = true;
        CC_Types[CC_Disc].isValid = true;
        CC_Types[CC_Solo].isValid = false;
        CC_Types[CC_SwitchMaestro].isValid = false;
     });
    
    function SaveAccount()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        var isvalid = CC_presubmitCheck(CC_scope_container["CC_context_creditcard"]);
        if(!isvalid)
        {
            return; 
        }
        
        var raw = $('#frmAccount').serializeArray({ checkboxesAsBools: true });
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        if(frmData.rdAddress =='different')
        {
            if(!validateAddress())
                return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SavePayNow',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record saved successfully');
//                    dt_table.ajax.reload();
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
    
    function validateAddress()
    {
        if($('#txFirstName').val() == '')
        {
            swal('Please input your first name');
            return false; 
        }
        
        if($('#txLastName').val() == '')
        {
            swal('Please input your last name');
            return false; 
        }
        if($('#txAddress1').val() == '')
        {
            swal('Please input address 1');
            return false; 
        }
        if($('#txCity').val() == '')
        {
            swal('Please input your city');
            return false; 
        }
        if($('#txPhone').val() == '')
        {
            swal('Please input your phone');
            return false; 
        }
        return true; 
    }
</script>