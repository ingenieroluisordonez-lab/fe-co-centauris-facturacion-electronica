<?php
include("../funciones/funciones.php");


$conn3 = mysqli_connect($host, $userdb, $pass2, $DB) or die('Ha fallado la conexion MySQL: ' . mysqli_error($conn3));

$idOperacion = $_GET['idOperacion'];


$queryList = mysqli_query($conn3, "SELECT * FROM  fe_registroelectronico where idOperacon = $idOperacion");
$nrowl = mysqli_num_rows($queryList);
while ($rowMotorizado = mysqli_fetch_array($queryList)) {
  $pdf      = $rowMotorizado['docpdf_pdfbase64'];
}

?>

<iframe
  src="data:application/pdf;base64,<?php echo $pdf ?>"
  width=100% height=100%></iframe>