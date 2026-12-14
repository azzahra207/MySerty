<?php

namespace App\Http\Controllers;

use App\Models\Certificates;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class EksporController extends Controller
{
    public function exportData(Request $request, Certificates $sertifikat)
    {
        // --- Otorisasi ---
        $orgIds = Member::where('id_User', auth()->id())->pluck('id_Organisasi');
        if (!$orgIds->contains($sertifikat->id_Organisasi)) {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        // --- Ambil field dari template (PINDAHKAN KE SINI) ---
        $fields = is_array($sertifikat->Elemen) ? $sertifikat->Elemen : (json_decode($sertifikat->Elemen ?? '[]', true) ?: []);

        // --- Ambil data penerima ---
        $ids = $request->input('ids', []);
        $query = $sertifikat->details()->orderBy('id');
        if (!empty($ids)) {
            $query->whereIn('id', $ids);
        }
        $details = $query->get();

        // --- Format data baris ---
        $rows = $details->map(function ($d) use ($fields) {
            $elemen = is_array($d->Elemen) ? $d->Elemen : (json_decode($d->Elemen ?? '[]', true) ?: []);

            // 1. Isi gambar default jika kosong
            $imageFields = array_filter($fields, fn($f) => ($f['type'] ?? '') === 'image');
            foreach ($imageFields as $f) {
                $key = '@' . $f['id'];
                if (empty($elemen[$key]) && !empty($f['path'])) {
                    $elemen[$key] = $f['path'];
                }
            }

            // 2. Konversi semua path gambar ke Base64
            foreach ($elemen as $key => &$val) {
                if (str_starts_with($key, '@') && is_string($val) && str_starts_with($val, 'certificates/')) {
                    $path = Storage::disk('public')->path($val);
                    if (file_exists($path)) {
                        $mime = mime_content_type($path);
                        $base64 = base64_encode(file_get_contents($path));
                        $val = 'data:' . $mime . ';base64,' . $base64;
                    } else {
                        unset($elemen[$key]);
                    }
                }
            }
            unset($val); // putuskan referensi

            return [
                'id' => $d->id,
                'NamaPenerima' => $d->NamaPenerima,
                'NomorSertifikat' => $d->NomorSertifikat,
                'Email'           => $d->Email,
                'Elemen' => $elemen,
            ];
        });

        // --- Ambil dimensi ---
        [$w, $h] = $this->dimensions($sertifikat);

        // --- Background URL (TETAP PAKAI URL) ---
        $bgUrl = null;
        if ($sertifikat->Background && Storage::disk('public')->exists($sertifikat->Background)) {
            $bgUrl = asset('storage/' . $sertifikat->Background);
        }

        return response()->json([
            'success' => true,
            'rows' => $rows,
            'project' => [
                'name' => $sertifikat->Judul,
                'width' => $w,
                'height' => $h,
                'background' => $bgUrl,
                'fields' => $fields,
                'storage' => asset('storage') . '/',
            ],
        ]);
    }

    private function dimensions(Certificates $certificate): array
    {
        if ($certificate->Background && Storage::disk('public')->exists($certificate->Background)) {
            $info = @getimagesize(Storage::disk('public')->path($certificate->Background));
            if ($info && $info[0] > 0 && $info[1] > 0) {
                return [(int) $info[0], (int) $info[1]];
            }
        }

        [$w, $h] = match ($certificate->Ukuran) {
            'A4' => [1123, 794],
            'A5' => [794, 559],
            'Letter' => [1056, 816],
            default => [1123, 794],
        };
        if ($certificate->Orientasi === 'Portrait') {
            [$w, $h] = [$h, $w];
        }
        return [$w, $h];
    }
}