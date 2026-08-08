<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

    <div class="row">
      <div class="col-12">
        
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Manage Booking Rental</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#bookingExportModal">
                  <i class="fas fa-file-excel me-1"></i> Export Excel
              </button>
              <a href="<?=base_url('/booking/create')?>" type="button" class="btn btn-sm btn-primary">
                <i class="fas fa-user-plus"></i> Add New Booking
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body table-responsive">
            <table id="bookingTable" class="table table-bordered table-striped table-hover dt-responsive nowrap" style="width:100%">
              <thead>
              <tr>
                <th>#</th>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Customer</th>
                <th>Tujuan</th>
                <th>Harga</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>1</td>
                <td>8-9 Agustus 2026</td>
                <td>Solo</td>
                <td>Rp 1230</td>
                <td><span class="badge badge-success">Lunas</span></td>
                <td>
                  <button class="btn btn-xs btn-info" title="Edit"><i class="fas fa-edit"></i></button>
                  <button class="btn btn-xs btn-danger" title="Delete"><i class="fas fa-trash"></i></button>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
          <!-- /.card-body -->
        </div>
        <!-- /.card -->

      </div>
    </div>
  </div>
<?= view_cell('App\Views\booking\vCell::ModalDelete') ?>
<?= view_cell('App\Views\booking\vCell::ModalExport') ?>
<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>
  <script>
    $(function () {

      const table = $('#bookingTable').DataTable({

          processing: true,
          serverSide: true,
          responsive: true,
          autoWidth: false,
          pageLength: 10,
          lengthChange: true, 

          ajax: {
              url: "<?= site_url('/api/booking/datatables') ?>",
              type: "POST",
            dataSrc: function(json) {
              $('#loadingArea').hide();

              $('#tableArea').show();

                $('input[name="<?= csrf_token() ?>"]')
                    .val(json.token);

                return json.data;
            },
            error: function(xhr, textStatus, err) {
              if (xhr.status === 401) {
                window.location.href = '<?=base_url("/login")?>';
                return;
              }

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
              targets: [-1,1,0,6], // Mengincar kolom paling terakhir (Action)
              className: 'text-center' // Membuat teks & tombol ke tengah dan rapi vertikal
            }
          ],

          columns: [

              { data: null, orderable:false },

              { data: "code", orderable:false },

              { data: null, name:"start_date",
                searchable:false,
                  orderable:true,
                  render:function(data, type, row){
                      return `
                        <div class="d-flex flex-column gap-1">
                          <span class="badge bg-light text-dark border text-start py-1.5 px-2 text-center">
                            <i class="bi bi-calendar-event me-1 text-primary"></i> ${dateIndo(row.start_date)}
                          </span>
                          <div class="text-center text-muted small lh-1 my-0">↓</div>
                          <span class="badge bg-light text-dark border text-start py-1.5 px-2 text-center">
                            <i class="bi bi-calendar-check me-1 text-success"></i> ${dateIndo(row.end_date)}
                          </span>
                        </div>
                      `;
                  }
              },

              { data: "customer_name" },

              { data: "destination" },

              { data: "total_price",
                render: function(data){
                  return formatCurrency(data);
                },
              },
              { data: null,
                  render: function(data, type, row){
                    let html = ``;

                      switch(row.status_laporan){

                          case "Laporan Belum Lengkap":
                              html += `<span class="badge text-bg-primary">Laporan Belum Lengkap</span>`;
                              break;
                          case "Sudah Laporan":
                               html += `<span class="badge text-bg-success">Sudah Laporan</span>`;
                               break;
                          case "Belum Laporan":
                               html += `<span class="badge text-bg-danger">Belum Laporan</span>`;
                               break;
                          default:
                              html += `<span class="badge text-bg-danger">not implemented</span>`;
                      }
                      switch(row.status_pembayaran){

                          case "Belum Lunas":
                              html += `<span class="badge text-bg-primary">Belum Lunas</span>`;
                              break;
                          case "Belum Bayar":
                               html += `<span class="badge text-bg-danger">Belum Bayar</span>`;
                               break;
                          case "Lunas":
                               html += `<span class="badge text-bg-success">Lunas</span>`;
                               break;
                          case "Lebih Bayar":
                               html += `<span class="badge text-bg-warning">Kelebihan Bayar !</span>`;
                               break;
                          default:
                              html += `<span class="badge text-bg-danger">not implemented</span>`;
                      }
                    return html;

                  }
              },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){

                      return `
                          <a href="<?=site_url()?>/booking/view/${row.id}" class="btn btn-sm btn-info" title="View"><i class="bi bi-eye"></i></a>
                          <button class="btn btn-delete btn-sm btn-danger" title="Delete" data-id="${row.id}"
                            data-customer_name="${row.customer_name}"
                            data-destination="${row.destination}"
                            data-total_price="${formatCurrency(row.total_price)}"
                            data-bs-target="#deleteModal"><i class="bi bi-trash"></i></button>
                      `;
                  }
              }

          ],

          order:[[2,'desc']]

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