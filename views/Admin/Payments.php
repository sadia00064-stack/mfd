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
                                
                                <th>Company Name</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Invoice</th>
                                <th>Date</th>
                               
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
		
				// Add custom sorting logic for MM/DD/YYYY format
$.fn.dataTable.ext.type.order['date-us-pre'] = function (data) {
    if (!data) return 0; // Handle null or empty values
    const parsedDate = moment(data, 'MM/DD/YYYY');
    return parsedDate.isValid() ? parsedDate.valueOf() : 0;
};



//        $('#tbOrders').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>Admin/getPayments_req";
        o_table = $("#tbOrders").DataTable({
            "bRetrieve": true,
            //"bProcessing": true,
            "sAjaxSource": lurl,
            "order": [[ 3, 'desc' ]],
            "pageLength": 25,
            "aoColumns": [
            {
                "data": 'companyname'
            },{
                "data": 'custName'
            },
            {
                "data": 'custEmail'
            },
            {
                "data": 'invoice'
            },
            { 
                data: '_date', 
					  "targets": [3], // Replace with the index of your date column
            "type": 'date-us', // Use the custom sorting type
                render: function(data)
                {
                    return moment(data).format('MM/DD/YYYY');
                }
            }
            ]

        });

    });
</script>