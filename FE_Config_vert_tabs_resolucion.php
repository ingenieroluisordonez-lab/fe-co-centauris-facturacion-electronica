<?php
$resoluciones = [
    ['title' => 'Facturación electrónica', 'index' => 0, 'visible' => [
        'resolution_number',
        'prefix',
        'prefix_nc',
        'prefix_nd',
        'no_factura',
        'no_nc',
        'no_nd',
        'test_id',
    ]],
    ['title' => 'RIAS', 'index' => 1, 'visible' => [
        'resolution_number',
        'prefix',
        'no_factura',
    ]],
];
?>
<?php foreach ($resoluciones as $resolucion) { ?>
    <div class="card card-info">
        <div class="card-header">
            <div class="float-left">
                <h4><?= $resolucion['title'] ?></h4>
            </div>
        </div>
        <div class="card-body">
            <div class="row m-0 p-0">
                <div class="col-md-12 <?= (!in_array('resolution_number', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">Resolución</label>
                        <input type="text" class="form-control" name="datos[resolution_number][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['resolution_number'])[$resolucion['index']] ?>" autocomplete="new-password">
                    </div>
                </div>

                <div class="col-md-4 <?= (!in_array('prefix', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">Prefijo Factura</label>
                        <input type="text" class="form-control" name="datos[prefix][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['prefix'])[$resolucion['index']] ?>" autocomplete="new-password">
                    </div>
                </div>
                <div class="col-md-4 <?= (!in_array('prefix_nc', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">Prefijo NC</label>
                        <input type="text" class="form-control" name="datos[prefix_nc][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['prefix_nc'])[$resolucion['index']] ?>" autocomplete="new-password">
                    </div>
                </div>
                <div class="col-md-4 <?= (!in_array('prefix_nd', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">Prefijo ND</label>
                        <input type="text" class="form-control" name="datos[prefix_nd][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['prefix_nd'])[$resolucion['index']] ?>" autocomplete="new-password">
                    </div>
                </div>

                <div class="col-md-4 <?= (!in_array('no_factura', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">No. Factura</label>
                        <input type="number" class="form-control" name="datos[no_factura][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['no_factura'])[$resolucion['index']] ?>" autocomplete="new-password">
                        <small>Ultima factura de venta</small>
                    </div>
                </div>
                <div class="col-md-4 <?= (!in_array('no_nc', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">No. Nota Crédito</label>
                        <input type="number" class="form-control" name="datos[no_nc][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['no_nc'])[$resolucion['index']] ?>" autocomplete="new-password">
                        <small>Ultima NC</small>
                    </div>
                </div>
                <div class="col-md-4 <?= (!in_array('no_nd', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">No. Nota Débito</label>
                        <input type="number" class="form-control" name="datos[no_nd][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['no_nd'])[$resolucion['index']] ?>" autocomplete="new-password">
                        <small>Ultima ND</small>
                    </div>
                </div>
                <div class="col-md-12 <?= (!in_array('test_id', $resolucion['visible']) ? 'd-none' : '')?>">
                    <div class="form-group">
                        <label for="">ID Set de pruebas</label>
                        <input type="text" class="form-control" name="datos[test_id][<?= $resolucion['index'] ?>]" value="<?= explode('|/|', $rowConfig['test_id'])[$resolucion['index']] ?>" autocomplete="new-password">
                        <small>para producción dejar en blanco</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php } ?>