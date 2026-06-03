<!-- Left side column. contains the logo and sidebar -->
<?php
include '../header.php';
include '../menu.php';
$ID = $_SESSION['ID'];
$ID_principal = $_SESSION['ID_principal'];

$fe_guia     = funcionMaster($ID_principal, "ID_Usuario", "fe_guia", "config");
$fe_folder     = funcionMaster($ID_principal, "ID_Usuario", "fe_folder", "config");
$fe_activa     = funcionMaster($ID_principal, "ID_Usuario", "fe_activa", "config");
$fe_activa     = intval($fe_activa);
?>

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <style>
      @media print {
        a {
          opacity: 0;
        }
      }
    </style>
    <h1>
      Reportes POS - Cierre de Caja
    </h1>
    <ol class="breadcrumb">
      <li><a href="portada"><i class="fa fa-dashboard"></i> Escritorio</a></li>
      <li><a href="#"> Reportes POS - Cierre de Caja </a></li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="">

      <!-- REPORTE 1: Cierre de Caja por Fecha -->
      <div class="box">
        <div class="box-body">
          <div class="col-md-12">
            <label><i class="fa fa-file-invoice-dollar"></i> Reporte Cierre de Caja por Fecha </label>
            <form action="POS_reporteCierre_fecha.php" method="POST" target="_blank">
              <div class="row">
                <div class="col-md-3">
                  Fecha Desde
                  <input type="date" class="form-control input-lg" name="desde" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                  Fecha Hasta
                  <input type="date" class="form-control input-lg" name="hasta" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                  Caja/POS
                   <select name="caja_id" class="form-control select2" style="width: 100%;">
                    <option value="">Todas las Cajas</option>
                    <?php
                   
                    $queryCajas = mysqli_query($conn3, "SELECT * FROM POS_Config WHERE ID_principal = $ID_principal AND Activo = 1 ORDER BY nombre");
                    while ($rowCaja = mysqli_fetch_array($queryCajas)) {
                      echo "<option value='{$rowCaja['id']}'>{$rowCaja['nombre']}</option>";
                    }
                    ?>
                  </select>
                  <input type="hidden" name="ID_principal" value="<?= $ID_principal ?>">
                  <input type="hidden" name="ID" value="<?= $ID ?>">
                </div>
                <div class="col-md-3">
                  <br>
                  <center><button type="submit" class="btn btn-block btn-primary btn-sm">
                    <h4><strong>Generar</strong></h4>
                  </button></center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <br>

      <!-- REPORTE 2: Productos Vendidos por POS -->
      <div class="box">
        <div class="box-body">
          <div class="col-md-12">
            <label><i class="fa fa-box-open"></i> Reporte Productos Vendidos por POS </label>
            <form action="POS_reporteProductos.php" method="POST" target="_blank">
              <div class="row">
                <div class="col-md-3">
                  Fecha Desde
                  <input type="date" class="form-control input-lg" name="desde" required value="<?= date('Y-m-d', strtotime('-7 days')) ?>">
                </div>
                <div class="col-md-3">
                  Fecha Hasta
                  <input type="date" class="form-control input-lg" name="hasta" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-2">
                  Caja/POS
                  <select name="caja_id" class="form-control select2" style="width: 100%;">
                    <option value="">Todas las Cajas</option>
                    <?php
                    $queryCajas = mysqli_query($conn3, "SELECT * FROM POS_Config WHERE ID_principal = $ID_principal AND Activo = 1 ORDER BY nombre");
                    while ($rowCaja = mysqli_fetch_array($queryCajas)) {
                      echo "<option value='{$rowCaja['id']}'>{$rowCaja['nombre']}</option>";
                    }
                    ?>
                  </select>
                </div>
                <div class="col-md-2">
                  Agrupar por
                  <select name="agrupar" class="form-control input-lg">
                    <option value="producto">Producto</option>
                    <option value="categoria">Categoría</option>
                  </select>
                  <input type="hidden" name="ID_principal" value="<?= $ID_principal ?>">
                  <input type="hidden" name="ID" value="<?= $ID ?>">
                </div>
                <div class="col-md-2">
                  <br>
                  <center><button type="submit" class="btn btn-block btn-success btn-sm">
                    <h4><strong>Generar</strong></h4>
                  </button></center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <br>

      <!-- REPORTE 3: Ventas por Usuario -->
      <div class="box">
        <div class="box-body">
          <div class="col-md-12">
            <label><i class="fa fa-user-tie"></i> Reporte Ventas por Usuario/Vendedor </label>
            <form action="POS_reporteVentasUsuario.php" method="POST" target="_blank">
              <div class="row">
                <div class="col-md-3">
                  Fecha Desde
                  <input type="date" class="form-control input-lg" name="desde" required value="<?= date('Y-m-01') ?>">
                </div>
                <div class="col-md-3">
                  Fecha Hasta
                  <input type="date" class="form-control input-lg" name="hasta" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                  Usuario
                  <select name="usuario_id" class="form-control select2" style="width: 100%;">
                    <option value="">Todos los Usuarios</option>
                    <?php
                    $queryUsuarios = mysqli_query($conn3, "SELECT ID, USUARIO FROM usuarios WHERE ID_principal = $ID_principal AND Activo = 1 ORDER BY USUARIO");
                    while ($rowUser = mysqli_fetch_array($queryUsuarios)) {
                      echo "<option value='{$rowUser['ID']}'>{$rowUser['USUARIO']}</option>";
                    }
                    ?>
                  </select>
                  <input type="hidden" name="ID_principal" value="<?= $ID_principal ?>">
                  <input type="hidden" name="ID" value="<?= $ID ?>">
                </div>
                <div class="col-md-3">
                  <br>
                  <center><button type="submit" class="btn btn-block btn-info btn-sm">
                    <h4><strong>Generar</strong></h4>
                  </button></center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <br>

      <!-- REPORTE 4: Métodos de Pago -->
      <div class="box">
        <div class="box-body">
          <div class="col-md-12">
            <label><i class="fa fa-credit-card"></i> Reporte Análisis de Métodos de Pago </label>
            <form action="POS_reporteMetodosPago.php" method="POST" target="_blank">
              <div class="row">
                <div class="col-md-3">
                  Fecha Desde
                  <input type="date" class="form-control input-lg" name="desde" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                  Fecha Hasta
                  <input type="date" class="form-control input-lg" name="hasta" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                  Caja/POS
                  <select name="caja_id" class="form-control select2" style="width: 100%;">
                    <option value="">Todas las Cajas</option>
                    <?php
                    $queryCajas = mysqli_query($conn3, "SELECT * FROM POS_Config WHERE ID_principal = $ID_principal AND Activo = 1 ORDER BY nombre");
                    while ($rowCaja = mysqli_fetch_array($queryCajas)) {
                      echo "<option value='{$rowCaja['id']}'>{$rowCaja['nombre']}</option>";
                    }
                    ?>
                  </select>
                  <input type="hidden" name="ID_principal" value="<?= $ID_principal ?>">
                  <input type="hidden" name="ID" value="<?= $ID ?>">
                </div>
                <div class="col-md-3">
                  <br>
                  <center><button type="submit" class="btn btn-block btn-warning btn-sm">
                    <h4><strong>Generar</strong></h4>
                  </button></center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <br>

      <!-- REPORTE 5: Aperturas y Cierres de Caja -->
      <div class="box">
        <div class="box-body">
          <div class="col-md-12">
            <label><i class="fa fa-lock-open"></i> Reporte Aperturas y Cierres de Caja </label>
            <form action="POS_reporteAperturas.php" method="POST" target="_blank">
              <div class="row">
                <div class="col-md-3">
                  Fecha Desde
                  <input type="date" class="form-control input-lg" name="desde" required value="<?= date('Y-m-d', strtotime('-30 days')) ?>">
                </div>
                <div class="col-md-3">
                  Fecha Hasta
                  <input type="date" class="form-control input-lg" name="hasta" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-3">
                  Caja/POS
                  <select name="caja_id" class="form-control select2" style="width: 100%;">
                    <option value="">Todas las Cajas</option>
                    <?php
                    $queryCajas = mysqli_query($conn3, "SELECT * FROM POS_Config WHERE ID_principal = $ID_principal AND Activo = 1 ORDER BY nombre");
                    while ($rowCaja = mysqli_fetch_array($queryCajas)) {
                      echo "<option value='{$rowCaja['id']}'>{$rowCaja['nombre']}</option>";
                    }
                    ?>
                  </select>
                  <input type="hidden" name="ID_principal" value="<?= $ID_principal ?>">
                  <input type="hidden" name="ID" value="<?= $ID ?>">
                </div>
                <div class="col-md-3">
                  <br>
                  <center><button type="submit" class="btn btn-block btn-danger btn-sm">
                    <h4><strong>Generar</strong></h4>
                  </button></center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <br>

      <!-- REPORTE 6: Top Productos -->
      <div class="box">
        <div class="box-body">
          <div class="col-md-12">
            <label><i class="fa fa-trophy"></i> Reporte Top Productos Más Vendidos </label>
            <form action="POS_reporteTopProductos.php" method="POST" target="_blank">
              <div class="row">
                <div class="col-md-3">
                  Fecha Desde
                  <input type="date" class="form-control input-lg" name="desde" required value="<?= date('Y-m-01') ?>">
                </div>
                <div class="col-md-3">
                  Fecha Hasta
                  <input type="date" class="form-control input-lg" name="hasta" required value="<?= date('Y-m-d') ?>">
                </div>
                <div class="col-md-2">
                  Top
                  <select name="top" class="form-control input-lg">
                    <option value="10">Top 10</option>
                    <option value="20">Top 20</option>
                    <option value="50">Top 50</option>
                    <option value="100">Top 100</option>
                  </select>
                </div>
                <div class="col-md-2">
                  Ordenar por
                  <select name="orden" class="form-control input-lg">
                    <option value="cantidad">Cantidad</option>
                    <option value="monto">Monto</option>
                  </select>
                  <input type="hidden" name="ID_principal" value="<?= $ID_principal ?>">
                  <input type="hidden" name="ID" value="<?= $ID ?>">
                </div>
                <div class="col-md-2">
                  <br>
                  <center><button type="submit" class="btn btn-block btn-default btn-sm">
                    <h4><strong>Generar</strong></h4>
                  </button></center>
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <div align="center">
        <h6>
          <font color="red"> ¿Necesitas un reporte nuevo? Solicítalo por <a href="<?php echo $Base; ?>/soporte" target="_blank"> <strong> <i class="fa fa fa-support"></i> soporte </strong></a> </font>
        </h6>
      </div>

    </div>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php
include '../footer.php';
?>
                        
                     

    <script src="<?= $Base ?>jquery-3.7.1.min.js"></script>
    <script src="<?= $Base ?>plugins/select2/select2.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Inicializar Select2
            $('.select2').select2({
                theme: 'bootstrap4',
                placeholder: 'Seleccione una opción',
                allowClear: true
            });

            // Validación de formularios
            $('form').on('submit', function(e) {
                const fechaDesde = $(this).find('input[name="fecha_desde"]').val();
                const fechaHasta = $(this).find('input[name="fecha_hasta"]').val();

                if (fechaDesde && fechaHasta && fechaDesde > fechaHasta) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de Fechas',
                        text: 'La fecha desde no puede ser mayor que la fecha hasta'
                    });
                    return false;
                }

                // Mostrar mensaje de carga
                Swal.fire({
                    title: 'Generando Reporte',
                    text: 'Por favor espere...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // Cerrar el loading después de 2 segundos
                setTimeout(() => {
                    Swal.close();
                }, 2000);
            });
        });
    </script>
</body>
</html>
