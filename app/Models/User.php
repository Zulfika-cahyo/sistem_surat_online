<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    protected $fillable = [
        'nik',
        'name',
        'email',
        'password',
        'alamat',
        'jenis_kelamin',
        'jabatan',
        'nip',
        'no_telp',
        'role',
        'status',
        'alasan_penolakan',
        'verified_by',
        'verified_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function pengajuanSurat(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'user_id');
    }

    public function pengajuanDivalidasi(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'validated_by');
    }

    public function pengajuanDiproses(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'processed_by');
    }

    public function pengajuanDiselesaikan(): HasMany
    {
        return $this->hasMany(PengajuanSurat::class, 'finished_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->role === 'user';
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
