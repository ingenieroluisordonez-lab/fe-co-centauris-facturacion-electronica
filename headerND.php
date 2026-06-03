<?php
session_start();
include '../funciones/funciones.php';
include '../funciones/conn3.php';
// set date panama
date_default_timezone_set('America/Bogota');

// funcion para enviar POST de factura
function curl_post($url,$data,$token, $password){
    // echo '<pre>';
    // var_dump($url,$token,$password);
    // var_dump($data);
    // echo '</pre>';    
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Content-Type: application/json",
        "Accept: application/json",
        "Authorization: Bearer " . $token
    ]);
    $response = curl_exec($ch);
    curl_close($ch);
    // mostrar error si existe
    if (curl_errno($ch)) {  
        $error_msg = curl_error($ch);
        return $error_msg;
    }
    return $response;
}


// --------------------------------------------------------------
// Consultas a la base de datos para obtener los datos de factura
// --------------------------------------------------------------
$response = [];

// buscar factura
$queryFactura = "SELECT * FROM sOperacionInv where idOperacion = '{$_GET['idOperacion']}' limit 1";
$resultFactura = mysqli_query($conn3, $queryFactura);
$rowFactura = null;
if($resultFactura){
    $rowFactura = mysqli_fetch_assoc($resultFactura); 
}

$query_consecutivo  = "SELECT consecutivo_id FROM fe_co_centauris_comprobantes_electronicos WHERE idOperacon = '{$rowFactura['idOperacion']}' AND tipo = 3  LIMIT 1";
$result_consecutivo = mysqli_query($conn3, $query_consecutivo);
$row_consecutivo    = [];
if ($result_consecutivo) {
    $row_consecutivo  = mysqli_fetch_array($result_consecutivo);
}

$consecutivo_id = intval($row_consecutivo["consecutivo_id"]);  

$row_config_consecutivos    = [];
$query_config_consecutivos  = "SELECT * from fe_co_centauris_consecutivos 
                                WHERE 1=1
                                AND id = '$consecutivo_id'
                                LIMIT 1 ";
// echo "<br>" . $query_config_consecutivos . "<br>";
$result_config_consecutivos = mysqli_query($conn3, $query_config_consecutivos);
if ($result_config_consecutivos) {
    $row_config_consecutivos    = mysqli_fetch_assoc($result_config_consecutivos);
}



// query config FE
$queryConfig = "SELECT * FROM fe_co_centauris_config 
WHERE 1=1
AND activo = '1'
AND ID_principal = '{$_SESSION['ID_principal']}'
LIMIT 1
";
$resultConfig = mysqli_query($conn3, $queryConfig);
$rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
if ($rowUsuarioFE == null) {
    // id principal
    $queryConfig = "SELECT * from fe_co_centauris_config 
    WHERE 1=1
    AND activo = '1'
    AND ID_principal = '{$_SESSION['ID_principal']}'
    LIMIT 1
    ";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    // todos los datos se explode 
    $rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
}

// buscar nc
$queryFE = "SELECT * FROM fe_co_centauris_comprobantes_electronicos where idOperacon = '{$_GET['idOperacion']}' and tipo <> 4 limit 1";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE = null;
if($resultFE){
    $rowFE = mysqli_fetch_assoc($resultFE);
}

// buscar factura electronica original
$idOperacionOriginal = $rowFactura['numero_control'];
$queryFE = "SELECT * FROM fe_co_centauris_comprobantes_electronicos where idOperacon = '$idOperacionOriginal' and tipo <> 4 limit 1";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE_original = null;
if($resultFE){
    $rowFE_original = mysqli_fetch_assoc($resultFE);
}

// buscar detalles de la factura
$queryDetalles = "SELECT * FROM sDetalleOper WHERE idOperacion = '{$_GET['idOperacion']}'";
$resultDetalles = mysqli_query($conn3, $queryDetalles);
$rowDetalleFactura = [];
if($resultDetalles){
    while ($rowDetalles = mysqli_fetch_assoc($resultDetalles)) {
        $rowDetalleFactura[] = $rowDetalles;
    }
}


// buscar metodos de pago de la factura
$queryPagos = "SELECT * FROM sDetalleMetodosPagos where idOperacion = '{$_GET['idOperacion']}'";
$resultPagos = mysqli_query($conn3, $queryPagos);
$rowPagos = [];
if($resultPagos){
    while ($rowPagos1 = mysqli_fetch_assoc($resultPagos)) {
        $rowPagos[] = $rowPagos1;
    }
}

// buscar cliente
$queryCliente = "SELECT * FROM fe_co_centauris_cliente where cliente_id = '{$rowFactura['idCliente']}' limit 1";
$resultCliente = mysqli_query($conn3, $queryCliente);
$rowCliente = null;
if($resultCliente){
    $rowCliente = mysqli_fetch_assoc($resultCliente);
}
// --------------------------------------------------------------
