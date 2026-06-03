<?php
session_start();
include '../funciones/funciones.php';
include '../funciones/conn3.php';
// set date panama
date_default_timezone_set('America/Bogota');

// funcion para enviar POST de Comprobante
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
// Consultas a la base de datos para obtener los datos de Comprobante
// --------------------------------------------------------------
$response = [];

// query config FE
$queryConfig = "SELECT * from fe_co_centauris_config 
where 1=1
and id_Usuario = '{$_SESSION['ID']}'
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
    // todos los datos se explode 
    $rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
}

$idComprobante = decrypt($_GET['id']);

// buscar Comprobante
$queryComprobante = "SELECT * FROM RIAS_Comprobantes where id = '{$idComprobante}' limit 1";
$resultComprobante = mysqli_query($conn3, $queryComprobante);
$rowComprobante = null;
if($resultComprobante){
    $rowComprobante = mysqli_fetch_assoc($resultComprobante); 
}

$idsDetalles = [];
$idsDetalles = explode("|/|", $rowComprobante['procedimientos']);


// buscar detalles de la Comprobante
$queryDetalles = "SELECT * FROM Rips_Informacion WHERE id in (" . implode(",", $idsDetalles) . ")";
$resultDetalles = mysqli_query($conn3, $queryDetalles);
$rowDetalleComprobante = [];
if($resultDetalles){
    while ($rowDetalles = mysqli_fetch_assoc($resultDetalles)) {
        $rowDetalleComprobante[] = $rowDetalles;
    }
}
// --------------------------------------------------------------
