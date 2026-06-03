<!-- Left side column. contains the logo and sidebar -->
<?php
include '../header.php';
include '../menu.php';

$empresaSeleccionada = $_SESSION["empresa"];
?>



<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>
            Documento soporte
        </h1>
        <ol class="breadcrumb">
            <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
            <li><a href="#">Documento Soporte</a></li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div>
            <div class="col-xs-12">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="Tabla_Rapida_AJAX" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Nombre</th>
                                    <th>RUT/RUC</th>
                                    <th>Correo</th>
                                    <th>Celular</th>
                                    <th>Dirección</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                    <!-- /.box-body -->
                </div>
                <!-- /.box -->
            </div>
            <!-- /.col -->
        </div>
        <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<script>
    //version 2 tabla rapida id="Tabla_Rapida_AJAX"
    var titulo_tabla = "Proveedores";
    <?php if ($_SESSION['vista'] == 0) { ?>
        query_tabla_ajax = "<?= "SELECT * FROM  sproveedores where   Activo = 1 AND empresa_id IN ($empresaSeleccionada)"; ?>";
    <?php } elseif ($_SESSION['vista'] == 1) {  ?>
        query_tabla_ajax = "<?= "SELECT * FROM  sproveedores where   Activo = 0 AND empresa_id IN ($empresaSeleccionada) order by id"; ?>";
    <?php }  ?>

    columnas = ['id', 'nombre', 'rut', 'correo', 'telefono', 'direccion','Primer_Nombre','Segundo_Nombre','Primer_Apellido','Segundo_Apellido'];

    columnastablas = [{
        
            "data": function(row, type, set){
                nombre = "";
                if(row.nombre == null || row.nombre == ""){
                    nombre = row.Primer_Nombre + " " + row.Segundo_Nombre + " " + row.Primer_Apellido + " " + row.Segundo_Apellido;
                    return nombre;
                }else{
                    nombre = row.nombre;
                    return nombre;
                }
            }
           
        },
        {
            "data": "rut"
        },
        {
            "data": "correo"
        },
        {
            "data": "telefono"
        },
        {
            "data": "direccion"
        },
        {
            "data": function(row, type, set) {
                botones = "";
                botones += "<a href='Docso_GenerarDocumento?id=" + row.id + "' title='Generar Documento Soporte' target='_blank'><button type='button' class='btn btn-block btn-outline-info rounded-pill shadow m-1'>Generar Documento Soporte  <i class='fas fa-angle-down float-right mt-2'></i> </button></a>";
                return botones;
            }
        }

    ];
</script>

<?php
include '../footer.php';

?>