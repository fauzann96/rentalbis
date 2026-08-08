<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

<div class="row">
  <div class="col-md-8 offset-md-2">
    <!-- Tambahkan class 'overlay-wrapper' agar loader bisa menutupi card saat submit -->
    <div class="card card-primary overlay-wrapper">
		<div class="card-header">
			<h3 class="card-title"><i class="fas fa-user-plus mr-2"></i> Edit Pengeluaran</h3>
		</div>
      
  		<?= view_cell('App\Views\general_expense\vCell::form') ?> 
    </div>
  </div>
</div>

<?= $this->endSection() ?> <!-- end content section -->

<!-- Page specific script -->
<?= $this->section('page_script') ?>

	<script>
		$(document).ready(function() {
			loadGeneralExpense();

		});	

		function loadGeneralExpense(argument) 
		{
        $.ajax({

          url: "<?= site_url('api/general-expense/show') ?>/" + "<?=$id?>",

          type: "GET",

          dataType: "json",
          beforeSend: function(xhr){
						// Tampilkan loading overlay & matikan tombol submit
						$('#form-overlay').removeClass('d-none');
						$('#btn-submit').prop('disabled', true);
          },

          success: function(response) {

            let data = response.data;

            $('#id').val(data.id);

            $('#name').val(data.name);

            $('#seat_capacity').val(data.seat_capacity);

            $('#seat_configuration').val(data.seat_configuration);

          },

          error: function(xhr) {
            let response = JSON.parse(xhr.responseText);
	        	let html = '';
	        	html = response.message;
	        	$.each(response.errors,function(key,value){
	        		html += key+' : '+value;
	        	});

            Swal.fire({
              icon: 'error',
              title: xhr.status,
              html: html,
            }).then(() => {
              window.location.href = "<?=base_url('/vehicle-type')?>";
            });
          },
          complete: function(xhr, status){
						$('#form-overlay').addClass('d-none');
			    	$('#btn-submit').prop('disabled', false);

          },

        });
    	}	

		$('#general_expense_form').on('submit', function(e) {
				e.preventDefault(); // Mencegah form melakukan reload halaman formal

				// Reset status validasi & alert sebelumnya
				$('.form-control').removeClass('is-invalid');
				$('.invalid-feedback').text('');
				$('#error-alert').addClass('d-none');

				// Tampilkan loading overlay & matikan tombol submit
				$('#form-overlay').removeClass('d-none');
				$('#btn-submit').prop('disabled', true);

				// Mengambil semua data input di dalam form
				var formData = getFormData();

				$.ajax({
					url: '<?=base_url("/api/general-expense/update")?>', // Ganti dengan URL endpoint API backend-mu
					type: 'POST',
					data: formData,
					dataType: 'json',

					// SKENARIO 1: SUKSES (Server merespon 200 OK / 201 Created)
					success: function(response) {
						// Contoh menggunakan SweetAlert2 bawaan AdminLTE
						Swal.fire({
							icon: 'success',
							title: 'Berhasil!',
							text: response.message || 'Pengeluaran baru berhasil ditambahkan.',
							timer: 1000,
							showConfirmButton: false
						}).then(function() {
							// Redirect kembali ke halaman utama tabel user
							window.location.href = '<?=base_url("/general-expense")?>'; 
						});	
					},

				  // SKENARIO 2: GAGAL (Server merespon 400, 422, 500, dll)
				  	error: function(xhr, status, error) {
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
				  	}
				});
			});

	</script>

<?= $this->endSection() ?>
