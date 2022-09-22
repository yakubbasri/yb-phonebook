<form name="formEdit" onsubmit="return validateFormEdit()" class="form-horizontal" style="max-width:450px;" method="post" action="<?php echo base_url().'index.php/Contact_Controller/updateContact'?>">
	<div class="modal fade" id="modal-view-contact" style="display: none;">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">CONTACT DETAIL</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
			              	<div class="form-group">
			                    <label>Name</label>
			                    	<div class="test">
			                        <input type="text" class="form-control" name="nama" required>
			                    	</div>
			                </div>

			                <input type="hidden" name="contactID">
			                
			                <div class="form-group">
								<label>Phone</label>
									<div class="phone-list">

									    <!-- <div id="response"></div> -->

										<div class="input-group phone-input" id="inputPhone">
											
												<!-- <input type="text" class="form-control" name="phone" required> -->
											
										</div>
										
								</div>
								<button type="button" class="btn btn-success btn-sm btn-add-phone"><i class="nav-icon fas fa-plus"></i> Add Phone</button>

										<!-- <ul id="myList"></ul> -->
								
							</div>
			                
		            </div>
		            <div class="modal-footer justify-content-between">
		              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		              <button type="submit" class="btn btn-success">Update</button>
		            </div>
		          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
</form>

<script type="text/javascript">

	function validateFormEdit(){

    // var type = document.forms["formEdit"]["type[]"].value;
    var type = $('#inputPhone #type').val();
    // var test=2;

    if (type == "" ) {
         alert("Please choose phone type");
         return false;
    	}
        
	}
</script>