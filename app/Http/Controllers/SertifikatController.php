<?php

namespace App\Http\Controllers;

use App\Models\Certificates;
use App\Models\DetailsCertificate;
use App\Models\Member;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use ZipArchive;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\SertifikatMail;
use Illuminate\Support\Facades\Mail;

/**
 * Route::resource('sertifikat', SertifikatController::class)->except('show');
 *
 * PENTING: Route::resource memakai parameter {sertifikat}, jadi type-hint model di
 * method HARUS bernama $sertifikat (bukan $certificate). Kalau namanya beda, Laravel tidak
 * melakukan route-model binding dan membuat model kosong -> id_Organisasi null -> 403.
 */
class SertifikatController extends Controller
{
    private const SIZES = [
        'A4'     => [1123, 794],
        'A5'     => [794, 559],
        'Letter' => [1056, 816],
    ];
    private const SYS_COLS = ['NamaPenerima', 'NomorSertifikat', 'Email'];

    /* ======================= RESOURCE ======================= */

    // GET /sertifikat export
    public function index(Request $request)
    {
        $orgIds = $this->orgIds();
        $search = $request->input('search');
        $certificates = Certificates::with('organization')->whereIn('id_Organisasi', $orgIds)->when($request->filled('id_Organisasi'), fn ($q) => $q->where('id_Organisasi', $request->id_Organisasi))
            ->latest('updated_at')
            ->when($search, function ($query, $search) {
                return $query->where('Judul', 'like', '%' . $search . '%');
            })
            ->paginate(20)
            ->withQueryString();

        $organizations = Organization::whereIn('id', $orgIds)->get();

        return view('sertifikat.template', compact('certificates', 'organizations','search'));
        }
    
        public function penerima(Request $request) {
        $orgIds = $this->orgIds();
        $search = $request->input('search');
        
        // Ambil data private untuk dropdown
        $myOrganizations = Organization::whereIn('id', $orgIds)->get();
        $myTemplates = Certificates::whereIn('id_Organisasi', $orgIds)->get();
        $templateIds = $myTemplates->pluck('id');
    
        $penerima = DetailsCertificate::with('certificate')
            ->whereIn('id_Sertifikat', $templateIds)
            // Filter berdasarkan Template
            ->when($request->filled('id_Sertifikat'), fn ($q) => $q->where('id_Sertifikat', $request->id_Sertifikat))
            // Filter berdasarkan Organisasi (mencari lewat relasi certificate)
            ->when($request->filled('id_Organisasi'), function ($q) use ($request) {
                return $q->whereHas('certificate', function ($sub) use ($request) {
                    $sub->where('id_Organisasi', $request->id_Organisasi);
                });
            })
            // Filter Pencarian
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('NamaPenerima', 'like', "%{$search}%")
                      ->orWhere('NomorSertifikat', 'like', "%{$search}%");
                });
            })
            ->orderBy('NamaPenerima')
            ->paginate(50)
            ->withQueryString();
    
        return view('sertifikat.penerima', [
            'details'         => $penerima,
            'search'          => $search,
            'myOrganizations' => $myOrganizations,
            'myTemplates'     => $myTemplates,    
        ]);
    }

    // GET /sertifikat/create  (form tambah ada di modal halaman index)
    public function create()
    {
        return redirect()->route('sertifikat.index');
    }

    // POST /sertifikat
    public function store(Request $request)
    {
        $data = $request->validate([
            'Judul'         => 'required|string|max:255',
            'id_Organisasi' => 'required|integer|exists:organizations,id',
            'Orientasi'     => 'required|in:Landscape,Portrait',
            'Ukuran'        => 'required|in:A4,A5,Letter',
            'Background'    => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

            'Elemen'         => 'nullable|array',
            'Elemen.*.label' => 'required|string|max:100',
            'Elemen.*.tipe'  => 'required|in:text,image,qrcode,date',
        ]);

        abort_unless($this->orgIds()->contains((int) $data['id_Organisasi']), 403);

        $path = $request->hasFile('Background')
            ? $request->file('Background')->store('certificates', 'public')
            : null;

        $certificate = Certificates::create([
            'id_Organisasi' => $data['id_Organisasi'],
            'Judul'         => $data['Judul'],
            'Background'    => $path,
            'Orientasi'     => $data['Orientasi'],
            'Ukuran'        => $data['Ukuran'],
            'Elemen'        => $this->elemenValue(null, $this->buildElemen($data['Elemen'] ?? null)),
            'is_Premium'    => 0,
        ]);

        return redirect()->route('sertifikat.edit', $certificate)
            ->with('success', 'Template dibuat. Silakan atur elemen sertifikat.');
    }

    // GET /sertifikat/{sertifikat}/edit
    public function edit(Certificates $sertifikat)
    {
        $this->authorizeCertificate($sertifikat);

        [$w, $h] = $this->dimensions($sertifikat);

        $rows = $sertifikat->details()->orderBy('id')->get()
        ->map(function ($d) {
        $el = $this->asArray($d->Elemen);
        foreach (self::SYS_COLS as $k) {
            if ($d->{$k} !== null && $d->{$k} !== '') {
                $el[$k] = $d->{$k};
            } elseif (! array_key_exists($k, $el)) {
                $el[$k] = '';
            }
        }
        return (object) $el;
    })
    ->values();

        $project = [
            'name'       => $sertifikat->Judul,
            'width'      => $w,
            'height'     => $h,
            'storage'    => asset('storage') . '/',
            'background' => $this->publicUrl($sertifikat->Background),
            'fields'     => array_map(fn ($f) => $this->fieldForEditor($f), $this->currentFields($sertifikat)),
            'rows'       => $rows,
        ];

        $urls = [
            'index'    => route('sertifikat.index'),
            'update'   => route('sertifikat.update', $sertifikat),
            'import'   => route('sertifikat.import', $sertifikat),
            'template' => route('sertifikat.template-import', $sertifikat),
        ];

        return view('sertifikat.edit', compact('sertifikat', 'project', 'urls'));
    }

    public function updatePenerima(Request $request, $id) {
        DetailsCertificate::where('id',$id)->update([
            'NamaPenerima' => $request['NamaPenerima'],
            'NomorSertifikat' => $request['NomorSertifikat'],
            'Email' => $request['Email'],
        ]);
        return redirect()->to('/sertifikat/penerima')->with('success','Data penerima berhasil diupdate');
    }

    // PUT /sertifikat/{sertifikat}   (dipanggil editor lewat fetch, balasan JSON)
    public function update(Request $request, Certificates $sertifikat)
    {
        $this->authorizeCertificate($sertifikat);

        $v = $request->validate([
            'Judul'      => 'required|string|max:255',
            'background' => 'nullable|string',
            'fields'     => 'present|array|max:60',
            'fields.*'   => 'array',
            'rows'       => 'nullable|array|max:5000',
            'rows.*'     => 'array',
        ]);

        $disk     = Storage::disk('public');
        $newFiles = []; // untuk rollback kalau gagal
        $existing = collect($this->currentFields($sertifikat))->pluck('path')->filter()->values()->all();

        // --- Background baru (data URL dari editor) ---
        $bgPath = $sertifikat->Background;
        $oldBg  = null;
        if (! empty($v['background'])) {
            $bgPath = $this->storeDataUrl($v['background'], 'certificates', 5 * 1024 * 1024, 'Background');
            $newFiles[] = $bgPath;
            $oldBg = $sertifikat->Background;
        }

        // --- Elemen ---
        $fields = [];
        foreach (array_values($v['fields']) as $i => $raw) {
            $f = $this->normalizeField($raw, $i);

            if ($f['type'] === 'image') {
                // path hanya boleh milik template ini
                if ($f['path'] && ! in_array($f['path'], $existing, true)) {
                    $f['path'] = null;
                }
                if (! empty($raw['src']) && is_string($raw['src']) && str_starts_with($raw['src'], 'data:image/')) {
                    $f['path'] = $this->storeDataUrl($raw['src'], 'certificates/elements', 2 * 1024 * 1024, 'Gambar elemen');
                    $newFiles[] = $f['path'];
                }
            }
            $fields[] = $f;
        }
        $owned = $this->recipientImagePaths($sertifikat);
        $sync  = null;

        try {
            DB::transaction(function () use ($sertifikat, $v, $bgPath, $fields, $owned, &$newFiles, &$sync) {
                $sertifikat->update([
                    'Judul'      => $v['Judul'],
                    'Background' => $bgPath,
                    'Elemen'     => $this->elemenValue($sertifikat, $fields),
                ]);

                if (array_key_exists('rows', $v) && $v['rows'] !== null) {
                    $sync = $this->syncRecipients($sertifikat, $v['rows'], $fields, $owned, $newFiles);
                }
            });
        } catch (\Throwable $e) {
            foreach ($newFiles as $p) {
                $disk->delete($p);
            }
            throw $e;
        }

        // Bersihkan file lama yang tidak dipakai lagi
        if ($oldBg) {
            $disk->delete($oldBg);
        }
        $used = collect($fields)->pluck('path')->filter()->all();
        foreach ($existing as $p) {
            if (! in_array($p, $used, true)) {
                $disk->delete($p);
            }
        }
        if ($sync !== null) {
            foreach ($owned as $p) {
                if (! in_array($p, $sync['kept'], true)) $disk->delete($p);
            }
        }

        return response()->json([
            'ok'         => true,
            'saved_at'   => now()->toIso8601String(),
            'background' => $this->publicUrl($bgPath),
            'rowFiles'   => $sync['map'] ?? [],
            'fields'     => array_map(fn ($f) => $this->fieldForEditor($f), $fields),
        ]);
    }

    // DELETE /sertifikat/{sertifikat}
    public function destroy(Certificates $sertifikat)
    {
        $this->authorizeCertificate($sertifikat);

        $files = collect($this->currentFields($sertifikat))->pluck('path')->filter()->all();
        if ($sertifikat->Background) {
            $files[] = $sertifikat->Background;
        }
        $files = array_merge($files, $this->recipientImagePaths($sertifikat));
        DB::transaction(function () use ($sertifikat) {
            $sertifikat->details()->delete();
            $sertifikat->delete();
        });

        Storage::disk('public')->delete($files);

        return redirect()->route('sertifikat.index')->with('success', 'Template dihapus.');
    }
    public function destroy_penerima(Request $request, $id)
    {
        DetailsCertificate::where('id', $id)->delete();
        return redirect()->to('/sertifikat/penerima')->with('success', 'Data penerima berhasil dihapus.');
    }

    

    /* ======================= IMPORT ======================= */
    public function import(Request $request, Certificates $sertifikat)
    {
        $this->authorizeCertificate($sertifikat);

        try {
            $request->validate(['file' => 'required|file|max:5120']);

            $file = $request->file('file');
            $ext  = strtolower($file->getClientOriginalExtension());
            if (! in_array($ext, ['csv', 'txt'], true)) {
                return response()->json(['success' => false, 'message' => 'File harus berformat CSV.'], 422);
            }

            $fields = $this->currentFields($sertifikat);
            $labels = $this->dataLabelsFrom($fields);
            $allCols = array_merge(self::SYS_COLS, $labels);
            // if (! $labels) {
            //     return response()->json([
            //         'success' => false,
            //         'message' => 'Template belum punya elemen teks. Tambahkan elemen dan simpan dulu.',
            //     ], 422);
            // }

            $labelByKey = [];
            foreach (array_merge(self::SYS_COLS, $labels) as $l) {
                $labelByKey[$this->norm($l)] = $l;
            }

            // --- QR MAP: "Label (QR)" => "@id" ---
            $qrMap = [];
            $qrFields = collect($fields)->filter(fn ($f) => ($f['type'] ?? '') === 'qrcode');
            foreach ($qrFields as $f) {
                $qrMap[$f['label'] . ' (QR)'] = '@' . $f['id'];
            }

            $handle    = fopen($file->getRealPath(), 'r');
            $delimiter = $this->detectDelimiter($handle);

            // Baris 1 = header
            $header  = fgetcsv($handle, 10000, $delimiter) ?: [];
            $colMap  = [];
            $ignored = [];

            foreach ($header as $i => $h) {
                $h = trim($this->utf8($h));
                if ($h === '') continue;

                $key = $this->norm($h);
                // 1. Cek apakah header cocok dengan label teks biasa
                if (isset($labelByKey[$key]) && ! in_array($labelByKey[$key], $colMap, true)) {
                    $colMap[$i] = $labelByKey[$key];
                }
                // 2. Cek apakah header cocok dengan map QR ("Label (QR)")
                elseif (isset($qrMap[$h]) && ! in_array($qrMap[$h], $colMap, true)) {
                    $colMap[$i] = $qrMap[$h]; // Simpan "@id" sebagai key
                }
                else {
                    $ignored[] = $h;
                }
            }

            if (! $colMap) {
                fclose($handle);
                return response()->json([
                    'success' => false,
                    'message' => 'Header CSV tidak cocok dengan label elemen. Label template: ' . implode(', ', $allCols),
                ], 422);
            }

            // $nameLabel = $this->nameLabel($labels);
            $rows      = [];
            $failed    = 0;
            $errors    = [];
            $rowNum    = 1;

            while (($row = fgetcsv($handle, 10000, $delimiter)) !== false) {
                $rowNum++;

                if (! array_filter($row, fn ($c) => trim((string) $c) !== '')) {
                    continue;
                }
                if (count($rows) >= 5000) {
                    $errors[] = 'Maksimal 5000 baris per import, sisanya diabaikan.';
                    break;
                }

                $values = array_fill_keys($allCols, '');

                foreach ($colMap as $i => $key) {
                    $val = trim($this->utf8($row[$i] ?? ''));
                    if ($val !== '' && is_numeric($val) && stripos($val, 'e') !== false) {
                        $val = number_format((float) $val, 0, '', '');
                    }

                    // Masukkan nilai ke key yang sesuai (label teks atau @id QR)
                    $values[$key] = Str::limit($val, 500, '');
                }

                $rows[] = $values;
            }
            fclose($handle);

            return response()->json([
                'success'  => true,
                'imported' => count($rows),
                'failed'   => $failed,
                'message'  => 'Import selesai: ' . count($rows) . " baris siap, {$failed} baris dilewati. Klik Simpan untuk menyimpan.",
                'errors'   => array_slice($errors, 0, 20),
                'ignored'  => $ignored,
                'rows'     => $rows,
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->implode(' '),
            ], 422);
        } catch (\Throwable $e) {
            return response()->json(['success' => false, 'message' => 'Gagal import: ' . $e->getMessage()], 500);
        }
    }

    /** Semua file gambar-per-penerima yang sudah tersimpan untuk template ini. */
    private function recipientImagePaths(Certificates $c): array
    {
        $paths = [];
        foreach ($c->details()->pluck('Elemen') as $json) {
            foreach ($this->asArray($json) as $v) {
                if (is_string($v) && str_starts_with($v, 'certificates/recipients/')) $paths[] = $v;
            }
        }
        return array_values(array_unique($paths));
    }

    /** GET /sertifikat/{sertifikat}/template-import  -> CSV kosong dengan header = label elemen detectDelimeter */
    public function templateImport(Certificates $sertifikat)
    {
        $this->authorizeCertificate($sertifikat);

        $fields = $this->currentFields($sertifikat);
        $labels = $this->dataLabelsFrom($fields);

        // Ambil header QR (Pakai Label + " (QR)")
        $qrHeaders = collect($fields)
            ->filter(fn ($f) => ($f['type'] ?? '') === 'qrcode')
            ->map(fn ($f) => $f['label'] . ' (QR)')
            ->values()
            ->all();

        // Gabungkan header teks dan QR
       $headers = array_merge(self::SYS_COLS, $labels, $qrHeaders);

        $namaFile = 'template-import-' . Str::slug($sertifikat->Judul ?: 'sertifikat') . '.xlsx';

        return $this->generateXlsx($headers, $namaFile);
    }

    /* ======================= HELPER: AKSES ======================= */

    private function orgIds(): Collection
    {
        return Member::where('id_User', auth()->id())->pluck('id_Organisasi');
    }

    private function authorizeCertificate(Certificates $certificate): void
    {
        abort_unless($certificate->exists, 404); // model tidak ter-bind -> 404, bukan 403
        abort_unless($this->orgIds()->contains($certificate->id_Organisasi), 403);
    }

    /* ======================= HELPER: ELEMEN ======================= */

    private function buildElemen(?array $raw): array
    {
        return collect($raw ?? [])
            ->filter(fn ($e) => ! empty($e['label']))
            ->values()
            ->map(fn ($e, $i) => $this->normalizeField([
                'type'  => $e['tipe'],
                'label' => $e['label'],
                'y'     => 40 + ($i * 60),
            ], $i))
            ->all();
    }

    private function defaultField(string $type, int $i, string $label = ''): array
    {
        $base = [
            'id'      => 'f_' . Str::random(8),
            'type'    => $type,
            'label'   => $label !== '' ? $label : 'Elemen ' . ($i + 1),
            'x'       => 40,
            'y'       => 40 + ($i * 60),
            'w'       => 300,
            'h'       => 40,
            'opacity' => 100,
        ];

        return match ($type) {
            'image'  => array_merge($base, ['w' => 120, 'h' => 120, 'path' => null]),
            'qrcode' => array_merge($base, [
                'w'       => 120,
                'h'       => 120,
                'qrText'  => 'https://contoh.com/verifikasi?nama={{Nama}}',
                'qrColor' => '#000000',
                'qrBg'    => true,
            ]),
            default  => array_merge($base, [
                'text'   => '',
                'font'   => 'Poppins',
                'size'   => 28,
                'color'  => '#111111',
                'align'  => 'left',
                'bold'   => false,
                'italic' => false,
                'static' => false,
            ]),
        };
    }


    /** Samakan format lama ({label,tipe,x,y}) dan baru, isi default, dan bersihkan nilainya. */
    private function normalizeField(array $f, int $i = 0): array
    {
        $type = $f['type'] ?? $f['tipe'] ?? 'text';
        $type = in_array($type, ['image', 'qrcode'], true) ? $type : 'text'; // 'date' = teks

        $out = $this->defaultField($type, $i, trim((string) ($f['label'] ?? '')));
        foreach (array_keys($out) as $k) {
            if (array_key_exists($k, $f) && $f[$k] !== null && ! is_array($f[$k])) {
                $out[$k] = $f[$k];
            }
        }

        $out['id']      = preg_match('/^[A-Za-z0-9_\-]{1,40}$/', (string) $out['id']) ? (string) $out['id'] : 'f_' . Str::random(8);
        $out['type']    = $type;
        $out['label']   = Str::limit(trim((string) $out['label']), 100, '') ?: 'Elemen ' . ($i + 1);
        $out['x']       = round(max(-5000, min(20000, (float) $out['x'])), 1);
        $out['y']       = round(max(-5000, min(20000, (float) $out['y'])), 1);
        $out['w']       = round(max(10, min(20000, (float) $out['w'])), 1);
        $out['h']       = round(max(10, min(20000, (float) $out['h'])), 1);
        $out['opacity'] = max(10, min(100, (int) $out['opacity']));

        if ($type === 'text') {
            $out['text']  = Str::limit((string) $out['text'], 500, '');
            $out['font']  = preg_match('/^[A-Za-z0-9 \-]{1,40}$/', (string) $out['font']) ? (string) $out['font'] : 'Poppins';
            $out['size']  = max(4, min(2000, (int) $out['size']));
            $out['color'] = $this->hex($out['color'], '#111111');
            $out['align'] = in_array($out['align'], ['left', 'center', 'right'], true) ? $out['align'] : 'left';
            foreach (['bold', 'italic', 'static'] as $k) {
                $out[$k] = filter_var($out[$k], FILTER_VALIDATE_BOOLEAN);
            }
        } elseif ($type === 'qrcode') {
            $out['qrText']  = Str::limit((string) $out['qrText'], 500, '');
            $out['qrColor'] = $this->hex($out['qrColor'], '#000000');
            $out['qrBg']    = filter_var($out['qrBg'], FILTER_VALIDATE_BOOLEAN);
        } else {
            $p = (string) ($out['path'] ?? '');
            $out['path'] = (preg_match('#^certificates/[A-Za-z0-9._/\-]+$#', $p) && ! str_contains($p, '..')) ? $p : null;
        }

        return $out;
    }

    private function hex($c, string $default): string
    {
        return preg_match('/^#[0-9a-fA-F]{6}$/', (string) $c) ? (string) $c : $default;
    }

    private function fieldForEditor(array $f): array
    {
        if ($f['type'] === 'image') {
            $f['src'] = $this->publicUrl($f['path'] ?? null);
        }
        return $f;
    }

    private function currentFields(Certificates $c): array
    {
        return collect($this->asArray($c->Elemen))
            ->filter(fn ($f) => is_array($f))
            ->values()
            ->map(fn ($f, $i) => $this->normalizeField($f, $i))
            ->all();
    }

    /** Nilai untuk kolom Elemen: array kalau model punya cast 'array', kalau tidak JSON string. */
    private function elemenValue(?Certificates $model, array $fields)
    {
        $model ??= new Certificates();
        return $model->hasCast('Elemen') ? $fields : json_encode($fields, JSON_UNESCAPED_UNICODE);
    }

    private function asArray($v): array
    {
        if (is_string($v)) {
            $v = json_decode($v, true);
        }
        return is_array($v) ? $v : [];
    }

    /** Label elemen teks (bukan teks tetap) = kolom data penerima. */
    private function dataLabelsFrom(array $fields): array
{
    $sys = array_map(fn ($c) => $this->norm($c), self::SYS_COLS);

    return collect($fields)
        ->filter(fn ($f) => ($f['type'] ?? 'text') === 'text' && empty($f['static']))
        ->pluck('label')
        ->map(fn ($l) => trim((string) $l))
        ->filter()
        ->reject(fn ($l) => in_array($this->norm($l), $sys, true))
        ->unique()
        ->values()
        ->all();
}

    private function nameLabel(array $labels): ?string
    {
        foreach ($labels as $l) {
            if (str_contains($this->norm($l), 'nama')) {
                return $l;
            }
        }
        return $labels[0] ?? null;
    }

    private function norm($s): string
    {
        $s = str_replace("\xEF\xBB\xBF", '', (string) $s); // buang BOM
        return str_replace([' ', '_', '-', '.'], '', mb_strtolower($s));
    }

    /* ======================= HELPER: PENERIMA ======================= */

    /**
     * Ganti seluruh penerima template dengan baris dari editor.
     *   NamaPenerima    = kolom label "nama..." (atau kolom pertama)
     *   NomorSertifikat = kolom label "no/nomor/nomor sertifikat" (kosong -> otomatis 001/KODE/TAHUN)
     *   Elemen          = JSON {label: nilai} untuk semua elemen teks
     */
    private function syncRecipients(Certificates $c, array $rows, array $fields, array $owned = [], array &$newFiles = []): array
{
    $labels     = $this->dataLabelsFrom($fields);   
    $firstLabel = $labels[0] ?? null;               
    $kode       = optional($c->organization)->Kode ?: 'CERT';
    $year       = now()->year;
    $extras     = array_values(array_filter($fields, fn ($f) => in_array($f['type'] ?? '', ['image', 'qrcode'], true)));

    $c->details()->delete();

    $insert = [];
    $map    = [];
    $kept   = [];
    $n      = 0;

    foreach ($rows as $idx => $row) {
        $values = [];
        foreach ($labels as $l) {
            $values[$l] = Str::limit(trim($this->rowValue($row, $l)), 500, '');
        }

        // nilai yang DIKETIK user (mentah)
        $namaRaw  = Str::limit(trim($this->rowValue($row, 'NamaPenerima')), 255, '');
        $nomorRaw = Str::limit(trim($this->rowValue($row, 'NomorSertifikat')), 255, '');
        $emailRaw = Str::limit(trim($this->rowValue($row, 'Email')), 255, '');

        $hasExtra = false;
        foreach ($extras as $f) {
            if (! empty($row['@' . $f['id']])) { $hasExtra = true; break; }
        }

        // baris kosong total -> lewati
        if ($namaRaw === '' && $nomorRaw === '' && $emailRaw === ''
            && ! array_filter($values, fn ($v) => $v !== '') && ! $hasExtra) {
            continue;
        }
        $n++;

        foreach ($extras as $f) {
            $key = '@' . $f['id'];
            $raw = isset($row[$key]) && is_scalar($row[$key]) ? trim((string) $row[$key]) : '';

            if ($f['type'] === 'image') {
                if (str_starts_with($raw, 'data:image/')) {
                    $raw = $this->storeDataUrl($raw, 'certificates/recipients', 2 * 1024 * 1024, 'Gambar penerima');
                    $newFiles[] = $raw;
                } elseif (! in_array($raw, $owned, true)) {
                    $raw = '';
                }
                if ($raw !== '') {
                    $map[$idx][$key] = $raw;
                    $kept[] = $raw;
                }
            } else {
                $raw = Str::limit($raw, 500, '');
            }

            if ($raw !== '') $values[$key] = $raw;
        }

        // ---- rantai fallback ----
        $nama = $namaRaw;
        if ($nama === '' && $firstLabel !== null) $nama = $values[$firstLabel];   // elemen pertama
        if ($nama === '') $nama = sprintf('%03d', $n);                            // 001, 002, ...

        $nomor = $nomorRaw !== '' ? $nomorRaw : sprintf('%03d/%s/%d', $n, $kode, $year);

        $insert[] = [
            'id_Sertifikat'   => $c->id,
            'NamaPenerima'    => $nama,
            'NomorSertifikat' => $nomor,
            'Email'           => $emailRaw !== '' ? $emailRaw : null,
            // simpan nilai MENTAH kolom bawaan, supaya auto-nomor tidak "membeku" jadi teks tetap
            'Elemen'          => json_encode(array_merge($values, [
                'NamaPenerima'    => $namaRaw,
                'NomorSertifikat' => $nomorRaw,
                'Email'           => $emailRaw,
            ]), JSON_UNESCAPED_UNICODE),
        ];
    }

    foreach (array_chunk($insert, 500) as $chunk) {
        DetailsCertificate::insert($chunk);
    }

    return ['map' => $map, 'kept' => $kept];
}

    private function rowValue(array $row, string $label): string
    {
        if (isset($row[$label]) && is_scalar($row[$label])) {
            return (string) $row[$label];
        }
        $n = $this->norm($label);
        foreach ($row as $k => $v) {
            if ($this->norm($k) === $n && is_scalar($v)) {
                return (string) $v;
            }
        }
        return '';
    }

    /* ======================= HELPER: FILE ======================= */

    /**
     * URL file di storage/public. Pakai asset() (mengikuti host yang sedang diakses),
     * bukan Storage::url() yang bergantung pada APP_URL di .env.
     */
    private function publicUrl(?string $path): ?string
    {
        return $path ? asset('storage/' . ltrim($path, '/')) : null;
    }

    private function dimensions(Certificates $certificate): array
    {
        // 1) ukuran file background
        if ($certificate->Background && Storage::disk('public')->exists($certificate->Background)) {
            $info = @getimagesize(Storage::disk('public')->path($certificate->Background));
            if ($info && $info[0] > 0 && $info[1] > 0) {
                return [(int) $info[0], (int) $info[1]];
            }
        }

        // 2) fallback Ukuran + Orientasi
        [$w, $h] = self::SIZES[$certificate->Ukuran] ?? self::SIZES['A4'];
        if ($certificate->Orientasi === 'Portrait') {
            [$w, $h] = [$h, $w];
        }
        return [$w, $h];
    }

    /** Simpan gambar dari data URL ke disk public; hanya PNG/JPG/WEBP asli. Mengembalikan path. */
    private function storeDataUrl(string $dataUrl, string $dir, int $maxBytes, string $what): string
    {
        if (! preg_match('#^data:image/(png|jpeg|webp);base64,#', $dataUrl, $m)) {
            throw ValidationException::withMessages(['file' => "{$what} harus PNG, JPG, atau WEBP."]);
        }

        $binary = base64_decode(substr($dataUrl, strlen($m[0])), true);
        if ($binary === false || strlen($binary) > $maxBytes) {
            throw ValidationException::withMessages(['file' => "{$what} rusak atau lebih dari " . round($maxBytes / 1048576) . ' MB.']);
        }

        $info = @getimagesizefromstring($binary);
        if (! $info || ! in_array($info['mime'], ['image/png', 'image/jpeg', 'image/webp'], true)) {
            throw ValidationException::withMessages(['file' => "{$what} bukan gambar yang valid."]);
        }

        $ext  = $m[1] === 'jpeg' ? 'jpg' : $m[1];
        $path = $dir . '/' . Str::uuid() . '.' . $ext;
        Storage::disk('public')->put($path, $binary);

        return $path;
    }

    /* ======================= HELPER: CSV ======================= */

    private function detectDelimiter($handle): string
    {
        $firstLine = fgets($handle);
        rewind($handle);

        if ($firstLine === false) return ',';

        $candidates = [
            ','  => substr_count($firstLine, ','),
            ';'  => substr_count($firstLine, ';'),
            "\t" => substr_count($firstLine, "\t"),
            '|'  => substr_count($firstLine, '|'),
        ];

        arsort($candidates);
        $best = key($candidates);

        return $candidates[$best] > 0 ? $best : ',';
    }

    private function utf8($s): string
    {
        $s = (string) $s;
        $s = str_replace("\xEF\xBB\xBF", '', $s);
        return mb_check_encoding($s, 'UTF-8') ? $s : mb_convert_encoding($s, 'UTF-8', 'Windows-1252');
    }

    private function generateXlsx(array $headers, string $filename)
    {
        $sheetData = '<row r="1">';
        foreach ($headers as $i => $label) {
            $colLetter = chr(65 + $i); // A, B, C, dst
            $safeLabel = htmlspecialchars($label, ENT_QUOTES, 'UTF-8');
            $sheetData .= '<c r="' . $colLetter . '1" t="inlineStr"><is><t>' . $safeLabel . '</t></is></c>';
        }
        $sheetData .= '</row>';

        $files = [
            '[Content_Types].xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/></Types>',

            '_rels/.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>',

            'xl/workbook.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="Data Penerima" sheetId="1" r:id="rId1"/></sheets></workbook>',

            'xl/_rels/workbook.xml.rels' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/></Relationships>',

            'xl/worksheets/sheet1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>' . $sheetData . '</sheetData></worksheet>',
        ];

        $tempFile = tempnam(sys_get_temp_dir(), 'xlsx');
        $zip = new \ZipArchive();
        $zip->open($tempFile, \ZipArchive::OVERWRITE);
        foreach ($files as $name => $content) {
            $zip->addFromString($name, $content);
        }
        $zip->close();

        return response()->download($tempFile, $filename)->deleteFileAfterSend(true);
    }
    public function sendEmail(Request $request, Certificates $sertifikat)
{
    $this->authorizeCertificate($sertifikat);

    $request->validate([
        'detail_id' => 'required|integer',
        'subject'   => 'required|string|max:255',
        'file'      => 'required|file|mimes:pdf,png,jpg,jpeg|max:10240',
    ]);

    $detail = DetailsCertificate::findOrFail($request->detail_id);
    $email  = trim((string) $detail->Email);

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return response()->json([
            'success' => false,
            'skipped' => true,
            'message' => 'Email kosong atau tidak valid, dilewati.',
        ]);
    }

    $uploadedFile = $request->file('file');

    try {
        Mail::to($email)->send(new SertifikatMail(
            namaPenerima: $detail->NamaPenerima ?? 'Penerima',
            nomorSertifikat: $detail->NomorSertifikat ?? '-',
            judulSertifikat: $sertifikat->Judul ?? 'Sertifikat',
            mailSubject: $request->subject,
            filePath: $uploadedFile->getRealPath(),
            fileName: $uploadedFile->getClientOriginalName(),
            mimeType: $uploadedFile->getMimeType()
        ));

        return response()->json([
            'success' => true,
            'message' => 'Email berhasil dikirim ke ' . $email,
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => 'Gagal mengirim email: ' . $e->getMessage(),
        ], 500);
    }
}
}