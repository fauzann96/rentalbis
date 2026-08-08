<select class="form-control" id="<?=$select_id?>" name="<?=$select_name?>">
  <option value="">-- Pilih Status --</option>
  <?php 
    foreach ($options as $key => $value) {
        ?>
        <option value="<?=$value?>"><?=$value?></option>
        <?php
    }
  ?>
</select>