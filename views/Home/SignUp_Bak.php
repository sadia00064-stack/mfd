<?php 

$year = '2019';

?>
<!DOCTYPE html>
<html>
<head>
    <title>My Flight Data | Regiser Account</title>
    <meta charset="utf-8">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <meta content="template language" name="keywords">
    <meta content="Tamerlan Soziev" name="author">
    <meta content="My Flight Data by reed-tech.com" name="description">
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
    <link href="<?php echo base_url(); ?>assets/css/main.css?version=4.4.0" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/Loader/Loader.css" rel="stylesheet" />
    
    
    <script src="<?php echo base_url() ?>assets/js/home/jquery.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>

</head>
<body class="auth-wrapper">
    <div id="loaderwrapper" class="lds-ring" style="display:none"><div></div><div></div><div></div><div></div></div>
    <div class="all-wrapper menu-side with-pattern">
        <div class="auth-box-w" style="max-width:70%">
            <div class="logo-w" style="padding: 5%;">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" style="max-width: 100%;"/></a>
            </div>
            <h4 class="auth-header">
                Register Account
            </h4>
            <form action="<?php echo base_url(); ?>Home/Register" method="POST" role="form" id="frmRegister">
                
                <legend><span>Account Type</span></legend>
                
                <div class="row">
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
                            <label for=""> Company Name </label>
                            <input type="text" class="form-control" id="txCompany" name="txCompany"  />
                        </div>

                    </div>
                    <div class="col-md-6">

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
                
                <legend><span>Account Information</span></legend>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> First Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txFName" name="txFName"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Last Name <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txLName" name="txLName"  />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Email <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txEmail" name="txEmail"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Address 1 <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txAdd1" name="txAdd1"  />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Address 2 </label>
                            <input type="text" class="form-control" id="txAdd2" name="txAdd2"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> City <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txCity" name="txCity"  />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> State <span class="text-danger" style="display:none;">*</span> </label>
                            <?php echo $States ?>
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Zip Code <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txZip" name="txZip"  />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Phone <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txPhone" name="txPhone"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Cell </label>
                            <input type="text" class="form-control" id="txCell" name="txCell"  />
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Fax </label>
                            <input type="text" class="form-control" id="txFax" name="txFax"  />
                        </div>

                    </div>
                    <div class="col-md-6">
                    </div>
                </div>

                <legend><span>Login Information</span></legend>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Username <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txUname" name="txUname"  />
                        </div>

                    </div>
                    <div class="col-md-6">

                        <div class="form-group">
                            
                            <label for=""> Password <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="password" class="form-control" id="txPass" name="txPass"  />
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Confirm Password <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="password" class="form-control" id="txCPass" name="txCPass"  />
                        </div>

                    </div>
                    <div class="col-md-6">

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
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for=""> Secret Answer <span class="text-danger" style="display:none;">*</span> </label>
                            <input type="text" class="form-control" id="txAnswer" name="txAnswer"  />
                        </div>

                    </div>
                    <div class="col-md-6">
                    </div>
                </div>
                
                 <strong><u>myFLIGHTDATA.com Website Notice and Disclaimer</u></strong>
                <font size="2">&nbsp; </font>
                <p align="justify">
                    <font size="2">
                    Contents proprietary to myFLIGHTDATA.com™ except as otherwise noted.
                        All trademarks used on this site are the property of their respective owners. myFLIGHTDATA.com
                        <?php echo $year ?>. Copyright 2008-<?php echo $year ?> All Rights Reserved | myFLIGHTDATA.com
                        All rights reserved. Unauthorized reproduction is prohibited. Although myFLIGHTDATA.com
                        believes the contents to be accurate, <strong>ANY AND ALL WARRANTIES OF CONTENTS, AND
                            ALL LIABILITY FOR INACCURACIES, ARE EXPRESSLY DISCLAIMED</strong>. Not responsible
                        for contents obtained from other sources.
                    </font>
                </p>
                                                            
                <center>
                     I HAVE READ AND UNDERSTAND ABOVE AND THE <a href="<?php echo base_url() ?>assets/01-Regulatory%20Downloads/myFLIGHTDATA%20-%20Terms%20of%20Use%20and%20Disclaimer.pdf"
                                                    target="_blank">Terms of Use Policy</a>
                </center>
                
                <div style="padding-top: 20px">
                      <input type="button" value="I Accept. Create My Account" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="checkForm()">
                </div>
                <div style="padding-top: 20px; ">
                    <a href="<?php echo base_url() ?>Home">more info</a> &nbsp;&nbsp; | &nbsp;&nbsp; 
                    <a href="<?php echo base_url() ?>Home/ContactUs">contact us</a>
                </div>
                <center>
                        <br />
                        <label class="text-danger"><?php echo $status ?></label>

                </center>
            </form>
        </div>
    </div>
</body>
</html>

<script>
    
    $(document).ready(function () {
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

    function checkForm()
    {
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
//        console.log(frmData);
        //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Home/DoSignUp',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    alert("Your account was created successfully!\n\n Please login to activate your account.");
                    window.location.href = "<?php echo base_url() ?>MyAccount/Login";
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
    
    function validateType()
    {
        var selected = $("input:radio[name='rdType']:checked").val();
        
        if(selected == '2' && (  $('#txPOpCode').val() == '' ||  $('#txPPcode').val() == ''  ) )  
        {
            swal('Operator ID and Pilot Code is Required');
            return false; 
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
        if( $('#txAnswer').val() == '' )
        {
            swal('Please Answer your security question');
            return false; 
        }
        
        return true; 
        
    }
</script>