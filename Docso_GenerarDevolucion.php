<!DOCTYPE html>
<?php
include '../header.php';
include '../menu.php';

$idOperacion = $_GET['idOperacion'];
$idEmpresa = $_SESSION['empresa'];
$queryList = mysqli_query($conn3, "SELECT * FROM  DocumentoSoporte_Operacion where idOperacion = $idOperacion");
$nrowl = mysqli_num_rows($queryList);
while ($rowMotorizado = mysqli_fetch_array($queryList)) {
    $idOperacion      = $rowMotorizado['idOperacion'];
    $numeroDoc      = $rowMotorizado['NumeroDocumentoSoporte'];
    $ID_Empresa      = $rowMotorizado['proveedor_id'];
    $Deposito_id      = $rowMotorizado['Deposito_id'];
    $comprobanteID = $rowMotorizado['Comprobante_id'];

    $MontoPagado = $rowMotorizado['montoPagado'];
    $MontoDevuelto = $rowMotorizado['MontoDevolucion'];

    $MontoPagadoMaximo = round($MontoPagado - $MontoDevuelto, 2);

    $IdOperacion_CuentaContableDevolucion = $rowMotorizado['idCuentaContableCXP'];
}
$NombreDeposito = funcionMaster($Deposito_id, 'id', 'descripcion', 'dep');


if ($_GET["msg"] != "") {
    include "plugins/SweetAlert2K/AlertaCorrectaOperacion.php";
}
if ($_GET["error"] != "") {
    include "plugins/SweetAlert2K/AlertaErrorOperacion.php";
}

$usuario_id = $_SESSION['ID'];
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
            <li><a href="#"> Devolución Documento Soporte</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="content">
                <h4 class="Titulo_Pagina">Devolución de Documento Soporte </h4>
                <div class="box">
                    <div class="box-body">



                        <div class="col-xs-12">
                            <div class="box">

                                <div class="box-body">

                                    <?php echo datosProveedorReducido($ID_Empresa); ?>

                                </div>

                                <div class="box-body">
                                    <div class="col-md-12">
                                        <h2 style="text-align: center;font-weight: bold;"> Detalles de la Compra </h2>
                                        <form action="Docso_Devolucion" method="POST" id="FormularioDevolucion">

                                            <table id="" class="table table-bordered table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Descripción del Producto</th>
                                                        <th>
                                                            <div align="Right">Precio</div>
                                                        </th>

                                                        <th>
                                                            <div align="Right">Cantidad</div>
                                                        </th>

                                                        <th>
                                                            <div align="center">Descuento</div>
                                                        </th>

                                                        <th>
                                                            <div align="Right">Subtotal</div>
                                                        </th>

                                                        <th>
                                                            <div align="Right">Impuesto</div>
                                                        </th>

                                                        <th>
                                                            <div align="Right">Total</div>
                                                        </th>

                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $CantidadLlenadosDetallesModal = 0; //contabilidad

                                                    $idOperacion = $_GET['idOperacion'];
                                                    $resultado = mysqli_query($conn3, "SELECT * FROM  DocumentoSoporte_Detalles where Estado = 1 AND proveedor_id = $ID_Empresa AND idOperacion = $idOperacion order by id ASC");
                                                    while ($fila = mysqli_fetch_array($resultado)) {

                                                        $Detalle_id = $fila['id'];
                                                        $Numero++;
                                                        $Descuento = $fila['Descuento_Numerico'];
                                                        $Descripcion = $fila['Descripcion'];


                                                        if ($fila["Mas_Detalles"] != "") {
                                                            $Descripcion .= ' ' . $fila["Mas_Detalles"] . '';
                                                        }
                                                        $Devolucion = $fila['Devolucion'];
                                                        //IMPORTANTE No quitar la clase DetallesDevolver ya que se usa para la validacion de que haya mas de 1 campo checked para que totalice 
                                                        echo '     <tr>
                                                        <td  width="5%">' . $Numero . ' </td>
                                                        <td width="30%">' . $Descripcion . ' </td>
                                                        
                                                        <td width="5%"><div align="Right">' . number_format($fila['Base'], 2) . '</div></td>
                                                        <td width="13%"><div align="Right">' . $fila['Cantidad']  . '' . $moneda . '</div></td>
                                                        <td width="13%"><div align="Right">' . number_format($Descuento, 2) . '' . $moneda . '</div></td>
                                                        <td width="13%"><div align="Right">' . number_format($fila['SubTotal'], 2) . '' . $moneda . '</div></td>
                                                        <td width="13%"><div align="Right">' . number_format($fila['Impuesto_Numerico'], 2) . '' . $moneda . '</div></td>
                                                        <td width="13%"><div align="Right">' . number_format($fila['Total'], 2) . '' . $moneda . '</div></td>
                                                        ';


                                                        echo '</td></tr>';

                                                        $totalCant += $fila['cantidad'];
                                                        $totalBase +=  $fila['base'];
                                                        $total += $fila['subTotal'];
                                                    }

                                                    $CantidadDetallesModal = $Numero; //contabilidad

                                                    ?>
                                                </tbody>
                                            </table>

                                            <div class="row">
                                                <div class="form-group col-md-6">
                                                    <label> Observaciones o Notas</label>
                                                    <textarea id="nota" name="nota" class="textarea" placeholder="Observaciones o Notas" style="width: 100%; height: 200px; font-size: 14px; line-height: 18px; border: 1px solid #dddddd; padding: 10px;"></textarea>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label> Concepto </label>
                                                    <select id="concepto" name="concepto" class="form-control select2" style="width: 100%;" required>
                                                        <option value='5'>Otros</option>
                                                        <option value='1'>Anulación del documento soporte en adquisiciones efectuadas a sujetos
                                                        no obligados a expedir factura de venta o documento equivalente</option>
                                                        <option value='2'>Anulación de factura electrónica</option>
                                                        <option value='3'>Rebaja o descuento parcial o total</option>
                                                        <option value='4'>Ajuste de precio</option>
                                                       
                                                    </select>
                                                </div>
                                                <div class="form-group col-md-6 d-none">
                                                    <label> Deposito: <u><?= $NombreDeposito; ?></u></label>
                                                    <label> Monto Pagado: <u><?= $MontoPagado; ?></u></label><br>
                                                    <label> Monto Devuelto: <u><?= $MontoDevuelto; ?></u></label><br>


                                                    <div class="form-group col-md-12" id="Div_Pagos">
                                                        <label style="width:100%;">Medio de Pago Devolucion</label>
                                                        <select class="input-lg form-control select2" name="MedioPago" id="MedioPago" style="width:100%;" >
                                                            <option value="" selected>Seleccione</option>
                                                            <?php
                                                            $QueryMedioPago = mysqli_query($conn3, "SELECT * FROM fe_mediosdePago WHERE  activo = '1'");
                                                            while ($RowMedioPago = mysqli_fetch_array($QueryMedioPago)) {

                                                                $MedioPago_id = $RowMedioPago['id'];
                                                                $Nombre_MedioPago = $RowMedioPago['descripcion'];

                                                                echo "<option value='$MedioPago_id'>$Nombre_MedioPago</option>";
                                                            }
                                                            ?>
                                                        </select>
                                                    </div>
                                                    <div class="form-group col-md-12" id="Div_Monto">
                                                        <label style="width:100%;">Monto</label>
                                                        <input type="number" id="Monto_Devolucion_Modal" name="MontoDevolucion" placeholder="Monto" class="form-control input-lg" step="0.01" min="0" max="0" >
                                                    </div>
                                                </div>
                                            </div>
                                            <!-- contabilidad -->
                                            <!-- <input type="hidden" name="CantidadTotalDetalles" id="CantidadTotalDetalles" value="<?= $CantidadDetallesModal; ?>">
                                            <input type="hidden" name="CantidadLLenados" id="CantidadLLenados" value="<?= $CantidadLlenadosDetallesModal; ?>">
                                            <input type="hidden" name="MontoPagadoMaximo" id="MontoPagadoMaximo" value="<?= $MontoPagadoMaximo; ?>"> -->
                                            <!-- contabilidad -->

                                            <input type="hidden" name="usuario_id" id="usuario_id" value="<?php echo $_SESSION['ID'] ?>">
                                            <input type="hidden" name="ID_Empresa" id="ID_Empresa" value="<?php echo $ID_Empresa ?>"><!-- Proveedor -->
                                            <input type="hidden" name="idOperacion" value="<?= $idOperacion ?>">
                                            <input type="hidden" name="iCDS" value="<?= $comprobanteID ?>">
                                            <input type="hidden" name="idEmpresa" value="<?= $idEmpresa ?>">
                                            <input type="hidden" name="TipoOperacion" id="TipoOperacion" value="Compra">
                                            <input type="hidden" name="idOperacion_Principal" id="idOperacion_Principal" value="<?php echo $_GET['idOperacion'] ?>">

                                            <button type="submit" class="btn btn-block btn-outline-danger rounded-pill">
                                                <i class="fas fa-dollar-sign mr-1"></i> Totalizar Devolución
                                            </button>



                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php
include '../footer.php';
?>
<?php
$QueryContabilidad = mysqli_query($conn3, "SELECT * FROM  Config_Contabilidad WHERE Activo = 1");
$NrowContabilidad = mysqli_num_rows($QueryContabilidad);
//if($NrowContabilidad>0 && $_GET['clienteId']=='115'){
if ($NrowContabilidad > 0) {
    include 'Include_DevolucionContabilidad.php';
}
?>