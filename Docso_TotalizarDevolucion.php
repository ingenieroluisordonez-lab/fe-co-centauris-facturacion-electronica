<?php
include '../funciones/funciones.php';
include '../funciones/conn3.php';


$concepto = $_POST['concepto'];
$id = $_POST['iCDS'];
$idOperacion = $_POST['idOperacion'];
$numeroMovimiento = funcionMaster($id, 'id', 'numero', 'CCompDiario');
$empresaSeleccionada = $_POST['idEmpresa'];
$notaDevo = $_POST['nota'];

$numeroDocumento = funcionMaster($empresaSeleccionada, 'id', 'numeroNCDS', 'fe_sucursales');
$prefijo = funcionMaster($empresaSeleccionada,'id','prefijoNCDS','fe_sucursales');

$numeroDocumento++;

$queryComp=mysqli_query($conn3,"SELECT * FROM CCompDiario where id = '$id'");
$nrowlComp=mysqli_num_rows($queryComp);
while($row_recordset32=mysqli_fetch_array($queryComp))
{	
	$ID_Empresa = $row_recordset32['tercero_id'];
    $tipo = 0;
    $estado = 0;
    $descripcion = $row_recordset32['descripcion'];
    $monto_debe =  $row_recordset32['monto_debe'];
    $monto_haber = $row_recordset32['monto_haber'];
    $cant_movimientos = $row_recordset32['cant_movimientos'];
    $detalle = $row_recordset32['detallada'];
    $idCuentaContable = $row_recordset32['idCuentaContable'];
    $idCentroCosto = $row_recordset32['idCentroCosto'];
    $usuario_id = $row_recordset32['usuario_id'];
    $idEmpresa = $row_recordset32['idEmpresa'];
    $Tercero_id= $row_recordset32['tercero_id'];
    $TipoTercero = $row_recordset32['tipo_tercero'];
    
}


$queryDatos = mysqli_query($conn3, "SELECT * FROM CCompDiarioMov where idComprobante = '$id'");
$rowDatos = [];
while ($row_recordset32 = mysqli_fetch_assoc($queryDatos)) {
    $rowDatos[] = $row_recordset32;
}


$queryList = mysqli_query($conn3, "SELECT max(id) as ultimo FROM CCompDiario where tipo_comprobante = 0 and idEmpresa = $empresaSeleccionada");
while ($row_recordset32 = mysqli_fetch_array($queryList)) {
    $ultimo = $row_recordset32['ultimo'];
}

$queryList = mysqli_query($conn3, "SELECT numero FROM CCompDiario where id = $ultimo and idEmpresa = $empresaSeleccionada");
while ($row_recordset32 = mysqli_fetch_array($queryList)) {
    $ComprobanteNumero = $row_recordset32['numero'];
}


$Comprobante_array = explode("-", $ComprobanteNumero);
$valornumerico = (int)$Comprobante_array[1];
$actual = $valornumerico + 1;
$indicativo = 'DSDV-';
$fechaActual = date("Y-m-d");

$numero = $indicativo.sprintf('%06d', $actual) ;



 $queryInsertComprobante= mysqli_query($conn3,"INSERT INTO CCompDiario 
	(numero, fecha, tipo, estado, descripcion, monto_debe, monto_haber, cant_movimientos, detallada, idCuentaContable, idCentroCosto,usuario_id, idEmpresa, tercero_id,tipo_tercero)
	values 
	('$numero','$fechaActual',0,0,'Devolucion de Documento Soporte ".$descripcion."','$monto_debe','$monto_haber','$cant_movimientos','$detalle','$idCuentaContable','$idCentroCosto','$usuario_id', '$idEmpresa', '$Tercero','$TipoTercero')");

if($queryInsertComprobante){
    $idComprobanteNuevo = mysqli_insert_id($conn3);
}


if ($queryInsertComprobante) {

    foreach ($rowDatos as $row) {
        $numero = $indicativo.sprintf('%06d', $actual) ;
        $fecha = $fechaActual;
        $tipo = $row['tipo'];
        $estado = $row['estado'];
        $asiento = $row['asiento'];
        $cuenta = $row['cuenta'];
        $id_ccosto = $row['id_ccosto'];
        $descripcion = $row['descripcion'];
        $monto_debe = $row['monto_debe'];
        $monto_haber = $row['monto_haber'];
        $referencia = $row['referencia'];
        $idComprobante = $row['idComprobante'];
        $idEmpresa = $row['idEmpresa'];
    
        // Crear la consulta INSERT e invertimos los montos, el debe en el haber y el haber en el debe
        $queryInsert = "INSERT INTO CCompDiarioMov (numero, fecha, tipo, estado, asiento, cuenta, id_ccosto, descripcion, monto_debe, monto_haber, referencia, idComprobante, idEmpresa) 
                        VALUES ('$numero', '$fecha', '$tipo', '$estado', '$asiento', '$cuenta', '$id_ccosto', '$descripcion','$monto_haber' , '$monto_debe', '$referencia', '$idComprobanteNuevo', '$idEmpresa')";
        
        // Ejecutar la consulta
    
        mysqli_query($conn3, $queryInsert);

        
         // tomamos el ultimo id insertador


        //actualizamos la operacion a devolucion
        
    
    }
    $queryOperacionDatos = "SELECT * FROM DocumentoSoporte_Operacion where idOperacion  = $idOperacion";
    $queryDatos =  mysqli_query($conn3, $queryOperacionDatos);
    while($result  = mysqli_fetch_assoc($queryDatos)){
       $doscoNumeroDocSop = $result['NumeroDocumentoSoporte'];
       $docsoUsuario = $result['usuario_id'];
       $docsoProveedor = $result['proveedor_id'];
       $docsoFechaVencimiento = $result['FechaVencimiento']; //no va
       $docsoFechaVenta = $result['FechaVenta']; //no va
       $docsoFechaEntrega = $result['FechaEntrega']; //no  va
       $docsoTotalBruto = $result['TotalBruto'];
       $docsoDescuentos = $result['Descuentos'];
       $docsoSubTotal = $result['SubTotal'];
       $docsoImpuestoBase = $result['ImpuestoBase'];
       $docsoTotalNeto = $result['TotalNeto'];
       $docsoCantidadProductos = $result['CantidadProductos'];
       $docsoNota = $result['Nota'];
       $docsoEstado = $result['Estado'];
       $docsoIdEmpresa = $result['idEmpresa'];
       $docsoIdCuentaContableCXP = $result['idCuentaContableCXP'];
       $docsoIdCentroCosto = $result['idCentroCosto'];
       $docsoRetenciones = $result['Retenciones'];
       $docsoComprobante_id = $result['Comprobante_id'];
       $docsoSucursal = $result['sucursal'];
       $docsoMontoPagado = $result['montoPagado'];           
    }

    //insertamos la devolucion 
    $queryInsertDevolucion = "INSERT INTO DocumentoSoporte_Devolucion SET 
                                        FechaOperacion = '$fechaActual',
                                        FechaVencimiento = '$fechaActual',
                                        NumeroDocumentoSoporte = '$doscoNumeroDocSop',
                                        usuario_id = '$docsoUsuario',
                                        proveedor_id = '$docsoProveedor',
                                        TotalBruto  = '$docsoTotalBruto',
                                        Descuentos = '$docsoDescuentos',
                                        SubTotal = '$docsoSubTotal',
                                        ImpuestoBase = '$docsoImpuestoBase',
                                        TotalNeto = '$docsoTotalNeto',
                                        CantidadProductos = '$docsoCantidadProductos',
                                        Nota = '$notaDevo' ,
                                        idEmpresa = '$docsoIdEmpresa',
                                        idCuentaContableCXP = '$docsoIdCuentaContableCXP',
                                        idCentroCosto = '$docsoIdCentroCosto',
                                        Retenciones = '$docsoRetenciones',
                                        Comprobante_id = '$idComprobanteNuevo',
                                        sucursal = '$docsoSucursal',
                                        montoPagado = '$docsoMontoPagado',
                                        operacionDoc = '$idOperacion',
                                        concepto = '$concepto',
                                        numeroDocNCDS = '$numeroDocumento',
                                        prefijo = '$prefijo'
                                        ";
    mysqli_query($conn3, $queryInsertDevolucion);
    $idDevolucion = mysqli_insert_id($conn3);
    mysqli_query($conn3,"UPDATE DocumentoSoporte_Operacion  SET Devolucion = 1 where idOperacion = '$idOperacion'");
        
    mysqli_query($conn3, "UPDATE fe_sucursales set numeroNCDS = $numeroDocumento where id = '{$empresaSeleccionada}';");

   // registrar la devolucion documento soporte en tabla de FE   tipo 5 devolucion Documento Soporte
    mysqli_query($conn3,"INSERT INTO fe_registroelectronico
    set
    idEmpresa = '$empresaSeleccionada'
    , tipo = 5  
    , idOperacon = '$idDevolucion'
    , fecha = NOW()
    ") or die (mysqli_error($conn3));
    
        // creamos un direccion para mostrar el comprobante
    echo '<script> window.location.href="Docso_PreliminarDevolucion?idOperacion='.$idDevolucion.'"</script>';
}







