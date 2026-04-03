<div class="element-wrapper">
    <div class="element-actions"></div>
    <div class="element-header">Flight Duty</div>
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour"  style="display: none">
            <div class="sHeader2">Pilot Hours - By Regulatory Limits</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotHours" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Previous 3 months</th>
                                <th>Previous 6 months</th>
                                <th>Previous year</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
        
         <div class="section" style="display: none">
            <div class="sHeader2" id="dvActivity">My Activity</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbActivity" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot Name</th>
                                <th>Hours (8hrs) HH:MM</th>
                                <th>Hours (3mos) HH:MM</th>
                                <th>Hours (6mos) HH:MM</th>
                                <th>year HH:MM</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
         
         
         <div class="section" id="dvFlightTimeRemaining"  style="display: none">
            <div class="sHeader2">Flight Time Remaining</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbFlightTimeRem" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot</th>
                                <th>Time Remaining (Most Limiting)</th>
                                <th>Remaining Time</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
         
         <div class="section" id="dvPilotFTCLimit"  style="display: none">
            <div class="sHeader2">Pilot Flight Time Custom Limt</div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:11px">
                    <table id="tbPilotFTCLimit" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                                <th>Pilot</th>
                                <th>Limit</th>
                                <th>Remaining Time</th>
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
    
    var sh_table = '';
    var pq_table = '';
    var ph_table = '';
    var ac_table = '';
    var m_table = '';
    var fr_table = '';
    var cl_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
     $(document).ready(function () {
         if(actype == 1)
         {
             
            loadPilotHoursTable();
            loadRemFlightTable();
         }
         else 
         {
            loadActivityTable();
            loadCustomLimitTable();
         }
         
     });
    
    function loadPilotHoursTable()
     {
         $('#dvPilotHour').show();
            $('#tbPilotHours').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/getPilotHours_req";
            ph_table = $("#tbPilotHours").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'pilotname' },
            { data: 'TmTFtime'},
            { data: 'SmTFtime'},
            { data: 'OyTFtime'}
            ]

        });
    }
    
    //tbActivity
      
    function loadActivityTable()
     {
            $('#dvActivity').show();
            $('#tbActivity').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/getActivity_req";
            ac_table = $("#tbActivity").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'pilotname' },
            { data: 'EhTFtime'},
            { data: 'TmTFtime'},
            { data: 'SmTFtime'},
            { data: 'OyTFtime'}
            ]

        });
    }
    
    function loadRemFlightTable()
    {
        $('#dvPilotFTCLimit').show();
        $('#tbPilotFTCLimit').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetAllPilotLimits_req";
            fr_table = $("#tbPilotFTCLimit").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'PilotName' },
            { data: 'LimitType'},
            { data: 'HoursLeft'}
            ]

        });
    }
    
    function loadCustomLimitTable()
    {
        //cl_table
        $('#dvFlightTimeRemaining').show();
        $('#tbFlightTimeRem').DataTable().clear().destroy();
            var lurl = "<?php echo base_url(); ?>MyAccount/GetAllPilotLimits_req";
            cl_table = $("#tbFlightTimeRem").DataTable({
            "bRetrieve": true,
            
            searching: false, "bLengthChange": false,"bInfo": false,
            pagingType: "simple","pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
            { data: 'PilotName' },
            { data: 'LimitType'},
            { data: 'HoursLeft'}
            ]

        });
    }
</script>