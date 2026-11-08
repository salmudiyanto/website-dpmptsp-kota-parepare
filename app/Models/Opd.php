<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Opd extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_dinas',
        'alamat_dinas',
        'nama_operator',
    ];

    public function permitTypes()
    {
        return $this->hasMany(PermitType::class, 'opd_id');
    }
}
