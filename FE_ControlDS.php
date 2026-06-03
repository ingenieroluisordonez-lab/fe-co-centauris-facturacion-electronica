<?php
include '../header.php';
include '../menu.php';
$idEmpresa = $_SESSION['empresa'];
$DS_E = funcionMaster($idEmpresa, 'id', 'numeroDS', 'fe_sucursales');

?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">

    <section class="content">

        <div class="box box-info" align="center">

            <div class="card-body">



                <!-- lista -->
                <div class="row">
                    <div class="col-md-12">

                        <div class="form-group col-md-12">
                            <hr>
                        </div>

                        <table class="table table-striped table-bordered" id="example1">
                            <?php
                            $tableColumna = [
                                '#',
                                'Proveedor',
                                'Numero Operacion',
                                'Fecha',
                                'Cantidad Productos',
                                'Total',
                                ''
                            ]
                            ?>
                            <thead>
                                <tr>
                                    <?php
                                    foreach ($tableColumna as $columna) {
                                        echo "<th>$columna</th>";
                                    }
                                    ?>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $Contador = 0;
                                $QueryOperacionActivos = mysqli_query($conn3, "SELECT DSO.*,fr.* FROM DocumentoSoporte_Operacion  DSO
                                left join fe_registroelectronico fr on fr.idOperacon = DSO.idOperacion and  fr.tipo = 4
                                WHERE DSO.Estado != 0 and DSO.idEmpresa = '{$_SESSION['empresa']}'
                                ");                                
                                while ($RowOperacionActivos = mysqli_fetch_assoc($QueryOperacionActivos)) {
                                    $Contador++;
                                    $cufe = $RowOperacionActivos['cufe'];
                                    $Comprobante_id = $RowOperacionActivos['Comprobante_id'];
                                    $id = $RowOperacionActivos['idOperacion'];

                                    $Fecha = $RowOperacionActivos['Fecha'];
                                    $NumeroDocumentoSoporte = $RowOperacionActivos['NumeroDocumentoSoporte'];
                                    $comprobante_id = $RowOperacionActivos['Comprobante_id'];
                                    $Proveedor = funcionMaster($RowOperacionActivos['proveedor_id'], 'id', 'nombre', 'sproveedores');

                                    $FechaOperacion = $RowOperacionActivos['FechaOperacion'];
                                    $CantidadProductos = $RowOperacionActivos['CantidadProductos'];
                                    $TotalNeto = $RowOperacionActivos['TotalNeto'];
                                    $devolucion = $RowOperacionActivos['Devolucion'];

                                    echo "<tr>
                                        <th scope='row' width='2%'>{$Contador}</th>
                                        <td width='10%' align='center'>{$Proveedor}</td>
                                        <td width='5%' align='center'>{$NumeroDocumentoSoporte}</td>
                                        <td width='10%' align='center'>{$FechaOperacion}</td>
                                        <td width='10%' align='center'>{$CantidadProductos}</td>
                                        <td width='10%' align='center'>".number_format($TotalNeto,2)."</td>";

                                    echo "<td width='20%' align='center'> 
                                   
                                    <div class='btn-group' style='width: 100%;' align='center'>
                                        <button type='button' class='btn btn-block btn-light rounded-pill dropdown-toggle' data-toggle='dropdown' aria-haspopup='true' aria-expanded='false'>
                                            <i class='fa fa-bill'></i> Acciones Ordenes
                                        </button>
                                        <div class='dropdown-menu'>
                                            <a class='dropdown-item' href='Docso_PreliminarDocumento?idOperacion={$id}' target='_blank'>
                                                <button type='button' class='btn btn-block btn-outline-info rounded-pill btn-block'>
                                                    Preliminar Documento Soporte
                                                </button>
                                            </a>
                                            <a class='dropdown-item' href='Docso_Impresion?idOperacion={$id}' target='_blank'>
                                                <button type='button' class='btn btn-block btn-outline-success rounded-pill btn-block'>
                                                    Imprimir Documento Soporte
                                                </button>
                                            </a>
                                              <a class='dropdown-item' href='ccImprimirComprobante?Comprobante_id={$comprobante_id}' target='_blank'>
                                                <button type='button' class='btn btn-block btn-outline-success rounded-pill btn-block'>
                                                    Imprimir Contabilidad Documento Soporte
                                                </button>
                                            </a>
                                            <a class='dropdown-item' href='enviarOrden.php?idOperacion={$id}' target='_blank'>
                                                <button type='button' class='btn btn-block btn-outline-danger rounded-pill btn-block'>
                                                    Enviar Documento Soporte
                                                </button>
                                            </a>
                                              ";
                                            if ($devolucion == 1) {

                                        echo " <a class='dropdown-item' href='Docso_GenerarDevolucion?idOperacion={$id}' target='_blank'>
                                                <button type='button' class='btn btn-block btn-outline-danger rounded-pill btn-block' disabled='disabled'>
                                                    Devolucion Realizada
                                                </button>
                                            </a>
                                            ";}else{

                                            echo " <a class='dropdown-item' href='Docso_GenerarDevolucion?idOperacion={$id}' target='_blank'>
                                                <button type='button' class='btn btn-block btn-outline-danger rounded-pill btn-block'>
                                                    Realizar Devolución Documento Soporte
                                                </button>
                                            </a>";}
                                            
                                            if($devolucion == 0 && $DS_E == $NumeroDocumentoSoporte && $cufe == NULL && $cufe == ""  ){
                                        echo "
                                            <a class='dropdown-item'  target='_blank'>
                                                <button class='btn btn-block btn-outline-danger rounded-pill btn-block' style='width: 100%;' onclick='EliminarDS($id, $Comprobante_id)'> <i class='fa fa-trash' title='Eliminar Documento Soporte'> </i> Eliminar Documento Soporte</button>

                                            </a>";
                                            // <button class='btn btn-block btn-outline-danger rounded-pill btn-block' style='width: 100%;' onclick='confirmarUpdate(0, `Estado`, `DocumentoSoporte_Operacion`, `{$id}`, ``)'> <i class='fa fa-trash' title='Eliminar Documento Soporte'> </i> Eliminar Documento Soporte</button>
                                            }
                                            ECHO"
                                            
                                        </div>
                                    </div>
                                    
                                    
                                    
                                    </td>
                                    
                                    
                                    
                                    </tr>";
                                }
                                ?>
                              
                            </tbody>
                            <tfoot>
                                <tr>
                                    <?php
                                    foreach ($tableColumna as $columna) {
                                        echo "<th>$columna</th>";
                                    }
                                    ?>
                            </tfoot>
                        </table>
                    </div>
                </div>



            </div>




    </section>

    <!-- /.content -->
</div>
<!-- /.content-wrapper -->


<?php include '../footer.php' ?>

<script>
 function EliminarDS(id,Comprobante_id) {
    // Mostrar cuadro de confirmación con SweetAlert2
    Swal.fire({
        title: '¿Estás seguro?',
        text: "¡No podrás revertir esta acción!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar'
    }).then((result) => {
        if (result.isConfirmed) {
            // Si el usuario confirma, ejecutar el AJAX
            $.ajax({
                url: 'ajax_eliminarDocso.php',
                type: 'POST',
                data: {
                    id: id,
                    idEmpresa: <?php echo $_SESSION['empresa']; ?>,
                    nombreTabla: 'DocumentoSoporte_Operacion',
                    campo: 'estado',
                    campoID: 'idOperacion',
                    numeroPrefijo: 'numeroDS',
                    Comprobante_id: Comprobante_id,
                    campoComprobante: 'Comprobante_id'
                },
                success: function(response) {
                    // Parsear la respuesta JSON
                    response = JSON.parse(response);
                    if (response.status == 'success') {
                        // Mostrar mensaje de éxito
                        Swal.fire({
                            title: '¡Éxito!',
                            text: 'La operación se completó correctamente.',
                            icon: 'success',
                            confirmButtonText: 'Aceptar'
                        }).then(() => {
                            // Recargar la página
                            location.reload();
                        });
                    } else {
                        // Mostrar mensaje de error
                        Swal.fire({
                            title: 'Error',
                            text: 'Hubo un problema al realizar la operación.',
                            icon: 'error',
                            confirmButtonText: 'Aceptar'
                        });
                    }
                },
                error: function(xhr, status, error) {
                    // Mostrar mensaje de error en caso de fallo en la solicitud AJAX
                    Swal.fire({
                        title: 'Error',
                        text: 'Hubo un problema al conectar con el servidor.',
                        icon: 'error',
                        confirmButtonText: 'Aceptar'
                    });
                }
            });
        }
    });
}
</script>