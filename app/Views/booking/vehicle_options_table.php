

<!--content here-->
<table class="table table-bordered" role="table" id="tblVehicles" name="tblVehicles">
    <thead>
    <tr>
      <th style="width: 10px" scope="col">#</th>
      <th scope="col">Nama</th>
      <th scope="col">Harga</th>
      <th style="min-width:80px; width: 150px;" scope="col">Action</th>
    </tr>
    </thead>
    <tbody>
    <tr class="align-middle">
      <td>1.</td>
      <td>Update software</td>
      <td>
        <div class="progress progress-xs">
          <div class="progress-bar progress-bar-danger" style="width: 55%"></div>
        </div>
      </td>
      <td class="text-center">
        <div class="btn-group mb-2 align-middle" role="group" aria-label="Basic outlined example">
            <button type="button" class="btn  btn-outline-primary btn-sm">Edit</button>
            <button type="button" class="btn btn-outline-primary btn-sm">Hapus</button>
        </div>
      </td>
    </tr>
    </tbody>
    <tfoot>
        <!-- Total Row -->
        <tr class="table-light fw-bold">
            <td colspan="2" class="text-end">Total Price:</td>
            <td id="total-price-display" class="text-end">0</td>
            <td></td>
        </tr>
        <!-- Add Button Row -->
        <tr>
            <td colspan="3"></td>
            <td>
                <button type="button" class="btn btn-primary btn-sm" id="btnAdd">Tambah</button>
            </td>
        </tr>
    </tfoot>
</table>
<span class="invalid-feedback" id="val-vehicles"></span>


<?= $this->section('modals') ?>

	<div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <div class="modal-content">

                <form id="addVehicleForm">

                    <div class="modal-header bg-primary text-white py-2">

                      <h5 class="modal-title fs-6 fw-bold" id="modalTitle">Tambah Kendaraan</h5>
                      
                      <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">

                        <input type="hidden" id="rowIndex">

                        <div class="mb-3">
                            <label for="vehicle_type_id" class="form-label mb-1 fw-bold">Kendaraan</label>
                            <?= view_cell('App\Views\vehicle\VehicleCell::OptionsByType') ?> 
                        </div>

                        <div class="mb-3">
                            <label for="" class="form-label mb-1 fw-bold">Harga Sewa</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>

                                <input
                                    type="text"
                                    class="form-control text-right amount"
                                    id="rental_price"
                                    name="rental_price"
                                    placeholder="0"
                                    required>
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer py-2">
                      <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">
                        Batal
                      </button>
                      <button type="submit" class="btn btn-sm btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                      </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


<?= $this->endSection() ?>

<?= $this->section('page_script') ?>
<script>
	$(document).ready(function () {

        renderTable();
      
    });


    let vehicles = [];

    function renderTable() {

        let tbody = $("#tblVehicles tbody");

        tbody.empty();

        let totalPrice = 0;
        $.each(vehicles, function(index, item) {
            let rental_price = parseInt(item.rental_price) || 0;
            console.log(rental_price);
            totalPrice += rental_price;
            tbody.append(`
                <tr data-index="${index}">
                    <td>${index + 1}</td>

                    <td>${item.vehicle_name}</td>

                    <td class="text-right">
                        ${formatCurrency(item.rental_price)}
                    </td>

                    <td>
                        <button type="button" class="btn btn-warning btn-sm btnEdit">
                            Edit
                        </button>

                        <button type="button" class="btn btn-danger btn-sm btnDelete">
                            Hapus
                        </button>
                    </td>

                </tr>
            `);

        });
        
        $("#total-price-display").text(formatCurrency(totalPrice));

    }
    $("#btnAdd").click(function(){

        $("#modalTitle").text("Tambah Kendaraan");

        $("#rowIndex").val("");

        $("#vehicle_type_id").val("");

        $("#vehicle_id").val("");

        $("#rental_price").val("");

        $("#addModal").modal("show");

        renderTable();

    });

    $("#addVehicleForm").submit(function (e) {

        e.preventDefault();

        let index = $("#rowIndex").val();
        console.log($("#expenseAmount").val());
        let item = {

            vehicle_type_id: $("#vehicle_type_id").val(),

            vehicle_id: $("#vehicle_id").val(),

            vehicle_name: $("#vehicle_id").find(':selected').text(),

            rental_price:  $("#rental_price").val().replace(/[.,]/g, "") || 0,

        };

        if (index === "") {

            vehicles.push(item);

        } else {

            vehicles[index] = item;

        }

        renderTable();

        $("#addModal").modal("hide");

    });

    $(document).on("click",".btnDelete",function(){

        let index = $(this).closest("tr").data("index");

        if(confirm("Delete this item?")){

            vehicles.splice(index,1);

            renderTable();

        }

    });

    $(document).on("click", ".btnEdit", function () {

        let index = $(this).closest("tr").data("index");

        let item = vehicles[index];

        $("#modalTitle").text("Edit Pengeluaran");

        $("#rowIndex").val(index);

        $("#vehicle_type_id").val(item.vehicle_type_id);

        $("#vehicle_id").data("pending-val", item.vehicle_id);

        $("#vehicle_type_id").trigger('change');

        $("#vehicle_id").val(item.vehicle_id).trigger('change');

        $("#rental_price").val(item.rental_price);

        $("#addModal").modal("show");

    });
</script>

    

<?= $this->endSection() ?>