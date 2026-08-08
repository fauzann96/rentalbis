<div class="col-12 row" id="fleet_selection">
	<div class="col-xs-12 col-sm-6 col-md-6 mb-1">
		<select name='fleet_type' id='fleet_type' class="form-control custom-select" title="Pilih jenis kendaraan yang disewa" onchange="checkValue(this)"><?= view_cell('FormOptions::fleetType',['selected' => $fleet_maintenance['type_seq'] ?? null,'select_all' => 1]) ?>
		</select>
    </div>
    <div class="col-xs-12 col-sm-6 col-md-6">
		<select name='fleet_seq' id='fleet_seq' class="form-control custom-select" title="Pilih jenis kendaraan yang disewa">
			<option disabled>Pilih tipe terlebih dahulu</option>
		</select>
    </div>
</div>

<?= $this->section('script') ?>
<script>
	$(document).ready(function() {
		$('#fleet_seq').prop('disabled',true);
	});
	function checkValue(args) {
		if($('#fleet_type').val() == 0){
			$('#fleet_seq').prop('disabled',true);
			$('#fleet_seq').empty();
		}else{
			$('#fleet_seq').prop('disabled',false);
			getFleetOptions();
		}
	}	
	function getFleetOptions() {
		let post_data = {
			//'<?=csrf_token()?>' : '<?= csrf_hash() ?>',
			'fleet_type_seq' : $('#fleet_type').val(),
		};
		$.ajax({
		    url: "<?= base_url('fleet/get_options_by_type') ?>", // Replace with your actual API endpoint
		    type: "POST",
		    //contentType: "application/json; charset=utf-8", // Indicate that you are sending JSON
		    dataType: "json", // Expecting JSON in return
		    //data: JSON.stringify(form_data), // Serialize your JavaScript object to a JSON string
		    data : post_data,
		    async : false,
		    beforeSend: function(){
		        showProgress(30);
		    },
		    complete: function(){
		        showProgress(100);
		        hideProgress();
		    },
		    success: function(response) {
		    	showProgress(50);
		    	//console.log(argument);
		        //console.log("Success:", response.data);
		        $('#fleet_seq').empty();
		        const selectElement = document.getElementById("fleet_seq");
		        const newOption = document.createElement("option");
				newOption.textContent = 'Semua';
				newOption.value = 0;
				newOption.disabled = false;
				newOption.selected = true;
				selectElement.appendChild(newOption);
		        try{
		        	$.each(response.data,function(index,value){
		        		const newOption = document.createElement("option");
						newOption.textContent = value.fleet_name;
						newOption.value = value.fleet_id;
						selectElement.appendChild(newOption);
						showProgress(50);
		        	});//end each
		        	//$('#fleet_seq').val(argument);
		        }catch(error) {
		        	toastr.error("Ada kesalahan pada data, mohon hubungi vendor");
		        }
		    },
		    error: function(xhr, status, error) {
		    	try {
		    		var count = 0;
		            const jsonData = JSON.parse(xhr.responseText);
		            toastr.error(jsonData);
		        }
		        catch(error) {
		        	toastr.error('Undefined error');
			        console.error("An error occurred:", error.message);
			    }
			    hideProgress();
		    }

		}); //end ajax
	}

</script>
<?= $this->endSection() ?> <!-- script -->