<?= $this->section('modals') ?>

<div class="modal fade" id="exportExcelModal" tabindex="-1" aria-labelledby="exportExcelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exportExcelModalLabel">
                    <i class="fas fa-file-excel text-success me-2"></i>Export Laporan Pengeluaran
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <!-- Form GET ke Controller Export -->
            <form action="<?= base_url('api/general-expense/export'); ?>" method="GET" target="_blank">
                <div class="modal-body">
                    
                    <!-- Filter Tanggal -->
                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold">Tanggal Mulai</label>
                            <input type="date" name="start_date" class="form-control" value="<?= date('Y-m-01'); ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold">Tanggal Selesai</label>
                            <input type="date" name="end_date" class="form-control" value="<?= date('Y-m-d'); ?>">
                        </div>
                    </div>

                    <!-- Filter Kategori -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kategori</label>
                        <?= view_cell('App\Views\transaction_category\vCell::CreditOptionsWithNotSelect') ?> 
                    </div>

                    <!-- Filter Kendaraan (Terkait / Tidak Terkait / Spesifik) -->
                    <div class="mb-3">
                        <label class="form-label fw-bold">Kendaraan</label>
                        <?= view_cell('App\Views\vehicle\VehicleCell::OptionsAllWithNotSelect') ?>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('page_script') ?>

  <script>
  </script>

<?= $this->endSection() ?>