
<select class="form-control" id="<?=$id?>" name="<?=$id?>" required>
  <option>Select Vehicle Type</option>
</select>
<span class="invalid-feedback" id="val-<?=$id?>"></span>

<?= $this->section('page_script') ?>

<script>
	$(document).ready(function () {

        loadVehicleTypes();
      
    });
	function loadVehicleTypes()
    {
        $.ajax({

            url: "<?= base_url($endpoint) ?>",

            type: "GET",

            dataType: "json",

            success: function(response) {

                let html =
                    `<option value="">Select Transaction Category</option>
                    <option value="">--Semua Kategori--</option>`;

                $.each(response.data, function(index, item) {

                    html += `
                        <option value="${item.id}">
                            ${item.name}
                        </option>
                    `;

                });

                $('#<?=$id?>').html(html);
            }

        });
    }
</script>

<?= $this->endSection() ?>
