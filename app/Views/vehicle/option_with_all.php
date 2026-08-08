
<select class="form-control" id="<?=$id?>" name="<?=$id?>" required>
  <option>--Semua Kendaraan--</option>
</select>
<span class="invalid-feedback" id="val-<?=$id?>"></span>

<?= $this->section('page_script') ?>

<script>
	$(document).ready(function () {

        loadOptions();
      
    });
	function loadOptions()
    {
        $.ajax({

            url: "<?= base_url($endpoint) ?>",

            type: "GET",

            dataType: "json",

            success: function(response) {

                let html =
                    `<option value="all">--Semua Kendaraan--</option>`;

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
