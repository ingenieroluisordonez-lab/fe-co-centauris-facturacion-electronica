<?php 
$fecha_FE             				= date("Y-m-d");
$id_usuario           				= $_SESSION["ID"];
$ID_principal         				= $_SESSION["ID_principal"];
$fe_co_centauris_consecutivo_id     = intval($_POST["fe_co_centauris_consecutivo_id"]);


$create_table = "CREATE TABLE IF NOT EXISTS fe_co_centauris_comprobantes_electronicos (
	id int(11) PRIMARY KEY NOT NULL AUTO_INCREMENT,
	fecha date NULL,
	qrdata text NULL,
	dian_Mensaje varchar(200) NULL,
	dian_Xml text NULL,
	dian_valido varchar(50) NULL,
	dian_descripcion varchar(150) NULL,
	dian_statusCode varchar(50) NULL,
	xml longtext NULL,
	clavtec varchar(100) NULL,
	id_fe varchar(120) NULL,
	error text NULL,
	cufe text NULL,
	docpdf_result text NULL,
	docpdf_pdfbase64 longtext NULL,
	idOperacon int(11) NULL,
	status_code varchar(20) NULL,
	tipo int(11) NULL,
	usuarioID int(11) NULL,
	ID_Principal text NULL
)";

mysqli_query($conn3, $create_table) or die(mysqli_error($conn3));


$add_colums = "ALTER TABLE fe_co_centauris_comprobantes_electronicos ADD COLUMN IF NOT EXISTS consecutivo_id int(11) NULL";
mysqli_query($conn3, $add_colums) or die(mysqli_error($conn3));

mysqli_query($conn3, "INSERT INTO fe_co_centauris_comprobantes_electronicos (fecha, idOperacon, usuarioID, ID_principal, tipo, consecutivo_id) VALUES ('$fecha_FE', '$SOPERACION_INV','$id_usuario','$ID_principal',1, '$fe_co_centauris_consecutivo_id')");

?>