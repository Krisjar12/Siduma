@extends('admin.layouts.app')

@section('page-title', 'Detail Pengaduan')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;
@endphp
<div class="container-fluid">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            </li>
            <li class="breadcrumb-item">
                <a href="{{ route('admin.pengaduan.index') }}">Pengaduan</a>
            </li>
            <li class="breadcrumb-item active">Detail Pengaduan</li>
        </ol>
    </nav>

    <div class="row">
        <!-- Laporan Pengaduan Mahasiswa -->
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-file-alt me-2"></i>
                        Laporan Pengaduan Mahasiswa
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Header Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="info-box">
                                <strong>Kode Laporan:</strong>
                                <span class="badge bg-secondary ms-2">{{ $laporan->kd_laporan }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box">
                                <strong>Tanggal:</strong>
                                <span class="ms-2">{{ $laporan->created_at->format('d F Y, H:i') }} WIB</span>
                            </div>
                        </div>
                    </div>

                    <!-- Klasifikasi -->
                    <div class="mb-3">
                        <strong>Klasifikasi:</strong>
                        @if($laporan->klasifikasi == 'aspirasi')
                            <span class="badge bg-info ms-2">
                                <i class="fas fa-lightbulb me-1"></i>Aspirasi
                            </span>
                        @else
                            <span class="badge bg-warning ms-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>Pengaduan
                            </span>
                        @endif
                    </div>

                    <!-- Identitas Pelapor -->
                    <div class="mb-3">
                        <strong>Identitas Pelapor:</strong>
                        <div class="ms-3 mt-2">
                            @if($laporan->nama === 'Anonim')
                                <div class="alert alert-info">
                                    <i class="fas fa-user-secret me-2"></i>
                                    <strong>Pelapor Anonim</strong>
                                    <br>
                                    <small>NIM: {{ $laporan->nim }}</small>
                                </div>
                            @else
                                <p class="mb-1"><strong>Nama:</strong> {{ $laporan->nama }}</p>
                                <p class="mb-1"><strong>NIM:</strong> {{ $laporan->nim }}</p>
                            @endif
                            <p class="mb-0"><strong>Email:</strong> {{ $laporan->email }}</p>
                        </div>
                    </div>

                    <!-- Judul Laporan -->
                    <div class="mb-3">
                        <strong>Judul Laporan:</strong>
                        <p class="mt-2 p-3 bg-light rounded">{{ $laporan->judul_laporan }}</p>
                    </div>

                    <!-- Isi Laporan -->
                    <div class="mb-3">
                        <strong>Isi Laporan:</strong>
                        <div class="mt-2 p-3 bg-light rounded" style="white-space: pre-wrap;">{{ $laporan->isi_laporan }}</div>
                    </div>

                    <!-- Lokasi Kejadian -->
                    <div class="mb-3">
                        <strong>Lokasi Kejadian:</strong>
                        <p class="mt-2 p-3 bg-light rounded">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            {{ $laporan->lokasi_kejadian }}
                        </p>
                    </div>

                    <!-- File Pendukung -->
                    <div class="mb-3">
                        <strong>File Pendukung:</strong>
                        @if($laporan->file_pendukung)
                            <div class="mt-2">
                                <a href="{{ Storage::url($laporan->file_pendukung) }}"
                                target="_blank"
                                class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-download me-2"></i>
                                    Download File
                                </a>
                            </div>
                        @else
                            <p class="text-muted mt-2">Tidak ada file pendukung</p>
                        @endif
                    </div>

                    <!-- Bagian Terkait - DIPERBAIKI: Gunakan logika yang sama dengan index -->
                    <div class="mb-4">
                        <strong>Bagian Terkait:</strong>
                        <div class="mt-2">
                        <span class="badge bg-primary me-2">
                            {{ $laporan->bagianTerkait->nama_bagian ?? $laporan->bagian_terkait ?? 'Tidak ada' }}
                            </span>
                            <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#contactModal">
                                <i class="fas fa-phone me-1"></i>Hubungi
                            </button>

                        </div>
                    </div>

                    <!-- Status Update -->
                    <div class="border-top pt-3">
                        <strong>Status Saat Ini:</strong>
                        <div class="mt-2 mb-3">
                            @switch($laporan->status)
                                @case('checking')
                                    <span class="badge bg-warning fs-6">
                                        <i class="fas fa-clock me-1"></i>Checking
                                    </span>
                                    @break
                                @case('process')
                                    <span class="badge bg-info fs-6">
                                        <i class="fas fa-cogs me-1"></i>Process
                                    </span>
                                    @break
                                @case('selesai')
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check-circle me-1"></i>Selesai
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-times-circle me-1"></i>Rejected
                                    </span>
                                    @break
                            @endswitch
                        </div>
                        <form action="{{ route('admin.pengaduan.updateStatus', $laporan->id) }}" method="POST" class="d-flex gap-2">
                            @csrf
                            @method('PUT')
                            <select name="status" class="form-select" style="max-width: 200px;" required>
                                <option value="checking" {{ $laporan->status == 'checking' ? 'selected' : '' }}>Checking</option>
                                <option value="process" {{ $laporan->status == 'process' ? 'selected' : '' }}>Process</option>
                                <option value="selesai" {{ $laporan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="rejected" {{ $laporan->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-sync-alt me-1"></i>Update Status
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tanggapan Petugas -->
        <div class="col-lg-4">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-comments me-2"></i>
                        Tanggapan Petugas
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Current Status Display -->
                    <div class="mb-3">
                        <strong>Status:</strong>
                        <div class="mt-1">
                            @switch($laporan->status)
                                @case('checking')
                                    <span class="badge bg-warning">
                                        <i class="fas fa-clock me-1"></i>Checking
                                    </span>
                                    @break
                                @case('process')
                                    <span class="badge bg-info">
                                        <i class="fas fa-cogs me-1"></i>Process
                                    </span>
                                    @break
                                @case('selesai')
                                    <span class="badge bg-success">
                                        <i class="fas fa-check-circle me-1"></i>Selesai
                                    </span>
                                    @break
                                @case('rejected')
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times-circle me-1"></i>Rejected
                                    </span>
                                    @break
                            @endswitch
                        </div>
                    </div>

                    <!-- Previous Responses -->
                    <div class="mb-3">
                        <strong>Riwayat Tanggapan:</strong>
                        <div class="mt-2" style="max-height: 300px; overflow-y: auto;">
                            @forelse($laporan->tanggapan as $tanggapan)
                                <div class="card mb-2">
                                    <div class="card-body p-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <small class="text-muted">
                                                <i class="fas fa-user-tie me-1"></i>
                                                {{ $tanggapan->admin->name ?? 'Admin' }}
                                            </small>
                                            <small class="text-muted">
                                                {{ $tanggapan->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                        <p class="mb-0 small">{{ $tanggapan->tanggapan }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-comments fa-2x mb-2"></i>
                                    <p class="mb-0">Belum ada tanggapan</p>
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- Add Response Form -->
                    <form action="{{ route('admin.pengaduan.storeTanggapan', $laporan->id) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="tanggapan" class="form-label"><strong>Tanggapan Baru:</strong></label>
                            <textarea name="tanggapan" id="tanggapan" class="form-control" rows="4"
                                      placeholder="Masukkan tanggapan untuk laporan ini..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="fas fa-paper-plane me-2"></i>
                            Kirim Tanggapan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Contact - DIPERBAIKI: Hanya tampil jika ada relasi bagianTerkait -->
@if($laporan->bagianTerkait)
<div class="modal fade" id="contactModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="fas fa-phone me-2"></i>
                    Informasi Kontak
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-12">
                        <h6><strong>{{ $laporan->bagianTerkait->nama_bagian }}</strong></h6>
                        <hr>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-4"><strong>PIC:</strong></div>
                    <div class="col-sm-8">{{ $laporan->bagianTerkait->pic ?? 'Tidak tersedia' }}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Telepon:</strong></div>
                    <div class="col-sm-8">
                        @if($laporan->bagianTerkait->no_telp)
                            <a href="tel:{{ $laporan->bagianTerkait->no_telp }}" class="text-decoration-none">
                                <i class="fas fa-phone me-1"></i>{{ $laporan->bagianTerkait->no_telp }}
                            </a>
                        @else
                            Tidak tersedia
                        @endif
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Email:</strong></div>
                    <div class="col-sm-8">
                        @if($laporan->bagianTerkait->email)
                            <a href="mailto:{{ $laporan->bagianTerkait->email }}" class="text-decoration-none">
                                <i class="fas fa-envelope me-1"></i>{{ $laporan->bagianTerkait->email }}
                            </a>
                        @else
                            Tidak tersedia
                        @endif
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Lokasi:</strong></div>
                    <div class="col-sm-8">{{ $laporan->bagianTerkait->lokasi ?? 'Tidak tersedia' }}</div>
                </div>
                <div class="row mt-2">
                    <div class="col-sm-4"><strong>Jam Operasional:</strong></div>
                    <div class="col-sm-8">{{ $laporan->bagianTerkait->jam_operasional ?? 'Tidak tersedia' }}</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
$(document).ready(function() {
    // Auto resize textarea
    $('textarea').on('input', function() {
        this.style.height = 'auto';
        this.style.height = (this.scrollHeight) + 'px';
    });

    // Success message auto hide
    @if(session('success'))
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    @endif

    // Confirm status update
    $('form[action*="updateStatus"]').on('submit', function(e) {
        var status = $(this).find('select[name="status"]').val();
        var statusText = $(this).find('select[name="status"] option:selected').text();

        if (!confirm('Apakah Anda yakin ingin mengubah status menjadi "' + statusText + '"?')) {
            e.preventDefault();
        }
    });

    // Confirm response submit
    $('form[action*="storeTanggapan"]').on('submit', function(e) {
        var tanggapan = $(this).find('textarea[name="tanggapan"]').val().trim();

        if (tanggapan === '') {
            e.preventDefault();
            alert('Tanggapan tidak boleh kosong!');
            return;
        }

        if (!confirm('Apakah Anda yakin ingin mengirim tanggapan ini?')) {
            e.preventDefault();
        }
    });

    // Debug information - remove in production
    console.log('Laporan ID:', '{{ $laporan->id }}');
    console.log('Bagian Terkait Field:', '{{ $laporan->bagian_terkait }}');
    console.log('Bagian Terkait Relasi:', '{{ $laporan->bagianTerkait ? $laporan->bagianTerkait->nama_bagian : "NULL" }}');
});
</script>
@endpush

@push('styles')
<style>
.info-box {
    padding: 0.5rem 0;
    border-bottom: 1px solid #e9ecef;
}

.card {
    border: none;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
    border-bottom: none;
}

.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.8em;
    border-radius: 50px;
}

.btn {
    border-radius: 0.375rem;
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.15);
}

.form-control, .form-select {
    border-radius: 0.375rem;
    border: 1px solid #ced4da;
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

.breadcrumb {
    background: transparent;
    padding: 0;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
    color: #6c757d;
}

.breadcrumb-item a {
    color: #007bff;
    text-decoration: none;
}

.breadcrumb-item a:hover {
    text-decoration: underline;
}

.alert {
    border: none;
    border-radius: 8px;
    border-left: 4px solid;
}

.alert-info {
    border-left-color: #17a2b8;
}

.bg-light {
    background-color: #f8f9fa !important;
    border: 1px solid #e9ecef;
}

.modal-content {
    border: none;
    border-radius: 10px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.modal-header {
    border-bottom: 1px solid #e9ecef;
    border-radius: 10px 10px 0 0 !important;
}

.modal-footer {
    border-top: 1px solid #e9ecef;
    border-radius: 0 0 10px 10px !important;
}

/* Scrollbar styling */
::-webkit-scrollbar {
    width: 8px;
}

::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 4px;
}

::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Animation for success messages */
@keyframes slideInDown {
    from {
        transform: translateY(-30px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

.alert {
    animation: slideInDown 0.5s ease-out;
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }

    .btn {
        font-size: 0.875rem;
    }

    .d-flex.gap-2 {
        flex-direction: column;
    }

    .d-flexgap-2 .form-select {
        max-width: 100% !important;
        margin-bottom: 0.5rem;
    }
}

/* File download button styling */
.btn-outline-primary {
    border: 2px solid #007bff;
    color: #007bff;
    font-weight: 500;
}

.btn-outline-primary:hover {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}

/* Status badge animations */
.badge {
    animation: fadeIn 0.5s ease-in;
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

/* Textarea auto-resize */
textarea {
    resize: vertical;
    min-height: 100px;
}

/* Loading states */
.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

/* Card response history */
.card-body p {
    line-height: 1.6;
    word-wrap: break-word;
}

/* Custom badge colors */
.bg-secondary {
    background-color: #6c757d !important;
}

.bg-info {
    background-color: #17a2b8 !important;
}

.bg-warning {
    background-color: #ffc107 !important;
    color: #212529 !important;
}

.bg-success {
    background-color: #28a745 !important;
}

.bg-danger {
    background-color: #dc3545 !important;
}

.bg-primary {
    background-color: #007bff !important;
}
</style>
@endpush
@endsection
