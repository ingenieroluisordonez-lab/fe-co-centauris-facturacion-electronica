<?php

include '../header.php';

include '../menu.php';

$ID = $_SESSION['ID'];

$idEmpresa = 0 + $_SESSION['empresa'];

$tabla = "fe_mediosdePago";

$page = 'FE_metodosPago';

// cargar datos

if ($_GET['FAID']) {

    $FAID = base64_decode($_GET['FAID']);

    $queryConfig = "SELECT * from $tabla where id = $FAID limit 1";

    $resultConfig = mysqli_query($conn3, $queryConfig);

    $rowConfig = mysqli_fetch_array($resultConfig);

}

if($_GET['FAID'] && $_GET['FAID'] == base64_encode(0) ){
    $tabla = "CuentasPredeterminadas";

    $queryConfig = "SELECT * from $tabla where idEmpresa = $idEmpresa limit 1";

    $resultConfig = mysqli_query($conn3, $queryConfig);

    $rowConfig = mysqli_fetch_array($resultConfig);
}




// metodos de pago por defecto

$queryMetodos = "SELECT * from fe_mediosdePago where idEmpresa = 0 and activo = 1";

$resultMetodos = mysqli_query($conn3, $queryMetodos);

$rowMetodos = [];

if ($resultMetodos) {

    while ($row = mysqli_fetch_assoc($resultMetodos)) {

        $row['descripcion'] = utf8_encode($row['descripcion']);

        $rowMetodos[] = $row;

    }

}












?>



<div class="content-wrapper p-3">

    <!-- Main content -->

    <section class="content">

        <div class="">

            <div class="col-xs-12">

                <?php if ($idEmpresa <> 0) { ?>

                    <div class="row">

                        <div class="col-md-12">

                            <div class="card card-info" id="card-new-metodo">

                                <div class="card-header">

                                    <div class="d-flex justify-content-between">

                                        <h4><?= ($rowConfig != null ? 'Editar metodo de pago #' . $rowConfig['id'] : 'Registrar metodo de pago') ?> </h4>
                                        <button class="btn btn-light" onclick="changeCard('card-list-metodos')"><i class="fas fas fa-list"></i> Ver métodos</button>

                                    </div>

                                </div>

                                <form id="correoForm">
                                    <?php if($tabla == 'fe_mediosdePago'){ ?>
                                    <div class="card-body row">

                                        <div class="col-md-6">

                                            <label for="">Metodo de pago</label>

                                            <select name="datos[codigo]" id="" class="form-control select2" required>

                                                <?php foreach ($rowMetodos as $metodo) { ?>

                                                    <option <?= ($metodo['codigo'] == $rowConfig['codigo'] ? 'selected' : '') ?> value="<?= $metodo['codigo'] ?>"><?= $metodo['descripcion'] ?></option>

                                                <?php } ?>

                                            </select>

                                        </div>

                                        <div class="col-md-6">
                                            <label for="">Cuenta contable</label>
                                            <select name="datos[idCuentaContable]" id="" class="form-control select2" required>
                                                <?= verCuentasContables($rowConfig['idCuentaContable']) ?>
                                            </select>
                                        </div>
                                        
                                        <div class="col-md-4">
                                            <label for="">Banco</label>
                                            <select name="datos[banco_id]" id="banco_id" class="form-control select2" required>
                                                <option value="0">Seleccione</option>
                                                <?php 
                                                $QueryBancos = "SELECT id, nCuenta, descripcion from Sbancos where idEmpresa = '{$_SESSION['empresa']}' AND activo  = '1'";
                                                $ResultBancos = mysqli_query($conn3, $QueryBancos);
                                                if ($ResultBancos) {
                                                    foreach ($ResultBancos as $RowBancos) {
                                                        echo "<option ". ($rowConfig['banco_id'] == $RowBancos['id'] ? "selected" : "") ." value='".$RowBancos['id']."'>".$RowBancos['nCuenta'] . " - ". $RowBancos['descripcion']."</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">

                                            <label for="">Descripción</label>

                                            <input type="text" class="form-control" id="" name="datos[descripcion]" value="<?= $rowConfig['descripcion'] ?>" autocomplete="new-password" required>

                                        </div>

                                        <div class="col-md-2">
                                            <label for="">Es tarjeta</label>
                                            <select name="datos[es_tarjeta]" id="es_tarjeta" class="form-control select2" required>
                                                <option value="0">No</option>
                                                <option value="1">Si</option>
                                            </select>
                                        </div>

                                        <div class=" col-12 pt-3">

                                            <input type="hidden" name="datos[activo]" value="1">

                                            <input type="hidden" name="datos[idEmpresa]" value="<?= $idEmpresa ?>">

                                            <input type="hidden" name="datos[usuario_id]" value="<?= $_SESSION['ID'] ?>">

                                            <input type="hidden" name="datos[fecha]" value="<?= date('y-m-d H:i:s') ?>">



                                            <button type="submit" class="btn btn-outline-info rounded-pill" onclick="$('#correoForm').automaticForm({type:<?= ($rowConfig == null ? 1 : 2) ?>, table:'<?= $tabla ?>',idUpdate:'<?= ($rowConfig == null ? 0 : $rowConfig['id']) ?>',reload:'',page:'<?= $page ?>?FAID='});">

                                                <i class="fa fa-save mr-1"></i>

                                                Guardar

                                            </button>

                                        </div>

                                    </div>
                                    <?php }  ?>
                                    <?php if($tabla == 'CuentasPredeterminadas'){ ?>
                                    <div class="card-body row">

                                        <div class="col-md-6">

                                            <label for="">Cuenta contable</label>

                                            <select name="datos[idCuentaContable_Credito]" id="" class="form-control select2" required>

                                                <?= verCuentasContables($rowConfig['idCuentaContable']) ?>

                                            </select>

                                        </div>


                                        <div class=" col-12 pt-3">

                                            <input type="hidden" name="datos[activo]" value="1">

                                            <input type="hidden" name="datos[idEmpresa]" value="<?= $idEmpresa ?>">

                                            <input type="hidden" name="datos[usuario_id]" value="<?= $_SESSION['ID'] ?>">

                                            <input type="hidden" name="datos[fecha]" value="<?= date('y-m-d H:i:s') ?>">



                                            <button type="submit" class="btn btn-outline-info rounded-pill" onclick="$('#correoForm').automaticForm({type:<?= ($rowConfig == null ? 1 : 2) ?>, table:'<?= $tabla ?>',idUpdate:'<?= ($rowConfig == null ? 0 : $rowConfig['id']) ?>',reload:'',page:'<?= $page ?>?FAID='});">

                                                <i class="fa fa-save mr-1"></i>

                                                Guardar

                                            </button>

                                        </div>

                                    </div>
                                    <?php }  ?>
                                </form>

                            </div>

                        </div>

                    </div>

                <?php } ?>

                <div class="col-12">

                    <div class="card card-info" style="display:none" id="card-list-metodos">

                        <div class="card-header">

                            <div class="d-flex justify-content-between">

                                <h4>Metodos de pago</h4>
                                <button class="btn btn-light" onclick="changeCard('card-new-metodo')"><i class="fas fa-plus"></i> Nuevo</button>

                            </div>

                        </div>

                        <div class="col-12 card-body">

                            <table class="table table-striped" id="Tabla_Rapida_AJAX">

                                <?php

                                $columnasTabla = [

                                    'Codigo',

                                    'Nombre',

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

                                <tbody>



                                </tbody>

                            </table>

                        </div>

                        <div class="card-footer">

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
<?php include '../footer.php'; ?>

<script>
    titulo_tabla = 'Empresas';

    query_tabla_ajax = `<?= "SELECT id, codigo, descripcion, idEmpresa, activo, usuario_id, fecha, idCuentaContable from fe_mediosdePago where idEmpresa = $idEmpresa and activo = 1
                            UNION
                            SELECT 0 as id, 0 as codigo, 'CREDITO' as descripcion, $idEmpresa as idEmpresa,1 as activo, $ID as usuario_id,'00-00-00' as fecha, 0 as idCuentaContable;" ?>`;

    columnas = ['id', 'codigo', 'descripcion', 'idEmpresa', 'activo'];

    columnastablas = [{

            "data": function(row, type, val, meta) {

                data = ``;

                data += `${row.codigo}`;

                return data;

            }

        },

        {

            "data": function(row, type, val, meta) {

                data = ``;

                data += `${row.descripcion}`;

                return data;

            }

        },

        {

            "data": function(row, type, val, meta) {

                data = ``;

                if (row.idEmpresa != 0) {

                    data += `<a href="./<?= $page ?>?FAID=${btoa(row.id)}" class="btn btn-outline-info rounded-pill btn-block" title="Editar">

                    <i class="fa fa-edit"></i>

                    Editar

                    </a>`;



                    data += `<button onclick="automaticUpdate(${(row.activo == 1 ? 0 : 1)},'activo','<?= $tabla ?>','${row.id}','<?= $page ?>');" class="btn btn-outline-${(row.activo == 1 ? 'danger' : 'success')} rounded-pill btn-block">

                    <i class="fa ${(row.activo == 1 ? 'fa-times' : 'fa-check')}"></i>

                    ${(row.activo == 1 ? 'Desactivar' : 'Activar')}

                    </button>`;

                }



                return data;

            }

        },

    ];



function changeCard(card) {
    const cards = ["card-new-metodo","card-list-metodos"];
    cards.forEach(cardId => {
        if (cardId == card) {
            document.getElementById(cardId).style.display = "block";
        }else{
            document.getElementById(cardId).style.display = "none";
        }
    });
}



</script>