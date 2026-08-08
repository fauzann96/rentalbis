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

          <div class="form-group">
            <label for="name">Nama<span class="text-danger">*</span></label>
            <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama">
            <span class="invalid-feedback" id="val-name"></span>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="status">Kapasitas</label>
                <input type="number" class="form-control" id="seat_capacity" name="seat_capacity" placeholder="Kapasitas tempat duduk">
                <span class="invalid-feedback" id="val-seat_capacity"></span>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="status">Tata kursi</label>
                <input type="text" class="form-control" id="seat_configuration" name="seat_configuration" placeholder="Tata Kursi">
                <span class="invalid-feedback" id="val-seat_configuration"></span>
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