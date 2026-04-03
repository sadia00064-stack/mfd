<?php 
///email from cron
$username="";
$password='';
$sfid='';
$auto=0;
if(isset($_GET['pilotid']) && isset($_GET['sfid']) ){
	$auto=1;
	$pinfo=$_GET['pilotid'];
	$sfid=$_GET['sfid'];
	$cmdtext="SELECT * FROM `clientinfo` where pilotid=".$pinfo;
	$query = $this->db->query($cmdtext);
	$res = $query->result();
	$username=$res[0]->username ;
	$password=$res[0]->password;

}
else if(isset($_GET['custid']) && isset($_GET['admin']) ){
	$auto=1;
	$pinfo=$_GET['custid'];
	$sfid=$_GET['sfid'];
	$cmdtext="SELECT * FROM `clientinfo` where custid=".$pinfo;
	$query = $this->db->query($cmdtext);
	$res = $query->result();
	$username=$res[0]->username ;
	$password=$res[0]->password;

}

?>
<!DOCTYPE html>
<html>
<head>
    <title>myFLIGHTDATA | Operator Login</title>
    <meta charset="utf-8">
    <meta content="ie=edge" http-equiv="x-ua-compatible">
    <meta content="myFLIGHTDATA" name="description">
    <meta content="width=device-width, initial-scale=1" name="viewport">
    <link href="<?php echo base_url(); ?>favicon.ico" rel="shortcut icon">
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

<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siq05715a11465e357458f31faa136183e40854b167f39535f1d090d5bb6b13b5b9" defer></script>
   
</head>
<body class="auth-wrapper">
    <div class="all-wrapper menu-side with-pattern">
        <div class="auth-box-w">
            <div class="logo-w">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" style="max-width: 100%;"/></a>
            </div>
            <h4 class="auth-header">
                
            </h4>
            <form action="<?php echo base_url(); ?>MyAccount/Login" method="POST" role="form" id="frmLogin">
			<input type="hidden" name="sfid" value="<?=$sfid;?>">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Username" value="<?=$username?>" />
                    <div class="pre-icon os-icon os-icon-user-male-circle"></div>
                </div>
                
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" value="<?=$password;?>"					/>
                    <div class="pre-icon os-icon os-icon-fingerprint"></div>
                </div>

                
                <div class="buttons-w">
                    <button class="btn btn-primary" name="save">Log me in</button>
                </div>
                <div style="padding-top: 20px">
                    <a href="<?php echo base_url() ?>home">More Information</a> &nbsp;&nbsp; | &nbsp;&nbsp; 
                    
                    <a href="<?php echo base_url() ?>MyAccount/ForgetPassword">Forgot password</a><br>
					No account? <a href="<?php echo base_url() ?>home/plans">Create one!</a>
                </div>
                <center>
                        <br />
                        <label class="text-danger"><?php echo $status ?></label>

                </center>
            </form>
        </div>
		
		<? if($auto==1){ ?>
		
		 <script>
    // Auto-submit the form after a delay (e.g., 3 seconds)

      document.getElementById('frmLogin').submit();
  
  </script>
		<? } ?>
	
		
    </div><style>
	body:before {
	    background: #f2f4f8 !important;
	}
	</style>

</body>
</html>

