<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

<div class="row">
  <div class="col-md-8 offset-md-2">
    <!-- Tambahkan class 'overlay-wrapper' agar loader bisa menutupi card saat submit -->
    <div class="card card-primary overlay-wrapper">
		<div class="card-header">
			<h3 class="card-title"> Edit Booking</h3>
		</div>
      
  		<?= view_cell('App\Views\booking\vCell::form') ?> 
    </div>
  </div>
</div>

<?= $this->endSection() ?> <!-- end content section -->

<!-- Page specific script -->
<?= $this->section('page_script') ?>

	<script>

	$(document).ready(function() {
		loadBookingDataToForm();
	});


	function loadBookingDataToForm() {
  // Tampilkan loader jika ada (opsional)
  
	    $.ajax({
	        url: "<?=base_url()?>api/booking/show/" + <?=$id?>, // Sesuaikan dengan route CI4 kamu
	        type: "GET",
	        dataType: "json",
	        success: function(response) {
	            if (response.status) {
	                let data = response.data;

	                // 1. Load Data Input Standar
	                $('#customer_name').val(data.customer_name);
	                $('#customer_phone').val(data.customer_phone);
	                $('#destination').val(data.destination);
	                $('#notes').val(data.notes);
	                $('#price_included').val(data.price_included);

	                const inputTanggal = document.querySelector('#date');

									if (inputTanggal && inputTanggal.litepickerInstance) {
									    // data.start_date dan data.end_date langsung dioper dari DB (Format: '2026-07-15')
									    inputTanggal.litepickerInstance.setDateRange(data.start_date, data.end_date);
									} else {
	                    // Jika input date biasa/terpisah (misal ada hidden input start & end)
	                    $('#start_date').val(data.start_date);
	                    $('#end_date').val(data.end_date);
	                    $('#date').val(`${data.start_date} - ${data.end_date}`);
	                }

	                // 3. Load Data Tabel Kendaraan (Looping Array Vehicles)
	                let vehicleRows = '';
	                let totalHarga = 0;

	                if (data.vehicles && data.vehicles.length > 0) {
	                    $.each(data.vehicles, function(index, vehicle) {
	                        totalHarga += parseFloat(vehicle.price);
	                        
	                        vehicleRows += `
	                            <tr class="vehicle-row" data-id="${vehicle.id}">
	                                <td>${index + 1}</td>
	                                <td>${vehicle.name}</td>
	                                <td>Rp ${formatNumber(vehicle.price)}</td>
	                                <td>
	                                    <button type="button" class="btn btn-sm btn-danger btn-hapus-vehicle" onclick="removeVehicleRow(this)">Hapus</button>
	                                </td>
	                            </tr>
	                        `;
	                    });
	                    
	                    // Masukkan baris ke dalam tabel sebelum baris Total Price
	                    $('#tblVehicles_body').html(vehicleRows);
	                } 

	                // Update teks total harga
	                $('#total_price_label').text('Rp ' + formatNumber(totalHarga));

	            } else {
	                alert('Gagal mengambil data: ' + response.message);
	            }
	        },
	        error: function(xhr, status, error) {
	            console.error(xhr.responseText);
	            alert('Terjadi kesalahan sistem saat me-load data.');
	        }
	    });
	}

	</script>

<?= $this->endSection() ?>
