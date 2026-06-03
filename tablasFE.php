<?php
include '../header.php';
include '../menu.php';
$ID = $_SESSION['ID'];
$tabla = 'fe_config';
$page = 'configFE';

if ($_GET['FAID']) {
    $FAID = base64_decode($_GET['FAID']);
    $queryConfig = "SELECT * FROM $tabla WHERE id = $FAID and activo = 1 limit 1";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowConfig = mysqli_fetch_assoc($resultConfig);
} else {
    $queryConfig = "SELECT * FROM $tabla WHERE usuario_id = $ID and activo = 1 limit 1";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowConfig = mysqli_fetch_assoc($resultConfig);
}

?>

<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
        </ol>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="copyPaste"></div>
        <div class="">
            <div class="col-xs-12">
                <div class="row">
                    <?php
                    $tablas = [
                        // ['Impuestos', 'impuestos', ['impuesto', 'codigo']],
                        // ['Porcentajes y tarifas de los impuestos IVA', 'impuestos_tarifas', ['porcentaje', 'codigo']],
                        ['Formas de pago', 'formas_pago', ['descripcion', 'codigo', 'fechaInicio', 'fechaFin']],
                        ['Tipo de identificación', 'tipo_identificacion', ['descripcion', 'codigo']],
                    ];
                    ?>
                    <?php for ($i = 0; $i < count($tablas); $i++) : ?>
                        <div class="col-md-12">
                            <div class="card card-info">
                                <div class="card-header">
                                    <div class="float-left">
                                        <h4>Tabla <strong><?= $tablas[$i][0] ?></strong></h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <table class="table table-striped w-100">
                                        <?php
                                        $columnas = $tablas[$i][2];
                                        $columnasQuery = '';
                                        ?>
                                        <thead>
                                            <tr>
                                                <?php foreach ($columnas as $columna) {
                                                    $columnasQuery .= $columna . ', ';
                                                ?>
                                                    <th><?= $columna ?></th>
                                                <?php } ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $columnasQuery = substr($columnasQuery, 0, -2);
                                            $query = "SELECT {$columnasQuery} FROM medicaso_fe_ec.{$tablas[$i][1]}";
                                            mysqli_set_charset($conn3, "utf8mb4");
                                            $result = mysqli_query($conn3, $query);
                                            while ($row = mysqli_fetch_assoc($result)) { ?>
                                                <tr>
                                                    <?php foreach ($columnas as $columna) { ?>
                                                        <td><?= $row[$columna] ?></td>
                                                    <?php } ?>
                                                </tr>
                                            <?php
                                            } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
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