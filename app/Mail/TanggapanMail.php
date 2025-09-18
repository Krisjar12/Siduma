<?php

namespace App\Mail;

use App\Models\Tanggapan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TanggapanMail extends Mailable
{
    use Queueable, SerializesModels;

    public $tanggapan;

    public function __construct(Tanggapan $tanggapan)
    {
        $this->tanggapan = $tanggapan->load('laporan');
    }

    public function build()
    {
        return $this->subject('Tanggapan Laporan Anda')
                    ->markdown('emails.tanggapan');
    }
}
