<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailsCertificate extends Model
{
    use HasFactory;

    protected $table = 'details_certificate';

    public $timestamps = false;

    protected $fillable = [
        'id_Sertifikat',
        'NamaPenerima',
        'NomorSertifikat',
        'Elemen',
        'barcode',
        'img',
    ];

    protected $casts = [
        'Elemen' => 'array',
        'barcode' => 'array',
        'img' => 'array',
    ];

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificates::class, 'id_Sertifikat');
    }
}