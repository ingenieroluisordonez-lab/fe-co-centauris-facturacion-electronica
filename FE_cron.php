<?php 
include '../funciones/funciones.php';
include '../funciones/conn3.php';

$query = "SELECT * from colaRegistroElectronico
where 1=1
and estado = 0
limit 1
";
$result = mysqli_query($conn3, $query);
$rowFactura = null;
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $rowFactura = $row;
    }
}

if ($rowFactura != null) {
    // actualizar el estado al registro
    $queryUpdate = "UPDATE colaRegistroElectronico
    set
    estado = 1
    where
    id = '{$rowFactura['id']}'  
    limit 1
    ";
    mysqli_query($conn3, $queryUpdate);

    // La URL a la que quieres enviar el dato
    $url = "https://admin.tacopollo.hn/admin/FE_DSNUBE/FE_enviar.php?idOperacion=" . ($rowFactura['idOperacion']) . "&cron=1";
    // Inicializa cURL
    $ch = curl_init();
    // Configura cURL para que use la URL con el parámetro
    curl_setopt($ch, CURLOPT_URL, $url);
    // Configura cURL para que retorne el resultado en vez de imprimirlo
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Ejecuta la solicitud GET
    $response = curl_exec($ch);
    // Verifica si hubo un error en la solicitud
    if ($response === false) {
        echo 'Error: ' . curl_error($ch);
    } else {
        // Muestra la respuesta del servidor
        echo $response;
    }
    // Cierra la sesión cURL
    curl_close($ch);
}





?>