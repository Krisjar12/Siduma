@extends('admin.layouts.app')

@section('page-title', 'Top Kontributor')

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <h1 class="display-4 text-primary">
            <i class="fas fa-star text-warning me-2"></i>Top Kontributor
        </h1>
    </div>

    <!-- Filter Card -->
    <div class="card shadow-sm mb-4 rounded">
        <div class="card-header bg-gradient-primary text-white rounded-top">
            <h5 class="mb-0 fw-bold">
                <i class="fas fa-filter me-2"></i>Filter Data
            </h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.kontributor.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label for="semester" class="form-label fw-bold">
                        <i class="fas fa-calendar-alt me-1"></i>Semester
                    </label>
                    <select name="semester" id="semester" class="form-select form-select-sm">
                        <option value="ganjil" {{ $semester == 'ganjil' ? 'selected' : '' }}>Ganjil (Agustus - Desember)</option>
                        <option value="genap" {{ $semester == 'genap' ? 'selected' : '' }}>Genap (Januari - Juli)</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="tahun" class="form-label fw-bold">
                        <i class="fas fa-calendar me-1"></i>Tahun Akademik
                    </label>
                    <select name="tahun" id="tahun" class="form-select form-select-sm">
                        @for($i = date('Y'); $i >= 2020; $i--)
                            <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                {{ $i }}/{{ $i + 1 }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="show" class="form-label fw-bold">
                        <i class="fas fa-eye me-1"></i>Show Entries
                    </label>
                    <select name="show" id="show" class="form-select form-select-sm">
                        @php $shows = [10,25,50,100]; @endphp
                        @foreach($shows as $option)
                        <option value="{{ $option }}" {{ $show == $option ? 'selected' : '' }}>{{ $option }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="fas fa-search me-1"></i>Filter Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4 g-3">
        @foreach([
            ['title' => 'Total Kontributor', 'value' => $kontributor->where('is_anonim', 0)->count(), 'icon' => 'fas fa-users text-warning', 'color' => 'border-warning'],
            ['title' => 'Total Aduan', 'value' => $kontributor->where('is_anonim', 0)->sum('total_aduan'), 'icon' => 'fas fa-clipboard-list text-success', 'color' => 'border-success'],
            ['title' => 'Periode', 'value' => ucfirst($semester) . " ".$tahun."/".($tahun+1), 'icon' => 'fas fa-calendar text-info', 'color' => 'border-info'],
            ['title' => 'Showing', 'value' => "$show entries", 'icon' => 'fas fa-eye text-primary', 'color' => 'border-primary'],
        ] as $card)
        <div class="col-xl-3 col-md-6">
            <div class="card shadow-sm h-100 py-2 {{ $card['color'] }}">
                <div class="card-body d-flex align-items-center gap-3">
                    <i class="{{ $card['icon'] }} fa-2x"></i>
                    <div>
                        <div class="text-uppercase fw-bold text-muted small mb-1">{{ $card['title'] }}</div>
                        <div class="h5 fw-bold text-dark">{{ $card['value'] }}</div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Table Kontributor -->
    <!-- Table Kontributor -->
<div class="card shadow-sm rounded">
    <div class="card-header bg-gradient-primary text-white rounded-top">
        <h5 class="mb-0 fw-bold">
            <i class="fas fa-trophy me-2"></i>Peringkat Kontributor
        </h5>
    </div>
    <div class="card-body p-0">
        @php $nonAnonymousKontributor = $kontributor->where('is_anonim', 0) @endphp
        @if($nonAnonymousKontributor->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="kontributorTable">
                <thead class="table-dark">
                    <tr>
                        <th class="text-center" style="width: 80px;"><i class="fas fa-trophy me-1"></i>Peringkat</th>
                        <th class="text-center" style="width: 120px;"><i class="fas fa-id-card me-1"></i>NIM</th>
                        <th style="width: 200px;"><i class="fas fa-user me-1"></i>Nama (Varian)</th>
                        <th class="text-center" style="width: 100px;"><i class="fas fa-clipboard-list me-1"></i>Total Aduan</th>
                        <th class="text-center" style="width: 120px;"><i class="fas fa-medal me-1"></i>Badge</th>
                        <th class="text-center" style="width: 100px;"><i class="fas fa-info-circle me-1"></i>Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($nonAnonymousKontributor as $index => $item)
                    <tr class="@if($index==0) table-warning @elseif($index==1) table-secondary @elseif($index==2) bg-brown @endif">
                        <td class="text-center fw-bold">
                            @if($index==0)
                            <i class="fas fa-trophy text-warning"></i> 1
                            @elseif($index==1)
                            <i class="fas fa-medal text-dark"></i> 2
                            @elseif($index==2)
                            <i class="fas fa-award text-brown"></i> 3
                            @else
                            {{ $index + 1 }}
                            @endif
                        </td>
                        <td class="text-center">{{ $item->nim }}</td>
                        <td>
                            @php
                                $namaArray = explode(', ', $item->nama_lengkap);
                                $namaCount = count($namaArray);
                            @endphp
                            
                            @if($namaCount == 1)
                                <span class="fw-bold">{{ $namaArray[0] }}</span>
                            @else
                                <span class="fw-bold">{{ $namaArray[0] }}</span>
                                <br>
                                <small class="text-muted">
                                    <i class="fas fa-users me-1"></i>
                                    +{{ $namaCount - 1 }} varian nama lainnya
                                </small>
                            @endif
                        </td>
                        <td class="text-center fw-bold">
                            <span class="badge bg-primary">{{ $item->total_aduan }} aduan</span>
                        </td>
                        <td class="text-center fw-bold">
                            @if($item->badge=='gold')
                            <span class="badge bg-warning text-dark p-2"><i class="fas fa-trophy me-1"></i>GOLD</span>
                            @elseif($item->badge=='silver')
                            <span class="badge bg-secondary p-2"><i class="fas fa-medal me-1"></i>SILVER</span>
                            @elseif($item->badge=='bronze')
                            <span class="badge bg-dark p-2"><i class="fas fa-award me-1"></i>BRONZE</span>
                            @else
                            <span class="badge bg-info p-2"><i class="fas fa-certificate me-1"></i>PARTICIPANT</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <a href="{{ route('admin.kontributor.modal', ['nim' => $item->nim, 'semester' => $semester, 'tahun' => $tahun]) }}" 
                               class="btn btn-info btn-sm" 
                               title="Lihat Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="p-5 text-center text-muted">
            <i class="fas fa-users fa-3x mb-3"></i>
            <h5>Tidak ada data kontributor</h5>
            <p>Belum ada mahasiswa yang berkontribusi pada periode ini</p>
        </div>
        @endif
    </div>
</div>
</div>

@endsection

@push('styles')
<style>
.bg-brown {
    background-color: rgb(117, 60, 33) !important;
    color: white !important;
}

.text-brown {
    color: rgb(117, 60, 33) !important;
}

.table-hover tbody tr:hover {
    background-color: rgba(0, 123, 255, 0.1) !important;
}

.card {
    border-radius: 0.75rem !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
}

.btn:hover {
    transform: scale(1.05);
    transition: transform 0.3s ease;
}
</style>
@endpush