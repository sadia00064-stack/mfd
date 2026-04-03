<style> 
    .section{
        width:100%;
    }
	.edit-label{
		    position: absolute;
    top: 15px;
    left: 20px;
    float: none;
    z-index: 999;
    color: #111;
    opacity: 1;
    text-shadow: none;
    font-weight: bold;
	}
</style>

<div class="modal-dialog modal-centered" role="document" style="max-width: 800px;">
    <div class="modal-content text-center">
	
        <button aria-label="Close" class="close" data-dismiss="modal" type="button"><span class="close-label">Close Window</span><span class="os-icon os-icon-close"></span></button>
        <div class="onboarding-content with-gradient" style="    padding: 60px 30px;">
            <h4 class="onboarding-title">
                Attached Documents
            </h4>
            
            <?
			
    $count=1;
    if (!empty($files)) {
      
        foreach ($files as $file) {
            echo "<li>$count - <a href='assets/EFB/" . base_url($file['url']) . "' target='_blank'>" . $file['filename'] . "</a></li>";
        
		$count++;
		}
        echo "</ul>";
    } else {
        echo "<p>No files found for this customer.</p>";
    }
			
			?>
       </div>
</div>