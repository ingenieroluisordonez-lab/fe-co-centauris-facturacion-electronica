<?php
include '../header.php';
include '../menu.php';

// consultar registros de la tabla temporal
$queryTemp = "SELECT soi.* from sOperacionInv soi 
    left join fe_registroelectronico fe on soi.idOperacion = fe.idOperacon 
    left join colaRegistroElectronico cre on soi.idOperacion = cre.idOperacion
WHERE 1=1
    and soi.ID_principal = '{$_SESSION['ID_principal']}'
    and soi.tipo = '1'
    and soi.esBoleta = '0'
    and (fe.status_code = '0' or fe.status_code is null)
    and cre.idOperacion is null
    and soi.activo = '1'
";
$resultTemp = mysqli_query($conn3, $queryTemp);
$rowTemp = [];
if ($resultTemp) {
    while ($row = mysqli_fetch_assoc($resultTemp)) {
        $rowTemp[] = $row;
    }
}

?>
<div class="content-wrapper p-3">
    <section class="content">
        <div class="col-xs-12">
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-info">
                        <div class="card-header">
                            <div class="float-left">
                                <h3 class="card-title">Facturas pendientes por enviar</h3>
                            </div>
                        </div>
                        <form action="FE_pendientesEnviarProcesar" method="POST">
                            <div class="card-body table-responsive">
                                <button type="button" class="btn btn-outline-info rounded-pill mb-2 btn-sm" onclick="seleccionarTodo()">
                                    <i class="fas fa-check"></i>
                                    Seleccionar todo
                                </button>
                                <table class="table table-striped" id="tablaVentas" style="width:100%;">
                                    <?php
                                    // Definir las columnas con un identificador (data-key)
                                    $columnasTabla = [
                                        '',
                                        'Numero',
                                        'Cliente',
                                        'Fecha Factura',
                                        'Fecha Vencimiento',
                                        'Total',
                                        'Cant. Producto',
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
                                        <?php foreach ($rowTemp as $registro) : ?>
                                            <tr>
                                                <td>
                                                    <div class="row center text-center">
                                                        <div class="icheck-primary center text-center">
                                                            <input type="checkbox" data-class="data" name="idOperacion[]" id="sDetalleOper<?= $registro['idOperacion'] ?>" value="<?= $registro['idOperacion'] ?>">
                                                            <label for="sDetalleOper<?= $registro['idOperacion'] ?>"></label>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td><?= $registro['prefijo'] ?> <?= $registro['numeroDoc'] ?></td>
                                                <td><?= funcionMaster($registro['idCliente'], 'cliente_id', 'nombre_cliente', 'cliente') ?></td>
                                                <td><?= $registro['fechaOperacion'] ?></td>
                                                <td><?= $registro['fechaVencimiento'] ?></td>
                                                <td><?= number_format($registro['totalNeto'], 2) ?></td>
                                                <td><?= $registro['cantidadProduc'] ?></td>
                                            </tr>
                                        <?php endforeach ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                <input type="hidden" name="idUsuario" value="<?= $_SESSION['ID'] ?>">
                                <input type="hidden" name="ID_principal" value="<?= $_SESSION['ID_principal'] ?>">
                                <input type="hidden" name="accion" value="procesar">
                                <div class="row">
                                    <div class="col-md-6 pt-4">
                                        <button class="btn btn-primary mt-2" type="submit">
                                            <i class="fas fa-paper-plane"></i>
                                            Enviar facturas seleccionadas
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
include '../footer.php';
?>

<script>
    // pasar la tabla a datatable
    $(document).ready(function() {
        $('#tablaVentas').DataTable({
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.12.1/i18n/es-ES.json'
            },
            order: [
                [3, 'asc']
            ]
        });
    });
</script>
<script>
    function seleccionarTodo() {
        const tablaFacturas = $('#tablaVentas').DataTable();
        for (let i = 0; i < tablaFacturas.page.info().pages; i++) {
            tablaFacturas.page(i).draw('page');
            const checkboxes = document.querySelectorAll('#tablaVentas input[type="checkbox"]');
            checkboxes.forEach(checkbox => {
                if (checkbox.checked === false) {
                    checkbox.checked = true;
                } else {
                    checkbox.checked = false;
                }
                // checkbox.checked = !checkbox.checked;
            });
        }
        tablaFacturas.page(tablaFacturas.page.info().page).draw('page');
        setTimeout(() => {
            calcularTotales();
        }, 200);
    }
</script>