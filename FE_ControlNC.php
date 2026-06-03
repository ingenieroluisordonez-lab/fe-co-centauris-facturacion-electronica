<?php
include '../header.php';
include '../menu.php';

$empresaSeleccionada = $_SESSION["empresa"];

/*
//indices de tipo de la tabla soperacioninv
1-> Facturas Generales
7-> Facturas Odontograma
*/
if (isset($_SESSION['cI']) && $_SESSION['cI'] !== '') {
    $queryCliente = " AND idCliente=" . $_SESSION['cI'];
} else {
    $queryCliente = "";
}

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Notas de Crédito
        </h1>
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
            <li><a href="#">Registros de facturas</a></li>


        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div>
            <div class="col-xs-12">
                <?php
                $msg = $_GET['msg'];
                if ($msg == '1') {
                    echo '  <div class="callout callout-info ">
                                <h4> Cliente ya Registrado!</h4>
                                <p></p>
                            </div>';
                }

                if ($msg == '2') {
                    echo '  <div class="callout callout-info ">
                            <h4> Cliente Registrado!</h4>
                            <p></p>
                        </div>';
                }
                ?>

                <div class="box">

                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Numero</th>
                                    <th>Cliente</th>
                                    <th>Fecha Factura</th>
                                    <th>Fecha vencimiento</th>
                                    <th>
                                        <div align="right">Total</div>
                                    </th>
                                    <th>
                                        <div align="right">Cant.</div>
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php

                                $ID = $_SESSION['ID'];

                                $resultado = mysqli_query($conn3, "SELECT * FROM  sOperacionInv where ID_Principal = '{$_SESSION['ID_principal']}' AND tipo IN (12) $queryCliente  order by numeroDoc") or die("Error: " . mysqli_error($conn3));
                                while ($fila = mysqli_fetch_array($resultado)) {
                                    //  '.$fila[2].'                    <a href="" >  <i class="fa fa-pencil-square-o"></i>   </a>
                                    $nombre_cliente = "";
                                    $queryList  = mysqli_query($conn3, "SELECT * FROM  cliente where cliente_id = $fila[2]");
                                    $nrowl      = mysqli_num_rows($queryList);
                                    while ($rowMotorizado = mysqli_fetch_array($queryList)) {

                                        $nombre_cliente             = $rowMotorizado['nombre_cliente'];

                                        $telefono_cliente           = $rowMotorizado['telefono_cliente'];
                                    }
                                    $tipo = $fila['tipo'];
                                    //$saldo = $fila['totalNeto'] - $fila['montoPagado'];




                                    if ($fila[2] == "-1") {
                                        $nombre_cliente = "*Cliente Contado*";
                                    }

                                    $idOperacionPrincipal   = $fila['idOperacion'];
                                    $ValorProductoDevuelto  = 0;
                                    $MontoDevolucion        = 0;

                                    $Mensaje_ValorProductoDevuelto = "";
                                    $Mensaje_MontoDevolucion = "";
                                    if ($ValorProductoDevuelto != "0") {
                                        $Mensaje_ValorProductoDevuelto = ' Productos Devueltos: ' . $ValorProductoDevuelto;
                                    }
                                    if ($MontoDevolucion != "0") {
                                        $Mensaje_MontoDevolucion = ' Monto Devueltos: ' . $MontoDevolucion;
                                    }

                                    $saldo = ($fila['totalNeto'] - $fila['montoPagado']);
                                    $saldodevolucion = ($ValorProductoDevuelto - $MontoDevolucion);
                                    $saldo = round($saldo - $saldodevolucion, 2);

                                    $Color = "";

                                    echo '<tr>
                                            <td ' . $Color . '>' . $fila['prefijo'] . ' ' . $fila['numeroDoc'] . ' </td>
                                            <td ' . $Color . '>' . $nombre_cliente . ' </td>
                                            <td ' . $Color . '>' . $fila['fechaOperacion'] . '</td>
                                            <td ' . $Color . '>' . $fila['fechaVencimiento'] . '</td>
                                            <td ' . $Color . '><div align="right">' . number_format($fila['totalNeto'], 2) . '<br>' . $Mensaje_ValorProductoDevuelto . '<br>' . $Mensaje_MontoDevolucion . '</div></td>
                                            <td ' . $Color . '><div align="right">' . $fila['cantidadProduc'] . '</div></td>';
                                    echo '</tr>';
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Numero</th>
                                    <th>Cliente</th>
                                    <th>Fecha Factura</th>
                                    <th>Fecha vencimiento</th>
                                    <th>
                                        <div align="right">Total</div>
                                    </th>
                                    <th>
                                        <div align="right">Cant.</div>
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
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