<?php
if ($_POST["type"] == 'actualizar') {
    require_once __DIR__ . "/../funciones/conn3.php"; 

    try {
        $usuario_id     = $_POST["usuario_id"];
        $consecutivo_id = $_POST["consecutivo_id"];
    
        $tabla_consecutivo_x_usuario = "fe_co_centauris_consecutivos_x_usuarios";
        $create_table = "CREATE TABLE IF NOT EXISTS {$tabla_consecutivo_x_usuario} (
            id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
            consecutivo_id INT(11) NOT NULL,
            usuario_id INT(11) NOT NULL,
            activo INT(1) NOT NULL DEFAULT 1
        )";
    
        $result = mysqli_query($conn3, $create_table);
    
        $query_search_user  = "SELECT * FROM {$tabla_consecutivo_x_usuario} WHERE activo = '1' AND usuario_id = {$usuario_id}";
        $result_search_user = mysqli_query($conn3, $query_search_user);
        if (mysqli_num_rows($result_search_user) > 0) {
            $update = "UPDATE {$tabla_consecutivo_x_usuario} SET consecutivo_id='$consecutivo_id' WHERE usuario_id = {$usuario_id} AND activo = '1'";
            $result = mysqli_query($conn3, $update);

            $response = [
                "msg" => "Actualizado correctamente",
            ];
            echo json_encode($response); exit();
        }
        
        $insert = "INSERT INTO {$tabla_consecutivo_x_usuario} SET consecutivo_id='$consecutivo_id', usuario_id = {$usuario_id}";
        $result = mysqli_query($conn3, $insert);

        $response = [
            "msg" => "Actualizado correctamente",
        ];
        echo json_encode($response); exit();



    } catch (\Throwable $th) {
        $response = [
            "error" => $th->getMessage() . " On line => " . $th->getLine(),
            "data" => null,
            "msg" => "Ocurrio un error",
        ];
        echo json_encode($response); exit();
    }
}

include '../header.php';
include '../menu.php';
$ID     = $_SESSION['ID'];
$tabla  = "registroConsecutivos";
$page   = 'FECO_CENTAURIS_ConsecutivoxUsuario';
// cargar datos
if ($_GET['FAID']) {
    $FAID = base64_decode($_GET['FAID']);
    $queryConfig = "SELECT * from $tabla where id = $FAID limit 1";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowConfig = mysqli_fetch_array($resultConfig);
}




?>

<div class="content-wrapper p-3">
    <!-- Main content -->
    <section class="content">
        <div class="">
            <div class="col-xs-12">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-info">
                            <div class="card-header">
                                <div class="float-left">
                                    <h4>Consecutivo por usuarios</strong></h4>
                                </div>
                            </div>
                            <div class="card-body">
                                <table class="table table-striped" id="tabla-users">
                                    <?php
                                    $columnasTabla = [
                                        'Usuario',
                                        'Nombre',
                                        'Especialidad',
                                        '',
                                    ];
                                    ?>
                                    <thead>
                                        <tr>
                                            <?php for ($i = 0; $i < count($columnasTabla); $i++) : ?>
                                                <th><?= $columnasTabla[$i] ?></th>
                                            <?php endfor ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $rows_consecutivos   = [];
                                        $query_consecutivos  = "SELECT * FROM fe_co_centauris_consecutivos WHERE ID_principal = '{$_SESSION['ID_principal']}' AND activo = 1";
                                        $result_consecutivos = mysqli_query($conn3, $query_consecutivos);
                                        if ($result_consecutivos) {
                                            $rows_consecutivos   = mysqli_fetch_all($result_consecutivos, MYSQLI_ASSOC);
                                        }

                                        $query_usuarios = "SELECT * FROM usuarios WHERE ACTIVO = 1 AND ID_principal = '{$_SESSION['ID_principal']}'";
                                        $result_usuarios = mysqli_query($conn3, $query_usuarios);
                                        if ($result_usuarios) {
                                            foreach ($result_usuarios as $row_usuarios) { 
                                                
                                                ?>
                                                <tr>
                                                    <td><?= $row_usuarios["USUARIO"] ?></td>
                                                    <td><?= $row_usuarios["NOMBRE_USUARIO"] ?></td>
                                                    <td><?= $row_usuarios["especialidad"] ?></td>
                                                    <td>
                                                        <select style="width:100%" class="form-control select2" onchange="modificar_consecutivo(<?= $row_usuarios['ID'] ?>, this.value)">
                                                            <option value="0">Ninguna</option>
                                                            <?php
                                                            foreach ($rows_consecutivos as $consecutivo) { 
                                                                $selected = funcionMaster($row_usuarios['ID'],'activo = 1 AND consecutivo_id = ' . $consecutivo["id"] . ' AND  usuario_id','count(id)','fe_co_centauris_consecutivos_x_usuarios');
                                                                ?>
                                                                <option value="<?= $consecutivo["id"] ?>" <?= ($selected > 0 ? 'selected' : '') ?> ><?= $consecutivo["resolution_number"] ?></option>
                                                            <?php 
                                                            }
                                                            ?>
                                                        </select>
                                                        
                                                    </td>
                                                </tr>
                                            <?php 
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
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

<script>
    function modificar_consecutivo(usuario_id, consecutivo_id) {
        $.ajax({
            url: 'FECO_CENTAURIS_ConsecutivoxUsuario',
            type: 'POST',
            data: {
                usuario_id,
                consecutivo_id,
                type: 'actualizar'
            },
            success: function(res) {
                const response              = JSON.parse(res);
                const { error, data, msg }  = response;

                Swal.fire({
                    title: msg,
                    icon: error ? 'error' : 'success',
                    showConfirmButton: false,
                    timer: 1500,
                    toast: true,
                    position: 'top-end'
                });

                if (error) {
                    console.error( { error } );
                }
            }
        }); 
    }

    $("#tabla-users").DataTable({
        "responsive": true,
        "autoWidth": false,
    });
</script>