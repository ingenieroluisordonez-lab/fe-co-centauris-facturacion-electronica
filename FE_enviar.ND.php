<?php
include 'header.php';

date_default_timezone_set('America/Bogota');

$url = 'https://ws.dsnube.co/api/v1/docfe';

if ($rowFE['status_code'] <> 200) {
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

                // insertar si no existe registro en tabla fe_registroelectronico
                $queryRegistro = "SELECT * FROM fe_registroelectronico where idOperacon = '{$rowFactura['idOperacion']}'";
                $resultRegistro = mysqli_query($conn3, $queryRegistro);
                $rowRegistro = mysqli_fetch_array($resultRegistro);
                if ($rowRegistro == null) {
                    $queryInsert = "INSERT INTO fe_registroelectronico
          set 
          idOperacon = '{$rowFactura['idOperacion']}'
          , idEmpresa = '{$rowFactura['idEmpresa']}'
          , fecha = now()
          , tipo = 3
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
                    $factura["documento"]["detalle"][$d]["adicional"] =  '';
                    $factura["documento"]["detalle"][$d]["cantidad"] = $rowDetalleFactura[$d]['cantidad'];
                    $factura["documento"]["detalle"][$d]["idproducto"] = funcionMaster($rowDetalleFactura[$d]['idProducto'], 'ID', 'referencia', 'sinvetrios');
                    $factura["documento"]["detalle"][$d]["idunidad"] = 'EA';
                    $factura["documento"]["detalle"][$d]["iva"] = $rowDetalleFactura[$d]['Impuesto_Numerico'];
                    $factura["documento"]["detalle"][$d]["ivausd"] = 0;
                    $factura["documento"]["detalle"][$d]["nombreproducto"] = $rowDetalleFactura[$d]['descripcion'];
                    $factura["documento"]["detalle"][$d]["operacion"] = 'SA';
                    $factura["documento"]["detalle"][$d]["porcdcto"] = str_replace('%', '', $rowDetalleFactura[$d]['Descuento_Textual']);;
                    $factura["documento"]["detalle"][$d]["porciva"] = $rowDetalleFactura[$d]['Impuesto_Textual'];
                    $factura["documento"]["detalle"][$d]["pos"] = 1;
                    $factura["documento"]["detalle"][$d]["precio"] = $rowDetalleFactura[$d]['base'];
                    $factura["documento"]["detalle"][$d]["preciousd"] = 0;
                    $factura["documento"]["detalle"][$d]["subpartidaarancelaria"] = '';
                    $factura["documento"]["detalle"][$d]["subtotal"] = $rowDetalleFactura[$d]['subTotal'];
                    $factura["documento"]["detalle"][$d]["subtotalusd"] = 0;
                    $factura["documento"]["detalle"][$d]["periodoinicia"] = date('Y-01-01');
                    $factura["documento"]["detalle"][$d]["periodotermina"] = date('Y-12-31');
                }
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------        
                // encabezado de la factura
                // -----------------------------------------------------------------
                $subtotal = number_format($rowFactura['totalBruto'] - $rowFactura['descuentos'], 2);

                $factura["documento"]["encabezado"] = [];
                $factura["documento"]["encabezado"]["generarpdf"] = true;
                $factura["documento"]["encabezado"]["baseimpuesto"] = $subtotal;
                $factura["documento"]["encabezado"]["codmoneda"] = 'COP';
                $factura["documento"]["encabezado"]["comentarios"] = $rowFactura['nota'];
                $factura["documento"]["encabezado"]["emisor"] = $rowUsuarioFE['emisor'];
                $factura["documento"]["encabezado"]["factortrm"] = 0;
                $factura["documento"]["encabezado"]["fecha"] = $rowFactura['fechaOperacion'];
                $factura["documento"]["encabezado"]["fvence"] = $rowFactura['fechaVencimiento'];
                $factura["documento"]["encabezado"]["idsuc"] = 1;
                $factura["documento"]["encabezado"]["idvendedor"] = 1;
                $factura["documento"]["encabezado"]["iva"] = $rowFactura['impuestoBase'];
                $factura["documento"]["encabezado"]["mediopago"] = ''; // important
                $factura["documento"]["encabezado"]["metodopago"] = ''; // important
                $factura["documento"]["encabezado"]["nit"] = $rowUsuarioFE['nit'];
                $factura["documento"]["encabezado"]["numero"] = $rowFactura['numeroDoc'];
                $factura["documento"]["encabezado"]["ordencompra"] = 0;
                $factura["documento"]["encabezado"]["prefijo"] = $rowUsuarioFE['prefijoND'];
                $factura["documento"]["encabezado"]["subtotal"] = $subtotal;
                $factura["documento"]["encabezado"]["sucursal"] = 1;
                $factura["documento"]["encabezado"]["terminospago"] = 18;
                $factura["documento"]["encabezado"]["total"] = number_format($rowFactura['totalNeto'], 2);
                $factura["documento"]["encabezado"]["otrosconceptos"] = 0; // aqui van los descuentos
                $factura["documento"]["encabezado"]["totalDet"] = 1;
                $factura["documento"]["encabezado"]["totalImp"] = 0;
                $factura["documento"]["encabezado"]["totalCon"] = 0;
                $factura["documento"]["encabezado"]["usuario"] = 1;
                $factura["documento"]["encabezado"]["versionfe"] = 2;
                $factura["documento"]["encabezado"]["ref_doc"] = $rowUsuarioFE['prefijo'];
                $factura["documento"]["encabezado"]["ref_num"] = $rowFactura['docOrigen'];
                $factura["documento"]["encabezado"]["ref_fecha"] = funcionMaster($rowFactura['docOrigen'], " tipo = 1 and idEmpresa = '{$rowFactura['idEmpresa']}' and numeroDoc", 'fechaOperacion', 'sOperacionInv');
                $factura["documento"]["encabezado"]["ref_cufe"] = funcionMaster(funcionMaster($rowFactura['docOrigen'], " tipo = 1 and idEmpresa = '{$rowFactura['idEmpresa']}' and numeroDoc", 'idOperacion', 'sOperacionInv'), 'idOperacon', 'cufe', 'fe_registroelectronico');
                $factura["documento"]["encabezado"]["tlmotivodv"] = $rowFactura['refPago'];
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------
                // impuestos
                // -----------------------------------------------------------------
                $factura["documento"]["impuestos"] = [];
                for ($di = 0; $di < count($rowDetalleFactura); $di++) {
                    $factura["documento"]["impuestos"][$di] = [];
                    $factura["documento"]["impuestos"][$di]["base_calculo"] = number_format($rowDetalleFactura[$di]['subTotal'], 2);
                    $factura["documento"]["impuestos"][$di]["porciva"] = $rowDetalleFactura[$di]['Impuesto_Textual'];
                    $factura["documento"]["impuestos"][$di]["valor"] = $rowDetalleFactura[$di]['Impuesto_Numerico'];
                }
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------
                // datos de sucursal
                // -----------------------------------------------------------------
                $factura["documento"]["sucursal"] = [];
                $factura["documento"]["sucursal"]["ciudad"] = $rowUsuarioFE['ciudad'];
                $factura["documento"]["sucursal"]["codcliente"] = $rowCliente['fe_identificacion'];
                $factura["documento"]["sucursal"]["codpostal"] = '000000';
                $factura["documento"]["sucursal"]["contacto1"] = $rowCliente['nombre_cliente'];
                $factura["documento"]["sucursal"]["ctoemail1"] = $rowCliente['fe_email'];
                $factura["documento"]["sucursal"]["departamento"] = $rowUsuarioFE['departamento'];
                $factura["documento"]["sucursal"]["direccion1"] = $rowUsuarioFE['direccion1'];
                $factura["documento"]["sucursal"]["dpto"] = $rowUsuarioFE['dpto'];
                $factura["documento"]["sucursal"]["email"] = $rowCliente['fe_email'];
                $factura["documento"]["sucursal"]["emailfe"] = $rowCliente['fe_email'];
                $factura["documento"]["sucursal"]["idsuc"] = 1;
                $factura["documento"]["sucursal"]["idvendedor"] = 1;
                $factura["documento"]["sucursal"]["movil"] = '0';
                $factura["documento"]["sucursal"]["mun"] = '001';
                $factura["documento"]["sucursal"]["paisreceptor"] = 'CO';
                $factura["documento"]["sucursal"]["razonsocial"] = $rowCliente['fe_apl1'] . ' ' . $rowCliente['fe_apl2'] . ' ' . $rowCliente['fe_nom1'] . ' ' . $rowCliente['fe_nom2'];
                $factura["documento"]["sucursal"]["telefono1"] = $rowCliente['fe_telefono_cliente'];
                $factura["documento"]["sucursal"]["nit"] = $rowCliente['fe_identificacion'];
                $factura["documento"]["sucursal"]["telefono2"] = $rowCliente['fe_telefono_cliente'];
                $factura["documento"]["sucursal"]["estrato"] = '3';
                $factura["documento"]["sucursal"]["zona"] = 'Zona centro';
                // -----------------------------------------------------------------

                // -----------------------------------------------------------------
                // tercero
                // -----------------------------------------------------------------
                $factura["documento"]["tercero"] = [];
                $factura["documento"]["tercero"]["apl2"] = $rowCliente['fe_apl2'];
                $factura["documento"]["tercero"]["apli1"] = $rowCliente['fe_apl1'];
                $factura["documento"]["tercero"]["comentarios"] = '';
                $factura["documento"]["tercero"]["dv"]  = $rowCliente['fe_dv'];
                $factura["documento"]["tercero"]["identificacion"] = $rowCliente['fe_identificacion'];
                $factura["documento"]["tercero"]["idtipoempresa"] = $rowCliente['fe_tipo_empresa'];
                $factura["documento"]["tercero"]["nit"] = $rowCliente['fe_Nit'];
                $factura["documento"]["tercero"]["nom1"] = $rowCliente['fe_nom1'];
                $factura["documento"]["tercero"]["nom2"] = $rowCliente['fe_nom2'];
                $factura["documento"]["tercero"]["obligacionfiscal"] = 'R-99-PN';
                $factura["documento"]["tercero"]["razonsocial"] = $rowCliente['fe_apl1'] . ' ' . $rowCliente['fe_apl2'] . ' ' . $rowCliente['fe_nom1'] . ' ' . $rowCliente['fe_nom2'];
                $factura["documento"]["tercero"]["regimentributacion"] = '48';
                $factura["documento"]["tercero"]["tdoc"] = $rowCliente['fe_tipo_identificacion'];
                $factura["documento"]["tercero"]["tipopersona"] = $rowCliente['fe_tipo_persona'];
                $factura["documento"]["tercero"]["tributoreceptor"]  = 0;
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
    // guardar respuesta en tabla de registro electrónico
    if ($response['codigo'] == 200) {
        $queryInsert = "UPDATE fe_registroelectronico
    set
    dian_Mensaje = '{$response["resultado"]}',
    dian_descripcion = '{$response["mensaje"]}',
    status_code = '{$response["codigo"]}',
    cufe = '{$response["cufe"]}',
    qrdata = '{$response["qr"]}',
    fecha = now()
    where
    idOperacon = '{$rowFactura['idOperacion']}'  
    ";
        mysqli_query($conn3, $queryInsert);
    } else if ($response["codigo"] <> 200) {
        $queryInsert = "UPDATE fe_registroelectronico
    set
    dian_Mensaje = '{$response["resultado"]}',
    dian_descripcion = '{$response["mensaje"]}',
    status_code = '{$response["codigo"]}',
    cufe = '{$response["cufe"]}',
    qrdata = '{$response["qr"]}',
    fecha = now()
    where
    idOperacon = '{$rowFactura['idOperacion']}'  
    ";
        mysqli_query($conn3, $queryInsert);
    }
}
