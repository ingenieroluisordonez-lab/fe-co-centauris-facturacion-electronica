<?php
include '../header.php';
include '../menu.php';
$filtro = "";
if(isset($_GET['nC'])){
    $nC = base64_decode($_GET['nC']);
    $filtro = "AND idOperacon = '$nC'";
}

$queryFE = "SELECT * from fe_registroelectronico
where 1=1
and idEmpresa = '{$_SESSION['empresa']}'
and tipo = 5
$filtro
";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE = [];
if ($resultFE) {
    while ($rowFE1 = mysqli_fetch_array($resultFE)) {
        $rowFE[] = $rowFE1;
    }
}

$queryEmpresa = "SELECT * from nominaEmpresas where id = '{$_SESSION['empresa']}' limit 1";
$resultEmpresa = mysqli_query($conn3, $queryEmpresa);
$rowEmpresa = mysqli_fetch_array($resultEmpresa);
?>
<div class="content-wrapper p-3">
    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="col-md-12">

                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <div class="float-left">
                                    <h4>Comprobantes Electrónicos Devolución Documento Soporte <strong><?= $rowEmpresa['nombre'] ?></strong></h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped" id="example1">
                                    <?php
                                    // Definir las columnas con un identificador (data-key)
                                    $columnasTabla = [
                                        '',
                                        'Documento',
                                        'Fecha',
                                        'Datos Dian',
                                        'Mensaje Dian',
                                        'Notificación',
                                    ];
                                    ?>
                                    <thead>
                                        <tr>
                                            <?php foreach ($columnasTabla as $columna) : ?>
                                                <th><?= $columna ?></th>
                                            <?php endforeach ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($rowFE as $row) { ?>
                                            <tr>
                                                <td>
                                                    <?php if ($row['status_code'] !==  '00') { ?>
                                                        <a class="btn btn-warning btn-sm" href="<?=$Base?>/FE_DSNUBE/FE_enviarNCDS.php?idOperacion=<?= $row['idOperacon'] ?>&re=1">
                                                            <i class="far fa-share-square"></i>
                                                            <span>Procesar Documento</span>
                                                        </a>
                                                    <?php } else { ?>                                                        
                                                        <a class="btn btn-warning btn-sm" href="<?=$Base?>verComprobante?idOperacion=<?= $row['idOperacon'] ?>&re=1">
                                                            <i class="far fa-share-square"></i>
                                                            <span>Ver Comprobante</span>
                                                        </a>
                                                        <a class="btn btn-warning btn-sm" href="<?=$Base?>verXML?idOperacion=<?= $row['idOperacon'] ?>&re=1">
                                                            <i class="far fa-share-square"></i>
                                                            <span>Descargar XML</span>
                                                        </a>
                                                    <?php } ?>
                                                </td>
                                                <td>
                                                # <?= funcionMaster($row['idOperacon'],'idOperacion','prefijo','DocumentoSoporte_Devolucion') ?> <?= funcionMaster($row['idOperacon'],'idOperacion','numeroDocNCDS','DocumentoSoporte_Devolucion') ?>
                                                </td>
                                                <td><?=$row['fecha']?></td>
                                                <td><?=$row['qrdata']?></td>                                                
                                                <td><?=$row['dian_Mensaje']?></td>
                                                <td><?=$row['error']?></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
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