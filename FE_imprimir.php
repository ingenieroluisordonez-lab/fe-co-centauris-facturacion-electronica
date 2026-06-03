<?php
include '../header.php';
include '../menu.php';
$ID = $_SESSION['ID'];

$idOperacion = $_GET['idOperacion'];

// buscar factura
$queryFactura = "SELECT * FROM sOperacionInv where idOperacion = '{$idOperacion}' limit 1";
$resultFactura = mysqli_query($conn3, $queryFactura);
$rowFactura = mysqli_fetch_array($resultFactura);

// buscar registro electronico
$queryFE = "SELECT * FROM fe_registro where idOperacion = '{$idOperacion}' limit 1";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE = mysqli_fetch_array($resultFE);

// buscar detalles de la factura
$queryDetalles = "SELECT * FROM sDetalleOper where idOperacion = '{$idOperacion}'";
$resultDetalles = mysqli_query($conn3, $queryDetalles);
while ($rowDetalles = mysqli_fetch_array($resultDetalles)) {
    $rowDetalleFactura[] = $rowDetalles;
}

// metodos de pago de la factura
$queryMetodosPago = "SELECT * FROM  sDetalleMetodosPagos where idOperacion = $idOperacion and tipo = '1'";
$resultMetodosPago = mysqli_query($conn3, $queryMetodosPago);
while ($rowMetodo = mysqli_fetch_array($resultMetodosPago)) {
    $rowMetodosPago[] = $rowMetodo;
}


// query al usuario 
$queryUsuario = "SELECT * FROM usuarios WHERE ID = '{$rowFactura['idEmpresa']}' limit 1";
$resultUsuario = mysqli_query($conn3, $queryUsuario);
$rowUsuario = mysqli_fetch_array($resultUsuario);

$queryConfigUser = "SELECT * FROM config WHERE ID_Usuario = '{$rowFactura['idEmpresa']}' limit 1";
$resultConfigUser = mysqli_query($conn3, $queryConfigUser);
$rowConfigUser = mysqli_fetch_array($resultConfigUser);

// query config FE
$queryUsuarioFE = "SELECT * FROM fe_config WHERE usuario_id = '{$rowFactura['idEmpresa']}' and activo = 1 limit 1";
$resultUsuarioFE = mysqli_query($conn3, $queryUsuarioFE);
$rowUsuarioFE = mysqli_fetch_array($resultUsuarioFE);

// buscar cliente
$queryCliente = "SELECT * FROM cliente where cliente_id = '{$rowFactura['idCliente']}' limit 1";
$resultCliente = mysqli_query($conn3, $queryCliente);
$rowCliente = mysqli_fetch_array($resultCliente);

$moneda = funcionMaster($rowFactura['idEmpresa'], 'ID_Usuario', 'moneda', 'config');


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

        <div class="">
            <div class="col-xs-12">
                <div class="row">

                    <div class="invoice p-3 mb-3 printer" id="print-1" style="break-inside: avoid;">                    

                        <div class="row">
                            <div class="col-6">
                                <div class="rounded p-3 border border-3 border-solid border-dark">
                                    <div class="center text-center">
                                        <img src="logos/<?=$rowConfigUser['logoF']?>" alt="" style="width:5cm; height:auto; ">
                                        <h4 class=""><strong><?= $rowUsuarioFE['razonSocial'] ?></strong></h4>
                                    </div>
                                    <?php
                                    $datosEmpresa = [
                                        ['Dirección Matriz', $rowUsuarioFE['direccionEstablecimiento']],
                                        ['Dirección Sucursal', $rowUsuarioFE['direccionEstablecimiento']],
                                        ['OBLIGADO A LLEVAR CONTABILIDAD', "NO"],
                                        ['Email Emisor', $rowUsuarioFE['emailEmisor']],
                                    ];
                                    ?>
                                    <table>
                                        <tbody>
                                            <?php
                                            foreach ($datosEmpresa as $dato) {
                                                echo "<tr><th class='w-50'><strong>{$dato[0]}:</strong></th><td>{$dato[1]}</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div class="col-6">
                                <div class="rounded p-3 border border-3 border-solid border-dark">
                                    <?php
                                    $numeroFactura[0] = substr($rowFE['claveAcceso'],24,3);
                                    $numeroFactura[1] = substr($rowFE['claveAcceso'],27,3);
                                    $numeroFactura[2] = substr($rowFE['claveAcceso'],30,9);

                                    $datosEmpresa = [
                                        ['R.U.C', $rowUsuarioFE['rucEmpresa']],
                                        ['Factura No.', $numeroFactura[0] . "-" . $numeroFactura[1] . "-" . $numeroFactura[2]],
                                        ['NUMERO DE AUTORIZACIÓN', $rowFE['claveAcceso']],
                                        ['FECHA Y HORA DE AUTORIZACIÓN', date('d/m/Y H:i:s', strtotime($rowFE['fechaRecepcion']))],
                                        ['AMBIENTE', "PRUEBAS"],
                                        ['EMISIÓN', "NORMAL"],
                                    ];
                                    ?>

                                    <?php
                                    foreach ($datosEmpresa as $dato) {
                                        echo "<p class='p-0 m-0'><strong>{$dato[0]}:</strong></th>
                                        <p class='p-0 m-0'>{$dato[1]}</p>";
                                    }
                                    ?>

                                    <img class="w-100 img img-fluid" id="barcode" />
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12 table-responsive">
                                <div class="rounded p-3 border border-3 border-solid border-dark">
                                    <h5 class=""><strong>INFORMACIÓN CLIENTE</strong></h5>
                                    <?php
                                    $datosCliente = [
                                        ['Razón Social / Nombres y Apellidos', $rowCliente['nombre_cliente']],
                                        ['RUC / CI', $rowCliente['CODI_CLIENTE']],
                                        ['Dirección', $rowCliente['direccion_cliente']],
                                        ['Fecha de Emisión', date('d/m/Y', strtotime($rowFE['fechaRecepcion']))],
                                    ];
                                    ?>
                                    <table class="w-100">
                                        <tbody>
                                            <?php
                                            foreach ($datosCliente as $dato) {
                                                echo "<tr><th width='35%';><strong>{$dato[0]}:</strong></th><td>{$dato[1]}</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-12 table-responsive">
                                <table class="w-100 table-bordered border border-3 border-solid border-dark rounded center text-center">
                                    <thead>
                                        <tr>
                                            <th style="border-color: black !important;">Cantidad</th>
                                            <th style="border-color: black !important;">Cod. Principal</th>
                                            <th style="border-color: black !important;">Cod. Auxiliar</th>
                                            <th style="border-color: black !important;">Descripción</th>
                                            <th style="border-color: black !important;">Precio Unitario</th>
                                            <th style="border-color: black !important;">Descuento</th>
                                            <th style="border-color: black !important;">Precio total</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($rowDetalleFactura as $key => $value) : ?>
                                            <tr>
                                                <td class="pl-2 pr-2" align="right" style="border-color: black !important;"><?= $value['cantidad'] ?></td>
                                                <td class="pl-2 pr-2" align="left" style="border-color: black !important;"><?= $value['idProducto'] ?></td>
                                                <td class="pl-2 pr-2" align="left" style="border-color: black !important;"><?= $value['idProducto'] ?></td>
                                                <td class="pl-2 pr-2" align="left" style="border-color: black !important;"><?= $value['descripcion'] ?></td>
                                                <td class="pl-2 pr-2" align="right" style="border-color: black !important;"><?= $moneda ?> <?= number_format($value['base'], 2)  ?></td>
                                                <td class="pl-2 pr-2" align="right" style="border-color: black !important;"><?= $moneda ?> <?= number_format($value['Descuento_Numerico'], 2)  ?></td>
                                                <td class="pl-2 pr-2" align="right" style="border-color: black !important;"><?= $Moneda ?> <?= number_format($value['subTotal'], 2)  ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-8">

                                <div class="pl-1 pr-1 border border-3 border-solid border-dark">
                                    <h6 class=""><strong>Información Adicional</strong></h6>
                                    <?php
                                    $datosCliente = [
                                        ['CORREOS', $rowCliente['correo_cliente']],
                                    ];
                                    ?>
                                    <table class="w-100">
                                        <tbody>
                                            <?php
                                            foreach ($datosCliente as $dato) {
                                                echo "<tr><th width='35%';><strong>{$dato[0]}:</strong></th><td>{$dato[1]}</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>

                                <table class="w-100 table-bordered mt-3">
                                    <tbody>
                                        <tr>
                                            <th class='pl-2' style='border-color: black !important;'>Forma de Pago</th>
                                            <th class='pl-2' style='border-color: black !important;'>Plazo</th>
                                            <th class='pl-2' style='border-color: black !important;'>Tiempo</th>
                                            <th class='pl-2' style='border-color: black !important;'>Valor</th>
                                        </tr>
                                        <?php foreach ($rowMetodosPago as $key => $value) : ?>
                                            <tr>
                                                <td class='pl-2' style='border-color: black !important;'><?= $value['metodo_pago'] ?></td>
                                                <td class='pl-2' style='border-color: black !important;'>1</td>
                                                <td class='pl-2' style='border-color: black !important;'>Dias</td>
                                                <td align="right" class='pl-2' style='border-color: black !important;'><?= $moneda ?> <?= number_format($value['nota_pago'], 2) ?></td>
                                            </tr>
                                        <?php endforeach ?>
                                        <tr>
                                            <td colspan="3" class='pl-2' style='border-color: black !important;'><strong>Total</strong></td>
                                            <td align="right" class='pl-2' style='border-color: black !important;'><strong><?= $moneda ?> <?= number_format($rowFactura['totalNeto'], 2) ?></strong></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="col-4">
                                <div class="">
                                    <?php
                                    $datosCliente = [
                                        ['SUBTOTAL IVA 12%', $moneda . number_format(0, 2)],
                                        ['SUBTOTAL IVA 0%', $moneda . number_format($rowFactura['totalNeto'], 2)],
                                        ['SUBTOTAL SIN IMPUESTOS', $moneda . number_format($rowFactura['totalNeto'], 2)],
                                        ['SUBTOTAL Exento de IVA', $moneda . number_format(0, 2)],
                                        ['ICE', $moneda . number_format(0, 2)],
                                        ['IVA 12%', $moneda . number_format(0, 2)],
                                        ['PROPINA', $moneda . number_format(0, 2)],
                                        ['<strong>VALOR TOTAL</strong>', '<strong>' . $moneda . number_format($rowFactura['totalNeto'], 2) . '</strong>'],
                                    ];
                                    ?>
                                    <table class="w-100 table-bordered">
                                        <tbody>
                                            <?php
                                            foreach ($datosCliente as $dato) {
                                                echo "<tr><td class='pl-2' width='60%'; style='border-color: black !important;'>{$dato[0]}:</td><td class='pr-2' align='right' style='border-color: black !important;'>{$dato[1]}</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>
            <div class="d-print-none">
                <input type="hidden" name="tipo" value="odcp">
                <button class="btn btn-outline-info rounded-pill" onclick="printDiv('print-1')">
                    <i class="fa fa-print"></i>
                    Imprimir
                </button>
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
<script src="./plugins/JsBarCodeK/jsbarcode.js"></script>
<script>
    JsBarcode("#barcode", "<?= $rowFE['claveAcceso'] ?>", {
        height: 50,
    });
</script>

<script>
    function printDiv(divId) {
        var divs = document.querySelectorAll('.printer');
        for (var i = 0; i < divs.length; i++) {
            divs[i].style.display = 'none';
            // si el id del div es igual al id del div que se va a mostrar
            if (divs[i].id == divId) {
                divs[i].style.display = 'block';
            }
        }

        // Create a new window to open the print preview
        var printWindow = window.print();

        for (var i = 0; i < divs.length; i++) {
            divs[i].style.display = 'block';
        }
    }
</script>