
<select class="form-select" id="<?=$form_id?>" name="<?=$form_name?>">
    <option value="">Harap Pilih</option>
    <?php
    foreach ($options as $key => $value) {
        ?>
        <option value="<?=$key?>"><?=$value?></option>
        <?php
    }
    ?>
  
</select>
<span class="invalid-feedback" id="val-<?=$form_id?>"></span>

