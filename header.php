<?php
session_start();
include '../funciones/funciones.php';
include '../funciones/conn3.php';
// set date panama
date_default_timezone_set('America/Bogota');

// funcion para enviar POST de factura
function curl_post($url, $data, $token, $password)
{
    // var_dump($url,$token,$password);
    // echo '<pre>';
    // var_dump($data);
    // echo '</pre>';  
    // die();

    // * GUARDAR JSON ENVIADO
    // $json = $data;
    // $file = fopen('json_sent/factura_'. date('YmdHis') .'.json', 'w');
    // fwrite($file, $json);
    // fclose($file);
    // echo "<h3>Entró a curl_post</h3>";
    // echo "URL: " . $url . "<br>";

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

    // $res1 = $response;    
    // $file = fopen('json_sent/response_'. date('YmdHis') .'.json', 'w');
    // fwrite($file, $res1);
    // fclose($file);
    // die();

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
// echo $queryFactura;
$resultFactura = mysqli_query($conn3, $queryFactura);
$rowFactura = null;
if ($resultFactura) {
    $rowFactura = mysqli_fetch_assoc($resultFactura);
}

$consecutivo_id = funcionMaster($_GET['idOperacion'], "idOperacon", "consecutivo_id", "fe_co_centauris_comprobantes_electronicos");

// echo "<br>" . $consecutivo_id . "<br>";

// query config FE
// $queryConfig = "SELECT * from fe_co_centauris_config 
// where 1=1
// and id_Usuario = '{$_SESSION['ID']}'
// limit 1
// ";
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

// var_dump($row_config_consecutivos);
// die();

// $queryConfig = "SELECT * from fe_co_centauris_config 
// where 1=1
// and ID_principal = '{$_SESSION['ID']}'
// and activo = '1'
// limit 1
// ";
$queryConfig = "SELECT fcccxu.consecutivo_id, fccc.*, fconfig.token, fconfig.password,fconfig.head_note,fconfig.foot_note,fconfig.establishment_phone,fconfig.establishment_email,fconfig.resolution_number_rias,fconfig.no_factura_rias,fconfig.modo
FROM fe_co_centauris_consecutivos_x_usuarios fcccxu 
INNER JOIN fe_co_centauris_consecutivos fccc ON fcccxu.consecutivo_id = fccc.id
INNER JOIN fe_co_centauris_config fconfig ON fccc.ID_principal = fconfig.ID_principal
where fcccxu.usuario_id  = '{$_SESSION['ID']}' limit 1";
// var_dump($queryConfig);
$resultConfig = mysqli_query($conn3, $queryConfig);
$rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
if ($rowUsuarioFE == null) {
    // id principal
    // $queryConfig = "SELECT * from fe_co_centauris_config 
    // where 1=1
    // and ID_principal = '{$_SESSION['ID_Principal']}'
    // limit 1
    // ";
    $queryConfig = "SELECT fcccxu.consecutivo_id, fccc.*, fconfig.token, fconfig.password,fconfig.head_note,fconfig.foot_note,fconfig.establishment_phone,fconfig.establishment_email,fconfig.establishment_name,resolution_number_rias,fconfig.no_factura_rias,fconfig.modo
FROM fe_co_centauris_consecutivos_x_usuarios fcccxu 
INNER JOIN fe_co_centauris_consecutivos fccc ON fcccxu.consecutivo_id = fccc.id
INNER JOIN fe_co_centauris_config fconfig ON fccc.ID_principal = fconfig.ID_principal
where fccc.ID_principal  = '{$_SESSION['ID_principal']}' limit 1";
    // var_dump($queryConfig);
    $resultConfig = mysqli_query($conn3, $queryConfig);
    // todos los datos se explode 
    $rowUsuarioFE = mysqli_fetch_assoc($resultConfig);
}
// echo "<pre>";
// var_dump($rowUsuarioFE);
// echo "</pre>";
// buscar factura electronica
$queryFE = "SELECT * FROM fe_co_centauris_comprobantes_electronicos where idOperacon = '{$_GET['idOperacion']}' AND tipo <> 4 limit 1";
$resultFE = mysqli_query($conn3, $queryFE);
$rowFE = null;
if ($resultFE) {
    $rowFE = mysqli_fetch_assoc($resultFE);
}

// buscar detalles de la factura
$queryDetalles = "SELECT * FROM sDetalleOper WHERE idOperacion = '{$_GET['idOperacion']}'";
$resultDetalles = mysqli_query($conn3, $queryDetalles);
$rowDetalleFactura = [];
if ($resultDetalles) {
    while ($rowDetalles = mysqli_fetch_assoc($resultDetalles)) {
        $rowDetalleFactura[] = $rowDetalles;
    }
}


// buscar metodos de pago de la factura
$queryPagos = "SELECT * FROM sDetalleMetodosPagos where idOperacion = '{$_GET['idOperacion']}'";
$resultPagos = mysqli_query($conn3, $queryPagos);
$rowPagos = [];
if ($resultPagos) {
    while ($rowPagos1 = mysqli_fetch_assoc($resultPagos)) {
        $rowPagos[] = $rowPagos1;
    }
}

// buscar cliente
$queryCliente = "SELECT * FROM fe_co_centauris_cliente where cliente_id = '{$rowFactura['idCliente']}' limit 1";
$resultCliente = mysqli_query($conn3, $queryCliente);
$rowCliente = null;
if ($resultCliente) {
    $rowCliente = mysqli_fetch_assoc($resultCliente);
}
// --------------------------------------------------------------
