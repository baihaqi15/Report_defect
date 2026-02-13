<style>
    /* CSS Handsontable dan search-form (Lanjutkan CSS Anda) */
    #handsontable-container {
        width: 100%;

        /* Tinggi default mode normal */
        overflow: hidden;
        border: 1px solid #ccc;
        margin-top: 4px;
        border-radius: 12px 12px 0px 0px;
        flex: 1;
        min-height: 600px;
        max-height: 600px;
        /* ✅ PENTING: Untuk Flexbox, agar bisa mengambil ruang sisa saat fullscreen */
    }

    #handsontable-container2 {
        width: 100%;

        /* Tinggi default mode normal */
        overflow: hidden;
        border: 1px solid #ccc;
        margin-top: 12px !important;
        border-radius: 12px 12px 0px 0px;
        flex: 1;
        min-height: 600px;
        max-height: 600px;
        /* ✅ PENTING: Untuk Flexbox, agar bisa mengambil ruang sisa saat fullscreen */
    }

    /* Tambahan CSS untuk Tab Pane */
    .tab-pane {
        display: none;
        height: 100%;
        width: 100%;
        position: relative;
    }

    .tab-pane.active {
        display: flex;
        flex-direction: column;
        /* Matching wrapper butuh ini */
    }

    /* Perbaikan agar Handsontable container bisa full height di dalam wrapper */
    #matching-tab-wrapper.tab-pane.active {

        flex: 1;
        display: flex;
        flex-direction: column;
        min-height: 0;
        /* penting untuk biar scrollnya muncul */
    }


    /* Tambahkan CSS untuk Tab Navigation */
    .tab-navigation {
        display: flex;
        border-bottom: 1px solid #ccc;
        margin-bottom: 15px;
        margin-top: 0x;
    }

    /* 🔵 HEADER ATAS — semua kolom biru muda */
    .handsontable thead th:not(.ht_clone_left thead th) {
        background-color: #9AC0FE !important;
        color: #000 !important;
        font-weight: bold !important;
        font-size: 14px !important;
        text-align: center !important;
    }

    /* 🔢 HEADER BARIS KIRI (angka) — abu-abu muda */
    .handsontable .ht_clone_left thead th,
    .handsontable .ht_clone_left tbody th {
        background-color: #e6e6e6 !important;
        color: #000 !important;
        font-weight: normal !important;
        font-size: 12px !important;
        text-align: center !important;
    }

    /* 🔄 Baris drag manual tetap biru muda */
    .handsontable .ht__manualRowMove {
        font-size: 16px;
        background-color: #9AC0FE !important;
        font-weight: bold !important;
    }

    .handsontable .total-row-style td {
        background-color: #9AC0FE !important;
        color: #000 !important;
        font-weight: bold !important;
        text-align: center !important;

    }

    .handsontable td {
        font-size: 14px;
        color: #000000 !important;
        /* Font Color Hitam */
    }

    .tab-navigation button {
        background: none;
        border: none;
        padding: 10px 15px;
        cursor: pointer;
        outline: none;
        font-weight: normal;
        color: #555;
    }

    .tab-navigation button.active {
        font-weight: bold;
        color: #007bff;
        border-bottom: 3px solid #007bff;
    }

    /* Tambahkan CSS untuk Loading State */
    /* Untuk Summary Loading di dalam Summary Wrapper */
    #summary-tab-wrapper .loading-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 1.2em;
        font-weight: bold;
        color: #007bff;
        z-index: 10;
        border-radius: 5px;
    }

    .htRight {
        text-align: right;
    }

    .htCenter {
        text-align: center;
    }

    .highlight-sisa {
        background-color: #ffe4b2;
        font-weight: bold;
    }

    .container-wrap {
        background-color: #f7f7f7;
        border-radius: 20px;
        padding: 4px 20px 20px 20px;
        margin: 4px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 4px !important;
    }

    .search-form form {
        margin: 0;
        padding: 0;
    }

    .custom-search-bar {
        display: flex;
        border: 1px solid #3B82F6;
        border-radius: 6px;
        overflow: hidden;
        width: fit-content;
    }

    /* 1. Label/Button "IDP" */
    .search-label {
        width: 80px;
        height: 30px;
        background-color: #9AC0FE;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 14px;
        font-weight: bold;
        color: #1a1a1a;
        border-right: 1px solid #3B82F6;
    }

    /* 2. Search Input Field */
    .search-input-field {
        width: 295px;
        height: 30px;
        padding: 0 10px;
        border: none;
        background-color: transparent;
        font-size: 12px;
        color: #000;
        border-radius: 0;
        outline: none;
    }

    /* 3. Tombol Search (Querry) */
    .search-button1 {
        width: 45px;
        height: 30px;
        cursor: pointer;
        background-color: transparent;
        font-size: 18px;
        color: #3B82F6;
        background-color: #9AC0FE;
        border: 1px solid #3B82F6;
        border-radius: 6px;
    }

    #search-button2 {
        width: 45px;
        height: 30px;
        cursor: pointer;
        background-color: transparent;
        font-size: 18px;
        color: #3B82F6;
        background-color: #9AC0FE;
        border: 1px solid #3B82F6;
        border-radius: 6px;
    }

    .handsontable .total-row-style {
        background-color: #9AC0FE !important;
        font-weight: bold !important;
        color: #000 !important;
    }

    /* Kolom angka di baris total harus rata kanan */
    .handsontable .total-row-style.htRight {
        text-align: right !important;
    }

    .htBold {
        font-weight: bold !important;
    }

    .search-and-fullscreen-container {
        display: flex;
        justify-content: start;
        align-items: center;
        margin-bottom: 15px;

    }

    .search-and-fullscreen-container2 {
        display: flex;
        justify-content: start;
        align-items: center;
        margin-bottom: 15px;

    }

    /* Tombol Fullscreen/Minimize */
    .fullscreen-btn {
        font-size: 24px;
        cursor: pointer;
        color: #3B82F6;
        padding: 5px 10px;
        border: 1px solid #3B82F6;
        border-radius: 6px;
        transition: background-color 0.2s;
        line-height: 1;
    }

    .fullscreen-btn:hover {
        background-color: #f0f0f0;
    }

    /* Style untuk tombol saat mode fullscreen (di kanan atas) */
    /* Tambahkan class ini di JS saat fullscreen */
    .fullscreen-btn-moved {
        position: fixed !important;
        top: 10px;
        right: 10px;
        background-color: white;
        z-index: 10000;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .table-footer {
        margin-top: 0px;
        padding: 4px 22px;
        background-color: #9AC0FE;
        border: 1px solid #ccc;
        margin-bottom: 20px;
        /* Pisahkan dari tabel */
        border-radius: 0px 0px 12px 12px;
        font-weight: bold;
        display: flex;
        justify-content: flex-end;
        align-items: center;
        font-size: 14px;
        color: #000;
        flex-shrink: 0;

        /* Pastikan tidak menyusut saat mode normal */
    }

    .table-footer span.label {
        margin-right: 12px;
    }

    .table-footer span.value {
        min-width: 100px;
        min-height: 20px;
        max-height: 20px;
        text-align: right;
    }

    /* --- */
    /* 🖼️ Perbaikan Fullscreen & Footer */
    /* --- */

    /* 1. Wrapper Fullscreen (.fullscreen-wrap saat class .handsontable-fullscreen aktif) */
    .handsontable-fullscreen {
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 9999;
        margin: 0 !important;
        border-radius: 0 !important;
        background-color: white;

        /* 🔑 Menggunakan Flexbox untuk menata anak-anak secara vertikal */
        display: flex;
        flex-direction: column;
        padding: 0;
    }

    /* 2. Tab Content Wrapper (#tab-content) - Memastikan Handsontable fleksibel */
    .handsontable-fullscreen #tab-content {
        flex-grow: 1;
        display: flex;
        flex-direction: column;
        padding: 0 0px;
    }

    /* 3. Container Tab Aktif di Fullscreen */
    .handsontable-fullscreen .tab-pane.active {
        flex-grow: 1;
        padding: 0 !important;
    }

    /* 4. Handsontable Container (#handsontable-container) - Mengaktifkan Scroll */
    .handsontable-fullscreen #handsontable-container {
        flex-grow: 1;
        height: auto !important;
        margin-top: 0 !important;
        border-radius: 0 !important;
    }

    /* 5. Footer (#handsontable-footer) - Selalu di bawah (Freeze) */
    .handsontable-fullscreen #handsontable-footer {
        flex-shrink: 0;
        border-radius: 0 !important;
        border-bottom: none !important;
        padding: 10px 20px;
    }

    .handsontable-fullscreen2 #handsontable-footer2 {
        flex-shrink: 0;
        border-radius: 0 !important;
        border-bottom: none !important;
        padding: 10px 20px;
    }

    .global-loading {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.8);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        z-index: 999;
        font-weight: bold;
        font-size: 16px;
        color: #333;
    }

    .global-loading .spinner {
        width: 40px;
        height: 40px;
        border: 4px solid #9AC0FE;
        border-top-color: transparent;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 10px;
    }

    @keyframes spin {
        to {
            transform: rotate(360deg);
        }
    }

    .toggle-buttons-container {
        display: flex;
        /* 🛠️ UBAH INI: Mengurangi jarak dari 12px ke 5px */
        margin-left: 12px;
    }

    /* Style Dasar untuk Kedua Tombol */
    .toggle-button {
        width: 80px;
        height: 32px;
        font-size: 14px;
        /* Sesuaikan ukuran font jika perlu */
        font-weight: 600;
        cursor: pointer;
        border: 1px solid #3B82F6;
        /* Border solid 1px dengan warna 3B82F6 untuk semua */
        padding: 0;
        margin: 0;
        transition: background-color 0.2s, color 0.2s;
        /* Efek transisi halus */
    }

    /* Style untuk Tombol "All" (Default: Nonaktif) */
    .all-btn {
        border-radius: 8px 0 0 8px;
        background-color: #FFFFFF;
        color: #000000;
        margin-left: 0;
    }

    .match-btn {
        border-radius: 0 8px 8px 0;
        margin-left: -1px;
    }

    .active-btn {
        background-color: #9AC0FE;
        /* Isi/Fill 9AC0FE (Biru muda) */
        color: #000000;
        /* Warna teks hitam atau disesuaikan */
    }

    .export-excel-btn {
        width: 110px;
        height: 32px;
        background-color: #BFFF9D;
        border: 1px solid #00D80E;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        color: #000000;
        cursor: pointer;
        margin-right: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        transition: background-color 0.2s;
    }

    .export-excel-btn:hover {
        background-color: #00D80E;
        /* Sedikit lebih gelap saat di-hover */
    }

    /* Icon (Opsional, jika Anda menggunakan ikon) */
    .export-excel-btn i {
        /* Memberi jarak 6px di sebelah kiri ikon (memisahkan dari teks "Export") */
        margin-left: 6px;
        /* Hilangkan !important kecuali benar-benar diperlukan */
        margin-right: 0;
        /* Ubah warna ikon menjadi hijau */
        color: #00D80E !important;
    }

    .export-pdf-btn {
        width: 110px;
        height: 32px;
        background-color: #fc6c6cff;
        border: 1px solid #f00808ff;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 600;
        color: #000000;
        cursor: pointer;
        margin-right: 12px;
        margin-left: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 10px;
        transition: background-color 0.2s;
    }

    .export-pdf-btn:hover {
        background-color: #f00808ff;
        /* Sedikit lebih gelap saat di-hover */
    }

    /* Icon (Opsional, jika Anda menggunakan ikon) */
    .export-pdf-btn i {
        /* Memberi jarak 6px di sebelah kiri ikon (memisahkan dari teks "Export") */
        margin-left: 6px;
        /* Hilangkan !important kecuali benar-benar diperlukan */
        margin-right: 0;
        /* Ubah warna ikon menjadi hijau */
        color: #f00808ff !important;
    }


    .search-and-fullscreen-container {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 15px;

    }

    .search-and-fullscreen-container2 {
        display: flex;
        justify-content: flex-start;
        align-items: center;
        margin-bottom: 15px;

    }


    /* Kita perlu membungkus semua elemen di kanan agar bisa didorong ke kanan */
    .right-actions-container {
        display: flex;
        align-items: center;
        margin-left: auto;
        /* Mendorong container ini ke paling kanan */
    }

    .handsontable-only-fullscreen {
        position: fixed !important;
        top: 0;
        left: 0;
        width: 100vw !important;
        height: 100vh !important;
        background: white;
        z-index: 9999;
        padding: 0;
        margin: 0;
    }

    .handsontable-only-fullscreen .handsontable-container,
    .handsontable-only-fullscreen #handsontable-container2 {
        height: 100vh !important;
        width: 100vw !important;
    }

    .hidden-during-fullscreen {
        display: none !important;
    }

    .handsontable-only-fullscreen {
        position: fixed !important;
        inset: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        background-color: white;
        z-index: 9999;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        /* supaya footer tetap di bawah */
        padding: 0;
    }

    .reset-filter-btn {
        background-color: #9AC0FE;
        color: white;
        border: none;
        width: 130px;
        height: 32px;
        border-radius: 16px;
        cursor: pointer;
        font-weight: 300;
        transition: 0.2s;
        margin-right: 12px;
        color: #1a1a1a;
        font-weight: bold;
        font-size: 14px;
        border: 1px solid #3B82F6;
    }

    .reset-filter-btn:hover {
        background-color: #3B82F6;
    }
</style>
<script src="<?= base_url('assets/andi/andi.min.js') ?>"></script>
<script src="<?= base_url('assets/hanson/hst.min.js') ?>"></script>
<link href="<?= base_url('assets/hanson/handsontable.full.min.css') ?>" rel="stylesheet" />
<script src="<?= base_url('assets/hanson/handsontable.full.min.js') ?>"></script>
<script src="<?= base_url('assets/xlsx/dist/xlsx.full.min.js') ?>"></script>
<script src="<?= base_url('assets/file-saver/dist/FileSaver.min.js') ?>"></script>


<div class="container-wrap">

    <div class="tab-navigation">
        <button id="tab-matching" class="active" data-tab="matching">Matching</button>
        <button id="tab-summary" data-tab="summary">Summary</button>
    </div>

    <div class="fullscreen-wrap">
        <div id="global-loading" class="global-loading" style="display: none;">
            <div class="spinner"></div>
            <span>Loading...</span>
        </div>

        <div id="tab-content" style="position: relative; flex: 1; display: flex;">
            <div id="matching-tab-wrapper" class="tab-pane active" style="height: 100%; width: 100%; display: flex; flex-direction: column;">
                <div class="search-and-fullscreen-container">
                    <div class="search-form">
                        <div class="custom-search-bar">
                            <div class="search-label">IDP</div>
                            <input type="text" id="po" name="po" value="<?php echo html_escape($pPO_filter); ?>" placeholder="Search for IDP" class="search-input-field">
                            <button type="button" class="search-button1">🔍</button>
                        </div>
                    </div>

                    <div class="toggle-buttons-container">
                        <button id="btnAll" class="toggle-button all-btn">All</button>
                        <button id="btnMatch" class="toggle-button match-btn active-btn">Match</button>
                    </div>

                    <div class="right-actions-container">
                        <button id="printpdf" class="export-pdf-btn">
                            Print &nbsp;&nbsp;&nbsp;<i class="fas fa-print"></i>
                        </button>
                        <button id="exportExcelBtn" class="export-excel-btn">
                            Export &nbsp;&nbsp;&nbsp;<i class="fas fa-file-excel"></i>
                        </button>
                        <button id="resetFilter" class="reset-filter-btn">Reset Filter</button>

                        <div class="fullscreen-btn" id="fullscreenToggle" title="Fullscreen">⛶</div>
                    </div>
                </div>
                <div id="handsontable-container" data-tab-name="matching"></div>
                <div id="handsontable-footer" class="table-footer"></div>
            </div>
            <div class="card-body p-1" style="margin-top: 1px; background-color: white; height: 80vh;display: none;">
                <!-- Kontainer Handsontable -->
                <div id="tbl_tab1" class="hot"></div>
                <!-- Iframe Print -->
                <iframe id="printFrame" style="display: none;"></iframe>
            </div>
        </div>

    </div>
    <div class="fullscreen-wrap2">
        <div id="summary-tab-wrapper" class="tab-pane" style="height: 100%; width: 100%; display: none; flex-direction: column;">
            <div class="search-and-fullscreen-container2">
                <div class="search-form">
                    <div class="custom-search-bar">
                        <div class="search-label">IDP</div>
                        <input type="text" id="po2" value="<?php echo html_escape($pPO_filter2); ?>" class="search-input-field" placeholder="Search for IDP">
                        <button type="button" id="search-button2">🔍</button>
                    </div>
                </div>

                <div class="toggle-buttons-container">
                    <button id="btnAll2" class="toggle-button all-btn">All</button>
                    <button id="btnMatch2" class="toggle-button match-btn active-btn">Match</button>
                </div>

                <div class="right-actions-container">
                    <button id="printpdf1" class="export-pdf-btn">
                        Print &nbsp;&nbsp;&nbsp;<i class="fas fa-print"></i>
                    </button>
                    <button id="exportExcelBtn2" class="export-excel-btn">
                        Export &nbsp;&nbsp;&nbsp;<i class="fas fa-file-excel"></i>
                    </button>
                    <button id="resetFilter2" class="reset-filter-btn">Reset Filter</button>
                    <div class="fullscreen-btn" id="fullscreenToggle2" title="Fullscreen2">⛶</div>
                </div>
            </div>

            <div id="handsontable-container2"></div>
            <div id="handsontable-footer2" class="table-footer"></div>
        </div>
        <div class="card-body p-1" style="margin-top: 1px; background-color: white; height: 80vh;display: none;">
            <!-- Kontainer Handsontable -->
            <div id="tbl_tab2" class="hot"></div>
            <!-- Iframe Print -->
            <iframe id="printFrame1" style="display: none;"></iframe>
        </div>
    </div>
</div>


<script>
    const BASE_URL = '<?php echo base_url("production_report/k_controller/"); ?>';
    const PO_FILTER = '<?php echo html_escape($pPO_filter); ?>';
    const PO_FILTER2 = '<?php echo html_escape($pPO_filter2); ?>';
    const container = document.getElementById('handsontable-container');
    const container2 = document.getElementById('handsontable-container2');
    const matchingWrapper = document.getElementById('matching-tab-wrapper');
    const summaryWrapper = document.getElementById('summary-tab-wrapper');
    const searchContainer = document.querySelector('.search-and-fullscreen-container');

    let tbl_tab1 = null;
    let tbl_tab2 = null;
    let currentReportData = [];
    let isSummaryLoaded = false;

    var reportData = [];
    var headerCols1 = <?php echo json_encode($header_cols); ?>;
    var headerCols2 = <?php echo json_encode($header_cols2); ?>;
    var dataCols1 = <?php echo json_encode($datatable_cols); ?>;
    var dataCols2 = <?php echo json_encode($datatable_cols2); ?>;
    var columnsConfig = [];
    var headers = headerCols1.length > 0 ? headerCols1 : dataCols1;
    var headers2 = headerCols2.length > 0 ? headerCols2 : dataCols2;

    // ==== SETTING UNTUK TABEL 1 ====
    const colWidths1 = {
        'xSymbol': 70,
        'xPO': 80,
        'xMColor': 140,
        'xLot': 110,
        'xGroup': 50,
        'xSize': 60,
        'xLINE': 60,
        'xModel': 70,
        'xGauge': 50,
        'xProcess': 130,
        'xIQty': 60,
        'xMQty': 60,
        'xKQty': 60,
        'mQty': 60
    };

    for (let i = 0; i < dataCols1.length; i++) {
        let colKey = dataCols1[i];
        let colTitle = headers[i] || colKey;
        let colType = 'text';
        let colFormat = undefined;
        let className = '';

        if (['mQty', 'xIQty', 'xMQty', 'xKQty', 'xCQty'].includes(colKey)) {
            colType = 'numeric';
            colFormat = '0,0';
            className = 'htRight';
        } else if (colKey === 'xWeight') {
            colType = 'numeric';
            colFormat = '0,0.00';
            className = 'htRight';
        } else if (colKey === 'isPrimary') {
            colType = 'numeric';
            className = 'htCenter';
        } else if (['xLot', 'xLINE', 'xSize', 'xSymbol', 'xPO', 'xModel', 'xGauge', 'xGroup'].includes(colKey)) {
            className = 'htCenter';
        }

        if (colKey === 'mQty') className += ' highlight-sisa';

        columnsConfig.push({
            data: colKey,
            title: colTitle,
            type: colType,
            numericFormat: colFormat ? {
                pattern: colFormat
            } : undefined,
            className: className,
            readOnly: true
        });
    }

    tbl_tab1 = new Handsontable(container, {
        data: [],
        columns: columnsConfig,
        colHeaders: headers,
        wordWrap: false,
        colWidths: dataCols1.map(key => colWidths1[key] || 100), // <- Lebar kolom sesuai mapping
        rowHeaders: true,
        selectable: false,
        highlightRow: false,
        fillHandle: false,
        dropdownMenu: ['filter_by_value', 'filter_action_bar'],
        manualColumnResize: true,
        columnSorting: true,
        filters: true,
        afterFilter: function() {
            updateFooterTotalAfterFilter();
        },
        width: '100%',
        stretchH: 'all',
        language: 'en-US',
        licenseKey: 'non-commercial-and-evaluation'
    });

    // ==== SETTING UNTUK TABEL 2 ====
    const summaryDataCols = ['Buyer', 'xPO', 'xLINE', 'xProcess', 'mQty_total'];
    const summaryHeaders = ['Buyer', 'IDP', 'Line', 'Process', 'Min Qty'];

    const colWidths2 = {
        'Buyer': 140,
        'xPO': 140,
        'xLINE': 80,
        'xProcess': 180,
        'mQty_total': 90
    };

    const columnsConfig2 = summaryDataCols.map((colKey, i) => {
        let type = 'text';
        let className = 'htLeft';
        let format = undefined;
        let title = summaryHeaders[i];

        if (colKey === 'mQty_total') {
            type = 'numeric';
            className = 'htRight highlight-sisa';
            format = '0,0';
        } else if (['xPO', 'xLINE', 'xProcess', 'Buyer'].includes(colKey)) {
            className = 'htCenter';
        }

        return {
            data: colKey,
            title: title,
            type: type,
            readOnly: true,
            className: className,
            numericFormat: format ? {
                pattern: format
            } : undefined,
        };
    });

    tbl_tab2 = new Handsontable(container2, {
        data: [],
        colHeaders: summaryHeaders,
        columns: columnsConfig2,
        colWidths: summaryDataCols.map(key => colWidths2[key] || 100),
        rowHeaders: true,
        selectable: false,
        highlightRow: false,
        fillHandle: false,
        dropdownMenu: ['filter_by_value', 'filter_action_bar'],
        manualColumnResize: true,
        columnSorting: true,
        filters: true,
        afterFilter: function() {
            updateFooterTotalAfterFilter1();
        },
        width: '100%',
        stretchH: 'all',
        language: 'en-US',
        licenseKey: 'non-commercial-and-evaluation'
    });

    function switchTab(targetTab) {
        document.querySelectorAll('.tab-navigation button').forEach(btn => {
            if (btn.dataset.tab === targetTab) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });

        if (targetTab === 'matching') {
            matchingWrapper.style.display = 'flex';
            summaryWrapper.style.display = 'none';
            matchingWrapper.classList.add('active');
            summaryWrapper.classList.remove('active');
            searchContainer.style.display = 'flex';

            setTimeout(() => {
                if (tbl_tab1) {
                    tbl_tab1.updateSettings({});
                }
            }, 50);

        } else if (targetTab === 'summary') {
            matchingWrapper.style.display = 'none';
            summaryWrapper.style.display = 'block';
            matchingWrapper.classList.remove('active');
            summaryWrapper.classList.add('active');
            searchContainer.style.display = 'none';

            setTimeout(() => {
                if (tbl_tab2) {
                    tbl_tab2.updateSettings({});
                }
            }, 50);
        }
    }

    document.getElementById('tab-matching').addEventListener('click', function() {
        switchTab('matching');
    });

    document.getElementById('tab-summary').addEventListener('click', function() {
        switchTab('summary');
    });
    $('#resetFilter').on('click', function() {

        const plugin = tbl_tab1.getPlugin('filters');

        plugin.clearConditions();

        plugin.filter();

    });
    $('#resetFilter2').on('click', function() {

        const plugin = tbl_tab2.getPlugin('filters');

        plugin.clearConditions();

        plugin.filter();

    });


    function prepareAndLoadData(data) {
        if (!data || data.length === 0) {
            tbl_tab1.loadData([]);
            document.getElementById('handsontable-footer').innerHTML = '';
            tbl_tab1.updateSettings({});
            return;
        }

        // 🔹 Hitung total dari kolom mQty
        let totalQtyIssue = 0;
        data.forEach(row => {
            totalQtyIssue += parseFloat(row.mQty) || 0;
        });

        // 🔹 Render data ke Handsontable
        tbl_tab1.loadData(data);
        tbl_tab1.render();
        // 🔹 Buat tampilan footer
        const footer = document.getElementById('handsontable-footer');
        footer.innerHTML = `
        <div style="
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            width: 100%; 
            font-weight: 600;
            font-size: 14px;
        ">
            <span class="label" style="color:#000;">TOTAL :</span>
            <span class="value" style="margin-left:60px; color:#000;">
                ${totalQtyIssue.toLocaleString('en-US')}
            </span>
        </div>
    `;

        tbl_tab1.updateSettings({});
    }

    function updateFooterTotalAfterFilter() {
        const filteredData = tbl_tab1.getData();
        const colIndex = dataCols1.indexOf('mQty');
        // console.log("Col Index mQty:", filteredData);
        if (colIndex === -1) return;
        let totalQtyIssue = 0;
        filteredData.forEach(row => {
            const value = parseFloat(row[13]) || 0;
            totalQtyIssue += value;
        });
        console.log(totalQtyIssue);
        let footer = document.getElementById('handsontable-footer');
        footer.innerHTML = `
                            <div style="
                                display: flex; 
                                justify-content: space-between; 
                                align-items: center; 
                                width: 100%; 
                                font-weight: 600;
                                font-size: 14px;
                            ">
                                <span class="label" style="color:#333;">TOTAL :</span>
                                <span class="value" style="color:#555;">${totalQtyIssue.toLocaleString('en-US')}</span>
                            </div>
                        `;
    }

    function prepareAndLoadData2(data) {
        if (!data || data.length === 0) {
            tbl_tab2.loadData([]);
            document.getElementById('handsontable-footer2').innerHTML = '';
            tbl_tab2.updateSettings({});
            return;
        }

        let totalQtyIssue = 0;
        data.forEach(row => {
            totalQtyIssue += parseFloat(row.mQty_total) || 0;
        });

        tbl_tab2.loadData(data);
        tbl_tab2.render();

        const footer = document.getElementById('handsontable-footer2');
        footer.innerHTML = `
        <div style="
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            width: 100%; 
            font-weight: 600;
            font-size: 14px;
            
        ">
             <span class="label" style="color:#000;">TOTAL :</span>
            <span class="value" style="margin-left:60px; color:#000;">${totalQtyIssue.toLocaleString('en-US')}</span>
        </div>
    `;
        tbl_tab2.updateSettings({});
    }

    // 🔥 LOGIKA BARU: FUNGSI UTAMA UNTUK MEMUAT DATA TABEL MATCHING 🔥
    function loadDataTab1(poNumber, dataMode) {
        $('#global-loading').fadeIn(0);
        let api_data_type;
        if (dataMode === 'all') {
            api_data_type = 'all_data';
        } else {
            api_data_type = 'negative'; // Default: 'match'
        }

        $.ajax({
            url: BASE_URL + 'data_tab1',
            type: 'POST',
            data: {
                po: poNumber,
                xMode: (dataMode === 'all' ? 2 : 1)
            },
            dataType: 'json',
            success: function(res) {
                let result_data = [];
                if (res.data && Array.isArray(res.data)) {
                    result_data = res.data;
                }
                prepareAndLoadData(result_data);
                tbl_tab1.updateSettings({
                    data: result_data,
                    columns: columnsConfig,
                    colHeaders: headers
                });

            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                alert("Terjadi kesalahan saat memuat data.");
            },
            complete: function() {
                $('#global-loading').fadeOut(0);
            }
        });
    }

    function updateFooterTotalAfterFilter1() {
        const filteredData = tbl_tab2.getData();
        // console.log("Filtered Data:", filteredData);
        let totalQtyIssue = 0;
        filteredData.forEach(row => {
            const value = parseFloat(row[4]) || 0;
            // console.log("Row mQty_total Value:", value);
            totalQtyIssue += value;
        });

        console.log("Total Filtered Tab Summary:", totalQtyIssue);

        let footer = document.getElementById('handsontable-footer2');

        footer.innerHTML = `
        <div style="
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            width: 100%; 
            font-weight: 600;
            font-size: 14px;
        ">
            <span class="label" style="color:#333;">TOTAL :</span>
            <span class="value" style="color:#555;">${totalQtyIssue.toLocaleString('en-US')}</span>
        </div>
    `;
    }


    $(document).on('click', '.search-button1', function() {
        const poNumber = $('#po').val().trim();
        if (!poNumber) {
            alert('Masukkan IDP/PO Number dulu!');
            return;
        }

        const activeMode = document.getElementById('btnAll').classList.contains('active-btn') ? 'all' : 'match';
        loadDataTab1(poNumber, activeMode);
    });

    function loadDataTab2(poNumber, dataMode) {
        $('#global-loading').fadeIn(0);
        let api_data_type;
        if (dataMode === 'all') {
            api_data_type = 'all_data';
        } else {
            api_data_type = 'negative'; // Default: 'match'
        }

        $.ajax({
            url: BASE_URL + 'data_tab2',
            type: 'POST',
            data: {
                po_number1: poNumber,
                xMode: (dataMode === 'all' ? 2 : 1)
            },
            dataType: 'json',
            success: function(res) {
                let result_data = [];
                if (res.data && Array.isArray(res.data)) {
                    result_data = res.data;
                }
                prepareAndLoadData2(result_data);
                tbl_tab2.updateSettings({});
            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                alert('Gagal mengambil data summary. Coba lagi.');
            },
            complete: function() {
                $('#global-loading').fadeOut(0);
            }
        });
    }
    $(document).on('click', '#search-button2', function() {
        const po = $('#po2').val().trim();
        if (!po) {
            alert('Masukkan PO Number dulu!');
            return;
        }

        const dataMode = document.getElementById('btnAll2').classList.contains('active-btn') ? 'all' : 'match';
        loadDataTab2(po, dataMode);
    });


    document.getElementById('fullscreenToggle').addEventListener('click', function() {
        const fullscreenWrap = document.querySelector('.fullscreen-wrap');
        const toggleButton = this;
        const isFullscreen = fullscreenWrap.classList.toggle('handsontable-only-fullscreen');

        const searchBar = fullscreenWrap.querySelector('.search-and-fullscreen-container');
        const footer = document.getElementById('handsontable-footer');
        const rightActions = fullscreenWrap.querySelector('.right-actions-container');

        if (isFullscreen) {
            // Sembunyikan elemen di luar tabel
            searchBar?.classList.add('hidden-during-fullscreen');
            rightActions?.classList.add('hidden-during-fullscreen');

            // Tampilkan footer & pindahkan tombol minimize ke atas kanan layar
            footer?.classList.remove('hidden-during-fullscreen');
            toggleButton.innerHTML = '🗗';
            toggleButton.title = 'Minimize';
            toggleButton.classList.add('fullscreen-btn-moved');
            document.body.appendChild(toggleButton);

        } else {
            // Kembalikan semua
            searchBar?.classList.remove('hidden-during-fullscreen');
            rightActions?.classList.remove('hidden-during-fullscreen');

            toggleButton.innerHTML = '⛶';
            toggleButton.title = 'Fullscreen';
            toggleButton.classList.remove('fullscreen-btn-moved');
            rightActions.appendChild(toggleButton);
        }

        setTimeout(() => tbl_tab1?.updateSettings({}), 100);
    });

    document.getElementById('fullscreenToggle2').addEventListener('click', function() {
        const fullscreenWrap = document.querySelector('.fullscreen-wrap2');
        const toggleButton = this;
        const isFullscreen = fullscreenWrap.classList.toggle('handsontable-only-fullscreen');

        const searchBar = fullscreenWrap.querySelector('.search-and-fullscreen-container2');
        const footer = document.getElementById('handsontable-footer2');
        const rightActions = fullscreenWrap.querySelector('.right-actions-container');

        if (isFullscreen) {
            searchBar?.classList.add('hidden-during-fullscreen');
            rightActions?.classList.add('hidden-during-fullscreen');

            footer?.classList.remove('hidden-during-fullscreen');
            toggleButton.innerHTML = '🗗';
            toggleButton.title = 'Minimize';
            toggleButton.classList.add('fullscreen-btn-moved');
            document.body.appendChild(toggleButton);

        } else {
            searchBar?.classList.remove('hidden-during-fullscreen');
            rightActions?.classList.remove('hidden-during-fullscreen');

            toggleButton.innerHTML = '⛶';
            toggleButton.title = 'Fullscreen';
            toggleButton.classList.remove('fullscreen-btn-moved');
            rightActions.appendChild(toggleButton);
        }

        setTimeout(() => tbl_tab2?.updateSettings({}), 100);
    });


    document.addEventListener('DOMContentLoaded', () => {
        const btnAll = document.getElementById('btnAll');
        const btnMatch = document.getElementById('btnMatch');
        const poInput = document.getElementById('po'); // ✅ PERBAIKAN: ID input PO yang BENAR

        function toggleActive(activeButton, inactiveButton, mode) {
            const poNumber = poInput.value.trim();
            if (!poNumber) {
                alert('Masukkan IDP/PO Number terlebih dahulu!');
                return;
            }
            activeButton.classList.add('active-btn');
            inactiveButton.classList.remove('active-btn');
            loadDataTab1(poNumber, mode);
        }

        btnAll.addEventListener('click', () => {
            toggleActive(btnAll, btnMatch, 'all');
        });

        btnMatch.addEventListener('click', () => {
            toggleActive(btnMatch, btnAll, 'match');
        });

        if (PO_FILTER) {
            loadDataTab1(PO_FILTER, 'match');
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const btnAll2 = document.getElementById('btnAll2');
        const btnMatch2 = document.getElementById('btnMatch2');
        const poInput2 = document.getElementById('po2');

        function toggleActive2(activeButton, inactiveButton, mode) {
            const po2 = poInput2.value.trim();
            if (!po2) {
                alert('Masukkan IDP/PO Number terlebih dahulu!');
                return;
            }
            activeButton.classList.add('active-btn');
            inactiveButton.classList.remove('active-btn');
            loadDataTab2(po2, mode);
        }

        btnAll2.addEventListener('click', () => {
            toggleActive2(btnAll2, btnMatch2, 'all');
        });

        btnMatch2.addEventListener('click', () => {
            toggleActive2(btnMatch2, btnAll2, 'match');
        });

        if (PO_FILTER2) {
            loadDataTab2(PO_FILTER2, 'match');
        }
    });


    $(document).on('click', '#exportExcelBtn', function() {
        function generateThead(headers) {
            let theadHTML = '<thead><tr>';
            headers.forEach(header => {
                const formattedHeader = header.replace(/<br>/g, '<br>');
                theadHTML += `<th>${formattedHeader}</th>`;
            });
            theadHTML += '</tr></thead>';
            return theadHTML;
        }

        const thead = generateThead(headerCols1);

        let data = tbl_tab1.getData();
        let totalMQty = 0;

        // 🔹 Hitung total mQty
        data.forEach(row => {
            if (row.mQty !== null && row.mQty !== undefined && row.mQty !== '') {
                totalMQty += parseFloat(row.mQty) || 0;
            }
        });

        let tbody = '<tbody>';
        data.forEach(row => {
            tbody += '<tr>';
            for (const key in row) {
                if (row.hasOwnProperty(key)) {
                    let value = row[key] !== null ? row[key] : '';
                    tbody += `<td>${value}</td>`;
                }
            }
            tbody += '</tr>';
        });
        const totalColIndex = dataCols1.indexOf('mQty');
        const colspanCount = totalColIndex;
        const footerElement = document.getElementById('handsontable-footer');
        let totalValue = 0;

        if (footerElement) {
            const valueElement = footerElement.querySelector('.value');
            if (valueElement) {
                totalValue = valueElement.textContent.trim(); // Ambil nilai total yang sudah diformat
            }
        }

        // 🔹 Tambahkan baris total di akhir
        tbody += '<tr>';
        dataCols1.forEach(col => {
            if (col === 'xKQty') {
                tbody += `<td style="font-weight:bold;">TOTAL :</td>`;
            } else if (col === 'mQty') {
                tbody += `<td style="font-weight:bold;">${totalValue.toLocaleString('en-US')}</td>`;
            } else {
                tbody += '<td></td>';
            }
        });
        tbody += '</tr>';

        tbody += '</tbody>';
        console.log(dataCols1)
        $.ajax({
            beforeSend: function() {
                $('#global-loading').fadeIn(0);
            },
            url: BASE_URL + 'excel',
            type: 'POST',
            data: {
                report: $(this).data('report'),
                thead: thead,
                tbody: tbody,
            },
            dataType: 'json',
            success: function(res) {
                unduh_excel(res.enbinary, res.file_name);
                $('#global-loading').fadeOut(0);
            }
        });
    });

    $(document).on('click', '#exportExcelBtn2', function() {
        function generateThead(headers) {
            let theadHTML = '<thead><tr>';
            headers.forEach(header => {
                const formattedHeader = header.replace(/<br>/g, '<br>');
                theadHTML += `<th>${formattedHeader}</th>`;
            });
            theadHTML += '</tr></thead>';
            return theadHTML;
        }

        const thead = generateThead(summaryHeaders);

        let data = tbl_tab2.getData();
        let totalMQty = 0;

        // 🔹 Hitung total mQty
        data.forEach(row => {
            if (row.mQty !== null && row.mQty !== undefined && row.mQty !== '') {
                totalMQty += parseFloat(row.mQty) || 0;
            }
        });

        let tbody = '<tbody>';
        data.forEach(row => {
            tbody += '<tr>';
            for (const key in row) {
                if (row.hasOwnProperty(key)) {
                    let value = row[key] !== null ? row[key] : '';
                    tbody += `<td>${value}</td>`;
                }
            }
            tbody += '</tr>';
        });
        const totalColIndex = dataCols2.indexOf('mQty');
        const colspanCount = totalColIndex;
        const footerElement = document.getElementById('handsontable-footer2');
        let totalValue = '';

        if (footerElement) {
            const valueElement = footerElement.querySelector('.value');
            if (valueElement) {
                totalValue = valueElement.textContent.trim();
            }
        }

        // 4. Tambahkan baris total sesuai posisi yang diminta
        tbody += '<tr>';

        // Gunakan index untuk penempatan yang tepat:
        summaryDataCols.forEach((colKey, index) => {
            if (index === 3) { // Kolom ke-4 (index 3): 'xProcess' / 'Process'
                tbody += `<td style="font-weight:bold;">TOTAL :</td>`;
            } else if (index === 4) { // Kolom ke-5 (index 4): 'mQty_total' / 'Knit Matching'
                tbody += `<td style="font-weight:bold;">${totalValue}</td>`;
            } else {
                // Kolom 0, 1, 2, dan sisanya (jika ada) dikosongkan
                tbody += '<td></td>';
            }
        });

        tbody += '</tr>';
        tbody += '</tbody>';


        $.ajax({
            beforeSend: function() {
                $('#global-loading').fadeIn(0);
            },
            url: BASE_URL + 'excel',
            type: 'POST',
            data: {
                report: $(this).data('report'),
                thead: thead,
                tbody: tbody,
            },
            dataType: 'json',
            success: function(res) {
                unduh_excel(res.enbinary, res.file_name);
                $('#global-loading').fadeOut(0);
            }
        });
    });

    $(document).on('click', '#printpdf', function() {
        if (!tbl_tab1) {
            alert('Tabel belum siap!');
            return;
        }

        // 1. Ambil data dari Handsontable (Array of Arrays)
        const data = tbl_tab1.getData();

        // 2. Ambil parameter PO dan Mode dari UI
        const po = $('#po').val(); // Menggunakan ID yang benar dari HTML
        // Menentukan xMode: 1 = Match (negative), 2 = All. Cek tombol aktif.
        const isAllActive = $('#btnAll').hasClass('active-btn');
        const xMode = isAllActive ? 2 : 1;

        // 3. Buat HTML tbody dari data Handsontable
        let tbody = '';
        data.forEach(row => {
            // Asumsi data array of arrays sesuai urutan kolom (index 0 hingga 12)
            // Perhatikan bahwa nilai kolom ke-12 (mQty) akan digunakan
            tbody += `<tr>
            <td class="xSymbol">${row[0] || ''}</td>
            <td class="xPO">${row[1] || ''}</td>
            <td class="xMColor">${row[2] || ''}</td>
            <td class="xLot" style="background-color: yellow;">${row[3] || ''}</td>
            <td class="xGroup">${row[4] || ''}</td>
            <td class="xSize">${row[5] || ''}</td>
            <td class="xLINE">${row[6] || ''}</td>
            <td class="xModel">${row[7] || ''}</td>
            <td class="xGauge">${row[8] || ''}</td>
            <td class="xProcess">${row[9] || ''}</td>
            <td class="xMQty">${row[10] || ''}</td>
            <td class="xKQty">${row[11] || ''}</td> 
            <td class="mQty">${row[12] || ''}</td>
        </tr>`;
        });

        // Tampilkan loading
        $('#global-loading').fadeIn(0);

        $.ajax({
            url: '<?= base_url('production_report/Print_knit/print') ?>',
            type: 'POST', // Menggunakan 'type' untuk method HTTP
            data: {
                tbody: '<tbody>' + tbody + '</tbody>',
                po: po, // Kirim variabel po yang sudah didefinisikan
                xMode: xMode // Kirim variabel xMode yang sudah didefinisikan
            },
            success: function(res) {
                setTimeout(function() {
                    $('#printFrame').contents().find('html').html(res);
                }, 100);

                setTimeout(function() {
                    let framePrint = document.getElementById('printFrame').contentWindow;
                    framePrint.focus();
                    framePrint.print();
                }, 300);


            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                alert("Terjadi kesalahan saat mencetak PDF.");
            },
            complete: function() {
                // Sembunyikan loading
                $('#global-loading').fadeOut(400);
            }
        });
    });

    $(document).on('click', '#printpdf1', function() {
        if (!tbl_tab2) {
            alert('Tabel belum siap!');
            return;
        }

        // 1. Ambil data dari Handsontable (Array of Arrays)
        const data = tbl_tab2.getData();

        // 2. Ambil parameter PO dan Mode dari UI
        const po = $('#po').val(); // Menggunakan ID yang benar dari HTML
        // Menentukan xMode: 1 = Match (negative), 2 = All. Cek tombol aktif.
        const isAllActive = $('#btnAll').hasClass('active-btn');
        const xMode = isAllActive ? 2 : 1;

        // 3. Buat HTML tbody dari data Handsontable
        let tbody = '';
        data.forEach(row => {
            tbody += `<tr>
            <td class="Buyer">${row[0] || ''}</td>
            <td class="xPO">${row[1] || ''}</td>
            <td class="xLINE">${row[2] || ''}</td>
            <td class="xProcess" style="background-color: yellow;">${row[3] || ''}</td>
            <td class="mQty_total">${row[4] || ''}</td>
        </tr>`;
        });

        // Tampilkan loading
        $('#global-loading').fadeIn(0);

        $.ajax({
            url: '<?= base_url('production_report/Print_knit/print1') ?>',
            type: 'POST', // Menggunakan 'type' untuk method HTTP
            data: {
                tbody: '<tbody>' + tbody + '</tbody>',
                po: po, // Kirim variabel po yang sudah didefinisikan
                xMode: xMode // Kirim variabel xMode yang sudah didefinisikan
            },
            success: function(res) {
                setTimeout(function() {
                    $('#printFrame').contents().find('html').html(res);
                }, 100);

                setTimeout(function() {
                    let framePrint = document.getElementById('printFrame').contentWindow;
                    framePrint.focus();
                    framePrint.print();
                }, 300);


            },
            error: function(xhr, status, error) {
                console.error('AJAX Error:', xhr.responseText);
                alert("Terjadi kesalahan saat mencetak PDF.");
            },
            complete: function() {
                // Sembunyikan loading
                $('#global-loading').fadeOut(400);
            }
        });
    });
</script>