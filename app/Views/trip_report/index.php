<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

    <div class="row">
      <div class="col-12">
        
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Manage Trip Report</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-info" title="Export" data-bs-toggle="modal" data-bs-target="#exportModal"><i class="bi bi-export"></i>Export</button>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body table-responsive w-100">
            <table id="trip_reportTable" class="table table-bordered table-striped table-hover dt-responsive nowrap" style="width:100%">
              <thead>
              <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Kendaraan</th>
                <th>Customer</th>
                <th>Tujuan</th>
                <th>Harga</th>
                <th>Pengeluaran</th>
                <th>Total</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->

      </div>
    </div>
  </div>
<?= view_cell('App\Views\trip_report\vCell::ModalDelete') ?>
<?= view_cell('App\Views\trip_report\vCell::ModalCreate') ?>
<?= view_cell('App\Views\trip_report\vCell::ModalExport') ?>
<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>
  <script>
    $(function () {
      var baseUrl = "<?= site_url('/api/trip-report/datatables') ?>";
      var params = { 
          report_status: "<?= $report_status?>", 
      };

      // Serialize the object and append it
      var newUrl = baseUrl + "?" + $.param(params);
      const table = $('#trip_reportTable').DataTable({

          processing: true,
          serverSide: true,
          responsive: true,
          autoWidth: false,
          pageLength: 10,
          lengthChange: true, 

          ajax: {
              url: newUrl,
              type: "POST",
            dataSrc: function(json) {
              $('#loadingArea').hide();

              $('#tableArea').show();

                $('input[name="<?= csrf_token() ?>"]')
                    .val(json.token);

                return json.data;
            },
            error: function(xhr, textStatus, err) {
              var html = '';
                try {
                  html = JSON.parse(xhr.responseText).message;  
                } catch (error) {
                  html = error;
                }
                Swal.fire({
                    icon: 'error',
                    html:  html,
                });
                return ;
            },
          },

          columnDefs: [
            {
              // 1. Terapkan vertical align middle ke SEMUA kolom
              targets: '_all', 
              className: 'align-middle'
            },
            {
              targets: [-1,0,1,2,6], // Mengincar kolom paling terakhir (Action)
              className: 'text-center' // Membuat teks & tombol ke tengah dan rapi vertikal
            }
          ],

          columns: [

              { data: null,orderable:false },
              { data: null, name:"start_date",
                searchable:false,
                  orderable:true,
                  render:function(data, type, row){
                      return `
                        <div class="d-flex flex-column gap-1">
                          <span class="badge bg-light text-dark border text-center py-1.5 px-2">
                            <i class="bi bi-calendar-event me-1 text-primary"></i> ${row.start_date}
                          </span>
                          <div class="text-center text-muted small lh-1 my-0">↓</div>
                          <span class="badge bg-light text-dark border text-center py-1.5 px-2">
                            <i class="bi bi-calendar-check me-1 text-success"></i> ${row.end_date}
                          </span>
                        </div>
                      `;
                  }
              },
              { data: "vehicle_name",orderable:false },
              { data: "customer_name",orderable:false },
              { data: "destination",orderable:false },
              { data: null, name:"booking_vehicles.rental_price",
                searchable:false,
                  orderable:true,
                  render:function(data, type, row){
                      return formatCurrency(row.rental_price);
                  }
              },
              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                    let html = `<div class="d-flex flex-column gap-1">`;
                    switch (row.trip_report_id) {
                      case 'Belum Laporan':
                        html += `
                          <span class="badge bg-danger-subtle text-danger-emphasis border border-info-subtle px-2 py-1">
                            Belum Laporan</span>`;
                        break;
  
                      default:
                        $.each(row.expenses, function(index, value) {
                          html += `
                          <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1">
                            ${value.expense_category}: <span class="fw-bold">${formatCurrency(value.amount)}</span></span>`;
                        });
                    }
                    return html += `</div>`;
                  }
              },
              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                      return formatCurrency(row.margin);
                  }
              },
              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                    switch (row.trip_report_id) {
                      case 'Belum Laporan':
                        return `<button class="btn btn-create btn-xs btn-info" title="Create Trip Report" 
                            data-booking_vehicle_id="${row.id}"
                            data-start_date="${row.start_date}"
                            data-end_date="${row.end_date}"
                            data-customer_name="${row.customer_name}"
                            data-destination="${row.destination}"
                            data-vehicle_name="${row.vehicle_name}"
                            data-rental_price="${row.rental_price}"
                            data-bs-target="#createModal"><i class="bi bi-plus"></i></button>`;
                        break;
  
                      default:
                        return `
                          <button class="btn btn-delete btn-xs btn-danger" title="Delete" 
                            data-id="${row.trip_report_id}"
                            data-customer_name="${row.customer_name}"
                            data-destination="${row.destination}"
                            data-vehicle_name="${row.vehicle_name}"
                            data-rental_price="${formatCurrency(row.rental_price)}"
                            data-bs-target="#deleteModal"><i class="bi bi-trash"></i></button>`;
                    }
                  }
              }

          ],

          order:[[0,'desc']]

      });
      table.on('draw.dt', function () {
            let info = table.page.info();
            let startNumber = info.start + 1; // Mendapatkan nomor awal di halaman tersebut

            table.column(0, { search: 'applied', order: 'applied' }).nodes().each(function (cell, i) {
                cell.innerHTML = startNumber + i;
            });
      });
    });
  </script>
<?= $this->endSection() ?>