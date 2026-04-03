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
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdAdjust" role="dialog">
    </div>
    <div aria-hidden="true" class="onboarding-modal modal fade animated" id="mdEdit" role="dialog">
    </div>
    
    <div class="element-actions"></div>
    <div class="element-header">Manage Directories</div>
    
    <div class="element-box-tp">        
        <div style="padding-top: 10px; padding-bottom: 20px">
			<input type="button" value="Add Directory" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="$('#dvDirectory').slideToggle(700);">
		</div>
         <div class="section" id="dvDirectory" style="display:none">
            <div class="sHeader2">New Directory</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmDirectory" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Directory Name <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txDirectoryName" name="txDirectoryName" max-lenght="10" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Description </label>
                                <div class="col-md-8">
                                    <textarea class="form-control" id="txDescription" name="txDescription"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddDirectory()">
                    </div>
                </form>
            </div>
        </div>
         
        
        
         <div class="section">
            <div class="sHeader2">Directory List</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="tbDirectories" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th></th>
                                <th>ID</th>
                                <th>Directory Name</th>
                                <th>Date Created</th>
                                <th>Edit</th>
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
<style>
	td.details-control {
    background: url('https://raw.githubusercontent.com/DataTables/DataTables/1.10.7/examples/resources/details_open.png') no-repeat center center;
    cursor: pointer;
}
tr.shown td.details-control {
    background: url('https://raw.githubusercontent.com/DataTables/DataTables/1.10.7/examples/resources/details_close.png') no-repeat center center;
}
	</style>
<script type="text/javascript">
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadDirectories();
     });
    /*
	const childFormat = function(d) {
				var html = '<table class="cell-border child-dataTable" cellpadding="5" cellspacing="0" width="100%"><thead><tr><th>Pilot Name</th><th width="20px"></th></tr></thead><tbody>';
					html += '<tr><td>jj</td><td>dd</td><td class="dt-center editor-edit"><i class="fa fa-pencil-square-o"></i></td></tr>';
					var pilotDetails='';
					  $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/GetFilesByDirectory_req/'+d.id,
            data: {},
            success: function (response) {
                //$("#loaderwrapper").hide();
                 pilotDetails = $.parseJSON(response);
			
				console.log(pilotDetails);
				 for (var i = 0; i < pilotDetails.length; ++i) {
					 
					 console.log( pilotDetails[i].firstname );
		html += '<tr><td>' + pilotDetails[i].firstname + '</td><td>' + pilotDetails[i].firstname + '</td><td class="dt-center editor-edit"><i class="fa fa-pencil-square-o"></i></td></tr>';
		
		} 
				html += 'd</tbody></table>';
			    return html;
                
            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
		
			  /*   if ( typeof d.child === 'object' ) {
				    for (const rdata in d.child) {
				    	html += '<tr><td>' + d.child[rdata]["range"] + '</td><td>' + d.child[rdata]["client"] + '</td><td class="dt-center editor-edit"><i class="fa fa-pencil-square-o"></i></td></tr>';
				    }
				} */
				
		//		html += 'd</tbody></table>';
			//    return html;
                
                
			//}
		 
		 
	 
//	  vent listener for opening and closing details
    $('#tbDirectories').on('click', 'td.details-control', function () {
        var tr = $(this).closest('tr');
        var row = ac_table.row(tr);

        if (row.child.isShown()) {
            // This row is already open - close it
            row.child.hide();
            tr.removeClass('shown');
        } else {
            // Open this row
             format(row.child);
            tr.addClass('shown');
        }
    });

    function format(callback) {
        $.ajax({
        url:'<?php echo base_url(); ?>EFB/GetFilesByDirectory_req/6',
        dataType: "json",
        complete: function (response) {
            var data = JSON.parse(response.responseText);
            console.log(data);
                var thead = '',  tbody = '';
                for (var key in data[0]) {
                    thead += '<th>' + key + '</th>';
                }
               
				
			//	pilotDetails = $.parseJSON(response);
			
				///console.log(pilotDetails);
				 for (var i = 0; i < data.length; ++i) {
					 
					 console.log( data[i].firstname );
		tbody += '<tr><td>' + data[i].firstname + '</td><td>' + data[i].firstname + '</td><td class="dt-center editor-edit"><i class="fa fa-pencil-square-o"></i></td></tr>';
		
		} 
		
            callback($('<table>' + thead + tbody + '</table>')).show();
        },
        error: function () {
            $('#output').html('Bummer: there was an error!');
        }
    });
    }


     function loadDirectories()
    {
        $('#tbDirectories').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/GetDirectoryList_req";
        ac_table = $("#tbDirectories").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
			       {
				     "className":      'details-control',
                "orderable":      false,
                "data":           null,
                "defaultContent": ''
				
				  /*  data:'id',
				    "render":function(data)
                    {
                   return '<span class="details-control">t</span>';
					} */
            },
                { data: 'id'},
                { data: 'directoryname'},
                {
                    data: 'datecreated',
                    "render":function(data)
                    {
                        return moment(data).format("MM/DD/YYYY");
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        return '<a href="<?=base_url();?>/EFB/files?id='+data+'">Manage Files</a><span class="btn btn-link" onclick="Edit('+data+')">Edit</span>'; 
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
    
    /*    $('#tbDirectories tbody').on('click', 'td.details-control', function () {
			        var tr = $(this).closest('tr');
			        var row = ac_table.row( tr );
			 
			        if ( row.child.isShown() ) {
			            row.child.hide();
			            tr.removeClass('shown');
			        } else {
			        	row.child( childFormat(row.data()) ).show();
			            tr.addClass('shown');
			        }
			    });
				 */
    function AddDirectory()
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        //Verify input 
        if($('#txDirectoryName').val() == '')
        {
            swal('Please input the directory name');
            return; 
        }

        
        
        var frmData = $('#frmDirectory').serializeArray({ checkboxesAsBools: true });
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/SaveAddDirectory',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Directory added successfully');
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
    

    function Edit(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>EFB/GetDirectoryEdit/'+id,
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
    function Delete(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        if(confirm('Deleting this directory will remove all the files within. Are you sure you want to proceed? ')== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/DeleteDirectory/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Directory deleted successfully");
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
        $('#txDirectoryName').val('');
        $('#txDescription').val('');
    }
</script>