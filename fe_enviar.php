<?php
include __DIR__ . '/header.php';

date_default_timezone_set('America/Bogota');

if ($rowUsuarioFE['test_id'] == null || $rowUsuarioFE['test_id'] == '') {
  $url = 'https://feco.centauris.tech/api/ubl2.1/invoice/';
} else {
  $url = 'https://feco.centauris.tech/api/ubl2.1/invoice/' . explode('|/|', $rowUsuarioFE['test_id'])[0];
}

$consecutivo_fe = 0;

if ($rowFE['status_code'] !== '00') {
  // si hay usuario bien, sino no parar el código
  if ($rowUsuarioFE != null) {
    // pasa - tiene usuario FE
    if ($rowFactura != null) {
      // pasa - existe la factura
      if ($rowDetalleFactura != null) {
        // pasa - tiene detalles de la factura

        // insertar si no existe registro en tabla fe_co_centauris_comprobantes_electronicos
        $queryRegistro  = "SELECT * FROM fe_co_centauris_comprobantes_electronicos where idOperacon = '{$rowFactura['idOperacion']}'";
        $resultRegistro = mysqli_query($conn3, $queryRegistro);
        $rowRegistro    = mysqli_fetch_array($resultRegistro);
        if ($rowRegistro == null) {
          $queryInsert = "INSERT INTO fe_co_centauris_comprobantes_electronicos
          set
          idOperacon = '{$rowFactura['idOperacion']}'
          , fecha = NOW()
          , tipo = 1
          , usuarioID = '{$_SESSION['ID']}'
          , ID_Principal = '{$_SESSION['ID_principal']}'
          ";
          mysqli_query($conn3, $queryInsert);
        }

        $factura = [];

        // factura - usa maestro de consecutivos
        $consecutivo_fe                       = intval($rowUsuarioFE["no_factura"]);
        $factura["type_document_id"]          = 1; // 1 == factura
        $factura["date"]                      = date('Y-m-d', strtotime($rowFactura['fechaOperacion']));
        $factura["time"]                      = date('H:i:s', strtotime($rowFactura['fechaOperacion']));
        $factura["notes"]                     = $rowFactura['nota'];

        $factura["number"]                    = intval($row_config_consecutivos["no_factura"]);
        $factura["resolution_number"]         = explode('|/|', $row_config_consecutivos['resolution_number'])[0];
        $factura["prefix"]                    = explode('|/|', $row_config_consecutivos['prefix'])[0];
        $factura["disable_confirmation_text"] = true;

        // datos de la empresa / establecimiento
        $factura["establishment_name"]          = $row_config_consecutivos["establishment_name"];
        $factura["establishment_address"]       = $row_config_consecutivos["establishment_address"];
        $factura["establishment_phone"]         = $row_config_consecutivos["establishment_phone"];
        $factura["establishment_municipality"]  = $row_config_consecutivos["establishment_municipality"];
        $factura["establishment_email"]         = $row_config_consecutivos["establishment_email"];

        // datos correo electrónico
        $factura["sendmail"] = true;
        $factura["sendmailtome"] = true;
        $factura["send_customer_credentials"] = false;
        $factura["seze"] = "2021-2017";
        $factura["email_cc_list"] = [
          ['email' => $rowUsuarioFE['establishment_email']],
          ['email' => $rowCliente['email']],
        ];

        // notas header y footer
        $factura["head_note"] = $rowUsuarioFE['head_note'];
        $factura["foot_note"] = $rowUsuarioFE['foot_note'];

        // datos cliente
        $factura["customer"] = [];
        $factura["customer"]["identification_number"] = $rowCliente["identification_number"];
        $factura["customer"]["dv"] = $rowCliente["dv"];
        $factura["customer"]["name"] = $rowCliente["name"];
        $factura["customer"]["phone"] = $rowCliente["phone"];
        $factura["customer"]["address"] = $rowCliente["address"];
        $factura["customer"]["email"] = $rowCliente["email"];
        $factura["customer"]["merchant_registration"] = $rowCliente["merchant_registration"];
        $factura["customer"]["type_document_identification_id"] = $rowCliente["type_document_identification_id"];
        $factura["customer"]["type_organization_id"] = $rowCliente["type_organization_id"];
        $factura["customer"]["type_liability_id"] = $rowCliente["type_liability_id"];
        $factura["customer"]["municipality_id"] = $rowCliente["municipality_id"];
        $factura["customer"]["type_regime_id"] = $rowCliente["type_regime_id"];

        // métodos de pago
        $factura["payment_form"] = [];
        for ($p = 0; $p < count($rowPagos); $p++) {
          $factura["payment_form"][$p] = [];
          $factura["payment_form"][$p]["payment_form_id"] = 1; // 1 = contado, 2 = credito
          $factura["payment_form"][$p]["payment_method_id"] = funcionMaster($rowPagos[$p]['metodo_pago'], 'id', 'fe_co_centauris_id', 'Medios_Pago');
          $factura["payment_form"][$p]["payment_due_date"] = date('Y-m-d', strtotime($rowPagos[$p]['fechaRegistro']));
          $factura["payment_form"][$p]["duration_measure"] = 0;
        }
        if ($factura["payment_form"] == []) {
          // efectivo si no trae pagos
          $factura["payment_form"][0] = [];
          $factura["payment_form"][0]["payment_form_id"] = 1; // 1 = contado, 2 = credito
          $factura["payment_form"][0]["payment_method_id"] = 10;
          $factura["payment_form"][0]["payment_due_date"] = date('Y-m-d');
          $factura["payment_form"][0]["duration_measure"] = 0;
        }

        // detalles de impuestos
        $factura["tax_totals"] = [];
        for ($di = 0; $di < count($rowDetalleFactura); $di++) {
          $factura["tax_totals"][$di] = [];
          $factura["tax_totals"][$di]["tax_id"] = 1; // IVA
          $factura["tax_totals"][$di]["tax_amount"] = number_format($rowDetalleFactura[$di]['Impuesto_Numerico'], 2, '.', '');
          $factura["tax_totals"][$di]["percent"] = number_format($rowDetalleFactura[$di]['Impuesto_Textual'], 2, '.', '');
          $factura["tax_totals"][$di]["taxable_amount"] = number_format($rowDetalleFactura[$di]['subTotal'], 2, '.', '');
        }

        // items de la factura
        $factura["invoice_lines"] = [];
        for ($d = 0; $d < count($rowDetalleFactura); $d++) {
          $factura["invoice_lines"][$d] = [];
          $factura["invoice_lines"][$d]["unit_measure_id"] = 70; // 70 = unidad
          $factura["invoice_lines"][$d]["invoiced_quantity"] = $rowDetalleFactura[$d]['cantidad'];
          $factura["invoice_lines"][$d]["line_extension_amount"] = number_format($rowDetalleFactura[$d]['subTotal'], 2, '.', '');
          $factura["invoice_lines"][$d]["free_of_charge_indicator"] = false;

          $factura["invoice_lines"][$d]["tax_totals"] = [];
          $factura["invoice_lines"][$d]["tax_totals"][0]["tax_id"] = 1; // IVA
          $factura["invoice_lines"][$d]["tax_totals"][0]["tax_amount"] = number_format($rowDetalleFactura[$d]['Impuesto_Numerico'], 2, '.', '');
          $factura["invoice_lines"][$d]["tax_totals"][0]["percent"] = number_format($rowDetalleFactura[$d]['Impuesto_Textual'], 2, '.', '');
          $factura["invoice_lines"][$d]["tax_totals"][0]["taxable_amount"] = number_format($rowDetalleFactura[$d]['subTotal'], 2, '.', '');

          $factura["invoice_lines"][$d]["description"] = $rowDetalleFactura[$d]['descripcion'];
          $factura["invoice_lines"][$d]["notes"] = "";
          $factura["invoice_lines"][$d]["code"] = ($rowDetalleFactura[$d]['idProducto'] > 0 ? funcionMaster($rowDetalleFactura[$d]['idProducto'], 'ID', 'referencia', 'sinvetrios') : '-');
          $factura["invoice_lines"][$d]["type_item_identification_id"] = 4; // 4 = Estándar de adopción del contribuyente
          $factura["invoice_lines"][$d]["price_amount"] = $rowDetalleFactura[$d]['Total'];
          $factura["invoice_lines"][$d]["base_quantity"] = $rowDetalleFactura[$d]['cantidad'];
        }

        // totales
        $factura["legal_monetary_totals"] = [];
        $factura["legal_monetary_totals"]["line_extension_amount"] = $rowFactura['totalBruto'];
        $factura["legal_monetary_totals"]["tax_exclusive_amount"] = $rowFactura['impuestoBase'];
        $factura["legal_monetary_totals"]["tax_inclusive_amount"] = $rowFactura['totalBruto'];
        $factura["legal_monetary_totals"]["payable_amount"] = $rowFactura['totalNeto'];

        $response = curl_post($url, json_encode($factura), $rowUsuarioFE['token'], $rowUsuarioFE['password']);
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
    set
    dian_Mensaje = '{$decoded_response["message"]}',
    dian_descripcion = '{$decoded_response["message"]}',
    status_code = '200',
    cufe = '{$decoded_response["cufe"]}',
    qrdata = '{$decoded_response["QRStr"]}',
    dian_Xml = '{$decoded_response["invoicexml"]}',
    docpdf_pdfbase64 = '{$decoded_response["urlinvoicepdf"]}',
    fecha = now(),
    tipo = 1
    where
    idOperacon = '{$rowFactura['idOperacion']}'
    ";
  mysqli_query($conn3, $queryInsert);

  $consecutivo_id = funcionMaster($rowFactura['idOperacion'], 'idOperacon', 'consecutivo_id', 'fe_co_centauris_comprobantes_electronicos');

  if ($decoded_response["urlinvoicepdf"] != null && $decoded_response["urlinvoicepdf"] != '') {
    // actualiza consecutivo del maestro de consecutivos
    $actualizar_consecutivo = "UPDATE fe_co_centauris_consecutivos SET no_factura = no_factura + 1 WHERE id = '{$consecutivo_id}' LIMIT 1";
    mysqli_query($conn3, $actualizar_consecutivo) or die('Error al actualizar el consecutivo de factura: ' . mysqli_error($conn3));

    $add_columnb_numeracion  = "ALTER TABLE fe_co_centauris_comprobantes_electronicos ADD COLUMN IF NOT EXISTS consecutivo_fe varchar(255); ";
    $add_columnb_numeracion .= "UPDATE fe_co_centauris_comprobantes_electronicos SET consecutivo_fe = '$consecutivo_fe' WHERE idOperacon = '{$rowFactura['idOperacion']}'";
    mysqli_multi_query($conn3, $add_columnb_numeracion) or die('Error al actualizar la numeracion de factura: ' . mysqli_error($conn3));
  }

  echo "<script>window.location.href='" . $Base . "FECO_CENTAURIS_VerComprobantes?nC=" . base64_encode($rowFactura['idOperacion']) . "'</script>";
  exit();
} else {
  if ($_GET['cron'] == 1) {
    // no hacer nada
  } else {
    echo "<script>window.location.href='" . $Base . "FECO_CENTAURIS_VerComprobantes'</script>";
    exit();
  }
}
exit();
