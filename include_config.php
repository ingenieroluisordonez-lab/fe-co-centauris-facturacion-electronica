<?php
$NameTableFE = "fe_co_centauris_config";
$QueryConfigFE = "SELECT * FROM {$NameTableFE} WHERE ID_Principal = '{$_SESSION['ID_principal']}' AND activo='1' ";
$ResultConfigFE = mysqli_query($conn3, $QueryConfigFE);
$RowConfigFE = [];
if ($ResultConfigFE) {
    $RowConfigFE = mysqli_fetch_array($ResultConfigFE);
}

$idConfigFe = intval($RowConfigFE["id"]);


$query_municipality = "SELECT * FROM fe_co_centauris_municipalities";
$result_municipality = mysqli_query($conn3, $query_municipality);
$municipalities = [];
while ($row = mysqli_fetch_assoc($result_municipality)) {
    // utf8
    $row['name'] = utf8_encode($row['name']);
    $municipalities[] = $row;
}

// type_document_identifications
$query_type_document_identifications = "SELECT * FROM fe_co_centauris_type_document_identifications";
$result_type_document_identifications = mysqli_query($conn3, $query_type_document_identifications);
$type_document_identifications = [];
while ($row = mysqli_fetch_assoc($result_type_document_identifications)) {
    // utf8
    $row['name'] = utf8_encode($row['name']);
    $type_document_identifications[] = $row;
}

// type_liability
$query_type_liability = "SELECT * FROM fe_co_centauris_type_liabilities";
$result_type_liability = mysqli_query($conn3, $query_type_liability);
$type_liability = [];
while ($row = mysqli_fetch_assoc($result_type_liability)) {
    // utf8
    $row['name']        = utf8_encode($row['name']);
    $type_liability[]   = $row;
}




?>




<div class="col-md-12 mb-2">
    <center><h3 for="">Datos de Facturacion Electrónica - Colombia</h3></center>
    <center><h4 for=""><b>Proveedor: </b> CENTAURIS</h4></center>
</div>

<div class="col-md-12">
    <hr>
</div>

<div class="col-md-12" id="vert_tabs_auth" role="tabpanel" aria-labelledby="vert_tabs_auth-tab">
    <div class="row m-0 p-0">
        <div class="col-md-12">
            <h5 class="text-center">Autenticacion</h5>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Token</label>
                <input type="text" class="form-control" name="datos_fe[token]" value="<?= $RowConfigFE["token"] ?>" <?= $RowConfigFE["token"] <> "" ? "readonly" : "" ?> >
            </div>
        </div>
        <div class="col-md-6">
            <div class="form-group">
                <label for="">Password</label>
                <input type="text" class="form-control" name="datos_fe[password]" value="<?= $RowConfigFE["password"] ?>" <?= $RowConfigFE["password"] <> "" ? "readonly" : "" ?> >
            </div>
        </div>
    </div>
</div>

<div class="col-md-12">
    <hr>
</div>


<div class="col-md-12 row">
    <div class="col-md-12">
        <h5 class="text-center">Resolución </h5>
    </div>
    <div class="col-md-6">
        <a style="width:100%" class="btn btn-outline-info rounded-pill" href="FECO_CENTAURIS_RegistroConsecutivo">Nueva Resolución</a>
    </div>
    <div class="col-md-6">
        <a style="width:100%" class="btn btn-outline-info rounded-pill" href="FECO_CENTAURIS_ConsecutivoxUsuario">Asociacion de resolucion a usuarios</a>
    </div>

</div>


<div class="col-md-12">
    <hr>
</div>

<div class="col-md-12">
    <div class="row m-0 p-0">
        
        <div class="col-md-12">
            <h5 class="text-center">Resolución RIAS</h5>
        </div>

        <div class="col-md-4 ">
            <div class="form-group">
                <label for="">Resolución</label>
                <input type="text" class="form-control" name="datos_fe[resolution_number_rias]" value="<?= $RowConfigFE["resolution_number_rias"] ?>">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="">Prefijo Factura</label>
                <input type="text" class="form-control" name="datos_fe[prefix_rias]" value="<?= $RowConfigFE["prefix_rias"] ?>">
            </div>
        </div>

        <div class="col-md-4">
            <div class="form-group">
                <label for="">No. Factura</label>
                <input type="number" class="form-control" name="datos_fe[no_factura_rias]" value="<?= $RowConfigFE["no_factura_rias"] ?>">
                <small>Ultima factura de venta</small>
            </div>
        </div>

    </div>
</div>


<div class="col-md-12">
    <hr>
</div>

<div class="col-md-12">
    <div class="row m-0 p-0">
        <div class="col-md-12">
            <h5 class="text-center">Adicionales</h5>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="">Encabezado</label>
                <textarea name="datos_fe[head_note]" class="form-control" id=""><?= $RowConfigFE["head_note"] ?></textarea>
                <small>TEXTO LIBRE QUE DEBE POSICIONARSE EN EL ENCABEZADO DE PAGINA DE LA REPRESENTACIÓN GRÁFICA DE LA FACTURA ELECTRÓNICA</small>
            </div>
        </div>
        <div class="col-md-12">
            <div class="form-group">
                <label for="">Pie</label>
                <textarea name="datos_fe[foot_note]" class="form-control" id=""><?= $RowConfigFE["foot_note"] ?></textarea>
                <small>TEXTO LIBRE QUE DEBE POSICIONARSE EN EL PIE DE PAGINA DE LA REPRESENTACIÓN GRÁFICA DE LA FACTURA ELECTRÓNICA</small>
            </div>
        </div>
    </div>
</div>


<input type="hidden" class="form-control" required value="<?=$NameTableFE?>" name="table_fe">
<input type="hidden" class="form-control" required value="<?= $idConfigFe ?>" name="datos_fe[id]">
<input type="hidden" class="form-control" required value="<?=$_SESSION["ID"]?>" name="datos_fe[usuario_id]">
<input type="hidden" class="form-control" required value="<?=$_SESSION["ID_principal"]?>" name="datos_fe[ID_principal]">