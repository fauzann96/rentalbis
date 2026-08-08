<?= $this->section('modals') ?>

<!-- create Modal -->
<div class="modal fade modal-lg" id="<?=$modal_id?>" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
        	
            <div class="modal-header bg-info">
                <h5 class="modal-title">
                    <i class="bi bi-trash mr-2"></i>
                    Create <?= $item_name ?>
                </h5>
            </div>
            
            <?= view_cell('App\Views\trip_report\vCell::form') ?> 

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_script') ?>
	<script>
		$(document).on("click", ".btn-create", function () {
			$("#rental_price").val($(this).data("rental_price"));
			$("#booking_vehicle_id").val($(this).data("booking_vehicle_id"));
			calculateNetTotal();
			const container = document.getElementById('info_section');
		    
		    // 2. Susun template HTML baru untuk info booking
		    const infoHTML = `
		        <div class="card p-3 border-primary shadow-sm">
		            <div class="d-flex justify-content-between align-items-center mb-2">
		                <h5 class="text-primary mb-0">${$(this).data("vehicle_name")}</h5>
		            </div>
		            <hr class="my-2">
		            <div class="row">
		                <div class="col-6 mb-2">
		                    <small class="text-muted d-block">Customer Name</small>
		                    <strong>${$(this).data("customer_name")}</strong>
		                </div>
		                <div class="col-6 mb-2">
		                    <small class="text-muted d-block">Destination</small>
		                    <strong>${$(this).data("destination")}</strong>
		                </div>
		                <div class="col-6">
		                    <small class="text-muted d-block">Dates</small>
		                    <strong>${$(this).data("start_date")} - ${$(this).data("end_date")}</strong>
		                </div>
		                <div class="col-6">
		                    <small class="text-muted d-block">Rental Price</small>
		                    <strong class="text-success">${formatCurrency($(this).data("rental_price"))}</strong>
		                </div>
		            </div>
		        </div>
		    `;
		    
		    // 3. Ganti elemen input lama dengan HTML info booking baru
		    container.innerHTML = infoHTML;
			$("#<?=$modal_id?>").modal("show");

		});

		$('#trip_report_form').on('submit', function(e) {
			e.preventDefault();

			$.ajax({

				url: "<?=base_url().$endpoint?>",
				type: "<?=$endpoint_method?>",
				data: getFormData(),
				dataType: 'json',

				beforeSend: function () {

				  	// Reset status validasi & alert sebelumnya
					$('.form-control').removeClass('is-invalid');
					$('.invalid-feedback').text('');
					$('#error-alert').addClass('d-none');

					// Tampilkan loading overlay & matikan tombol submit
					$('#form-overlay').removeClass('d-none');
					$('#btn-submit').prop('disabled', true);

				},

				success: function (response) {
					$("#<?=$modal_id?>").modal("hide");
					Swal.fire({
						icon: 'success',
						title: 'Berhasil!',
						text: response.message || 'Trip report berhasil ditambahkan.',
						timer: 1000,
						showConfirmButton: false
					}).then(function() {
						$("#<?=$datatable_id?>").DataTable().ajax.reload(null, false); 
					});	

				},

				complete: function () {

				 	$("#btn-submit").prop("disabled", false);

				    // Reset status validasi & alert sebelumnya
				    $('#form-overlay').addClass('d-none');
					$('.form-control').removeClass('is-invalid');
					$('.invalid-feedback').text('');
					$('#error-alert').addClass('d-none');
					document.getElementById('trip_report_form').reset();

				},
				error:function(xhr){
					// Sembunyikan loader & aktifkan kembali tombol
					$('#form-overlay').addClass('d-none');
					$('#btn-submit').prop('disabled', false);

				    // Kasus A: Session habis (401 Unauthorized)
				    if (xhr.status === 401) {
				    	window.location.href = '<?=base_url("/login")?>';
				     	return;
			    	}

			    	// Kasus B: Gagal Validasi Input (Biasanya HTTP Status 422 atau 400)
					if (xhr.status === 422 && xhr.responseJSON.errors) {
						var errors = xhr.responseJSON.errors;

						// Memetakan error ke masing-masing input field secara dinamis
						$.each(errors, function(key, val) {
						$('#' + key).addClass('is-invalid'); // Tambah border merah Bootstrap
						$('#val-' + key).text(val);       // Tampilkan teks error di bawahnya
						});
					} 
			    	// Kasus C: Server Error / General Error (HTTP Status 500, dll)
				    else {
				      	var msg = (xhr.responseJSON && xhr.responseJSON.message) 
				                ? xhr.responseJSON.message 
				                : 'Terjadi kesalahan pada server. Silakan coba lagi.';
					      
					    $('#error-message').text(msg);
				      	$('#error-alert').removeClass('d-none'); // Tampilkan box alert merah di atas form
				    }

				},
			});
		});
	</script>
<?= $this->endSection() ?>