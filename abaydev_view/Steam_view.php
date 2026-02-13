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
        min-height: 620px;
        max-height: 620px;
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
        min-height: 620px;
        /* max-height: 620px; */
        /* ✅ PENTING: Untuk Flexbox, agar bisa mengambil ruang sisa saat fullscreen */
    }

    /* Wrapper di dalam th, bukan th-nya */
    #handsontable-container2 .htHeaderInner {
        display: flex !important;
        flex-direction: column;
        justify-content: center !important;
        align-items: center !important;
        height: 100%;
        width: 100%;
        text-align: center !important;
        white-space: normal !important;
        line-height: 1.2;
        padding: 0 4px;
    }

    /* Atur th agar tidak mengganggu */
    #handsontable-container2 .handsontable thead th {
        vertical-align: middle !important;
        padding: 0 !important;
    }

    /* Clone headers juga perlu */
    #handsontable-container2 .ht_clone_top th .htHeaderInner,
    #handsontable-container2 .ht_clone_top_left_corner th .htHeaderInner,
    #handsontable-container2 .ht_clone_left th .htHeaderInner {
        display: flex !important;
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

        font-size: 12px !important;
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


    }

    .handsontableInputHolder,
    .htDropdownMenu {
        z-index: 9999 !important;
    }

    .handsontable td {
        font-size: 12px;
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
        margin-right: 12px;
    }

    .custom-date-bar {
        display: flex;
        border: 1px solid #3B82F6;
        border-radius: 6px 0px 0px 6px;
        overflow: hidden;
        width: fit-content;
        margin-right: 0px !important;
    }

    .custom-date-bar1 {
        display: flex;
        border: 1px solid #3B82F6;
        border-radius: 0px 6px 6px 0px;
        overflow: hidden;
        width: fit-content;
        margin-left: -1px !important;
    }

    /* 1. Label/Button "IDP" */
    .search-label {
        width: 50px;
        height: 30px;
        background-color: #9AC0FE;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        font-weight: bold;
        color: #1a1a1a;
        border-right: 1px solid #3B82F6;
    }

    .search-label-buyer {
        width: 60px;
        height: 30px;
        background-color: #9AC0FE;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        font-weight: bold;
        color: #1a1a1a;
        border-right: 1px solid #3B82F6;
    }

    .date-label {
        width: 50px;
        height: 30px;
        background-color: #9AC0FE;
        border-top-left-radius: 6px;
        border-bottom-left-radius: 6px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        font-weight: bold;
        color: #1a1a1a;
        border-right: 1px solid #3B82F6;
    }

    .date-label1 {
        width: 20px;
        height: 30px;
        background-color: #9AC0FE;

        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 12px;
        font-weight: bold;
        color: #1a1a1a;
        border-right: 1px solid #3B82F6;
    }

    /* 2. Search Input Field */
    .search-input-field {
        width: 120px;
        height: 30px;
        padding: 0 10px;
        border: none;
        background-color: transparent;
        font-size: 12px;
        color: #000;
        border-radius: 0;
        outline: none;
    }

    .search-date-field {
        width: 120px;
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
        width: 40px;
        height: 32px;
        cursor: pointer;
        background-color: transparent;
        font-size: 18px;
        color: #3B82F6;
        background-color: #9AC0FE;
        border: 1px solid #3B82F6;
        border-radius: 6px;
        margin-left: 12px;
    }



    #search-button2 {
        width: 40px;
        height: 32px;
        cursor: pointer;
        background-color: transparent;
        font-size: 18px;
        color: #3B82F6;
        background-color: #9AC0FE;
        border: 1px solid #3B82F6;
        border-radius: 6px;
    }

    #search-button1:hover {
        background-color: #3B82F6;

    }

    /* Hover untuk button kedua */
    #search-button2:hover {
        background-color: #3B82F6;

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
        font-size: 12px;
        color: #000;
        flex-shrink: 0;

        /* Pastikan tidak menyusut saat mode normal */
    }

    .table-footer span.label {
        margin-right: 12px;
    }

    .table-footer span.value {
        min-width: 100px;
        min-height: 0px;
        max-height: 0px;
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
        font-size: 12px;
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
        width: 86px;
        height: 32px;
        background-color: #BFFF9D;
        border: 1px solid #00D80E;
        border-radius: 4px;
        font-size: 12px;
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
        width: 86px;
        height: 32px;
        background-color: #fc6c6cff;
        border: 1px solid #f00808ff;
        border-radius: 4px;
        font-size: 12px;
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
        inset: 0 !important;
        /* top:0; left:0; bottom:0; right:0 */
        width: 100vw !important;
        height: 160vh !important;
        background: white;
        z-index: 9999;
        padding: 0;
        margin: 0;

        display: flex;
        flex-direction: column;
    }

    /* ELEMENT2 YANG DISEMBUNYIKAN SAAT FULLSCREEN */
    .hidden-during-fullscreen {
        display: none !important;
    }

    /* WRAPPER TABEL SAJA BOLEH FILL SCREEN */
    .handsontable-only-fullscreen #handsontable-container2 {
        width: 100%;
        flex: 1;
        /* biar otomatis mengisi ruang tersisa */
        overflow: hidden;
        /* biar TIDAK bikin scroll ganda */
    }

    .reset-filter-btn {
        background-color: #9AC0FE;
        color: white;
        border: none;
        width: 100px;
        height: 32px;
        border-radius: 16px;
        cursor: pointer;
        font-weight: 300;
        transition: 0.2s;
        margin-right: 12px;
        color: #1a1a1a;
        font-weight: bold;
        font-size: 12px;
        border: 1px solid #3B82F6;
    }

    .reset-filter-btn:hover {
        background-color: #3B82F6;
    }

    .search-row {
        display: flex;
        flex-direction: row;
        align-items: flex-end;
        /* label dan input rapi bawahnya */

        /* jarak antar elemen */
    }

    /* .custom-search-bar,
    .custom-date-bar {
        display: flex;
        flex-direction: column;
    } */
</style>
<!-- <script src="<?= base_url('assets/andi/andi.min.js') ?>"></script> -->
<link href="<?= base_url('assets/hanson/handsontable.full.min.css') ?>" rel="stylesheet" />
<script src="<?= base_url('assets/hanson/handsontable.full.min.js') ?>"></script>
<script src="<?= base_url('assets/hanson/hst.min.js') ?>"></script>
<script src="<?= base_url('assets/xlsx/dist/xlsx.full.min.js') ?>"></script>
<script src="<?= base_url('assets/file-saver/dist/FileSaver.min.js') ?>"></script>


<div class="container-wrap">

    <div class="tab-navigation">
        <button id="tab-defect" class="active" data-tab="defect">Defect</button>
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
                    <div class="search-form search-row">

                        <!-- FILTER IDP -->
                        <div class="custom-search-bar">
                            <div class="search-label">IDP</div>
                            <input type="text" id="IDP" name="IDP"
                                value="<?php echo html_escape($IDP); ?>"
                                placeholder="Search for IDP"
                                class="search-input-field">
                        </div>

                        <!-- FILTER START DATE -->
                        <div class="custom-date-bar">
                            <div class="date-label">Date</div>
                            <input type="date" id="start_date" name="start_date" class="search-date-field">
                        </div>

                        <!-- FILTER END DATE -->
                        <div class="custom-date-bar1">
                            <div class="date-label1">:</div>
                            <input type="date" id="end_date" name="end_date" class="search-date-field">
                        </div>
                        <button type="button" class="search-button1" id="search-button1">🔍</button>
                    </div>


                    <div class="right-actions-container">
                        <!-- <button id="resetFilter" class="reset-filter-btn">Reset Filter</button> -->
                        <!-- <button id="printpdf" class="export-pdf-btn">
                            Print &nbsp;&nbsp;&nbsp;<i class="fas fa-print"></i>
                        </button>
                        <button id="exportExcelBtn" class="export-excel-btn">
                            Export &nbsp;&nbsp;&nbsp;<i class="fas fa-file-excel"></i>
                        </button>  -->
                        <!-- 
                        <div class="fullscreen-btn" id="fullscreenToggle" title="Fullscreen">⛶</div> -->
                    </div>
                </div>

                <div id="handsontable-container" data-tab-name="defect"></div>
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
                <div class="search-form search-row">
                    <div class="custom-search-bar">
                        <div class="search-label-buyer">Buyer</div>
                        <input type="text" id="Buyer" name="Buyer"
                            value="<?php echo html_escape($Buyer); ?>"
                            placeholder="Search for Buyer"
                            class="search-input-field">
                    </div>
                    <!-- FILTER IDP -->
                    <div class="custom-search-bar">
                        <div class="search-label">IDP</div>
                        <input type="text" id="IDP2" name="IDP"
                            value="<?php echo html_escape($IDP); ?>"
                            placeholder="Search for IDP"
                            class="search-input-field">
                    </div>

                    <!-- FILTER START DATE -->
                    <div class="custom-date-bar">
                        <div class="date-label">Date</div>
                        <input type="date" id="start_date2" name="start_date2" class="search-date-field">
                    </div>

                    <!-- FILTER END DATE -->
                    <div class="custom-date-bar1">
                        <div class="date-label1">:</div>
                        <input type="date" id="end_date2" name="end_date2" class="search-date-field">
                    </div>
                    <button type="button" id="search-button2" class="search-button1">🔍</button>
                </div>

                <div class="right-actions-container">
                    <button id="printpdf1" class="export-pdf-btn">
                        Print &nbsp;&nbsp;&nbsp;<i class="fas fa-print"></i>
                    </button>
                    <button id="exportExcelBtn2" class="export-excel-btn">
                        Export &nbsp;&nbsp;&nbsp;<i class="fas fa-file-excel"></i>
                    </button>
                    <!-- <button id="resetFilter2" class="reset-filter-btn">Reset Filter</button> -->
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
    const BASE_URL = '<?php echo base_url("abaydev_con/s_controller/"); ?>';
    const IDP = '<?php echo html_escape($IDP); ?>';
    const IDP2 = '<?php echo html_escape($IDP2); ?>';
    const Buyer = '<?php echo html_escape($Buyer); ?>';
    const container = document.getElementById('handsontable-container');
    const container2 = document.getElementById('handsontable-container2');
    const matchingWrapper = document.getElementById('matching-tab-wrapper');
    const summaryWrapper = document.getElementById('summary-tab-wrapper');
    const searchContainer = document.querySelector('.search-and-fullscreen-container');

    let tbl_tab1 = null;
    let tbl_tab2 = null;
    let currentReportData = [];
    let issummaryLoaded = false;
    let new_colFoot2 = [];
    let footerDebounce = null;

    var reportData = [];
    var headerCols1 = <?php echo json_encode($header_cols); ?>;
    var headerCols2 = <?php echo json_encode($header_cols2); ?>;
    var dataCols1 = <?php echo json_encode($datatable_cols); ?>;
    var dataCols2 = <?php echo json_encode($datatable_cols2); ?>;
    var columnsConfig = [];
    var headers = headerCols1.length > 0 ? headerCols1 : dataCols1;
    var headers2 = headerCols2.length > 0 ? headerCols2 : dataCols2;
    const colFoot1 = {
        'Qty': dataCols1.indexOf('Qty') // Mapping key ke index kolom (hanya Qty yang dijumlahkan)
    };
    // ==== SETTING UNTUK TABEL 1 ====
    const colWidths1 = {
        'Buyer': 50,
        'IDP': 70,
        'Date': 60,
        'Color': 70,
        'Size': 50,
        'Line': 50,
        'Part': 160,
        'Reason': 50,
        'Qty': 30,
        'empl': 160
    };

    for (let i = 0; i < dataCols1.length; i++) {
        let colKey = dataCols1[i];
        let colTitle = headers[i] || colKey;
        let colType = 'text';
        let colFormat = undefined;
        let className = '';

        if (['empl', 'Buyer'].includes(colKey)) {
            // colType = 'numeric';
            // colFormat = '0,0';
            className = 'htLeft';
        } else if (['Date', 'Color', 'Size', 'Line', 'IDP', 'Part', 'Reason', 'Qty'].includes(colKey)) {
            className = 'htCenter';
        }

        if (colKey === 'Qty') className += ' highlight-sisa';

        columnsConfig.push({
            data: colKey,
            title: colTitle,
            type: colType,
            numericFormat: colFormat ? {
                pattern: colFormat
            } : undefined,
            className: className,
            readOnly: true,
            renderer: colKey === 'Qty' ? footerRendererCustomTab1 : Handsontable.renderers.TextRenderer
        });
    }

    tbl_tab1 = new Handsontable(container, {
        data: [],
        columns: columnsConfig,
        colHeaders: headers,
        wordWrap: false,
        colWidths: dataCols1.map(key => colWidths1[key] || 100),
        rowHeaders: true,
        selectable: false,
        highlightRow: false,
        fillHandle: false,
        dropdownMenu: ['filter_by_value', 'filter_action_bar'],
        manualColumnResize: true,
        columnSorting: true,
        fixedRowsBottom: 0,
        filters: true,

        afterFilter: function() {
            clearTimeout(footerDebounce);
            footerDebounce = setTimeout(() => {
                updateTotalFooterTab1();
            }, 200);
        },

        width: '100%',
        stretchH: 'all',
        language: 'en-US',
        licenseKey: 'non-commercial-and-evaluation'
    });

    const BASE_HEADER_ROW1 = [
        '', '', '', '', '', '', '',
        {
            label: 'Defect Qty',
            colspan: 2
        },
        {
            label: 'Defect (%)',
            colspan: 2
        },
        ''
    ];

    const BASE_HEADER_ROW2 = [
        'Buyer', 'Date', 'IDP', 'Line',
        'Qty Inspection', 'Defect (All)', '%',
        '(+)', '(-)',
        '(+)', '(-)',
        'Jelek'
    ];
    // ==== SETTING UNTUK TABEL 2 ====
    let baseColumns = [{
            key: 'Buyer',
            header: 'Buyer',
            width: 110,
            className: 'htCenter htMiddle'
        },
        {
            key: 'Date',
            header: 'Date',
            width: 80,
            className: 'htCenter htMiddle'
        },
        {
            key: 'IDP',
            header: 'IDP',
            width: 90,
            className: 'htCenter htMiddle'
        },
        {
            key: 'Line',
            header: 'Line',
            width: 160,
            className: 'htCenter htMiddle'
        },
        {
            key: 'Finish_Qty',
            header: 'Qty<br>Hasil',
            width: 100,
            className: 'htRight highlight-sisa htMiddle',
            numericFormat: {
                pattern: '0,0'
            }
        },
        {
            key: 'Ruler_Qty',
            header: 'TTL<br>Defect',
            width: 100,
            className: 'htRight highlight-sisa htMiddle',
            numericFormat: {
                pattern: '0,0'
            }
        },
        {
            key: 'Presentase',
            header: '%',
            width: 70,
            className: 'htCenter htMiddle'
        },
        {
            key: 'TTL_Defect2_plus',
            header: '(+)',
            width: 70,
            className: 'htRight htMiddle',
            numericFormat: {
                pattern: '0,0'
            }
        },
        {
            key: 'TTL_Defect2_minus',
            header: '(-)',
            width: 70,
            className: 'htRight htMiddle',
            numericFormat: {
                pattern: '0,0'
            }
        },
        {
            key: 'Defect_Presentase_plus',
            header: '(+)',
            width: 70,
            className: 'htRight htMiddle'
        },
        {
            key: 'Defect_Presentase_minus',
            header: '(-)',
            width: 70,
            className: 'htRight htMiddle'
        },
        {
            key: 'Jelek',
            header: 'Jelek',
            width: 70,
            className: 'htCenter htMiddle'
        }
    ];


    let baseColHeaders = baseColumns.map(c => c.header);
    let baseColumnsConfig = baseColumns.map(c => ({
        data: c.key,
        width: c.width,
        readOnly: true,
        className: c.className,
        numericFormat: c.numericFormat
    }));
    const colFoot2 = {
        Finish_Qty: 4,
        Ruler_Qty: 5
    };


    let baseColumnsFootConfig = Object.entries(colFoot2).map(
        ([key, index]) => ({
            [key]: index
        })
    );


    tbl_tab2 = new Handsontable(container2, {
        data: [],
        colHeaders: baseColHeaders,
        nestedHeaders: [BASE_HEADER_ROW1, BASE_HEADER_ROW2],
        columns: baseColumnsConfig,
        rowHeaders: true,
        selectable: false,
        fillHandle: false,
        dropdownMenu: ['filter_by_value', 'filter_action_bar'],
        manualColumnResize: true,
        columnSorting: true,
        filters: true,
        afterFilter() {
            clearTimeout(filterDebounce);
            filterDebounce = setTimeout(() => {
                requestAnimationFrame(() => {
                    updateTotalFooter();
                });
            }, 200);
        },
        width: '100%',
        stretchH: 'none',
        fixedColumnsStart: 3,
        allowHtml: true,
        renderAllColumns: false,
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

        if (targetTab === 'defect') {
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

    document.getElementById('tab-defect').addEventListener('click', function() {
        switchTab('defect');
    });

    document.getElementById('tab-summary').addEventListener('click', function() {
        switchTab('summary');
    });


    $('#resetFilter').on('click', function() {
        const IDP = $('#IDP').val().trim();
        const start_date = $('#start_date').val();
        const end_date = $('#end_date').val();

        // Muat ulang data tab 1 dengan mode=1
        loadDataTab1(IDP, start_date, end_date, 1);
    });

    $('#resetFilter2').on('click', function() {

        const plugin = tbl_tab2.getPlugin('filters');

        // 1. Clear filter UI
        plugin.clearConditions();
        plugin.filter();

        // 2. Build ulang table dari SOURCE DATA
        rDataAndTotal(
            'Build',
            tbl_tab2,
            summarySourceData,
            tbl_tab2.getSettings().columns,
            new_colFoot2,
            3
        );
    });



    document.addEventListener('DOMContentLoaded', function() {
        const startInput = document.getElementById('start_date');
        const endInput = document.getElementById('end_date');
    });

    document.addEventListener('DOMContentLoaded', function() {
        const startInput = document.getElementById('start_date2');
        const endInput = document.getElementById('end_date2');

        // Tanggal hari ini
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');

        // Awal bulan (tanggal 01)
        const firstDay = `${yyyy}-${mm}-01`;
        const currentDay = `${yyyy}-${mm}-${dd}`;

        // Set default value
        startInput.value = firstDay;
        endInput.value = currentDay;
    });


    function prepareAndLoadData(data) {
        // 1. Filter data untuk menghapus baris "TOTAL" (asumsi kolom pertama adalah 'Buyer')
        const filteredData = data.filter(row => {
            // Cek jika kolom 'Buyer' (indeks 0 di data array) adalah 'TOTAL' atau 'Total'
            const buyerIndex = dataCols1.indexOf('Buyer');
            return row[buyerIndex] !== 'TOTAL' && row[buyerIndex] !== 'Total';
        });

        currentReportData = [...filteredData]; // Gunakan data yang sudah difilter

        // 2. Load data bersih ke tabel
        tbl_tab1.loadData(filteredData); // DATA HANYA BARIS DETAIL SAJA

        // 3. Perbarui total footer
        setTimeout(() => {
            updateTotalFooterTab1();
        }, 0);
    }


    function applyFooterMerge(footerRowIndex) {
        const startCol = dataCols1.indexOf("Buyer");
        const colspan = 8;

        tbl_tab1.updateSettings({
            mergeCells: [{
                row: footerRowIndex,
                col: startCol,
                rowspan: 1,
                colspan: colspan
            }]
        });
    }


    function removeAllTotalRows(hot) {
        for (let i = hot.countRows() - 1; i >= 0; i--) {
            const firstCol = hot.getDataAtCell(i, 0);
            if (firstCol === 'Total') {
                hot.alter('remove_row', i);
            }
        }
    }

    function footerRendererCustomTab1(instance, TD, row, col, prop, value, cellProperties) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);

        // Check metadata untuk memastikan ini adalah baris footer
        const meta = instance.getCellMeta(row, col);
        if (!meta || !meta.isFooter) {
            return;
        }

        TD.style.fontWeight = 'bold';
        TD.style.background = '#f5f5f5'; // Background abu-abu muda

        // Kolom 'Buyer' (kolom 0 setelah merge)
        if (col === dataCols1.indexOf("Buyer")) {
            TD.style.textAlign = 'center';
        }
        // Kolom 'Qty'
        else if (col === dataCols1.indexOf('Qty')) {
            TD.style.textAlign = 'center';
            if (value !== null && value !== undefined && value !== '') {
                TD.innerHTML = num_for(value, 0); // Format angka
            } else {
                TD.innerHTML = '';
            }
        }
    }

    function updateTotalFooterTab1() {
        const hot = tbl_tab1;
        if (!hot) return;

        // === 1. MATIKAN FOOTER & HAPUS FOOTER LAMA ===
        hot.updateSettings({
            fixedRowsBottom: 0
        });

        for (let r = hot.countRows() - 1; r >= 0; r--) {
            const meta = hot.getCellMeta(r, 0);
            if (meta && meta.isFooter) {
                hot.alter('remove_row', r);
            }
        }

        // === 2. AMBIL DATA VISUAL (SETELAH FILTER) & HITUNG TOTAL ===
        const visualData = hot.getData();
        if (!visualData || visualData.length === 0) {
            hot.render();
            return;
        }

        const columnsConfig = hot.getSettings().columns;
        let totalQty = 0;
        const qtyProp = 'Qty';
        const qtyColIndex = hot.propToCol(qtyProp);

        visualData.forEach((row, visualRowIndex) => {
            // Cek apakah baris ini adalah baris data, bukan footer yang tidak terhapus
            const meta = hot.getCellMeta(visualRowIndex, 0);
            if (meta && meta.isFooter) return;

            const val = row[qtyColIndex];
            totalQty += Number(val) || 0;
        });


        // === 3. INSERT FOOTER BARU ===
        const footerRow = hot.countRows();
        hot.alter('insert_row', footerRow);

        const buyerColIndex = dataCols1.indexOf("Buyer");
        const emplIndex = dataCols1.indexOf("empl");

        columnsConfig.forEach((col, c) => {
            let value = '';

            if (c === buyerColIndex) {
                value = 'TOTAL';
            } else if (col.data === qtyProp) {
                value = totalQty;
            } else if (col.data === 'empl' && emplIndex !== -1) {
                value = ''; // Kosongkan kolom 'empl' di footer
            }

            hot.setDataAtCell(footerRow, c, value);
            hot.setCellMeta(footerRow, c, 'isFooter', true);

            // Terapkan renderer kustom untuk semua sel di baris footer
            hot.setCellMeta(footerRow, c, 'renderer', footerRendererCustomTab1);
        });

        // === 4. KUNCI FOOTER & MERGE CELL ===
        // Colspan dihitung dari 'Buyer' hingga kolom sebelum 'Qty' (misal: 8 kolom)
        const colspan = dataCols1.indexOf('Qty');
        hot.updateSettings({
            fixedRowsBottom: 1,
            mergeCells: [{
                row: footerRow,
                col: buyerColIndex,
                rowspan: 1,
                colspan: colspan
            }]
        });

        hot.render();
    }

    function prepareAndLoadDataTab1(data) {
        // 1. Filter data untuk menghapus baris "TOTAL" dari data sumber
        const filteredData = data.filter(row => {
            const buyerIndex = dataCols1.indexOf('Buyer');

            // Memastikan penanganan baik untuk array of objects maupun array of arrays
            const buyerValue = Array.isArray(row) ? row[buyerIndex] : row['Buyer'];
            return buyerValue !== 'TOTAL' && buyerValue !== 'Total';
        });

        currentReportData = [...filteredData];

        // 2. Load data bersih ke tabel
        tbl_tab1.loadData(filteredData);

        // 3. Perbarui total footer dengan logika baru
        setTimeout(() => {
            updateTotalFooterTab1(); // Menggunakan nama fungsi baru
        }, 0);
    }

    $(document).on('click', '#search-button1', function() {
        const IDP = $('#IDP').val().trim();
        const start_date = $('#start_date').val();
        const end_date = $('#end_date').val();

        if (start_date && end_date && start_date > end_date) {
            alert("Start Date tidak boleh lebih besar dari End Date!");
            return;
        }

        // Tab 1 selalu mode = 1
        loadDataTab1(IDP, start_date, end_date, 1);
    });

    // 🔥 LOGIKA BARU: FUNGSI UTAMA UNTUK MEMUAT DATA TABEL MATCHING 🔥
    function loadDataTab1(IDP, Start_Date, End_Date, Mode) {
        $('#global-loading').fadeIn(0);

        $.ajax({
            url: BASE_URL + 'data_tab1',
            type: 'POST',
            data: {
                IDP: $('#IDP').val(),
                Start_Date: $('#start_date').val(),
                End_Date: $('#end_date').val(),
                Mode: Mode
            },
            dataType: 'json',
            success: function(res) {
                let tableData = res.data ?? [];
                prepareAndLoadDataTab1(tableData); // Menggunakan nama fungsi baru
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


    function recalcTotalAfterFilterClean() {
        const hot = tbl_tab2;
        if (!hot) return;

        // 🔥 WAJIB: lepas fixedRowsBottom dulu
        hot.updateSettings({
            fixedRowsBottom: 0
        });

        // 🔹 hapus footer lama
        for (let r = hot.countRows() - 1; r >= 0; r--) {
            const meta = hot.getCellMeta(r, 0);
            if (meta.isFooter) {
                hot.alter('remove_row', r);
            }
        }

        const visibleRows = getVisibleDataRows(hot);
        if (visibleRows.length === 0) return;

        // 🔹 hitung total
        const totals = {};
        Object.keys(new_colFoot2).forEach(k => totals[k] = 0);

        visibleRows.forEach(r => {
            const sourceRow = hot.toPhysicalRow(r);
            const sourceData = hot.getSourceDataAtRow(sourceRow);

            for (let key in totals) {
                totals[key] += Number(sourceData[key]) || 0;
            }
        });


        // 🔹 insert footer baru
        const footerRow = hot.countRows();
        hot.alter('insert_row', footerRow);

        hot.getSettings().columns.forEach((col, c) => {
            if (c === 0) {
                hot.setDataAtCell(footerRow, c, 'Total');
                hot.setCellMeta(footerRow, c, 'isFooter', true);
            } else if (totals[col.data] !== undefined) {
                hot.setDataAtCell(footerRow, c, totals[col.data]);

            }

            console.log(totals[col.data])
        });

        hot.updateSettings({
            fixedRowsBottom: 1,
            mergeCells: [{
                row: footerRow,
                col: 0,
                rowspan: 1,
                colspan: 4
            }]
        });

        hot.render();
    }

    function bodyRendererCustom(instance, TD, row, col, prop, value, cellProperties) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);

        const rowData = instance.getSourceDataAtRow(instance.toPhysicalRow(row));
        const qtyHasil = parseFloat(rowData.Finish_Qty) || 0;

        /* ===============================
         * 1. KOLOM PERSENTASE
         * =============================== */
        if (['Presentase', 'Defect_Presentase_plus', 'Defect_Presentase_minus'].includes(prop)) {
            let valDefect = 0;

            if (prop === 'Presentase') valDefect = parseFloat(rowData.Ruler_Qty) || 0;
            else if (prop === 'Defect_Presentase_plus') valDefect = parseFloat(rowData.TTL_Defect2_plus) || 0;
            else if (prop === 'Defect_Presentase_minus') valDefect = parseFloat(rowData.TTL_Defect2_minus) || 0;

            if (qtyHasil > 0 && valDefect > 0) {
                TD.innerHTML = ((valDefect / qtyHasil) * 100).toFixed(2) + '%';
            } else {
                TD.innerHTML = '';
            }

            TD.style.textAlign = 'right';
            if (prop === 'Presentase') TD.style.fontWeight = 'bold';
            return;
        }

        /* ===============================
         * 2. KOLOM UTAMA (WAJIB TAMPIL 0)
         * =============================== */
        if (['Finish_Qty', 'Ruler_Qty'].includes(prop)) {
            const numVal = parseFloat(value) || 0;
            TD.innerHTML = num_for(numVal, 0); // 🔥 0 tetap tampil
            TD.style.textAlign = 'right';
            return;
        }

        /* ===============================
         * 3. LAINNYA (0 DISEMBUNYIKAN)
         * =============================== */
        if (
            ['TTL_Defect2_plus', 'TTL_Defect2_minus', 'Jelek'].includes(prop) ||
            prop.endsWith('_plus') ||
            prop.endsWith('_minus')
        ) {
            const numVal = parseFloat(value) || 0;
            TD.innerHTML = numVal === 0 ? '' : num_for(numVal, 0);
            TD.style.textAlign = 'right';
            return;
        }


    }


    function bodyPartRenderer(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);

        // Parse ke number untuk memastikan pengecekan akurat
        const numValue = parseFloat(value);

        // === KONDISI KOSONG: null, undefined, string kosong, atau angka 0 ===
        if (
            value === null ||
            value === undefined ||
            value === '' ||
            numValue === 0 ||
            isNaN(numValue)
        ) {
            td.innerHTML = '';
        } else {
            // === FORMAT ANGKA JIKA BUKAN 0 ===
            td.innerHTML = num_for(numValue, 0);
        }

        td.style.textAlign = 'right';
        td.className = 'htRight htMiddle';
    }


    function footerRenderer(instance, TD, row, col, prop, value) {
        Handsontable.renderers.NumericRenderer.apply(this, arguments);

        TD.style.fontWeight = 'bold';
        TD.style.background = '#f5f5f5';
        TD.style.textAlign = col === 0 ? 'center' : 'right';

        if (typeof value === 'number') {
            TD.innerHTML = num_for(value);
        }
    }

    function num_for(value, decimal = 2) {
        if (value === null || value === undefined || isNaN(value)) {
            return '';
        }

        const num = Number(value);

        return Number.isInteger(num) ?
            num.toLocaleString('en-US') :
            num.toLocaleString('en-US', {
                minimumFractionDigits: decimal,
                maximumFractionDigits: decimal
            });
    }


    function rDataAndTotal(type, hot, data, columns, colFoot, colspan_total = 1) {

        /* ===============================
         * 1. INIT TOTAL
         * =============================== */
        const totals = {};
        Object.keys(colFoot).forEach(k => totals[k] = 0);

        /* ===============================
         * 2. HITUNG TOTAL (DATA SAJA)
         * =============================== */
        data.forEach(row => {
            Object.keys(colFoot).forEach(key => {
                const val = type === 'Build' ?
                    row[key] :
                    row[colFoot[key]];

                totals[key] += parseFloat(val || 0);
            });
        });

        /* ===============================
         * 3. BUILD FOOTER OBJECT
         * =============================== */
        const footer = {};
        columns.forEach((col, idx) => {
            if (idx === 0) {
                footer[col.data] = 'Total';
            } else if (totals[col.data] !== undefined) {
                footer[col.data] = num_for(totals[col.data]);
            } else {
                footer[col.data] = '';
            }
        });

        /* ===============================
         * 4. BUILD MODE
         * =============================== */
        if (type === 'Build') {

            hot.loadData([...data, footer]);
            const totalRowIndex = data.length;

            // tandai SELURUH BARIS sebagai footer
            for (let c = 0; c < hot.countCols(); c++) {
                hot.setCellMeta(totalRowIndex, c, 'isFooter', true);
            }

            hot.updateSettings({
                fixedRowsBottom: 1,
                mergeCells: [{
                    row: totalRowIndex,
                    col: 0,
                    rowspan: 1,
                    colspan: colspan_total
                }],
                cells(row) {
                    if (row === totalRowIndex) {
                        return {
                            renderer: footerRenderer
                        };
                    }
                }
            });

            hot.render();
            return;
        }

        /* ===============================
         * 5. UPDATE MODE (FILTER / SEARCH)
         * =============================== */

        // hapus footer lama kalau ada
        const lastRow = hot.countRows() - 1;
        if (hot.getCellMeta(lastRow, 0).isFooter) {
            hot.alter('remove_row', lastRow);
        }

        // insert footer baru
        hot.alter('insert_row', hot.countRows(), 1);
        const totalRowIndex = hot.countRows() - 1;

        columns.forEach((col, colIndex) => {
            hot.setDataAtCell(totalRowIndex, colIndex, footer[col.data] || '');
        });

        for (let c = 0; c < hot.countCols(); c++) {
            hot.setCellMeta(totalRowIndex, c, 'isFooter', true);
            hot.setCellMeta(totalRowIndex, c, 'renderer', footerRenderer);
        }

        hot.updateSettings({
            fixedRowsBottom: 1,
            mergeCells: [{
                row: totalRowIndex,
                col: 0,
                rowspan: 1,
                colspan: colspan_total
            }]
        });

        hot.render();
    }

    function footerRenderer(instance, TD, row, col, prop, value) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);
        TD.style.background = '#f5f5f5';
        TD.style.fontWeight = 'bold';

        if (col === 0) {
            TD.style.textAlign = 'center';
        }
    }

    function getVisibleDataRows(hot) {
        const visibleRows = [];

        const visualRowCount = hot.countRenderedRows();

        for (let visualRow = 0; visualRow < visualRowCount; visualRow++) {
            const physicalRow = hot.toPhysicalRow(visualRow);

            if (physicalRow === null) continue;

            const meta = hot.getCellMeta(physicalRow, 0);
            if (meta.isFooter) continue;

            visibleRows.push(physicalRow);
        }

        return visibleRows;
    }


    let filterDebounce;

    function debouncedRecalcTotal() {
        clearTimeout(filterDebounce);
        filterDebounce = setTimeout(() => {
            recalcAfterFilterTab2();
        }, 300);
    }

    function buildSummaryTable(res) {
        const data = res.data || [];

        // 🔹 Load data
        tbl_tab2.loadData(data);
        tbl_tab2.render();
    }

    $(document).on('click', '#search-button2', function() {
        const IDP = $('#IDP2').val().trim();
        const Buyer = $('#Buyer').val().trim();
        const start_date = $('#start_date2').val();
        const end_date = $('#end_date2').val();

        if (start_date && end_date && start_date > end_date) {
            alert("Start Date tidak boleh lebih besar dari End Date!");
            return;
        }
        loadDataTab2(IDP, Buyer, start_date, end_date, 3);
    });


    function totalRowRenderer(instance, td, row, col, prop, value, cellProperties) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);

        const buyerColIndex = instance.propToCol('Buyer');
        const buyerValue = instance.getDataAtCell(row, buyerColIndex);

        if (buyerValue === 'Total') {
            td.style.fontWeight = 'bold';
            td.style.background = '#f5f5f5';
            td.style.textAlign = 'center';

            td.innerHTML = num_for(value);
        }
    }

    function updateTotalFooter() {
        const hot = tbl_tab2;
        if (!hot) return;

        // Ambil semua kolom yang tersedia di tabel saat ini
        const columnsConfig = hot.getSettings().columns;

        // 1. Definisikan ulang kolom yang harus ditotal (Termasuk Part Dinamis)
        const columnsToTotal = [
            'Finish_Qty', 'Ruler_Qty', 'TTL_Defect2_plus', 'TTL_Defect2_minus', 'Jelek'
        ];

        // Masukkan kolom part dinamis (semua yang akhiran _plus atau _minus)
        columnsConfig.forEach(col => {
            if (col.data && (col.data.endsWith('_plus') || col.data.endsWith('_minus'))) {
                if (!columnsToTotal.includes(col.data)) {
                    columnsToTotal.push(col.data);
                }
            }
        });

        // 2. Bersihkan Footer Lama
        hot.updateSettings({
            fixedRowsBottom: 0
        });
        for (let r = hot.countRows() - 1; r >= 0; r--) {
            if (hot.getCellMeta(r, 0).isFooter) {
                hot.alter('remove_row', r);
            }
        }

        const rowCount = hot.countRows();
        if (rowCount === 0) return;

        // 3. Hitung Total
        const totals = {};
        columnsToTotal.forEach(key => totals[key] = 0);

        for (let r = 0; r < rowCount; r++) {
            const physicalRow = hot.toPhysicalRow(r);
            const rowData = hot.getSourceDataAtRow(physicalRow);
            if (!rowData || hot.getCellMeta(physicalRow, 0).isFooter) continue;

            columnsToTotal.forEach(key => {
                totals[key] += parseFloat(rowData[key]) || 0;
            });
        }

        const totalHasil = totals['Finish_Qty'] || 0;

        // 4. Tambahkan baris footer baru
        const footerRowIndex = hot.countRows();
        hot.alter('insert_row', footerRowIndex);

        columnsConfig.forEach((col, c) => {
            let value = '';
            const prop = col.data;

            if (c === 0) {
                value = 'TOTAL';
            }
            // Hitung Persentase di Footer
            else if (prop === 'Presentase') {
                const totalDefect = totals['Ruler_Qty'] || 0;
                value = totalHasil > 0 && totalDefect > 0 ? ((totalDefect / totalHasil) * 100).toFixed(2) + '%' : '';
            } else if (prop === 'Defect_Presentase_plus') {
                const tPlus = totals['TTL_Defect2_plus'] || 0;
                value = totalHasil > 0 && tPlus > 0 ? ((tPlus / totalHasil) * 100).toFixed(2) + '%' : '';
            } else if (prop === 'Defect_Presentase_minus') {
                const tMinus = totals['TTL_Defect2_minus'] || 0;
                value = totalHasil > 0 && tMinus > 0 ? ((tMinus / totalHasil) * 100).toFixed(2) + '%' : '';
            }
            // Tampilkan Total Angka (Termasuk Part)
            else if (totals[prop] !== undefined) {
                value = totals[prop] === 0 ? '' : totals[prop]; // Kosongkan jika total 0
            }

            hot.setDataAtCell(footerRowIndex, c, value);
            hot.setCellMeta(footerRowIndex, c, 'isFooter', true);
            hot.setCellMeta(footerRowIndex, c, 'renderer', footerRendererCustom);
        });

        // 5. Kunci Footer
        hot.updateSettings({
            fixedRowsBottom: 1,
            mergeCells: [{
                row: footerRowIndex,
                col: 0,
                rowspan: 1,
                colspan: 4
            }]
        });
        hot.render();
    }


    function footerRendererCustom(instance, TD, row, col, prop, value, cellProperties) {
        Handsontable.renderers.TextRenderer.apply(this, arguments);

        TD.style.fontWeight = 'bold';
        TD.style.background = '#f5f5f5';

        if (col >= 4) {
            TD.style.textAlign = 'right';

            if (value === "" || value === null || value === undefined) {
                TD.innerHTML = ''; // Hasilnya benar-benar bersih
            } else {
                if (typeof value === 'string' && value.includes('%')) {
                    TD.innerHTML = value;
                } else {
                    TD.innerHTML = num_for(value);
                }
            }
        } else {
            TD.style.textAlign = 'center';
        }
    }

    function loadDataTab2(IDP, Buyer, Start_Date, End_Date, Mode) {
        $('#global-loading').fadeIn(0);

        $.ajax({
            url: BASE_URL + 'data_tab2',
            type: 'POST',
            data: {
                IDP,
                Buyer,
                Start_Date,
                End_Date,
                Mode
            },
            dataType: 'json',
            success: function(res) {
                const parts = res.parts || [];
                let dynamicColumns2 = [];

                // 1. Build Dynamic Columns
                parts.forEach(p => {
                    dynamicColumns2.push({
                        data: p + '_plus',
                        width: 80,
                        readOnly: true,
                        renderer: bodyPartRenderer,
                        className: 'htRight htMiddle',

                    }, {
                        data: p + '_minus',
                        width: 80,
                        readOnly: true,
                        renderer: bodyPartRenderer,
                        className: 'htRight htMiddle',

                    });
                });

                // 2. Build Nested Headers
                let headerRow1 = [...BASE_HEADER_ROW1];
                let headerRow2 = [...BASE_HEADER_ROW2];

                parts.forEach(p => {
                    headerRow1.push({
                        label: p,
                        colspan: 2
                    });
                    headerRow2.push('(+)', '(-)');
                });

                // 3. Update Table Structure
                tbl_tab2.updateSettings({
                    columns: [...baseColumnsConfig, ...dynamicColumns2],
                    nestedHeaders: [headerRow1, headerRow2],
                    cells(row, col, prop) {
                        const cellProperties = {};
                        // Ambil jumlah baris total
                        const totalRows = this.instance.countRows();

                        // Jika data sudah di-load, cek apakah baris ini adalah baris terakhir (Footer)
                        // Kita asumsikan baris terakhir adalah footer jika jumlah baris > 0
                        if (totalRows > 0 && row === totalRows - 1) {
                            cellProperties.renderer = footerRendererCustom;
                        } else {
                            cellProperties.renderer = bodyRendererCustom;
                        }
                        return cellProperties;
                    }
                });

                // 4. Load Data
                tbl_tab2.loadData(res.data);

                // 5. Update Daftar Kolom yang akan ditotal (Array of Strings)
                new_colFoot2 = [
                    'Finish_Qty',
                    'Ruler_Qty',
                    ...parts.flatMap(p => [p + '_plus', p + '_minus'])
                ];

                // 6. Jalankan Footer
                updateTotalFooter();
            },
            error: function(xhr) {
                console.error('AJAX Error:', xhr.responseText);
            },
            complete: function() {
                $('#global-loading').fadeOut(0);
            }
        });
    }

    // document.getElementById('fullscreenToggle').addEventListener('click', function() {
    //     const fullscreenWrap = document.querySelector('.fullscreen-wrap');
    //     const toggleButton = this;
    //     const isFullscreen = fullscreenWrap.classList.toggle('handsontable-only-fullscreen');

    //     const searchBar = fullscreenWrap.querySelector('.search-and-fullscreen-container');
    //     const footer = document.getElementById('handsontable-footer');
    //     const rightActions = fullscreenWrap.querySelector('.right-actions-container');

    //     if (isFullscreen) {
    //         // Sembunyikan elemen di luar tabel
    //         searchBar?.classList.add('hidden-during-fullscreen');
    //         rightActions?.classList.add('hidden-during-fullscreen');

    //         // Tampilkan footer & pindahkan tombol minimize ke atas kanan layar
    //         footer?.classList.remove('hidden-during-fullscreen');
    //         toggleButton.innerHTML = '🗗';
    //         toggleButton.title = 'Minimize';
    //         toggleButton.classList.add('fullscreen-btn-moved');
    //         document.body.appendChild(toggleButton);

    //     } else {
    //         // Kembalikan semua
    //         searchBar?.classList.remove('hidden-during-fullscreen');
    //         rightActions?.classList.remove('hidden-during-fullscreen');

    //         toggleButton.innerHTML = '⛶';
    //         toggleButton.title = 'Fullscreen';
    //         toggleButton.classList.remove('fullscreen-btn-moved');
    //         rightActions.appendChild(toggleButton);
    //     }

    //     setTimeout(() => tbl_tab1?.updateSettings({}), 100);
    // });

    document.getElementById('fullscreenToggle2').addEventListener('click', function() {
        const fullscreenWrap = document.querySelector('.fullscreen-wrap2');
        const toggleButton = this;
        const isFullscreen = fullscreenWrap.classList.toggle('handsontable-only-fullscreen');

        const searchBar = fullscreenWrap.querySelector('.search-and-fullscreen-container2');
        const rightActions = fullscreenWrap.querySelector('.right-actions-container');

        if (isFullscreen) {
            searchBar?.classList.add('hidden-during-fullscreen');
            rightActions?.classList.add('hidden-during-fullscreen');

            toggleButton.innerHTML = '🗗';
            toggleButton.title = 'Minimize';
            toggleButton.classList.add('fullscreen-btn-moved');
            document.body.appendChild(toggleButton);

            // === APPLY FULLSCREEN HEIGHT ===
            setTimeout(() => {
                const availableHeight = window.innerHeight - 20; // 20px padding/buffer
                tbl_tab2.updateSettings({
                    height: availableHeight
                });
                tbl_tab2.render();
            }, 100);

        } else {

            searchBar?.classList.remove('hidden-during-fullscreen');
            rightActions?.classList.remove('hidden-during-fullscreen');

            toggleButton.innerHTML = '⛶';
            toggleButton.title = 'Fullscreen';
            toggleButton.classList.remove('fullscreen-btn-moved');
            rightActions.appendChild(toggleButton);

            // === KEMBALIKAN HEIGHT NORMAL ===
            setTimeout(() => {
                tbl_tab2.updateSettings({
                    height: 620 // tinggi default kamu
                });
                tbl_tab2.render();
            }, 100);
        }
    });



    document.addEventListener('DOMContentLoaded', () => {

        const IDP = document.getElementById('IDP'); // ✅ PERBAIKAN: ID input PO yang BENAR

        function toggleActive(activeButton, inactiveButton, mode) {
            const IDP = poInput.value.trim();

            activeButton.classList.add('active-btn');
            inactiveButton.classList.remove('active-btn');
            loadDataTab1(IDP, mode);
        }


        if (IDP) {
            loadDataTab1(IDP);
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        const IDP2 = document.getElementById('IDP2');
        const Buyer = document.getElementById('Buyer');

        function toggleActive2(activeButton, inactiveButton, mode) {
            const IDP2 = IDP2.value.trim();
            const Buyer = Buyer.value.trim();
            if (!IDP2) {
                alert('Masukkan IDP/PO Number terlebih dahulu!');
                return;
            }
            activeButton.classList.add('active-btn');
            inactiveButton.classList.remove('active-btn');
            loadDataTab2(IDP2, Buyer, mode);
        }

        if (IDP2) {
            loadDataTab2(IDP2, Buyer, 'match');
        }
    });

    function unduh_excel(base64Data, filename) {
        const link = document.createElement('a');
        link.href = 'data:application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;base64,' + base64Data;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }

    $(document).on('click', '#exportExcelBtn2', function() {

        function escapeHtml(text) {
            if (text === null || text === undefined) return '';
            return String(text)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        // Ambil header dari Handsontable
        let headers = [];
        try {
            headers = tbl_tab2.getColHeader();
        } catch (e) {
            headers = [];
        }

        // Bersihkan wrapper <div>, tapi JANGAN ubah <br>
        headers = headers.map(h => {
            if (!h && h !== 0) return '';

            let s = String(h);

            // Jika header berupa div-wrapper (default renderer)
            s = s.replace(/^\s*<div[^>]*>/i, '')
                .replace(/<\/div>\s*$/i, '');

            return s.trim();
        });

        // Generate THEAD
        let thead = '<thead><tr>';
        headers.forEach(h => thead += `<th>${h}</th>`);
        thead += '</tr></thead>';

        // Ambil data body
        const data = tbl_tab2.getData() || [];

        // Build TBODY
        let tbody = '<tbody>';
        data.forEach(row => {
            tbody += '<tr>';
            for (let i = 0; i < headers.length; i++) {
                let value = row[i] ?? '';
                tbody += `<td>${escapeHtml(value)}</td>`;
            }
            tbody += '</tr>';
        });
        tbody += '</tbody>';

        const Start_Date = $('#start_date2').val();
        const End_Date = $('#end_date2').val();
        const reportName = `Report-Defect-Steam(${Start_Date})_to_(${End_Date})`;

        $.ajax({
            beforeSend: function() {
                $('#global-loading').fadeIn(0);
            },

            url: BASE_URL + 'export_excel',
            type: 'POST',
            data: {
                report: reportName,
                thead: thead,
                tbody: tbody
            },
            dataType: 'json',

            success: function(res) {
                if (res?.enbinary && res?.file_name) {
                    unduh_excel(res.enbinary, res.file_name);
                } else {
                    console.error('Invalid response:', res);
                }
                $('#global-loading').fadeOut(0);
            },

            error: function(xhr, status, err) {
                console.error('Export AJAX error:', status, err, xhr.responseText);
                alert('Gagal melakukan export. Cek console untuk detail.');
                $('#global-loading').fadeOut(0);
            }
        });

    });

    $(document).on('click', '#printpdf1', function() {
        if (!tbl_tab2) {
            alert('Tabel belum siap!');
            return;
        }

        // 1. Ambil seluruh data dan header dari Handsontable
        const data = tbl_tab2.getData();
        const headers = tbl_tab2.getColHeader(); // Sudah termasuk dynamic headers

        const po = $('#IDP2').val();
        const Start_Date = $('#start_date2').val();
        const End_Date = $('#end_date2').val();
        // 2. Bangun thead HTML
        let theadHTML = '<thead><tr>';
        headers.forEach(h => {
            theadHTML += `<th>${h}</th>`;
        });
        theadHTML += '</tr></thead>';

        // 3. Bangun tbody HTML sesuai jumlah kolom dinamis
        let tbodyHTML = '<tbody>';

        data.forEach(row => {
            tbodyHTML += '<tr>'; // buka row

            headers.forEach((h, index) => {
                let cell = row[index];

                // null / undefined → kosong
                if (cell === null || cell === undefined) cell = '';

                // Amankan tipe data
                cell = String(cell);

                tbodyHTML += `<td>${cell}</td>`;
            });

            tbodyHTML += '</tr>'; // tutup row
        });

        tbodyHTML += '</tbody>';

        $('#global-loading').fadeIn(0);

        // 4. Kirim AJAX ke controller print
        $.ajax({
            url: '<?= base_url('s_controller/print') ?>',
            type: 'POST',
            data: {
                thead: theadHTML,
                tbody: tbodyHTML,
                po: po,
                start_date: Start_Date,
                end_date: End_Date
            },
            success: function(res) {
                setTimeout(() => {
                    $('#printFrame').contents().find('html').html(res);
                }, 100);

                setTimeout(() => {
                    const framePrint = document.getElementById('printFrame').contentWindow;
                    framePrint.focus();
                    framePrint.print();
                }, 300);
            },
            error: function(xhr) {
                console.error('AJAX Error:', xhr.responseText);
                alert("Terjadi kesalahan saat mencetak PDF.");
            },
            complete: function() {
                $('#global-loading').fadeOut(400);
            }
        });
    });
</script>