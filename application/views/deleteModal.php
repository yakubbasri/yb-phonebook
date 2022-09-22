<form method="post" action="<?php echo base_url().'index.php/Contact_Controller/deleteContact'?>">
<div class="modal fade" id="modalDeleteContact">
        <div class="modal-dialog">
          		<div class="modal-content">
            		<div class="modal-header">
              			<h4 class="modal-title">DELETE Contact</h4>
              				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                			<span aria-hidden="true">&times;</span>
             				</button>
            		</div>
		            <div class="modal-body">
		            	<h5 style="color: red">Are you sure to delete this contact? </h5>
		            	<input type="hidden" name="contact_id" id="contact_id">
		            </div>
		            <div class="modal-footer justify-content-between">
		              <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
		              <button type="submit" class="btn btn-success">Confirm</button>
		            </div>
		          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- /.modal -->
</form>