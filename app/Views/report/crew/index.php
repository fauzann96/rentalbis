<?= $this->extend('default_layout/default') ?>

<?= $this->section('content') ?>

<div class="card card-default color-palette-box">
	<form action="<?=base_url(uri_string().'/view_report')?>" method="get" target="_blank">
		<div class="card-body row">
	   	    <div class="col-12 form-group row">
	            <label for="inputEmail3" class="col-sm-3 col-xs-12 col-form-label">Periode</label>
	            <div class="col-sm-9 col-xs-12">
	              	<div class="input-group">
			          	<input type="month" name="date" class="form-control" placeholder="Type your keywords here" value="<?= session()->get('reservation_date_filter') ?>" required>
			        </div>
	            </div>
	        </div>
	        <?= $this->include('report/crew/fleet_selection') ?>
		<div class="card-footer clearfix">
	    	<button type="submit" class="btn btn-success float-right">Buat Laporan</button>
		</div>
	</form>
</div>

<?= $this->endSection() ?> <!-- end content section -->


<?= $this->section('script') ?>

<script>

</script>

<?= $this->endSection() ?> <!-- end script section -->