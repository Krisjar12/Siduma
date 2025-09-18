<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BagianTerkait extends Model
{
    use HasFactory;

    protected $table = 'bagian_terkait';
    
    protected $fillable = [
        'nama_bagian',
        'pic',
        'jam_operasional',
        'no_telp',
        'email',
        'status',
        'lokasi'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi dengan Laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class, 'bagian_terkait', 'id');
    }

    // Scope untuk bagian yang aktif
    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}