<form name="formTambah" onsubmit="return validateForm()" class="form-horizontal" style="max-width:450px;" method="post" action="<?php echo base_url().'index.php/Contact_Controller/proses_tambahContact'?>">
	<div class="modal fade" id="modal-default">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">CREATE NEW CONTACT</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
			              	<div class="form-group">
			                    <label>Name</label>
			                        <input type="text" class="form-control" name="nama" required>
			                </div>

			                <div class="form-group">
								<label>Phone</label>
									<div class="phone-list">
										<div class="input-group phone-input">
											<span class="input-group-btn">
												<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><span class="type-text">Type</span> <span class="caret"></span></button>
												<ul class="dropdown-menu" role="menu">
													<li><a class="changeType" href="javascript:;" data-type-value="Home">Home</a></li>
													<li><a class="changeType" href="javascript:;" data-type-value="Mobile">Mobile</a></li>
													<li><a class="changeType" href="javascript:;" data-type-value="Fax">Fax</a></li>
													
												</ul>
											</span>
											<input type="hidden" id="type" name="type[]" class="type-input" value="" required />
											<input type="text" name="phone[]" class="form-control" placeholder="eg. 0137384901" onkeypress="return onlyNumberKey(event)" required />
										</div>
									<button type="button" class="btn btn-success btn-sm btn-add-phone"><i class="nav-icon fas fa-plus"></i> Add Phone</button>
								</div>
								
							</div>
			                
		            </div>
		            <div class="modal-footer justify-content-between">
		              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		              <button type="submit" class="btn btn-success">Submit</button>
		            </div>
		          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
</form>

<script type="text/javascript">

	function validateForm(){

    var type = $('#type').val();

    if (type == "") {
         alert("Please choose phone type");
         return false;
    	}
        
	}

	//Only number can be fill in phone number input
	function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }

	$(function(){
			$(document.body).on('click', '.changeType' ,function(){
				$(this).closest('.phone-input').find('.type-text').text($(this).text());
				$(this).closest('.phone-input').find('.type-input').val($(this).data('type-value'));
			});
			
			$(document.body).on('click', '.btn-remove-phone' ,function(){
				$(this).closest('.phone-input').remove();
			});
			
			
			$('.btn-add-phone').click(function(){

				var index = $('.phone-input').length + 1;
				
				$('.phone-list').append(''+
					'<div class="tests">'+
						'<div class="input-group phone-input">'+
							'<span class="input-group-btn">'+
								'<button type="button" class="btn btn-default dropdown-toggle" data-toggle="dropdown" aria-expanded="false"><span class="type-text">Type</span> <span class="caret"></span></button>'+
								'<ul class="dropdown-menu" role="menu">'+
									'<li><a class="changeType" href="javascript:;" data-type-value="Home">Home</a></li>'+
									'<li><a class="changeType" href="javascript:;" data-type-value="Mobile">Mobile</a></li>'+
									'<li><a class="changeType" href="javascript:;" data-type-value="Fax">Fax</a></li>'+
									
								'</ul>'+
							'</span>'+
							'<input type="text" name="phone[]" class="form-control" placeholder="eg. 0137384901" onkeypress="return onlyNumberKey(event)" required/>'+
							'<input type="hidden" id="type" name="type[]" class="type-input" value="" required />'+
							'<span class="input-group-btn">'+
								'<button class="btn btn-danger btn-remove-phone" type="button"><i class="nav-icon fas fa-times"></i></button>'+
							'</span>'+
							'</div>'+
						'</div>'
				);

			});
			
		});
</script>