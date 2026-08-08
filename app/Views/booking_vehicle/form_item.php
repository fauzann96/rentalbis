<div id="form-overlay" class="position-absolute top-0 start-0 w-100 h-100 d-none d-flex align-items-center justify-content-center" 
 style="background: rgba(255, 255, 255, 0.7); z-index: 1050; border-radius: inherit;">
  <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
    <span class="visually-hidden">Loading...</span>
  </div>
</div>
<form id="<?=$form_id?>" data-action-url=''>
  <input type="hidden" id="<?=$form_id?>_id">
  <?= csrf_field() ?>
  <input type="hidden" id="id" name="id">
  <input type="hidden" id="booking_id" name="booking_id">

    
  <!-- Alert Pesan Error Umum -->
  <div id="error-alert" class="alert alert-danger d-none" role="alert">
    <i class="icon fas fa-ban mr-2"></i> <span id="error-message">Terjadi kesalahan.</span>
  </div>
  <div class="mb-3">
    <label for="vehicle_type_id" class="form-label mb-1 fw-bold">Kendaraan</label>
    <?= view_cell('App\Views\vehicle\VehicleCell::OptionsByType') ?> 
  </div>

  <div class="mb-3">
    <label for="" class="form-label mb-1 fw-bold">Harga Sewa</label>
    <div class="input-group">
      <span class="input-group-text">Rp</span>
      <input type="text"
        class="form-control text-right amount"
        id="rental_price"
        name="rental_price"
        placeholder="0"
        required>
        <span class="invalid-feedback" id="val-rental_price"></span>
    </div>
    
  </div>
</form>

<?= $this->section('page_script') ?>
  <script>

    function getFormData(){
  
        let formDataArray = $("#<?=$form_id?>").serializeArray();
        let amountField = formDataArray.find(item => item.name === 'rental_price');
        if (amountField) {
            amountField.value = amountField.value.replace(/\./g, ''); // Modifies it directly in the array
        }

        return formDataArray;
    }
  </script>
<?= $this->endSection() ?>