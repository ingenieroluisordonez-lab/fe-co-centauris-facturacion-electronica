<div id="modal-anulacion-comprobante" class="modal fade" role="dialog">
    <div class="modal-dialog modal-lg">

        <!-- Modal content-->
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title"> <i class="fas fa-address-card"></i> Anular Comprobante - <b id="correlativo-fe-anular"></b></h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>
            <div class="modal-body">
                <form id="form-anular-fe" class="row">
                    <div class="col-md-12">
                        <label for="Identificacion"> Motivo de anulacion<strong>*</strong></label>
                        <textarea class="form-control" name="motivo" id="motivo"></textarea>
                    </div>
                    
                    <hr>

                    <div class="col-md-12 mt-2">
                        <button type="submit" class="btn btn-info" style="width: 100%;"><i class="fas fa-share"></i> Emitir Anulacion </button>
                    </div>

                    <strong class="text-danger"> <i class="fas fa-exclamation"></i> Al emitir la anulacion se efectuaran los cambios tambien en el registro de Ponkis</strong>

                    <input type="hidden" class="form-control" name="soperacioninv_id_encrypt" value="" required>
                    <input type="hidden" class="form-control" name="type" value="anular">
                    
                </form>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"> <i class="fas fa-xmark"></i> Cerrar</button>
            </div>
        </div>

    </div>
</div>

<script>
    function anulacion_factura(soperacioninv_id_encrypt, correlativo_fe) {
        $("#form-anular-fe input[name=soperacioninv_id_encrypt]").val(soperacioninv_id_encrypt);
        $("#modal-anulacion-comprobante #correlativo-fe-anular").html(correlativo_fe);
        $("#modal-anulacion-comprobante #motivo").val("");
        $("#modal-anulacion-comprobante").modal('show');
    }

    async function emitir_anulacion_factura() {

        const confirmacion = await Swal.fire({
            title: '¿Estás seguro de anular esta factura?',
            text: "Ten en cuenta que esta accion no se puede deshacer, se anularan todos los abonos, metodos de pago y se devolveran las unidades a los depositos correspondientes. Por favor, indica el motivo de anulación.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Si, anular factura',
            cancelButtonText: 'Cancelar',
        })

        if (!confirmacion.isConfirmed) {
            return;
        }

        $("#form-anular-fe button[type=submit]").prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Procesando...');

        const form      = document.getElementById('form-anular-fe');
        const formData  = new FormData(form);

        $.ajax({
            url: "<?=$Base?>FEPE_NUBEFACT_EmitirAnulacion",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function(res) {
                $("#form-anular-fe button[type=submit]").prop("disabled", false).html('<i class="fas fa-share"></i> Emitir Anulacion');

                const response              = JSON.parse(res);
                const { error, msg, data }  = response;

                Swal.fire({
                    icon: error ? 'error' : 'success',
                    title: msg,
                    toast: true,
                    position: 'top-end',
                    timer: 3000,
                    timerProgressBar: true,
                    showConfirmButton: false,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer)
                        toast.addEventListener('mouseleave', Swal.resumeTimer)
                    }
                });

                if (error) {
                    console.error({ error });
                    return;
                }

                setTimeout(() => {
                    location.reload();
                }, 1500);

            },
        })
    }


    document.addEventListener('DOMContentLoaded', function() {
        $("#form-anular-fe").submit( function(e) {
            e.preventDefault();
            emitir_anulacion_factura();
        })
    })

</script>
