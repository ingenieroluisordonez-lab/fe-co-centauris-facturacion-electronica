<div class="col-md-12">
    <span class="text-success text-center"> <b>Facturacion Electronica: </b> Activa</span> <br>
</div>



<?php

$query_consecutivo_facturacion  = "SELECT * FROM fe_co_centauris_consecutivos_x_usuarios WHERE activo = '1' AND usuario_id = '{$_SESSION['ID']}' AND consecutivo_id > 0"; 
$result_consecutivo_facturacion = mysqli_query($conn3, $query_consecutivo_facturacion);
$row_consecutivo_facturacion    = [];

$existe_consecutivo_facturacion = false;
if ($result_consecutivo_facturacion) {
    $row_consecutivo_facturacion    = mysqli_fetch_assoc($result_consecutivo_facturacion);
    if (mysqli_num_rows($result_consecutivo_facturacion) > 0) {
        $existe_consecutivo_facturacion = true;
    }
}

if (!$existe_consecutivo_facturacion) { ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: `No tiene asignado un consecutivo de facturación electrónica`,
            showConfirmButton: true,
            allowOutsideClick: false,
            allowEscapeKey: false,
            allowEnterKey: false,
            showCloseButton: false,
            confirmButtonText: 'Aceptar',
            backdrop: 'rgba(0,0,0,0.7)',
            customClass: {
                closeButton: 'd-none' // Oculta el botón de cerrar
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = 'FECO_CENTAURIS_clientes_facturar';
            }
        });
    </script>
<?php 
}
?>


<input type="hidden" name="fe_co_centauris_consecutivo_id" id="fe_co_centauris_consecutivo_id" value="<?= intval($row_consecutivo_facturacion['consecutivo_id']) ?>">