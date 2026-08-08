
            // Cek apakah option-nya sudah di-load oleh Cell atau belum
						if ($('#booking_id option').length > 1) {
						    // Jika Cell sudah selesai duluan, langsung set nilainya
						    $('#booking_id').val(data.booking_id).trigger('change');
						} else {
						    // Jika Cell belum selesai load, titipkan nilainya di data-pending-val
						    $('#booking_id').data("pending-val", data.booking_id);
						}
