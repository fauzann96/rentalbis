<?= $this->section('modals') ?>

<!-- Modal Selection Payment -->
<div class="modal fade" id="printPaymentModal" tabindex="-1" aria-labelledby="printPaymentModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="printPaymentModalLabel">Pilih Pembayaran untuk Dicetak</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="modalLoading" class="text-center py-4">
          <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
          </div>
        </div>

        <div id="paymentListContainer" class="d-none">
          <table class="table table-bordered table-striped">
            <thead>
              <tr>
                <th>#</th>
                <th>Tanggal Pembayaran</th>
                <th>Tipe</th>
                <th>Metode</th>
                <th>Jumlah</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="paymentTableBody">
              <!-- Dynamically populated via AJAX -->
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('page_script') ?>  
  <script>
    $(document).ready(function() {
    $(document).on('click', '.btn-print', function() {
        let bookingId = $(this).data('booking_id');
        let kodeBooking = $(this).data('code');

        // Update modal title
        $('#printPaymentModalLabel').text('Riwayat Pembayaran - ' + kodeBooking);
        
        // Show loading, hide table, and open modal
        $('#modalLoading').removeClass('d-none');
        $('#paymentListContainer').addClass('d-none');
        $('#printPaymentModal').modal('show');

        // AJAX to fetch payments for this booking
        var baseUrl = "<?= base_url('api/payment/booking-payments'); ?>/";
        var params = { 
            booking_id: bookingId, 
        };

        // Serialize the object and append it
        var newUrl = baseUrl + "?" + $.param(params);
        $.ajax({
            url:  newUrl,
            type: "GET",
            dataType: "JSON",
            success: function(response) {
                $('#modalLoading').addClass('d-none');
                $('#paymentListContainer').removeClass('d-none');
                
                let html = '';
                if (response.data && response.data.length > 0) {
                    $.each(response.data, function(index, payment) {
                        html += `
                            <tr>
                                <td>${index + 1}</td>
                                <td>${dateIndo(payment.date)}</td>
                                <td>${payment.payment_type}</td>
                                <td>${payment.method}</td>
                                <td>${formatCurrency(payment.payment_amount)}</td>
                                <td class="text-center">
                                    <a onclick="printReceipt(${payment.id})" 
                                       target="_blank" 
                                       class="btn btn-primary btn-sm">
                                        <i class="fas fa-print"></i>
                                    </a>
                                    <a onclick="editPayment(${payment.id})" 
                                       target="_blank" 
                                       class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> 
                                    </a>
                                    <a  
                                       target="_blank" 
                                       class="btn btn-danger btn-sm btn-delete"
                                       data-id="${payment.id}"
                                      data-code="${payment.code}"
                                       data-customer_name="${payment.customer_name}"
                                       data-payment_amount="${formatCurrency(payment.payment_amount)}"
                                       onclick="dismissPrintModal()">
                                        <i class="bi bi-trash"></i> 
                                    </a>
                                </td>
                            </tr>
                        `;
                    });
                } else {
                    html = `<tr><td colspan="5" class="text-center">Belum ada riwayat pembayaran.</td></tr>`;
                }

                $('#paymentTableBody').html(html);
            },
            error: function() {
                $('#modalLoading').addClass('d-none');
                $('#paymentListContainer').removeClass('d-none');
                $('#paymentTableBody').html('<tr><td colspan="5" class="text-center text-danger">Gagal mengambil data pembayaran.</td></tr>');
            }
        });
    });
});

    function printReceipt(paymentId) {
        // Opens the invoice print view in a new window/tab
        window.open('<?=site_url()?>/payment/receipt-print/' + paymentId, '_blank');
    }
    function editPayment(paymentId) {
        // Opens the invoice  edit
      window.location.href = '<?=site_url()?>/payment/edit/' + paymentId, '_blank';
    }
    function dismissPrintModal() {
      const modalElement = document.getElementById('printPaymentModal');
      const modalInstance = bootstrap.Modal.getInstance(modalElement);
      modalInstance.hide();
    }
  </script>
<?= $this->endSection() ?>