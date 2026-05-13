<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $table = 'pengajuan_surat';

    protected $fillable = [
        'nomor_pengajuan',
        'user_id',
        'jenis_surat_id',
        'keperluan',
        'data_pengajuan',
        'estimated_duration',
        'arrival_time',
        'validated_at',
        'processed_at',
        'finished_at',
        'validated_by',
        'processed_by',
        'finished_by',
        'status',
        'kategori_penolakan',
        'alasan_penolakan',
        'catatan_admin',
        'file_surat',
    ];

    protected $casts = [
        'data_pengajuan' => 'array',
        'arrival_time' => 'datetime',
        'validated_at' => 'datetime',
        'processed_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jenisSurat(): BelongsTo
    {
        return $this->belongsTo(JenisSurat::class, 'jenis_surat_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validated_by');
    }

    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function finisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finished_by');
    }

    public function lampiran(): HasMany
    {
        return $this->hasMany(LampiranPengajuan::class, 'pengajuan_surat_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusPengajuan::class, 'pengajuan_surat_id');
    }

    public function scopeRekomendasiSjf($query)
    {
        return $query->where('status', 'tervalidasi')
            ->orderBy('estimated_duration')
            ->orderBy('validated_at');
    }
}
