      <form id="<?=$form_id?>">
        <?= csrf_field() ?>
        <input type="hidden" id="id" name="id">
        <div id="error-alert" class="alert alert-danger d-none" role="alert">
            <i class="icon fas fa-ban mr-2"></i> <span id="error-message">Terjadi kesalahan.</span>
          </div>
          <div class="row">
            <div class="col-sm-12 col-md-6">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold"for="customer_name">Nama Penyewa<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="customer_name" name="customer_name" placeholder="Masukkan nama customer" >
                <span class="invalid-feedback" id="val-customer_name"></span>
              </div>
            </div>
            <div class="col-sm-12 col-md-6">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold"for="customer_phone">Telepon Penyewa<span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="customer_phone" name="customer_phone" placeholder="Masukkan telepon customer" >
                <span class="invalid-feedback" id="val-customer_phone"></span>
              </div>
            </div>
          </div>
          
          <div class="mb-3">
            <label for="reservation" class="form-label mb-1 fw-bold">Waktu Penyewaan<span class="text-danger">*</span></label>
  
            <!-- Single input element wrapper with a relative position -->
            <div class="position-relative">
              <input type="text" class="form-control form-control dateRangeIndo pe-5" id="date" name="date" placeholder="Pilih tanggal..." readonly>
              
              <!-- Position the icon absolute to overlay nicely on the right edge -->
              <span class="position-absolute top-50 end-0 translate-middle-y me-3 text-secondary" style="pointer-events: none;">
                <i class="far fa-calendar-alt"></i>
              </span>
              <span class="invalid-feedback" id="val-start_date"></span>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label mb-1 fw-bold"for="destination">Tujuan<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="destination" name="destination" placeholder="Masukkan tujuan booking" >
            <span class="invalid-feedback" id="val-destination"></span>
          </div>
          <div class="mb-3">
            <label class="form-label mb-1 fw-bold"for="note">Catatan</label>
            <input type="text" class="form-control" id="note" name="note" placeholder="Optional">
            <span class="invalid-feedback" id="val-note"></span>
          </div>
          <div class="mb-3">
            <label class="form-label mb-1 fw-bold"for="price_include">Harga Termasuk</label>
            <input type="text" class="form-control" id="price_include" name="price_include" placeholder="Optional">
            <span class="invalid-feedback" id="val-price_include"></span>
          </div>
      </form>
<!-- Page specific script -->
<?= $this->section('page_script') ?>
<script>
      function getBookingDateRange() {
      const inputElement = document.querySelector('#date');
      const picker = inputElement.litepickerInstance;

      let startDateMySQL = "";
      let endDateMySQL = "";

      if (picker && picker.getStartDate() && picker.getEndDate()) {
          // Format directly to YYYY-MM-DD
          startDateMySQL = picker.getStartDate().format('YYYY-MM-DD');
          endDateMySQL = picker.getEndDate().format('YYYY-MM-DD');
      }

      // Your payload object for AJAX:
      const payload = {
          start_date: startDateMySQL, // Output: "2026-07-11"
          end_date: endDateMySQL,     // Output: "2026-07-15"
          // ... other form fields
      };
      console.log(payload);
      return payload;
    }

    function getFormData<?=$form_id?>(){
  
        let formDataArray = $("#<?=$form_id?>").serializeArray();
        //formDataArray.push({ name: 'vehicles', value: JSON.stringify(vehicles) });
        let dates = getBookingDateRange();
        formDataArray.push({ name: 'start_date', value: dates.start_date });
        formDataArray.push({ name: 'end_date', value: dates.end_date });

        return formDataArray;
    }
</script>


<?= $this->endSection() ?> <!-- end script section -->