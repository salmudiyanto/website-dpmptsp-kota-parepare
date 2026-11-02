<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PermitRequirement extends Model
{
    use HasFactory;

    protected $fillable = [
        'permit_type_id',
        'nama_syarat',
        'is_wajib',
        'urutan',
    ];

    protected $casts = [
        'is_wajib' => 'boolean',
        'urutan' => 'integer',
    ];

    public function permitType()
    {
        return $this->belongsTo(PermitType::class, 'permit_type_id');
    }
}

