<script src="<?php echo base_url() ?>assets/js/main.js" type="text/javascript"></script>
<style> 
    .section{
        width:100%;
    }
	@media screen and (min-width: 780px) {
    .modal-dialog {
       max-width: 950px;
    }
   
}
.badge {
    font-size: 0.7rem;
    vertical-align: middle;
}
</style>

<div class="modal-dialog modal-centered" role="document" style="">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
              
            </h4>
			<p>Pilot/users automatically receive the files in the directory when signing in with the Apple app.To download files with the browser sign in with the Pilot account.</p>
            
             <div class="element-box-tp">        
        <div style="padding-top: 10px; padding-bottom: 20px">
				 <div class="text-center">
    <input type="button" value="Assign Pilot"
           class="btn btn-outline-info mr-2"
           onclick="$('#dvDirectory').slideToggle(700);">

    <input type="button" value="Invite via Email"
           class="btn btn-outline-secondary"
           onclick="$('#dvInvite').slideToggle(700);">
</div>
		</div>
         <div class="section" id="dvDirectory" style="display:none">
            <div class="sHeader2">New Record</div> 
            <div class="sBody" style="padding: 15px 20px;">
                <form id="frmDirectory" action="" method="post">
                    <div class="row">
                        <!---<div class="col-md-6">
                            <div class="form-group row">
                                <label class="col-md-4">Select Directory<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
								
                                    <?php //echo $dirs; ?>
                                </div>
                            </div>
                        </div>---> <input type="hidden" id="drpDirectory" name="drpDirectory" value="<?=$dirID?>">
                        <div class="col-md-12">
                            <div class="form-group row">
                                <label class="col-md-4">Select Pilot<span class="text-danger" style="display:none;">*</span></label>
                                <div class="col-md-8">
                                    <?php echo $Pilots; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div style="padding-top: 20px">
                        <input type="button" value="Save" class="btn btn-outline-info" style="display: block; margin: 0 auto;" onclick="AddAssignment()">
                    </div>
                </form>
            </div>
        </div>
         
          <div class="section" id="dvInvite" style="display:none">
    <div class="sHeader2">Invite User via Email</div>
    <div class="sBody" style="padding: 15px 20px;">
        <form id="frmInvite">
            <input type="hidden" name="directory_id" value="<?=$dirID?>">

            <div class="form-group row">
                <label class="col-md-4">Email Address</label>
                <div class="col-md-8">
                    <input type="email" name="invite_email" id="invite_email"
                           class="form-control" placeholder="user@example.com">
                </div>
            </div>

            <div class="text-center pt-3">
                <input type="button" value="Send Invite"
                       class="btn btn-outline-info"
                       onclick="SendInvite()">
            </div>
        </form>
    </div>
</div>
        
         <div class="section">
            <div class="sHeader2">Folder Assignment 

 </div>
                
            <div class="sBody">
                 <div class="table-responsive" style="font-size:0.8rem">
                    <table id="activityLogTable" width="100%" class="table table-striped table-lightfont" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                        <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                              <!---  <th></th>--->
                               
                                <th>Date</th>
              <th>User / Email</th>
              <th>Access Type</th>
              <th>Activity</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        
        
    </div>
        </div>
    </div>
</div>
