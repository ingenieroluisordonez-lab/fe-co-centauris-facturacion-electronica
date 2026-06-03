<?php
include '../header.php';
include '../menu.php';

$idOperacion = $_GET['idOperacion'];

// query a la factura
$queryFactura = "SELECT * from sOperacionInv
where 1=1
and idOperacion = '{$idOperacion}'
";

$resultFactura = mysqli_query($conn3, $queryFactura);
$rowFactura = null;
if ($resultFactura) {
  $rowFactura = mysqli_fetch_assoc($resultFactura);
}

$add_column_nc = "ALTER TABLE sDetalleOper ADD COLUMN IF NOT EXISTS fe_co_centauris_nc int(1) DEFAULT 0";
mysqli_query($conn3, $add_column_nc);

// query a detalle de factura
$queryDetalle = "SELECT * from sDetalleOper
where 1=1
and idOperacion = '{$idOperacion}'
";
$resultDetalle = mysqli_query($conn3, $queryDetalle);
$rowDetalle = [];
if ($resultDetalle) {
  while ($row = mysqli_fetch_assoc($resultDetalle)) {
    $rowDetalle[] = $row;
  }
}
// total para nota credito
$total = 0;
foreach ($rowDetalle as $detalle) {
  if ($detalle['fe_co_centauris_nc'] == 1) {
    $total += $detalle['subTotal'];
  }
}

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

<div class="content-wrapper p-3">
  <!-- Main content -->
  <section class="content">
    <div class="">
      <div class="col-md-12">

        <div class="row">
          <div class="col-md-12">
            <div class="card card-info">
              <div class="card-header">
                <div class="float-left">
                  <h4>Generar Nota Crédito a <strong><?= $rowFactura['prefijo'] ?> <?= $rowFactura['numeroDoc'] ?></strong></h4>
                </div>
              </div>
              <div class="card-body">
                <table class="table table-striped" id="">
                  <?php
                  // Definir las columnas con un identificador (data-key)
                  $columnasTabla = [
                    'Descripción del producto',
                    'Cantidad',
                    'Precio',
                    'Total',
                    '',
                  ];
                  ?>
                  <thead>
                    <tr>
                      <?php foreach ($columnasTabla as $columna) : ?>
                        <th><?= $columna ?></th>
                      <?php endforeach ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($rowDetalle as $row) { ?>
                      <tr>
                        <td><?= $row['descripcion'] ?></td>
                        <td><?= $row['cantidad'] ?></td>
                        <td><?= number_format($row['base'], 2) ?></td>
                        <td><?= number_format($row['subTotal'], 2) ?></td>
                        <td>
                          <div class="icheck-primary center text-center">
                            <input type="checkbox" data-class="data" id="sDetalleOper<?= $row['id'] ?>" value="<?= $row['id'] ?>" onclick="automaticUpdate('<?= ($row['fe_co_centauris_nc'] == 0 ? 1 : 0) ?>', 'fe_co_centauris_nc', 'sDetalleOper', '<?= $row['id'] ?>', '')" <?= ($row['fe_co_centauris_nc'] == 0 ? '' : 'checked') ?>>
                            <label for="sDetalleOper<?= $row['id'] ?>"></label>
                          </div>
                        </td>
                      </tr>
                    <?php } ?>
                    <tr>
                      <td colspan="4" class="text-right"><strong>Total:</strong></td>
                      <td><strong><?= number_format($total, 2) ?></strong></td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="card-footer">
                <form action="<?=$Base?>FECO_CENTAURIS_EmitirNC" method="POST">

                  <input type="hidden" name="numero_control" value="<?= $rowFactura['numeroDoc'] ?>">
                  <input type="hidden" name="operacion" value="<?= $rowFactura['idOperacion'] ?>">
                  <input type="hidden" name="montoPagado" value="0">
                  <input type="hidden" name="idUsuario" value="<?= $_SESSION['ID'] ?>">
                  <input type="hidden" name="idCliente" value="<?= $rowFactura['idCliente'] ?>">
                  <input type="hidden" name="idEmpresa" value="<?= $rowFactura['idEmpresa'] ?>">
                  <input type="hidden" name="ID_Empresa" value="<?= $rowFactura['ID_Empresa'] ?>">
                  <input type="hidden" name="fe_co_centauris_consecutivo_id" id="fe_co_centauris_consecutivo_id" value="<?= intval($row_consecutivo_facturacion['consecutivo_id']) ?>">


                  <div class="row">
                    <div class="col-md-6">
                      <label for="">Observaciones</label>
                      <textarea class="form-control" name="nota" id="nota" rows="5"></textarea>
                    </div>
                    <div class="col-md-6">
                      <label> Concepto </label>
                      <select id="concepto" name="concepto" class="form-control select2" style="width: 100%;" required="required">
                        <option value='6'>Otros</option>
                        <option value='1'>Devolución de parte de los bienes; no aceptación de partes del servicio</option>
                        <option value='2'>Anulación de factura electrónica</option>
                        <option value='3'>Rebaja total aplicada</option>
                        <option value='4'>Descuento total aplicado</option>
                        <option value='5'>Rescisión: nulidad por falta de requisitos</option>
                      </select>
                    </div>
                    <div class="col-md-12 mt-2">
                      <button class="btn btn-info" type="submit">
                        <i class="fas fa-save"></i>
                        Generar Nota Crédito 
                      </button>
                    </div>
                  </div>

                </form>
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