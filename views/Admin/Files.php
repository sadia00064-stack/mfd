<?php

    $Fields = array(
        'pilot_details'=>'Pilot Details',
        'initial_hire'=>'Initial New Hire Training',
        'dir_of_safety'=>'Director of Safety Qualifications Forms',
        'dir_of_operations'=>'Director of Operations Qualifications Forms',
        'chief_pilot'=>'Chief Pilot Qualifications Forms',
        'dir_of_maintenance'=>'Director of Maintenance Qualifications Forms',


        'pil_duty_assignment'=>'Pilot Duty Assignment',
        'rec_training'=>'Recurrent Training',
        'rec_checking'=>'Recurrent Checking (.293/.297/.299)',
        'flight_instructor'=>'Flight Instructor/Check Pilot',
        'hamzat'=>'HAZMAT'
    );
?>
<div class="element-wrapper">
    <div class="element-header">Manage Files</div>
    <div class="element-box">
        <div class="form-desc">
            Welcome <code>Admin</code> Login IP: <code> <?php echo $_SESSION['AdminObject']['lastloginip'] ?> </code> Login Times: <code><?php echo $_SESSION['AdminObject']['logintimes'] ?></code>
        </div>

            <?php
                $cnt = 0;
                echo '<div class="row">';
                foreach (get_object_vars($files) as $name => $value) {
                    if($name =='id'){
                        continue;
                    }
                    $cnt++;
                ?>
                <div class="col-md-6">
                    <label style="font-size: 17px; font-weight: bold"><?php echo $Fields[$name] ?> </label>
                    <?php echo !empty($value) ? ' (<a href="'.base_url().'assets/adminfiles/'.$value.'"><small>'.$value.'</small></a>) ' : '<small> (No File) </small>' ?><br />
                    <input type="file" id="<?php echo $name ?>" name="<?php echo $name ?>" />
                    <button class="btn btn-outline-info" onclick="uploadFile('<?php echo $name ?>')">Upload</button>
                </div>
            <?php
                    if($cnt>=2 && $cnt%2 ==0){
                        echo '</div> <br /> <hr /> <br /> <div class="row">';
                    }
                }
                echo '</div>'
            ?>
        </div>
    </div>
</div>


<script type="text/javascript">

    function uploadFile(name)
    {

        //Add files and manaullay add form data
        var frmData = new FormData();
        var files = $("#"+name).get(0).files;
        if(files.length == 0){
            swal('Please select a file to upload');
            return;
        }

        //Add file to form data
        frmData.append(name, files[0]);
        frmData.append('field', name);
        frmData.append('id', <?php echo $files->id ?>);

        //Send data to server
        $("#loaderwrapper").show();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url() ?>/Admin/UploadFile',
            data: frmData,
            processData: false,
            contentType: false,
            enctype: 'multipart/form-data',
            success: function (response) {
                if (response == "Success") {
                    $("#loaderwrapper").hide();
                    swal("Success", 'File Uploaded successfully', 'success').
                    then( res => {
                        console.log('got here')
                        window.location.reload(false)
                    })
                }
                else {
                    $("#loaderwrapper").hide();
                    swal("Status",response,"info");
                }
            },
            error: function () {
                $("#loaderwrapper").hide();
                swal("Error", 'Unable to upload file, please try again', "error");
            }
        });


    }
</script>