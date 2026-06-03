<?php
include __DIR__ . '/header_RIA.php';

date_default_timezone_set('America/Bogota');

$url = 'https://feco.centauris.tech/api/ubl2.1/eqdoc/';

if ($rowFE['status_code'] !== '00') {
  // si hay usuario bien, sino no parar el código
  if ($rowUsuarioFE != null) {
    // pasa - tiene usuario FE
    if ($rowComprobante != null) {
      // pasa - existe el documento
      if ($rowDetalleComprobante != null) {
        // pasa - tiene detalles del documento

        $documento = [];

        // documento equivalente
        $documento["type_document_id"] = 15; // 15 = RIAS / documentos equivalentes
        $documento["number"] = intval($rowComprobante['numeroDoc']);
        $documento["prefix"] = explode('|/|', $rowUsuarioFE['prefix'])[1];

        // datos cliente (empresa como receptor)
        $documento["customer"] = [];
        $documento["customer"]["identification_number"] = $rowUsuarioFE["establishment_identification_number"];
        $documento["customer"]["name"] = $rowUsuarioFE["establishment_name"];
        $documento["customer"]["type_document_identification_id"] = $rowUsuarioFE["type_document_identification_id"];
        $documento["customer"]["type_organization_id"] = $rowUsuarioFE["type_organization_id"];
        $documento["customer"]["type_regime_id"] = $rowUsuarioFE["type_regime_id"];
        $documento["customer"]["email"] = $rowUsuarioFE["establishment_email"];

        // items del documento
        $rowComprobante['totalBruto'] = 0;
        $rowComprobante['impuestoBase'] = 0;
        $rowComprobante['totalNeto'] = 0;
        $documento["invoice_lines"] = [];
        for ($d = 0; $d < count($rowDetalleComprobante); $d++) {
          $documento["invoice_lines"][$d] = [];
          $documento["invoice_lines"][$d]["description"] = 'Historia Clinica CUP: ' . $rowDetalleComprobante[$d]['CUP'];
          $documento["invoice_lines"][$d]["quantity"] = 1;
          $documento["invoice_lines"][$d]["price_amount"] = $rowDetalleComprobante[$d]['Valor_Procedimiento'];
          $documento["invoice_lines"][$d]["line_extension_amount"] = number_format($rowDetalleComprobante[$d]['Valor_Procedimiento'], 2, '.', '');
          $documento["invoice_lines"][$d]["taxes"] = [];

          $rowComprobante['totalBruto'] += $documento["invoice_lines"][$d]["line_extension_amount"];
          $rowComprobante['impuestoBase'] += $documento["invoice_lines"][$d]["line_extension_amount"];
          $rowComprobante['totalNeto'] += $documento["invoice_lines"][$d]["line_extension_amount"];
        }

        // totales
        $documento["legal_monetary_totals"] = [];
        $documento["legal_monetary_totals"]["line_extension_amount"] = $rowComprobante['totalBruto'];
        $documento["legal_monetary_totals"]["tax_exclusive_amount"] = $rowComprobante['impuestoBase'];
        $documento["legal_monetary_totals"]["payable_amount"] = $rowComprobante['totalNeto'];

        $response = curl_post($url, json_encode($documento), $rowUsuarioFE['token'], $rowUsuarioFE['password']);
      } else {
        // error - no tiene detalles del documento
        $response['error'] = "documento sin detalle, no se puede procesar";
      }
    } else {
      // error - no existe el documento
      $response['error'] = "No existe el documento";
    }
  } else {
    // error - no tiene usuario FE
    $response['error'] = "Este usuario no esta habilitado para realizar la petición";
  }

  if (is_array($response)) {
    $response = json_encode($response, JSON_PRETTY_PRINT);
  }

  $decoded_response = json_decode($response, true);
}
