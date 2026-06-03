<?php
// 22 01 2026
// incluir los medios de pago para facturacion electronica segun dian

// medios de pago
$query="SELECT * from fe_co_centauris_payment_methods";
$result = mysqli_query($conn3, $query);
$medios_pago = [];
while ($row = mysqli_fetch_assoc($result)) {
    $medios_pago[$row['code']] = utf8_encode($row['name']);
}

// agregar input de seleccion de medios de pago en el formulario
?>
<label for="">Medios de Pago DIAN</label>
<select name="datos[fe_co_centauris_id]" id="fe_co_centauris_id" class="form-control" required>
    <option value="">-- Seleccionar Medio de Pago Homologado --</option>
    <?php foreach ($medios_pago as $id => $name) { ?>
        <option value="<?= $id ?>" <?= ($rowConfig != null && $rowConfig['fe_co_centauris_id'] == $id ? 'selected' : '') ?> ><?= $name ?></option>
    <?php } ?>
</select>