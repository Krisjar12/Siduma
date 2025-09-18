<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Laporan;
use App\Models\BagianTerkait;

class FixBagianTerkaitData extends Command
{
    protected $signature = 'fix:bagian-terkait';
    protected $description = 'Fix bagian_terkait data from name to ID';

    public function handle()
    {
        $laporanWithNama = Laporan::whereNotNull('bagian_terkait')
            ->where('bagian_terkait', 'not regexp', '^[0-9]+$')
            ->get();

        foreach($laporanWithNama as $laporan) {
            $bagian = BagianTerkait::where('nama_bagian', $laporan->bagian_terkait)->first();
            if($bagian) {
                $laporan->update(['bagian_terkait' => $bagian->id]);
                $this->info("Updated laporan {$laporan->id}: {$laporan->bagian_terkait} -> {$bagian->id}");
            }
        }
    }
}