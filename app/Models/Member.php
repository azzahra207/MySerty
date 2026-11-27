<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    use HasFactory;

    protected $table = 'member';

    public $timestamps = false;

    protected $fillable = [
        'id_Organisasi',
        'id_User',
        'role',
    ];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'id_Organisasi');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_User');
    }
}