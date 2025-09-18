<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tanggapan extends Model
{
    protected $table = 'tanggapan';
    protected $fillable = ['laporan_id', 'admin_id', 'tanggapan'];


    public function laporan()
    {
        return $this->belongsTo(Laporan::class, 'laporan_id');
    }
    public function admin()
    {
       return $this->belongsTo(Admin::class, 'admin_id');
    }
}
