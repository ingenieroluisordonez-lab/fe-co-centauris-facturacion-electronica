<?php
include 'headerDS.php';
date_default_timezone_set('America/Bogota');

$url = 'https://ws.dsnube.co/api/v1/docds';


if ($rowFE['status_code'] !== '00') {    
    // --------------------------------------------------------------
    // Envío de la factura
    // --------------------------------------------------------------

    // si hay usuario bien, sino no parar el código
    // if ($rowUsuario != null) {
    // pasa - tiene usuario
    if ($rowUsuarioFE != null) {
        // pasa - tiene usuario FE
        if ($rowFactura != null) {
            // pasa - existe la factura
            if ($rowDetalleFactura != null) {
                // pasa - tiene detalles de la factura

                // insertar si no existe registro en tabla fe_co_centauris_comprobantes_electronicos
                $queryRegistro = "SELECT * FROM fe_co_centauris_comprobantes_electronicos where idOperacon = '{$rowFactura['idOperacion']}' and tipo = 4 ";
                $resultRegistro = mysqli_query($conn3, $queryRegistro);
                $rowRegistro = mysqli_fetch_array($resultRegistro);
                if ($rowRegistro == null) {
                    $queryInsert = "INSERT INTO fe_co_centauris_comprobantes_electronicos
                    set 
                    idOperacon = '{$rowFactura['idOperacion']}'
                    , idEmpresa = '{$rowFactura['idEmpresa']}'
                    , fecha = now()
                    , tipo = 4
                    ";
                    mysqli_query($conn3, $queryInsert);
                }

                // ahora si viene lo vergatario :c 🍌
                $factura = [];

                $factura["documento"] = [];

                // -----------------------------------------------------------------
                // item - detalles de la factura
                // -----------------------------------------------------------------
                $factura["documento"]["detalle"] = [];
                for ($d = 0; $d < count($rowDetalleFactura); $d++) {
                    $factura["documento"]["detalle"][$d] = [];
                    $factura["documento"]["detalle"][$d]["adicional"] = ''; // nuevo no obligatorio
                    $factura["documento"]["detalle"][$d]["Cantidad"] = $rowDetalleFactura[$d]['Cantidad'];
                    $factura["documento"]["detalle"][$d]["fentrega"] = date('Y-m-d', strtotime($rowDetalleFactura[$d]['Fecha']));                    
                    $factura["documento"]["detalle"][$d]["idgeneracion"] = '1';
                    $factura["documento"]["detalle"][$d]["idproducto"] = ($rowDetalleFactura[$d]['idProducto'] == 0 ? '0' : funcionMaster($rowDetalleFactura[$d]['idProducto'], 'ID', 'referencia', 'sinvetrios')); // nuevo no obligatorio
                    $factura["documento"]["detalle"][$d]["idunidad"] = ($rowDetalleFactura[$d]['idProducto'] == 0 ? '0' : funcionMaster($rowDetalleFactura[$d]['idProducto'], 'ID', 'referencia', 'sinvetrios')); // nuevo no obligatorio
                    $factura["documento"]["detalle"][$d]["iva"] = $rowDetalleFactura[$d]['Impuesto_Numerico'];
                    $factura["documento"]["detalle"][$d]["ivausd"] = 0;
                    $factura["documento"]["detalle"][$d]["nombreproducto"] = $rowDetalleFactura[$d]['Descripcion'];
                    $factura["documento"]["detalle"][$d]["operacion"] = 'SA'; // nuevo no obligatorio
                    $factura["documento"]["detalle"][$d]["porcdcto"] = str_replace('%', '', $rowDetalleFactura[$d]['Descuento_Textual']); // nuevo no aparece en documentación
                    $factura["documento"]["detalle"][$d]["porciva"] = $rowDetalleFactura[$d]['Impuesto_Textual'];
                    $factura["documento"]["detalle"][$d]["pos"] = 1;
                    $factura["documento"]["detalle"][$d]["precio"] = $rowDetalleFactura[$d]['Base'];
                    $factura["documento"]["detalle"][$d]["preciousd"] = 0; // nuevo no aparece en documentación                    
                    $factura["documento"]["detalle"][$d]["subpartidaarancelaria"] = '';
                    $factura["documento"]["detalle"][$d]["subtotal"] = $rowDetalleFactura[$d]['Subtotal'];
                    $factura["documento"]["detalle"][$d]["subtotalusd"] = 0; // nuevo no aparece en documentación
                    $factura["documento"]["detalle"][$d]["esexcluido"] = 'N'; // nuevo no aparece en documentación
                }
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------        
                // encabezado de la factura
                // -----------------------------------------------------------------
                // $subtotal = $rowFactura['totalBruto'] - $rowFactura['descuentos'];

                $factura["documento"]["encabezado"] = [];
                $factura["documento"]["encabezado"]["editar"] = true; // nuevo no aparece en documentación
                $factura["documento"]["encabezado"]["generarpdf"] = true;
                $factura["documento"]["encabezado"]["asincronico"] = true; // nuevo no aparece en documentación
                $factura["documento"]["encabezado"]["baseimpuesto"] = $rowFactura['SubTotal']; // nuevo no aparece en documentación
                $factura["documento"]["encabezado"]["codmoneda"] = 'COP'; // nuevo no aparece en documentación
                $factura["documento"]["encabezado"]["comentarios"] = '';
                $factura["documento"]["encabezado"]["emisor"] = $rowUsuarioFE['emisor'];
                $factura["documento"]["encabezado"]["factortrm"] = 0;
                $factura["documento"]["encabezado"]["fecha"] = $rowFactura['FechaOperacion'];
                $factura["documento"]["encabezado"]["fvence"] = $rowFactura['FechaVencimiento'];
                $factura["documento"]["encabezado"]["idsuc"] = 1;
                $factura["documento"]["encabezado"]["idvendedor"] = 1;
                $factura["documento"]["encabezado"]["iva"] = $rowFactura['ImpuestoBase'];
                $factura["documento"]["encabezado"]["mediopago"] = 'ZZZ'; // important
                $factura["documento"]["encabezado"]["metodopago"] = '2'; // important
                $factura["documento"]["encabezado"]["nit"] = $rowUsuarioFE['nit'];
                $factura["documento"]["encabezado"]["numero"] = $rowFactura['NumeroDocumentoSoporte'];
                $factura["documento"]["encabezado"]["ordencompra"] = 0;
                $factura["documento"]["encabezado"]["prefijo"] = $rowUsuarioFE['prefijoDS'];
                $factura["documento"]["encabezado"]["subtotal"] = $rowFactura['SubTotal'];
                $factura["documento"]["encabezado"]["sucursal"] = 1;
                $factura["documento"]["encabezado"]["terminospago"] = 18;
                $factura["documento"]["encabezado"]["total"] = $rowFactura['TotalNeto'];
                $factura["documento"]["encabezado"]["otrosconceptos"] = 0; // aqui van los descuentos
                $factura["documento"]["encabezado"]["totalDet"] = 1;
                $factura["documento"]["encabezado"]["totalImp"] = 1;
                $factura["documento"]["encabezado"]["totalCon"] = 0;
                $factura["documento"]["encabezado"]["usuario"] = 1;
                $factura["documento"]["encabezado"]["versionfe"] = 2;
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------
                // impuestos
                // -----------------------------------------------------------------
                $factura["documento"]["impuesto"] = [];
                for ($di = 0; $di < count($rowDetalleFactura); $di++) {
                    $factura["documento"]["impuesto"][$di] = [];
                    $factura["documento"]["impuesto"][$di]["base_calculo"] = $rowDetalleFactura[$di]['Subtotal'];
                    $factura["documento"]["impuesto"][$di]["porciva"] = $rowDetalleFactura[$di]['Impuesto_Textual'];
                    $factura["documento"]["impuesto"][$di]["valor"] = $rowDetalleFactura[$di]['Impuesto_Numerico'];
                }
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------
                // datos de sucursal
                // -----------------------------------------------------------------
                $factura["documento"]["sucursal"] = [];
                $factura["documento"]["sucursal"]["ciudad"] = $rowUsuarioFE['ciudad'];
                $factura["documento"]["sucursal"]["codcliente"] = $rowCliente['TipoIdentificacion'];
                $factura["documento"]["sucursal"]["codpostal"] = '000000';
                $factura["documento"]["sucursal"]["contacto1"] = $rowCliente['nombre'];
                $factura["documento"]["sucursal"]["ctoemail1"] = $rowCliente['correo'];
                $factura["documento"]["sucursal"]["departamento"] = $rowUsuarioFE['departamento'];
                $factura["documento"]["sucursal"]["direccion1"] = $rowUsuarioFE['direccion1'];                
                $factura["documento"]["sucursal"]["dpto"] = $rowUsuarioFE['dpto'];
                $factura["documento"]["sucursal"]["email"] = $rowCliente['correo'];
                $factura["documento"]["sucursal"]["emailfe"] = $rowCliente['correo'];
                $factura["documento"]["sucursal"]["idsuc"] = 1;
                $factura["documento"]["sucursal"]["idvendedor"] = 1;
                $factura["documento"]["sucursal"]["movil"] = '';
                $factura["documento"]["sucursal"]["mun"] = '001';
                $factura["documento"]["sucursal"]["paisreceptor"] = 'CO';
                $factura["documento"]["sucursal"]["razonsocial"] = $rowCliente['nombre'];
                $factura["documento"]["sucursal"]["telefono1"] = $rowCliente['telefono'];
                $factura["documento"]["sucursal"]["telefono2"] = $rowCliente['telefono'];
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------
                // tercero
                // -----------------------------------------------------------------
                $factura["documento"]["tercero"] = [];
                $factura["documento"]["tercero"]["apl2"] = $rowCliente['Segundo_Apellido'];
                $factura["documento"]["tercero"]["apli1"] = $rowCliente['Primer_Apellido'];
                $factura["documento"]["tercero"]["comentarios"] = '';
                $factura["documento"]["tercero"]["dv"]  = $rowCliente['DV'];
                $factura["documento"]["tercero"]["identificacion"] = $rowCliente['rut'];
                $factura["documento"]["tercero"]["idtipoempresa"] = $rowCliente['TipoEmpresa'];                
                $factura["documento"]["tercero"]["nit"] = $rowCliente['rut'];
                $factura["documento"]["tercero"]["nom1"] = $rowCliente['Primer_Nombre'];
                $factura["documento"]["tercero"]["nom2"] = $rowCliente['Segundo_Nombre'];
                $factura["documento"]["tercero"]["obligacionfiscal"] = 'O-99';
                $factura["documento"]["tercero"]["razonsocial"] = $rowCliente['nombre'];
                $factura["documento"]["tercero"]["regimentributacion"] = '48';
                $factura["documento"]["tercero"]["tdoc"] = $rowCliente['TipoIdentificacion'];
                $factura["documento"]["tercero"]["tipopersona"] = $rowCliente['TipoPersona'];
                $factura["documento"]["tercero"]["tributoreceptor"]  = 0;
                $factura["documento"]["tercero"]["nit2"] = '';                
                // -----------------------------------------------------------------


                $response = curl_post($url, json_encode($factura), $rowUsuarioFE['username'], $rowUsuarioFE['password']);
                // fin de lo vergatario c: ©️ copyright 2000 y algo
            } else {
                // error - no tiene detalles de la factura
                $response['error'] = "Factura sin detalle, no se puede procesar";
            }
        } else {
            // error - no existe la factura
            $response['error'] = "No existe la Factura";
        }
    } else {
        // error - no tiene usuario FE
        $response['error'] = "Este usuario no esta habilitado para realizar la petición";
    }
    $decoded_response = json_decode($response, true);

    // guardar respuesta en tabla de comprobantes
    $queryInsert = "UPDATE fe_co_centauris_comprobantes_electronicos
    set
    dian_Mensaje = '{$decoded_response["DIAN"][0]["Mensaje"]}',
    dian_descripcion = '{$decoded_response["DIAN"][0]["Mensaje"]}',
    status_code = '{$decoded_response["DIAN"][0]["StatusCode"]}',
    cufe = '{$decoded_response["cufe"]}',
    qrdata = '{$decoded_response["qrdata"]}',
    dian_Xml = '{$decoded_response["xml"]}',
    docpdf_pdfbase64 = '{$decoded_response["docpdf"]["pdfbase64"]}',
    fecha = now()
    where
    idOperacon = '{$rowFactura['idOperacion']}' 
    and idEmpresa = '{$rowFactura['idEmpresa']}'
    and tipo = 4
    limit 1
    ";
    mysqli_query($conn3, $queryInsert);
    if ($decoded_response["DIAN"][0]["Valido"] == true) {
        echo '<script>window.location.href = "'.$Base.'FECO_CENTAURIS_Docso_ControlDocumentosSoporte"</script>';
    } else if ($decoded_response["DIAN"][0]["Valido"] <> true) {
        echo '<script>window.location.href = "'.$Base.'FECO_CENTAURIS_Docso_ControlDocumentosSoporte"</script>';
    }
} else {
    echo '<script>window.location.href = "'.$Base.'FECO_CENTAURIS_Docso_ControlDocumentosSoporte"</script>';
}
