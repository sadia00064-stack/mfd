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
        padding: 10px;
        padding-top: 20px
    }
</style>
<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    <h6 class="element-header">
        Manage Alerts
    </h6>
    <div class="element-box">
        <div class="form-desc">
            <legend><span>Flight Alerts Setup</span></legend>
                <ol style="color: black">
                    <li>Select the alerts you wish to receive by checking the appropriate box</li>
                    <li>Select the method to receive your alerts (i.e. <strong>cell phone or email address</strong>)</li>
                    <li>Enter the email address or cell number for receiving alerts</li>
                    <li>Click the <strong>Add button</strong></li>
                    <li>Once the address has been added to our system, you will receive a <strong>verification message</strong> to the address you submitted</li>
                    <li><strong>Reply</strong> to the verification message to validate the submitted address</li>
                </ol>
        </div>
        <div class="dvSection">
            
            <form method="post" action="" id="frmAddAlert" name="frmAddAlert" style='padding-bottom: 40px'>
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group row">
                            <label for="" class="col-md-12"> Alert Type: </label>
                        </div>

                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">
                            <input type="checkbox" value="21" id="chbAircraft" name="chbAircraft" title='Alerts the pilot and/or operator when items entered into "Aircraft Status" page are due.'  /> &nbsp;&nbsp; Aircraft Status
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">
                            <input type="checkbox" value="31"  id="chbQualification" name="chbQualification" title='Alerts operator and/or pilot when flight/duty times are approaching.' />&nbsp;&nbsp; Pilot Qualification
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">
                            <input type="checkbox" value="61"  id="chbCurrency" name="chbCurrency" title='Alerts operator and/or pilot when currency items are approaching.' />&nbsp;&nbsp; Currency Items
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group row">
                            <label for="" class="col-md-12">Message Type:</label>
                        </div>

                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">
                            <input type="radio" id="rdEmail" name="rdMessageType" value="email"  /> &nbsp;&nbsp; Email Address
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">
                            <input type="radio" id="rdPhone" name="rdMessageType" value="phone" />&nbsp;&nbsp; Cell Phone
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group row">
                            
                        </div>
                    </div>
                </div>
                 <div class="row" id="dvEmail">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4" id="lblEmail">Email Address:</label>
                            <div class="col-md-8">
                                <input type="text" id="txEmail" name="txEmail" class="form-control" />
                            </div>
                        </div>

                    </div>
                   
                </div>
                 <div class="row" id="dvPhone" style="display: none; padding-right: 10px">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4" id="lblEmail">Cell Number:</label>
                            <div class="col-md-8">
                                <input type="text" id="txNumber" name="txNumber" class="form-control" />
                            </div>
                        </div>

                    </div>
                   
                     
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label for="" class="col-md-4" id="lblEmail">Carrier:</label>
                            <div class="col-md-8">
                               <?php echo $Carrier ?>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <div class="col-md-4"></div>
                            <div class="col-md-6">
                                <input type="button" value="Add Alert" class="btn btn-outline-info" onclick="AddAlert()">
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                    </div>
                </div>
            </form>
            
                
        <div class="table-responsive" style="font-size:0.9rem">
            <table id="tbAlert" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                 <thead class="theader" style="background-color: #1977cc;color: white;">
                     <tr>
                         <th></th>
                         <th></th>
                         <th>Alert Email</th>
                         <th>Alert Type</th>
                         <th>When Alerted</th>
                         <th>Status</th>
                         <th>Verification</th>
                         <th></th>
                     </tr>
                 </thead>
                 <tbody></tbody>
             </table>
         </div>
        </div>
        
        
    </div>
</div>

<script type="text/javascript">
    
    var a_table = "";
    
    $(document).ready(function () {
        loadAlertTable();
        $("#rdEmail").attr('checked', true);
         $('input[name=rdMessageType]').change(function() {
            var selected = $("input:radio[name='rdMessageType']:checked").val();
            //dvPhone
            $('#dvPhone').hide();
            $('#dvEmail').hide();
            if(selected === 'email')
            {
                $('#dvEmail').show();
                
            }
            else 
            {
                $('#dvPhone').show();
            }
        });
        
    });
    function loadAlertTable()
    {
        $('#tbAlert').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>OperatorAdmin/GetAlerts_req";
        a_table = $("#tbAlert").DataTable({
           //"bRetrieve": true,
           searching: false, "bLengthChange": false,"bInfo": false,
           "pageLength": 25,paging: true,
           "sAjaxSource": lurl,
           
            "order": [[ 0, 'desc' ]],
           "aoColumns": [
               { data: 'id'},
               { 
                    data: 'id',
                    "render":function(data){
                            return '<span class="btn btn-link"  onclick="Delete('+data+')">Delete</span>';
                    }
               },
               { data: 'alertemail'},
               { 
                   data: 'alerttype', 
                   "render":function(data)
                   {
                       switch(data)
                       {
                           case '11':
                               return 'Flight Monitoring Alerts';
                               break;
                           case '21':
                               return 'Aircraft Status Alerts';
                               break;
                           case '31':
                               return 'Pilot Qualification Alerts';
                               break;
                           case '41':
                               return 'OverDue Aircraft Alert';
                               break;
                           case '61':
                               return 'Currency Items Alert';
                               break; 
                           case '51':
                               return 'Auto Import Alert';
                               break;
                           default:
                               return 'None';
                               break;
                               
                       }
                   }
               },
               { 
                   data: 'whenalert',
                   "render":function(data)
                   {
                       if(data != '' && data != null)
                       {
                            return moment(data).format('MM/DD/YYYY HH:mm');
                       }
                       return '';
                   }
               },
               { 
                   data: 'active',
                   "render":function(data)
                   {
                       if(data === '1')
                       {
                           return '<span class="text-success">Active</span>';
                       }
                       return '<span class="text-danger">Inactive</span>';
                   }
               },
               { 
                   data: 'verified',
                   "render":function(data)
                   {
                       if(data === '1')
                       {
                           return '<span class="text-success">Complete</span>';
                       }
                       return '<span class="text-danger">Incomplete</span>';
                   }
               },
               {
                   data: 'id',
                   "render":function(data, type, full)
                   {
                       return '<span class="btn btn-link"  onclick="Edit('+data+')">Edit</span>';
                   }
               }
           ]

       });
    }
    
    function AddAlert()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
      
        if( $('#chbAircraft').is(":checked") === false &&  $('#chbQualification').is(":checked") === false
                && $('#chbCurrency').is(":checked") === false)
        {
            swal('Please select an alert type');
            return; 
        }
        
        
        var mtype = $("input:radio[name='rdMessageType']:checked").val();
        if(mtype === 'email' && $('#txEmail').val() === '')
        {
            swal('Please input email address');
            return; 
        }
        
        
        if(mtype === 'phone' && ( $('#txNumber').val() === '' || $('#drpCarrier').val() === '-1' ) )
        {
            swal('Please input Cell Number / Carrier');
            return; 
        }
        
         var frmData = {};
        var p_info = $('#frmAddAlert').serializeArray({ checkboxesAsBools: true });
        $.each(p_info, function (key, input) {

             frmData[input.name] = input.value;

        });
        console.log(frmData);
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveAddAlert',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record added ssuccessfully');
                    a_table.ajax.reload();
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
    
    function Delete(id)
    {
        
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to delete this record?') === false)
        {
            return; 
        }
        
             //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>OperatorAdmin/DeleteAlert/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record deleted successfully!');
                    a_table.ajax.reload();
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
    
    function Edit(id)
    {
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/GetEditAlert/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                
                $('#mdEdit').html(response);
                $('#mdEdit').modal('show');
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }
</script>