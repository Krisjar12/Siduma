@extends('admin.layouts.app')

@section('title', 'Detail Kontributor')

@section('content')
<div class="container-fluid">
    <!-- Header with Back Button -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="display-5 text-primary mb-1">
                <i class="fas fa-user-graduate text-warning me-2"></i>Detail Kontributor
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.kontributor.index') }}">Top Kontributor</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Detail</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.kontributor.index', ['semester' => $semester, 'tahun' => $tahun]) }}" 
           class="btn btn-secondary">
            <i class="fas fa-arrow-left me-1"></i>Kembali
        </a>
    </div>

    @if($kontributor)
    <!-- Profile Card -->
    <div class="row mb-4">
        <div class="col-lg-4 mb-4">
            <div class="card h-100 border-0 shadow-lg">
                <div class="card-body text-center p-4">
                    <div class="position-relative mb-3">
                        <div class="rounded-circle bg-gradient-primary d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                            <i class="fas fa-user-graduate fa-3x text-white"></i>
                        </div>
                        <div class="position-absolute" style="top: -10px; right: -10px;">
                            @if($kontributor->badge == 'gold')
                            <span class="badge bg-warning text-dark p-2 shadow">
                                <i class="fas fa-trophy me-1"></i>GOLD
                            </span>
                            @elseif($kontributor->badge == 'silver')
                            <span class="badge bg-secondary text-white p-2 shadow">
                                <i class="fas fa-medal me-1"></i>SILVER
                            </span>
                            @elseif($kontributor->badge == 'bronze')
                            <span class="badge bg-dark text-white p-2 shadow">
                                <i class="fas fa-award me-1"></i>BRONZE
                            </span>
                            @else
                            <span class="badge bg-info text-white p-2 shadow">
                                <i class="fas fa-certificate me-1"></i>PARTICIPANT
                            </span>
                            @endif
                        </div>
                    </div>
                    <h4 class="fw-bold text-primary mb-1">{{ $kontributor->nim }}</h4>
                    @php
                        $namaArray = explode(', ', $kontributor->nama);
                        $namaUtama = $namaArray[0] ?? 'Nama tidak tersedia';
                    @endphp
                    <h6 class="text-muted mb-3">{{ $namaUtama }}</h6>
                    
                    <div class="row text-center mb-3">
                        <div class="col-4 border-end">
                            <h5 class="fw-bold text-success mb-0">{{ $kontributor->total_aduan }}</h5>
                            <small class="text-muted">Total Aduan</small>
                        </div>
                        <div class="col-4 border-end">
                            <h5 class="fw-bold text-warning mb-0">#{{ $kontributor->rank ?? 'N/A' }}</h5>
                            <small class="text-muted">Peringkat</small>
                        </div>
                        <div class="col-4">
                            <h5 class="fw-bold text-info mb-0">{{ ucfirst($semester) }}</h5>
                            <small class="text-muted">Periode</small>
                        </div>
                    </div>

                    @php
                        $emailArray = explode(', ', $kontributor->email);
                        $emailUtama = $emailArray[0] ?? null;
                    @endphp
                    @if($emailUtama)
                    <a href="mailto:{{ $emailUtama }}" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-envelope me-1"></i>Hubungi Kontributor
                    </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-8 mb-4">
            <div class="card h-100 border-0 shadow-lg">
                <div class="card-header bg-gradient-primary text-white">
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-info-circle me-2"></i>Informasi Detail
                    </h5>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-gray-700">
                                <i class="fas fa-id-card text-primary me-2"></i>NIM
                            </strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-primary">{{ $kontributor->nim }}</span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-gray-700">
                                <i class="fas fa-user text-primary me-2"></i>Nama (Varian)
                            </strong>
                        </div>
                        <div class="col-sm-8">
                            @php $namaArray = explode(', ', $kontributor->nama) @endphp
                            @if(count($namaArray) == 1)
                                <span class="fw-bold">{{ $namaArray[0] }}</span>
                            @else
                                @foreach($namaArray as $index => $nama)
                                    <span class="badge bg-secondary me-1 mb-1">{{ $nama }}</span>
                                @endforeach
                                <br><small class="text-muted mt-1">{{ count($namaArray) }} varian nama ditemukan</small>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-gray-700">
                                <i class="fas fa-envelope text-primary me-2"></i>Email (Varian)
                            </strong>
                        </div>
                        <div class="col-sm-8">
                            @php $emailArray = explode(', ', $kontributor->email) @endphp
                            @if($kontributor->email)
                                @if(count($emailArray) == 1)
                                    <a href="mailto:{{ $emailArray[0] }}" class="text-decoration-none">{{ $emailArray[0] }}</a>
                                @else
                                    @foreach($emailArray as $index => $email)
                                        <div class="mb-1">
                                            <i class="fas fa-envelope me-1 text-muted"></i>
                                            <a href="mailto:{{ $email }}" class="text-decoration-none">{{ $email }}</a>
                                        </div>
                                    @endforeach
                                    <small class="text-muted">{{ count($emailArray) }} email ditemukan</small>
                                @endif
                            @else
                                <span class="text-muted">Tidak tersedia</span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-gray-700">
                                <i class="fas fa-calendar text-primary me-2"></i>Periode
                            </strong>
                        </div>
                        <div class="col-sm-8">
                            <span class="badge bg-info">{{ ucfirst($semester) }} {{ $tahun }}/{{ $tahun + 1 }}</span>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-sm-4">
                            <strong class="text-gray-700">
                                <i class="fas fa-star text-primary me-2"></i>Top Klasifikasi
                            </strong>
                        </div>
                        <div class="col-sm-8">
                            @php
                                $pengaduan = $kontributor->total_pengaduan ?? 0;
                                $aspirasi = $kontributor->total_aspirasi ?? 0;
                            @endphp
                            @if($pengaduan > $aspirasi)
                            <span class="badge bg-danger p-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>Pengaduan ({{ $pengaduan }})
                            </span>
                            @elseif($aspirasi > $pengaduan)
                            <span class="badge bg-success p-2">
                                <i class="fas fa-lightbulb me-1"></i>Aspirasi ({{ $aspirasi }})
                            </span>
                            @else
                            <span class="badge bg-secondary p-2">
                                <i class="fas fa-balance-scale me-1"></i>Seimbang
                            </span>
                            @endif
                        </div>
                    </div>

                    <!-- Data Consistency Info -->
                    @php
                        $namaCount = count(explode(', ', $kontributor->nama));
                        $emailCount = count(explode(', ', $kontributor->email));
                    @endphp
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card border-start border-danger border-4 shadow-sm">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-danger text-uppercase mb-1">Total Pengaduan</div>
                            <div class="h4 fw-bold text-dark">{{ $kontributor->total_pengaduan ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-3">
            <div class="card border-start border-success border-4 shadow-sm">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col">
                            <div class="text-xs fw-bold text-success text-uppercase mb-1">Total Aspirasi</div>
                            <div class="h4 fw-bold text-dark">{{ $kontributor->total_aspirasi ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-lightbulb fa-2x text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Achievements Card -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-gradient-primary text-white">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-trophy me-2"></i>Pencapaian & Penghargaan
            </h5>
        </div>
        <div class="card-body p-4">
            <div class="row text-center">
                <div class="col-md-3 mb-3">
                    <div class="achievement-item p-3 rounded bg-light h-100">
                        <i class="fas fa-medal fa-3x text-warning mb-2"></i>
                        <h6 class="fw-bold">Peringkat {{ $kontributor->rank ?? 'N/A' }}</h6>
                        <small class="text-muted">Periode {{ ucfirst($semester) }} {{ $tahun }}/{{ $tahun + 1 }}</small>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="achievement-item p-3 rounded bg-light h-100">
                        <i class="fas fa-clipboard-list fa-3x text-primary mb-2"></i>
                        <h6 class="fw-bold">{{ $kontributor->total_aduan }} Aduan</h6>
                        <small class="text-muted">Total Kontribusi</small>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="achievement-item p-3 rounded bg-light h-100">
                        <i class="fas fa-star fa-3x text-success mb-2"></i>
                        <h6 class="fw-bold">Aktif</h6>
                        <small class="text-muted">Status Kontributor</small>
                    </div>
                </div>
                
                <div class="col-md-3 mb-3">
                    <div class="achievement-item p-3 rounded bg-light h-100">
                        <i class="fas fa-certificate fa-3x text-info mb-2"></i>
                        <h6 class="fw-bold">
                            @if($kontributor->badge == 'gold')
                                GOLD
                            @elseif($kontributor->badge == 'silver')
                                SILVER
                            @elseif($kontributor->badge == 'bronze')
                                BRONZE
                            @else
                                PARTICIPANT
                            @endif
                        </h6>
                        <small class="text-muted">Badge Level</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    @else
    <!-- No Data Found -->
    <div class="card border-0 shadow-lg">
        <div class="card-body text-center py-5">
            <i class="fas fa-user-times fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">Data Kontributor Tidak Ditemukan</h4>
            <p class="text-muted">Kontributor dengan NIM tersebut tidak ditemukan pada periode yang dipilih.</p>
            <a href="{{ route('admin.kontributor.index') }}" class="btn btn-primary">
                <i class="fas fa-arrow-left me-1"></i>Kembali ke Daftar Kontributor
            </a>
        </div>
    </div>
    @endif
</div>
@endsection

@push('styles')
<style>
.achievement-item {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #e3e6f0;
}

.achievement-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
}

.text-xs {
    font-size: 0.75rem;
}

.card {
    border-radius: 0.75rem !important;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.border-4 {
    border-width: 4px !important;
}

.breadcrumb-item + .breadcrumb-item::before {
    content: ">";
}
</style>
@endpush