<?php
include '../header.php';
include '../menu.php';

$ID = $_SESSION['ID'];
$tabla = "fe_sucursales";
$page = 'FE_sucursal';
// cargar datos
if ($_GET['FAID']) {
    $FAID = base64_decode($_GET['FAID']);
    $queryConfig = "SELECT * from $tabla where id = '{$FAID}' limit 1";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowConfig = mysqli_fetch_array($resultConfig);
}

if ($_SESSION['empresa']) {
    $idEmpresa = ($_GET['e'] ? base64_decode($_GET['e']) : $_SESSION['empresa']);
    $queryEmpresa = "SELECT * from nominaEmpresas where id = $idEmpresa limit 1";
    $resultEmpresa = mysqli_query($conn3, $queryEmpresa);
    $rowEmpresa = mysqli_fetch_array($resultEmpresa);
}
if (!$_SESSION['empresa']) {
    echo "<script>location.href = './nominaSeleccionarEmpresa?p=" . base64_encode($page) . "&n=" . base64_encode('Información DIAN') . "'</script>";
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
                                <h3 class="card-title">Información DSNUBE - DIAN - <?= funcionMaster($_SESSION['empresa'], 'id', 'nombre', 'nominaEmpresas') ?> <strong>Empresa: [<?= $_SESSION['empresa'] ?>]</strong> </h3>
                            </div>
                        </div>
                        <form id="dsnubeForm">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-12">
                                        <h3>Credenciales</h3>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Usuario</label>                                            
                                            <div class="input-group mb-3">
                                                <input type="text" name="datos[username]" class="form-control" placeholder="Usuario DSNUBE" required value="<?= $rowConfig['username'] ?>" readonly>    
                                                <div class="input-group-append" onclick="mostrarUsername();">
                                                    <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Contraseña</label>
                                            <div class="input-group mb-3">
                                            <input type="text" name="datos[password]" class="form-control" placeholder="Contraseña DSNUBE" required value="<?= $rowConfig['password'] ?>" readonly>
                                                <div class="input-group-append" onclick="mostrarPassword();">
                                                    <span class="input-group-text"><i class="fas fa-eye"></i></span>
                                                </div>
                                            </div>
                                            
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <h3>Prefijos</h3>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Factura Electrónica</label>
                                            <input type="text" name="datos[prefijo]" class="form-control" placeholder="" required value="<?= $rowConfig['prefijo'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Nota Crédito</label>
                                            <input type="text" name="datos[prefijoNC]" class="form-control" placeholder="" required value="<?= $rowConfig['prefijoNC'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Nota Débito</label>
                                            <input type="text" name="datos[prefijoND]" class="form-control" placeholder="" required value="<?= $rowConfig['prefijoND'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Documento Soporte</label>
                                            <input type="text" name="datos[prefijoDS]" class="form-control" placeholder="" required value="<?= $rowConfig['prefijoDS'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Nota Crédito Documento Soporte</label>
                                            <input type="text" name="datos[prefijoNCDS]" class="form-control" placeholder="" required value="<?= $rowConfig['prefijoNCDS'] ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <h3>Información adicional</h3>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>Resolución</label>
                                            <input type="text" name="datos[resolucion]" class="form-control" placeholder="" required value="<?= $rowConfig['resolucion'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Numeración desde</label>
                                            <input type="text" name="datos[numero_desde]" class="form-control" placeholder="" required value="<?= $rowConfig['numero_desde'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Numeración hasta</label>
                                            <input type="text" name="datos[numero_hasta]" class="form-control" placeholder="" required value="<?= $rowConfig['numero_hasta'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Vigencia desde</label>
                                            <input type="date" name="datos[fecha_desde]" class="form-control" placeholder=""  value="<?= $rowConfig['fecha_desde'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>Vigencia hasta</label>
                                            <input type="date" name="datos[fecha_hasta]" class="form-control" placeholder=""  value="<?= $rowConfig['fecha_hasta'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>informacion</label>
                                            <input type="text" name="datos[informacion]" class="form-control" placeholder="" required value="<?= $rowConfig['informacion'] ?>">
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                <div class="col-md-12">
                                        <h3>Numeración de la Empresa</h3>                                   
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Numeración Facturas de Venta</label>
                                            <input type="text" name="datos[numeroFE]" class="form-control" placeholder="" required value="<?= $rowConfig['numeroFE'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Numeración Facturas de Compra</label>
                                            <input type="text" name="datos[numeroOrdenC]" class="form-control" placeholder="" required value="<?= $rowConfig['numeroOrdenC'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Numeración Nota Crédito</label>
                                            <input type="number" name="datos[numeroNC]" class="form-control" placeholder=""  value="<?= $rowConfig['numeroNC'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Numeración Nota Débito</label>
                                            <input type="number" name="datos[numeroND]" class="form-control" placeholder=""  value="<?= $rowConfig['numeroND'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Numeración Documento Soporte</label>
                                            <input type="number" name="datos[numeroDS]" class="form-control" placeholder=""  value="<?= $rowConfig['numeroDS'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Numeración Nota Ajuste Documento Soporte</label>
                                            <input type="number" name="datos[numeroNCDS]" class="form-control" placeholder=""  value="<?= $rowConfig['numeroNCDS'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <h3>Información de la empresa</h3>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Razón social</label>
                                            <input type="text" name="datos[razonsocial_su]" class="form-control" placeholder="" required value="<?= $rowConfig['razonsocial_su'] ?>" oninput="datosRazon(this.value);">
                                            <input type="hidden" name="datos[descripcion]" value="<?= $rowConfig['descripcion'] ?>">
                                            <input type="hidden" name="datos[contacto1]" value="<?= $rowConfig['contacto1'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Nombre Sucursal</label>
                                            <input type="text" name="datos[descripcion]" class="form-control" placeholder="" required value="<?= $rowConfig['descripcion'] ?>" oninput="datosRazon(this.value);">
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label>NIT</label>
                                            <input type="text" name="datos[nit]" class="form-control" placeholder="" required value="<?= $rowConfig['nit'] ?>" oninput="datosNit(this.value);">
                                            <input type="hidden" name="datos[emisor]" value="<?= $rowConfig['emisor'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label>DV</label>
                                            <input type="text" name="datos[dv]" class="form-control" placeholder="" required value="<?= $rowConfig['dv'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Dirección</label>
                                            <input type="text" name="datos[direccion1]" class="form-control" placeholder="" required value="<?= $rowConfig['direccion1'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Ciudad</label>
                                            <input type="text" name="datos[ciudad]" class="form-control" placeholder="" required value="<?= $rowConfig['ciudad'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Departamento</label>
                                            <select name="datos[dpto]" class="form-control" id="dpto" onchange="cargarMunicipio();">
                                                <?php
                                                $queryDpto = "SELECT * from fe_departamento";
                                                $resultDpto = $conn3->query($queryDpto);
                                                while ($rowDpto = $resultDpto->fetch_array()) {
                                                    if ($rowDpto['codigo'] == $rowConfig['dpto']) {
                                                        echo "<option value='" . $rowDpto['codigo'] . "' selected>" . utf8_encode($rowDpto['nombre']) . "</option>";
                                                    } else {
                                                        echo "<option value='" . $rowDpto['codigo'] . "'>" . utf8_encode($rowDpto['nombre']) . "</option>";
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <input type="hidden" name="datos[departamento]" value="<?= $rowConfig['departamento'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Correo</label>
                                            <input type="text" name="datos[email]" class="form-control" placeholder="" required value="<?= $rowConfig['email'] ?>" oninput="datosCorreo(this.value);">
                                            <input type="hidden" name="datos[emailfe]" value="<?= $rowConfig['emailfe'] ?>">
                                            <input type="hidden" name="datos[ctoemail1]" value="<?= $rowConfig['ctoemail1'] ?>">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Teléfono</label>
                                            <input type="text" name="datos[telefono1]" class="form-control" placeholder="" required value="<?= $rowConfig['telefono1'] ?>">
                                        </div>
                                    </div>

                                </div>


                            </div>
                            <div class="card-footer">
                                <input type="hidden" name="datos[idUsuario]" value="<?= $_SESSION['ID'] ?>">
                                <input type="hidden" name="datos[idEmpresa]" value="<?= $_SESSION['empresa'] ?>">
                                <button class="btn btn-primary mt-2" type="submit" onclick="$('#dsnubeForm').automaticForm({type:'<?= ($rowConfig['id'] == null ? '1' : '2') ?>', table:'<?= $tabla ?>',idUpdate:'<?= ($rowConfig['id'] == null ? '0' : $rowConfig['id']) ?>',reload:'',page:'<?= $page ?>'});">
                                    <i class="fas fa-save"></i>
                                    Guardar
                                </button>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <div class="card card-info">
                        <div class="card-header">
                            <div class="float-left">
                                <label for="">Lista de Sucursales</label>
                            </div>

                        </div>
                        <div class="card-body">
                            <div class="row table-responsive">
                                <table class="table table-striped" id="tablaFesucursales" style="width:100%">

                                    <thead>
                                        <tr>
                                            <td class='text-center'>#</td>
                                            <td class='text-center'>Descripción</td>
                                            <td class='text-center'>Ciudad</td>
                                            <td class='text-center'>Dirección</td>
                                            <td></td>

                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $queryUsuario1 = mysqli_query($conn3, "SELECT * FROM fe_sucursales where idEmpresa = $idEmpresa and activo = 1 ");
                                        $contador = 1;
                                        while ($row = mysqli_fetch_assoc($queryUsuario1)) {
                                            $id = $row['id'];
                                            $nombre = $row['descripcion'];
                                            $precio = $row['precio'];
                                            $referencia = $row['referencia'];
                                            $ciudad = $row['ciudad'];
                                            $direccion = $row['direccion1'];

                                            echo "<tr>";
                                            echo "<td class='text-center'>" . $id . "</td>";
                                            echo "<td class='text-center'>" . $nombre . "</td>";
                                            echo "<td class='text-center'>" . $ciudad . "</td>";
                                            echo "<td class='text-center'>" . $direccion . "</td>";
                                            echo '<td class="text-center">
                                                    <a href="./' . $page . '?FAID=' . base64_encode($id) . '" class="btn btn-outline-info rounded-pill btn-block" title="Editar"> <i class="fa fa-edit"></i>Editar</a>
                                                    <button class="btn btn-outline-danger rounded-pill btn-block" title="Eliminar" onclick="confirmarUpdate(0, \'activo\', \'fe_sucursales\', \''.$id.'\', \'\');"> <i class="fa fa-trash"></i>Desactivar</button>
                                                </td>';
                                            echo "</tr>";
                                            $contador++;
                                        }
                                        ?>

                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card-footer">

                        </div>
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
     function confirmarUpdate(estado, campo, table, id, page) {
        Swal.fire({
            title: '¿Estás seguro?',
            text: `¿Deseas ${estado == 1 ? 'activar' : 'desactivar'} este registro?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, continuar',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                // Si el usuario confirma, ejecuta la función automaticUpdate
                automaticUpdate(estado, campo, table, id, page);
            }
        });
    }
    function datosRazon(valor) {
        document.getElementsByName('datos[descripcion]')[0].value = valor;
        document.getElementsByName('datos[contacto1]')[0].value = valor;
    }

    function datosNit(valor) {
        document.getElementsByName('datos[emisor]')[0].value = valor;
    }

    function datosCorreo(valor) {
        document.getElementsByName('datos[emailfe]')[0].value = valor;
        document.getElementsByName('datos[ctoemail1]')[0].value = valor;
    }

    function cargarMunicipio() {
        // buscar el campo seleccionado del select para tomar el html
        var select = document.getElementById('dpto');
        var selected = select.options[select.selectedIndex].innerHTML;
        document.getElementsByName('datos[departamento]')[0].value = selected;
    }
</script>
<script>
    $(document).ready(function() {
        $('#tablaFesucursales').DataTable(


        );
    });
</script>
<script>
    function mostrarUsername(){
        // ver si el input tiene readonly
        let input = document.querySelector('input[name="datos[username]"]');
        if(input.hasAttribute('readonly')) {
            input.removeAttribute('readonly');
        } else {
            input.setAttribute('readonly', '');
        }
    }
</script>
<script>
    function mostrarPassword(){
        // ver si el input tiene readonly
        let input = document.querySelector('input[name="datos[password]"]');
        if(input.hasAttribute('readonly')) {
            input.removeAttribute('readonly');
        } else {
            input.setAttribute('readonly', '');
        }
    }
</script>