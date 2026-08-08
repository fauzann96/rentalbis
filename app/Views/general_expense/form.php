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
          <div class="row g-3">
            
            <!-- Tanggal (date) -->
            <div class="col-md-6">
              <label for="date" class="form-label fw-semibold">Tanggal</label>
              <input type="date" name="date" id="date" class="form-control" value="<?= date('Y-m-d') ?>" >
            </div>
            
            <!-- Kategori (category_id) -->
            <div class="col-md-6">
              <label for="category_id" class="form-label fw-semibold">Kategori Pengeluaran</label>
              <?= view_cell('App\Views\transaction_category\vCell::CreditOptions') ?> 
            </div>

            <!-- Kendaraan (vehicle_id) - Dibuat opsional jika pengeluaran umum kantor -->
            <div class="col-md-6">
              <label for="vehicle_id" class="form-label fw-semibold">Kendaraan <span class="text-muted small">(Opsional)</span></label>
              <?= view_cell('App\Views\vehicle\VehicleCell::OptionsWithNotSelect') ?>
            </div>

            <!-- Jumlah Uang (amount) -->
            <div class="col-md-6">
              <label for="amount" class="form-label fw-semibold">Jumlah (Amount)</label>
              <div class="input-group">
                <span class="input-group-text bg-light fw-bold text-secondary">Rp</span>
                <input type="text" name="amount" id="amount" class="form-control numeric-input amount" placeholder="0" >
              </div>
            </div>

            <!-- Keterangan (description) -->
            <div class="col-12">
              <label for="description" class="form-label fw-semibold">Keterangan / Deskripsi</label>
              <textarea name="description" id="description" rows="3" class="form-control" placeholder="Tulis rincian pengeluaran di sini..." ></textarea>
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
    function getFormData(){
    
      let formDataArray = $("#<?=$form_id?>").serializeArray();
      let amountField = formDataArray.find(item => item.name === 'amount');
      if (amountField) {
          amountField.value = amountField.value.replace(/\./g, ''); // Modifies it directly in the array
      }

      return formDataArray;
    }
  </script>
<?= $this->endSection() ?>