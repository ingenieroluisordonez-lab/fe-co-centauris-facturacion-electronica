<?php
$factura = $_GET['factura'];
$id = $_GET['id'];
header('Content-Disposition: attachment; filename='.$factura.'.xml');
include '../funciones/conn3.php';

$conn3 = mysqli_connect($host, $userdb, $pass2, $DB) or die('Ha fallado la conexion MySQL: ' . mysqli_error($conn3));

$queryLista = mysqli_query($conn3, "SELECT * FROM fe_registroelectronico where  idOperacon = '$id' ");
$nrow = mysqli_num_rows($queryLista);
while ($rowLista = mysqli_fetch_array($queryLista)) {
    $dian_Xml = $rowLista['dian_Xml'];
    echo base64_decode($dian_Xml);
}

?>