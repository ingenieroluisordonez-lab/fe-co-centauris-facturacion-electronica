<!-- Left side column. contains the logo and sidebar -->
<?php
include '../header.php';
include '../menu.php';
$ID_principal = $_SESSION['ID_principal'];
$ID = $_SESSION['ID'];
$paticasData = [];

$DataTiposDoc   = [];
$QueryTiposDoc  = "SELECT * FROM fe_co_centauris_type_document_identifications ORDER BY `name` ASC";
$ResultTiposDoc = mysqli_query($conn3, $QueryTiposDoc);
if ($ResultTiposDoc) {
    foreach ($ResultTiposDoc as $key => $value) {
        $DataTiposDoc[$value["id"]] = $value["name"];
    }
}
$DataTiposDoc = json_encode($DataTiposDoc);

?>


<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <h1>Facturar - Clientes <b>[CENTAURIS]</b></h1>
        <ol class="breadcrumb">
            <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
            <li><a href="#">Facturar - Cliente</a></li>
        </ol>
    </section>



    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        
                        <div class="row">
                            <div class="col-md-12">
                                <a href="FECO_CENTAURIS_clientes" class="btn btn-block btn-outline-info rounded-pill mb-3 btn-sm">
                                    <h5> <i class="fas fa-address-card"></i> Diligenciar datos de facturacion de clientes</h5>
                                </a>
                            </div>
                        </div>

                    </div>
                    <!-- /.box-header -->
                    <div class="">

                        <table class="table table-striped w-100" id="Tabla_Rapida_AJAX">
                            <?php
                            $columnas = [
                                'Tipo',
                                'Documento',
                                'Nombre / Razon Social',
                                'Correo',
                                '',
                            ];
                            ?>
                            </td>
                            <thead>
                                <tr>
                                    <?php foreach ($columnas as $columna): ?>
                                        <th><?= $columna ?></th>
                                    <?php endforeach; ?>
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
<?php
include '../footer.php';

$tipoCliente = '1'; // * 1 -> Cliente 2 -> Proveedor
$QueryClientes = "SELECT * FROM  
                    fe_co_centauris_cliente 
                WHERE 
                    1=1
                    AND activo = 1  
                    AND (usuario_id = '{$_SESSION['ID']}' OR usuario_id = '{$_SESSION['ID_principal']}' OR ID_principal = '{$_SESSION['ID_principal']}')";
?>

<script>
    const tiposDoc = <?= $DataTiposDoc ?>;
    var titulo_tabla = 'Propietarios';
    query_tabla_ajax = `<?= $QueryClientes ?> `;

    columnas = ['identification_number', 'name', 'address', 'type_document_identification_id', 'email' , 'id', 'cliente_id'];
    columnastablas = [
        {
            "data": function(row, type, set) {
                const tipoDoc = tiposDoc[row.type_document_identification_id]
                botones = ``;
                botones += `${tipoDoc}`;

                return botones;
            }
        },
        {
            "data": function(row, type, set) {
                botones = ``;
                botones += `${row.identification_number}`;

                return botones;
            }
        },
        {
            "data": function(row, type, set) {
                botones = ``;
                botones += `${row.name}`;
                return botones;
            }
        },
        {
            "data": function(row, type, set) {
                botones = ``;
                botones += `${row.email}`;
                return botones;
            }
        },
        {
            "data": function(row, type, set) {
                let id_encrypt          = `<?= salt() ?>${btoa(row.id)}`;
                let cliente_id_encrypt  = `<?= salt() ?>${btoa(row.cliente_id)}`;
                let guia_fe_encrypt     = `<?= salt() ?>${btoa('FECO_CENTAURIS')}`;

                botones = ``;
                botones += `<a onclick="modalDatoFE('${id_encrypt}', 'id', '<?=$tipoCliente?>')"  class="text-primary" title="Editar Datos de Facturacion"><i class="fa fa-pencil"></i> </a> | &nbsp;`;
                botones += `<a href="SgenerarFactura?cI=${cliente_id_encrypt}&cIFe=${id_encrypt}&gFe=${guia_fe_encrypt}" class="text-primary" title="Facturar"><i class="fas fa-file-lines"></i> </a>`;
                return botones;
            }
        },
    ];
</script>

<?php 
require_once __DIR__ . '/modales/modal_diligenciar_datos_fe_cliente.php';
?>