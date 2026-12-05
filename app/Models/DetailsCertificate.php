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
        'Email',
        'NomorSertifikat',
        'Elemen',
    ];

    protected $casts = [
        'Elemen' => 'array',
    ];

    public function certificate(): BelongsTo
    {
        return $this->belongsTo(Certificates::class, 'id_Sertifikat');
    }
}