<?php $aircrafts='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage Aircrafts</div>
    <div class="element-box">
    <div class="form-desc">
        Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
    </div>
           <div class="table-responsive" style="font-size:11px">
               <table id="tbAircrafts" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>COMPANY</th>
                                <th>FIRST NAME</th>
                                <th>LAST NAME</th>
                                <th>CUST ID</th>
                                <th>AIRCRAFT REG. NO.</th>
                                <th>TYPE</th>
                                <th>DATE CREATED</th>
                                <th>STATUS</th>
                                <th>ACTION</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                </table>
            </div>
    </div>
</div>


<script type="text/javascript">
    var o_table = "";
    $(document).ready(function () {
        $('#tbAircrafts').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Admin/getAircrafts_req";
        o_table = $("#tbAircrafts").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "order": [[ 6, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
            { data: 'companyname' },
            { data: 'firstname' },
            { data: 'lastname' },
            { data: 'custid' },
            { data: 'aircrafttailnumber' },
            { data: 'aircraft_type' },
            { data: 'datecreated' },
            {
                "data": 'active',
                "render": function (data) {
                    if(data == 1)
                    {
                        return 'Active';
                    }
                    return '<span class="text-danger">InActive</span>';
                }
            },
            {
                "data": 'active',
                "render": function (data, type, full) {
                    if(data == 1)
                    {
                        return '<a href="#" onclick="setStatus(1, '+full['id']+')">Disable</a>';
                    }
                    return '<a href="#" onclick="setStatus(0, '+full['id']+')">Enable</a>';
                }
            }
            ]

        });

    });
    
    
    function setStatus(d, id)
    {
        var msg = d == 0?"Are you sure you want to activate this aircraft?":"Are you sure you want to Disable this aircraft?";
        
        if(!confirm(msg))
        {
            return false;
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/SetAircraftStatus',
            data: {flag:d, id:id},
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal('Record updated successfully');
                    o_table.ajax.reload();
                }
                else {
                    $("#loaderwrapper").hide();
                    swal(response);
                }
            },
            error: function () {

                $("#loaderwrapper").hide();
                swal('Unable to update record, please try again');
            }
        });

        
    }
</script>