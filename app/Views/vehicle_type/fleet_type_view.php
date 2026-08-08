<?= $this->extend('default_layout/default') ?>

<?= $this->section('content') ?>

<div class="row">
	<div class="col-sm-3 col-md-3 col-xs-12">
		<div class="card">
			<div class="card-body">
				<strong>Kapasitas Kursi</strong>
				<p class="text-muted">
                  <?= $fleet_data['seat_capacity']?>
                </p>
                <hr>
                <strong>Konfigurasi Kursi</strong>
				<p class="text-muted">
                  <?= $fleet_data['seat_configuration']?>
                </p>
			</div>
			<div class="card-footer text-center">
				<div class="btn-group">
                    <a href="<?= base_url(uri_string().'/delete')?>" type="button" class="btn btn-danger">Hapus</a>
                    <a href="<?= base_url(uri_string().'/edit')?>" type="button" class="btn btn-default">Edit</a>
                </div>
			</div>
		</div>
	</div>
	<div class="col-sm-9 col-md-9 col-xs-12">
		<div class="card">
			<div class="card-header">
				<h3 class="card-title">Daftar Armada</h3>
			</div>
			<div class="card-body">
				123
			</div>
		</div>
	</div>
</div>

<?= $this->endSection() ?> <!-- end content section -->