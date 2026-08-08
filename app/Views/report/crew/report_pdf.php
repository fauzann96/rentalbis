<style>
	.table-bordered {
	    border: 1px solid #dee2e6;
	    border-collapse: collapse;
	}
	.table td, .table th {
	    padding: .75rem;
	    vertical-align: top;
	    border-top: 1px solid black;
	}
	.table-bordered td, .table-bordered th {
	    border: 1px solid black;
	}
	.text-center {
	    text-align: center !important;
	}
	.h4, h4 {
	    font-size: 1.5rem;
	}
	.h1, .h2, .h3, .h4, .h5, .h6, h1, h2, h3, h4, h5, h6 {
	    margin-bottom: .5rem;
	    font-family: inherit;
	    font-weight: 500;
	    line-height: 1.2;
	    color: inherit;
	}
	h4 {
	    display: block;
	    margin-block-start: 1.33em;
	    margin-block-end: 1.33em;
	    margin-inline-start: 0px;
	    margin-inline-end: 0px;
	    font-weight: bold;
	    unicode-bidi: isolate;
	}
</style>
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
	if($report_data){
	?>
	<h4>Laporan Crew <?= tgl_indo($report_period) ?></h4>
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
	                <tr>
	                    <td colspan="10" class="text-center"><b><?=$value['fleet_name']." (".$value['fleet_type_name'].")"?></b>
	                    </td>
	                </tr>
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