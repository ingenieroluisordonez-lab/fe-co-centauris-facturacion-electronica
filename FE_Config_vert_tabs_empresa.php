<div class="row m-0 p-0">
    <div class="col-md-12">
        <div class="form-group">
            <label for="">Nombre</label>
            <input type="text" class="form-control" name="datos[establishment_name]" value="<?= $rowConfig['establishment_name'] ?>" autocomplete="new-password">
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="">NIT</label>
            <input type="text" class="form-control" name="datos[establishment_identification_number]" value="<?= $rowConfig['establishment_identification_number'] ?>" autocomplete="new-password">
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="">Dirección</label>
            <input type="text" class="form-control" name="datos[establishment_address]" value="<?= $rowConfig['establishment_address'] ?>" autocomplete="new-password">
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="">Teléfono</label>
            <input type="text" class="form-control" name="datos[establishment_phone]" value="<?= $rowConfig['establishment_phone'] ?>" autocomplete="new-password">
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="">Municipio</label>
            <select name="datos[establishment_municipality]" id="establishment_municipality" class="form-control" required>
                <option value="" disabled selected>Seleccione...</option>
                <?php foreach ($municipalities as $doc) { ?>
                    <option value="<?= $doc['id'] ?>" <?= $doc['id'] == $rowConfig['establishment_municipality'] ? 'selected' : '' ?>><?= $doc['name'] ?></option>
                <?php } ?>
            </select>
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="">Correo</label>
            <input type="text" class="form-control" name="datos[establishment_email]" value="<?= $rowConfig['establishment_email'] ?>" autocomplete="new-password">
        </div>
    </div>

    <div class="col-md-12">
        <div class="form-group">
            <label for="type_regime_id">Régimen</label>
            <select class="form-control" name="datos[type_regime_id]" required>
                <option value="">Seleccione...</option>
                <option value="1" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 1 ? 'selected' : '') ?>>Responsable de IVA</option>
                <option value="2" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 2 ? 'selected' : '') ?>>No Responsable de IVA</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="type_organization_id">Tipo de Organización</label>
            <select class="form-control" name="datos[type_organization_id]" required>
                <option value="">Seleccione...</option>
                <option value="1" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 1 ? 'selected' : '') ?>>Persona Jurídica y asimiladas</option>
                <option value="2" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 2 ? 'selected' : '') ?>>Persona Natural y asimiladas</option>
            </select>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="type_document_identification_id">Tipo de Identificación</label>
            <select class="form-control" name="datos[type_document_identification_id]" required>
                <option value="">Seleccione...</option>
                <?php foreach ($type_document_identifications as $type_document_identification) { ?>
                    <option value="<?= $type_document_identification['id'] ?>" <?= ($rowConfig != null && $rowConfig['type_document_identification_id'] == $type_document_identification['id'] ? 'selected' : '') ?>><?= $type_document_identification['name'] ?></option>
                <?php } ?>
            </select>
        </div>
    </div>
</div>