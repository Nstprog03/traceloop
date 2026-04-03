<div class="modal fade" id="snapshotmodal" tabindex="-1" aria-modal="true" role="dialog">
    <div class="modal-dialog  modal-dialog-centered modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="request_title">Take <spane id="title_type"></span> Snapshot</h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<form action="" method="post" id="">
				<div class="modal-body">
					<div class="row">
						<div class="col-md-6">
							<div id="my_camera" class="camera_img"></div>                          
						</div>
	
						<div class="col-md-6">
							<div class="snapshotpicshow" style="margin-top:45px">
								<div id="results" src=""></div> 
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-danger" onClick="close_snapshot()">Close</button>
					<button type="button" class="btn btn-secondary" onClick="clear_capture()">Clear</button>
					<button type="button" class="btn btn-success" onClick="take_snapshot()">Take Snapshot</button>
					<!-- <button type="button" class="btn btn-success" onClick="save_snapshot()">Save</button> -->
				</div>
			</form>
		</div>
	</div>
</div>
