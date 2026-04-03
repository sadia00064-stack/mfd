<style> 

    .table tfoot th, .table thead th {
    font-size: 0.7rem;
}
.full-width{
    width: 100% 
}
.btn-link{
    font-size: 12px
}
</style>

<div class="element-wrapper">
    <div class="element-actions"></div>
    <div class="element-header">Directory Assigment</div>
    
    <div class="element-box-tp">        
        <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add Record" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvDirectory').slideToggle(700);">
		</div>
         <div class="section" id="dvDirectory" style="display:none">
            <div class="sHeader2">New Record</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmDirectory" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Select Directory<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $dirs; ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Select Pilot<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Pilots; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddAssignment()">
                    </div>
                </form>
            </div>
        </div>
         
        
        
         <div class="section">
            <div class="sHeader2">Directory Assignment Listings</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                                <th>ID</th>
                                <th>Directory Name</th>
                                <th>Pilot Name</th>
                                <th>Date Assigned</th>
                                <th>Delete</th>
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
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadAssignment();
     });
    
	  
     function loadAssignment()
    {
        $('#tbDirectories').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/GetDirectoryAss_req";
        ac_table = $("#tbDirectories").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
                { data: 'id'},
                { data: 'directoryname'},
                { data: 'pilotname'},
                {
                    data: 'dateassigned',
                    "render":function(data)
                    {
                        return moment(data).format("MM/DD/YYYY");
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        return '<span class="btn btn-link" onclick="Delete('+data+')">Delete</span>'; 
                    }
                }
            ]

        });
    }
    
    
    function AddAssignment()
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        //Verify input 
        if($('#drpDirectory :selected').val() == '')
        {
            swal('Please select  a directory');
            return; 
        }
        if($('#drpPilot :selected').val() == '-1')
        {
            swal('Please select  a pilot');
            return; 
        }

        var frmData = $('#frmDirectory').serializeArray({ checkboxesAsBools: true });
        frmData.push({ name: 'dname', value:$('#drpDirectory :selected').data('drname') });
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/SaveDirectoryAssignment',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Record added successfully');
                    ac_table.ajax.reload();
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
    

    function Delete(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        if(confirm('Are you sure you want to proceed? ')== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/DeleteDirAssignment/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("record deleted successfully");
                    ac_table.ajax.reload();
                }
                else
                {
                    swal(response);
                }
                $("#loaderwrapper").hide();

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }    
    
    function clearField()
    {
    }
</script>