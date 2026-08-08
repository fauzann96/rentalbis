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
        <input type="hidden" id="total_outstanding">
        <input type="hidden" id="booking_id" name="booking_id">
        <div class="card-body">
          <div class="row g-3">

            <!-- 2. Info Box Ringkasan Tagihan (Muncul dinamis via JS) -->
            <div class="col-12 d-none" id="billing-info-box">
              <div class="p-3 bg-light border rounded-3 text-secondary">
                <div class="row g-2">
                  <span id="info-code">BKG-1241234</span>
                </div>
                <div class="row g-2">
                  <div class="col-sm-4">
                    <small class="d-block text-muted">Total Sewa:</small>
                    <span class="fw-bold text-dark fs-6" id="info-total">Rp 0</span>
                  </div>
                  <div class="col-sm-4">
                    <small class="d-block text-muted">Sudah Dibayar (DP):</small>
                    <span class="fw-bold text-info fs-6" id="info-terbayar">Rp 0</span>
                  </div>
                  <div class="col-sm-4 border-start-sm">
                    <small class="d-block text-muted">Sisa Kekurangan:</small>
                    <span class="fw-bold text-danger fs-5" id="info-sisa">Rp 0</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- 3. Jenis Pembayaran -->
            <div class="col-md-6">
              <label for="payment_type" class="form-label fw-semibold">Jenis Pembayaran</label>
              <?= view_cell('App\Views\payment\vCell::PaymentType') ?>
            </div>

            <!-- 5. Jumlah Uang (Amount) -->
            <div class="col-md-6">
              <label for="amount" class="form-label fw-semibold">Jumlah yang Dibayarkan</label>
              <div class="input-group">
                <span class="input-group-text bg-light fw-bold text-secondary">Rp</span>
                <input type="text" name="payment_amount" id="payment_amount" class="form-control fw-bold amount" placeholder="0">
                <span class="invalid-feedback" id="val-payment_amount"></span>
              </div>
            </div>
            <!-- 4. Metode Pembayaran -->
            <div class="col-md-6">
              <label for="method" class="form-label fw-semibold" >Metode Pembayaran (Cash/Transfer)</label>
              <input type="text" name="method" id="method" class="form-control">
              <span class="invalid-feedback" id="val-method"></span>
            </div>

            

            <!-- 6. Tanggal Pembayaran -->
            <div class="col-md-6">
              <label for="date" class="form-label fw-semibold">Tanggal Bayar</label>
              <input type="text" name="date" id="date" class="form-control dateIndoInput" required readonly>
              <span class="invalid-feedback" id="val-date"></span>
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

<!-- Page specific script -->
<?= $this->section('page_script') ?>
<script>
  $(document).ready(function() {
    new IndoDatePicker();

    $('#billing-info-box').removeClass('d-none');

    const $selected = $(this).find(':selected');
    
    
    // Ambil metadata dari atribut option
    const total = parseInt($selected.data('total_price')) || 0;
    const terbayar = parseInt($selected.data('paid')) || 0;
    const sisa = total - terbayar;
    

    $('#payment_type').on("change",function () {
      console.log($("#total_outstanding").val());
      if($(this).val() == "Down Payment"){
        $('#payment_amount').val('');
      }else{
        $('#payment_amount').val(formatNumber($("#total_outstanding").val()));
      }
    })

});

  function getFormData(){
  
    let formDataArray = $("#<?=$form_id?>").serializeArray();
    let dateField = formDataArray.find(item => item.name === 'date');
    if (dateField) {
      if(dateField.value){
        dateField.value = getLitepickerDate('#date').date;
      }
    }
    let amountField = formDataArray.find(item => item.name === 'payment_amount');
    if (amountField) {
        amountField.value = amountField.value.replace(/\./g, ''); // Modifies it directly in the array
    }

    return formDataArray;
  }

  function loadPaymentSummary(booking_id) {
    var baseUrl = "<?= site_url('/api/payment/summary')?>";
    var params = { 
        booking_id: booking_id, 
    };
    var newUrl = baseUrl + "?" + $.param(params);
    $.ajax({
      url: newUrl, // Ganti dengan URL endpoint API backend-mu
      type: 'get',
      //data: formData,
      dataType: 'json',

      beforeSend: function () {
        $('#form-overlay').removeClass('d-none');
      },
      complete: function () {
        $('#form-overlay').addClass('d-none');
      },
      success: function(response) {
        var res = response.data;
        $('#info-total').text(formatCurrency(res.total_price));
        $('#info-terbayar').text(formatCurrency(res.total_paid));
        $('#info-sisa').text(formatCurrency(res.outstanding));
        $('#total_outstanding').val(res.outstanding);
        $('#booking_id').val(res.id);
      },

      error: function(xhr, status, error) {
        $('#form-overlay').addClass('d-none');
          if (xhr.status === 401) {
            Swal.fire({
              icon: 'error',
              title: 'Session Expired',
              text: response.message || 'Please Login Again',
              timer: 1000,
              showConfirmButton: false
            }).then(function() {
              // Redirect kembali ke halaman utama tabel user
              window.location.href = '<?=base_url("/login")?>'; 
              return;
            });
          }
        }
    });
  }

</script>

<?= $this->endSection() ?>