<style> 

    .table tfoot th, .table thead th {
    font-size: 0.8rem;
}
.full-width{
    width: 100% 
}

</style>

<div class="element-wrapper">
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
      <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
   
    
    <div class="element-box-tp">        
        
         <div class="section">
            <div class="sHeader2">New</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmLegType" action="" method="post">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Leg Type <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txLegType" name="txLegType" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-8">Do you need to track/calculate Pilot Duty Time for this leg type? <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-4">
                                    <select id="drpTrack" name="drpTrack" class="form-control">
                                        <option value="Yes">Yes</option>
                                        <option value="No">No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="bluebtn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddLegType()">
                    </div>
                </form>
            </div>
        </div>
         
        
         <div class="section">
            <div class="sHeader2">View/Edit</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.9rem">
                    <table id="tbLegType" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Type</th>
                                <th>Need Pilot Duty Time tracking</th>
                                <th>Source</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
        
    </div>
</div>
<script type="text/javascript">
    
    var lt_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadLegType();
     });
     
     
     function loadLegType()
     {
         $('#tbLegType').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>OperatorAdmin/GetLegTypes_req";
        lt_table = $("#tbLegType").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": true,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
                { data: 'legtype'},
                { data: 'pilotdutytracking'},
                { data: 'source'},
                {
                    data: 'source',
                    "render":function(data, type, full)
                    {
                        if(data==='Admin')
                        {
                            if(full['opactive'] == 1)
                            {
                                return '<span class="btn btn-link"  onclick="ChangeStatus('+full['id']+',0)">Deactivate</span>';
                            }
                            return '<span class="btn btn-link"  onclick="ChangeStatus('+full['id']+', 1)">Activate</span>';
                        }
                        else 
                        {
                            var btn = '<span class="btn btn-link"  onclick="Edit('+full['id']+')">Edit</span>'+
                                    ' <span class="btn btn-link"  onclick="Delete('+full['id']+')">Delete</span>';
                            return btn; 
                        }
                    }
                }
            ]

        });
     }
     
     function ChangeStatus(id, tp)
     {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
             //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/ChangeLegTypeStatus',
            data: {id:id, type:tp},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record updated successfully!');
                    lt_table.ajax.reload();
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
        
        if(confirm('Are you sure you want to delete this record?') == false)
        {
            return; 
        }
        
             //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>OperatorAdmin/DeleteLegType/'+id,
            data: {},
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record deleted successfully!');
                    lt_table.ajax.reload();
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
    function AddLegType()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }

        if($('#txLegType').val() === '')
        {
            swal('Please input a legtype');
            return; 
        }
        
        var raw = $('#frmLegType').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>OperatorAdmin/SaveAddLegType',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Leg Type added successfully!');
                    lt_table.ajax.reload();
                    clearField();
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
            url: '<?php echo base_url(); ?>OperatorAdmin/GetLegTypeEdit/'+id,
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
    function clearField()
    {
        $('#txPosition').val('');
    }
</script>