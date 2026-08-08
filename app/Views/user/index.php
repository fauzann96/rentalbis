<?= $this->extend('lte_layout/collapsed_sidebar') ?>

<?= $this->section('app_content') ?>

    <div class="row">
      <div class="col-12">
        
        <!-- Default box -->
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Manage Registered Users</h3>
            <div class="card-tools">
              <a href="<?=base_url('/user/create')?>" type="button" class="btn btn-sm btn-primary">
                <i class="fas fa-user-plus"></i> Add New User
              </a>
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="userTable" class="table table-bordered table-striped table-hover dt-responsive nowrap" style="width:100%">
              <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>1</td>
                <td>John Doe</td>
                <td>john@example.com</td>
                <td><span class="badge badge-danger">Administrator</span></td>
                <td><span class="badge badge-success">Active</span></td>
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
<?= view_cell('App\Views\user\UserCell::ModalDelete') ?>
<?= $this->endSection() ?> <!-- end content section -->


<!-- Page specific script -->
<?= $this->section('page_script') ?>
  <script>
    $(function () {

      $('#userTable').DataTable({

          processing: true,
          serverSide: true,
          responsive: true,
          autoWidth: false,
          pageLength: 10,
          lengthChange: true, 

          ajax: {
              url: "<?= site_url('/api/user/datatables') ?>",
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
              targets: [-1,0,3,4], // Mengincar kolom paling terakhir (Action)
              className: 'text-center' // Membuat teks & tombol ke tengah dan rapi vertikal
            }
          ],

          columns: [

              { data: "id" },

              { data: "name", name:"name" },

              { data: "email" },

              { data: "role" },

              { data: "status",
                  render: function(data){

                      switch(data){

                          case "ACTIVE":
                              return '<span class="badge bg-success">Aktif</span>';

                          case "INACTIVE":
                              return '<span class="badge bg-primary">Tidak Aktif</span>';

                          default:
                              return '<span class="badge bg-danger">not implemented</span>';
                      }

                  }
              },

              { data: null,
                searchable:false,
                  orderable:false,
                  render:function(data, type, row){

                      return `
                          <a href="<?=site_url()?>/user/edit/${row.id}" class="btn btn-xs btn-warning" title="Edit"><i class="bi bi-pencil-square"></i></a>
                          <button class="btn btn-delete btn-xs btn-danger" title="Delete" data-id="${row.id}"
                            data-name="${row.name}"
                            data-bs-target="#deleteModal"><i class="bi bi-trash"></i></button>
                      `;
                  }
              }

          ],

          order:[[0,'desc']]

      });
    });
  </script>
<?= $this->endSection() ?>