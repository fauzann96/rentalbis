<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

    <div class="row">
      <div class="col-12">
        
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Manage Vehicle Type</h3>
            <div class="card-tools">
              <a href="<?=base_url('/vehicle-type/create')?>" type="button" class="btn btn-sm btn-primary">
                <i class="fas fa-user-plus"></i> Add New Type
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="vehicleTypeTable" class="table table-bordered table-striped table-hover dt-responsive nowrap" style="width:100%">
              <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Capacity</th>
                <th>Seat Configuration</th>
                <th>Total Unit</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>1</td>
                <td>Big Bus</td>
                <td>52</td>
                <td><span class="badge badge-danger">3-2</span></td>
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
<?= view_cell('App\Views\vehicle_type\VehicleTypeCell::ModalDelete') ?>
<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>
  <script>
    $(function () {

      const table = $('#vehicleTypeTable').DataTable({

          processing: true,
          serverSide: true,
          responsive: true,
          autoWidth: false,
          pageLength: 10,
          lengthChange: true, 

          ajax: {
              url: "<?= site_url('/api/vehicle-type/datatables') ?>",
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
              targets: [-1,0,2,3,4], // Mengincar kolom paling terakhir (Action)
              className: 'text-center' // Membuat teks & tombol ke tengah dan rapi vertikal
            }
          ],

          columns: [

              { data: "id" },

              { data: "name" ,name: "name"},

              { data: "seat_capacity" },

              { data: "seat_configuration" },

              { data: "total_vehicles" },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){

                      return `
                          <a href="<?=site_url()?>/vehicle-type/edit/${row.id}" class="btn btn-xs btn-warning" title="Edit"><i class="bi bi-pencil-square"></i></a>
                          <button class="btn btn-delete btn-xs btn-danger" title="Delete" data-id="${row.id}"
                            data-name="${row.name}"
                            data-seat_capacity="${row.seat_capacity}"
                            data-seat_configuration="${row.seat_configuration}"
                            data-bs-target="#deleteModal"><i class="bi bi-trash"></i></button>
                      `;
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