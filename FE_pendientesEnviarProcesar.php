<?php
session_start();
include '../funciones/funciones.php';
include '../funciones/conn3.php';

$idUsuario = $_POST['idUsuario'];
$idEmpresa = $_POST['idEmpresa'];
$accion = $_POST['accion'];


if ($accion == 'procesar' && !empty($idUsuario) && !empty($idEmpresa)) {
    // recorrer los idOperacion
    foreach ($_POST['idOperacion'] as $idOperacion) {
        // enviar a la tabla fe_registroelectronico
        $queryFE = "INSERT INTO colaRegistroElectronico
        set
        idOperacion = '{$idOperacion}'
        , idUsuario = '{$idUsuario}'
        , idEmpresa = '{$idEmpresa}'
        ";
        $resultFE = mysqli_query($conn3, $queryFE);
        // insert into fe_registro
        $queryFE = "INSERT INTO fe_registroelectronico
        set
        fecha = now()
        , idOperacon = '{$idOperacion}'
        , tipo = 1
        , idEmpresa = '{$idEmpresa}'
        ";
        $resultFE = mysqli_query($conn3, $queryFE);
    }
}

// redirecionar
header("Location: FE_pendientesEnviar");
exit();



?>