<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once FCPATH . 'vendorX/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;


class s_controller_adjust extends MY_Controller
{

  public function index()

  {
    $header_cols = ['Buyer', 'IDP', 'Date', 'Color', 'Size', 'Line', 'Part', 'Reason', 'Qty', 'Employee'];
    $datatable_cols = ['Buyer', 'IDP', 'Date', 'Color', 'Size', 'Line', 'Part', 'Reason', 'Qty', 'empl'];

    $header_cols2 = ['Buyer', 'Date', 'IDP', 'Line', 'Qty Hasil', 'Qty Defect', 'Part'];
    $datatable_cols2 = ['Buyer', 'Date', 'IDP', 'Line', 'Finish_Qty', 'Ruler_Qty', 'Part'];

    $data = [
      'judul'            => 'Defect Steam(DS)',
      'konten'           => 'abaydev_view/Steam_view_Adjust',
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
      'Buyer'      => $this->input->post('Buyer', TRUE) ?: '',
      'start_date' => $this->input->post('Start_Date', TRUE) ?: '',
      'end_date'   => $this->input->post('End_Date', TRUE) ?: '',
      'Mode'       => 3,
      'defect'     => $this->input->post('defect', TRUE) ?: ''
    ];

    $raw = $this->Global_model->api_postt(API_DEFECT_STEAM, $params);

    if (empty($raw->data)) {
      echo json_encode(['data' => [], 'parts' => []]);
      return;
    }

    $pivot = [];
    $activePartsList = []; // Pindahkan ke sini agar scope-nya luas

    foreach ($raw->data as $r) {
      $key = $r->Buyer . '|' . $r->Date . '|' . $r->IDP;

      if (!isset($pivot[$key])) {
        $pivot[$key] = [
          'Buyer'      => $r->Buyer,
          'Date'       => $r->Date,
          'IDP'        => $r->IDP,
          'Line'       => [],
          'Finish_Qty' => (int)$r->Finish_Qty,
          'Ruler_Qty'  => 0,
          'TTL_Defect2_plus'  => 0,
          'TTL_Defect2_minus' => 0,
          'Jelek'      => 0,
          'parts'      => []
        ];
      }

      if (!empty($r->Line) && !in_array($r->Line, $pivot[$key]['Line'])) {
        $pivot[$key]['Line'][] = $r->Line;
      }

      $qty = (int)$r->Ruler_Qty;
      $pivot[$key]['Ruler_Qty'] += $qty;

      $part   = trim($r->Part);
      $reason = trim($r->Reason);

      if ($part !== '') {
        // 🔥 POIN PENTING 1: Tandai part sebagai aktif saat data asli ditemukan (sebelum adjustment)
        if (!in_array($part, $activePartsList)) {
          $activePartsList[] = $part;
        }

        if (!isset($pivot[$key]['parts'][$part])) {
          $pivot[$key]['parts'][$part] = ['plus' => 0, 'minus' => 0];
        }
        if ($reason === 'Besar') {
          $pivot[$key]['parts'][$part]['plus'] += $qty;
          $pivot[$key]['TTL_Defect2_plus'] += $qty;
        } elseif ($reason === 'Kecil') {
          $pivot[$key]['parts'][$part]['minus'] += $qty;
          $pivot[$key]['TTL_Defect2_minus'] += $qty;
        }
      }

      if ($reason === 'Jelek') {
        $pivot[$key]['Jelek'] += $qty;
      }
    }

    $outputData = [];
    // Kita tidak perlu lagi $parts = [] karena sudah pakai $activePartsList

    foreach ($pivot as $row) {
      $max_allowed = floor($row['Finish_Qty'] * 0.015);
      $row['is_adjusted'] = false;

      if ($row['Ruler_Qty'] > $max_allowed && $row['Ruler_Qty'] > 0) {
        $row['is_adjusted'] = true;
        $old_total = $row['Ruler_Qty'];
        $new_total = max(0, (int)$max_allowed);
        $row['Ruler_Qty'] = $new_total;

        if ($old_total > 0) {
          $ratio = $new_total / $old_total;

          $row['TTL_Defect2_plus']  = (int)floor($row['TTL_Defect2_plus'] * $ratio);
          $row['TTL_Defect2_minus'] = (int)floor($row['TTL_Defect2_minus'] * $ratio);
          $row['Jelek']             = (int)floor($row['Jelek'] * $ratio);

          $current_sum = $row['TTL_Defect2_plus'] + $row['TTL_Defect2_minus'] + $row['Jelek'];
          $diff = $row['Ruler_Qty'] - $current_sum;

          if ($diff > 0) {
            if ($row['TTL_Defect2_plus'] >= $row['TTL_Defect2_minus'] && $row['TTL_Defect2_plus'] >= $row['Jelek']) {
              $row['TTL_Defect2_plus'] += $diff;
            } elseif ($row['TTL_Defect2_minus'] >= $row['Jelek']) {
              $row['TTL_Defect2_minus'] += $diff;
            } else {
              $row['Jelek'] += $diff;
            }
          }

          foreach ($activePartsList as $p) {
            if (isset($row['parts'][$p])) {
              $row['parts'][$p]['plus']  = (int)floor($row['parts'][$p]['plus'] * $ratio);
              $row['parts'][$p]['minus'] = (int)floor($row['parts'][$p]['minus'] * $ratio);
            }
          }

          $this->syncDetailToTotal($row, $activePartsList, 'plus', 'TTL_Defect2_plus');
          $this->syncDetailToTotal($row, $activePartsList, 'minus', 'TTL_Defect2_minus');
        }
      }

      $flat = [
        'Buyer'             => $row['Buyer'],
        'Date'              => $row['Date'],
        'IDP'               => $row['IDP'],
        'Line'              => implode(', ', $row['Line']),
        'Finish_Qty'        => $row['Finish_Qty'],
        'Ruler_Qty'         => $row['Ruler_Qty'],
        'TTL_Defect2_plus'  => $row['TTL_Defect2_plus'],
        'TTL_Defect2_minus' => $row['TTL_Defect2_minus'],
        'Jelek'             => $row['Jelek'],
        'is_adjusted'       => $row['is_adjusted']
      ];

      // 🔥 POIN PENTING 2: Iterasi berdasarkan list part yang aktif dari awal
      foreach ($activePartsList as $p) {
        $plusVal  = $row['parts'][$p]['plus'] ?? 0;
        $minusVal = $row['parts'][$p]['minus'] ?? 0;

        // Masukkan ke data flat. Walaupun 0, part ini akan tetap muncul sebagai kolom.
        $flat[$p . '_plus']  = $plusVal;
        $flat[$p . '_minus'] = $minusVal;
      }
      $outputData[] = $flat;
    }

    sort($activePartsList);
    echo json_encode(['data' => $outputData, 'parts' => $activePartsList]);
  }

  /**
   * Helper untuk memastikan jumlah detail parts sama dengan total kategorinya
   */
  private function syncDetailToTotal(&$row, $parts, $type, $totalKey)
  {
    $sum = 0;
    foreach ($parts as $p) {
      $sum += $row['parts'][$p][$type] ?? 0;
    }

    $diff = $row[$totalKey] - $sum; // Nilai negatif berarti kelebihan dan harus dikurangi

    if ($diff < 0) {
      // Daftar part yang diprioritaskan untuk TIDAK dikurangi (dikurangi paling akhir)
      $priorityParts = [
        "Lebar Bahu",
        "Lebar Bawah",
        "Lebar Dada",
        "Lebar Kerah",
        "Panjang Badan",
        "Panjang Tangan"
      ];

      $absDiff = abs($diff);

      // --- TAHAP 1: Kurangi dari part yang BUKAN prioritas ---
      foreach ($parts as $p) {
        if (!in_array($p, $priorityParts)) {
          if (isset($row['parts'][$p][$type]) && $row['parts'][$p][$type] > 0) {
            $canReduce = $row['parts'][$p][$type];
            $reduction = min($canReduce, $absDiff);

            $row['parts'][$p][$type] -= $reduction;
            $absDiff -= $reduction;
          }
        }
        if ($absDiff <= 0) break;
      }

      // --- TAHAP 2: Jika masih ada sisa diff, baru kurangi dari part prioritas ---
      if ($absDiff > 0) {
        foreach ($parts as $p) {
          if (in_array($p, $priorityParts)) {
            if (isset($row['parts'][$p][$type]) && $row['parts'][$p][$type] > 0) {
              $canReduce = $row['parts'][$p][$type];
              $reduction = min($canReduce, $absDiff);

              $row['parts'][$p][$type] -= $reduction;
              $absDiff -= $reduction;
            }
          }
          if ($absDiff <= 0) break;
        }
      }
    } elseif ($diff > 0) {
      // Jika diff positif (kekurangan qty), tambahkan ke part mana saja yang tersedia (logika awal)
      foreach ($parts as $p) {
        if (isset($row['parts'][$p]) && ($row['parts'][$p][$type] > 0)) {
          $row['parts'][$p][$type] += $diff;
          break;
        }
      }
    }
  }

  public function data_tab1()
  {
    $IDP        = $this->input->post('IDP', TRUE) ?: '';
    $Start_Date = $this->input->post('Start_Date', TRUE) ?: '';
    $End_Date   = $this->input->post('End_Date', TRUE) ?: '';
    $Mode   = $this->input->post('Mode', TRUE) ?: '';
    $defect   = 0;

    $params = [
      'IDP'        => $IDP,
      'start_date' => $Start_Date,
      'end_date'   => $End_Date,
      'Mode'       => $Mode,
      'defect'     => $defect
    ];

    $query = $this->Global_model->api_postt(API_DEFECT_STEAM, $params);

    echo json_encode($query);
  }


  public function print()
  {
    $data = [
      'po_number'  => $this->input->post('po', TRUE),
      'thead'      => $this->input->post('thead'), // Menerima HTML utuh
      'tbody'      => $this->input->post('tbody'), // Menerima HTML utuh
      'start_date' => $this->input->post('start_date', TRUE),
      'end_date'   => $this->input->post('end_date', TRUE),
    ];

    $this->load->view('abay_dev/print_df', $data);
  }

  public function export_excel()
  {
    $reportName = $this->input->post('report', true);
    $theadHtml  = $this->input->post('thead', false);
    $tbodyHtml  = $this->input->post('tbody', false);

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $dom = new DOMDocument();
    libxml_use_internal_errors(true);

    /* --- 1. PARSE THEAD (HEADER) --- */
    $dataStartRow = 1;
    if (!empty($theadHtml)) {
      // Menggunakan bantuan XML encoding agar karakter khusus tidak berantakan
      $dom->loadHTML('<?xml encoding="utf-8"?>' . $theadHtml);
      $rows = $dom->getElementsByTagName('tr');
      $currentRow = 1;

      foreach ($rows as $tr) {
        $currentCol = 1;
        foreach ($tr->getElementsByTagName('th') as $th) {
          // Cari cell yang benar-benar kosong (menghindari tabrakan dengan merge sebelumnya)
          while ($sheet->getCellByColumnAndRow($currentCol, $currentRow)->getValue() !== null) {
            $currentCol++;
          }

          $value = trim($th->nodeValue);
          $colspan = $th->getAttribute('colspan') ?: 1;
          $rowspan = $th->getAttribute('rowspan') ?: 1;

          $sheet->setCellValueByColumnAndRow($currentCol, $currentRow, $value);

          // Eksekusi Merge jika ada colspan/rowspan
          if ($colspan > 1 || $rowspan > 1) {
            $startCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($currentCol);
            $endCol   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($currentCol + $colspan - 1);
            $sheet->mergeCells("{$startCol}{$currentRow}:{$endCol}" . ($currentRow + $rowspan - 1));
          }
          $currentCol += $colspan;
        }

        // SET AUTO HEIGHT: Agar tinggi baris mengikuti teks yang tertekuk (wrap)
        $sheet->getRowDimension($currentRow)->setRowHeight(-1);
        $currentRow++;
      }
      $dataStartRow = $currentRow;
    }

    /* --- 2. PARSE TBODY (ISI DATA) --- */
    if (!empty($tbodyHtml)) {
      $domBody = new DOMDocument();
      $domBody->loadHTML('<?xml encoding="utf-8"?>' . $tbodyHtml);
      $bodyRows = $domBody->getElementsByTagName('tr');

      $rIdx = $dataStartRow;
      foreach ($bodyRows as $tr) {
        $cIdx = 1;
        foreach ($tr->getElementsByTagName('td') as $td) {
          $val = trim($td->nodeValue);
          $cleanVal = str_replace([',', '%'], '', $val);

          // Simpan sebagai angka jika memang numerik (supaya bisa dihitung di Excel)
          if (is_numeric($cleanVal) && $val !== '') {
            $sheet->setCellValueByColumnAndRow($cIdx, $rIdx, (float)$cleanVal);
          } else {
            $sheet->setCellValueByColumnAndRow($cIdx, $rIdx, $val);
          }
          $cIdx++;
        }
        // Auto height juga untuk baris data
        $sheet->getRowDimension($rIdx)->setRowHeight(-1);
        $rIdx++;
      }
    }

    /* --- 3. FINAL STYLING & FORMATTING --- */
    $lastColStr = $sheet->getHighestColumn();
    $lastColIdx = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::columnIndexFromString($lastColStr);
    $lastRowIdx = $sheet->getHighestRow();

    // Styling Global: Border, WrapText, dan Center
    $sheet->getStyle("A1:{$lastColStr}{$lastRowIdx}")->applyFromArray([
      'borders' => [
        'allBorders' => [
          'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          'color' => ['argb' => 'FF000000'],
        ],
      ],
      'alignment' => [
        'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
        'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
        'wrapText'   => true, // Kunci agar teks tidak memanjang keluar cell
      ],
    ]);

    // Styling Khusus Header (Font 10, Bold, Warna Background)
    $headerRange = "A1:{$lastColStr}" . ($dataStartRow - 1);
    $sheet->getStyle($headerRange)->applyFromArray([
      'font' => ['bold' => true, 'size' => 10],
      'fill' => [
        'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
        'startColor' => ['argb' => 'FFE9E9E9']
      ],
    ]);

    // Mengatur Lebar Kolom
    $fixedWidths = [
      1 => 30, // Buyer
      2 => 30, // Date
      3 => 35, // IDP
      4 => 40, // Line
      5 => 15, // Qty Inspection
      6 => 15, // Qty Defect
      7 => 25, // Percentage
    ];

    for ($i = 1; $i <= $lastColIdx; $i++) {
      $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($i);
      // Untuk kolom dinamis (Defect Ukuran), set lebar minimal 10 agar teks "WAIST WIDTH" punya ruang
      $sheet->getColumnDimension($colLetter)->setWidth($fixedWidths[$i] ?? 20);
    }

    // Freeze Pane: Header tetap terlihat saat di-scroll
    $sheet->freezePane('A' . $dataStartRow);

    // RE-CALCULATE AUTO HEIGHT: Memastikan ulang semua baris header rapi setelah semua style masuk
    for ($r = 1; $r < $dataStartRow; $r++) {
      $sheet->getRowDimension($r)->setRowHeight(-1);
    }

    /* --- 4. OUTPUT --- */
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    ob_start();
    $writer->save('php://output');
    $binary = ob_get_clean();

    echo json_encode([
      'enbinary' => base64_encode($binary),
      'file_name' => ($reportName ?: 'Report_Export') . '.xlsx'
    ]);
  }


  public function export_excel_multisheet()
  {
    $reportName = $this->input->post('report', true);
    $sheetsData = json_decode($this->input->post('sheets', false), true);

    if (empty($sheetsData)) return;

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $spreadsheet->removeSheetByIndex(0);

    foreach ($sheetsData as $s) {
      $sheet = $spreadsheet->createSheet();
      $sheet->setTitle($s['name']);

      $dom = new DOMDocument();
      libxml_use_internal_errors(true);
      $dom->loadHTML('<?xml encoding="utf-8"?>' . $s['thead'] . $s['tbody']);

      $currentRow = 1;
      $rows = $dom->getElementsByTagName('tr');

      foreach ($rows as $tr) {
        $currentCol = 1;
        foreach ($tr->childNodes as $node) {
          if ($node->nodeName == 'th' || $node->nodeName == 'td') {
            // Skip jika cell sudah diisi oleh merge (rowspan)
            while (
              $sheet->getCellByColumnAndRow($currentCol, $currentRow)->getMergeRange() &&
              $sheet->getCellByColumnAndRow($currentCol, $currentRow)->getValue() === null
            ) {
              $currentCol++;
            }

            $value = trim($node->nodeValue);
            $sheet->setCellValueByColumnAndRow($currentCol, $currentRow, $value);

            $colspan = $node->hasAttribute('colspan') ? (int)$node->getAttribute('colspan') : 1;
            $rowspan = $node->hasAttribute('rowspan') ? (int)$node->getAttribute('rowspan') : 1;

            if ($colspan > 1 || $rowspan > 1) {
              $startCol = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($currentCol);
              $endCol   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($currentCol + $colspan - 1);
              $sheet->mergeCells("{$startCol}{$currentRow}:{$endCol}" . ($currentRow + $rowspan - 1));
            }
            $currentCol += $colspan;
          }
        }
        $currentRow++;
      }

      // --- STYLING ---
      $lastColStr = $sheet->getHighestColumn();
      $lastRowIdx = $sheet->getHighestRow();

      // 1. All Borders & Alignment
      $sheet->getStyle("A1:{$lastColStr}{$lastRowIdx}")->applyFromArray([
        'borders' => [
          'allBorders' => [
            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
          ]
        ],
        'alignment' => [
          'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
          'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
          'wrapText' => true
        ]
      ]);

      // 2. Header Style (Baris 1-3)
      $sheet->getStyle("A1:{$lastColStr}3")->getFont()->setBold(true);
      $sheet->getStyle("A1:{$lastColStr}3")->getFill()
        ->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
        ->getStartColor()->setARGB('FFE0E0E0');

      // 3. Widths
      $sheet->getColumnDimension('D')->setWidth(30); // Kolom Line
      foreach (range('A', 'C') as $c) $sheet->getColumnDimension($c)->setWidth(15);
    }

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    ob_start();
    $writer->save('php://output');
    $binary = ob_get_clean();

    echo json_encode([
      'enbinary' => base64_encode($binary),
      'file_name' => $reportName . '.xlsx'
    ]);
  }


  public function export_excel_native()
  {
    $data         = json_decode($this->input->post('data'), true);
    $extraReasons = json_decode($this->input->post('extraReasons'), true);
    $parts        = json_decode($this->input->post('parts'), true);

    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $partsChunks = array_chunk($parts, 5);

    $excelWidths = [
      1 => 15,
      2 => 13,
      3 => 16,
      4 => 25,
      5 => 11,
      6 => 9,
      7 => 13,
    ];

    foreach ($partsChunks as $sheetIndex => $partsChunk) {
      $sheet = ($sheetIndex === 0) ? $spreadsheet->getActiveSheet() : $spreadsheet->createSheet();
      $sheet->setTitle('Defect ' . ($sheetIndex + 1));

      $col = 1;

      // ================= FIXED HEADER (Baris 1-3) =================
      $fixedHeaders = ['Buyer', 'Date', 'IDP', 'Line', 'Qty Inspection', 'Qty Defect', 'Percentage (%)'];
      foreach ($fixedHeaders as $header) {
        $sheet->setCellValueByColumnAndRow($col, 1, $header);
        $sheet->mergeCellsByColumnAndRow($col, 1, $col, 3);
        $sheet->getColumnDimensionByColumn($col)->setWidth($excelWidths[$col] ?? 11);
        $col++;
      }

      // ================= DEFECT GROUP HEADER =================
      $defectStart = $col;
      $defectSpan  = 5 + count($extraReasons);
      $sheet->setCellValueByColumnAndRow($defectStart, 1, 'Defect');
      $sheet->mergeCellsByColumnAndRow($defectStart, 1, $defectStart + $defectSpan - 1, 1);

      $sheet->setCellValueByColumnAndRow($defectStart, 2, 'Ukuran Qty');
      $sheet->mergeCellsByColumnAndRow($defectStart, 2, $defectStart + 1, 2);

      $sheet->setCellValueByColumnAndRow($defectStart + 2, 2, 'Ukuran (%)');
      $sheet->mergeCellsByColumnAndRow($defectStart + 2, 2, $defectStart + 3, 2);

      $sheet->setCellValueByColumnAndRow($defectStart + 4, 2, 'Jelek');
      $sheet->mergeCellsByColumnAndRow($defectStart + 4, 2, $defectStart + 4, 3);

      $sheet->setCellValueByColumnAndRow($defectStart, 3, '(+)');
      $sheet->setCellValueByColumnAndRow($defectStart + 1, 3, '(-)');
      $sheet->setCellValueByColumnAndRow($defectStart + 2, 3, '(+)');
      $sheet->setCellValueByColumnAndRow($defectStart + 3, 3, '(-)');

      for ($i = 0; $i <= 4; $i++) {
        $sheet->getColumnDimensionByColumn($defectStart + $i)->setWidth(8);
      }

      $maxHeightRow2 = 0;

      // ================= EXTRA REASONS =================
      $c = $defectStart + 5;
      foreach ($extraReasons as $reason) {
        $sheet->setCellValueByColumnAndRow($c, 2, $reason);
        $sheet->mergeCellsByColumnAndRow($c, 2, $c, 3);
        $sheet->getColumnDimensionByColumn($c)->setWidth(13);

        $wrapped = wordwrap($reason, 12, "\n", true);
        $lineCnt = substr_count($wrapped, "\n") + 1;
        $height  = ($lineCnt * 13.5) + 6;
        $maxHeightRow2 = max($maxHeightRow2, $height);
        $c++;
      }

      // ================= DEFECT UKURAN =================
      $sheet->setCellValueByColumnAndRow($c, 1, 'Defect Ukuran');
      $sheet->mergeCellsByColumnAndRow($c, 1, $c + (count($partsChunk) * 2) - 1, 1);

      foreach ($partsChunk as $p) {
        $label = ucfirst(strtolower($p));
        $sheet->setCellValueByColumnAndRow($c, 2, $label);
        $sheet->mergeCellsByColumnAndRow($c, 2, $c + 1, 2);
        $sheet->setCellValueByColumnAndRow($c, 3, '(+)');
        $sheet->setCellValueByColumnAndRow($c + 1, 3, '(-)');

        $sheet->getColumnDimensionByColumn($c)->setWidth(12);
        $sheet->getColumnDimensionByColumn($c + 1)->setWidth(12);

        $wrapped = wordwrap($p, 15, "\n", true);
        $lineCnt = substr_count($wrapped, "\n") + 1;
        $height  = ($lineCnt * 13.5) + 6;
        $maxHeightRow2 = max($maxHeightRow2, $height);
        $c += 2;
      }

      // ================= SET TINGGI BARIS =================
      $sheet->getRowDimension(1)->setRowHeight(-1);
      $sheet->getRowDimension(2)->setRowHeight($maxHeightRow2);
      $sheet->getRowDimension(3)->setRowHeight(18);

      // ================= ISI DATA =================
      $row = 4;
      foreach ($data as $d) {
        $dCol = 1;
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Buyer'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Date'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['IDP'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Line'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, (float)($d['Finish_Qty'] ?? 0));
        $sheet->setCellValueByColumnAndRow($dCol++, $row, (float)($d['Ruler_Qty'] ?? 0));
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Presentase'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['TTL_Defect2_plus'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['TTL_Defect2_minus'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Defect_Presentase_plus'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Defect_Presentase_minus'] ?? '');
        $sheet->setCellValueByColumnAndRow($dCol++, $row, $d['Jelek'] ?? '');

        foreach ($extraReasons as $r) {
          $sheet->setCellValueByColumnAndRow($dCol++, $row, $d[$r] ?? '');
        }
        foreach ($partsChunk as $p) {
          $sheet->setCellValueByColumnAndRow($dCol++, $row, $d[$p . '_plus'] ?? '');
          $sheet->setCellValueByColumnAndRow($dCol++, $row, $d[$p . '_minus'] ?? '');
        }
        $sheet->getRowDimension($row)->setRowHeight(-1);
        $row++;
      }

      // ================= PRINT SETUP & FOOTER =================
      $lastCol = $sheet->getHighestColumn();
      $lastRow = $sheet->getHighestRow();

      // Repeat Header baris 1 s/d 3
      $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(1, 3);

      // Setting Footer Nomor Halaman (Page &P of &N)
      // &P = Halaman saat ini, &N = Total Halaman
      $sheet->getHeaderFooter()->setOddFooter('&CPage &P of &N');

      // Page Layout
      $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
      $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
      $sheet->getPageSetup()->setFitToWidth(1);
      $sheet->getPageSetup()->setFitToHeight(0);

      $sheet->freezePane('A4');

      // Global Style
      $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
        'borders' => ['allBorders' => ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]],
        'alignment' => [
          'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
          'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
          'wrapText'   => true,
        ],
      ]);

      $sheet->getStyle("A1:{$lastCol}3")->applyFromArray([
        'font' => ['bold' => true, 'size' => 12],
        'fill' => [
          'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
          'startColor' => ['rgb' => 'E9E9E9']
        ],
      ]);

      $sheet->getStyle("A4:{$lastCol}{$lastRow}")->getFont()->setSize(12);
      $sheet->getStyle("E4:F{$lastRow}")->getNumberFormat()->setFormatCode('#,##0');
      $sheet->getStyle("E4:G{$lastRow}")->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_RIGHT);
    }

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    ob_start();
    $writer->save('php://output');
    $binary = ob_get_clean();

    echo json_encode([
      'enbinary'  => base64_encode($binary),
      'file_name' => 'Report_Defect_Final_Print.xlsx'
    ]);
  }

  private function smartWrapHeader($text, $colWidth, $paddingChar = 1)
  {
    // Estimasi maksimal karakter yg masih muat 1 baris
    $maxChar = max(1, floor($colWidth * 1.25) - $paddingChar);

    // Masih muat → jangan wrap
    if (mb_strlen($text) <= $maxChar) {
      return [$text, 1];
    }

    // Baru wrap kalau benar-benar overflow
    $wrapped = wordwrap($text, $maxChar, "\n", true);
    $lines   = substr_count($wrapped, "\n") + 1;

    return [$wrapped, $lines];
  }
}
