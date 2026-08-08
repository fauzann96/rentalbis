<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

	    <div class="row justify-content-center">
	    	<div class="col-lg-12 col-md-12">
	    		<div class="callout callout-info bg-white shadow-sm p-3 mb-4">
				    <!-- Grid dengan 5 Kolom Informasi -->
				    <div class="row g-3 text-center text-sm-start align-items-center">
				        
				        <!-- 1. Nama Customer -->
				        <div class="col-md col-sm-6 border-end-md">
				            <span class="text-muted d-block small text-uppercase mb-1">
				                <i class="fas fa-user-tag text-info me-1"></i> Customer
				            </span>
				            <strong class="fs-6 text-dark d-block text-truncate" id="customer_name" title="Customer Name">Mujonoh</strong>
				        </div>
				        
				        <!-- 2. Kontak WhatsApp -->
				        <div class="col-md col-sm-6 border-end-md">
				            <span class="text-muted d-block small text-uppercase mb-1">
				                <i class="fab fa-whatsapp text-success me-1"></i> WhatsApp
				            </span>
				            <a href="https://wa.me/628123456789" target="_blank" class="text-success fw-bold text-decoration-none fs-6 d-inline-block" id="customer_phone">
				                0812-3456-789 <i class="fas fa-paper-plane ms-1 small"></i>
				            </a>
				        </div>

				        <!-- 3. Tujuan Perjalanan -->
				        <div class="col-md col-sm-6 border-end-md">
				            <span class="text-muted d-block small text-uppercase mb-1">
				                <i class="fas fa-map-marker-alt text-danger me-1"></i> Tujuan
				            </span>
				            <strong class="fs-6 text-dark d-block text-truncate" title="Tujuan" id="destination">Sumber Maron</strong>
				        </div>
				        
				        <!-- 4. Rentang Tanggal (Start - End) -->
				        <div class="col-md col-sm-6 border-end-md">
				            <span class="text-muted d-block small text-uppercase mb-1">
				                <i class="far fa-calendar-alt text-primary me-1"></i> Periode
				            </span>
				            <div class="d-flex align-items-center justify-content-center justify-content-sm-start gap-1">
				                <span class="badge bg-info-subtle text-info fw-semibold" id="start_date">---------</span>
				                <small class="text-muted text-xs">s/d</small>
				                <span class="badge bg-success-subtle text-success fw-semibold" id="end_date">---------</span>
				            </div>
				        </div>
				        
				        <!-- 5. Tanggal Booking Dibuat -->
				        <div class="col-md col-sm-12">
				            <span class="text-muted d-block small text-uppercase mb-1">
				                <i class="far fa-clock text-warning me-1"></i> Waktu Booking
				            </span>
				            <strong class="text-dark fs-7 fw-semibold">13-07-2026 <span class="text-muted font-monospace text-xs">23:33</span></strong>
				        </div>

                        <div class="col-md-1 col-sm-12">
                            <button type="button" class="btn btn-warning btn-sm bg-gradient fw-bold text-white shadow-sm px-3" 
                                    id="btn-edit-booking" 
                                    data-id="<?=$id?>"
                                    data-id="<?=$id?>"

                                    >
                                <i class="fas fa-edit me-1"></i> Edit
                            </button>
                        </div>


				    </div>
				</div>
	    	</div>

	    </div>

	   <div class="row g-4">
    
            <!-- CARD LEFT: UNIT YANG DISEWA -->
            <div class="col-md-6">
                <div class="card card-outline card-info shadow-sm h-100">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="fas fa-bus text-info me-2"></i> Unit yang Disewa
                        </h3>
                        <div class="card-tools">
                            <span id="total_unit_badge" class="badge bg-info-subtle text-info fw-bold px-3 py-2 rounded-3">Total: 0 Unit</span>
                            <button class="btn btn-create btn-sm btn-primary" title="Create" 
                                data-booking_id="<?=$id?>" data-on_success="loadBooking()"
                                id="btn-create-booking_vehicle"><i class="fas fa-plus me-1"></i> 
                            </button>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <div id="unit_list_container" class="list-group list-group-flush">
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD RIGHT: PEMBAYARAN YANG TELAH DILAKUKAN -->
            <div class="col-md-6">
                <div class="card card-outline card-success shadow-sm h-100">
                    <div class="card-header">
                        <h3 class="card-title fw-bold">
                            <i class="fas fa-money-check-alt text-success me-2"></i> Riwayat Pembayaran
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light text-uppercase fs-7 text-muted">
                                    <tr>
                                        <th class="ps-3">Metode / Tgl</th>
                                        <th class="ps-3">Jenis</th>
                                        <th class="text-end pe-3">Jumlah</th>
                                    </tr>
                                </thead>
                                <!-- Tambahkan id di bawah ini -->
                                <tbody id="payment_history_body">
                                    <!-- Data akan di-render di sini oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Footer Ringkasan Kas -->
                    <div class="card-footer bg-light p-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Total Biaya Sewa:</span>
                            <span class="fw-semibold text-dark" id="total_price">Rp 2.800.000</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="text-muted small">Total Dibayar:</span>
                            <span class="fw-semibold text-success" id="total_paid">Rp 0</span>
                        </div>
                        <hr class="my-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold text-dark">Sisa Tagihan:</span>
                            <span class="fs-5 fw-bold text-danger" id="outstanding">Rp 2.800.000</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>	


	
<?= view_cell('App\Views\booking_vehicle\vCell::ModalDelete') ?>
<?= view_cell('App\Views\booking_vehicle\vCell::ModalForm') ?>
<?= view_cell('App\Views\booking\vCell::ModalForm') ?>
<?= $this->endSection() ?> <!-- end content section -->

<!-- Page specific script -->
<?= $this->section('page_script') ?>
<script>
        $(document).ready(function() {
            loadBooking();
        }); 
        function executeSuccess() {
            // body...
            loadBooking();
        }
        function loadBooking()
        {
        $.ajax({

            url: "<?= site_url('api/booking/show') ?>/" + "<?=$id?>",

            type: "GET",

            dataType: "json",
            beforeSend: function(xhr){
                // Tampilkan loading overlay & matikan tombol submit
                $('#form-overlay').removeClass('d-none');
                $('#btn-submit').prop('disabled', true);
            },

            success: function(response) {

                let data = response.data;

                $('#customer_name').text(data.customer_name);
                $('#customer_phone').text(data.customer_phone);
                $('#customer_phone').attr('href', 'https://wa.me/' + data.customer_phone);
                $('#destination').text(data.destination);
                $('#start_date').text(data.start_date);
                $('#end_date').text(data.end_date);
                $('#created_at').text(data.created_at);

                $('#btn-edit-booking').attr('data-customer_name', data.customer_name);
                $('#btn-edit-booking').attr('data-customer_phone', data.customer_phone);
                $('#btn-edit-booking').attr('data-destination',data.destination);
                $('#btn-edit-booking').attr('data-start_date',data.start_date);
                $('#btn-edit-booking').attr('data-end_date',data.end_date);
                $('#btn-edit-booking').attr('data-note',data.note);
                $('#btn-edit-booking').attr('data-price_include',data.price_include);

                renderUnitDisewa(data.vehicles);
                renderPaymentHistory(data.payments);
                $('#total_paid').text(formatCurrency(data.total_paid));
                $('#total_price').text(formatCurrency(data.total_price));
                $('#outstanding').text(formatCurrency(data.outstanding));
            },

          error: function(xhr) {
            let response = JSON.parse(xhr.responseText);
                let html = '';
                html = response.message;
                $.each(response.errors,function(key,value){
                    html += key+' : '+value;
                });

            Swal.fire({
              icon: 'error',
              title: xhr.status,
              html: html,
            }).then(() => {
              window.location.href = "<?=base_url('/vehicle')?>";
            });
          },
          complete: function(xhr, status){
                        $('#form-overlay').addClass('d-none');
                    $('#btn-submit').prop('disabled', false);

          },

        });
        }   

        function renderUnitDisewa(dataUnit) {
            // 1. Ambil container wadah utama
            const container = $('#unit_list_container');
            const totalBadge = $('#total_unit_badge');
            
            // Kosongkan wadah terlebih dahulu sebelum diisi ulang (mencegah duplikat data)
            container.empty();
            
            // 2. Set total unit di bagian header
            const totalUnit = dataUnit.length;
            totalBadge.text(`Total: ${totalUnit} Unit`);
            
            // 3. Jika tidak ada unit yang disewa
            if (totalUnit === 0) {
                container.html('<div class="list-group-item p-4 text-center text-muted italic">Tidak ada unit kendaraan disewa.</div>');
                return;
            }
            
            // 4. Lakukan looping data menggunakan $.each() milik jQuery
            $.each(dataUnit, function(index, unit) {
                // Susun komponen baris list item dengan style Bootstrap 5
                const listItemHtml = `
                    <div class="list-group-item p-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <div>
                                <!-- Nama Unit Kendaraan -->
                                <h4 class="fw-bold text-dark fs-6 my-0 mb-2">${unit.vehicle_name} - ${unit.vehicle_type_name}</h4>
                                <!-- Plat Nomor (Badge Gelap Monospace) -->
                                <span class="badge bg-secondary text-white font-monospace px-2 py-1.5 fw-semibold shadow-xs">
                                    ${formatCurrency(unit.rental_price)}
                                </span>
                            </div>
                            <!-- Kuantitas & Durasi Sewa -->
                            <div class="text-end">
                                <div class="btn-group shadow-xs">
                                    <!-- Tombol Edit -->
                                    <button class="btn btn-sm btn-warning text-white btn-edit-booking_vehicle" id="btn-edit-booking_vehicle"
                                        data-id="${unit.id}"
                                        data-booking_id = "<?=$id?>"
                                        data-vehicle_type_id = "${unit.vehicle_type_id}"
                                        data-vehicle_id = "${unit.vehicle_id}"
                                        data-rental_price="${unit.rental_price}">
                                        <i class="fas fa-pencil-alt small"></i>
                                    </button>
                                    <!-- Tombol Hapus -->
                                    <button class="btn btn-delete btn-sm btn-danger" title="Delete" 
                                        data-id="${unit.id}"
                                        data-vehicle_name="${unit.vehicle_name}"
                                        data-vehicle_type_name="${unit.vehicle_type_name}"
                                        data-rental_price="${formatCurrency(unit.rental_price)}"
                                        data-bs-target="#deleteModal"><i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                `;
                
                // Masukkan html ke dalam container
                container.append(listItemHtml);
            });
        }

        function renderPaymentHistory(dataPembayaran) {
            const tbody = $('#payment_history_body');
            
            // Kosongkan tabel terlebih dahulu sebelum di-render ulang
            tbody.empty();
            
            // KONDISI 1: Jika belum ada pembayaran sama sekali
            if (!dataPembayaran || dataPembayaran.length === 0) {
                tbody.append(`
                    <tr>
                        <td colspan="3" class="text-center text-muted py-4">
                            <i class="fas fa-exclamation-circle text-danger d-block mb-2 fa-lg"></i>
                            Belum ada catatan pembayaran dilakukan.
                        </td>
                    </tr>
                `);
                return; // Hentikan fungsi di sini
            }
            
            // KONDISI 2: Jika sudah ada data pembayaran (Looping dengan $.each)
            $.each(dataPembayaran, function(index, payment) {

                const rowHtml = `
                    <tr>
                        <td class="ps-3">
                            <span class="fw-semibold text-dark d-block">${payment.method}</span>
                            <small class="text-muted">${payment.date}</small>
                        </td>
                        <td class="ps-3">
                            <span class="fw-semibold text-dark d-block">${payment.payment_type}</span>
                        </td>
                        <td class="text-end fw-bold text-success pe-3">
                            ${formatCurrency(payment.payment_amount)}
                        </td>
                    </tr>
                `;
                
                tbody.append(rowHtml);
            });
        }
</script>

<?= $this->endSection() ?> <!-- end script section -->