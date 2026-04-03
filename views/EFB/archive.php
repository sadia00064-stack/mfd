<div class="element-wrapper">

     <div class="element-header"><?php echo render_breadcrumbs($breadcrumbs); ?></div>
    <div class="element-actions"></div>
    <!--<div class="element-header">Training / Quals</div>-->
    
    <div class="element-box-tp">        
        
         <div class="section" id="dvPilotHour">
            <!---<div class="sHeader2">Sent Messages</div>-->
                
            <div class="sBody">

                 <div class="table-responsive" style="font-size:11px">
      
				
	<table id="tbMessages" width="100%" class="table table-striped table-lightfont tbMessages" style="width: 100%;border-color: #1977cc;border-style: solid;border-width: 1px;">
                      <thead class="theader" style="background-color: #1977cc;color: white;">
                            <tr>
                               
                                <th>Date </th>
                                <th>Pilot Name</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>File</th>
                                
                            </tr>
                        </thead>
						<tbody>
					
 </tbody></table>
                </div>
            </div>
        </div>
        
    </div>
</div>
<script type="text/javascript">
    
    var ac_table = '';
    var actype = <?php echo $_SESSION['AccountObject']['accounttype'] ?>;
	
	
 function loadMessages()
    {
        $('#tbMessages').DataTable().clear().destroy();
        var lurl = "<?php echo base_url(); ?>EFB/listMessages/";
        ac_table = $("#tbMessages").DataTable({
            //"bRetrieve": true,
            searching: true, "bLengthChange": false,"bInfo": false,
            "pageLength": 25,paging: true,
            "sAjaxSource": lurl,
            "aoColumns": [
               {
                    data: '_date',
                    "render":function(data)
                    {
                        return moment(data).format("MM/DD/YYYY");
                    }
                },
                { data: 'pilotid'},
				 { data: 'subject'},
                { data: 'message',
				
				"render":function (data)
				{
					 var maxLength = 50; // Set your maximum length here
                var content = data;

                if (content.length > maxLength) {
					//console.log('dd');
                    // Truncate the text and add "more" link
                    var truncatedText = content.substr(0, maxLength) + '...<span  onclick="show(this)" class="more">More</span>';
                   



					return '<div class="content"><p class="teaser">'+truncatedText+'</p>'+'<p class="complete" style="display:none;">'+data+'<span  onclick="less(this)" class="more">less</span></p>  </div>';
					
				}
				else 
					
					return '<p class="more-content">'+data+'</p>';
				}
				
				},
               { data: '_file',
			    "render": function (data, type, full) {
					console.log(data);
					url="<?=site_url();?>"+data;
					if(data!=null)
					return '<a href="'+url+'" target="_blank">view</a>';
				return '';
				
				}
				/* 
				"render":function (data)
				{
					if(data!=null)
					return '<a href="<?=site_url()?>'+data+'">View</a>';
				} */
			   }
				
                /* {
                    data: 'id',
                    "render":function(data)
                    {
                        return '<span class="btn btn-link" onclick="Delete('+data+')">Delete</span>'; 
                    }
                } */
            ]

        });
    }
$(document).ready(function () {
		loadMessages();
		     $('.more').on('click', function () {
                alert('Span clicked!'); // Replace this with your actual functionality
            });
      /*   $(".more").on('click', function () {
			console.log('d');
    $(this).text("less..").siblings(".complete").show();    
}) */
});
function show(clickedElement)
{
	   var $content = $(clickedElement).closest('.content');
            $content.find('.teaser').hide();
            $content.find('.complete').show(); 
	
}
function less(clickedElement)
{
	   var $content = $(clickedElement).closest('.content');
            $content.find('.teaser').show();
            $content.find('.complete').hide(); 
	
}

	    function Delete(id)
    {
        if(actype != '1' )
        {
            swal('Only View Operation is Allowed For FAA and Maintenance User.');
            return; 
        }
        
        if(confirm('Are you sure you want to proceed? ')== false)
        {
            return; 
        }
        $("#loaderwrapper").show();
        $.ajax({
            type: 'GET',
            url: '<?php echo base_url(); ?>EFB/DeleteMessage/'+id,
            data: {},
            success: function (response) {
                if(response === 'Success')
                {
                    swal("Message deleted successfully");
                    ac_table.ajax.reload();
                }
                else
                {
                    swal(response);
                }
                $("#loaderwrapper").hide();

            },
            error: function (response) {

                $("#loaderwrapper").hide();
                swal(response);
            }
        });
    }    
    
	
</script>
 <style>
      .more{
		  color:blue;
	  }

        .more-link {
            cursor: pointer;
            color: blue;
            text-decoration: underline;
        }
    </style>