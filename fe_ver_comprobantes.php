<?php
include '../header.php';
include '../menu.php';

$filtro = "";
if(isset($_GET['nC'])){
    $nC = base64_decode($_GET['nC']);
    $filtro = "AND idOperacon = '$nC'";
}

$queryFE = "SELECT * from fe_co_centauris_comprobantes_electronicos
where 1=1
and ID_Principal = '{$_SESSION['ID_principal']}'
and tipo = 1
$filtro
";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE = [];
if ($resultFE) {
    while ($rowFE1 = mysqli_fetch_assoc($resultFE)) {
        $rowFE[] = $rowFE1;
    }
}

// query config FE
$queryConfig = "SELECT * from fe_co_centauris_config 
where 1=1
and ID_principal = '{$_SESSION['ID_principal']}'
limit 1
";
$resultConfig = mysqli_query($conn3, $queryConfig);
$rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
if ($rowUsuarioFE == null) {
    // id principal
    $queryConfig = "SELECT * from fe_co_centauris_config 
    where 1=1
    and id_Principal = '{$_SESSION['ID_Principal']}'
    limit 1
    ";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
}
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
                                    <h4>Comprobantes Electrónicos</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped" id="example1" style="width:100%;">
                                    <?php
                                    // Definir las columnas con un identificador (data-key)
                                    $columnasTabla = [
                                        'Fecha',
                                        'Factura',
                                        'Factura',
                                        'Documento',
                                        'Mensaje DIAN',
                                        '',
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
                                                <td><?= $row['fecha'] ?></td>
                                                <td>
                                                    <?= funcionMaster($row['idOperacon'], 'idOperacion', 'prefijo', 'sOperacionInv') ?> <?= funcionMaster($row['idOperacon'], 'idOperacion', 'NumeroDoc', 'sOperacionInv') ?>
                                                </td>
                                                 <td>
                                                    <?= funcionMaster($row['idOperacon'], 'idOperacion', 'prefijo', 'sOperacionInv') ?> <?= funcionMaster($row['idOperacon'], 'idOperacion', 'NumeroDoc', 'sOperacionInv') ?>
                                                </td>
                                                <td><?= $row['docpdf_pdfbase64'] ?></td>
                                                <td><?= $row['dian_Mensaje'] ?></td>
                                                

                                                <td style="width: 5em !important;">
                                                    <?php
                                                        if ($row['status_code'] !== '200' || ($row['cufe'] == null || $row['cufe'] == '')) {
                                                        ?>
                                                        <a class="btn btn-warning btn-sm btn-block" href="<?= $Base ?>FECO_CENTAURIS_Emitir?idOperacion=<?= $row['idOperacon'] ?>&re=1">
                                                            <i class="far fa-share-square"></i>
                                                            <span>Procesar Documento</span>
                                                        </a>
                                                    <?php } else { ?>
                                                        <a class="btn btn-info btn-sm btn-block" href="https://feco.centauris.tech/api/download/<?=$rowUsuarioFE['establishment_identification_number']?>/<?=$row["docpdf_pdfbase64"]?>" target="_blank">
                                                            <i class="far fa-file-alt"></i>
                                                            <span>Comprobante</span>
                                                        </a>
                                                        <a class="btn btn-success btn-sm btn-block" href="https://feco.centauris.tech/api/download/<?=$rowUsuarioFE['establishment_identification_number']?>/<?=str_replace('.pdf', '.xml', $row["docpdf_pdfbase64"])?>" target="_blank">
                                                            <i class="far fa-file"></i>
                                                            <span>XML</span>
                                                        </a>

                                                        <div class="dropdown open my-2">
                                                            <button class="btn btn-secondary btn-sm btn-block dropdown-toggle" type="button" id="triggerId" data-toggle="dropdown" aria-haspopup="true"
                                                                aria-expanded="false">
                                                                Acciones
                                                            </button>
                                                            <div class="dropdown-menu" aria-labelledby="triggerId">
                                                                <a class="dropdown-item" href="<?=$Base?>FECO_CENTAURIS_NC?idOperacion=<?= $row['idOperacon'] ?>">Aplicar Nota Crédito</a>
                                                                <a class="dropdown-item" href="<?=$Base?>FECO_CENTAURIS_ND?idOperacion=<?= $row['idOperacon'] ?>">Aplicar Nota Débito</a>
                                                                <!-- <a class="dropdown-item" href="<?=$Base?>SgenerarNotadebito?idOperacion=<?= $row['idOperacon'] ?>">Aplicar Nota Débito</a> -->
                                                            </div>
                                                            <!-- <div class="dropdown-menu" aria-labelledby="triggerId">
                                                                <a class="dropdown-item" href="<?=$Base?>SgenerarNotacredito?idOperacion=<?= $row['idOperacon'] ?>">Aplicar Nota Crédito</a>
                                                                <a class="dropdown-item" href="<?=$Base?>SgenerarNotadebito?idOperacion=<?= $row['idOperacon'] ?>">Aplicar Nota Débito</a>
                                                            </div> -->
                                                        </div>
                                                    <?php } ?>
                                                </td>
                                                
                                                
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