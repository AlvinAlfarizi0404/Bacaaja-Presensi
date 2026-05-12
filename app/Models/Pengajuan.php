<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengajuan extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'jenis_pengajuan',
        'tanggal_mulai',
        'tanggal_selesai',
        'keterangan',
        'bukti_file',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
