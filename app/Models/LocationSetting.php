<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_lokasi',
        'latitude',
        'longitude',
        'radius_meter',
        'is_active',
        'jam_masuk_batas',
        'toleransi_menit',
        'jam_keluar_batas',
    ];

    protected $casts = [
        'latitude'       => 'float',
        'longitude'      => 'float',
        'radius_meter'   => 'integer',
        'is_active'      => 'boolean',
        'toleransi_menit'=> 'integer',
    ];

    /**
     * Get the currently active location setting.
     */
    public static function getActive(): ?self
    {
        return self::where('is_active', true)->latest()->first();
    }
}
