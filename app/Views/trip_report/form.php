    <!-- Loader Overlay (Tersembunyi secara default menggunakan class d-none) -->
      <div id="form-overlay" class="position-absolute top-0 start-0 w-100 h-100 d-none d-flex align-items-center justify-content-center" 
       style="background: rgba(255, 255, 255, 0.7); z-index: 1050; border-radius: inherit;">
        <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
          <span class="visually-hidden">Loading...</span>
        </div>
      </div>

      <!-- Form Pengguna -->
      <form id="<?=$form_id?>" autocomplete="off">
        <?= csrf_field() ?>
        <input type="hidden" id="id" name="id">
        <input type="hidden" id="booking_vehicle_id" name="booking_vehicle_id">
        <input type="hidden" id="rental_price" name="rental_price">
        <div class="modal-body">
          
          <!-- Alert Pesan Error Umum -->
          <div id="error-alert" class="alert alert-danger d-none" role="alert">
            <i class="icon fas fa-ban mr-2"></i> <span id="error-message">Terjadi kesalahan.</span>
          </div>

          <div class="mb-3" id="info_section">
            
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold" for="status">BBM</label>
                <div class="input-group mb-3">
                  <span class="input-group-text" id="basic-addon1">Rp</span>
                  <input type="text" class="form-control amount" placeholder="Biaya BBM" aria-label="BBM" aria-describedby="basic-addon1" id="bbm" name="bbm">
                </div>
                <span class="invalid-feedback" id="val-bbm"></span>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold" for="status">Toll</label>
                <div class="input-group mb-3">
                  <span class="input-group-text" id="basic-addon1">Rp</span>
                  <input type="text" class="form-control amount" placeholder="Biaya Toll" aria-label="Biaya Toll" aria-describedby="basic-addon1" id="toll" name="toll">
                </div>
                <span class="invalid-feedback" id="val-toll"></span>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold" for="status">Supir</label>
                <div class="input-group mb-3">
                  <span class="input-group-text" id="basic-addon1">Rp</span>
                  <input type="text" class="form-control amount" placeholder="Biaya Supir" aria-label="Biaya Supir" aria-describedby="basic-addon1" id="supir" name="supir">
                </div>
                <span class="invalid-feedback" id="val-toll"></span>
              </div>
            </div>
            <div class="col-md-6">
              <div class="mb-3">
                <label class="form-label mb-1 fw-bold" for="status">Kernet</label>
                <div class="input-group mb-3">
                  <span class="input-group-text" id="basic-addon1">Rp</span>
                  <input type="text" class="form-control amount" placeholder="Biaya Kernet" aria-label="Biaya Kernet" aria-describedby="basic-addon1" id="kernet" name="kernet">
                </div>
                <span class="invalid-feedback" id="val-toll"></span>
              </div>
            </div>
          </div>

          <!-- Total View Section -->
          <div class="mt-6 p-4 bg-gray-50 border border-gray-200 rounded-lg flex justify-between items-center">
            <span class="font-semibold text-gray-700">Total Pendapatan </span>
            <span id="total-view" class="text-xl font-bold text-blue-600">Rp 0</span>
          </div>

        </div>

        <div class="modal-footer d-flex gap-2">
          <a onclick="window.history.back()" class="btn btn-default mr-2">Batal</a>
          <button type="submit" class="btn btn-primary ms-auto" id="btn-submit">
            <i class="fas fa-save mr-1"></i> Simpan Data
          </button>
        </div>
      </form>

<?= $this->section('page_script') ?>
  <script>
    const bbmInput = document.getElementById('bbm');
    const tollInput = document.getElementById('toll');
    const supirInput = document.getElementById('supir');
    const kernetInput = document.getElementById('kernet');
    const totalView = document.getElementById('total-view');

    function getFormData() {
      let formDataArray = $("#<?=$form_id?>").serializeArray();
      formDataArray.push({ name: 'expenses', value: JSON.stringify([
        {"category": "Uang Jalan Supir", "amount": supirInput.value.replace(/\./g, '')},
        {"category": "Uang Jalan Kernet", "amount": kernetInput.value.replace(/\./g, '')},
        {"category": "BBM", "amount": bbmInput.value.replace(/\./g, '')},
        {"category": "Tol", "amount": tollInput.value.replace(/\./g, '')}
      ]) });
      return formDataArray;
    }

      // 2. Calculation logic
    function calculateNetTotal() {
      // Get values or default to 0 if empty
      const bbm = parseInt(bbmInput.value.replace(/\./g, '')) || 0;
      const toll = parseInt(tollInput.value.replace(/\./g, '')) || 0;
      const supir = parseInt(supirInput.value.replace(/\./g, '')) || 0;
      const kernet = parseInt(kernetInput.value.replace(/\./g, '')) || 0;
      
      // Formula: Rental - (BBM + Toll + Supir + Kernet)
      const rentalPrice = $('#rental_price').val();
      const netTotal = rentalPrice - (bbm + toll + supir + kernet);
      console.log('reducer = '+ parseInt(bbm + toll + supir + kernet));
      console.log(netTotal);
      // 3. Update UI with formatted currency
      totalView.textContent = formatCurrency(netTotal);
      
      // Optional: Change color to red if negative profit
      if (netTotal < 0) {
        totalView.className = "fw-bold text-xl font-bold text-danger";
      } else {
        totalView.className = "fw-bold text-xl font-bold text-success";
      }
    }

    // 4. Attach listeners so it updates live as the user types
    [bbmInput, tollInput, supirInput, kernetInput].forEach(input => {
      input.addEventListener('input', calculateNetTotal);
    });
  </script>
<?= $this->endSection() ?>