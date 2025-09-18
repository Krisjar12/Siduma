@extends('user.layouts.app')

@section('title', 'Detail Laporan')

@section('content')
<style>
    .laporan-header {
        background-color: #253B80;
        color: white;
        padding: 30px;
        border-radius: 15px;
        margin-bottom: 25px;
        text-align: center;
    }

    .laporan-box {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        padding: 25px;
        margin-bottom: 30px;
    }

    .badge-status {
        font-size: 14px;
        padding: 6px 12px;
    }

    .section-title {
        font-weight: bold;
        margin-bottom: 15px;
        font-size: 20px;
    }

    .tanggapan-box {
        background-color: #f5f5f5;
        padding: 15px 20px;
        border-left: 5px solid #253B80;
        border-radius: 8px;
        margin-bottom: 15px;
    }
</style>

<div class="laporan-header">
    <h2>Detail Laporan</h2>
    <p>Kode Laporan: <strong>{{ $laporan->kd_laporan }}</strong></p>
</div>

<div class="laporan-box">
    <h5 class="section-title">Informasi Laporan</h5>
    <p><strong>Klasifikasi:</strong> {{ ucfirst($laporan->klasifikasi) }}</p>
    <p><strong>Judul:</strong> {{ $laporan->judul_laporan }}</p>
    <p><strong>Isi Laporan:</strong> {{ $laporan->isi_laporan }}</p>
    <p><strong>Nama:</strong> {{ $laporan->nama }}</p>
    <p><strong>NIM:</strong> {{ $laporan->nim }}</p>
    <p><strong>Lokasi Kejadian:</strong> {{ $laporan->lokasi_kejadian }}</p>
    <p><strong>Email:</strong> {{ $laporan->email }}</p>
    <p><strong>Bagian Terkait:</strong> {{ $laporan->bagian_terkait }}</p>
    <p><strong>Status:</strong>
        <span class="badge badge-status bg-{{ 
            $laporan->status === 'selesai' ? 'success' : 
            ($laporan->status === 'proses' ? 'primary' : 
            ($laporan->status === 'rejected' ? 'danger' : 'warning')) 
        }}">
            {{ ucfirst($laporan->status) }}
        </span>
    </p>
    @if($laporan->file_pendukung)
        <p><strong>File Pendukung:</strong> 
            <a href="{{ asset('storage/' . $laporan->file_pendukung) }}" target="_blank">
                Lihat File
            </a>
        </p>
    @endif
</div>

<div class="laporan-box">
    <h5 class="section-title">Tanggapan Petugas</h5>

    @if($tanggapan->count() > 0)
        @foreach($tanggapan as $t)
            <div class="tanggapan-box">
                <p><strong>{{ $t->created_at->format('d M Y H:i') }}</strong></p>
                <p>{{ $t->isi_tanggapan }}</p>
            </div>
        @endforeach
    @else
        <p class="text-muted">Belum ada tanggapan dari petugas.</p>
    @endif
</div>

{{-- Tombol kembali --}}
<div class="text-start mt-3">
    <a href="{{ route('user.laporan.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Laporan
    </a>
</div>
@endsection
