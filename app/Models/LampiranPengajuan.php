<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LampiranPengajuan extends Model
{
    use HasFactory;

    protected $table = 'lampiran_pengajuan';

    protected $fillable = [
        'pengajuan_surat_id',
        'nama_file',
        'file_path',
        'file_type',
        'file_size',
    ];

    public function pengajuanSurat(): BelongsTo
    {
        return $this->belongsTo(PengajuanSurat::class, 'pengajuan_surat_id');
    }
}
