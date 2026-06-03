<?php
include '../header.php';
include '../menu.php';
$ID     = $_SESSION['ID'];
$tabla  = "fe_co_centauris_consecutivos";
$page   = 'FECO_CENTAURIS_RegistroConsecutivo';
// cargar datos
if ($_GET['FAID']) {
    $FAID = base64_decode($_GET['FAID']);
    $queryConfig = "SELECT * from $tabla where id = $FAID limit 1";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowConfig = mysqli_fetch_array($resultConfig);
}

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
                                    <h4><?= ($rowConfig != null ? 'Editar resolucion #' . $rowConfig['id'] : 'Registrar nueva resolucion') ?></h4>
                                </div>
                            </div>
                            <form id="correoForm">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Nombre</label>
                                                <input type="text" class="form-control" name="datos[establishment_name]" value="<?= $rowConfig["establishment_name"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">NIT</label>
                                                <input type="text" class="form-control" name="datos[establishment_identification_number]" value="<?= $rowConfig["establishment_identification_number"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Dirección</label>
                                                <input type="text" class="form-control" name="datos[establishment_address]" value="<?= $rowConfig["establishment_address"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Teléfono</label>
                                                <input type="text" class="form-control" name="datos[establishment_phone]" value="<?= $rowConfig["establishment_phone"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Municipio</label>
                                                <select name="datos[establishment_municipality]" id="establishment_municipality" class="form-control select2" style="width: 100%;" required="">
                                                    <option value="" disabled selected>Seleccione...</option>
                                                    <?php foreach ($municipalities as $doc) { ?>
                                                        <option value="<?= $doc['id'] ?>" <?= $doc['id'] == $rowConfig['establishment_municipality'] ? 'selected' : '' ?>><?= $doc['name'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Correo</label>
                                                <input type="text" class="form-control" name="datos[establishment_email]" value="<?= $rowConfig["establishment_email"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="type_regime_id">Régimen</label>
                                                <select class="form-control" name="datos[type_regime_id]" required="">
                                                    <option value="">Seleccione...</option>
                                                    <option value="1" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 1 ? 'selected' : '') ?>>Responsable de IVA</option>
                                                    <option value="2" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 2 ? 'selected' : '') ?>>No Responsable de IVA</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="type_organization_id">Tipo de Organización</label>
                                                <select class="form-control" name="datos[type_organization_id]" required="">
                                                    <option value="">Seleccione...</option>
                                                    <option value="1" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 1 ? 'selected' : '') ?>>Persona Jurídica y asimiladas</option>
                                                    <option value="2" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 2 ? 'selected' : '') ?>>Persona Natural y asimiladas</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="type_document_identification_id">Tipo de Identificación</label>
                                                <select class="form-control" name="datos[type_document_identification_id]" required="">
                                                    <option value="">Seleccione...</option>
                                                    <?php foreach ($type_document_identifications as $type_document_identification) { ?>
                                                        <option value="<?= $type_document_identification['id'] ?>" <?= ($rowConfig != null && $rowConfig['type_document_identification_id'] == $type_document_identification['id'] ? 'selected' : '') ?>><?= $type_document_identification['name'] ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                        </div>


                                        <div class="col-md-12 ">
                                            <div class="form-group">
                                                <label for="">Resolución</label>
                                                <input type="text" class="form-control" name="datos[resolution_number]" value="<?= $rowConfig["resolution_number"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-4 ">
                                            <div class="form-group">
                                                <label for="">Prefijo Factura</label>
                                                <input type="text" class="form-control" name="datos[prefix]" value="<?= $rowConfig["prefix"] ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4 ">
                                            <div class="form-group">
                                                <label for="">Prefijo NC</label>
                                                <input type="text" class="form-control" name="datos[prefix_nc]" value="<?= $rowConfig["prefix_nc"] ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-4 ">
                                            <div class="form-group">
                                                <label for="">Prefijo ND</label>
                                                <input type="text" class="form-control" name="datos[prefix_nd]" value="<?= $rowConfig["prefix_nd"] ?>">
                                            </div>
                                        </div>

                                        <div class="col-md-4 ">
                                            <div class="form-group">
                                                <label for="">No. Factura</label>
                                                <input type="number" class="form-control" name="datos[no_factura]" value="<?= $rowConfig["no_factura"] ?>">
                                                <small>Ultima factura de venta</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 ">
                                            <div class="form-group">
                                                <label for="">No. Nota Crédito</label>
                                                <input type="number" class="form-control" name="datos[no_nc]" value="<?= $rowConfig["no_nc"] ?>">
                                                <small>Ultima NC</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4 ">
                                            <div class="form-group">
                                                <label for="">No. Nota Débito</label>
                                                <input type="number" class="form-control" name="datos[no_nd]" value="<?= $rowConfig["no_nd"] ?>">
                                                <small>Ultima ND</small>
                                            </div>
                                        </div>
                                        <div class="col-md-12 ">
                                            <div class="form-group">
                                                <label for="">ID Set de pruebas</label>
                                                <input type="text" class="form-control" name="datos[test_id]" value="<?= $rowConfig["test_id"] ?>">
                                                <small>para producción dejar en blanco</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer">
                                    <input type="hidden" name="datos[ID_principal]" value="<?= intval($_SESSION["ID_principal"]) ?>">
                                    <input type="hidden" name="datos[activo]" value="1">
                                    <input type="hidden" name="datos[usuario_id]" value="<?= $ID ?>">
                                    <input type="hidden" name="datos[fecha]" value="<?= date('y-m-d H:i:s') ?>">
                                    <button type="submit" class="btn btn-outline-info rounded-pill" onclick="$('#correoForm').automaticForm({type:<?= ($rowConfig == null ? 1 : 2) ?>, table:'<?= $tabla ?>',idUpdate:'<?= ($rowConfig == null ? 0 : $rowConfig['id']) ?>',reload:'',page:'<?= $page ?>?e=<?= base64_encode($idEmpresa) ?>&FAID='});">
                                        <i class="fa fa-save mr-1"></i>
                                        Guardar
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <div class="float-left">
                                    <h4>Listado de consecutivos</strong></h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped" id="Tabla_Rapida_AJAX">
                                    <?php
                                    $columnasTabla = [
                                        'Fecha',
                                        'Resolucion',
                                        'Prefijo',
                                        'Numeracion',
                                        '',
                                    ];
                                    ?>
                                    <thead>
                                        <tr>
                                            <?php for ($i = 0; $i < count($columnasTabla); $i++) : ?>
                                                <th><?= $columnasTabla[$i] ?></th>
                                            <?php endfor ?>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                            </div>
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
<script>
    titulo_tabla = '';
    query_tabla_ajax = `<?= "SELECT * from $tabla where ID_principal = " . intval($_SESSION['ID_principal']) . "  order by id desc" ?>`;
    columnas = ['id', 'fechaRegistro', 'resolution_number', 'prefix', 'no_factura', 'activo'];
    columnastablas = [{
            "data": function(row, type, val, meta) {
                data = ``;
                data += `${row.fechaRegistro}`;
                return data;
            }
        },
        {
            "data": function(row, type, val, meta) {
                data = ``;
                data += `${row.resolution_number}`;
                return data;
            }
        },
        {
            "data": function(row, type, val, meta) {
                data = ``;
                data += `${row.prefix}`;
                return data;
            }
        },
        {
            "data": function(row, type, val, meta) {
                data = ``;
                data += `${row.no_factura}`;
                return data;
            }
        },
        {
            "data": function(row, type, val, meta) {
                data = ``;
                data += `<a href="./<?= $page ?>?FAID=${btoa(row.id)}" class="btn btn-outline-info rounded-pill btn-block" title="Editar">
                    <i class="fa fa-edit"></i>
                    Editar
                    </a>`;
                data += `<button onclick="automaticUpdate(${(row.activo == 1 ? 0 : 1)},'activo','<?= $tabla ?>','${row.id}','<?= $page ?>');" class="btn btn-outline-${(row.activo == 1 ? 'danger' : 'success')} rounded-pill btn-block">
                    <i class="fa ${(row.activo == 1 ? 'fa-times' : 'fa-check')}"></i>
                    ${(row.activo == 1 ? 'Desactivar' : 'Activar')}
                </button>`;
                return data;
            }
        },
    ];
</script>