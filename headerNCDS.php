<?php
session_start();
include '../funciones/funciones.php';
include '../funciones/conn3.php';
// set date panama
date_default_timezone_set('America/Bogota');

// funcion para enviar POST de factura
function curl_post($url,$data,$username, $password){
    // echo '<pre>';
    // var_dump($url,$username,$password);
    // var_dump($data);
    // echo '</pre>';    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Accept: application/json; charset=utf-8",
        "Authorization: Basic " . base64_encode($username . ":" . $password)
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    return $response;
}

// --------------------------------------------------------------
// Consultas a la base de datos para obtener los datos de factura
// --------------------------------------------------------------
$response = [];

// buscar factura
$queryFactura = "SELECT * FROM DocumentoSoporte_Devolucion where idOperacion = '{$_GET['idOperacion']}' limit 1";
$resultFactura = mysqli_query($conn3, $queryFactura);
$rowFactura = null;
if($resultFactura){
    $rowFactura = mysqli_fetch_assoc($resultFactura); 
}
//  var_dump($rowFactura);
// query config FE
$queryUsuarioFE = "SELECT * FROM fe_sucursales WHERE idEmpresa = '{$rowFactura['idEmpresa']}' and id = '{$rowFactura['sucursal']}' and activo = 1 limit 1";
$resultUsuarioFE = mysqli_query($conn3, $queryUsuarioFE);
$rowUsuarioFE = null;
if($resultUsuarioFE){
    $rowUsuarioFE = mysqli_fetch_assoc($resultUsuarioFE);
}

// buscar factura electronica
$queryFE = "SELECT * FROM fe_registroelectronico where idOperacon = '{$_GET['idOperacion']}' and idEmpresa = '{$rowFactura['idEmpresa']}' and tipo = 4 limit 1";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE = null;
if($resultFE){
    $rowFE = mysqli_fetch_assoc($resultFE);
}

// buscar detalles de la factura
$queryDetalles = "SELECT * FROM DocumentoSoporte_Detalles WHERE idOperacion = '{$rowFactura['operacionDoc']}'";
$resultDetalles = mysqli_query($conn3, $queryDetalles);
$rowDetalleFactura = null;
if($resultDetalles){
    while ($rowDetalles = mysqli_fetch_assoc($resultDetalles)) {
        $rowDetalleFactura[] = $rowDetalles;
    }
}


// buscar metodos de pago de la factura
// $queryPagos = "SELECT * FROM sDetalleMetodosPagos where idOperacion = '{$_GET['idOperacion']}'";
// $resultPagos = mysqli_query($conn3, $queryPagos);
// $rowPagos = null;
// if($resultPagos){
//     while ($rowPagos1 = mysqli_fetch_assoc($resultPagos)) {
//         $rowPagos[] = $rowPagos1;
//     }
// }

// buscar cliente
$queryCliente = "SELECT * FROM sproveedores where id = '{$rowFactura['proveedor_id']}' limit 1";
$resultCliente = mysqli_query($conn3, $queryCliente);
$rowCliente = null;
if($resultCliente){
    $rowCliente = mysqli_fetch_assoc($resultCliente); 
}
// --------------------------------------------------------------
