<?php
include '../header.php';
include '../menu.php';

$tabla = "fe_co_centauris_proveedores";
$page = 'FECO_CENTAURIS_Docso_ControlProveedores';

// cargar datos
$proveedorId    = $_GET['iD'];
$type_get       = $_GET['type'];
$queryConfig = "SELECT * FROM $tabla 
                WHERE 1=1
                AND proveedor_id = '{$proveedorId}'
                LIMIT 1";
$resultConfig = mysqli_query($conn3, $queryConfig);
$rowConfig = mysqli_fetch_assoc($resultConfig);

$row_proveedor     = [];
if ($type_get == '1') {
    $query_proveedor   = "SELECT * FROM sproveedores WHERE id = '{$proveedorId}'";
    $result_proveedor  = mysqli_query($conn3, $query_proveedor);
    $row_proveedor     = mysqli_fetch_assoc($result_proveedor);
}

// tablas necesarias

// municipality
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
    $row['name'] = utf8_encode($row['name']);
    $type_liability[] = $row;
}

?>

<div class="content-wrapper p-3">
    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="col-xs-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <div class="float-left">
                                    <h4>Datos Facturación electrónica</h4>
                                </div>
                            </div>
                            <form id="customForm">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-10">
                                            <div class="form-group">
                                                <label for="identification_number">Número de Identificación</label>
                                                <input type="text" class="form-control" name="datos[identification_number]" value="<?= ($rowConfig != null ? $rowConfig['identification_number'] : $row_proveedor["rut"]) ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="form-group">
                                                <label for="dv">DV</label>
                                                <input type="text" class="form-control" name="datos[dv]" value="<?= ($rowConfig != null ? $rowConfig['dv'] : '') ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label for="name">Nombre</label>
                                                <input type="text" class="form-control" name="datos[name]" value="<?= ($rowConfig != null ? $rowConfig['name'] : $row_proveedor["nombre"] )  ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="phone">Teléfono</label>
                                                <input type="text" class="form-control" name="datos[phone]" value="<?= ($rowConfig != null ? $rowConfig['phone'] : $row_proveedor["telefono"] ) ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="address">Dirección</label>
                                                <input type="text" class="form-control" name="datos[address]" value="<?= ($rowConfig != null ? $rowConfig['address'] : $row_proveedor["direccion"] ) ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="email">Correo Electrónico</label>
                                                <input type="text" class="form-control" name="datos[email]" value="<?= ($rowConfig != null ? $rowConfig['email'] : $row_proveedor["correo"]) ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="merchant_registration">Registro Mercantil</label>
                                                <input type="text" class="form-control" name="datos[merchant_registration]" value="<?= ($rowConfig != null ? $rowConfig['merchant_registration'] : '') ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="postal_zone_code">Codido Postal</label>
                                                <input type="text" class="form-control" name="datos[postal_zone_code]" value="<?= ($rowConfig != null ? $rowConfig['postal_zone_code'] : '') ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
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
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="type_organization_id">Tipo de Organización</label>
                                                <select class="form-control" name="datos[type_organization_id]" required>
                                                    <option value="">Seleccione...</option>
                                                    <option value="1" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 1 ? 'selected' : '') ?>>Persona Jurídica y asimiladas</option>
                                                    <option value="2" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 2 ? 'selected' : '') ?>>Persona Natural y asimiladas</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="type_liability_id">Responsabilidad</label>
                                                <select class="form-control" name="datos[type_liability_id]" required>
                                                    <option value="">Seleccione...</option>
                                                    <?php foreach ($type_liability as $type) { ?>
                                                        <option value="<?= $type['id'] ?>" <?= ($rowConfig != null && $rowConfig['type_liability_id'] == $type['id'] ? 'selected' : '') ?>><?= $type['name'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="municipality_id">Municipio</label>
                                                <select class="form-control" name="datos[municipality_id]" required>
                                                    <option value="">Seleccione...</option>
                                                    <?php foreach ($municipalities as $muni) { ?>
                                                        <option value="<?= $muni['id'] ?>" <?= ($rowConfig != null && $rowConfig['municipality_id'] == $muni['id'] ? 'selected' : '') ?>><?= $muni['name'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="type_regime_id">Régimen</label>
                                                <select class="form-control" name="datos[type_regime_id]" required>
                                                    <option value="">Seleccione...</option>
                                                    <option value="1" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 1 ? 'selected' : '') ?>>Responsable de IVA</option>
                                                    <option value="2" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 2 ? 'selected' : '') ?>>No Responsable de IVA</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <input type="hidden" name="datos[proveedor_id]" value="<?= $type_get == '1' ? $proveedorId : $rowConfig['proveedor_id']   ?>">
                                    <input type="hidden" name="datos[activo]" value="1">
                                    <input type="hidden" name="datos[ID_Usuario]" value="<?= $_SESSION['ID'] ?>">
                                    <input type="hidden" name="datos[ID_Principal]" value="<?= $_SESSION['ID_principal'] ?>">
                                    <input type="hidden" name="datos[fecha]" value="<?= date('y-m-d H:i:s') ?>">                                    
                                    <button type="submit" class="btn btn-outline-info rounded-pill" onclick="$('#customForm').automaticForm({type:<?= ($rowConfig == null ? 1 : 2) ?>, table:'<?= $tabla ?>',idUpdate:'<?= ($rowConfig == null ? 0 : $rowConfig['id']) ?>',reload:'',page:'<?= $page ?>?FAID='});">
                                        <i class="fa fa-save mr-1"></i>
                                        Guardar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>


            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->

</div>
<!-- /.content-wrapper -->
<?php
include '../footer.php';
?>