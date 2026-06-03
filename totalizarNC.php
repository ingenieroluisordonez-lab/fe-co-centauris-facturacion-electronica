<?php
session_start();
date_default_timezone_set('America/Bogota');

include("../funciones/conn3.php");
include("../funciones/funciones.php");
include("../funciones/funcionesUtilidades.php");
function reemFacturacionElectronica($texto1)
{

	//Rememplazamos caracteres especiales latinos minusculas
	$find = array('á', 'é', 'í', 'ó', 'ú', 'ñ', '\"', '€', 'ü', '/', '%');
	$repl = array('a', 'e', 'i', 'o', 'u', 'n', ' ', ' ', 'u', '', 'Porct');
	$texto1 = str_replace($find, $repl, $texto1);


	//Rememplazamos caracteres especiales latinos mayusculas
	$find = array('Á', 'É', 'Í', 'Ó', 'Ú', 'Ñ', 'Ü', 'ç', 'Ç');
	$repl = array('A', 'E', 'I', 'O', 'U', 'N', 'U', 'C', 'C');
	$texto1 = str_replace($find, $repl, $texto1);

	return $texto1;
}

$fe_co_centauris_consecutivo_id = $_POST['fe_co_centauris_consecutivo_id'];
$numero_control = $_POST['numero_control'];
$operacion = $_POST['operacion'];
$montoPagado = $_POST['montoPagado'];
$idUsuario = $_POST['idUsuario'];
$idCliente = $_POST['idCliente'];
$idEmpresa = $_POST['idEmpresa'];
$nota = $_POST['nota'];
$concepto = $_POST['concepto'];
$fechaOperacion = date('Y-m-d H:i:s');

// OPTENEMOS LA FECHA DE VENCIMIENTO DE LA FACTURA CON EL NUMERO DE CONTROL(numeroDoc CONSECUTIVO FE)
$queryList = mysqli_query($conn3, "SELECT * FROM sOperacionInv where numeroDoc = '{$numero_control}' and idOperacion = '{$operacion}' and tipo = 1");
$nrowl = mysqli_num_rows($queryList);
while ($rowMotorizado = mysqli_fetch_array($queryList)) {
	$idOperacion_original = $rowMotorizado['idOperacion'];
	$fechaVencimiento = $rowMotorizado['fechaVencimiento'];
}

// OBTENEMOS EL NUMERO DE (CONSECUTIVO FE)
$facturaElectronica = 0;
$prefijo = 'NC';
$queryList = mysqli_query($conn3, "SELECT * FROM  usuarios where ID = $idUsuario");
while ($rowMotorizado = mysqli_fetch_array($queryList)) {
	$numeroFactura			= $rowMotorizado['numeroDevolucion'];
	$numeroOrden			= $rowMotorizado['numeroOrden'];
}
$queryConfig = "SELECT * from fe_co_centauris_config
WHERE 1=1
AND activo = 1
AND ID_principal = '{$_SESSION['ID_principal']}'
LIMIT 1";

$resultConfig = mysqli_query($conn3, $queryConfig);
$rowConfig = mysqli_fetch_assoc($resultConfig);
if ($rowConfig == null) {
	// id principal
	$queryConfig = "SELECT * from fe_co_centauris_config
    where 1=1
    and ID_principal = '{$_SESSION['ID_principal']}'
    limit 1";
	$resultConfig = mysqli_query($conn3, $queryConfig);
	$rowConfig = mysqli_fetch_assoc($resultConfig);
}
if ($rowConfig != null) {
	$facturaElectronica = $rowConfig['id'];
	$numeroFactura = explode("|/|", $rowConfig['no_factura'])[0];
	$prefijo = explode("|/|", $rowConfig['prefix_nc'])[0];
}

// OBTENEMOS LA SUMA DE CANTIDAD, BASE Y SUBTOTAL
$queryList = mysqli_query($conn3, "SELECT SUM(base) as sumBase, SUM(cantidad) as sumCantidad, 
SUM(subTotal) as sumSubTotal from sDetalleOper 
where 1=1
and fe_co_centauris_nc = 1 
and idOperacion = '{$idOperacion_original}'
order by id");
$nrowl = mysqli_num_rows($queryList);
while ($rowMotorizado = mysqli_fetch_array($queryList)) {
	$sumBase		= $rowMotorizado['sumBase'];
	$sumCantidad	= $rowMotorizado['sumCantidad'];
	$sumSubTotal	= $rowMotorizado['sumSubTotal'];
}

$total =  $sumSubTotal;

// INCREMENTAMOS EL CONSECUTIVO FE EN 1
$numeroFactura++;

// GUARDAMOS EN TABLA EL REGISTRO QUE CONTENDRA LOS INTENS DE LA FACTURA
mysqli_query($conn3, "INSERT INTO sOperacionInv 
set
numeroDoc = '{$numeroFactura}'
,idCliente = '{$idCliente}'
,idEmpresa = '{$idEmpresa}'
,fechaOperacion = '{$fechaOperacion}'
,fechaVencimiento = '{$fechaVencimiento}'
,docOrigen = '{$numero_control}'
,seriaOperacion = null
,impuesto = null
,impuestoBase = '0'
,totalNeto = '$total'
,totalBruto = '$total'
,cantidadProduc = '{$sumCantidad}'
,descuentos = '0'
,montoPagado = '{$montoPagado}'
,nota = '{$nota}'
,tipo_pago = ''
,numero_control = '{$idOperacion_original}'
,refPago = '{$concepto}'
,ID_principal = '{$_SESSION['ID_principal']}'
,tipo = 12");


// OBTENEMOS EL ID GENERADO
$idOperacion = mysqli_insert_id($conn3) or die(mysqli_error($conn3));

// ACTUALIZAMOS EL CONSECUTIVO FE
if ($facturaElectronica > 0) {
    // consecutivo gestionado por la config FE
} else {
	mysqli_query($conn3, "UPDATE usuarios set numeroDevolucion = $numeroFactura where ID = $idUsuario limit 1;");
}

// RECORREMOS LOS ITEMS QUE CONTIENE LA FACTURA ORIGINAL
$queryList = mysqli_query($conn3, "SELECT * FROM sDetalleOper 
where 1=1
and fe_co_centauris_nc = 1 
and idOperacion = '{$idOperacion_original}'");

$nrowl = mysqli_num_rows($queryList);
while ($rowMotorizado = mysqli_fetch_array($queryList)) {
	$id		        = $rowMotorizado['id'];
	$cantidad		= $rowMotorizado['cantidad'];
	$descripcion	= reemFacturacionElectronica($rowMotorizado['descripcion']);
	$base			= $rowMotorizado['base'];
	$totalbase		= $rowMotorizado['totalbase'];
	$subTotal		= $rowMotorizado['subTotal'];
	$Total		= $rowMotorizado['Total'];
	$codigoProd	    = $rowMotorizado['idProducto'];
	$impuesto	    = $rowMotorizado['impuesto'];
	$id_cliente	    = $rowMotorizado['id_cliente'];
	$porIva	        = (int)$rowMotorizado['Impuesto_Textual'];

	$queryListA = mysqli_query($conn3, "SELECT * FROM cliente where cliente_id= '$id_cliente' ");

	$nrowlA = mysqli_num_rows($queryListA);
	while ($row_recordset32A = mysqli_fetch_array($queryListA)) {
		$nombrePaciente          = $row_recordset32A['nombre_cliente'];
		$documento         = $row_recordset32A['CODI_CLIENTE'];
	}



	$descripcion = $descripcion . '| ' . $nombrePaciente;

	// REGISTRAMOS DE NUEVO EL MISMO ITEM PARA ANEXARLO A LA NOTA DE CREDIGO GENERADA
	mysqli_query($conn3, "INSERT INTO sDetalleOper (idOperacion, fechaRegistro, idProducto, cantidad, descripcion, base, impuesto, totalbase, subTotal, id_usuario, id_cliente, Tipo_Producto, Total) 
                        VALUES ('$idOperacion','$fechaOperacion', '$codigoProd','$cantidad','$descripcion','$base','0', '$totalbase', '$subTotal', '$idUsuario', '$idCliente', 'Nota Cobro', '$Total');");
}

mysqli_query($conn3, "INSERT INTO fe_co_centauris_comprobantes_electronicos (fecha, idOperacon, tipo, ID_Principal, consecutivo_id) VALUES ('$fechaOperacion', '$idOperacion', 2,'{$idEmpresa}', '$fe_co_centauris_consecutivo_id');");

echo "<script language='Javascript'> window.location='". $Base ."FECO_CENTAURIS_EnviarNC?idOperacion=$idOperacion';</script>";
