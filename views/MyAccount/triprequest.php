<style> 

    .table tfoot th, .table thead th {
    font-size: 0.7rem;
}
</style>
<div class="element-wrapper">
    <div class="element-actions"></div>
    <!--<div class="element-header">TRIP REQUEST</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section">
            <div class="sHeader2">Trip Requests</div>
                
            <div class="sBody">
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row" style="padding-left:10px">
                            <label class="col-md-4">Preferred Aircraft:</label>
                            <div class="col-md-8">
                                <?php echo $AircraftType ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary" onclick="loadActivityTable()">Filter List</button>
                    </div>
                    <div class="col-md-4">
                    </div>
                </div>
                 <div class="table-responsive" style="font-size:0.9rem">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Aircraft Type</th>
                                <th>Leaving On</th>
                                <th>Leaving From</th>
                                <th>Going To</th>
                                <th>Email</th>
                                <th>No of Passengers</th>
                                <th>NOTES</th>
                                <th></th>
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
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         loadActivityTable();
     });
    
    function loadActivityTable()
    {
        var atype = $('#drpAircraftType :selected').val();
        $('#tbActivity').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>MyAccount/getTripRequest_req?type="+atype;
        ac_table = $("#tbActivity").DataTable({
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
                    data: 'leavingat',
                    "render":function(data)
                    {
                        return moment(data).format('MM/DD/YYYY');
                    }
                },
                { data: 'depart'},
                { data: 'destination'},
                { data: 'emailto'},
                { data: 'noofpassengers'},
                { 
                    data: 'notes',
                    "render":function(data)
                    {
                        if(data !== "")
                        {
                            return '<img src="<?php echo base_url(); ?>assets/img/Notes.jpg" />';                           
                        }
                        else 
                        {
                            return "";
                        }
                    }
                },
                {
                    data: 'scheduleflightid',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Schedule('+data+')">Schedule It</span>';
                        }
                    }
                },
                {
                    data: 'scheduleflightid',
                    "render":function(data)
                    {
                        if(actype !== 4 && actype !== 5)
                        {
                            return '<span class="btn btn-link"  onclick="Archive('+data+')">Delete It</span>';
                        }
                    }
                }
            ]

        });
    }
    
    function Archive(id)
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
            url: '<?php echo base_url(); ?>MyAccount/DelLogbook/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Record deleted successfully");
                    //ac_table.ajax.reload();
                    loadActivityTable();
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
    
</script><?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

