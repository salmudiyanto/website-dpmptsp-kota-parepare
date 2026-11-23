<?php

namespace App\Models\Concerns;

use App\Models\User;

/**
 * Pencatat pembuat data (kolom user_id) dan aturan akses "milik sendiri" untuk role sekretariat.
 * Superadmin dan editor mengelola semua data; sekretariat hanya data yang ia buat.
 */
trait DimilikiPembuat
{
    public function pembuat()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Batasi daftar data sesuai role */
    public function scopeDapatDilihatOleh($query, $user)
    {
        if ($user && $user->role === 'sekretariat') {
            return $query->where($this->getTable() . '.user_id', $user->id);
        }

        return $query;
    }

    /** Aturan satu-satunya untuk "boleh mengubah/menghapus data ini?" (dipakai controller dan tampilan) */
    public function bolehDikelolaOleh($user)
    {
        if (!$user) {
            return false;
        }

        if ($user->role === 'sekretariat') {
            return $this->user_id !== null && (int) $this->user_id === (int) $user->id;
        }

        return in_array($user->role, ['superadmin', 'editor'], true);
    }
}
