
<!DOCTYPE html>
<html>
<head>
    <title>myFlightData | Login</title>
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

</head>
<body class="auth-wrapper">
    <div class="all-wrapper menu-side with-pattern">
        <div class="auth-box-w">
            <div class="logo-w">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" style="max-width: 100%;"/></a>
            </div>
            <h4 class="auth-header">
                Login Form
            </h4>
            <form action="<?php echo base_url(); ?>Admin/Login" method="POST" role="form">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Username/Email" />
                    <div class="pre-icon os-icon os-icon-user-male-circle"></div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" />
                    <div class="pre-icon os-icon os-icon-fingerprint"></div>
                </div>


                <div class="buttons-w">
                    <button class="btn btn-primary" name="save">Log me in</button>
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

