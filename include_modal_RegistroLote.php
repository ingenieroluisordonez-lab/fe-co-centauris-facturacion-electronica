<div class="modal" tabindex="-1" role="dialog" id="modalLotes">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Agregar Nuevo Lote</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="bodyExistencias">
                <form action="" id="loteNuevo">


                    <div class="row">
                        <div class="col-md-6">
                            <label for="">Bodega</label>
                            <select class="form-control form-control-sm" name="dep" id="deposito" <?= $DesabilitarDep; ?> style="width: auto;" readonly>
                                <?php
                                $queryListDP = mysqli_query($conn3, "SELECT * from dep WHERE activo = 1 AND ID_principal = '$ID_principal' ORDER BY id ASC");
                                if ($queryListDP) {
                                    while ($rowMotorizadoDP = mysqli_fetch_array($queryListDP)) {
                                        $idDP = $rowMotorizadoDP['id'];
                                        $descripcionDP = $rowMotorizadoDP['descripcion'];
                                        if ($Deposito_id != "" and $Deposito_id == $idDP) {
                                            echo '<option value="' . $idDP . '" selected>' . $descripcionDP . '</option>';
                                        } else {
                                            echo '<option value="' . $idDP . '">' . $descripcionDP . '</option>';
                                        }
                                    }
                                }
                                ?>
                            </select>

                        </div>
                        <div class="col-md-6">
                            <label for="">Lote</label>
                            <input type="text" name="lote" class="form-control" required>
                        </div>

                        <div class="col-md-6">
                            <label for="">Existencia</label>
                            <input type="number" step="1" name="existencia" class="form-control" value="1" required>
                        </div>
                        <div class="col-md-6">
                            <label for="">Fecha Expedición</label>
                            <input type="date" name="fechaExpedicion" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="">Fecha Vencimiento</label>
                            <input type="date" name="fechaVencimiento" class="form-control" required>
                        </div>
                    </div>
                    <input type="hidden" name="idSinvetrios" id="idSinvetrios" value="">
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary">GUARDAR</button>
                <button type="button" class="btn btn-danger" data-dismiss="modal">CERRAR</button>
            </div>
        </div>
    </div>
</div>

<script>
    function cargarModal(id) {

    let inputProducto = document.getElementById('idSinvetrios');
    inputProducto.value  = '';
    inputProducto.value = id;
       $('#modalLotes').modal('show');

    }

    function agregarLoteModal(id) {
        let formulario = document.getElementById('loteNuevo');
        let data = new FormData(formulario);
        data.append('id', id);
        fetch('<?= $Base ?>/ajax_modal_cargarLotes.php', {
                method: 'POST',
                body: data
            })
            .then(res => res.json())
            .then(data => {
                console.log(data);
            });

    }
</script>