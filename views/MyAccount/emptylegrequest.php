<style> 

    .table tfoot th, .table thead th {
    font-size: 0.53rem;
}
.full-width{
    width: 100% 
}
</style>
<div class="element-wrapper">
    <div class="element-actions"></div>
    <!--<div class="element-header">PUBLISH EMPTY LEGS</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section">
            <div class="sHeader2">Publish Empty Leg</div> 
            <div class="sBody">
                <form id="frmEmptyLeg" action="" method="post">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row" style="padding-left:10px">
                                <label class="col-md-4">Aircraft: </label>
                                <div class="col-md-8">
                                    <?php echo $AircraftType ?>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row" style="padding-right:15px" >
                                <label class="col-md-4">Leaving From:  <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txFrom" name="txFrom" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row"  style="padding-left:10px">
                                <label class="col-md-4">Destination: <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txDest" name="txDest" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row"  style="padding-right:15px">
                                <label class="col-md-4">Leaving: <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="dtLeavingAt" name="dtLeavingAt" class="form-control single-daterange2" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row"  style="padding-left:10px">
                                <label class="col-md-4">Phone: <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="text" id="txPhone" name="txPhone" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row"  style="padding-right:15px">
                                <label class="col-md-4">Seats Available: <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="number" id="txSeats" name="txSeats" class="form-control" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group row"  style="padding-left:10px">
                                <label class="col-md-4">Trip Cost: <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <input type="number" id="txCost" name="txCost" class="form-control" />
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group row"  style="padding-right:15px">
                                <label class="col-md-4">Notes: <span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <textarea class="form-control" id="txNotes" name="txNotes"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="padding-left: 10px">
                        <div class="col-md-2">
                            <button class="btn btn-primary full-width" type="button" onclick="Save()">Save</button>
                        </div>
                        <div class="col-md-2">
                            <a class="btn btn-danger full-width" href="<?php echo base_url(); ?>/MyAccount/FlightScheduleLogBook">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
         
        
         <div class="section">
            <div class="sHeader2">Published Empty Legs</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:9px">
                    <table id="tbPublished" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Aircraft</th>
                                <th>Date / Time</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Initials</th>
                                <th>Capacity</th>
                                <th>Cost</th>
                                <th>Booked Status</th>
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
         
         <div class="section">
            <div class="sHeader2">Requested Empty Legs</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:9px">
                    <table id="tbRequested" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Aircraft</th>
                                <th>Date / Time</th>
                                <th>From</th>
                                <th>To</th>
                                <th>Cost</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone #</th>
                                <th># of People</th>
                                <th>Booked Status</th>
                                <!--<th></th>-->
                                <th></th>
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
    
    var pb_table = '';
    var rq_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadPublishedTable();
         loadRequestedTable();
     });
    
    function loadPublishedTable()
    {
        var atype = $('#drpAircraftType :selected').val();
        $('#tbPublished').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getEmptyLeg_req?type="+atype;
        pb_table = $("#tbPublished").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
                { 
                    data: 'preferedaircrafttype',
                    "render":function(data)
                    {
                        switch(data)
                        {
                            case 1:
                                return 'Single Engine';
                                break;
                            case 2:
                                return 'Light Twin';
                                break;
                            case 3:
                                return 'Jet';
                                break;
                            default:
                                return 'Any';
                                break;
                        }
                    }
                },
                { 
                    data: 'date',
                    "render":function(data, type, full)
                    {
                        return moment(data).format('MM/DD/YYYY') + ' ('+full['time']+')';
                    }
                },
                { data: 'aircraftsource'},
                { data: 'aircraftdestination'},
                { data: 'pilotid'},
                { data: 'aircraftcapacity'},
                { data: 'aircraftmoney'},
                { 
                    data: 'isbooked',
                    'render':function(data)
                    {
                        if(data==='1')
                        {
                            return 'Yes';
                        }
                        return 'No';
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Delete('+data+')">Delete</span>';
                        }
                    }
                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Edit('+data+')">Edit</span>';
                        }
                    }
                }
            ]

        });
    }
    
    function loadRequestedTable()
    {
        var atype = $('#drpAircraftType :selected').val();
        $('#tbRequested').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getEmptyLegRequest_req?type="+atype;
        rq_table = $("#tbRequested").DataTable({
            //"bRetrieve": true,
            searching: false, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
                { 
                    data: 'preferedaircrafttype',
                    "render":function(data)
                    {
                        switch(data)
                        {
                            case 1:
                                return 'Single Engine';
                                break;
                            case 2:
                                return 'Light Twin';
                                break;
                            case 3:
                                return 'Jet';
                                break;
                            default:
                                return 'Any';
                                break;
                        }
                    }
                },
                { 
                    data: 'date',
                    "render":function(data, type, full)
                    {
                        return moment(data).format('MM/DD/YYYY') + ' ('+full['time']+')';
                    }
                },
                { data: 'aircraftsource'},
                { data: 'aircraftdestination'},
                { data: 'aircraftmoney'},
                { data: 'custname'},
                { data: 'custemail'},
                { data: 'custphno'},
                { data: 'custpplno'},
                { 
                    data: 'isbooked',
                    'render':function(data)
                    {
                        if(data==='1')
                        {
                            return 'Yes';
                        }
                        return 'No';
                    }
                },
//                {
//                    data: 'id',
//                    "render":function(data)
//                    {
//                        if(actype !== 4 && actype !== 5)
//                        {
//                            return '<span class="btn btn-link"  onclick="Schedule('+data+')">Schedule</span>';
//                        }
//                    }
//                },
                {
                    data: 'id',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="DeleteReq('+data+')">Delete</span>';
                        }
                    }
                }
            ]

        });
    }
    function Delete(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to delete this item?')=== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/DeleteEmptyLeg/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record deleted successfully");
                    pb_table.ajax.reload();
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
    
    function DeleteReq(id)
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        if(confirm('Are you sure you want to delete this item?')=== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>MyAccount/DeleteELegRequested/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record deleted successfully");
                    rq_table.ajax.reload();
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
    function Save()
    {
        if('<?php echo $_SESSION['AccountType']?>'===5)
        {
            swal('Only View Operation is Allowed For FAA User.');
            return; 
        }
        
        //Verify input 
        if($('#txFrom').val() === '')
        {
            swal('Please input Leaving from');
            return; 
        }
        if($('#txDest').val() === '')
        {
            swal('Please input Destination');
            return; 
        }
        if($('#txPhone').val() === '')
        {
            swal('Please input Phone');
            return; 
        }
        if($('#txSeats').val() === '')
        {
            swal('Please input Available Seats');
            return; 
        }
        if($('#txCost').val() === '')
        {
            swal('Please input Cost');
            return; 
        }
        
        
        var raw = $('#frmEmptyLeg').serializeArray({ checkboxesAsBools: true });
        
        var frmData = {};
        $.each(raw, function (key, input) {
            frmData[input.name] =  input.value;
        });
        
            //Send data
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>MyAccount/SaveEmptyLeg',
            data: frmData,
            success: function (response) {
                $("#loaderwrapper").hide();
                if(response === 'Success')
                {
                    swal('Empty Leg request saved');
                    pb_table.ajax.reload();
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
    
    function clearField()
    {
        $('#txFrom').val('');
        $('#txDest').val('');
        $('#txPhone').val('');
        $('#txSeats').val('');
        $('#txCost').val('');
        $('#txNotes').val('');
        $('#txNotes').text('');
    }
</script><?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

