<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Report Defect Steam - <?= $po_number ?></title>

    <style>
        /* 1. RESET & BASE FONT */
        * {
            font-family: Arial, Helvetica, sans-serif;
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        /* 2. PAGE SETTING (A3 LANDSCAPE) */
        @page {
            size: A3 landscape;
            margin: 1cm;
        }

        /* 3. PRINT COMPATIBILITY */
        @media print {
            body {
                zoom: 1;
                /* Sesuaikan zoom jika font dirasa terlalu kecil */
                -webkit-print-color-adjust: exact !important;
                /* Chrome, Safari, Edge */
                print-color-adjust: exact !important;
                /* Firefox & Standard */
            }

            th,
            td {
                page-break-inside: avoid;
            }

            .no-print {
                display: none;
            }
        }

        /* 4. TABLE STYLING */
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            /* Memastikan kolom rapi dan tidak meluber */
            margin-top: 10px;
        }

        th,
        td {
            border: 0.5px solid black;
            padding: 3px 2px;
            overflow: hidden;
            word-wrap: break-word;
        }

        /* Header Styling (Dukungan 2 Baris) */
        th {
            font-size: 8px;
            background-color: #f2f2f2 !important;
            font-weight: bold;
            text-align: center;
            vertical-align: middle;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* Body Styling */
        td {
            font-size: 8px;
            white-space: nowrap;
        }

        /* Footer / Total Row Styling */
        .footer-row {
            background-color: #eeeeee !important;
            font-weight: bold;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }

        /* 5. UTILITY CLASSES */
        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 5px;
            border-bottom: 2px solid #000;
            padding-bottom: 5px;
        }

        .text-left {
            text-align: left;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .company-name {
            font-size: 14px;
            font-weight: bold;
        }

        .report-title {
            font-size: 18px;
            text-decoration: underline;
            text-transform: uppercase;
        }

        .info-small {
            font-size: 10px;
            line-height: 1.4;
        }

        td {
            font-size: 8px;
            white-space: nowrap;
            padding: 2px 5px;
            /* Tambah padding agar angka tidak mepet border */
        }

        /* Paksa angka rata kanan agar mudah dibaca perbandingannya */
        #tbl_tab2 td:nth-child(n+5) {
            text-align: right;

            /* Font monospace membantu angka sejajar sejajar vertikal */
        }

        /* 6. DYNAMIC COLUMN WIDTHS (Sesuai kebutuhan A3) */
        /* Kolom awal dibuat lebih lebar */
        #tbl_tab2 th:nth-child(1) {
            width: 70px;
        }

        /* Buyer */
        #tbl_tab2 th:nth-child(2) {
            width: 55px;
        }

        /* Date */
        #tbl_tab2 th:nth-child(3) {
            width: 60px;
        }

        /* IDP */
        #tbl_tab2 th:nth-child(4) {
            width: 110px;
        }

        /* Line */
        #tbl_tab2 th:nth-child(5) {
            width: 40px;
        }

        /* Qty Inspection */
        #tbl_tab2 th:nth-child(6) {
            width: 40px;
        }

        /* defect */
        #tbl_tab2 th:nth-child(7) {
            width: 40px;
        }

        /* % */
        #tbl_tab2 th:nth-child(8) {
            width: 60px;
        }

        /* Df+ */
        #tbl_tab2 th:nth-child(9) {
            width: 60px;
        }

        /* Df- */
        #tbl_tab2 th:nth-child(10) {
            width: 30px;
        }

        /* Defect presentase + */
        #tbl_tab2 th:nth-child(11) {
            width: 40px;
        }

        /* Defect presentase- */
        #tbl_tab2 th:nth-child(12) {
            width: 40px;
        }

        /* Df-% */



        /* Kolom angka dibuat standar */
        #tbl_tab2 th:nth-child(n+13) {
            width: 40px;
        }
    </style>
</head>

<body>

    <div class="header-container">
        <div class="text-left">
            <div class="company-name">PT. Leetex Garment Indonesia</div>
            <div class="info-small">Majalengka, Indonesia</div>
        </div>

        <div class="text-center">
            <h2 class="report-title">Report Defect Steam</h2>
        </div>

        <div class="text-right info-small">
            <div>IDP : <span class="text-bold"><?= html_escape($po_number) ?></span></div>
            <div>Period : <?= html_escape($start_date) ?> - <?= html_escape($end_date) ?></div>
            <div>Print Time : <?= date('d M Y H:i:s') ?></div>
        </div>
    </div>

    <table id="tbl_tab2">
        <?= $thead ?>
        <?= $tbody ?>
    </table>

</body>

</html>