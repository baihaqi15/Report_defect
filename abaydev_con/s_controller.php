<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once FCPATH . 'vendorX/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class s_controller extends MY_Controller
{

  public function index()

  {
    $header_cols = ['Buyer', 'IDP', 'Date', 'Color', 'Size', 'Line', 'Part', 'Reason', 'Qty', 'Employee'];
    $datatable_cols = ['Buyer', 'IDP', 'Date', 'Color', 'Size', 'Line', 'Part', 'Reason', 'Qty', 'empl'];

    $header_cols2 = ['Buyer', 'Date', 'IDP', 'Line', 'Qty Hasil', 'Qty Defect', 'Part'];
    $datatable_cols2 = ['Buyer', 'Date', 'IDP', 'Line', 'Finish_Qty', 'Ruler_Qty', 'Part'];

    $data = [
      'judul'            => 'Defect Steam(DS) - actual',
      'konten'           => 'abaydev_view/Steam_view',
      'header_cols'      => $header_cols,
      'datatable_cols'   => $datatable_cols,
      'header_cols2' => $header_cols2,
      'datatable_cols2' => $datatable_cols2,
      'dev'              => 8,
    ];

    $this->load->view('v_index', $data);
  }




  public function data_tab2()
  {
    $params = [
      'IDP'        => $this->input->post('IDP', TRUE) ?: '',
      'Buyer'        => $this->input->post('Buyer', TRUE) ?: '',
      'start_date' => $this->input->post('Start_Date', TRUE) ?: '',
      'end_date'   => $this->input->post('End_Date', TRUE) ?: '',
      'Mode'       => 3
    ];

    $raw = $this->Global_model->api_postt(API_DEFECT_STEAM, $params);

    if (empty($raw->data)) {
      echo json_encode(['data' => [], 'parts' => []]);
      return;
    }

    $pivot = [];
    $parts = [];

    foreach ($raw->data as $r) {

      $key = $r->Buyer . '|' . $r->Date . '|' . $r->IDP;

      if (!isset($pivot[$key])) {
        $pivot[$key] = [
          'Buyer'      => $r->Buyer,
          'Date'       => $r->Date,
          'IDP'        => $r->IDP,
          'Line'       => [],
          'Finish_Qty' => 0,
          'Ruler_Qty'  => 0,
          'Jelek'      => 0,
          'parts'      => []
        ];
      }

      /* ===============================
         * LINE (MULTI VALUE)
         * =============================== */
      if (!empty($r->Line) && !in_array($r->Line, $pivot[$key]['Line'])) {
        $pivot[$key]['Line'][] = $r->Line;
      }

      /* ===============================
         * TOTAL QTY
         * =============================== */
      $pivot[$key]['Finish_Qty'] = (int)$r->Finish_Qty;
      $pivot[$key]['Ruler_Qty'] += (int)$r->Ruler_Qty;

      /* ===============================
         * PART DINAMIS
         * =============================== */
      $part   = trim($r->Part);
      $reason = trim($r->Reason);
      $qty    = (int)$r->Ruler_Qty;

      if ($part !== '') {

        // kumpulkan part unik (hanya yang punya data)
        if (!in_array($part, $parts)) {
          $parts[] = $part;
        }

        // init part
        if (!isset($pivot[$key]['parts'][$part])) {
          $pivot[$key]['parts'][$part] = [
            'plus'  => 0, // Besar
            'minus' => 0  // Kecil
          ];
        }

        if ($reason === 'Besar') {
          $pivot[$key]['parts'][$part]['plus'] += $qty;
          $pivot[$key]['TTL_Defect2_plus'] += $qty; // Tambah ke total global (+)
        } elseif ($reason === 'Kecil') {
          $pivot[$key]['parts'][$part]['minus'] += $qty;
          $pivot[$key]['TTL_Defect2_minus'] += $qty; // Tambah ke total global (-)
        }
      }

      /* ===============================
         * JELEK (GLOBAL)
         * =============================== */
      if ($reason === 'Jelek') {
        $pivot[$key]['Jelek'] += $qty;
      }
    }

    /* ===============================
     * FLATTEN DATA (UNTUK HANDSONTABLE)
     * =============================== */
    $outputData = [];

    foreach ($pivot as $row) {

      $flat = [
        'Buyer'      => $row['Buyer'],
        'Date'       => $row['Date'],
        'IDP'        => $row['IDP'],
        'Line'       => implode(', ', $row['Line']),
        'Finish_Qty' => $row['Finish_Qty'],
        'Ruler_Qty'  => $row['Ruler_Qty'],
        'TTL_Defect2_plus'  => $row['TTL_Defect2_plus'],  // Kolom baru
        'TTL_Defect2_minus' => $row['TTL_Defect2_minus'], // Kolom baru
        'Jelek'      => $row['Jelek']
      ];

      foreach ($parts as $p) {
        $flat[$p . '_plus']  = $row['parts'][$p]['plus']  ?? 0;
        $flat[$p . '_minus'] = $row['parts'][$p]['minus'] ?? 0;
      }

      $outputData[] = $flat;
    }

    echo json_encode([
      'data'  => $outputData,
      'parts' => $parts
    ]);
  }

  public function data_tab1()
  {
    $IDP        = $this->input->post('IDP', TRUE) ?: '';
    $Start_Date = $this->input->post('Start_Date', TRUE) ?: '';
    $End_Date   = $this->input->post('End_Date', TRUE) ?: '';
    $Mode   = $this->input->post('Mode', TRUE) ?: '';

    $params = [
      'IDP'        => $IDP,
      'start_date' => $Start_Date,
      'end_date'   => $End_Date,
      'Mode'       => $Mode
    ];

    $query = $this->Global_model->api_postt(API_DEFECT_STEAM, $params);

    echo json_encode($query);
  }


  public function print($prod = null)
  {
    // Ambil data dari AJAX
    $po_number = $this->input->post('po', TRUE) ?? '';
    $thead     = $this->input->post('thead') ?? '';
    $tbody     = $this->input->post('tbody') ?? '';
    $Start_Date     = $this->input->post('Start_Date') ?? '';
    $End_Date     = $this->input->post('End_Date') ?? '';

    // Kirim data ke view
    $data = array(
      'po_number' => $po_number,
      'thead'     => $thead,
      'tbody'     => $tbody,
      'start_date' => $Start_Date,
      'end_date'  => $End_Date
    );

    // Return HTML view
    echo $this->load->view('abay_dev/print_df', $data, true);
  }

  public function export_excel()
  {
    $reportName = $this->input->post('report', true);
    $theadHtml  = $this->input->post('thead', false);
    $tbodyHtml  = $this->input->post('tbody', false);

    /* ================================================
       1. PARSE HEADER
    ================================================= */
    $headers = [];
    if (!empty($theadHtml)) {
      $dom = new DOMDocument();
      libxml_use_internal_errors(true);
      $dom->loadHTML('<?xml encoding="utf-8"?>' . $theadHtml);

      foreach ($dom->getElementsByTagName('th') as $th) {

        // Ambil HTML inner
        $html = $dom->saveHTML($th);

        // Ubah <br> jadi newline
        $html = preg_replace('/<br\s*\/?>/i', "\n", $html);

        // Hilangkan tag HTML lain
        $text = trim(strip_tags($html));

        // Bersihkan newline berlebih
        $text = preg_replace("/\r|\n{2,}/", "\n", $text);

        $headers[] = $text;
      }
    }

    /* ================================================
       2. PARSE BODY
    ================================================= */
    $rows = [];
    if (!empty($tbodyHtml)) {
      $dom = new DOMDocument();
      libxml_use_internal_errors(true);
      $dom->loadHTML('<?xml encoding="utf-8"?>' . $tbodyHtml);

      foreach ($dom->getElementsByTagName('tr') as $tr) {
        $rowData = [];
        foreach ($tr->getElementsByTagName('td') as $td) {
          $rowData[] = trim($td->textContent);
        }
        if (!empty($rowData)) $rows[] = $rowData;
      }
    }

    /* ================================================
       3. BUILD SPREADSHEET
    ================================================= */
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    /* --------------------------------------------
       Tulis Header
    -------------------------------------------- */
    $colIndex = 1;
    foreach ($headers as $h) {
      $sheet->setCellValueByColumnAndRow($colIndex, 1, $h);
      $colIndex++;
    }

    $lastCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex(count($headers));

    /* ================================================
       4. HITUNG TINGGI HEADER ADAPTIF
    ================================================= */
    $maxHeight = 20; // minimal

    foreach ($headers as $h) {

      $lines = explode("\n", $h);

      // cari string terpanjang
      $longest = 0;
      foreach ($lines as $l) {
        $len = strlen($l);
        if ($len > $longest) $longest = $len;
      }

      // Excel muat ± 22 char per baris pada width 25–30
      $wrapLines = ceil($longest / 22);

      // total baris = newline + wrap-auto
      $totalLines = count($lines) + $wrapLines - 1;

      $height = $totalLines * 18;

      if ($height > $maxHeight) {
        $maxHeight = $height;
      }
    }

    // set header height
    $sheet->getRowDimension(1)->setRowHeight($maxHeight);

    // Style header
    $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
      'font' => ['bold' => true],
      'alignment' => [
        'wrapText' => true,
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER
      ]
    ]);

    /* ================================================
       5. TULIS DATA BARIS
    ================================================= */
    $rowNum = 2;
    foreach ($rows as $r) {
      $col = 1;
      foreach ($r as $value) {
        $sheet->setCellValueByColumnAndRow($col, $rowNum, $value);
        $col++;
      }
      $rowNum++;
    }

    /* ================================================
       6. SET COLUMN WIDTH
    ================================================= */

    $staticWidths = [
      'Buyer'      => 16,
      'IDP'        => 14,
      'Date'       => 12,
      'Line'       => 30,
      'Finish_Qty' => 10,
      'Ruler_Qty'  => 10,
    ];

    $excelColIndex = 1;
    foreach ($headers as $headerName) {

      $excelCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($excelColIndex);

      if (isset($staticWidths[$headerName])) {
        $sheet->getColumnDimension($excelCol)->setAutoSize(false);
        $sheet->getColumnDimension($excelCol)->setWidth($staticWidths[$headerName]);
      } else {
        // Kolom dinamis PART
        $sheet->getColumnDimension($excelCol)->setAutoSize(false);
        $sheet->getColumnDimension($excelCol)->setWidth(18); // ini yang bikin wrap bagus
      }

      $excelColIndex++;
    }

    $sheet->setAutoFilter("A1:{$lastCol}1");

    /* ================================================
   7B. APPLY BORDER KE SEMUA SEL
================================================ */
    $lastRow = $rowNum - 1;

    // Border tipis untuk semua sel
    $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color'       => ['argb' => 'FF000000']
        ]
      ]
    ]);

    // Border tebal khusus header
    $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_MEDIUM,
          'color'       => ['argb' => 'FF000000']
        ]
      ]
    ]);

    /* ================================================
   8. OUTPUT BASE64 KE AJAX
================================================ */
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    ob_start();
    $writer->save('php://output');
    $binary = ob_get_clean();

    echo json_encode([
      'status'    => 'success',
      'enbinary'  => base64_encode($binary),
      'file_name' => $reportName . '.xlsx'
    ]);
  }
}
