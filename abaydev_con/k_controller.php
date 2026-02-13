<?php
defined('BASEPATH') or exit('No direct script access allowed');

class k_controller extends MY_Controller
{

    public function index()
    {

        $header_cols = ['Buyer', 'IDP', 'Color', 'Main Lot', 'Group', 'Size', 'Line', 'Model', 'Gauge', 'Process', 'Issue', 'Master', 'Recv', 'Min Qty'];
        $datatable_cols = ['xSymbol', 'xPO', 'xMColor', 'xLot', 'xGroup', 'xSize', 'xLINE', 'xModel', 'xGauge', 'xProcess', 'xIQty', 'xMQty', 'xKQty', 'mQty'];
        $header_cols2 = ['IDP', 'Color', 'Main Lot', 'Buyer', 'Size', 'Line', 'Process', 'Qty Master', 'Qty Recv', 'Min Qty'];
        $datatable_cols2 = ['xPO', 'xMColor', 'xLot', 'xSymbol', 'xSize', 'xLINE', 'xProcess', 'xMQty', 'xKQty', 'mQty'];

        $data = [
            'judul'            => 'Knit Production Status (SP)',
            'konten'           => 'abaydev_view/K_view1',
            // 'pPO_filter'       => $po_number,
            'header_cols'      => $header_cols,
            'datatable_cols'   => $datatable_cols,
            'header_cols2' => $header_cols2,
            'datatable_cols2' => $datatable_cols2,
            'dev'              => 8,
            // 'po_search'        => $po_number
        ];

        $this->load->view('v_index', $data);
    }

    public function data_tab1()
    {
        $po_number = $this->input->post('po', TRUE) ?: '';
        $mode = $this->input->post('xMode', TRUE) ?: 1; // Tambahan parameter
        $result_data = [];
        $data = [];

        if (!empty($po_number)) {
            $params = [
                'voeurhuinedvkjhiurehwigudfhigreuih' => 'knit_diff',
                'xPO' => $po_number,
                'xType' => 1
            ];
            $query = $this->Global_model->api_postt(API_Production, $params);
            $result_data = $query->data ?? [];

            if ($mode == 1) {
                $group_primary = [];

                // 1️⃣ Kumpulkan primary dan plaket_lr
                foreach ($result_data as $row) {
                    $key = implode('|', [
                        $row->xSymbol,
                        $row->xPO,
                        $row->xMColor,
                        $row->xLot,
                        $row->xGroup,
                        $row->xSize
                    ]);

                    if ($row->isPrimary == 3) {
                        $group_primary[$key]['primary'] = floatval($row->xKQty);
                    }
                    // if ($row->isPrimary == 2) {
                    //   $group_primary[$key]['plaket_lr'] = floatval($row->xKQty);
                    // }
                }

                // 2️⃣ Hitung mQty dan filter mQty < 0
                foreach ($result_data as &$row) {
                    $key = implode('|', [
                        $row->xSymbol,
                        $row->xPO,
                        $row->xMColor,
                        $row->xLot,
                        $row->xGroup,
                        $row->xSize
                    ]);

                    $primary_qty = $group_primary[$key]['primary'] ?? 0;
                    $plaket_lr = $group_primary[$key]['plaket_lr'] ?? 0;

                    if ($row->isPrimary == 1) {
                        $row->mQty = (floatval($row->xKQty) + $plaket_lr) - $primary_qty;
                    } elseif ($row->isPrimary == 0) {
                        $row->mQty = floatval($row->xKQty) - $primary_qty;
                    }
                }
                unset($row);

                // 3️⃣ Masukkan data mQty < 0
                $column = ['xSymbol', 'xPO', 'xMColor', 'xLot', 'xGroup', 'xSize', 'xLINE', 'xModel', 'xGauge', 'xProcess', 'xIQty', 'xMQty', 'xKQty', 'mQty'];
                foreach ($result_data as $key) {
                    if ($key->mQty < 0) {
                        $arr = [];
                        foreach ($column as $col) {
                            $arr[$col] = $key->$col;
                        }
                        $data[] = $arr;
                    }
                }
            } else if ($mode == 2) {
                $group_primary = [];

                // 1️⃣ Kumpulkan primary dan plaket_lr
                foreach ($result_data as $row) {
                    $key = implode('|', [
                        $row->xSymbol,
                        $row->xPO,
                        $row->xMColor,
                        $row->xLot,
                        $row->xGroup,
                        $row->xSize
                    ]);

                    if ($row->isPrimary == 3) {
                        $group_primary[$key]['primary'] = floatval($row->xKQty);
                    }
                    if ($row->isPrimary == 2) {
                        $group_primary[$key]['plaket_lr'] = floatval($row->xKQty);
                    }
                }

                // 2️⃣ Hitung mQty dan filter mQty < 0
                foreach ($result_data as &$row) {
                    $key = implode('|', [
                        $row->xSymbol,
                        $row->xPO,
                        $row->xMColor,
                        $row->xLot,
                        $row->xGroup,
                        $row->xSize
                    ]);

                    $primary_qty = $group_primary[$key]['primary'] ?? 0;
                    $plaket_lr = $group_primary[$key]['plaket_lr'] ?? 0;

                    if ($row->isPrimary == 1) {
                        $row->mQty = (floatval($row->xKQty) + $plaket_lr) - $primary_qty;
                    } elseif ($row->isPrimary == 0) {
                        $row->mQty = floatval($row->xKQty) - $primary_qty;
                    }
                }
                unset($row);

                // 3️⃣ Masukkan data mQty < 0
                $column = ['xSymbol', 'xPO', 'xMColor', 'xLot', 'xGroup', 'xSize', 'xLINE', 'xModel', 'xGauge', 'xProcess', 'isPrimary', 'xIQty', 'xMQty', 'xKQty', 'mQty'];
                foreach ($result_data as $key) {

                    $arr = [];
                    foreach ($column as $col) {
                        $arr[$col] = property_exists($key, $col) ? $key->$col : 0;
                    }
                    $data[] = $arr;
                }
                unset($row);
            }
        }

        $output = [
            'mode' => $mode,
            'data' => $data,
        ];
        echo json_encode($output);
    }


    public function data_tab2()
    {
        $po_number = $this->input->post('po_number1');
        $mode = $this->input->post('xMode') ?? 1;
        $result_data = [];
        $data_filtered = [];
        $grouped_summary = []; // Hasil grouping akhir

        if (!empty($po_number)) {
            $params = [
                'voeurhuinedvkjhiurehwigudfhigreuih' => 'knit_diff',
                'xPO' => $po_number,
                'xType' => 1
            ];

            // 1️⃣ Ambil Data Awal
            $query = $this->Global_model->api_postt(API_Production, $params);
            $result_data = $query->data ?? [];
            $group_primary = [];

            // ----------------------------------------------------
            // --- A. PERHITUNGAN PRIMARY QTY (HARUS DI SEMUA MODE) ---
            // ----------------------------------------------------

            foreach ($result_data as $row) {
                $key = implode('|', [
                    $row->xSymbol,
                    $row->xPO,
                    $row->xMColor,
                    $row->xLot,
                    $row->xGroup,
                    $row->xSize
                ]);

                if (isset($row->isPrimary) && $row->isPrimary == 3) {
                    $group_primary[$key]['primary'] = ($group_primary[$key]['primary'] ?? 0) + floatval($row->xKQty);
                }
                // if (isset($row->isPrimary) && $row->isPrimary == 2) {
                //   $group_primary[$key]['plaket_lr'] = ($group_primary[$key]['plaket_lr'] ?? 0) + floatval($row->xKQty);
                // }
            }

            // ----------------------------------------------------
            // --- B. HITUNG mQty & GROUPING (TERGANTUNG MODE) ---
            // ----------------------------------------------------
            foreach ($result_data as &$row) {
                $key = implode('|', [
                    $row->xSymbol,
                    $row->xPO,
                    $row->xMColor,
                    $row->xLot,
                    $row->xGroup,
                    $row->xSize
                ]);

                $primary_qty = $group_primary[$key]['primary'] ?? 0;
                $plaket_lr = $group_primary[$key]['plaket_lr'] ?? 0;

                if ($row->isPrimary == 1) {
                    $row->mQty = (floatval($row->xKQty) + $plaket_lr) - $primary_qty;
                } elseif ($row->isPrimary == 0) {
                    $row->mQty = floatval($row->xKQty) - $primary_qty;
                }

                // 🌟 KONDISI FILTER UTAMA DI SINI 🌟
                // Jika Mode 2: $mode == 2 (TRUE) -> Masuk ke grouping (mQty positif, nol, negatif)
                // Jika Mode 1: $mode == 1 (FALSE) -> Hanya masuk jika $row->mQty < 0
                if ($mode == 2 || $row->mQty < 0) {

                    // --- LOGIKA GROUPING ---
                    $found_key = null;
                    $row_lines = array_map('trim', explode(',', $row->xLINE));

                    foreach ($grouped_summary as $key_summary => $summary) {
                        // Cek apakah grup sudah ada (Buyer, PO, Process)
                        if (
                            $summary['Buyer'] === $row->xSymbol &&
                            $summary['xPO'] === $row->xPO &&
                            $summary['xProcess'] === $row->xProcess
                        ) {
                            $existing_lines = array_map('trim', explode(',', $summary['xLINE']));
                            // Cek apakah ada minimal satu line yang sama
                            if (count(array_intersect($existing_lines, $row_lines)) > 0) {
                                $found_key = $key_summary;
                                break;
                            }
                        }
                    }

                    if ($found_key !== null) {
                        // Gabungkan
                        $grouped_summary[$found_key]['mQty_total'] += $row->mQty;
                        $all_lines = array_unique(array_merge(
                            array_map('trim', explode(',', $grouped_summary[$found_key]['xLINE'])),
                            $row_lines
                        ));
                        $grouped_summary[$found_key]['xLINE'] = implode(',', $all_lines);
                    } else {
                        // Buat grup baru
                        $summary_key = uniqid('group_');
                        $grouped_summary[$summary_key] = [
                            'Buyer' => $row->xSymbol,
                            'xPO' => $row->xPO,
                            'xLINE' => $row->xLINE,
                            'xProcess' => $row->xProcess,
                            'mQty_total' => $row->mQty,
                        ];
                    }
                }
            }
            unset($row);

            // ----------------------------------------------------
            // --- C. FINAL FILTER (UNTUK MEMASTIKAN MODE 1 NEGATIVE TOTAL) ---
            // ----------------------------------------------------
            $data_filtered = array_values($grouped_summary);

            if ($mode == 1) {
                // Jika Mode 1, kita hanya ingin menampilkan hasil GROUPING yang TOTALNYA negatif
                $data_filtered = array_filter($data_filtered, function ($summary) {
                    return $summary['mQty_total'] < 0;
                });
                // Reset index array setelah filter
                $data_filtered = array_values($data_filtered);
            }
        }

        // 🔹 Kirim hasil grouping
        echo json_encode(['data' => $data_filtered]);
    }
}
