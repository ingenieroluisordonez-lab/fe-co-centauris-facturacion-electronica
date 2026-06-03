<?php
include __DIR__ . '/headerNC.php';
include __DIR__ . '/../error_reporting.php';

date_default_timezone_set('America/Bogota');

if ($rowUsuarioFE['test_id'] == null || $rowUsuarioFE['test_id'] == '') {
    $url = 'https://feco.centauris.tech/api/ubl2.1/credit-note/';
} else {
    $url = 'https://feco.centauris.tech/api/ubl2.1/credit-note/' . explode('|/|', $rowUsuarioFE['test_id'])[0];
}

if ($rowFE['status_code'] !== '00') {
    // si hay usuario bien, sino no parar el código
    if ($rowUsuarioFE != null) {
        // pasa - tiene usuario FE
        if ($rowFactura != null) {
            // pasa - existe la factura
            if ($rowDetalleFactura != null) {
                // pasa - tiene detalles de la factura

                // insertar si no existe registro en tabla fe_co_centauris_comprobantes_electronicos
                $queryRegistro = "SELECT * FROM fe_co_centauris_comprobantes_electronicos where idOperacon = '{$rowFactura['idOperacion']}'";
                $resultRegistro = mysqli_query($conn3, $queryRegistro);
                $rowRegistro = mysqli_fetch_array($resultRegistro);
                if ($rowRegistro == null) {
                    $queryInsert = "INSERT INTO fe_co_centauris_comprobantes_electronicos
                        set
                        idOperacon = '{$rowFactura['idOperacion']}'
                        , fecha = now()
                        , tipo = 2
                        , usuarioID = '{$_SESSION['ID']}'
                        , ID_Principal = '{$_SESSION['ID_principal']}'
                        ";
                    mysqli_query($conn3, $queryInsert);
                }

                $documento = [];

                // referencia a la factura original
                $documento["billing_reference"]               = [];
                $documento["billing_reference"]["number"]     = substr(str_replace('.pdf', '', $rowFE_original['docpdf_pdfbase64']), 4);
                $documento["billing_reference"]["uuid"]       = $rowFE_original['cufe'];
                $documento["billing_reference"]["issue_date"] = $rowFE_original['fecha'];

                // usa maestro de consecutivos
                $documento["resolution_number"]              = explode('|/|', $row_config_consecutivos['resolution_number'])[0];
                $documento["discrepancyresponsecode"]        = "2";
                $documento["discrepancyresponsedescription"] = "NOTA CREDITO";
                $documento["notes"]                          = $rowFactura['nota'];
                $documento["prefix"]                         = explode('|/|', $row_config_consecutivos['prefix_nc'])[0];
                $documento["number"]                         = intval($row_config_consecutivos['no_nc']);
                $documento["type_document_id"]               = 4; // 4 == NC
                $documento["date"]                           = date('Y-m-d', strtotime($rowFactura['fechaOperacion']));
                $documento["time"]                           = date('H:i:s', strtotime($rowFactura['fechaOperacion']));

                // datos de la empresa / establecimiento
                $documento["establishment_name"]           = $row_config_consecutivos["establishment_name"];
                $documento["establishment_address"]        = $row_config_consecutivos["establishment_address"];
                $documento["establishment_phone"]          = $row_config_consecutivos["establishment_phone"];
                $documento["establishment_municipality"]   = $row_config_consecutivos["establishment_municipality"];
                $documento["establishment_email"]          = $row_config_consecutivos["establishment_email"];

                // datos correo electrónico
                $documento["sendmail"] = true;
                $documento["sendmailtome"] = true;
                $documento["send_customer_credentials"] = false;
                $documento["seze"] = "2021-2017";
                $documento["email_cc_list"] = [
                    ['email' => $rowUsuarioFE['establishment_email']],
                    ['email' => $rowCliente['email']],
                ];
                $documento["head_note"] = $rowUsuarioFE['head_note'];
                $documento["foot_note"] = $rowUsuarioFE['foot_note'];

                // datos cliente
                $documento["customer"] = [];
                $documento["customer"]["identification_number"] = $rowCliente["identification_number"];
                $documento["customer"]["dv"] = ($rowCliente["dv"] == '0' ? '' : $rowCliente["dv"]);
                $documento["customer"]["name"] = $rowCliente["name"];
                $documento["customer"]["phone"] = $rowCliente["phone"];
                $documento["customer"]["address"] = $rowCliente["address"];
                $documento["customer"]["email"] = $rowCliente["email"];
                $documento["customer"]["merchant_registration"] = $rowCliente["merchant_registration"];
                $documento["customer"]["type_document_identification_id"] = $rowCliente["type_document_identification_id"];
                $documento["customer"]["type_organization_id"] = $rowCliente["type_organization_id"];
                $documento["customer"]["type_liability_id"] = $rowCliente["type_liability_id"];
                $documento["customer"]["municipality_id"] = $rowCliente["municipality_id"];
                $documento["customer"]["type_regime_id"] = $rowCliente["type_regime_id"];

                // detalles de impuestos
                $documento["tax_totals"] = [];
                for ($di = 0; $di < count($rowDetalleFactura); $di++) {
                    $documento["tax_totals"][$di] = [];
                    $documento["tax_totals"][$di]["tax_id"] = 1; // IVA
                    $documento["tax_totals"][$di]["tax_amount"] = number_format($rowDetalleFactura[$di]['Impuesto_Numerico'], 2, '.', '');
                    $documento["tax_totals"][$di]["percent"] = number_format($rowDetalleFactura[$di]['Impuesto_Textual'], 2, '.', '');
                    $documento["tax_totals"][$di]["taxable_amount"] = number_format($rowDetalleFactura[$di]['subTotal'], 2, '.', '');
                }

                // totales
                $documento["legal_monetary_totals"] = [];
                $documento["legal_monetary_totals"]["line_extension_amount"] = $rowFactura['totalBruto'];
                $documento["legal_monetary_totals"]["tax_exclusive_amount"] = $rowFactura['impuestoBase'];
                $documento["legal_monetary_totals"]["tax_inclusive_amount"] = $rowFactura['totalBruto'];
                $documento["legal_monetary_totals"]["payable_amount"] = $rowFactura['totalNeto'];

                // items de la nota crédito
                $documento["credit_note_lines"] = [];
                for ($d = 0; $d < count($rowDetalleFactura); $d++) {
                    $documento["credit_note_lines"][$d] = [];
                    $documento["credit_note_lines"][$d]["unit_measure_id"] = 70; // 70 = unidad
                    $documento["credit_note_lines"][$d]["invoiced_quantity"] = $rowDetalleFactura[$d]['cantidad'];
                    $documento["credit_note_lines"][$d]["line_extension_amount"] = number_format($rowDetalleFactura[$d]['subTotal'], 2, '.', '');
                    $documento["credit_note_lines"][$d]["free_of_charge_indicator"] = false;

                    $documento["credit_note_lines"][$d]["tax_totals"] = [];
                    $documento["credit_note_lines"][$d]["tax_totals"][0]["tax_id"] = 1; // IVA
                    $documento["credit_note_lines"][$d]["tax_totals"][0]["tax_amount"] = number_format($rowDetalleFactura[$d]['Impuesto_Numerico'], 2, '.', '');
                    $documento["credit_note_lines"][$d]["tax_totals"][0]["percent"] = number_format($rowDetalleFactura[$d]['Impuesto_Textual'], 2, '.', '');
                    $documento["credit_note_lines"][$d]["tax_totals"][0]["taxable_amount"] = number_format($rowDetalleFactura[$d]['subTotal'], 2, '.', '');

                    $documento["credit_note_lines"][$d]["description"] = $rowDetalleFactura[$d]['descripcion'];
                    $documento["credit_note_lines"][$d]["notes"] = "";
                    $documento["credit_note_lines"][$d]["code"] = ($rowDetalleFactura[$d]['idProducto'] > 0 ? funcionMaster($rowDetalleFactura[$d]['idProducto'], 'ID', 'referencia', 'sinvetrios') : '-');
                    $documento["credit_note_lines"][$d]["type_item_identification_id"] = 4; // 4 = Estándar de adopción del contribuyente
                    $documento["credit_note_lines"][$d]["price_amount"] = $rowDetalleFactura[$d]['Total'];
                    $documento["credit_note_lines"][$d]["base_quantity"] = $rowDetalleFactura[$d]['cantidad'];
                }

                $response = curl_post($url, json_encode($documento), $rowUsuarioFE['token'], $rowUsuarioFE['password']);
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

    if (is_array($response)) {
        $response = json_encode($response, JSON_PRETTY_PRINT);
    }

    $decoded_response = json_decode($response, true);

    // guardar respuesta en tabla de comprobantes
    $queryInsert = "UPDATE fe_co_centauris_comprobantes_electronicos
                    SET
                        dian_Mensaje = '{$decoded_response["message"]}',
                        dian_descripcion = '{$decoded_response["message"]}',
                        status_code = '200',
                        cufe = '{$decoded_response["cufe"]}',
                        qrdata = '{$decoded_response["QRStr"]}',
                        dian_Xml = '{$decoded_response["invoicexml"]}',
                        docpdf_pdfbase64 = '{$decoded_response["urlinvoicepdf"]}',
                        fecha = now(),
                        tipo = 2
                    WHERE
                        idOperacon = '{$rowFactura['idOperacion']}'";
    mysqli_query($conn3, $queryInsert);

    $query_consecutivo  = "SELECT consecutivo_id FROM fe_co_centauris_comprobantes_electronicos WHERE idOperacon = '{$rowFactura['idOperacion']}' AND tipo = 2 LIMIT 1";
    $result_consecutivo = mysqli_query($conn3, $query_consecutivo);
    $row_consecutivo    = [];
    if ($result_consecutivo) {
        $row_consecutivo = mysqli_fetch_array($result_consecutivo);
    }

    exit();
} else {
    if ($_GET['cron'] == 1) {
        // no hacer nada
    } else {
        exit();
    }
}
exit();
