<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h6 class="mb-3">Form Ajuan Perizinan Menginap Mandiri</h6>
                <small class="text-danger d-block mb-2">* Semua isian form wajib diisi.</small>
                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan <span class="text-danger">*</span></label>
                    <input class="form-control" name="nama_kegiatan" required type="text"
                        value="{{ old('nama_kegiatan', $ajuan->nama_kegiatan ?? '') }}">
                </div>
                <div class="mb-3">
                    <label class="form-label">Tujuan Kegiatan <span class="text-danger">*</span></label>
                    <input class="form-control" name="tujuan_kegiatan" required type="text"
                        value="{{ old('tujuan_kegiatan', $ajuan->tujuan_kegiatan ?? '') }}">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Berangkat <span class="text-danger">*</span></label>
                        <input class="form-control flatpickr" id="tanggal_berangkat" name="tanggal_berangkat"
                            required type="text"
                            value="{{ old('tanggal_berangkat', isset($ajuan) ? \Carbon\Carbon::parse($ajuan->tanggal_berangkat)->format('Y-m-d H:i') : '') }}">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                        <input class="form-control flatpickr" id="tanggal_kembali" name="tanggal_kembali" required type="text"
                            value="{{ old('tanggal_kembali', isset($ajuan) ? \Carbon\Carbon::parse($ajuan->tanggal_kembali)->format('Y-m-d H:i') : '') }}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Alamat <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="alamat_tujuan" required>{{ old('alamat_tujuan', $ajuan->alamat_tujuan ?? '') }}</textarea>
                </div>

                {{-- ===== LOKASI TUJUAN ===== --}}
                <div class="mb-2">
                    <label class="form-label fw-semibold">Lokasi Tujuan <span class="text-danger">*</span></label>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Provinsi <span class="text-danger">*</span></label>
                        <select class="form-control select2-wilayah" id="sel_province" name="province_code" required>
                            <option value="">-- Pilih Provinsi --</option>
                            @if (old('province_code', $ajuan->province_code ?? ''))
                                <option selected value="{{ old('province_code', $ajuan->province_code ?? '') }}">
                                    {{ isset($ajuan) && $ajuan->province ? $ajuan->province->name : old('province_code') }}
                                </option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kota / Kabupaten <span class="text-danger">*</span></label>
                        <select class="form-control select2-wilayah" disabled id="sel_city" name="city_code" required>
                            <option value="">-- Pilih Kota --</option>
                            @if (old('city_code', $ajuan->city_code ?? ''))
                                <option selected value="{{ old('city_code', $ajuan->city_code ?? '') }}">
                                    {{ isset($ajuan) && $ajuan->city ? $ajuan->city->name : old('city_code') }}
                                </option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <select class="form-control select2-wilayah" disabled id="sel_district" name="district_code" required>
                            <option value="">-- Pilih Kecamatan --</option>
                            @if (old('district_code', $ajuan->district_code ?? ''))
                                <option selected value="{{ old('district_code', $ajuan->district_code ?? '') }}">
                                    {{ isset($ajuan) && $ajuan->district ? $ajuan->district->name : old('district_code') }}
                                </option>
                            @endif
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kelurahan / Desa <span class="text-danger">*</span></label>
                        <select class="form-control select2-wilayah" disabled id="sel_village" name="village_code" required>
                            <option value="">-- Pilih Kelurahan --</option>
                            @if (old('village_code', $ajuan->village_code ?? ''))
                                <option selected value="{{ old('village_code', $ajuan->village_code ?? '') }}">
                                    {{ isset($ajuan) && $ajuan->village ? $ajuan->village->name : old('village_code') }}
                                </option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Kendaraan <span class="text-danger">*</span></label>
                        <select class="form-control" name="kendaraan" required>
                            <option value="">-- Pilih --</option>
                            <option @if (old('kendaraan', $ajuan->kendaraan ?? '') == 'umum') selected @endif value="umum">Umum</option>
                            <option @if (old('kendaraan', $ajuan->kendaraan ?? '') == 'mandiri') selected @endif value="mandiri">Mandiri</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Contact Person Keluarga <span class="text-muted">(Nama - Nomor
                                HP)</span> <span class="text-danger">*</span></label>
                        <input class="form-control" name="contact_person" placeholder="Widodo - 01234556" type="text"
                            value="{{ old('contact_person', $ajuan->contact_person ?? '') }}" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12 mb-3">
                        <label class="form-label">SPTJM (PDF, max 2MB) <span class="text-danger">*</span></label>
                        <input class="form-control mb-2" name="sptjm" type="file" @if (!isset($ajuan) || !$ajuan->sptjm) required @endif>
                        <div class="">
                            @if (isset($ajuan) && $ajuan->sptjm)
                                <div class="d-inline-block mb-2 me-2"
                                    onclick="viewFile('{{ asset('storage/' . $ajuan->sptjm) }}', '{{ $ajuan->sptjm }}', 'SPTJM'); return false;"
                                    style="cursor: pointer;">
                                    <span class="badge bg-success file-badge" title="Klik untuk melihat file">
                                        <i class="ri-file-pdf-line"></i> SPTJM
                                    </span>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Dokumen Tambahan (PDF/Image, max 2MB)</label>
                    <input accept="image/*,.pdf" class="form-control mb-2" name="additional_document" type="file">
                    @if (isset($ajuan) && $ajuan->additional_document)
                        <div class="d-inline-block mb-2 me-2"
                            onclick="viewFile('{{ asset('storage/' . $ajuan->additional_document) }}', '{{ $ajuan->additional_document }}', 'Dokumen Tambahan'); return false;"
                            style="cursor: pointer;">
                            <span
                                class="badge {{ strpos($ajuan->additional_document, '.pdf') !== false ? 'bg-danger' : 'bg-warning text-dark' }} file-badge"
                                title="Klik untuk melihat file">
                                <i class="ri-{{ strpos($ajuan->additional_document, '.pdf') !== false ? 'file-pdf-line' : 'image-line' }}"></i>
                                Dokumen Tambahan
                            </span>
                        </div>
                    @endif
                </div>
                <div class="col-md-12 mb-3">
                    <label class="form-label">Tiket / Kendaraan Transportasi (PDF/Image, max 2MB) <span class="text-danger">*</span></label>
                    <input accept=".pdf,.jpg,.jpeg,.png" class="form-control mb-2 @error('transportation_document') is-invalid @enderror"
                        name="transportation_document" @required(!isset($ajuan) || !$ajuan->transportation_document) type="file">
                    @error('transportation_document')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    @if (isset($ajuan) && $ajuan->transportation_document)
                        <div class="d-inline-block mb-2 me-2"
                            onclick="viewFile('{{ asset('storage/' . $ajuan->transportation_document) }}', '{{ $ajuan->transportation_document }}', 'Dokumen Transportasi'); return false;"
                            style="cursor: pointer;">
                            <span
                                class="badge {{ strpos($ajuan->transportation_document, '.pdf') !== false ? 'bg-danger' : 'bg-warning text-dark' }} file-badge"
                                title="Klik untuk melihat file">
                                <i class="ri-{{ strpos($ajuan->transportation_document, '.pdf') !== false ? 'file-pdf-line' : 'image-line' }}"></i>
                                Dokumen Transportasi
                            </span>
                        </div>
                    @endif
                </div>
                <div class="mb-3">
                    <h6 class="mb-2">Rundown <span class="text-danger">*</span></h6>
                    <div class="table-responsive">
                        <table class="table-bordered table-sm table">
                            <thead>
                                <tr>
                                    <th>Nama Kegiatan</th>
                                    <th>Tanggal Mulai</th>
                                    <th>Tanggal Selesai</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="rundowns">
                                @if (old('rundowns'))
                                    @foreach (old('rundowns') as $index => $r)
                                        @if (!empty($r['name']) && !empty($r['start_time']) && !empty($r['end_time']))
                                            <tr class="rundown-row">
                                                <td><input class="form-control form-control-sm"
                                                        name="rundowns[{{ $index }}][name]"
                                                    placeholder="Nama kegiatan" value="{{ $r['name'] ?? '' }}" required>
                                                </td>
                                                <td><input class="form-control form-control-sm flatpickr"
                                                        name="rundowns[{{ $index }}][start_time]"
                                                    value="{{ $r['start_time'] ?? '' }}" required></td>
                                                <td><input class="form-control form-control-sm flatpickr"
                                                        name="rundowns[{{ $index }}][end_time]"
                                                    value="{{ $r['end_time'] ?? '' }}" required></td>
                                                <td class="text-center"><button
                                                        class="btn btn-sm btn-danger remove-row"
                                                        type="button">Hapus</button></td>
                                            </tr>
                                        @endif
                                    @endforeach
                                @endif
                                @if (isset($ajuan))
                                    @foreach ($ajuan->rundowns as $index => $r)
                                        <tr class="rundown-row">
                                            <td><input class="form-control form-control-sm"
                                                    name="rundowns[{{ $index }}][name]"
                                                placeholder="Nama kegiatan" value="{{ $r->name }}" required></td>
                                            <td><input class="form-control form-control-sm flatpickr"
                                                    name="rundowns[{{ $index }}][start_time]"
                                                value="{{ \Carbon\Carbon::parse($r->start_time)->format('Y-m-d H:i') }}" required>
                                            </td>
                                            <td><input class="form-control form-control-sm flatpickr"
                                                    name="rundowns[{{ $index }}][end_time]"
                                                value="{{ \Carbon\Carbon::parse($r->end_time)->format('Y-m-d H:i') }}" required>
                                            </td>
                                            <td class="text-center"><button class="btn btn-sm btn-danger remove-row"
                                                    type="button">Hapus</button></td>
                                        </tr>
                                    @endforeach
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary" type="submit">Simpan</button>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">

                <h6 class="mb-3">Tambah Rundown</h6>
                @php
                    $rundownMinDate = isset($ajuan) && $ajuan->tanggal_berangkat
                        ? \Carbon\Carbon::parse($ajuan->tanggal_berangkat)->format('Y-m-d')
                        : null;
                    $rundownMaxDate = isset($ajuan) && $ajuan->tanggal_kembali
                        ? \Carbon\Carbon::parse($ajuan->tanggal_kembali)->format('Y-m-d')
                        : null;
                @endphp
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Mulai</label>
                            <input class="form-control flatpickr" id="rundown_start_time"
                            required type="text"
                            value="{{ old('tanggal_berangkat', isset($ajuan) ? \Carbon\Carbon::parse($ajuan->tanggal_berangkat)->format('Y-m-d H:i') : '') }}">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label">Tanggal Selesai</label>
                            <input class="form-control flatpickr" id="rundown_end_time"
                                placeholder="Pilih tanggal selesai" type="text">
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Kegiatan</label>
                    <input class="form-control" id="rundown_name" placeholder="Masukkan nama kegiatan"
                        type="text">
                </div>
                <div class="d-grid">
                    <button class="btn btn-secondary" id="add-rundown" type="button">Tambah Rundown</button>
                </div>
            </div>
        </div>
    </div>
</div>



@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">

    <style>
        .file-badge {
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            font-weight: 500;
        }

        .file-badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .file-badge i {
            margin-right: 0.5rem;
        }

        /* Select2 custom styling agar match Bootstrap */
        .select2-container--default .select2-selection--single {
            height: calc(1.5em + 0.75rem + 2px);
            padding: 0.375rem 0.75rem;
            font-size: 0.875rem;
            border: 1px solid #ced4da;
            border-radius: 0.375rem;
        }

        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 1.5;
            color: #212529;
            padding: 0;
        }

        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: calc(1.5em + 0.75rem + 2px);
        }

        .select2-container {
            width: 100% !important;
        }
    </style>
@endpush

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
   <script>
    document.addEventListener('DOMContentLoaded', function() {
    // ===== URL API Wilayah =====
    const WILAYAH_URL = {
        provinces: '{{ route('api.wilayah.provinces') }}',
        cities: '{{ url('api/wilayah/cities') }}',
        districts: '{{ url('api/wilayah/districts') }}',
        villages: '{{ url('api/wilayah/villages') }}',
    };

    // Pre-fill nilai saat edit (jika sudah ada nilai)
    const INIT_PROVINCE = '{{ old('province_code', $ajuan->province_code ?? '') }}';
    const INIT_CITY = '{{ old('city_code', $ajuan->city_code ?? '') }}';
    const INIT_DISTRICT = '{{ old('district_code', $ajuan->district_code ?? '') }}';
    const INIT_VILLAGE = '{{ old('village_code', $ajuan->village_code ?? '') }}';
    
    // Helper: populate select lalu aktifkan
    function populateSelect(selectEl, data, selectedCode) {
        selectEl.empty().append('<option value="">-- Pilih --</option>');
        data.forEach(function(item) {
            const opt = new Option(item.name, item.code, false, item.code == selectedCode);
            selectEl.append(opt);
        });
        selectEl.prop('disabled', false).trigger('change.select2');
    }

    // Helper: reset & kunci select
    function resetSelect(selectEl, placeholder) {
        selectEl.empty().append('<option value="">' + placeholder + '</option>');
        selectEl.prop('disabled', true).trigger('change.select2');
    }

    // ===== INISIALISASI FLATPICKR REALTIME =====
    const input_tgl_berangkat = document.getElementById('tanggal_berangkat');
    const input_tgl_kembali = document.getElementById('tanggal_kembali');
    const tgl_start_rundown = document.getElementById('rundown_start_time');
    const tgl_end_rundown = document.getElementById('rundown_end_time');

    const waktuState = {
        berangkat: input_tgl_berangkat.value,
        kembali: input_tgl_kembali.value,
        rundownStart: tgl_start_rundown.value,
        rundownEnd: tgl_end_rundown.value
    };

    var minDateValue = null;
    @if(isset($ajuan))
        var today = new Date('{{ \Carbon\Carbon::parse($ajuan->tanggal_ajuan)->format('Y-m-d') }}');
    @else
        var today = new Date();
    @endif
    today.setDate(today.getDate() + 3);
    minDateValue = today.toISOString().slice(0, 10);

        function getMaxKembaliDate(berangkatDate) {
            if (!berangkatDate) return null;
            const d = new Date(berangkatDate);
            if (isNaN(d.getTime())) return null;
            d.setDate(d.getDate() + 2);
            d.setHours(23, 59, 59, 999);
            return d;
        }
    const fpBerangkat = flatpickr(input_tgl_berangkat, {
    enableTime: true,
    dateFormat: 'Y-m-d H:i',
    minDate: minDateValue,
    onChange: function(selectedDates, dateStr) {
        waktuState.berangkat = dateStr;
        const maxKembali = getMaxKembaliDate(selectedDates[0] || dateStr);

        // Update batas min & max tanggal kembali secara realtime
        fpKembali.set('minDate', dateStr || minDateValue);
    //    fpKembali.set('maxDate', maxKembali);
        fpRundownStart.set('minDate', dateStr || minDateValue);

        // Reset tanggal kembali jika lebih awal dari berangkat atau melewati hari ke-3
        if (waktuState.kembali) {
            const tglKembaliObj = new Date(waktuState.kembali);
            if (waktuState.kembali < dateStr || (maxKembali && tglKembaliObj > maxKembali)) {
                fpKembali.clear();
                waktuState.kembali = '';
            }
        }
    }
});

const fpKembali = flatpickr(input_tgl_kembali, {
    enableTime: true,
    dateFormat: 'Y-m-d H:i',
    minDate: input_tgl_berangkat.value || minDateValue,
    // maxDate: getMaxKembaliDate(input_tgl_berangkat.value),
    onChange: function(selectedDates, dateStr) {
        waktuState.kembali = dateStr;

        fpRundownStart.set('maxDate', dateStr || null);
        fpRundownEnd.set('maxDate', dateStr || null);
    }
});
    const fpRundownStart = flatpickr(tgl_start_rundown, {
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        minDate: input_tgl_berangkat.value || minDateValue,
        maxDate: input_tgl_kembali.value || null,
        onChange: function(selectedDates, dateStr) {
            waktuState.rundownStart = dateStr;
            
            fpRundownEnd.set('minDate', dateStr || input_tgl_berangkat.value || minDateValue);
            
            if (waktuState.rundownEnd && waktuState.rundownEnd < dateStr) {
                fpRundownEnd.clear();
                waktuState.rundownEnd = '';
            }
        }
    });

    const fpRundownEnd = flatpickr(tgl_end_rundown, {
        enableTime: true,
        dateFormat: 'Y-m-d H:i',
        minDate: tgl_start_rundown.value || input_tgl_berangkat.value || minDateValue,
        maxDate: input_tgl_kembali.value || null,
        onChange: function(selectedDates, dateStr) {
            waktuState.rundownEnd = dateStr;
        }
    });

    function initTableFlatpickr() {
        flatpickr('#rundowns .flatpickr', {
            enableTime: true,
            dateFormat: 'Y-m-d H:i',
            minDate: waktuState.berangkat || minDateValue,
            maxDate: waktuState.kembali || null
        });
    }
    // Panggil saat halaman dimuat (untuk data edit / old input)
    initTableFlatpickr();

    // ===== SELECT2 WILAYAH =====
    $('.select2-wilayah').select2({
        placeholder: '-- Pilih --',
        allowClear: true
    });

    const $prov = $('#sel_province');
    const $city = $('#sel_city');
    const $dist = $('#sel_district');
    const $vill = $('#sel_village');

    $.getJSON(WILAYAH_URL.provinces, function(data) {
        populateSelect($prov, data, INIT_PROVINCE);

        if (INIT_PROVINCE) {
            $.getJSON(WILAYAH_URL.cities + '/' + INIT_PROVINCE, function(cities) {
                populateSelect($city, cities, INIT_CITY);

                if (INIT_CITY) {
                    $.getJSON(WILAYAH_URL.districts + '/' + INIT_CITY, function(districts) {
                        populateSelect($dist, districts, INIT_DISTRICT);

                        if (INIT_DISTRICT) {
                            $.getJSON(WILAYAH_URL.villages + '/' + INIT_DISTRICT, function(villages) {
                                populateSelect($vill, villages, INIT_VILLAGE);
                            });
                        }
                    });
                }
            });
        }
    });

    $prov.on('change', function() {
        const code = $(this).val();
        resetSelect($city, '-- Pilih Kota --');
        resetSelect($dist, '-- Pilih Kecamatan --');
        resetSelect($vill, '-- Pilih Kelurahan --');
        if (!code) return;
        $.getJSON(WILAYAH_URL.cities + '/' + code, function(data) {
            populateSelect($city, data, '');
        });
    });

    $city.on('change', function() {
        const code = $(this).val();
        resetSelect($dist, '-- Pilih Kecamatan --');
        resetSelect($vill, '-- Pilih Kelurahan --');
        if (!code) return;
        $.getJSON(WILAYAH_URL.districts + '/' + code, function(data) {
            populateSelect($dist, data, '');
        });
    });

    $dist.on('change', function() {
        const code = $(this).val();
        resetSelect($vill, '-- Pilih Kelurahan --');
        if (!code) return;
        $.getJSON(WILAYAH_URL.villages + '/' + code, function(data) {
            populateSelect($vill, data, '');
        });
    });

    // ===== TAMBAH & HAPUS RUNDOWN =====
    const addBtn = document.getElementById('add-rundown');
    if (addBtn) {
        addBtn.addEventListener('click', function() {
            // 1. AMBIL NILAI DULU SEBELUM DI-CLEAR
            const name = document.getElementById('rundown_name').value.trim();
            const startTime = document.getElementById('rundown_start_time').value.trim();
            const endTime = document.getElementById('rundown_end_time').value.trim();

            if (!name || !startTime || !endTime) {
                alert('Mohon isi semua field (Nama Kegiatan, Tanggal Mulai, Tanggal Selesai)');
                return;
            }

            let tbody = document.getElementById('rundowns');
            let rowIndex = tbody.querySelectorAll('.rundown-row').length;
            let tr = document.createElement('tr');
            tr.className = 'rundown-row';

            // Column 1: Nama Kegiatan
            let td1 = document.createElement('td');
            let input1 = document.createElement('input');
            input1.type = 'text';
            input1.className = 'form-control form-control-sm';
            input1.name = 'rundowns[' + rowIndex + '][name]';
            input1.value = name;
            input1.required = true;
            td1.appendChild(input1);
            tr.appendChild(td1);

            // Column 2: Tanggal Mulai
            let td2 = document.createElement('td');
            let input2 = document.createElement('input');
            input2.type = 'text';
            input2.className = 'form-control form-control-sm flatpickr';
            input2.name = 'rundowns[' + rowIndex + '][start_time]';
            input2.value = startTime;
            input2.required = true;
            td2.appendChild(input2);
            tr.appendChild(td2);

            // Column 3: Tanggal Selesai
            let td3 = document.createElement('td');
            let input3 = document.createElement('input');
            input3.type = 'text';
            input3.className = 'form-control form-control-sm flatpickr';
            input3.name = 'rundowns[' + rowIndex + '][end_time]';
            input3.value = endTime;
            input3.required = true;
            td3.appendChild(input3);
            tr.appendChild(td3);

            // Column 4: Aksi
            let td4 = document.createElement('td');
            td4.className = 'text-center';
            let btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn btn-sm btn-danger remove-row';
            btn.textContent = 'Hapus';
            td4.appendChild(btn);
            tr.appendChild(td4);

            tbody.appendChild(tr);

            // 2. BARU CLEAR FORM SETELAH BARIS DITAMBAHKAN
            document.getElementById('rundown_name').value = '';
            fpRundownStart.clear();
            fpRundownEnd.clear();
            waktuState.rundownStart = '';
            waktuState.rundownEnd = '';

            // 3. REINITIALIZE FLATPICKR HANYA UNTUK TABEL
            initTableFlatpickr();
        });
    }

    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList.contains('remove-row')) {
            e.target.closest('.rundown-row').remove();
        }
    });

    const formEl = document.querySelector('#rundowns')?.closest('form');
    if (formEl) {
        formEl.addEventListener('submit', function(e) {
            const totalRundown = document.querySelectorAll('#rundowns .rundown-row').length;
            if (totalRundown === 0) {
                e.preventDefault();
                alert('Minimal 1 rundown wajib ditambahkan.');
            }
        });
    }

    // ===== VIEW FILE MODAL =====
    window.viewFile = function(fileUrl, filePath, label) {
        const fileExtension = filePath.split('.').pop().toLowerCase();
        const modal = new bootstrap.Modal(document.getElementById('fileViewModal'));
        const viewContent = document.getElementById('fileViewContent');

        viewContent.innerHTML = '';

        if (['jpg', 'jpeg', 'png', 'gif', 'webp'].includes(fileExtension)) {
            const img = document.createElement('img');
            img.src = fileUrl;
            img.style.maxWidth = '100%';
            img.style.height = 'auto';
            viewContent.appendChild(img);
        } else if (fileExtension === 'pdf') {
            const iframe = document.createElement('iframe');
            iframe.src = fileUrl;
            iframe.style.width = '100%';
            iframe.style.height = '500px';
            iframe.style.border = 'none';
            viewContent.appendChild(iframe);
        } else {
            viewContent.innerHTML =
                '<p class="text-danger">Tipe file tidak didukung untuk preview. <a href="' + fileUrl +
                '" target="_blank" class="btn btn-sm btn-primary">Download file</a></p>';
        }

        document.getElementById('fileViewModalLabel').textContent = label;
        modal.show();
    };
});
   </script>
@endpush
