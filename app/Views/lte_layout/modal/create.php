<?= $this->section('modals') ?>


<!-- Delete Modal -->
<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        	
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus mr-2"></i>
                    <?=$modal_title?>
                </h5>
            </div>

	            <div class="modal-body">
	            </div>

	            <div class="modal-footer">

	                <button class="btn btn-secondary" data-bs-dismiss="modal">
	                    Cancel
	                </button>

	                <button type="submit" class="btn btn-success" id="btnSubmit">
	                    <i class="fas fa-save"></i>
	                    Delete
	                </button>

	            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_script') ?>
	<script>
		$(document).on("click", ".btn-create", function () {

			$("#delete_id").val($(this).data("id"));
			$("#createModal").modal("show");

		});

		$("#btnSubmit").click(function (e) {
			e.preventDefault();

			

		});
	</script>
<?= $this->endSection() ?>