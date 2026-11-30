<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Certificates extends Model
{
    use HasFactory;

    protected $table = 'certificates';

    protected $fillable = [
        'id_Organisasi',
        'Judul',
        'Background',
        'Orientasi',
        'Ukuran',
        'Elemen',
        'is_Premium',
    ];

    protected $casts = [
        'is_Premium' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'Elemen' => 'array',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'id_Organisasi');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(Folder::class, 'id_Folder');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailsCertificate::class, 'id_Sertifikat');
    }
}