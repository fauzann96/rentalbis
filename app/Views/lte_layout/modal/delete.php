<?= $this->section('modals') ?>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        	
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="bi bi-trash mr-2"></i>
                    Delete confirmation !
                </h5>
            </div>

            <div class="modal-body">

                <input type="hidden" id="delete_id">

                <p class="mb-2">
                    Are you sure you want to delete this <?= $item_name ?>?
                </p>

                <table class="table table-sm table-borderless">
                	<?php
                		foreach ($review_table as $key => $value) {
                			?>
                	<tr>
                        <th width="35%"><?= $key ?></th>
                        <td id="<?=$value?>">-</td>
                    </tr>		
                			<?php
                		}
               		?>
                    
                </table>

                <div class="alert alert-warning mb-0">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <?= $warning ?? 'This action cannot be undone.'?>
                    
                </div>

            </div>

            <div class="modal-footer">

                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button class="btn btn-danger" id="btnDelete">
                    <i class="fas fa-trash"></i>
                    Delete
                </button>

            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_script') ?>
	<script>
		$(document).on("click", ".btn-delete", function () {
			<?php 
				foreach ($review_table as $key => $value) {
					?>
					$("#<?=$value?>").text($(this).data("<?=$value?>"));
					<?php
				}
			 ?>

			$("#delete_id").val($(this).data("id"));
			$("#deleteModal").modal("show");

		});

		$("#btnDelete").click(function (e) {
			e.preventDefault();

			let id = $("#delete_id").val();

			$.ajax({

				url: "<?=base_url().$endpoint?>",
				type: 'POST',
				data: {
					'id' : id,
				},
				dataType: 'json',

				beforeSend: function () {

				  $("#btnDelete")
				      .prop("disabled", true)
				      .html('<i class="fas fa-spinner fa-spin"></i> Deleting...');

				},

			success: function (res) {

			  	if (res.status) {

			      	$("#deleteModal").modal("hide");

			      	Swal.fire({
						icon: 'success',
						title: 'Berhasil!',
						text: res.message || 'Berhasil Menghapus',
						timer: 1000,
						showConfirmButton: false
					}).then(function() {
						try{
							$("#<?=$datatable_id?>").DataTable().ajax.reload(null, false);
						}catch{

						}
						try{
							<?=$on_success ?? ''?>
						}
						catch{}
					});	             

			  } else {

			      alert(res.message);

			  }

			},

			complete: function () {

			  $("#btnDelete")
			      .prop("disabled", false)
			      .html('<i class="fas fa-trash"></i> Delete <?= $item_name ?>');

			},
			error:function(xhr){
			Swal.fire({
			    icon:'error',
			    title:'Error',
			    text:'Failed to delete <?= $item_name ?>'
			});
			},

			});

		});
	</script>
<?= $this->endSection() ?>