<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

    <div class="row">
      <div class="col-12">
        
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Manage Payments</h3>
            <div class="card-tools">
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="paymentTable" class="table table-bordered table-striped table-hover dt-responsive nowrap" style="width:100%">
              <thead>
              <tr>
                <th>#</th>
                <th>Kode Booking</th>
                <th>Customer</th>
                <th>Total Harga</th>
                <th>Dibayar</th>
                <th>Sisa</th>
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
<?= view_cell('App\Views\payment\vCell::ModalDelete') ?>
<?= view_cell('App\Views\payment\vCell::ModalPrint') ?>
<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>
  <script>
    $(function () {
      var baseUrl = "<?= site_url('/api/payment/datatables')?>";
      var params = { 
          payment_status: "<?= $payment_status?>", 
      };

      // Serialize the object and append it
      var newUrl = baseUrl + "?" + $.param(params);

      const table = $('#paymentTable').DataTable({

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
              targets: [-1,1,0,5], // Mengincar kolom paling terakhir (Action)
              className: 'text-center' // Membuat teks & tombol ke tengah dan rapi vertikal
            }
          ],

          columns: [

              { data: null, searchable:false,
                  orderable:false,},

              { data: "code",name: "code" },

              { data: "customer_name",name: "customer_name" },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                      return formatCurrency(row.total_price);
                  }
              },
              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                      return formatCurrency(row.total_paid);
                  }
              },
              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                    let html='';
                    switch(row.status_pembayaran){

                          case "Belum Lunas":
                              html += `<span class="badge text-bg-danger" title="${row.status_pembayaran}">${formatCurrency(row.outstanding)}</span>`;
                              break;
                          case "Lunas":
                               html += `<span class="badge text-bg-success" title="${row.status_pembayaran}">${formatCurrency(row.outstanding)}</span>`;
                               break;
                          case "Lebih Bayar":
                               html += `<span class="badge text-bg-warning" title="${row.status_pembayaran}">${formatCurrency(row.outstanding)} !!!</span>`;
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
                    let html='';
                    switch(row.status_pembayaran){

                          case "Belum Lunas":
                              html += `<a href="<?=site_url()?>/payment/create/?booking_id=${row.id}" class="btn  btn-primary me-1" title="Buat pembayaran"><i class="bi bi-plus"></i></a>`;
                              html += `<button class="btn btn-print btn-warning" title="Print/Edit/Delete" data-booking_id="${row.id}"
                                data-code="${row.code}">
                              <i class="fas fa-print"></i> / <i class="bi bi-pencil-square"></i> / <i class="bi bi-trash"></i> 
                              </button>`;
                              break;
                          case "Lunas":
                              html += `<button class="btn btn-print btn-primary" title="Print/Edit/Delete" data-booking_id="${row.id}"
                                data-code="${row.code}">
                              <i class="fas fa-print"></i> / <i class="bi bi-pencil-square"></i> / <i class="bi bi-trash"></i> 
                          </button>`;
                               break;
                          case "Lebih Bayar":
                               html += `<span class="badge text-bg-warning" title="${row.status_pembayaran}">${formatCurrency(row.outstanding)} !!!</span>`;
                               break;
                          default:
                              html += `<span class="badge text-bg-danger">not implemented</span>`;
                    }
                    return html;
                  }
              }

          ],

          order:[[1,'desc']]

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