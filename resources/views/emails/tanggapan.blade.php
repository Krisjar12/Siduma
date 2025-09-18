@component('mail::message')
# Halo {{ $tanggapan->laporan->nama }},

Laporan Anda dengan kode **{{ $tanggapan->laporan->kd_laporan }}** telah mendapat tanggapan dari admin.

@component('mail::panel')
<p>Halo {{ $tanggapan->laporan->nama }},</p>
<p>{{ $tanggapan->tanggapan }}</p>
@endcomponent


Status laporan saat ini: **{{ ucfirst($tanggapan->laporan->status) }}**

Terima kasih telah menggunakan layanan pengaduan kami.

Salam,
Admin SIDUMA
@endcomponent
