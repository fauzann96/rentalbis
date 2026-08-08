<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

    <div class="row">
      <div class="col-12">
        
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Manage Expenses</h3>
            <div class="card-tools">
              <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#exportExcelModal">
                  <i class="fas fa-file-excel me-1"></i> Export Excel
              </button>
              <a href="<?=base_url('/general-expense/create')?>" type="button" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i> Add New Expenses
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body table-responsive">
            <table id="general_expenseTable" class="table table-bordered table-striped table-hover dt-responsive nowrap" style="width:100%">
              <thead>
              <tr>
                <th>#</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Kendaraan</th>
                <th>Deskripsi</th>
                <th>Nominal</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>1</td>
                <td>Kuning</td>
                <td>Big bus</td>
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
<?= view_cell('App\Views\general_expense\vCell::ModalDelete') ?>
<?= view_cell('App\Views\general_expense\vCell::ModalExport') ?>
<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>
  <script>
    $(function () {

      const table= $('#general_expenseTable').DataTable({

          processing: true,
          serverSide: true,
          responsive: true,
          autoWidth: false,
          pageLength: 10,
          lengthChange: true, 

          ajax: {
              url: "<?= site_url('/api/general-expense/datatables') ?>",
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
              targets: [-1,0], // Mengincar kolom paling terakhir (Action)
              className: 'text-center' // Membuat teks & tombol ke tengah dan rapi vertikal
            }
          ],

          columns: [

              { data: null },

              { data: "date" },

              { data: "transaction_category_name" },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                    switch (row.vehicle_name){
                      case null:
                        return 'Tidak terkait kendaraan';
                        break;
                      default :
                        return row.vehicle_name;
                      }
                  }
              },

              { data: "description" },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){
                      return formatCurrency(row.amount);
                  }
              },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){

                      return `
                          <a href="<?=site_url()?>/general-expense/edit/${row.id}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil-square"></i></a>
                          <button class="btn btn-delete btn-sm btn-danger" title="Delete" data-id="${row.id}"
                            data-name="${row.name}"
                            data-vehicle_type_name="${row.vehicle_type_name}"
                            data-bs-target="#deleteModal"><i class="bi bi-trash"></i></button>
                      `;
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