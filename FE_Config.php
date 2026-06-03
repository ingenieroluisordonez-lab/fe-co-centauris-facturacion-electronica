<?php
include '../header.php';
include '../menu.php';

$tabla = "fe_co_centauris_config";
$page = 'FE_Config';

// cargar datos
$queryConfig = "SELECT * from $tabla 
where 1=1
and id_Usuario = '{$_SESSION['ID']}'
limit 1
";
$resultConfig = mysqli_query($conn3, $queryConfig);
$rowConfig = mysqli_fetch_assoc($resultConfig);
if ($rowConfig == null) {
    // id principal
    $queryConfig = "SELECT * from $tabla 
    where 1=1
    and id_Principal = '{$_SESSION['ID_Principal']}'
    limit 1
    ";
    $resultConfig = mysqli_query($conn3, $queryConfig);
    $rowConfig = mysqli_fetch_assoc($resultConfig);
}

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
                                    <h4>Datos Facturación electrónica</h4>
                                </div>
                            </div>
                            <form id="customForm">
                                <div class="card-body">
                                    <div class="row">
                                        <?php
                                        $tabs = [
                                            ['title' => 'Auth', 'id' => 'vert_tabs_auth', 'active' => true],
                                            ['title' => 'Empresa', 'id' => 'vert_tabs_empresa', 'active' => false],
                                            ['title' => 'Resolución', 'id' => 'vert_tabs_resolucion', 'active' => false],
                                            // ['title' => 'Logo', 'id' => 'vert_tabs_logo', 'active' => false],
                                            ['title' => 'Adicionales', 'id' => 'vert_tabs_otros', 'active' => false],
                                        ];
                                        ?>
                                        <div class="col-5 col-sm-3">
                                            <div class="nav flex-column nav-tabs h-100" id="vert-tabs-tab" role="tablist" aria-orientation="vertical">
                                                <?php foreach ($tabs as $tab) { ?>
                                                    <a class="nav-link <?= $tab['active'] ? 'active' : ''; ?>" id="<?= $tab['id'] ?>-tab" data-toggle="pill" href="#<?= $tab['id'] ?>" role="tab" aria-controls="<?= $tab['id'] ?>" aria-selected="<?= $tab['active'] ? 'true' : 'false'; ?>"><?= $tab['title'] ?></a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <div class="col-7 col-sm-9">
                                            <div class="tab-content" id="vert-tabs-tabContent">

                                                <?php foreach ($tabs as $tab) { ?>
                                                    <div class="tab-pane text-left fade show <?= $tab['active'] ? 'active' : ''; ?>" id="<?= $tab['id'] ?>" role="tabpanel" aria-labelledby="<?= $tab['id'] ?>-tab">
                                                        <?php include __DIR__ . '/FE_Config_' . $tab['id'] . '.php'; ?>
                                                    </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <input type="hidden" name="datos[activo]" value="1">
                                    <input type="hidden" name="datos[ID_Usuario]" value="<?= $_SESSION['ID'] ?>">
                                    <input type="hidden" name="datos[ID_Principal]" value="<?= $_SESSION['ID_principal'] ?>">
                                    <input type="hidden" name="datos[fecha]" value="<?= date('y-m-d H:i:s') ?>">
                                    <button type="submit" class="btn btn-outline-info rounded-pill" onclick="$('#customForm').automaticForm({type:<?= ($rowConfig == null ? 1 : 2) ?>, table:'<?= $tabla ?>',idUpdate:'<?= ($rowConfig == null ? 0 : $rowConfig['id']) ?>',reload:'',page:'<?= $page ?>?FAID='});">
                                        <i class="fa fa-save mr-1"></i>
                                        Guardar
                                    </button>
                                </div>
                            </form>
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
    $(function() {
        // CodeMirror
        let codeMirrors = document.getElementsByClassName("codeMirror");
        for (let i = 0; i < codeMirrors.length; i++) {
            CodeMirror.fromTextArea(codeMirrors[i], {
                mode: "htmlmixed",
                theme: "monokai"
            });
        }
    })
</script>