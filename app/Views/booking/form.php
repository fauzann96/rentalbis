    <!-- Loader Overlay (Tersembunyi secara default menggunakan class d-none) -->
      <div id="form-overlay" class="position-absolute top-0 start-0 w-100 h-100 d-none d-flex align-items-center justify-content-center" 
       style="background: rgba(255, 255, 255, 0.7); z-index: 1050; border-radius: inherit;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>

      <!-- Form Pengguna -->
      <form id="<?=$form_id?>">
        <?= csrf_field() ?>
        <input type="hidden" id="id" name="id">
        <div class="card-body">
          <!-- Alert Pesan Error Umum -->
          <div id="error-alert" class="alert alert-danger d-none" role="alert">
            <i class="icon fas fa-ban mr-2"></i> <span id="error-message">Terjadi kesalahan.</span>
          </div>
          
          <div class="row">
            <div class="col-md-6 col-sm-12">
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
                    <label class="form-label mb-1 fw-bold"for="customer_phone">Telepon Penyewa</label>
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
                <input type="text" class="form-control" id="note" name="note" placeholder="Catatan tambahan">
                <span class="invalid-feedback" id="val-note"></span>
              </div>
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold"for="price_include">Harga Termasuk</label>
                <input type="text" class="form-control" id="price_include" name="price_include" placeholder="(akan muncul pada kwitansi)">
                <span class="invalid-feedback" id="val-price_include"></span>
              </div>
            </div>
            <div class="col-md-6 col-sm-12">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold" for="email">Kendaraan<span class="text-danger">*</span></label>

                <?= view_cell('App\Views\booking\vCell::VehicleOptionsTable') ?> 
              </div>
              <div class="row">
                <label class="form-label mb-1 fw-bold"for="payment_amount">Pembayaran</label><small class="text-muted">Pembayaran lebih sedikit dari harga dianggap DP</small>
                <div class="col-md-6">
                  <label class="form-label mb-1 fw-bold"for="price_include">Nominal<span class="text-danger">*</span></label>
                  <div class="input-group mb-3">
                      <span class="input-group-text" id="basic-addon1">Rp</span>
                      <input type="text" class="form-control amount" placeholder="Nominal pembayaran" aria-label="Down Payment Amount" id="payment_amount" name="payment_amount" aria-describedby="basic-addon1">
                      <span class="invalid-feedback" id="val-payment_amount"></span>
                  </div>
                  
                </div>
                <div class="col-md-6">
                  <label class="form-label mb-1 fw-bold"for="method">Metode<span class="text-danger">*</span></label>
                  <input type="text" class="form-control" id="method" name="method" placeholder="Cash/Transfer">
                  <span class="invalid-feedback" id="val-method"></span>
                </div>
              </div>
            </div>
          </div>
          
          
          
          
          
          

        </div>

        <div class="card-footer d-flex gap-2">
          <a onclick="window.history.back()" class="btn btn-default mr-2">Batal</a>
          <button type="submit" class="btn btn-primary ms-auto" id="btn-submit">
            <i class="fas fa-save mr-1"></i> Simpan Data
          </button>
        </div>
      </form>

<?= $this->section('page_script') ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Activates all inputs using class="form-control dateIndo"
        new IndoDateRangePicker();
    });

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

    function formData(){
  
        let formDataArray = $("#<?=$form_id?>").serializeArray();
        formDataArray.push({ name: 'vehicles', value: JSON.stringify(vehicles) });
        let dates = getBookingDateRange();
        formDataArray.push({ name: 'start_date', value: dates.start_date });
        formDataArray.push({ name: 'end_date', value: dates.end_date });
        let amountField = formDataArray.find(item => item.name === 'payment_amount');
        if (amountField) {
            amountField.value = amountField.value.replace(/\./g, ''); // Modifies it directly in the array
        }

        return formDataArray;
    }
  </script>
<?= $this->endSection() ?>