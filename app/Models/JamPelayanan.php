<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JamPelayanan extends Model
{
    use HasFactory;

    protected $table = 'jam_pelayanan';

    protected $fillable = [
        'urutan_hari',
        'nama_hari',
        'jam_buka',
        'jam_tutup',
        'status',
    ];

    public function isBuka(): bool
    {
        return $this->status === 'buka';
    }
}
