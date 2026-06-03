<div class="row m-0 p-0">
    <div class="col-md-12">
        <div class="form-group">
            <label for="">Encabezado</label>
            <textarea name="datos[head_note]" class="form-control" id=""><?= $rowConfig['head_note'] ?></textarea>
            <small>TEXTO LIBRE QUE DEBE POSICIONARSE EN EL ENCABEZADO DE PAGINA DE LA REPRESENTACIÓN GRÁFICA DE LA FACTURA ELECTRÓNICA</small>
        </div>
    </div>
    <div class="col-md-12">
        <div class="form-group">
            <label for="">Pie</label>
            <textarea name="datos[foot_note]" class="form-control" id=""><?= $rowConfig['foot_note'] ?></textarea>
            <small>TEXTO LIBRE QUE DEBE POSICIONARSE EN EL PIE DE PAGINA DE LA REPRESENTACIÓN GRÁFICA DE LA FACTURA ELECTRÓNICA</small>
        </div>
    </div>
</div>