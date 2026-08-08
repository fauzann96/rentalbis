<?= $this->extend('default_layout/default') ?>

<?= $this->section('content') ?>

<?php
  function tgl_indo($tanggal){
    $bulan = array (
      1 =>   'Januari',
      'Februari',
      'Maret',
      'April',
      'Mei',
      'Juni',
      'Juli',
      'Agustus',
      'September',
      'Oktober',
      'November',
      'Desember'
    );
    $pecahkan = explode('-', $tanggal);
    
    // variabel pecahkan 0 = tanggal
    // variabel pecahkan 1 = bulan
    // variabel pecahkan 2 = tahun
   	if(!isset($pecahkan[2])){
   		 return $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
   		}else{


	    return $pecahkan[2] . ' ' . $bulan[ (int)$pecahkan[1] ] . ' ' . $pecahkan[0];
		}
  }
?>

<div class="card card-default color-palette-box">
	<div class="card-header">
		<div class="col-12 col-md-12 col-sm-12 col-lg-12">
			<h4>Laporan Crew <?= tgl_indo($report_period) ?></h4>
		</div>
	</div>
	<div class="card-body table-responsive p-0" style="height : 500px">	
		<?php
			if($report_data){
			?>
			<div class="col-12 col-md-12 col-sm-12 col-lg-12">
				<table class="table table-bordered table-head-fixed">
					<thead class="text-center">
						<th>Tanggal</th>
						<th>Nama</th>
						<th>Tujuan</th>
						<th>Keterangan</th>
						<th>Harga</th>
						<th>BBM</th>
						<th>Toll</th>
						<th>Driver</th>
						<th>Kernet</th>
						<th>Total</th>
					</thead>
					<tbody>
					<?php 
						$fleet_id_temp = array();
						foreach ($report_data as $key => $value) { 
							if(!in_array($value['fleet_id'], $fleet_id_temp)){
			                    array_push($fleet_id_temp, $value['fleet_id']);
			                ?>
			                    <td colspan="10" class="text-center"><b><?=$value['fleet_name']." (".$value['fleet_type_name'].")"?></b></td>
			                <?php 
			            	}
						?>
						<tr>
							<td class="text-center"><?=date('d',strtotime($value['start_date']))."-".date('d',strtotime($value['end_date']))?></td>
			                <td><?=$value['reservation_name']?></td>
			                <td><?=$value['destination']?></td>
			                <td><?=$value['information']?></td>
			                <td><?=number_to_currency($value['rental_price'] ?: 0, 'IDR', 'ID', 0)?></td>
			                <td><?=number_to_currency($value['tr_fuel_costs'] ?: 0, 'IDR', 'ID', 0)?></td>
			                <td><?=number_to_currency($value['tr_toll_fees'] ?: 0, 'IDR', 'ID', 0)?></td>
			                <td><?=number_to_currency($value['tr_driver_fees'] ?: 0, 'IDR', 'ID', 0)?></td>
			                <td><?=number_to_currency($value['tr_conductor_fees'] ?: 0, 'IDR', 'ID', 0)?></td>
			                <td><?=number_to_currency($value['total_margin'] ?: 0, 'IDR', 'ID', 0)?></td>
						</tr>
						<?php
						}
					?>
					</tbody>
				</table>
			</div>
			<?php
			} 
		?>
	</div>
	<div class="card-footer">
		<a href="<?= str_replace('view', 'pdf', $_SERVER['REQUEST_URI']) ?>"type="button" class="btn btn-primary float-right" style="margin-right: 5px;">
		    <i class="fas fa-download"></i> Generate PDF
		</a>
		<a href="<?= str_replace('view', 'excel', $_SERVER['REQUEST_URI']) ?>" type="button" class="btn btn-success float-right" style="margin-right: 5px;">
		    <i class="far fa-file-excel"></i> Export Excel
		</a>
	</div>
</div>
<?= $this->endSection() ?> <!-- end content section -->


<?= $this->section('script') ?>

<script>

</script>

<?= $this->endSection() ?> <!-- end script section -->