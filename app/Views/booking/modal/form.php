<?= $this->section('modals') ?>

<?php 
    $item_name = "booking";
?>
<!-- Delete Modal -->
<div class="modal fade" id="modalForm-<?=$item_name?>" tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">
                    <i class="bi bi-plus mr-2"></i>
                    <?=$modal_title?>
                </h5>
            </div>

            <div class="modal-body">
              <?= view_cell('App\Views\booking\vCell::FormItems',['form_id' =>$form_id]) ?>
            </div>

            <div class="modal-footer">

                <button class="btn btn-secondary" data-bs-dismiss="modal">
                    Cancel
                </button>

                <button type="submit" class="btn btn-success btn-submit" id="btn-submit" form="<?=$form_id?>">
                    <i class="fas fa-save"></i>
                    Simpan
                </button>

            </div>

        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_script') ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Activates all inputs using class="form-control dateIndo"
        new IndoDateRangePicker();
    });


    $(document).on("click", "#btn-edit-<?=$item_name?>", function () {
        // Reset form agar bersih
        $('#<?=$form_id?>')[0].reset();
        $('#<?=$form_id?> #id').val($(this).data('id')); // id dari booking
        $('#<?=$form_id?> #customer_name').val($(this).data('customer_name'));
        $('#<?=$form_id?> #customer_phone').val($(this).data('customer_phone'));
        $('#<?=$form_id?> #destination').val($(this).data('destination'));
        $('#<?=$form_id?> #note').val($(this).data('note'));
        $('#<?=$form_id?> #price_include').val($(this).data('price_include'));
        const inputTanggal = document.querySelector('#date');

        if (inputTanggal && inputTanggal.litepickerInstance) {
            // data.start_date dan data.end_date langsung dioper dari DB (Format: '2026-07-15')
            inputTanggal.litepickerInstance.setDateRange($(this).data('start_date'), $(this).data('end_date'));
        } else {
            // Jika input date biasa/terpisah (misal ada hidden input start & end)
            $('#start_date').val($(this).data('start_date'));
            $('#end_date').val($(this).data('end_date'));
            $('#date').val($(this).data('start_date')+' - '+$(this).data('end_date'));
        }

        if ($('#vehicle_id option').length > 1) {
            // Jika Cell sudah selesai duluan, langsung set nilainya
            $('#vehicle_id').val($(this).data('vehicle_id')).trigger('change');
        } else {
            // Jika Cell belum selesai load, titipkan nilainya di data-pending-val
            $('#vehicle_id').data("pending-val", $(this).data('vehicle_id'));
        }

        $('#<?=$form_id?> #rental_price').val(formatNumber($(this).data('rental_price')));
        
        // Ubah tampilan modal menjadi mode "Tambah"
        $('#modalForm-<?=$item_name?> .modal-header').removeClass('bg-info').addClass('bg-warning');
        $('#modalForm-<?=$item_name?> .modal-title').html('<i class="fas fa-plus me-1"></i> Edit Booking Info');
        
        // Simpan target URL backend untuk insert data
        $('#<?=$form_id?>').data('action-url', '<?= base_url("api/booking/update") ?>');

        $('#modalForm-<?=$item_name?>').modal('show');
    });

    $('#<?=$form_id?>').on('submit', function(e) {
        e.preventDefault(); // Mencegah form melakukan reload halaman formal
        //console.log(getFormData());
        // Mengambil semua data input di dalam form
        var formData = getFormData<?=$form_id?>();

        $.ajax({

            url: $(this).data('action-url'),

            type: "POST",
            dataType: "json",
            data: formData,
            dataType: 'json',
            beforeSend: function(xhr){
                resetValidationError();
                $('#form-overlay').removeClass('d-none');
                $('#btn-submit').prop('disabled', true);
            },

            success: function(response) {

                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: response.message || 'Berhasil!',
                    timer: 1000,
                    showConfirmButton: false
                }).then(function() {
                    $('#<?=$form_id?>')[0].reset();
                    $('#modalForm-<?=$item_name?>').modal('hide'); 
                    executeSuccess();
                }); 

            },

            error: function(xhr){
                // Kasus A: Session habis (401 Unauthorized)
                if (xhr.status === 401) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: "Session Timeout",
                        timer: 1000,
                        showConfirmButton: false
                    }).then(function() {
                        window.location.href = '<?=base_url("/login")?>';
                    }); 
                }

                // Kasus B: Gagal Validasi Input (Biasanya HTTP Status 422 atau 400)
                if (xhr.status === 422 && xhr.responseJSON.errors) {
                    var errors = xhr.responseJSON.errors;

                    // Memetakan error ke masing-masing input field secara dinamis
                    $.each(errors, function(key, val) {
                        $('#' + key).addClass('is-invalid'); // Tambah border merah Bootstrap
                        $('#val-' + key).text(val).addClass('d-block');       // Tampilkan teks error di bawahnya
                        console.log('#val-' + key);
                    });
                } 
                // Kasus C: Server Error / General Error (HTTP Status 500, dll)
                else {
                    var msg = (xhr.responseJSON && xhr.responseJSON.message) 
                            ? xhr.responseJSON.message 
                            : 'Terjadi kesalahan pada server. Silakan coba lagi.';

                    Swal.fire({
                        icon: 'error',
                        title: 'Kesalahan',
                        text: msg || 'terjadi kesalahan',
                        timer: 3000,
                        showConfirmButton: true,
                    });
                
                }
            },
            complete: function(xhr, status){
                $('#form-overlay').addClass('d-none');
                $('#btn-submit').prop('disabled', false);

            },

        });
    });


  </script>
<?= $this->endSection() ?>