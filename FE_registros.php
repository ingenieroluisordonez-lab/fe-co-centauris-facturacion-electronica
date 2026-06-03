<?php
include '../header.php';
include '../menu.php';
$ID = $_SESSION['ID'];
$tabla = 'fe_registro';

?>

<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
        </ol>
    </section>
    <!-- Main content -->
    <section class="content">
        <div class="copyPaste"></div>
        <div class="">
            <div class="col-xs-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <div class="float-left">
                                    <h4>Comprobantes electrónicos</h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped w-100" id="Tabla_Rapida_AJAX">
                                    <?php
                                    $columnas = [
                                        'Número',
                                        'Fecha emisión',
                                        'Receptor',
                                        'Tipo',
                                        '',
                                    ];
                                    ?>
                                    <thead>
                                        <tr>
                                            <?php foreach ($columnas as $columna) { ?>
                                                <th><?= $columna ?></th>
                                            <?php } ?>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php
include '../footer.php';
?>

<script>
    var titulo_tabla = 'Usuarios';
    query_tabla_ajax = "<?= "SELECT * from $tabla " ?>";
    columnas = ['id', 'fecha', 'idUsuario', 'idOperacion', 'claveAcceso', 'fechaRecepcion', 'numeroOrden', 'tipoComprobante', 'numeroAutorizacion', 'estadoComprobante', 'fechaAutorizacion', 'mensajeAutorizacion', 'informacionAdicional', 'estadoAutorizacion', 'estadoProceso','codigo','qr','cufe'];
    columnastablas = [{
            "data": function(row, type, set) {
                let numero = row.idOperacion.padStart(10, '0');
                data = numero;
                return data;
            }
        },
        {
            "data": function(row, type, set) {
                data = ``;
                data += `${row.fecha}`;
                return data;
            }
        },
        {
            "data": function(row, type, set) {
                data = ``;
                data += `<p class="receptor${row.id}"></p>`;
                funcionMaster(`1 and cliente_id = (select idCliente from sOperacionInv where idOperacion = ${row.idOperacion})`,'1','nombre_cliente','cliente','.receptor'+row.id);
                return data;
            }
        },
        {
            "data": function(row, type, set) {
                data = ``;
                data += `Factura`;
                return data;
            }
        },
        
        {
            "data": function(row, type, set) {
                data = ``;
                data += `
                    <p>Estado: ${row.codigo}</p>
                    <p>cufe: ${row.cufe}</p>
                    <p>información: ${row.mensajeAutorizacion} <br> ${row.informacionAdicional}</p>
                    <a class="btn btn-outline-primary rounded-pill" href="preliminarFactura?idOperacion=${row.idOperacion}">
                    <i class="fa fa-eye"></i>
                        Ver
                    </a>
                `;
                

                return data;
            }
        },

    ];
</script>