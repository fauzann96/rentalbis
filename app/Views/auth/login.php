<!doctype html>
<html lang="en">
  <?= view_cell('App\Views\lte_layout\LteCell::LoadHead') ?> 
   <body class="login-page bg-body-secondary">
    <div class="login-box">
      <div class="login-logo">
        <a href="../index2.html"><b><?= env('company_name', "Company Name")?></a>
      </div>
      <!-- /.login-logo -->
      <div class="card">
        <div class="card-body login-card-body">
          <!-- Wadah Alert Error Kosong (Diisi oleh AJAX) -->
          <div id="alert_error" class="alert alert-danger small p-2 mb-3 d-none" role="alert">
              <i class="fas fa-exclamation-triangle me-1"></i> <span id="error_message"></span>
          </div>
          <p class="login-box-msg">Sign in to start your session</p>

          <form id=loginForm>
            <?= csrf_field() ?>
            <div class="input-group mb-3">
              <input type="text" id="email" name="email" class="form-control" placeholder="Email" />
              <div class="input-group-text">
                <span class="bi bi-envelope"></span>
              </div>
            </div>
            <div class="input-group mb-3">
              <input type="password" id="password" name="password" class="form-control" placeholder="Password" />
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <!--begin::Row-->
            <div class="row">
              <div class="col-8">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault"> Remember Me </label>
                </div>
              </div>
              <!-- /.col -->
              <div class="col-4">
                <div class="d-grid gap-2">
                  <button type="submit" id="btn_submit_login" class="btn btn-primary">Sign In</button>
                </div>
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </form>

        </div>
        <!-- /.login-card-body -->
      </div>
    </div>
    <?= view_cell('App\Views\lte_layout\LteCell::LoadScript') ?> 
    <?= $this->renderSection('page_script') ?>
    <script>
      $(document).ready(function() {
        $('#loginForm').on('submit', function(e) {
            e.preventDefault(); // Mencegah reload halaman formal

            const btnSubmit = $('#btn_submit_login');
            const alertBox = $('#alert_error');
            const errMsg = $('#error_message');

            // Berikan efek loading pada tombol
            btnSubmit.prop('disabled', true).text('Processing...');
            alertBox.addClass('d-none'); // Sembunyikan error lama

            $.ajax({
                url: '<?= base_url("api/login") ?>',
                method: 'POST',
                data: $(this).serialize(), // Membawa email, password, dan token CSRF otomatis
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        // Jika sukses, lempar langsung ke halaman dashboard
                        window.location.href = response.redirect;
                    } else {
                        // Jika gagal, tampilkan pesan error tanpa reload
                        errMsg.text(response.message);
                        alertBox.removeClass('d-none');
                        
                        // Kembalikan tombol ke status semula
                        btnSubmit.prop('disabled', false).text('Log In');
                    }
                },
                error: function() {
                    errMsg.text('Terjadi kesalahan pada sistem. Silakan coba lagi.');
                    alertBox.removeClass('d-none');
                    btnSubmit.prop('disabled', false).text('Log In');
                }
            });
        });
    });
    </script>
    </script>
  </body>
</html>
