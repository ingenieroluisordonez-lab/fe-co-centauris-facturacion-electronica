<?php
include '../header.php';
include '../menu.php';



$create_table_proveedores = "CREATE TABLE IF NOT EXISTS fe_co_centauris_proveedores (
                              id int(11) PRIMARY KEY AUTO_INCREMENT,
                              identification_number text NULL,
                              dv text NULL,
                              name text NULL,
                              phone text NULL,
                              address text NULL,
                              email text NULL,
                              merchant_registration text NULL,
                              postal_zone_code text NULL,
                              type_document_identification_id text NULL,
                              type_organization_id text NULL,
                              type_liability_id text NULL,
                              municipality_id text NULL,
                              type_regime_id text NULL,
                              proveedor_id text NULL,
                              activo text NULL DEFAULT 1,
                              ID_Usuario text NULL,
                              ID_Principal text NULL,
                              fecha DATETIME NULL DEFAULT CURRENT_TIMESTAMP
                            )";

mysqli_query($conn3, $create_table_proveedores) or die(mysqli_error($conn3));
?>

<style>
  .Titulo_Pagina {
    width: fit-content;
    background-color: #3c8dbc75;
    padding: 20px;
    border-radius: 20px 20px 0px 0px;
    display: table-cell;
  }
</style>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper p-3">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <ol class="breadcrumb">
      <li><a href="index.php"><i class="fa fa-dashboard"></i> Escritorio</a></li>
      <li><a href="#">Registrar Documento Soporte</a></li>


    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <h4 class="Titulo_Pagina">Registrar Documento Soporte</h4>
    <div>
      <div class="col-xs-12">


        <div class="box">
          <div class="box-header">
            <a href="proveedores" target="_blank">
              <button class="btn btn-block btn-outline-info rounded-pill shadow m-1">
                <h4> <strong> <i class="fas fa-id-card-alt"></i> Registrar Proveedor</strong></h4>
              </button>
            </a>
            <hr>
            <a href="FECO_CENTAURIS_Docso_ControlDocumentosSoporte">
              <button class="btn btn-block btn-outline-info rounded-pill shadow m-1">
                <h4> <strong> <i class="fa fa-dashboard"></i> Control de Documentos Soporte</strong></h4>
              </button>
            </a>
            <br>
            <a href="FECO_CENTAURIS_Docso_Reportes">
              <button class="btn btn-block btn-outline-info rounded-pill shadow m-1">
                <h4> <strong> <i class="fas fa-print"></i> Reporte de Documentos Soporte</strong></h4>
              </button>
            </a>
            <hr>
          </div>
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
  query_tabla_ajax = "<?php echo "SELECT sp.*, fec.id as id_fac FROM  sproveedores sp left join fe_co_centauris_proveedores fec on sp.id = fec.proveedor_id where sp.Activo = 1 AND sp.ID_principal = '{$_SESSION['ID_principal']}' ORDER BY sp.id "; ?>";


  columnas = ['id', 'nombre', 'rut', 'correo', 'telefono', 'direccion', 'id_fac'];

  columnastablas = [{
      "data": "nombre"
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

        if (row.id_fac > 0) {
          botones += "<a href='FECO_CENTAURIS_Docso_GenerarDocumento?id=" + row.id + "' class='btn btn-block btn-outline-info rounded-pill btn-sm'>Generar Documento Soporte</a>";
          botones += "<a href='FECO_CENTAURIS_RegistroProveedor?iD=" + row.id + "&type=2' class='btn btn-block btn-outline-info rounded-pill btn-sm'>Editar Datos de Facturación</a>";
        } else {
          botones += "<a href='FECO_CENTAURIS_RegistroProveedor?iD=" + row.id + "&type=1' class='btn btn-block btn-outline-danger rounded-pill btn-sm'>Completar Datos de Facturación</a>";
        }
        return botones;
      }
    }

  ];
</script>

<?php
include '../footer.php';

?>