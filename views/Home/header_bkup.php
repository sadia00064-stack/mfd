<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">

<html xmlns="http://www.w3.org/1999/xhtml" >
<head runat="server">
    
        <meta content="myFlightData " name="description">
        <meta content="width=device-width, initial-scale=1" name="viewport">
        <link href="<?php echo base_url(); ?>favicon.png" rel="shortcut icon">
 
    <meta name="description" content="myFLIGHTDATA is a solutions provider for flight department management of pilot and aircraft maintenance tracking. FAA compliance of recordkeeping using automated software." />
    <meta name="keywords" content="electronic flight bag, EFB, part 135 software, duty time software, scheduling, part 135 management, electronic pilot and aircraft records, flight and duty time, flight tracking, aircraft maintenance tracking, Part 135 records, flight and duty time, flight time limits, FAA approved part 135 recordkeeping, air charter software" />
    <title>Flight Operations Software</title>

    <link href="<?php echo base_url() ?>assets/css/home/globalcss.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url() ?>assets/css/home/jquery-ui-1.8.16.custom.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url() ?>assets/css/home/jquery-ui.css" rel="stylesheet" type="text/css" />
    <link href="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url(); ?>assets/bower_components/Loader/Loader.css" rel="stylesheet" />
    
    <script language="javascript" type="text/javascript" src="<?php echo base_url() ?>assets/js/home/calendar.js"></script>
    <script language="JavaScript" type="text/JavaScript" src="<?php echo base_url() ?>assets/js/home/detectPopupBlocker.js"></script>
    <script src="<?php echo base_url() ?>assets/js/home/AC_RunActiveContent.js" type="text/javascript"></script>
    <script src="<?php echo base_url() ?>assets/js/home/jquery.js" type="text/javascript"></script>
    <!--<script src="../sortabletable/js/sortabletable.js" type="text/javascript"></script>-->
    <script src="<?php echo base_url() ?>assets/js/home/jquery.maskedinput-1.3.js" type="text/javascript"></script>
    <script src="<?php echo base_url() ?>assets/js/home/jquery-ui-1.9.2.js" type="text/javascript"></script>

    <script src="<?php echo base_url() ?>assets/js/home/AC_RunActiveContent.js" type="text/javascript"></script>
    <script src="<?php echo base_url(); ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>
    <script src='https://www.google.com/recaptcha/api.js'></script>
    <style type="text/css">
    
    body,td,th {
	    font-family:Helvetica, Arial, Sans-Serif;
	    font-size: 12px;
    }
    
    </style>
    <style type="text/css">
        list
        {
        }
        .style5
        {
            font-size: large;
        }
    </style>
</head>
<body>
    <div id="loaderwrapper" class="lds-ring" style="display:none"><div></div><div></div><div></div><div></div></div>
     <div class="wrapperNew">
    <form id="form1" runat="server">
    <table border="0" align="center" cellpadding="0" cellspacing="0">
        <tr>
        <td width="950" align="left" valign="top" bgcolor="#FFFFFF" style="border:1px solid #36a8eb;">

                   
	                    <!-- banner animation -->
                        <!-- /banner animation -->
                    
                    <!-- /containing div with gray border -->
                <!--end of animation-->
                
            <div id="planeInner" class="frame no-show" style="background: url(<?php echo base_url() ?>/assets/images/logo/logo_6_rev4_final.png) center center no-repeat">
		                        <b class="fRight mt5 mr5 f14"> <a href="<?php echo base_url() ?>MyAccount/Login">Login</a> &nbsp;&nbsp;
                                            <a href="<?php echo base_url() ?>Home/SignUp">Sign up</a>&nbsp;&nbsp;
                                            <a href="<?php echo base_url() ?>Home/ContactUs">Contact Us</a>
		                         </b>
            </div>
            <div>
            <table border="0" cellpadding="0" cellspacing="0" class="per100">
                <tr>
                    <td rowspan="2" class="Content" align="left" valign="top">
                        
                            <asp:ContentPlaceHolder ID="ContentPlaceHolder1" runat="server">
                            
                            </asp:ContentPlaceHolder>
                       