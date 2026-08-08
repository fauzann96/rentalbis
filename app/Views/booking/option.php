
<select class="form-control" id="<?=$id?>" name="<?=$id?>">
  <option>Select Booking</option>
</select>
<span class="invalid-feedback" id="val-<?=$id?>"></span>

<?= $this->section('page_script') ?>

<script>
	$(document).ready(function () {

        loadBookingOptions();
      
    });
	function loadBookingOptions(callback)
    {
        $.ajax({

            url: "<?= base_url($endpoint) ?>",

            type: "GET",

            dataType: "json",

            success: function(response) {

                let html = '<option value="">Select Booking</option>';

                if (response.data && response.data.length > 0) {
                    $.each(response.data, function(index, item) {
                        html += `
                            <option value="${item.id}" data-total_price="${item.total_price}" data-paid="${item.paid}">
                                ${item.start_date} - ${item.end_date} a/n ${item.customer_name} tujuan ${item.destination}
                            </option>
                        `;
                    });

                    // 1. MASUKKAN elemen option-nya terlebih dahulu ke DOM
                    $('#<?= $id ?>').html(html);

                    // 2. SETELAH opsi tersedia, baru cek dan set nilai pending-nya
                    var pendingVal = $('#<?= $id ?>').data("pending-val");
                    if (pendingVal) {
                        $('#<?= $id ?>').val(pendingVal).trigger('change');
                        $('#<?= $id ?>').removeData("pending-val"); // Hapus dari memori
                    }

                } else {
                    $('#<?= $id ?>').html('<option value="" selected disabled>Tidak tersedia</option>');
                }
                            
            }

        });
    }
</script>

<?= $this->endSection() ?>
