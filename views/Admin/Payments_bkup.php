<?php $orders='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage Payments</div>
    <div class="element-box">
    <div class="form-desc">
        Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
    </div>
           <div class="table-responsive" style="font-size:11px">
               <table id="tbOrders" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>REF #</th>
                                <th>CUSTID</th>
                                <th>EMAIL</th>
                                <th>AMOUNT</th>
                                <th>CURRENCY</th>
                                <th>DESCRIPTION</th>
                                <th>DATE</th>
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
        var lurl = "<?php echo base_url(); ?>Admin/getPayments_req";
        o_table = $("#tbOrders").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "order": [[ 0, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
            { data: 'refid' },
            { data: 'custid' },
            {
                "data": 'email'
            },
            {
                "data": 'amount'
            },
            {
                "data": 'currency'
            },
            {
                "data": 'description'
            },
            { 
                data: 'datefetched', 
                render: function(data)
                {
                    return moment(data).format('MM/DD/YYYY');
                }
            }
            ]

        });

    });
</script>