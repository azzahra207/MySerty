@extends('layouts.app')
@section('page-title', 'Editor Sertifikat')
@section('breadcrumb', 'Sertifikat / Editor')

@push('styles')
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Pinyon+Script&family=Dancing+Script:wght@400;700&family=Playfair+Display:ital,wght@0,400;0,700;1,400;1,700&family=Lora:ital,wght@0,400;0,700;1,400;1,700&family=Cinzel:wght@400;700&family=Montserrat:ital,wght@0,400;0,700;1,400;1,700&family=Poppins:ital,wght@0,400;0,700;1,400;1,700&family=Great+Vibes&family=Alex+Brush&family=Sacramento&family=Cormorant+Garamond:ital,wght@0,400;0,700;1,400&family=Merriweather:ital,wght@0,400;0,700;1,400&family=Raleway:wght@400;700&family=Oswald:wght@400;700&family=Roboto:ital,wght@0,400;0,700;1,400&family=Open+Sans:ital,wght@0,400;0,700;1,400&family=Inter:wght@400;700&family=Quicksand:wght@400;700&family=Rubik:ital,wght@0,400;0,700;1,400&display=swap">
<style>
.main-content {
    padding: 0 !important;
    max-width: none !important;
    margin: 0 !important;
}

.ed {
    --ed-line: #e5cf86;
    --ed-primary: #1e2a3e;
    --ed-gold: #e5bc62;
    --ed-gold-hover: #d9ab4c;
    --ed-sel: #fdf3dc;
    display: flex;
    flex-direction: column;
    background: #fff;
    color: #1e2a3e;
    font-size: 14px;
    height: calc(100vh - var(--topbar-height));
    height: calc(100dvh - var(--topbar-height));
}

.ed-bar {
    height: 52px;
    flex: none;
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 0 14px;
    background: #fffaf0;
    border-bottom: 1px solid var(--ed-line);
}

#saveBtn {
    background: var(--ed-gold);
    border-color: var(--ed-gold);
    color: #1e2a3e;
    font-weight: 600;
}
#saveBtn:hover {
    background: var(--ed-gold-hover);
    border-color: var(--ed-gold-hover);
    color: #1e2a3e;
}

#exportBtn {
    background: var(--ed-primary);
    border-color: var(--ed-primary);
    color: #fff;
    font-weight: 600;
}
#exportBtn:hover {
    background: #2c3e58;
    border-color: #2c3e58;
}

#addTextBtn {
    background: var(--ed-primary);
    border-color: var(--ed-primary);
    color: var(--ed-gold);
    font-weight: 600;
}
#addTextBtn:hover {
    background: #2c3e58;
    border-color: #2c3e58;
    color: var(--ed-gold);
}

#addImgBtn,
#addQrBtn {
    background: #fffaf0;
    border-color: var(--ed-line);
    color: #1e2a3e;
    font-weight: 600;
}
#addImgBtn:hover,
#addQrBtn:hover {
    background: var(--ed-sel);
    border-color: var(--ed-gold);
    color: #1e2a3e;
}

#pname {
    border-color: transparent;
    font-weight: 600;
    max-width: 320px;
}

#pname:hover,
#pname:focus {
    border-color: var(--ed-line);
}

.ed-body {
    flex: 1;
    display: flex;
    min-height: 0;
}

.ed-left {
    width: 340px;
    flex: none;
    border-right: 1px solid var(--ed-line);
    display: flex;
    flex-direction: column;
    min-height: 0;
}

.ed-left .nav-link {
    border: 0;
    border-bottom: 2px solid transparent;
    border-radius: 0;
    font-weight: 600;
    color: #64748b;
}

.ed-left .nav-link.active {
    color: var(--ed-primary);
    border-bottom-color: var(--ed-gold);
    background: #fffaf0;
}

.ed-pane {
    flex: 1;
    overflow: auto;
    padding: 14px;
}

.fi {
    min-width: 0;
}

.fi.active {
    border-color: var(--ed-gold) !important;
    background: var(--ed-sel) !important;
    color: #1e2a3e !important;
}

.chip {
    border: 1px solid var(--ed-line);
    background: #fffaf0;
    color: #8a6d1a;
    border-radius: 99px;
    padding: 1px 9px;
    font-size: 12px;
    cursor: pointer;
}

.dtable {
    max-height: 340px;
    overflow: auto;
}

.dtable th {
    position: sticky;
    top: 0;
    background: #fffaf0;
    color: #1e2a3e;
    white-space: nowrap;
}

.dtable td {
    padding: 0;
}

.dtable td.n {
    padding: 2px 6px;
    color: #94a3b8;
    cursor: pointer;
    width: 34px;
}

.dtable input {
    border: 0;
    border-radius: 0;
    min-width: 120px;
    background: transparent;
}

.dtable tr.on td {
    background: var(--ed-sel);
}

.ed-center {
    flex: 1;
    display: flex;
    flex-direction: column;
    min-width: 0;
    background: #f3ede0;
}

.ed-tool {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-bottom: 1px solid var(--ed-line);
    background: #fffaf0;
    font-size: 13px;
}

#stageWrap {
    flex: 1;
    overflow: auto;
    display: flex;
    padding: 24px;
}

#stageBox {
    margin: auto;
    flex: none;
    position: relative;
}

#stage {
    position: absolute;
    left: 0;
    top: 0;
    transform-origin: 0 0;
    box-shadow: 0 6px 30px #0002;
    user-select: none;
    touch-action: none;
}

.fld {
    position: absolute;
    cursor: move;
    white-space: pre;
    line-height: 1.2;
    outline: 1px dashed transparent;
}

.fld:hover {
    outline-color: var(--ed-gold);
}

.fld.on {
    outline: 2px dashed var(--ed-gold);
}

.fld .in {
    width: 100%;
    background-color: rgba(255, 255, 255, 0.6);
    box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.6);
    border-radius: 2px;
}

.fld.t-image .in,
.fld.t-qrcode .in {
    height: 100%;
}

.fld img,
.fld svg {
    width: 100%;
    height: 100%;
    display: block;
    pointer-events: none;
}

.fld .ph {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f1f5f9;
    color: #94a3b8;
    font: 12px sans-serif;
    border: 1px dashed #cbd5e1;
}

.fld .rh {
    display: none;
    position: absolute;
    right: -7px;
    bottom: -7px;
    width: 14px;
    height: 14px;
    background: var(--ed-gold);
    border: 2px solid var(--ed-primary);
    border-radius: 3px;
    cursor: nwse-resize;
}

.fld.on .rh {
    display: block;
}

#pFont option[value="Poppins"] { font-family: 'Poppins', sans-serif; }
#pFont option[value="Montserrat"] { font-family: 'Montserrat', sans-serif; }
#pFont option[value="Playfair Display"] { font-family: 'Playfair Display', serif; }
#pFont option[value="Lora"] { font-family: 'Lora', serif; }
#pFont option[value="Cinzel"] { font-family: 'Cinzel', serif; }
#pFont option[value="Pinyon Script"] { font-family: 'Pinyon Script', cursive; }
#pFont option[value="Dancing Script"] { font-family: 'Dancing Script', cursive; }
#pFont option[value="Arial"] { font-family: 'Arial', sans-serif; }
#pFont option[value="Times New Roman"] { font-family: 'Times New Roman', serif; }
#pFont option[value="Great Vibes"] { font-family: 'Great Vibes', cursive; }
#pFont option[value="Alex Brush"] { font-family: 'Alex Brush', cursive; }
#pFont option[value="Sacramento"] { font-family: 'Sacramento', cursive; }
#pFont option[value="Cormorant Garamond"] { font-family: 'Cormorant Garamond', serif; }
#pFont option[value="Merriweather"] { font-family: 'Merriweather', serif; }
#pFont option[value="Raleway"] { font-family: 'Raleway', sans-serif; }
#pFont option[value="Oswald"] { font-family: 'Oswald', sans-serif; }
#pFont option[value="Roboto"] { font-family: 'Roboto', sans-serif; }
#pFont option[value="Open Sans"] { font-family: 'Open Sans', sans-serif; }
#pFont option[value="Inter"] { font-family: 'Inter', sans-serif; }
#pFont option[value="Quicksand"] { font-family: 'Quicksand', sans-serif; }
#pFont option[value="Rubik"] { font-family: 'Rubik', sans-serif; }
#pFont option {
    font-size: 16px;
    padding: 5px;
}

.vguide {
    position: absolute;
    top: 0;
    bottom: 0;
    width: 0;
    border-left: 1px dashed #ef4444;
    pointer-events: none;
    display: none;
}

.add-btn {
    font-size: 12px;
    padding: 8px 4px;
}

@media (max-width: 860px) {
    .ed-body {
        flex-direction: column-reverse;
    }

    .ed-left {
        width: 100%;
        height: 45%;
        border-right: 0;
        border-top: 1px solid var(--ed-line);
    }

    #pname {
        max-width: 140px;
    }

    .hide-sm {
        display: none !important;
    }

    #stageWrap {
        padding: 12px;
    }
}

/* ===== MODE GELAP EDITOR ===== */
[data-bs-theme="dark"] .ed {
    --ed-line: #2a3952;
    --ed-primary: #e5bc62;
    --ed-sel: #22324c;
    background: #162235;
    color: #e2e8f0;
}
[data-bs-theme="dark"] .ed-bar,
[data-bs-theme="dark"] .ed-tool {
    background: #141e2e;
    border-color: #2a3952;
    color: #e2e8f0;
}
[data-bs-theme="dark"] .ed-left {
    background: #162235;
    border-color: #2a3952;
}
[data-bs-theme="dark"] .ed-left .nav-link {
    color: #9fb0c8;
}
[data-bs-theme="dark"] .ed-left .nav-link.active {
    background: #1c293f;
    color: #e5bc62;
    border-bottom-color: #e5bc62;
}
[data-bs-theme="dark"] .ed-center {
    background: #0e1623;
}
[data-bs-theme="dark"] #pname {
    background: transparent;
    color: #f8fafc;
}
[data-bs-theme="dark"] #exportBtn {
    background: #253652;
    border-color: #3c5174;
    color: #f8fafc;
}
[data-bs-theme="dark"] .fi.active {
    background: #22324c !important;
    border-color: #e5bc62 !important;
    color: #f8fafc !important;
}
[data-bs-theme="dark"] .chip {
    background: #1c293f;
    border-color: #324461;
    color: #e5bc62;
}
[data-bs-theme="dark"] .dtable th {
    background: #1c293f;
    color: #e5bc62;
}
[data-bs-theme="dark"] .dtable tr.on td {
    background: #22324c;
}
[data-bs-theme="dark"] .ed .form-control,
[data-bs-theme="dark"] .ed .form-select {
    background-color: #0f1724;
    color: #f1f5f9;
    border-color: #324461;
}
[data-bs-theme="dark"] .ed .btn-light {
    background-color: #1c293f;
    border-color: #324461 !important;
    color: #e2e8f0;
}
[data-bs-theme="dark"] #addTextBtn {
    background: #e5bc62;
    border-color: #e5bc62;
    color: #1e2a3e;
}
[data-bs-theme="dark"] #addImgBtn,
[data-bs-theme="dark"] #addQrBtn {
    background: #1c293f;
    border-color: rgba(229, 188, 98, 0.45);
    color: #e5bc62;
}
[data-bs-theme="dark"] #addImgBtn:hover,
[data-bs-theme="dark"] #addQrBtn:hover {
    background: #22324c;
    border-color: #e5bc62;
    color: #f8fafc;
}
</style>
@endpush

@section('content')
<div class="ed">
    <div class="ed-bar">
        <a class="btn btn-light border btn-sm" href="{{ $urls['index'] }}" title="Kembali" aria-label="Kembali">
            <i class="bi bi-arrow-left"></i>
        </a>
        <input id="pname" class="form-control form-control-sm" aria-label="Judul sertifikat" value="{{ $project['name'] }}">
        <span id="status" class="small text-muted text-nowrap hide-sm"></span>
        <span class="flex-grow-1"></span>
        <div class="btn-group btn-group-sm" role="group" aria-label="Riwayat edit">
            <button type="button" class="btn btn-light border" id="undoBtn" title="Undo (Ctrl+Z)" disabled>
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
            <button type="button" class="btn btn-light border" id="redoBtn" title="Redo (Ctrl+Y)" disabled>
                <i class="bi bi-arrow-clockwise"></i>
            </button>
        </div>
        <button type="button" class="btn btn-light border btn-sm" id="bgBtn">
            <i class="bi bi-image me-1"></i><span class="hide-sm">Ganti background</span>
        </button>
        <input type="file" id="bgFile" accept="image/png,image/jpeg,image/webp" hidden>
        <button type="button" class="btn btn-success btn-sm" id="saveBtn">
            <i class="fas fa-save"></i> <span class="hide-sm"> Simpan</span>
        </button>
        <button type="button" class="btn btn-primary btn-sm" id="exportBtn">
            <i class="bi bi-download me-1"></i> <span class="hide-sm"> Ekspor</span>
        </button>
        <button type="button" class="btn btn-outline-primary btn-sm" id="emailBtn">
            <i class="bi bi-envelope me-1"></i> <span class="hide-sm"> Kirim Email</span>
        </button>
    </div>

    <div class="ed-body">
        <div class="ed-left">
            <ul class="nav nav-fill border-bottom">
                <li class="nav-item">
                    <button type="button" class="nav-link active" data-tab="elem">Elemen</button>
                </li>
                <li class="nav-item">
                    <button type="button" class="nav-link" data-tab="data">
                        Data <span id="rowCount" class="badge text-bg-light border"></span>
                    </button>
                </li>
            </ul>

            {{-- ============ TAB ELEMEN ============ --}}
            <div class="ed-pane" id="t-elem">
                <div class="small fw-semibold mb-2">Tambah elemen</div>
                <div class="row g-2">
                    <div class="col-4">
                        <button type="button" class="btn btn-success w-100 add-btn" id="addTextBtn">
                            <i class="bi bi-fonts d-block fs-5"></i>Teks
                        </button>
                    </div>
                    <div class="col-4">
                        <button type="button" class="btn btn-outline-success w-100 add-btn" id="addImgBtn">
                            <i class="bi bi-image d-block fs-5"></i>Gambar
                        </button>
                    </div>
                    <div class="col-4">
                        <button type="button" class="btn btn-outline-success w-100 add-btn" id="addQrBtn">
                            <i class="bi bi-qr-code d-block fs-5"></i>QR code
                        </button>
                    </div>
                </div>
                <input type="file" id="imgFile" accept="image/png,image/jpeg,image/webp" hidden>
                <div class="form-text">Setiap <b>label</b> elemen teks menjadi satu kolom di tab Data.</div>

                <div class="d-grid gap-2 my-3" id="flist"></div>

                <div id="props" class="d-none border-top pt-3">
                    <label class="form-label small fw-semibold mb-1" for="pLabel">Label (nama kolom data)</label>
                    <input id="pLabel" class="form-control form-control-sm">

                    {{-- teks --}}
                    <div id="boxText" class="mt-2">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="pStatic">
                            <label class="form-check-label small" for="pStatic">Teks tetap (tidak diambil dari data)</label>
                        </div>
                        <div id="rowText" class="mt-1 d-none">
                            <textarea id="pText" rows="2" class="form-control form-control-sm" aria-label="Isi teks tetap"></textarea>
                        </div>
                        <label class="form-label small fw-semibold mb-1 mt-2" for="pFont">Font</label>
                        <select id="pFont" class="form-select form-select-sm"></select>
                        <div class="row g-2 mt-1">
                            <div class="col">
                                <label class="form-label small fw-semibold mb-1" for="pSize">Ukuran (px)</label>
                                <input id="pSize" type="number" min="4" max="2000" class="form-control form-control-sm">
                            </div>
                            <div class="col">
                                <label class="form-label small fw-semibold mb-1" for="pColor">Warna</label>
                                <input id="pColor" type="color" class="form-control form-control-sm form-control-color w-100">
                            </div>
                        </div>
                        <div class="row g-2 mt-1">
                            <div class="col">
                                <div class="small fw-semibold mb-1">Rata</div>
                                <div class="btn-group btn-group-sm w-100" id="pAlign">
                                    <button type="button" class="btn btn-outline-secondary" data-v="left" title="Kiri"><i class="bi bi-text-left"></i></button>
                                    <button type="button" class="btn btn-outline-secondary" data-v="center" title="Tengah"><i class="bi bi-text-center"></i></button>
                                    <button type="button" class="btn btn-outline-secondary" data-v="right" title="Kanan"><i class="bi bi-text-right"></i></button>
                                </div>
                            </div>
                            <div class="col">
                                <div class="small fw-semibold mb-1">Gaya</div>
                                <div class="btn-group btn-group-sm w-100">
                                    <button type="button" class="btn btn-outline-secondary" id="pBold" title="Tebal"><i class="bi bi-type-bold"></i></button>
                                    <button type="button" class="btn btn-outline-secondary" id="pItalic" title="Miring"><i class="bi bi-type-italic"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- gambar --}}
                    <div id="boxImg" class="mt-2">
                        <div class="d-flex align-items-center gap-2">
                            <img id="pImgPrev" alt="Pratinjau" class="border rounded bg-light" style="width:64px;height:64px;object-fit:contain">
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="pImgChange">
                                <i class="bi bi-arrow-repeat me-1"></i>Ganti gambar
                            </button>
                        </div>
                    </div>

                    {{-- QR --}}
                    <div id="boxQr" class="mt-2">
                        <label class="form-label small fw-semibold mb-1" for="pQrText">Isi QR code</label>
                        <textarea id="pQrText" rows="2" class="form-control form-control-sm"></textarea>
                        <div class="form-text">Pakai <b>&#123;&#123;Label&#125;&#125;</b> agar berbeda tiap penerima. Klik label:</div>
                        <div class="d-flex flex-wrap gap-1 mt-1" id="pQrChips"></div>
                        <div class="row g-2 mt-1">
                            <div class="col">
                                <label class="form-label small fw-semibold mb-1" for="pQrColor">Warna</label>
                                <input id="pQrColor" type="color" class="form-control form-control-sm form-control-color w-100">
                            </div>
                            <div class="col d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="pQrBg">
                                    <label class="form-check-label small" for="pQrBg">Latar putih</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- umum --}}
                    <div class="row g-2 mt-1">
                        <div class="col">
                            <label class="form-label small fw-semibold mb-1" for="pX">X</label>
                            <input id="pX" type="number" class="form-control form-control-sm">
                        </div>
                        <div class="col">
                            <label class="form-label small fw-semibold mb-1" for="pY">Y</label>
                            <input id="pY" type="number" class="form-control form-control-sm">
                        </div>
                        <div class="col">
                            <label class="form-label small fw-semibold mb-1" for="pW">Lebar</label>
                            <input id="pW" type="number" min="10" class="form-control form-control-sm">
                        </div>
                    </div>
                    <label class="form-label small fw-semibold mb-1 mt-2" for="pOpacity">Transparansi: <span id="pOpacityVal"></span></label>
                    <input id="pOpacity" type="range" min="10" max="100" class="form-range">
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="centerBtn">
                            <i class="bi bi-arrows-collapse-vertical me-1"></i>Ke tengah
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="upBtn" title="Ke depan"><i class="bi bi-layer-forward"></i></button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="downBtn" title="Ke belakang"><i class="bi bi-layer-backward"></i></button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="dupBtn">
                            <i class="bi bi-copy me-1"></i>Duplikat
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" id="delBtn">
                            <i class="bi bi-trash me-1"></i>Hapus
                        </button>
                    </div>
                </div>
            </div>

            {{-- ============ TAB DATA ============ --}}
            <div class="ed-pane d-none" id="t-data">
                <p class="form-text mt-0">Satu baris = satu sertifikat. Kolom <b>Nama Penerima</b>, <b>Nomor Sertifikat</b>, dan <b>Email</b> selalu ada, lalu diikuti label elemen teks. Jika Nama kosong, dipakai isi elemen teks pertama. Jika Nomor kosong, dibuat otomatis. Header CSV harus sama dengan nama kolom.</p>
                <p class="form-text mt-0"><strong>Tata cara: </strong>Download template &rarr; Edit dan masukkan data sesuai label elemen &rarr; Save as sebagai format CSV &rarr; Upload file CSV</p>
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <button type="button" class="btn btn-outline-success btn-sm" id="importBtn">
                        <i class="bi bi-filetype-csv me-1"></i>Import CSV
                    </button>
                    <input type="file" id="csvFile" accept=".csv,.txt" hidden>
                    <input type="file" id="rowImgFile" accept="image/png,image/jpeg,image/webp" hidden>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="tplBtn">
                        <i class="bi bi-download me-1"></i>Template Excel
                    </button>
                    <button type="button" class="btn btn-outline-secondary btn-sm" id="addRowBtn">
                        <i class="bi bi-plus-lg me-1"></i>Baris
                    </button>
                    <button type="button" class="btn btn-outline-danger btn-sm" id="clearBtn">Kosongkan</button>
                </div>
                <div id="importMsg"></div>
                <div class="dtable border rounded" id="dtable"></div>
            </div>
        </div>

        <div class="ed-center">
            <div class="ed-tool">
                Pratinjau
                <button type="button" class="btn btn-light border btn-sm py-0" id="prevRow" aria-label="Sebelumnya">
                    <i class="bi bi-chevron-left"></i>
                </button>
                <b id="rowLabel">-</b>
                <button type="button" class="btn btn-light border btn-sm py-0" id="nextRow" aria-label="Berikutnya">
                    <i class="bi bi-chevron-right"></i>
                </button>
                <span class="flex-grow-1"></span>
                <span id="sizeLabel" class="text-muted hide-sm me-2"></span>
                <div class="btn-group btn-group-sm">
                    <button type="button" class="btn btn-light border py-0" id="zoomOut" aria-label="Perkecil"><i class="bi bi-zoom-out"></i></button>
                    <button type="button" class="btn btn-light border py-0 fw-semibold" id="zoomLabel" style="min-width:54px" title="Klik untuk 100%">100%</button>
                    <button type="button" class="btn btn-light border py-0" id="zoomIn" aria-label="Perbesar"><i class="bi bi-zoom-in"></i></button>
                </div>
                <button type="button" class="btn btn-light border btn-sm py-0" id="zoomFit">
                    <i class="bi bi-arrows-angle-contract me-1"></i><span class="hide-sm">Pas layar</span>
                </button>
            </div>
            <div id="stageWrap">
                <div id="stageBox">
                    <div id="stage" style="background-image: url('{{ asset('storage/' . $sertifikat->Background) }}'); background-size: 100% 100%; background-repeat: no-repeat;">
                        <div class="vguide" id="vguide"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Ekspor Nomor-->
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ekspor Sertifikat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Format</label>
                        <select id="expFormat" class="form-select">
                            <option value="png">PNG (Zip)</option>
                            <option value="jpg">JPG (Zip)</option>
                            <option value="pdf">PDF (Zip)</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Cari Penerima</label>
                        <input type="text" id="expSearch" class="form-control" placeholder="Ketik nama penerima...">
                    </div>
                </div>
                <div class="border rounded p-2" style="max-height: 300px; overflow-y: auto;">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="expAll" checked>
                        <label class="form-check-label fw-bold" for="expAll">Pilih Semua</label>
                    </div>
                    <div id="expList"></div>
                </div>
                <div class="progress mt-3 d-none" id="expProgress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: 0%"></div>
                </div>
                <div class="small text-muted mt-2" id="expStatus"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="expGo">Mulai Download</button>
            </div>
        </div>
    </div>
</div>
<!-- Modal Kirim Email -->
<div class="modal fade" id="emailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kirim Sertifikat via Email</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Format Lampiran</label>
                        <select id="mailFormat" class="form-select">
                            <option value="pdf">PDF</option>
                            <option value="png">PNG</option>
                            <option value="jpg">JPG</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Cari Penerima</label>
                        <input type="text" id="mailSearch" class="form-control" placeholder="Ketik nama atau email penerima...">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Subjek Email</label>
                    <input type="text" id="mailSubject" class="form-control" value="Sertifikat {{ $project['name'] }}">
                </div>
                <div class="border rounded p-2" style="max-height: 260px; overflow-y: auto;">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="mailAll" checked>
                        <label class="form-check-label fw-bold" for="mailAll">Pilih Semua (Email Valid)</label>
                    </div>
                    <div id="mailList"></div>
                </div>
                <div class="progress mt-3 d-none" id="mailProgress">
                    <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" style="width: 0%"></div>
                </div>
                <div class="small text-muted mt-2" id="mailStatus"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="mailGo">
                    <i class="bi bi-send me-1"></i>Kirim Sekarang
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcode-generator/1.4.4/qrcode.min.js"></script>
<script>
window.__ED__ = {
    project: @json($project),
    urls: @json($urls),
    exportUrl: @json(route('sertifikat.export-data', $sertifikat)),
    sendEmailUrl: @json(route('sertifikat.send-email', $sertifikat)), 
    csrf: @json(csrf_token()),
};
</script>
@verbatim
<script>
(function () {
    const P = window.__ED__;
    const $ = id => document.getElementById(id);
    const FONTS = [
        // Sans-Serif (Modern & Bersih)
        'Poppins', 'Montserrat', 'Raleway', 'Inter', 'Roboto', 'Open Sans', 'Quicksand', 'Rubik', 'Arial',
        // Serif (Formal & Elegan)
        'Playfair Display', 'Lora', 'Cinzel', 'Cormorant Garamond', 'Merriweather', 'Times New Roman',
        // Script / Handwriting (Cocok untuk Nama/Tanda Tangan)
        'Pinyon Script', 'Dancing Script', 'Great Vibes', 'Alex Brush', 'Sacramento',
        // Display (Tegas / Judul)
        'Oswald'
    ];
    const stage = $('stage'), box = $('stageBox'), guide = $('vguide');

    const urlParams = new URLSearchParams(window.location.search);
    const cariNama = urlParams.get('cari_nama');
    let startIndex = 0;
    
    if (cariNama) {
        // Cari index array yang namanya cocok
        const foundIdx = P.project.rows.findIndex(r => {
            const label = Object.keys(r).find(k => k.toLowerCase().includes('nama')) || 'Nama'; // Cari key yg ada 'nama'
            return r[label] === cariNama;
        });
        if (foundIdx !== -1) startIndex = foundIdx;
    }

    const S = {
        w: P.project.width,
        h: P.project.height,
        bg: P.project.background,
        bgData: null,
        fields: P.project.fields || [],
        rows: (P.project.rows || []).map(normRow),
        sel: null,
        zoom: 1,
        fit: true,
         prev: startIndex,
        dirty: false,
    };

    /* ---------- util ---------- */
    function normRow(r) {
        return (r && !Array.isArray(r) && typeof r === 'object') ? Object.assign({}, r) : {};
    }

    const uid = () => 'f_' + Math.random().toString(36).slice(2, 10);
    const byId = id => S.fields.find(f => f.id === id);
    const cur = () => byId(S.sel);
    const node = id => stage.querySelector('.fld[data-id="' + id + '"]');
    const norm = s => String(s == null ? '' : s).toLowerCase().replace(/[\s_\-.]/g, '');
    const isData = f => f.type === 'text' && !f.static;

    function dataLabels() {
        const out = [];
        S.fields.forEach(f => {
            const l = (f.label || '').trim();
            if (isData(f) && l && !out.includes(l)) out.push(l);
        });
        return out;
    }

    function getVal(row, label) {
        if (!row) return '';
        if (row[label] != null) return String(row[label]);
        const n = norm(label);
        for (const k in row) if (norm(k) === n) return String(row[k] == null ? '' : row[k]);
        return '';
    }

    const curRow = () => S.rows[S.prev] || null;
    const textOf = f => f.static ? (f.text || '') : (getVal(curRow(), f.label) || '[' + f.label + ']');
    const qrOf = f => (getVal(curRow(), xkey(f)) || f.qrText || '').replace(/\{\{\s*([^}]+?)\s*\}\}/g, (m, k) => getVal(curRow(), k.trim()) || k.trim());

    const readDataUrl = file => new Promise((res, rej) => {
        const r = new FileReader();
        r.onload = () => res(r.result);
        r.onerror = rej;
        r.readAsDataURL(file);
    });

    const loadImg = url => new Promise((res, rej) => {
        const i = new Image();
        i.onload = () => res(i);
        i.onerror = rej;
        i.src = url;
    });

    const extraFields = () => S.fields.filter(f => f.type === 'image' || f.type === 'qrcode');
    const xkey = f => '@' + f.id;

    function imgOf(f) {
        const v = getVal(curRow(), xkey(f));
        if (v.startsWith('data:image/')) return v;
        if (v.startsWith('certificates/')) return P.project.storage + v;
        return f.src || null; // cadangan: gambar dari tab Elemen
    }

    function setStatus(t, cls) {
        const s = $('status');
        s.textContent = t;
        s.className = 'small text-nowrap hide-sm ' + (cls || 'text-muted');
    }

    /* ---------- undo / redo (frontend history) ---------- */
const MAX_HIST = 50;
const hist = { past: [], future: [], restoring: false, timer: null, last: null };

function snapshotState() {
    return JSON.stringify({
        fields: S.fields, rows: S.rows, bg: S.bg, bgData: S.bgData,
        w: S.w, h: S.h, sel: S.sel,
    });
}

function updateHistBtns() {
    const u = $('undoBtn'), r = $('redoBtn');
    if (u) u.disabled = hist.past.length === 0;
    if (r) r.disabled = hist.future.length === 0;
}

function commitHist() {
    if (hist.restoring) return;
    const snap = snapshotState();
    if (snap === hist.last) return;
    if (hist.last !== null) {
        hist.past.push(hist.last);
        if (hist.past.length > MAX_HIST) hist.past.shift();
        hist.future = [];
    }
    hist.last = snap;
    updateHistBtns();
}

function scheduleHist() {
    if (hist.restoring) return;
    clearTimeout(hist.timer);
    hist.timer = setTimeout(commitHist, 250);
}

function applySnapshot(snap) {
    const st = JSON.parse(snap);
    hist.restoring = true;
    S.fields = st.fields;
    S.rows = st.rows;
    S.bg = st.bg;
    S.bgData = st.bgData;
    S.w = st.w;
    S.h = st.h;
    S.sel = st.sel && S.fields.some(f => f.id === st.sel) ? st.sel : null;
    render();
    renderPrev();
    if (!$('t-data').classList.contains('d-none')) renderData();
    S.dirty = true;
    setStatus('Belum disimpan', 'text-warning');
    hist.last = snap;
    hist.restoring = false;
    updateHistBtns();
}

function doUndo() {
    clearTimeout(hist.timer);
    commitHist();
    if (!hist.past.length) return;
    hist.future.push(hist.last);
    applySnapshot(hist.past.pop());
}

function doRedo() {
    clearTimeout(hist.timer);
    if (!hist.future.length) return;
    hist.past.push(hist.last);
    applySnapshot(hist.future.pop());
}

function duplicateSel() {
    const f = cur();
    if (!f) return;
    commitHist();
    const copy = JSON.parse(JSON.stringify(f));
    copy.id = uid();
    copy.x = Math.round((copy.x || 0) + 20);
    copy.y = Math.round((copy.y || 0) + 20);
    S.fields.push(copy);
    S.sel = copy.id;
    render();
    dirty();
}

hist.last = snapshotState();
$('undoBtn')?.addEventListener('click', doUndo);
$('redoBtn')?.addEventListener('click', doRedo);
updateHistBtns();

function dirty() {
    S.dirty = true;
    setStatus('Belum disimpan', 'text-warning');
    scheduleHist();
}

    function errMsg(j, res) {
        if (j && j.errors) {
            const k = Object.keys(j.errors)[0];
            if (k) return j.errors[k][0];
        }
        return (j && j.message) || ('Permintaan gagal (' + res.status + ')');
    }

    /* ---------- QR ---------- */
    function qrSvg(text, color, bg) {
        try {
            const q = qrcode(0, 'M');
            q.addData(text || ' ');
            q.make();
            const n = q.getModuleCount();
            let d = '';
            for (let r = 0; r < n; r++) {
                for (let c = 0; c < n; c++) {
                    if (q.isDark(r, c)) d += 'M' + c + ',' + r + 'h1v1h-1z';
                }
            }
            const m = bg ? 2 : 0;
            return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="' + (-m) + ' ' + (-m) + ' ' + (n + 2 * m) + ' ' + (n + 2 * m) + '" preserveAspectRatio="none" shape-rendering="crispEdges">'
                + (bg ? '<rect x="' + (-m) + '" y="' + (-m) + '" width="' + (n + 2 * m) + '" height="' + (n + 2 * m) + '" fill="#fff"/>' : '')
                + '<path d="' + d + '" fill="' + color + '"/></svg>';
        } catch (e) {
            return '';
        }
    }

    /* ---------- node di kanvas ---------- */
    function place(n, f) {
        n.style.left = f.x + 'px';
        n.style.top = f.y + 'px';
        n.style.width = f.w + 'px';
        n.style.height = f.type === 'text' ? 'auto' : f.h + 'px';
        n.style.opacity = f.opacity / 100;
    }

    function content(n, f) {
        const inner = n.querySelector('.in');
        if (f.type === 'text') {
            inner.textContent = textOf(f) || '\u00a0';
            Object.assign(inner.style, {
                fontFamily: "'" + f.font + "', sans-serif",
                fontSize: f.size + 'px',
                color: f.color,
                textAlign: f.align,
                fontWeight: f.bold ? 700 : 400,
                fontStyle: f.italic ? 'italic' : 'normal',
            });
        } else if (f.type === 'image') {
            inner.innerHTML = '';
            const src = imgOf(f);
            if (src) {
                const i = new Image();
                i.src = src;
                i.alt = '';
                inner.appendChild(i);
            } else {
                inner.innerHTML = '<div class="ph">Gambar</div>';
            }
        } else {
            inner.innerHTML = qrSvg(qrOf(f), f.qrColor, f.qrBg) || '<div class="ph">QR</div>';
        }
    }

    function makeNode(f) {
        const n = document.createElement('div');
        n.className = 'fld t-' + f.type + (f.id === S.sel ? ' on' : '');
        n.dataset.id = f.id;
        n.innerHTML = '<div class="in"></div><span class="rh"></span>';
        place(n, f);
        content(n, f);
        return n;
    }

    function refreshContent() {
        S.fields.forEach(f => {
            const n = node(f.id);
            if (n) content(n, f);
        });
    }

    /* ---------- zoom ---------- */
    function fitZoom() {
        const w = $('stageWrap');
        return Math.max(0.1, Math.min((w.clientWidth - 48) / S.w, (w.clientHeight - 48) / S.h, 1.5));
    }

    function applyZoom() {
        if (S.fit) S.zoom = fitZoom();
        stage.style.transform = 'scale(' + S.zoom + ')';
        box.style.width = (S.w * S.zoom) + 'px';
        box.style.height = (S.h * S.zoom) + 'px';
        $('zoomLabel').textContent = Math.round(S.zoom * 100) + '%';
    }

    /* ---------- render ---------- */
    let imgTarget = null;

    function extraCell(f, row, i, tb) {
        const td = document.createElement('td'), k = xkey(f);
        if (f.type === 'qrcode') {
            const inp = document.createElement('input');
            inp.className = 'form-control form-control-sm';
            inp.value = getVal(row, k);
            inp.placeholder = f.qrText || '';
            inp.addEventListener('input', () => {
                row[k] = inp.value;
                dirty();
                if (i === S.prev) refreshContent();
            });
            inp.addEventListener('focus', () => {
                if (S.prev !== i) {
                    S.prev = i;
                    renderPrev();
                    refreshContent();
                    tb.querySelectorAll('tr').forEach((r, n) => r.classList.toggle('on', n === i));
                }
            });
            td.appendChild(inp);
        } else {
            const has = getVal(row, k) !== '';
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'btn btn-sm btn-light border text-nowrap';
            b.textContent = has ? '✔ Ganti' : 'Pilih (default)';
            b.onclick = () => {
                imgTarget = { row, key: k, idx: i };
                $('rowImgFile').click();
            };
            td.className = 'px-1';
            td.appendChild(b);
            if (has) {
                const x = document.createElement('button');
                x.type = 'button';
                x.className = 'btn btn-sm btn-link text-danger p-0 ms-1';
                x.textContent = 'hapus';
                x.onclick = () => {
                    row[k] = '';
                    dirty();
                    renderData();
                    refreshContent();
                };
                td.appendChild(x);
            }
        }
        return td;
    }

    function render() {
        // Ambil gambar dari state S.bg, ATAU ambil dari HTML inline style jika S.bg kosong
        const bgUrl = S.bg || (stage.style.backgroundImage ? stage.style.backgroundImage.slice(5, -2) : null);

        if (bgUrl && bgUrl !== 'none') {
            stage.style.backgroundImage = "url('" + bgUrl + "')";
            stage.style.backgroundSize = '100% 100%';
            stage.style.backgroundRepeat = 'no-repeat';
            // Simpan URL yang ditemukan ke S.bg agar saat ganti background baru, state-nya sinkron
            if (!S.bg) S.bg = bgUrl;
        } else {
            stage.style.backgroundImage = 'none';
        }

        stage.style.width = S.w + 'px';
        stage.style.height = S.h + 'px';

        stage.querySelectorAll('.fld').forEach(n => n.remove());
        S.fields.forEach(f => stage.appendChild(makeNode(f)));
        $('sizeLabel').textContent = S.w + ' × ' + S.h + ' px';
        applyZoom();
        renderList();
        renderProps();
        renderData();
        renderPrev();
    }

    function renderList() {
        const el = $('flist');
        el.innerHTML = '';
        if (!S.fields.length) {
            el.innerHTML = '<div class="small text-muted">Belum ada elemen. Tambahkan teks, gambar, atau QR di atas.</div>';
            return;
        }
        const icons = { text: 'bi-fonts', image: 'bi-image', qrcode: 'bi-qr-code' };
        S.fields.forEach(f => {
            const b = document.createElement('button');
            b.type = 'button';
            b.className = 'fi btn btn-outline-secondary btn-sm text-start d-flex align-items-center gap-2' + (f.id === S.sel ? ' active' : '');
            b.innerHTML = '<i class="bi ' + icons[f.type] + '"></i><span class="text-truncate flex-grow-1"></span><small class="text-muted"></small>';
            b.children[1].textContent = f.label;
            b.children[2].textContent = f.type === 'text' && f.static ? 'tetap' : '';
            b.onclick = () => select(f.id);
            el.appendChild(b);
        });
    }

    function select(id) {
        S.sel = id;
        stage.querySelectorAll('.fld').forEach(n => n.classList.toggle('on', n.dataset.id === id));
        renderList();
        renderProps();
    }

    function renderProps() {
        const f = cur();
        $('props').classList.toggle('d-none', !f);
        if (!f) return;
        $('boxText').classList.toggle('d-none', f.type !== 'text');
        $('boxImg').classList.toggle('d-none', f.type !== 'image');
        $('boxQr').classList.toggle('d-none', f.type !== 'qrcode');
        $('pLabel').value = f.label;
        syncGeo(f);
        $('pOpacity').value = f.opacity;
        $('pOpacityVal').textContent = f.opacity + '%';
        if (f.type === 'text') {
            $('pStatic').checked = !!f.static;
            $('rowText').classList.toggle('d-none', !f.static);
            $('pText').value = f.text || '';
            $('pFont').value = f.font;
            $('pSize').value = f.size;
            $('pColor').value = f.color;
            document.querySelectorAll('#pAlign button').forEach(b => b.classList.toggle('active', b.dataset.v === f.align));
            $('pBold').classList.toggle('active', !!f.bold);
            $('pItalic').classList.toggle('active', !!f.italic);
        } else if (f.type === 'image') {
            $('pImgPrev').src = f.src || '';
        } else {
            $('pQrText').value = f.qrText || '';
            $('pQrColor').value = f.qrColor;
            $('pQrBg').checked = !!f.qrBg;
            const c = $('pQrChips');
            c.innerHTML = '';
            dataLabels().forEach(l => {
                const b = document.createElement('button');
                b.type = 'button';
                b.className = 'chip';
                b.textContent = l;
                b.onclick = () => {
                    const t = $('pQrText');
                    t.value += '{{' + l + '}}';
                    t.dispatchEvent(new Event('input'));
                };
                c.appendChild(b);
            });
        }
    }

    function syncGeo(f) {
        $('pX').value = Math.round(f.x);
        $('pY').value = Math.round(f.y);
        $('pW').value = Math.round(f.w);
    }

    /* ---------- panel properti drag ---------- */
    FONTS.forEach(n => {
        const o = document.createElement('option');
        o.value = n;
        o.textContent = n;
        $('pFont').appendChild(o);
    });

    function edit(fn, full) {
        const f = cur();
        if (!f) return;
        fn(f);
        const n = node(f.id);
        if (n) {
            place(n, f);
            content(n, f);
        }
        if (full) renderList();
        dirty();
    }

    function renameKey(f, nw) {
        const old = f.label;
        const shared = S.fields.some(x => x !== f && isData(x) && x.label === old);
        if (!shared && isData(f)) {
            S.rows.forEach(r => {
                if (old in r && old !== nw) {
                    r[nw] = r[old];
                    delete r[old];
                }
            });
        }
        f.label = nw;
    }

    $('pLabel').addEventListener('input', () => {
        const v = $('pLabel').value;
        if (!v.trim()) return;
        edit(f => renameKey(f, v), true);
        renderData();
    });

    $('pStatic').addEventListener('change', () => {
        edit(f => { f.static = $('pStatic').checked; }, true);
        $('rowText').classList.toggle('d-none', !$('pStatic').checked);
        renderData();
        renderProps();
    });

    $('pText').addEventListener('input', () => edit(f => { f.text = $('pText').value; }));
    $('pFont').addEventListener('change', () => edit(f => { f.font = $('pFont').value; }));
    $('pSize').addEventListener('input', () => edit(f => { f.size = Math.max(4, Math.min(2000, +$('pSize').value || 4)); }));
    $('pColor').addEventListener('input', () => edit(f => { f.color = $('pColor').value; }));

    document.querySelectorAll('#pAlign button').forEach(b => {
        b.addEventListener('click', () => {
            edit(f => { f.align = b.dataset.v; });
            renderProps();
        });
    });

    $('pBold').addEventListener('click', () => {
        edit(f => { f.bold = !f.bold; });
        renderProps();
    });
    $('pItalic').addEventListener('click', () => {
        edit(f => { f.italic = !f.italic; });
        renderProps();
    });
    $('pQrText').addEventListener('input', () => edit(f => { f.qrText = $('pQrText').value; }));
    $('pQrColor').addEventListener('input', () => edit(f => { f.qrColor = $('pQrColor').value; }));
    $('pQrBg').addEventListener('change', () => edit(f => { f.qrBg = $('pQrBg').checked; }));
    $('pX').addEventListener('input', () => edit(f => { f.x = +$('pX').value || 0; }));
    $('pY').addEventListener('input', () => edit(f => { f.y = +$('pY').value || 0; }));
    $('pW').addEventListener('input', () => edit(f => {
        f.w = Math.max(10, +$('pW').value || 10);
        if (f.type === 'qrcode') f.h = f.w;
    }));
    $('pOpacity').addEventListener('input', () => {
        edit(f => { f.opacity = +$('pOpacity').value; });
        $('pOpacityVal').textContent = $('pOpacity').value + '%';
    });

    $('centerBtn').addEventListener('click', () => {
        edit(f => {
            f.x = Math.round((S.w - f.w) / 2);
            if (f.type === 'text') f.align = 'center';
        });
        renderProps();
    });

    $('upBtn').addEventListener('click', () => {
        const f = cur();
        if (!f) return;
        const i = S.fields.indexOf(f);
        if (i < S.fields.length - 1) {
            [S.fields[i], S.fields[i + 1]] = [S.fields[i + 1], S.fields[i]];
            render();
            dirty();
        }
    });

    $('downBtn').addEventListener('click', () => {
        const f = cur();
        if (!f) return;
        const i = S.fields.indexOf(f);
        if (i > 0) {
            [S.fields[i], S.fields[i - 1]] = [S.fields[i - 1], S.fields[i]];
            render();
            dirty();
        }
    });

    $('dupBtn').addEventListener('click', () => {
        const f = cur();
        if (!f) return;
        const c = JSON.parse(JSON.stringify(f));
        c.id = uid();
        c.x += 20;
        c.y += 20;
        S.fields.push(c);
        S.sel = c.id;
        render();
        dirty();
    });

    function removeSel() {
        const f = cur();
        if (!f) return;
        S.fields = S.fields.filter(x => x !== f);
        S.sel = null;
        render();
        dirty();
    }
    $('delBtn').addEventListener('click', removeSel);

    /* ---------- tambah elemen poppins ---------- */
    function newField(type) {
        const base = {
            id: uid(),
            type,
            label: '',
            x: 40,
            y: 40 + (S.fields.length % 10) * 50,
            w: 300,
            h: 40,
            opacity: 100,
        };
        if (type === 'text') {
            let n = dataLabels().length + 1;
            while (S.fields.some(f => f.label === 'Label ' + n)) n++;
            return Object.assign(base, {
                label: 'Label ' + n,
                text: '',
                font: 'Poppins',
                size: 28,
                color: '#111111',
                align: 'left',
                bold: false,
                italic: false,
                static: false,
            });
        }
        if (type === 'image') {
            return Object.assign(base, { label: 'Gambar', w: 140, h: 140, src: null, path: null });
        }
        return Object.assign(base, {
            label: 'QR code',
            w: 140,
            h: 140,
            qrText: 'https://contoh.com/verifikasi?nama={{Nama}}',
            qrColor: '#000000',
            qrBg: true,
        });
    }

    function addField(f) {
        S.fields.push(f);
        S.sel = f.id;
        render();
        dirty();
        const l = $('pLabel');
        l.focus();
        l.select();
    }

    $('addTextBtn').addEventListener('click', () => addField(newField('text')));
    $('addQrBtn').addEventListener('click', () => addField(newField('qrcode')));

    let imgMode = 'add';
    $('addImgBtn').addEventListener('click', () => {
        imgMode = 'add';
        $('imgFile').click();
    });
    $('pImgChange').addEventListener('click', () => {
        imgMode = 'replace';
        $('imgFile').click();
    });
    $('imgFile').addEventListener('change', async e => {
        const file = e.target.files[0];
        e.target.value = '';
        if (!file) return;
        if (!/^image\/(png|jpeg|webp)$/.test(file.type)) return alert('Gunakan PNG, JPG, atau WEBP.');
        if (file.size > 2 * 1024 * 1024) return alert('Ukuran gambar maksimal 2 MB.');
        const url = await readDataUrl(file);
        const im = await loadImg(url);
        if (imgMode === 'replace' && cur() && cur().type === 'image') {
            edit(f => { f.src = url; });
            renderProps();
        } else {
            const f = newField('image');
            f.src = url;
            f.w = 160;
            f.h = Math.round(160 * im.naturalHeight / im.naturalWidth);
            addField(f);
        }
    });

    /* ---------- background ---------- */
    $('bgBtn').addEventListener('click', () => $('bgFile').click());
    $('bgFile').addEventListener('change', async e => {
        const file = e.target.files[0];
        e.target.value = '';
        if (!file) return;
        if (!/^image\/(png|jpeg|webp)$/.test(file.type)) return alert('Gunakan PNG, JPG, atau WEBP.');
        if (file.size > 5 * 1024 * 1024) return alert('Ukuran background maksimal 5 MB.');
        const url = await readDataUrl(file);
        const im = await loadImg(url);
        S.bg = url;
        S.bgData = url;
        S.w = im.naturalWidth;
        S.h = im.naturalHeight;
        render();
        dirty();
    });

    /* ---------- drag & resize ---------- */
    let drag = null;
    stage.addEventListener('pointerdown', e => {
        const n = e.target.closest('.fld');
        if (!n) {
            select(null);
            return;
        }
        const f = byId(n.dataset.id);
        if (!f) return;
        if (S.sel !== f.id) select(f.id);
        drag = {
            id: f.id,
            mode: e.target.closest('.rh') ? 'resize' : 'move',
            sx: e.clientX,
            sy: e.clientY,
            ox: f.x,
            oy: f.y,
            ow: f.w,
            oh: f.h,
        };
        n.setPointerCapture(e.pointerId);
        e.preventDefault();
    });

    stage.addEventListener('pointermove', e => {
        if (!drag) return;
        const f = byId(drag.id), n = node(drag.id);
        if (!f || !n) return;
        const dx = (e.clientX - drag.sx) / S.zoom, dy = (e.clientY - drag.sy) / S.zoom;
        if (drag.mode === 'move') {
            f.x = Math.round(drag.ox + dx);
            f.y = Math.round(drag.oy + dy);
            const mid = f.x + f.w / 2, diff = mid - S.w / 2; // snap ke tengah horizontal
            if (Math.abs(diff) < 6) {
                f.x = Math.round(S.w / 2 - f.w / 2);
                guide.style.left = (S.w / 2) + 'px';
                guide.style.display = 'block';
            } else {
                guide.style.display = 'none';
            }
        } else {
            f.w = Math.max(20, Math.round(drag.ow + dx));
            if (f.type === 'qrcode') f.h = f.w;
            else if (f.type === 'image') f.h = Math.max(20, Math.round(drag.oh + dy));
        }
        place(n, f);
        syncGeo(f);
        dirty();
    });

    const endDrag = () => {
    if (drag) commitHist();
    drag = null;
    guide.style.display = 'none';
};
    stage.addEventListener('pointerup', endDrag);
    stage.addEventListener('pointercancel', endDrag);

   document.addEventListener('keydown', e => {
    const key = (e.key || '').toLowerCase();
    const mod = e.ctrlKey || e.metaKey;
    if (mod && key === 's') {
        e.preventDefault();
        doSave();
        return;
    }
    const tag = (e.target.tagName || '').toLowerCase();
    const isTyping = ['input', 'textarea', 'select'].includes(tag) || e.target.isContentEditable;
    if (mod && !isTyping) {
        if (key === 'z' && !e.shiftKey) { e.preventDefault(); doUndo(); return; }
        if (key === 'y' || (key === 'z' && e.shiftKey)) { e.preventDefault(); doRedo(); return; }
        if (key === 'd' && cur()) { e.preventDefault(); duplicateSel(); return; }
    }
    if (isTyping) return;
    const f = cur();
    if (!f) return;
    if (e.key === 'Delete' || e.key === 'Backspace') {
        e.preventDefault();
        removeSel();
    } else if (e.key.indexOf('Arrow') === 0) {
        e.preventDefault();
        const d = e.shiftKey ? 10 : 1;
        if (e.key === 'ArrowLeft') f.x -= d;
        if (e.key === 'ArrowRight') f.x += d;
        if (e.key === 'ArrowUp') f.y -= d;
        if (e.key === 'ArrowDown') f.y += d;
        place(node(f.id), f);
        syncGeo(f);
        dirty();
    }
});
/* ---------- Ctrl + Scroll zoom ---------- */
$('stageWrap').addEventListener('wheel', e => {
    if (!(e.ctrlKey || e.metaKey)) return;
    e.preventDefault();
    S.fit = false;
    S.zoom = e.deltaY < 0
        ? Math.min(3, S.zoom * 1.1)
        : Math.max(0.1, S.zoom / 1.1);
    applyZoom();
}, { passive: false });

    /* ---------- zoom & pratinjau baris ---------- */
    $('zoomIn').addEventListener('click', () => {
        S.fit = false;
        S.zoom = Math.min(3, S.zoom * 1.15);
        applyZoom();
    });
    $('zoomOut').addEventListener('click', () => {
        S.fit = false;
        S.zoom = Math.max(0.1, S.zoom / 1.15);
        applyZoom();
    });
    $('zoomLabel').addEventListener('click', () => {
        S.fit = false;
        S.zoom = 1;
        applyZoom();
    });
    $('zoomFit').addEventListener('click', () => {
        S.fit = true;
        applyZoom();
    });
    new ResizeObserver(() => {
        if (S.fit) applyZoom();
    }).observe($('stageWrap'));

    function renderPrev() {
        $('rowLabel').textContent = S.rows.length ? 'Baris ' + (S.prev + 1) + ' / ' + S.rows.length : 'Contoh (belum ada data)';
    }

    function goRow(d) {
        if (!S.rows.length) return;
        S.prev = (S.prev + d + S.rows.length) % S.rows.length;
        renderPrev();
        refreshContent();
        renderData();
    }
    $('prevRow').addEventListener('click', () => goRow(-1));
    $('nextRow').addEventListener('click', () => goRow(1));

    /* ---------- tab ---------- */
    document.querySelectorAll('.ed-left [data-tab]').forEach(b => {
        b.addEventListener('click', () => {
            document.querySelectorAll('.ed-left [data-tab]').forEach(x => x.classList.toggle('active', x === b));
            $('t-elem').classList.toggle('d-none', b.dataset.tab !== 'elem');
            $('t-data').classList.toggle('d-none', b.dataset.tab !== 'data');
            if (b.dataset.tab === 'data') renderData();
        });
    });

    /* ---------- tab data ---------- */
    const MAX_SHOW = 300;

    // Kolom bawaan: selalu ada di tabel, sama seperti di CSV import / template Excel
    const SYS_COLS = [
        { key: 'NamaPenerima',    label: 'Nama Penerima',    ph: 'otomatis: elemen teks pertama' },
        { key: 'NomorSertifikat', label: 'Nomor Sertifikat', ph: 'otomatis: 001/KODE/TAHUN' },
        { key: 'Email',           label: 'Email',            ph: '' },
    ];
    const SYS_NORM = SYS_COLS.map(c => norm(c.key));

    // label elemen teks yang bentrok dengan kolom bawaan tidak ditampilkan dobel
    const tableLabels = () => dataLabels().filter(l => !SYS_NORM.includes(norm(l)));

    function renderData() {
        const labels = tableLabels(), t = $('dtable');
        $('rowCount').textContent = S.rows.length || '';
        t.innerHTML = '';

        const cols = SYS_COLS.map(c => ({ key: c.key, ph: c.ph }))
            .concat(labels.map(l => ({ key: l, ph: '' })));

        const tbl = document.createElement('table');
        tbl.className = 'table table-sm table-bordered mb-0 align-middle';
        const head = document.createElement('tr');
        head.innerHTML = '<th>#</th>';
        SYS_COLS.forEach(c => {
            const th = document.createElement('th');
            th.textContent = c.label;
            head.appendChild(th);
        });
        labels.forEach(l => {
            const th = document.createElement('th');
            th.textContent = l;
            head.appendChild(th);
        });
        extraFields().forEach(f => {
            const th = document.createElement('th');
            th.textContent = f.label + (f.type === 'image' ? ' (gambar)' : ' (QR)');
            head.appendChild(th);
        });
        head.appendChild(document.createElement('th'));
        const thead = document.createElement('thead');
        thead.appendChild(head);
        tbl.appendChild(thead);

        const tb = document.createElement('tbody');
        S.rows.slice(0, MAX_SHOW).forEach((row, i) => {
            const tr = document.createElement('tr');
            if (i === S.prev) tr.className = 'on';
            const n = document.createElement('td');
            n.className = 'n';
            n.textContent = i + 1;
            n.onclick = () => {
                S.prev = i;
                renderPrev();
                refreshContent();
                renderData();
            };
            tr.appendChild(n);
            cols.forEach(c => {
                const td = document.createElement('td'), inp = document.createElement('input');
                inp.className = 'form-control form-control-sm';
                inp.value = getVal(row, c.key);
                inp.placeholder = c.ph;
                inp.addEventListener('input', () => {
                    row[c.key] = inp.value;
                    dirty();
                    if (i === S.prev) refreshContent();
                });
                inp.addEventListener('focus', () => {
                    if (S.prev !== i) {
                        S.prev = i;
                        renderPrev();
                        refreshContent();
                        tb.querySelectorAll('tr').forEach((r, k) => r.classList.toggle('on', k === i));
                    }
                });
                td.appendChild(inp);
                tr.appendChild(td);
            });
            extraFields().forEach(f => tr.appendChild(extraCell(f, row, i, tb)));
            const del = document.createElement('td');
            del.className = 'n';
            del.innerHTML = '<i class="bi bi-x-lg"></i>';
            del.onclick = () => {
                S.rows.splice(i, 1);
                S.prev = Math.min(S.prev, Math.max(0, S.rows.length - 1));
                renderData();
                renderPrev();
                refreshContent();
                dirty();
            };
            tr.appendChild(del);
            tb.appendChild(tr);
        });
        tbl.appendChild(tb);
        t.appendChild(tbl);
        if (S.rows.length > MAX_SHOW) {
            const m = document.createElement('div');
            m.className = 'p-2 small text-muted';
            m.textContent = 'Menampilkan ' + MAX_SHOW + ' dari ' + S.rows.length + ' baris. Semua baris tetap ikut tersimpan.';
            t.appendChild(m);
        }
    }

    $('addRowBtn').addEventListener('click', () => {
        S.rows.push({});
        S.prev = S.rows.length - 1;
        renderData();
        renderPrev();
        refreshContent();
        dirty();
    });

    $('clearBtn').addEventListener('click', () => {
        if (!S.rows.length || !confirm('Kosongkan semua data penerima?')) return;
        S.rows = [];
        S.prev = 0;
        renderData();
        renderPrev();
        refreshContent();
        dirty();
    });

    /* ---------- import ---------- */
    function showImport(j) {
        const m = $('importMsg');
        m.innerHTML = '';
        const d = document.createElement('div');
        d.className = 'alert ' + (j.success ? 'alert-success' : 'alert-danger') + ' py-2 small';
        const p = document.createElement('div');
        p.textContent = j.message;
        d.appendChild(p);
        if (j.ignored && j.ignored.length) {
            const i = document.createElement('div');
            i.textContent = 'Kolom diabaikan: ' + j.ignored.join(', ');
            d.appendChild(i);
        }
        (j.errors || []).slice(0, 5).forEach(t => {
            const x = document.createElement('div');
            x.textContent = t;
            d.appendChild(x);
        });
        m.appendChild(d);
    }

    $('importBtn').addEventListener('click', () => $('csvFile').click());
    $('csvFile').addEventListener('change', async e => {
        const file = e.target.files[0];
        e.target.value = '';
        if (!file) return;
        if (S.dirty && !(await doSave())) return; // label harus sudah tersimpan agar cocok dengan header CSV
        setStatus('Mengimpor…');
        try {
            const fd = new FormData();
            fd.append('file', file);
            const res = await fetch(P.urls.import, {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': P.csrf },
                body: fd,
            });
            const j = await res.json().catch(() => ({}));
            if (!res.ok || !j.success) throw new Error(errMsg(j, res));
            j.rows.forEach(r => S.rows.push(normRow(r)));
            renderData();
            renderPrev();
            refreshContent();
            dirty();
            showImport(j);
        } catch (err) {
            showImport({ success: false, message: err.message });
            setStatus('Import gagal', 'text-danger');
        }
    });

    $('rowImgFile').addEventListener('change', async e => {
        const file = e.target.files[0];
        e.target.value = '';
        if (!file || !imgTarget) return;
        if (!/^image\/(png|jpeg|webp)$/.test(file.type)) return alert('Gunakan PNG, JPG, atau WEBP.');
        if (file.size > 2 * 1024 * 1024) return alert('Ukuran gambar maksimal 2 MB.');
        imgTarget.row[imgTarget.key] = await readDataUrl(file);
        S.prev = imgTarget.idx;
        dirty();
        renderData();
        renderPrev();
        refreshContent();
    });

    $('tplBtn').addEventListener('click', async () => {
        if (S.dirty && !(await doSave())) return;
        window.location.href = P.urls.template;
    });

    /* ---------- simpan ---------- */
    $('pname').addEventListener('input', dirty);

    async function doSave() {
        const btn = $('saveBtn');
        btn.disabled = true;
        setStatus('Menyimpan…');
        try {
            const body = {
                Judul: $('pname').value.trim() || 'Tanpa judul',
                fields: S.fields.map(f => {
                    const o = Object.assign({}, f);
                    if (!(o.src && o.src.indexOf('data:') === 0)) delete o.src;
                    return o;
                }),
                rows: S.rows,
            };
            if (S.bgData) body.background = S.bgData;
            const res = await fetch(P.urls.update, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': P.csrf,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify(body),
            });
            const j = await res.json().catch(() => ({}));
            if (!res.ok) throw new Error(errMsg(j, res));
            S.fields = j.fields;
            if (!byId(S.sel)) S.sel = null;
            if (j.background) S.bg = j.background;
            S.bgData = null;
            S.dirty = false;
            setStatus('Tersimpan ' + new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }), 'text-success');
            if (j.rowFiles) Object.keys(j.rowFiles).forEach(n => Object.assign(S.rows[n] || {}, j.rowFiles[n]));
            render();
            return true;
        } catch (err) {
            setStatus('Gagal menyimpan', 'text-danger');
            alert(err.message);
            return false;
        } finally {
            btn.disabled = false;
        }
    }

    $('saveBtn').addEventListener('click', doSave);
    window.addEventListener('beforeunload', e => {
        if (S.dirty) {
            e.preventDefault();
            e.returnValue = '';
        }
    });

    render();
    setStatus('Siap');
})();

/* ---------- EKSPOR keydown ---------- */
const expBtn = document.getElementById('exportBtn');
const expModal = new bootstrap.Modal(document.getElementById('exportModal'));
const expList = document.getElementById('expList');
const expAll = document.getElementById('expAll');
const expSearch = document.getElementById('expSearch');
const expGo = document.getElementById('expGo');
let expRows = [];
let expProject = null;

expBtn.addEventListener('click', async () => {
    try {
        const res = await fetch(window.__ED__.exportUrl, {
            headers: { 'Accept': 'application/json' },
        });
        const j = await res.json();
        if (!j.success) throw new Error(j.message || 'Gagal memuat data.');
        expRows = j.rows;
        expProject = j.project;
        renderExportList(expRows);
        expModal.show();
    } catch (e) {
        alert('Gagal memuat data: ' + e.message);
    }
});

function renderExportList(data) {
    expList.innerHTML = '';
    data.forEach(r => {
        const div = document.createElement('div');
        div.className = 'form-check border-bottom pb-1 mb-1';
        div.innerHTML = `
            <input class="form-check-input exp-item" type="checkbox" value="${r.id}" id="exp_${r.id}" checked>
            <label class="form-check-label" for="exp_${r.id}">
                <b>${r.NamaPenerima}</b> <span class="text-muted small">(${r.NomorSertifikat})</span><span class="text-muted small">(${r.Email})</span>
            </label>
        `;
        expList.appendChild(div);
    });
}

expSearch.addEventListener('input', () => {
    const q = expSearch.value.toLowerCase();
    renderExportList(expRows.filter(r => r.NamaPenerima.toLowerCase().includes(q)));
});

expAll.addEventListener('change', () => {
    document.querySelectorAll('.exp-item').forEach(cb => cb.checked = expAll.checked);
});

// --- HELPER: Render Teks ke Canvas (Meniru CSS) ---
function drawTextToCanvas(ctx, f, txt) {
    if (!txt || !txt.trim()) return;

    ctx.font = `${f.bold ? 'bold ' : ''}${f.italic ? 'italic ' : ''}${f.size}px '${f.font}', sans-serif`;
    ctx.fillStyle = f.color;
    ctx.textBaseline = 'top';

    // Perataan X
    let startX = f.x;
    if (f.align === 'center') {
        ctx.textAlign = 'center';
        startX = f.x + (f.w / 2);
    } else if (f.align === 'right') {
        ctx.textAlign = 'right';
        startX = f.x + f.w;
    } else {
        ctx.textAlign = 'left';
    }

    // Word Wrap & Line Height
    const words = txt.split(' ');
    let line = '';
    let lineY = f.y;
    const lineHeight = f.size * 1.2; // Sama dengan line-height: 1.2 di CSS

    for (let n = 0; n < words.length; n++) {
        const testLine = line + words[n] + ' ';
        const metrics = ctx.measureText(testLine);

        // Jika lebar melebihi kotak, pindah baris
        if (metrics.width > f.w && n > 0) {
            ctx.fillText(line.trim(), startX, lineY);
            line = words[n] + ' ';
            lineY += lineHeight;
        } else {
            line = testLine;
        }
    }
    ctx.fillText(line.trim(), startX, lineY);
}

expGo.addEventListener('click', async () => {
    const selectedIds = Array.from(document.querySelectorAll('.exp-item:checked')).map(cb => cb.value);
    if (!selectedIds.length) return alert('Pilih minimal satu penerima.');

    const format = document.getElementById('expFormat').value;
    const selectedRows = expRows.filter(r => selectedIds.includes(String(r.id)));
    const progress = document.getElementById('expProgress');
    const progressBar = progress.querySelector('.progress-bar');
    const status = document.getElementById('expStatus');

    progress.classList.remove('d-none');
    expGo.disabled = true;
    status.textContent = 'Memuat background...';

    const zip = new JSZip();
    let bgImg = null;
    if (expProject.background) {
        try {
            bgImg = await loadImage(expProject.background);
        } catch (e) {
            alert('Gagal memuat background: ' + e.message);
            progress.classList.add('d-none');
            expGo.disabled = false;
            return;
        }
    }

    for (let i = 0; i < selectedRows.length; i++) {
        const row = selectedRows[i];
        const canvas = document.createElement('canvas');
        canvas.width = expProject.width;
        canvas.height = expProject.height;
        const ctx = canvas.getContext('2d');

        // 1. Gambar Background
        if (bgImg) ctx.drawImage(bgImg, 0, 0, expProject.width, expProject.height);

        // 2. Gambar Semua Elemen
        for (const f of expProject.fields) {
            const val = row.Elemen[f.label] || '';
            const key = '@' + f.id;
            const xval = row.Elemen[key] || '';

            ctx.save();
            ctx.globalAlpha = (f.opacity || 100) / 100;

            // --- TEKS ---
            if (f.type === 'text') {
                const txt = f.static ? (f.text || '') : val;
                drawTextToCanvas(ctx, f, txt);
            }
            // --- QR CODE ---
            else if (f.type === 'qrcode') {
                const qrText = xval || (f.qrText || '').replace(/\{\{\s*([^}]+?)\s*\}\}/g, (m, k) => row.Elemen[k.trim()] || k.trim());

                if (qrText && qrText.trim()) {
                    try {
                        const q = qrcode(0, 'M');
                        q.addData(qrText);
                        q.make();
                        const n = q.getModuleCount();
                        const cell = f.w / n;

                        if (f.qrBg) {
                            ctx.fillStyle = '#fff';
                            ctx.fillRect(f.x, f.y, f.w, f.h);
                        }
                        ctx.fillStyle = f.qrColor || '#000';
                        for (let r = 0; r < n; r++) {
                            for (let c = 0; c < n; c++) {
                                if (q.isDark(r, c)) ctx.fillRect(f.x + c * cell, f.y + r * cell, cell, cell);
                            }
                        }
                    } catch (err) {
                        console.warn('QR gagal render:', err.message);
                    }
                }
            }
            // --- GAMBAR ---
            else if (f.type === 'image') {
                const srcPath = xval || f.src;
                if (srcPath) {
                    let src = srcPath;
                    if (!src.startsWith('data:') && !src.startsWith('http')) {
                        src = P.project.storage + src;
                    }
                    try {
                        const img = await loadImage(src);
                        ctx.drawImage(img, f.x, f.y, f.w, f.h);
                    } catch (e) {
                        console.warn('Gambar gagal, skip:', src, e.message);
                        // Jika gagal, gambar kotak merah (opsional)
                        ctx.strokeStyle = '#ef4444';
                        ctx.lineWidth = 2;
                        ctx.strokeRect(f.x, f.y, f.w, f.h);
                    }
                }
            }
            ctx.restore();
        }

        // 3. Simpan ke ZIP
        const filename = `${sanitize(row.NamaPenerima)}_${sanitize(row.NomorSertifikat)}`;
        if (format === 'pdf') {
            const { jsPDF } = window.jspdf;
            const pdf = new jsPDF({
                orientation: expProject.width > expProject.height ? 'landscape' : 'portrait',
                unit: 'px',
                format: [expProject.width, expProject.height],
            });
            pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, expProject.width, expProject.height);
            zip.file(filename + '.pdf', pdf.output('blob'));
        } else {
            const blob = await new Promise(res => canvas.toBlob(res, format === 'jpg' ? 'image/jpeg' : 'image/png', 0.95));
            zip.file(filename + '.' + format, blob);
        }

        // 4. Update Progress
        progressBar.style.width = Math.round(((i + 1) / selectedRows.length) * 100) + '%';
        status.textContent = `Memproses ${i + 1} dari ${selectedRows.length}...`;
    }

    // 5. Download ZIP
    status.textContent = 'Membuat file ZIP...';
    const zipBlob = await zip.generateAsync({ type: 'blob' });
    const url = URL.createObjectURL(zipBlob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `Sertifikat_${sanitize(expProject.name)}_${format}.zip`;
    a.click();
    URL.revokeObjectURL(url);

    progress.classList.add('d-none');
    expGo.disabled = false;
    expModal.hide();
});

function sanitize(str) {
    return (str || '').replace(/[^a-z0-9]/gi, '_').replace(/_+/g, '_');
}

const imgCache = {}; // Cache gambar

function loadImage(url) {
    return new Promise((res, rej) => {
        if (!url) return rej(new Error('URL kosong'));

        // Kalau sudah ada di cache, langsung kembalikan
        if (imgCache[url]) return res(imgCache[url]);

        const img = new Image();
        img.crossOrigin = 'Anonymous';

        const timer = setTimeout(() => {
            rej(new Error('Timeout: ' + url));
        }, 5000);

        img.onload = () => {
            clearTimeout(timer);
            imgCache[url] = img;
            res(img);
        };
        img.onerror = () => {
            clearTimeout(timer);
            rej(new Error('404: ' + url));
        };
        img.src = url;
    });
}
/* ---------- KIRIM EMAIL ---------- */
const emailBtn = document.getElementById('emailBtn');
const emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
const mailList = document.getElementById('mailList');
const mailAll = document.getElementById('mailAll');
const mailSearch = document.getElementById('mailSearch');
const mailGo = document.getElementById('mailGo');
let mailRows = [];
let mailProject = null;

const isValidEmail = email => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test((email || '').trim());

emailBtn.addEventListener('click', async () => {
    try {
        const res = await fetch(window.__ED__.exportUrl, {
            headers: { 'Accept': 'application/json' },
        });
        const j = await res.json();
        if (!j.success) throw new Error(j.message || 'Gagal memuat data.');
        mailRows = j.rows;
        mailProject = j.project;
        renderMailList(mailRows);
        emailModal.show();
    } catch (e) {
        alert('Gagal memuat data: ' + e.message);
    }
});

function renderMailList(data) {
    mailList.innerHTML = '';
    data.forEach(r => {
        const valid = isValidEmail(r.Email);
        const div = document.createElement('div');
        div.className = 'form-check border-bottom pb-1 mb-1';
        div.innerHTML = `
            <input class="form-check-input mail-item" type="checkbox" value="${r.id}" id="mail_${r.id}" ${valid ? 'checked' : 'disabled'}>
            <label class="form-check-label ${valid ? '' : 'text-muted'}" for="mail_${r.id}">
                <b>${r.NamaPenerima}</b> 
                <span class="small">(${r.Email || 'Email kosong'})</span>
                ${!valid ? '<span class="badge bg-warning text-dark ms-1">Di-skip (email tidak valid)</span>' : ''}
            </label>
        `;
        mailList.appendChild(div);
    });
}

mailSearch.addEventListener('input', () => {
    const q = mailSearch.value.toLowerCase();
    renderMailList(mailRows.filter(r =>
        (r.NamaPenerima || '').toLowerCase().includes(q) ||
        (r.Email || '').toLowerCase().includes(q)
    ));
});

mailAll.addEventListener('change', () => {
    document.querySelectorAll('.mail-item:not(:disabled)').forEach(cb => cb.checked = mailAll.checked);
});

// Helper render 1 baris sertifikat menjadi Blob (PNG/JPG/PDF)
async function renderRowToBlob(row, project, format, bgImg) {
    const canvas = document.createElement('canvas');
    canvas.width = project.width;
    canvas.height = project.height;
    const ctx = canvas.getContext('2d');

    if (bgImg) ctx.drawImage(bgImg, 0, 0, project.width, project.height);

    for (const f of project.fields) {
        const val = row.Elemen[f.label] || '';
        const key = '@' + f.id;
        const xval = row.Elemen[key] || '';

        ctx.save();
        ctx.globalAlpha = (f.opacity || 100) / 100;

        if (f.type === 'text') {
            const txt = f.static ? (f.text || '') : val;
            drawTextToCanvas(ctx, f, txt);
        } else if (f.type === 'qrcode') {
            const qrText = xval || (f.qrText || '').replace(/\{\{\s*([^}]+?)\s*\}\}/g, (m, k) => row.Elemen[k.trim()] || k.trim());
            if (qrText && qrText.trim()) {
                try {
                    const q = qrcode(0, 'M');
                    q.addData(qrText);
                    q.make();
                    const n = q.getModuleCount();
                    const cell = f.w / n;
                    if (f.qrBg) {
                        ctx.fillStyle = '#fff';
                        ctx.fillRect(f.x, f.y, f.w, f.h);
                    }
                    ctx.fillStyle = f.qrColor || '#000';
                    for (let r = 0; r < n; r++) {
                        for (let c = 0; c < n; c++) {
                            if (q.isDark(r, c)) ctx.fillRect(f.x + c * cell, f.y + r * cell, cell, cell);
                        }
                    }
                } catch (err) {}
            }
        } else if (f.type === 'image') {
            const srcPath = xval || f.src;
            if (srcPath) {
                let src = (!srcPath.startsWith('data:') && !srcPath.startsWith('http'))
                    ? (window.__ED__.project.storage + srcPath)
                    : srcPath;
                try {
                    const img = await loadImage(src);
                    ctx.drawImage(img, f.x, f.y, f.w, f.h);
                } catch (e) {}
            }
        }
        ctx.restore();
    }

    if (format === 'pdf') {
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
            orientation: project.width > project.height ? 'landscape' : 'portrait',
            unit: 'px',
            format: [project.width, project.height],
        });
        pdf.addImage(canvas.toDataURL('image/jpeg', 0.95), 'JPEG', 0, 0, project.width, project.height);
        return pdf.output('blob');
    }
    return await new Promise(res => canvas.toBlob(res, format === 'jpg' ? 'image/jpeg' : 'image/png', 0.95));
}

mailGo.addEventListener('click', async () => {
    const selectedIds = Array.from(document.querySelectorAll('.mail-item:checked')).map(cb => cb.value);
    if (!selectedIds.length) return alert('Pilih minimal satu penerima dengan email valid.');

    const format = document.getElementById('mailFormat').value;
    const subject = document.getElementById('mailSubject').value.trim() || `Sertifikat ${mailProject.name}`;
    const selectedRows = mailRows.filter(r => selectedIds.includes(String(r.id)));
    const progress = document.getElementById('mailProgress');
    const progressBar = progress.querySelector('.progress-bar');
    const status = document.getElementById('mailStatus');

    progress.classList.remove('d-none');
    mailGo.disabled = true;
    status.textContent = 'Memuat background...';

    let bgImg = null;
    if (mailProject.background) {
        try {
            bgImg = await loadImage(mailProject.background);
        } catch (e) {
            alert('Gagal memuat background: ' + e.message);
            progress.classList.add('d-none');
            mailGo.disabled = false;
            return;
        }
    }

    let sent = 0, skipped = 0, failed = 0;
    let lastError = ''; // <-- Tambahkan penampung error

    for (let i = 0; i < selectedRows.length; i++) {
        const row = selectedRows[i];

        if (!isValidEmail(row.Email)) {
            skipped++;
            continue;
        }

        status.textContent = `Mengirim (${i + 1}/${selectedRows.length}) ke ${row.Email}...`;

        try {
            const blob = await renderRowToBlob(row, mailProject, format, bgImg);
            const filename = `Sertifikat_${sanitize(row.NamaPenerima)}_${sanitize(row.NomorSertifikat)}.${format}`;

            const fd = new FormData();
            fd.append('detail_id', row.id);
            fd.append('subject', subject);
            fd.append('file', blob, filename);

            const res = await fetch(window.__ED__.sendEmailUrl, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': window.__ED__.csrf,
                },
                body: fd,
            });
            const j = await res.json().catch(() => ({}));

            if (res.ok && j.success) {
                sent++;
            } else if (j.skipped) {
                skipped++;
            } else {
                failed++;
                lastError = j.message || `HTTP Error ${res.status}`; // <-- Tangkap pesan error
            }
        } catch (err) {
            failed++;
            lastError = err.message;
        }

        progressBar.style.width = Math.round(((i + 1) / selectedRows.length) * 100) + '%';
    }

    mailGo.disabled = false;
    status.innerHTML = `<span class="text-success fw-bold">Selesai!</span> Terkirim: <b>${sent}</b> | Di-skip: <b>${skipped}</b> | Gagal: <b>${failed}</b>`
        + (lastError ? `<div class="text-danger mt-1">Detail error: ${lastError}</div>` : '');
    });
</script>
@endverbatim
@endpush