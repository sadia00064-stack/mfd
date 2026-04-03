<?php $orders='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage Orders</div>
    <div class="element-box">
    <div class="form-desc">
        Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
    </div>
           <div class="table-responsive" style="font-size:11px">
               <table id="tbOrders" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>ORDER ID</th>
                                <th>CUSTID</th>
                                <th>NAME</th>
                                <th>ADDRESS</th>
                                <th>PHONE</th>
                                <th>EMAIL</th>
                                <th>SIGN UP FEE</th>
                                <th>MONTHLY PAYMENT</th>
                                <th>SUBSCRIPTION ID</th>
                                <th>FROM IP</th>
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
//        $('#tbOrders').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Admin/getOrders_req";
        o_table = $("#tbOrders").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
            { data: 'id' },
            { data: 'custid' },
            {
                "data": 'firstname',
                "render": function (data, type, full) {
                    var dt =  (data ==null?'':data) + 
                            (full['lastname'] == null?'': ' ' + full['lastname']);
                    return dt; 
                }
            },
            {
                "data": 'address1',
                "render": function (data, type, full) {
                    var dt = (data==null?'':data) + 
                            ', ' +(full['address2']==null?'':full['address2']) 
                            + (full['city']==null?'':(' <br /> '+ full['city']))+
                             (full['state'] == null?'':(', ' + full['state'])) +
                            (full['zip'] == null?'': ' ' + full['zip']);
                    return dt; 
                }
            },
            { data: 'phone' },
            { data: 'email' },
            {
                "data": 'aimresponsecode',
                "render": function (data, type, full) {
                    var dt = '';
                    if(data==1)
                    {
                        return parseFloat(full['totalamount']).toFixed(2);
                    }
                    return '<span class="text-danger">Unpaid</span>';
                }
            },
            {
                "data": 'subscriptionid',
                "render": function (data, type, full) {
                    var dt = '';
                    if(data==0)
                    {
                        return '<span class="text-danger">'+ parseFloat(full['monthamount']).toFixed(2) + '</span>';
                    }
                    return parseFloat(full['monthamount']).toFixed(2);
                }
            },
            { 
                data: 'subscriptionid',
            
                "render": function (data) {
                    if(data==0)
                    {
                        return '<span class="text-danger">Unpaid</span>';
                    }
                    return data;
                }
            },
            { data: 'loginip' }
            ]

        });

    });
</script>