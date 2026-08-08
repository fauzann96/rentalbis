<div class="row">
    <div class="col-6">
        <?= view_cell('App\Views\vehicle_type\VehicleTypeCell::Options') ?> 
    </div>
    <div class="col-6">
        <select class="form-control" id="<?=$id?>" name="<?=$id?>" required>
            <option>Select Vehicle</option>
        </select>
        <span class="invalid-feedback" id="val-<?=$id?>"></span>
    </div>
</div>

<span class="invalid-feedback" id="val-<?=$id?>"></span>

<?= $this->section('page_script') ?>

<script>
	$(document).ready(function() {

        // Deteksi perubahan pada dropdown Tipe Kendaraan
        $('#vehicle_type_id').on('change', function() {
            var typeId = $(this).val(); // Mengambil ID tipe yang dipilih
            var vehicleSelect = $('#<?=$id?>');

            // 1. Reset dropdown kendaraan ke kondisi awal
            vehicleSelect.html('<option value="" selected disabled>Loading...</option>');

            // Jika user memilih opsi yang valid
            if (typeId) {
                $.ajax({
                    url: '<?= base_url($endpoint) ?>/' + typeId, // Ganti dengan endpoint API backend-mu
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        // 2. Kosongkan tulisan "Loading..."
                        vehicleSelect.html('<option value="" selected disabled>Select Vehicle</option>');
                        
                        // 3. Masukkan data dari server ke dalam dropdown via perulangan (loop)
                        if (response.data && response.data.length > 0) {
                            $.each(response.data, function(key, vehicle) {
                                vehicleSelect.append(`<option value="${vehicle.id}">${vehicle.name}</option>`);
                            });
                            // Aktifkan kembali dropdown jika data tersedia
                            vehicleSelect.prop('disabled', false); 
                            var pendingVal = vehicleSelect.data("pending-val");
                            if (pendingVal) {
                                vehicleSelect.val(pendingVal).trigger('change');
                                vehicleSelect.removeData("pending-val"); // Clean it up from memory
                            }
                        } else {
                            vehicleSelect.html('<option value="" selected disabled>Tidak ada armada tersedia</option>');
                        }
                    },
                    error: function(xhr) {
                        console.error("Gagal memuat data kendaraan:", xhr.responseText);
                        vehicleSelect.html('<option value="" selected disabled>Error loading data</option>');
                    }
                });
            }
        });

    });
</script>

<?= $this->endSection() ?>
