<!-- Card Utama Form Ekspor -->
<?= $this->section('modals') ?>
<!-- create Modal -->
    <div class="modal fade modal-lg" id="exportModal" tabindex="-1">
        <form id="trip_reportExportForm">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    
                    <div class="modal-header bg-info">
                        <h3 class="modal-title fw-bold">
                            <i class="fas fa-file-export me-2 text-teal"></i> Ekspor Laporan Perjalanan (Trip Report)
                        </h3>
                        <div class="modal-tools">
                            <button type="button" class="btn btn-tool" data-lte-toggle="modal-collapse">
                                <i class="fas fa-minus"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Body Form -->
                    <div class="modal-body">
                        <form id="formExportTrip" action="#" method="POST">
                            <div class="row g-3">
                                
                                <!-- 1. Filter Rentang Tanggal (Menggunakan 2 Input Single Mode / Litepicker) -->
                                <div class="col-md-12">
                                    <label class="form-label small fw-bold text-muted text-uppercase">Periode Perjalanan</label>
                                    <div class="input-group">
                                        <input type="text" id="export_start_date" name="start_date" class="form-control" placeholder="Mulai" autocomplete="off" readonly>
                                        <span class="input-group-text bg-light text-muted"><i class="fas fa-arrow-right small"></i></span>
                                        <input type="text" id="export_end_date" name="end_date" class="form-control" placeholder="Sampai" autocomplete="off" readonly>
                                    </div>
                                </div>

                                <!-- 2. Filter Pilihan Kendaraan -->
                                <div class="col-md-5">
                                    <label for="export_kendaraan" class="form-label small fw-bold text-muted text-uppercase">Pilih Kendaraan</label>
                                    <?= view_cell('App\Views\vehicle\VehicleCell::OptionsWithAll') ?>
                                </div>

                                <!-- 3. Filter Status Laporan -->
                                <div class="col-md-5">
                                    <label for="export_status" class="form-label small fw-bold text-muted text-uppercase">Status Laporan</label>
                                    <select id="report_status" name="status_laporan" class="form-select">
                                        <option value="all">-- Semua Status --</option>
                                        <option value="Sudah Laporan">Sudah Laporan</option>
                                        <option value="Belum Laporan">Belum Laporan</option>
                                    </select>
                                </div>

                                <!-- 4. Tombol Aksi Ekspor -->
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-success bg-gradient w-100 fw-bold">
                                        <i class="fas fa-file-excel me-1"></i> Ekspor Excel
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </form>

<?= $this->endSection() ?>

<?= $this->section('page_script') ?>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        $('#vehicle_id').select2({
            theme: 'bootstrap-5', // Mengunci tampilan agar ramah Bootstrap 5 / AdminLTE 4
            width: '100%',        // Memastikan lebar select otomatis penuh
            allowClear: true,   // Memunculkan tombol silang (x) untuk reset pilihan jika kolom tidak required
            placeholder: '-- Semua Kendaraan --',
            dropdownParent: $('.modal')
        });
        // 1. Inisialisasi Litepicker untuk Tanggal Mulai
        const inputStart = document.getElementById('export_start_date');
        const pickerStart = new Litepicker({
            element: inputStart,
            format: 'YYYY-MM-DD',
            lang: 'id-ID',
            singleMode: true,
            autoApply: true
        });
        inputStart.litepickerInstance = pickerStart; // Titip instance

        // 2. Inisialisasi Litepicker untuk Tanggal Selesai
        const inputEnd = document.getElementById('export_end_date');
        const pickerEnd = new Litepicker({
            element: inputEnd,
            format: 'YYYY-MM-DD',
            lang: 'id-ID',
            singleMode: true,
            autoApply: true
        });
        inputEnd.litepickerInstance = pickerEnd; // Titip instance

        // 3. Event Handling Saat Form Submit Ekspor Diklik
        const form = document.getElementById('trip_reportExportForm');
        form.addEventListener('submit', function (e) {
            e.preventDefault();

            // Mengambil data value dari form
            const startDate = inputStart.value;
            const endDate = inputEnd.value;
            const kendaraan = document.getElementById('vehicle_id').value;
            const statusLaporan = document.getElementById('report_status').value;

            // Validasi jika tanggal kosong sebelum ekspor
            if (!startDate || !endDate) {
                alert("Harap tentukan periode tanggal awal dan akhir sebelum melakukan ekspor!");
                return;
            }

            // Struktur Payload Objek untuk backend/proses download excel
            const payload = {
                start_date: startDate,
                end_date: endDate,
                vehicle_id: kendaraan,
                report_status: statusLaporan
            };

            console.log("Payload siap dikirim ke Controller Ekspor:", payload);
            // Contoh Redirect ke Controller PHP untuk trigger download file
             window.location.href = `<?= base_url('api/trip-report/export') ?>?` + $.param(payload);
        });
    });
</script>

<?= $this->endSection() ?>