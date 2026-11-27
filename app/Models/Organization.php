<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $table = 'organizations';

    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Logo',
        'Kode',
    ];

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class, 'id_Organisasi');
    }

    public function folders(): HasMany
    {
        return $this->hasMany(Folder::class, 'id_Organisasi');
    }

    public function members(): HasMany
    {
        return $this->hasMany(Member::class, 'id_Organisasi');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'member', 'id_Organisasi', 'id_User')
            ->withPivot('role');
    }
}