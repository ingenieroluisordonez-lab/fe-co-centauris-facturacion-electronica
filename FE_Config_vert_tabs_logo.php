<div class="row m-0 p-0">
    <div class="col-md-12">
        <div class="form-group">
            <label for="">Logo</label>
            <input type="file" class="form-control" name="archivos[logo|FE_CO_CENTAURIS/logo/]" accept=".jpg">
        </div>
        <?php  if (!empty($rowConfig['logo'])) { ?>
            <img src='<?=$Base?>FE_CO_CENTAURIS/logo/<?=$rowConfig['logo']?>' style="height: 150px; width: auto; max-width: 100%;">
        <?php } ?>
    </div>
</div>