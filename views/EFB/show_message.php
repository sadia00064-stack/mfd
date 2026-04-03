
<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
              View Details
            </h4>
            </div>
			 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> Message</label>
                            <div class="col-md-8">
                               <?php echo($messages[0]->message);?>
                            </div>
                        </div>
                    </div>
                    </div>
					 <div class="row">
                    <div class="col-md-6">
                        <div class="form-group row">
                            <label class="col-md-4"> File</label>
                            <div class="col-md-8">
                               <?php if($messages[0]->_file!="")echo('<a target="_blank" href="'.site_url().''.$messages[0]->_file.'">view</a>');?>
                            </div>
                        </div>
                    </div>
                    </div>
            </div>
            </div>