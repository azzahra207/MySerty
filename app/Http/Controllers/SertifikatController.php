<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Member;
use App\Models\Organization;
use App\Models\Certificates;
use App\Models\DetailsCertificate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class SertifikatController extends Controller
{ 
    private const SIZES = [
        'A4'     => [1123, 794],
        'A5'     => [794, 559],
        'Letter' => [1056, 816],
    ];
    public function index(Request $request){
        $orgIds = $this->orgIds();
        $certificates = Certificates::with('organization')->whereIn('id_Organisasi', $orgIds)->when($request->filled('id_Organisasi'), fn ($q) => $q->where('id_Organisasi', $request->id_Organisasi))->latest('updated_at')->get();
        $organizations = Organization::whereIn('id', $orgIds)->get();

        return view('sertifikat.template', compact('certificates', 'organizations'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'Judul'         => 'required|string|max:255',
            'id_Organisasi' => 'required|integer|exists:organizations,id',
            'Orientasi'     => 'required|in:Landscape,Portrait',
            'Ukuran'        => 'required|in:A4,A5,Letter',
            'Background'    => 'nullable|image|mimes:png,jpg,jpeg,webp|max:5120',

            'Elemen'                 => 'nullable|array',
            'Elemen.*.label'         => 'required|string|max:100',
            'Elemen.*.tipe'          => 'required|in:text,image,qrcode,date',
        ]);

        abort_unless($this->orgIds()->contains((int) $data['id_Organisasi']), 403);

        [$w, $h] = self::SIZES[$data['Ukuran']];
        if ($data['Orientasi'] === 'Portrait') {
            [$w, $h] = [$h, $w];
        }

        $path = null;
        if ($request->hasFile('Background')) {
            $file = $request->file('Background');
            $info = @getimagesize($file->getRealPath());
            if ($info) {
                [$w, $h] = [$info[0], $info[1]];
            }
            $path = $file->store('certificates', 'public');
        }

        $certificate = Certificates::create([
            'id_Organisasi' => $data['id_Organisasi'],
            'Judul'         => $data['Judul'],
            'Background'    => $path,
            'Orientasi'     => $data['Orientasi'],
            'Ukuran'        => $data['Ukuran'],
            'Elemen' => $this->buildElemen($data['Elemen'] ?? null),
            'is_Premium'    => 0,
            // 'is_Premium'    => $request->boolean('is_Premium'),
        ]);

        return redirect()->route('sertifikat.edit', $certificate)
            ->with('success', 'Template dibuat. Silakan atur elemen sertifikat.');
    }
    private function defaultField(string $type, int $i): array
{
    $base = [
        'id'     => 'f_' . \Illuminate\Support\Str::random(8),
        'type'   => $type,
        'x'      => 40,
        'y'      => 40 + ($i * 60),
        'opacity'=> 100,
    ];

    return match ($type) {
        'text' => $base + [
            'text'  => 'Teks baru',
            'font'  => 'Poppins',
            'size'  => 24,
            'color' => '#111111',
            'align' => 'left',
            'bold'  => false,
            'italic'=> false,
            'max'   => 0,
            'w'     => 300,
            'h'     => 40,
        ],
        'image' => $base + [
            'src'  => null,       // nanti diisi di editor
            'w'    => 120,
            'h'    => 120,
        ],
        'qrcode' => $base + [
            'qrText'  => 'https://contoh.com/verifikasi?nama=@{Nama}',
            'qrSize'  => 120,
            'qrColor' => '#000000',
            'qrBg'    => true,
            'w'       => 120,
            'h'       => 120,
        ],
        default => $base,
    };
}
       private function buildElemen(?array $raw): array
{
    return collect($raw ?? [])
        ->filter(fn ($e) => !empty($e['label']))
        ->values()
        ->map(function ($e, $i) {
            $type = match ($e['tipe']) {
                'image'  => 'image',
                'qrcode' => 'qrcode',
                'date'   => 'text',
                default  => 'text',
            };
            $field = $this->defaultField($type, $i);
            if ($type === 'text') {
                $field['text'] = $e['label'];
            }
            return $field;
        })
        ->all();
}
    public function edit(Certificates $certificate)
{
    $this->authorizeCertificate($certificate);

    $rows = $certificate->details()->orderBy('id')->get()->map(function (DetailCertificate $d) {
        return (is_array($d->Elemen) && $d->Elemen) ? $d->Elemen : ['Nama' => $d->NamaPenerima];
    })->values();

    // Hitung dimensi kanvas: prioritas file background, fallback SIZES + Orientasi
    [$w, $h] = $this->dimensions($certificate);

    $project = [
        'name'   => $certificate->Judul,
        'width'  => $w,
        'height' => $h,
        'image'  => $certificate->Background ? Storage::disk('public')->url($certificate->Background) : null,
        'fields' => $certificate->Elemen ?: [],
        'data'   => $rows,
    ];

    return view('sertifikat.edit', [
        'project'    => $project,
        'saveUrl'    => route('sertifikat.update', $certificate),
        'historyUrl' => null,
    ]);
}

private function dimensions(Certificates $certificate): array
{
    // 1) dari file background (kalau ada)
    if ($certificate->Background && Storage::disk('public')->exists($certificate->Background)) {
        $info = @getimagesize(Storage::disk('public')->path($certificate->Background));
        if ($info && $info[0] > 0 && $info[1] > 0) {
            return [(int) $info[0], (int) $info[1]];
        }
    }

    // 2) fallback SIZES + Orientasi
    [$w, $h] = self::SIZES[$certificate->Ukuran] ?? self::SIZES['A4'];
    if ($certificate->Orientasi === 'Portrait') {
        [$w, $h] = [$h, $w];
    }
    return [$w, $h];
}
    // PUT /sertifikat/template/{certificate}  (dipanggil editor lewat fetch, balasan JSON)
    public function update(Request $request, Certificate $certificate)
    {
        $this->authorizeCertificate($certificate);

        $v = $request->validate([
            'name'   => 'required|string|max:255',
            'width'  => 'required|integer|min:100|max:10000',
            'height' => 'required|integer|min:100|max:10000',
            'image'  => 'nullable|string',
            'fields' => 'present|array',
            'data'   => 'nullable|array',
            'data.*' => 'array',
        ]);

        // --- Background: kalau berupa data URL (baru diganti di editor) simpan ke storage ---
        $path = $certificate->Background;
        $img  = $v['image'] ?? null;

        if ($img && str_starts_with($img, 'data:image/')) {
            if (! preg_match('#^data:image/(png|jpeg|webp);base64,(.+)$#s', $img, $m)) {
                return response()->json(['message' => 'Background harus PNG, JPG, atau WEBP.'], 422);
            }
            $binary = base64_decode($m[2], true);
            if ($binary === false || strlen($binary) > 5 * 1024 * 1024) {
                return response()->json(['message' => 'Gambar background rusak atau lebih dari 5 MB.'], 422);
            }
            $new = 'certificates/' . Str::uuid() . '.' . ($m[1] === 'jpeg' ? 'jpg' : $m[1]);
            Storage::disk('public')->put($new, $binary);
            if ($path) {
                Storage::disk('public')->delete($path);
            }
            $path = $new;
        }

        DB::transaction(function () use ($certificate, $v, $path) {
            $certificate->update([
                'Judul'      => $v['name'],
                'Lebar'      => $v['width'],
                'Tinggi'     => $v['height'],
                'Background' => $path,
                'Elemen'     => $v['fields'],
            ]);

            // Data penerima hanya disentuh kalau dikirim oleh editor
            if (array_key_exists('data', $v) && $v['data'] !== null) {
                $this->syncRecipients($certificate, $v['data']);
            }
        });

        return response()->json([
            'ok'       => true,
            'saved_at' => now()->toIso8601String(),
            'image'    => $path ? Storage::disk('public')->url($path) : null,
        ]);
    }

    // DELETE /sertifikat/template/{certificate}
    public function destroy(Certificate $certificate)
    {
        $this->authorizeCertificate($certificate);

        DB::transaction(function () use ($certificate) {
            $certificate->details()->delete();
            if ($certificate->Background) {
                Storage::disk('public')->delete($certificate->Background);
            }
            $certificate->delete();
        });

        return redirect()->route('sertifikat.index')->with('success', 'Template dihapus.');
    }

    private function orgIds(): Collection
    {
        return Member::where('id_User', auth()->id())->pluck('id_Organisasi');
    }

    private function authorizeCertificate(Certificates $certificate): void
    {
        abort_unless($this->orgIds()->contains($certificate->id_Organisasi), 403);
    }

    /**
     * Ganti seluruh penerima template dengan baris dari editor.
     * Tiap baris -> 1 record details_certificate:
     *   NamaPenerima    = kolom "Nama" (atau kolom pertama)
     *   NomorSertifikat = kolom "No"/"Nomor" (atau otomatis 001/KODE/TAHUN)
     *   Elemen          = JSON seluruh kolom baris tersebut
     */
    private function syncRecipients(Certificate $certificate, array $rows): void
    {
        $kode = optional($certificate->organization)->Kode ?: 'CERT';
        $year = now()->year;

        $certificate->details()->delete();

        $insert = [];
        $n = 0;
        foreach ($rows as $row) {
            $nama = $this->pick($row, ['nama', 'namapenerima', 'name'])
                ?? $this->firstValue($row);
            if ($nama === '') {
                continue; // lewati baris kosong
            }
            $n++;
            $insert[] = [
                'id_Sertifikat'   => $certificate->id,
                'NamaPenerima'    => $nama,
                'NomorSertifikat' => $this->pick($row, ['no', 'nomor', 'nomorsertifikat'])
                                     ?? sprintf('%03d/%s/%d', $n, $kode, $year),
                'Elemen'          => json_encode($row, JSON_UNESCAPED_UNICODE),
            ];
        }

        foreach (array_chunk($insert, 500) as $chunk) {
            DetailCertificate::insert($chunk);
        }
    }

    private function pick(array $row, array $keys): ?string
    {
        foreach ($row as $k => $val) {
            $norm = Str::of((string) $k)->lower()->replace([' ', '_', '-'], '')->toString();
            if (in_array($norm, $keys, true) && is_scalar($val) && trim((string) $val) !== '') {
                return trim((string) $val);
            }
        }
        return null;
    }

    private function firstValue(array $row): string
    {
        foreach ($row as $val) {
            if (is_scalar($val) && trim((string) $val) !== '') {
                return trim((string) $val);
            }
        }
        return '';
    }
}