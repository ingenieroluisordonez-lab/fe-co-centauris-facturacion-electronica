<?php
// municipality
$query_municipality = "SELECT * FROM fe_co_centauris_municipalities";
$result_municipality = mysqli_query($conn3, $query_municipality);
$municipalities = [];
while ($row = mysqli_fetch_assoc($result_municipality)) {
    // utf8
    $row['name'] = utf8_encode($row['name']);
    $municipalities[] = $row;
}

// type_document_identifications
$query_type_document_identifications = "SELECT * FROM fe_co_centauris_type_document_identifications";
$result_type_document_identifications = mysqli_query($conn3, $query_type_document_identifications);
$type_document_identifications = [];
while ($row = mysqli_fetch_assoc($result_type_document_identifications)) {
    // utf8
    $row['name'] = utf8_encode($row['name']);
    $type_document_identifications[] = $row;
}

// type_liability
$query_type_liability = "SELECT * FROM fe_co_centauris_type_liabilities";
$result_type_liability = mysqli_query($conn3, $query_type_liability);
$type_liability = [];
while ($row = mysqli_fetch_assoc($result_type_liability)) {
    // utf8
    $row['name'] = utf8_encode($row['name']);
    $type_liability[] = $row;
}

?>

<div id="modalDatosFE" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> <i class="fas fa-address-card"></i> Datos de facturacion - <b id="estado-datos-fe">[ Confirmar datos de facturacion ]</b></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form-datos-fe" class="row">
                    <div class="col-md-10">
                        <div class="form-group">
                            <label for="identification_number">Número de Identificación</label>
                            <input type="text" class="form-control" name="identification_number" value="<?= ($rowConfig != null ? $rowConfig['identification_number'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="dv">DV</label>
                            <input type="text" class="form-control" name="dv" value="<?= ($rowConfig != null ? $rowConfig['dv'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="name">Nombre</label>
                            <input type="text" class="form-control" name="name" value="<?= ($rowConfig != null ? $rowConfig['name'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="phone">Teléfono</label>
                            <input type="text" class="form-control" name="phone" value="<?= ($rowConfig != null ? $rowConfig['phone'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="address">Dirección</label>
                            <input type="text" class="form-control" name="address" value="<?= ($rowConfig != null ? $rowConfig['address'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="email">Correo Electrónico</label>
                            <input type="text" class="form-control" name="email" value="<?= ($rowConfig != null ? $rowConfig['email'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="merchant_registration">Registro Mercantil</label>
                            <input type="text" class="form-control" name="merchant_registration" value="<?= ($rowConfig != null ? $rowConfig['merchant_registration'] : '') ?>" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="type_document_identification_id">Tipo de Identificación</label>
                            <select class="form-control" name="type_document_identification_id" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($type_document_identifications as $type_document_identification) { ?>
                                    <option value="<?= $type_document_identification['id'] ?>" <?= ($rowConfig != null && $rowConfig['type_document_identification_id'] == $type_document_identification['id'] ? 'selected' : '') ?>><?= $type_document_identification['name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="type_organization_id">Tipo de Organización</label>
                            <select class="form-control" name="type_organization_id" required>
                                <option value="">Seleccione...</option>
                                <option value="1" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 1 ? 'selected' : '') ?>>Persona Jurídica y asimiladas</option>
                                <option value="2" <?= ($rowConfig != null && $rowConfig['type_organization_id'] == 2 ? 'selected' : '') ?>>Persona Natural y asimiladas</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="type_liability_id">Responsabilidad</label>
                            <select class="form-control" name="type_liability_id" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($type_liability as $type) { ?>
                                    <option value="<?= $type['id'] ?>" <?= ($rowConfig != null && $rowConfig['type_liability_id'] == $type['id'] ? 'selected' : '') ?>><?= $type['name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="municipality_id">Municipio</label>
                            <select class="form-control" name="municipality_id" required>
                                <option value="">Seleccione...</option>
                                <?php foreach ($municipalities as $muni) { ?>
                                    <option value="<?= $muni['id'] ?>" <?= ($rowConfig != null && $rowConfig['municipality_id'] == $muni['id'] ? 'selected' : '') ?>><?= $muni['name'] ?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="type_regime_id">Régimen</label>
                            <select class="form-control" name="type_regime_id" required>
                                <option value="">Seleccione...</option>
                                <option value="1" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 1 ? 'selected' : '') ?>>Responsable de IVA</option>
                                <option value="2" <?= ($rowConfig != null && $rowConfig['type_regime_id'] == 2 ? 'selected' : '') ?>>No Responsable de IVA</option>
                            </select>
                        </div>
                    </div>

                    <hr>
                    <input type="hidden" class="form-control" name="tipo_cliente" value="0">
                    <input type="hidden" class="form-control" name="cliente_id" value="0">
                    <input type="hidden" class="form-control" name="id" value="0">
                    <input type="hidden" class="form-control" name="usuario_id" value="<?= $_SESSION["ID"] ?>">
                    <input type="hidden" class="form-control" name="ID_principal" value="<?= $_SESSION["ID_principal"] ?>">
                    <input type="hidden" class="form-control" name="type" value="guardar">

                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"> <i class="fas fa-xmark"></i> Cerrar</button>
                <button type="button" class="btn btn-info" onclick="guardarDatosFe()"><i class="fas fa-bookmark"></i> Guardar</button>
            </div>
        </div>

    </div>
</div>

<script>
    function modalDatoFE(client_encrypt, column_search = 'id', tipo_cliente) {
        $.ajax({
            type: "POST",
            url: "<?= $Base ?>fe_co_centauris/ajax_cliente.php",
            data: {
                type: 'obtener_id',
                tipo_cliente,
                id_encrypted: client_encrypt,
                column_search
            },
            success: function(res) {
                console.log({
                    res
                });

                $("#modalDatosFE input[name='tipo_cliente']").val(tipo_cliente);

                const response              = JSON.parse(res);
                const { data, msg, error }  = response;

                if (error) {
                    console.error( { error });
                    Swal.fire({
                        toast: true,
                        icon: 'error',
                        title: 'Error',
                        text: msg,
                        showConfirmButton: false,
                        timer: 3000,
                        timerProgressBar: true,
                        position: 'top-end',
                        didOpen: (toast) => {
                            toast.addEventListener('mouseenter', Swal.stopTimer)
                            toast.addEventListener('mouseleave', Swal.resumeTimer)
                        }
                    });

                    return;
                }

                mostrarDatos(data);
                $("#modalDatosFE").modal('show');
            }
        })
    }



    function mostrarDatos(data) {

        // data.Phone = data.Phone.replace(/\D+/g, "");

        console.log( { data } );
        
        $("#form-datos-fe input, #form-datos-fe select").each(function() {
            let type = $(this).attr('type');
            let name = $(this).attr('name');
            let value = data[name];
            if (type != 'hidden' && value != '' && value != null && name != 'tipo_cliente') {
                $(this).val(value).change();
            }
        })

        $("#form-datos-fe input[name=cliente_id]").val(data.cliente_id);
        $("#form-datos-fe input[name=id]").val(data.id);

        if (data.id > 0) {
            $("#estado-datos-fe").html(`[ Actualizar datos de facturacion ]`);
        } else {
            $("#estado-datos-fe").html(`[ Confirmar datos de facturacion ]`);
        }

    }

    function guardarDatosFe() {
        const formId = 'form-datos-fe';
        const form = document.getElementById(formId);
        const formData = new FormData(form);

        $.ajax({
            type: "POST",
            url: "<?= $Base ?>fe_co_centauris/ajax_cliente.php",
            data: formData,
            processData: false, // ¡Importante!
            contentType: false, // ¡Importante!
            success: function(res) {
                const response = JSON.parse(res);
                const {
                    data,
                    msg,
                    error
                } = response;

                Swal.fire({
                    toast: true,
                    icon: error ? 'error' : 'success',
                    title: msg,
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    position: 'top-end',
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                if (error) {
                    console.error({
                        error
                    });
                    return;
                }

                resetForm();
                $("#modalDatosFE").modal('hide');
            }
        })
    }

    function resetForm() {
        $("#form-datos-fe input, #form-datos-fe select").each(function() {
            let type = $(this).attr('type');
            let name = $(this).attr('name');
            if (type != 'hidden' && name != 'cliente_id') {
                $(this).val('');
            }
        })
    }


    $("#form-datos-fe").submit(function(e) {
        e.preventDefault();
        guardarDatosFe();
    })
</script>