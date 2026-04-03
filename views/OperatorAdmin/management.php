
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
        <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
    
    <div class="element-box">
       
    
            
            <form id="frmProfile" name="frmProfile" action="" method="post">
           
          <div class="dvSection">
                <legend><span>Director of Operations</span></legend>
                 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> First Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txFirstName1" value="<?php echo $doo[0]->firstname ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Last Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txLastName1" value="<?php echo $doo[0]->lastname ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
				      <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Phone: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txPhone1" value="<?php echo $doo[0]->phone ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Email: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txEmail1" value="<?php echo $doo[0]->email ?>" />
                            </div>
                        </div>
                    </div>
                </div> <input type="hidden" id="doo" name="doo" value="<?php echo $doo[0]->id ?>" />
				        </div>
              <div class="dvSection">
                <legend><span>Chief Pilot </span></legend>
                 <div class="row"><input type="hidden" id="cp" name="cp" value="<?php echo $cp[0]->id ?>" />
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> First Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txFirstName2" value="<?php echo $cp[0]->firstname ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Last Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txLastName2" value="<?php echo $cp[0]->lastname ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
				      <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Phone: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txPhone2" value="<?php echo $cp[0]->phone ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Email: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txEmail2" value="<?php echo $cp[0]->email ?>" />
                            </div>
                        </div>
                    </div>
                </div>
				        </div>
						
						<div class="dvSection">
                <legend><span>Director of Maintenance</span></legend>
                 <div class="row">
                    <div class="col-md-6"><input type="hidden" id="dom" name="dom" value="<?php echo $dom[0]->id ?>" />
                        <div class="form-group row">
                            <label for="" class="col-md-4"> First Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txFirstName3" value="<?php echo $dom[0]->firstname ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Last Name: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txLastName3" value="<?php echo $dom[0]->lastname ?>" />
                            </div>
                        </div>
                    </div>
                </div>
                
				      <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Phone: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txFirstName" name="txPhone3" value="<?php echo $dom[0]->phone ?>" />
                            </div>
                            
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4"> Email: </label>
                            <div class="col-md-8">
                                <input type="text"  class="form-control" id="txLastName" name="txEmail3" value="<?php echo $dom[0]->email ?>" />
                            </div>
                        </div>
                    </div>
                </div>
				        </div>
                
                 <div style="padding-top: 20px">
                    <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="SaveProfile()">
                </div>
                
            </form>

        
    </div>
</div>

<script type="text/javascript">
    
    var a_table = "";
    
    $(document).ready(function () {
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
        
        var raw = $('#frmProfile').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveStaff',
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