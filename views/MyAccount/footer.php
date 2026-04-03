                        <!--------------------
                        START - Color Scheme Toggler
                        -------------------->
                       
                        <!--------------------
                        END - Color Scheme Toggler
                        -------------------->
                    </div>

                </div>
            </div>
        </div>
		<!-- Bootstrap Modal 
<div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="helpModalLabel">Pilot Flow</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <!-- Content from .thumbnail will be inserted here
      </div>
    </div>
  </div>
</div>--->



<script>
$(document).ready(function() {
    $('#openModal').click(function(e) {
        e.preventDefault();
        var content = $('.thumbnail').html(); // Get content from .thumbnail
        $('#helpModal .modal-body').html(content); // Insert into modal
        $('#helpModal').modal('show'); // Show modal
    });
});
/*
document.querySelectorAll('.main-menu > li.has-sub-menu').forEach(item => {
  const submenu = item.querySelector('ul.sub-menu');
  if (!submenu) return;

  let closeTimer;

  function openSubmenu() {
    clearTimeout(closeTimer);
    item.classList.add('open');
    item.classList.remove('open-up');

    // After rendering, check if it overflows viewport
    requestAnimationFrame(() => {
      const rect = submenu.getBoundingClientRect();
      const viewportHeight = window.innerHeight;

      if (rect.bottom > viewportHeight) {
        item.classList.add('open-up');
      }
    });
  }

  function closeSubmenu() {
    closeTimer = setTimeout(() => {
      item.classList.remove('open', 'open-up');
    }, 150); // small delay = no flicker
  }

  item.addEventListener('mouseenter', openSubmenu);
  item.addEventListener('mouseleave', closeSubmenu);

  submenu.addEventListener('mouseenter', openSubmenu);
  submenu.addEventListener('mouseleave', closeSubmenu);
});
*/

</script>

        <div class="display-type"></div>
    </div>
</body>
</html>