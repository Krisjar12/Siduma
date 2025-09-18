<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;
    
    protected $table = 'laporan';
    
    protected $fillable = [
        'klasifikasi',
        'nama',
        'nim',
        'judul_laporan',
        'isi_laporan',
        'lokasi_kejadian',
        'email',
        'file_pendukung',
        'bagian_terkait',
        'status',
        'kd_laporan',
        'rating',
        'komentar',
        'is_anonim' // Tambahkan kolom is_anonim
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
    ];

    // Relationship dengan bagian terkait
    public function bagianTerkait()
    {
        return $this->belongsTo(BagianTerkait::class, 'bagian_terkait');
    }

    // Relationship dengan tanggapan
    public function tanggapan()
    {
        return $this->hasMany(Tanggapan::class);
    }

    // Generate kode laporan otomatis
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($laporan) {
            if (empty($laporan->kd_laporan)) {
                $laporan->kd_laporan = 'LP' . date('Ymd') . rand(1000, 9999);
            }
        });
    }

    // Accessor untuk nama (jika anonim)
    public function getNamaDisplayAttribute()
    {
        return $this->is_anonim ? 'Anonim-' . substr($this->kd_laporan, -4) : $this->nama;
    }
    
    // Accessor untuk NIM (jika anonim)
    public function getNimDisplayAttribute()
    {
        return $this->is_anonim ? 'ANONIM' : $this->nim;
    }
    // Di App\Models\Laporan.php - UPDATE METHOD INI
        public function getBagianTerkaitNamaAttribute()
        {
            // UPDATE KODE INI:
            // Jika bagian_terkait adalah ID (numeric)
            if (is_numeric($this->bagian_terkait)) {
                return $this->bagianTerkait->nama_bagian ?? 'Tidak ada';
            }
            
            // Jika bagian_terkait adalah nama langsung (string)
            return $this->bagian_terkait ?? 'Tidak ada';
        }
}