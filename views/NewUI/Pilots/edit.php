<?php
$baseUrl = base_url();
?>
<!-- Scripts must load before EditPilot (it uses jQuery, Dropzone, etc.) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="<?php echo $baseUrl; ?>assets/bower_components/moment/moment.js"></script>
<link href="<?php echo $baseUrl; ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet">
<script src="<?php echo $baseUrl; ?>assets/bower_components/bootstrap-daterangepicker/daterangepicker.js"></script>
<link href="<?php echo $baseUrl; ?>assets/bower_components/dropzone/dist/dropzone.css" rel="stylesheet">
<script src="<?php echo $baseUrl; ?>assets/bower_components/dropzone/dist/dropzone.js"></script>
<link href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
<script src="<?php echo $baseUrl; ?>assets/sweetalert2/dist/sweetalert2.min.js"></script>

<!-- Page header -->
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <a href="<?php echo base_url('MyAccount/Pilots'); ?>" class="btn btn-ghost-secondary btn-icon mb-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 12l14 0" /><path d="M5 12l6 6" /><path d="M5 12l6 -6" /></svg>
                </a>
                <div class="page-pretitle">Pilots</div>
                <h2 class="page-title">Edit Pilot</h2>
            </div>
        </div>
    </div>
</div>

<!-- Page body: existing EditPilot form -->
<div class="page-body">
    <div class="container-xl">
        <?php
        $editData = [];
        foreach (['Pilot','FlightLimit','PilotMedical','PilotLogin','PilotCheckList','AdminFiles','MedicalFrequency'] as $k) {
            if (isset($$k)) $editData[$k] = $$k;
        }
        $this->load->view('MyAccount/Pilots/EditPilot', $editData);
        ?>
    </div>
</div>

<script>
$(function() {
    $('[data-dismiss="modal"]').attr('data-bs-dismiss', 'modal').removeAttr('data-dismiss');
    $('[data-toggle="modal"]').attr('data-bs-toggle', 'modal').removeAttr('data-toggle');
    $('[data-target]').each(function(){ var t=$(this).attr('data-target'); if(t){ $(this).attr('data-bs-target', t).removeAttr('data-target'); } });
});
</script>
