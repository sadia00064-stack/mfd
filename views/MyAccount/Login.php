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
  
	<link href="<?php echo base_url(); ?>myFLIGHTDATAFlightOperationsSoftwareFavicon.ico" rel="shortcut icon">
    <link href="apple-touch-icon.png" rel="apple-touch-icon">

     
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1d4ed8;
            --text: #1f2937;
            --text-light: #6b7280;
            --bg: #f9fafb;
            --card-bg: #ffffff;
            --border: #e5e7eb;
            --error: #dc2626;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-image: url('https://images.unsplash.com/photo-1436491865332-7a61a109cc05?ixlib=rb-1.2.1&auto=format&fit=crop&w=1950&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 420px;
            background-color: var(--card-bg);
            border-radius: 12px;
            box-shadow: var(--shadow);
            overflow: hidden;
            position: relative;
        }
        
        .login-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 6px;
            background: linear-gradient(90deg, #2563eb, #3b82f6);
        }
        
        .login-content {
            padding: 40px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo img {
            max-width: 280px;
            height: auto;
        }
        
        .login-header {
            margin-bottom: 24px;
            text-align: center;
        }
        
        .login-header h1 {
            font-size: 24px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
        }
        
        .login-header p {
            color: var(--text-light);
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 20px;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--text);
        }
        
        .form-control {
            width: 100%;
            padding: 12px 16px;
            font-size: 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            transition: all 0.2s;
            background-color: #f8fafc;
        }
        
        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            font-weight: 500;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        
        .btn-primary {
            background-color: var(--primary);
            color: white;
        }
        
        .btn-primary:hover {
            background-color: var(--primary-dark);
        }
        
        .login-footer {
            margin-top: 24px;
            text-align: center;
            font-size: 14px;
            color: var(--text-light);
        }
        
        .login-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }
        
        .login-footer a:hover {
            text-decoration: underline;
        }
        
        .divider {
            display: flex;
            align-items: center;
            margin: 20px 0;
            color: var(--text-light);
            font-size: 14px;
        }
        
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--border);
        }
        
        .divider::before {
            margin-right: 16px;
        }
        
        .divider::after {
            margin-left: 16px;
        }
        
        .input-icon {
            position: absolute;
            right: 12px;
            top: 10px;
            color: var(--text-light);
        }
        
        .error-message {
            color: var(--error);
            text-align: center;
            margin-top: 15px;
            font-size: 14px;
            font-weight: 500;
        }
        
        @media (max-width: 480px) {
            .login-content {
                padding: 30px 20px;
            }
        }

   </style>
<script>window.$zoho=window.$zoho || {};$zoho.salesiq=$zoho.salesiq||{ready:function(){}}</script><script id="zsiqscript" src="https://salesiq.zohopublic.com/widget?wc=siq05715a11465e357458f31faa136183e40854b167f39535f1d090d5bb6b13b5b9" defer></script>
   
</head>
<body class="auth-wrapper">
 <div class="login-container">
        <div class="login-content">
            <div class="logo">
                <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/images/logo/logo_5_rev4_final.jpg" alt="myFLIGHTDATA"></a>
            </div>
            
            <div class="login-header">
                <h1>Operator & Pilot Login</h1>
                <p>Access your flight data management dashboard</p>
            </div>
            
            <form action="<?php echo base_url(); ?>MyAccount/Login" method="POST" role="form" id="frmLogin">
                <input type="hidden" name="sfid" value="<?=$sfid;?>">
                
                <div class="form-group">
                    <label for="username"></label>
                    <input type="text" id="username" name="username" class="form-control" placeholder="Username" value="<?=$username?>" required>
                    <span class="input-icon">✉️</span>
                </div>
                
                <div class="form-group">
                    <label for="password"></label> 
                    <input type="password" id="password" name="password" class="form-control" placeholder="Password" value="<?=$password;?>" required>
                    <span class="input-icon">🔒</span>
                </div>
                
                <div class="form-group">
                    <button class="btn btn-primary" name="save" type="submit">Sign In</button>
                </div>
                
                <?php if(isset($status) && !empty($status)): ?>
                    <div class="error-message"><?php echo $status ?></div>
                <?php endif; ?>
                
                <div class="login-footer">
                    <a href="<?php echo base_url() ?>home">More Information</a>
                    <span>  </span><br>
                    <a href="<?php echo base_url() ?>MyAccount/ForgetPassword">Forgot Password?</a>
                    <span> • </span>
                    <a href="<?php echo base_url() ?>home/plans">Create Account</a>
                </div>
            </form>
        </div>
    </div>
    
		
		<? if($auto==1){ ?>
		
		 <script>
    // Auto-submit the form after a delay (e.g., 3 seconds)

      document.getElementById('frmLogin').submit();
  
  </script>
		<? } ?>
	


</body>
</html>

