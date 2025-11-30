<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Habit extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'recurrence_days', // TAMBAH BARIS INI
        'current_streak',
        'last_completed_at',
    ];

    protected $casts = [
        'last_completed_at' => 'datetime',
        'recurrence_days' => 'array', // CAST SEBAGAI ARRAY
    ];

    // Hubungan (Relationship) dengan User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // undefined type 'App\Models\User'
    // Relasi baru: Riwayat penyelesaian harian
    public function completions()
    {
        return $this->hasMany(Completion::class);
    }
}
