
<!DOCTYPE html>
<html>
<head>
    <title>My Flight Data | Forget Password</title>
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
    
    
    <script src="<?php echo base_url(); ?>assets/bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/js/jquery-ui.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
<style>
	body:before {
	    background: #f2f4f8 !important;
	}
	</style>

</head>
<body class="auth-wrapper">
    <div class="all-wrapper menu-side with-pattern">
        <div class="auth-box-w">
            <div class="logo-w" style="    padding-bottom: 5%;">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" style="max-width: 100%;"/></a>
            </div>
            <h4 class="auth-header">
                
            </h4>
            <form action="<?php echo base_url(); ?>MyAccount/RecoverPass" method="POST" role="form">
                <div class="form-group">
                    <label>Username or Email</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Username/Email" />
                    <div class="pre-icon os-icon os-icon-user-male-circle"></div>
                </div>
                
                <div class="buttons-w">
                    <button type="button" class="btn btn-primary" name="save" onclick="getPassword()">GET PASSWORD</button>
                </div>
                 <div style="padding-top: 20px">
                    <a href="<?php echo base_url() ?>">Home</a> &nbsp;&nbsp; | &nbsp;&nbsp; 
                    <a href="<?php echo base_url() ?>Home/ContactUs">Contact Us</a>
                </div>
            </form>
        </div>
    </div>
</body>


<script>
    function getPassword()
    {
        if($('#username').val() == '')
        {
            swal('Username or email field is required');
            return; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/RecoverPassword',
            data: {username: $('#username').val()},
            success: function (response) {
                $("#loaderwrapper").hide();
                 // let clean = response.replace(/<\/?pre>/g, "");
			   let clean = response
            .replace(/<\/?pre>/g, "") // remove <pre> tags
            .trim();              
				  console.log(clean);
                if(clean == 'Success')
                {
                    swal('Your login details for myFLIGHTDATA has been sent to your registered email address.');
                    $('#username').val('');
                }
                else 
                {
                    swal('Invalid Email or Username');
                }
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
</script>

</html>


