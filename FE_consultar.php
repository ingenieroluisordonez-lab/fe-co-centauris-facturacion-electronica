<?php
include "header.php";

$url = "https://api.facturar.ec/integracion/api/v2/consulta/archivo";

$dataFactura = [];
$dataFactura['username'] = $rowUsuarioFE['username'];
$dataFactura['password'] = $rowUsuarioFE['password'];
$dataFactura['rucEmpresa'] = $rowUsuarioFE['rucEmpresa'];
$dataFactura['tipoComprobante'] = "01";
$dataFactura['claveAcceso'] = $rowFE['claveAcceso'];

$response = curl_post($url, json_encode($dataFactura));

$response = json_decode($response, true);

// guardar respuesta en tabla fe_registro
if ($response['estadoAutorizacion'] != null) {
    $queryInsert = "UPDATE fe_registro
    set
    tipoComprobante = '{$response["tipoComprobante"]}',
    numeroAutorizacion = '{$response["numeroAutorizacion"]}',
    estadoComprobante = '{$response["estadoComprobante"]}',
    fechaAutorizacion = '{$response["fechaAutorizacion"]}',
    mensajeAutorizado = '{$response["mensajeAutorizado"]}',
    informacionAdicional = '{$response["informacionAdicional"]}',
    estadoautorizacion = '{$response["estadoautorizacion"]}',
    estadoProceso = '{$response["estadoProceso"]}',
    where
    idOperacion = '{$rowFactura['idOperacion']}'
    ";
    mysqli_query($conn3, $queryInsert);
    header("Location: ./comprobanteFE?idOperacion=" . ($rowFactura['idOperacion']));
} else {
    echo 'Error al procesar el documento';
    echo '<hr><pre>';
    echo print_r(($response));
    echo '</pre>';
}
