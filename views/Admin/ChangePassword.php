<?php $aircrafts='selected' ?>
<div class="element-wrapper">
    <div class="element-header">Manage Contact Us</div>
    <div class="element-box">
    <div class="form-desc">
        Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
    </div>
        
        <div class="row">
            <div class="col-md-6">
                <div class="form-group">
                    <label for=""> Password </label>
                    <input class="form-control" placeholder="Password" type="password" id="password" name="password">
                </div>
                 <div class="form-group">
                    <label for=""> Confirm Password </label>
                    <input class="form-control" placeholder="Confirm Password" type="password" id="confirm" name="confirm">
                </div>
                <div class="form-buttons-w">
                    <div class="col-md-12" style="padding-bottom:7px">
                        <button type="button" class="btn btn-outline-info fullwidth" id="btnUpdate" onclick="changePassword()">Save</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6"></div>
        </div>      
    </div>
</div>


<script type="text/javascript">

    
    function changePassword()
    {
        if($('#password').val() != $('#confirm').val() )
        {
            swal('Password does not match, please check the fields');
            return false; 
        }
        
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url(); ?>Admin/doChangePassword',
            data: {password: $('#password').val(), confirm: $('#confirm').val() },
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