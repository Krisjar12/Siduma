@extends('admin.layouts.app')

@section('title', 'Pengaduan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="card-title mb-0">
                        <i class="fas fa-comments me-2"></i>
                        Daftar Pengaduan
                    </h4>
                </div>
                <div class="card-body">
                    <!-- Search Section -->
                    <form id="filterForm" method="GET" action="{{ route('admin.pengaduan.index') }}">
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label class="form-label">Pencarian</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" name="search" id="searchInput" 
                                           placeholder="Cari berdasarkan kode laporan, judul, atau isi laporan..." value="{{ request('search') }}">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary me-2">
                                    <i class="fas fa-search me-1"></i>Cari
                                </button>
                                <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-undo me-1"></i>Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Statistics Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5>{{ $laporan->where('status', 'checking')->count() }}</h5>
                                            <p class="mb-0">Checking</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-clock fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5>{{ $laporan->where('status', 'process')->count() }}</h5>
                                            <p class="mb-0">Process</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-cogs fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5>{{ $laporan->where('status', 'selesai')->count() }}</h5>
                                            <p class="mb-0">Selesai</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-check-circle fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <h5>{{ $laporan->where('status', 'rejected')->count() }}</h5>
                                            <p class="mb-0">Rejected</p>
                                        </div>
                                        <div class="align-self-center">
                                            <i class="fas fa-times-circle fa-2x"></i>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Search Info -->
                    @if(request('search'))
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Menampilkan {{ $laporan->count() }} laporan dari pencarian.
                            <span class="badge bg-primary ms-1">Pencarian: "{{ request('search') }}"</span>
                        </div>
                    @endif

                    <!-- Debug Info (hapus setelah masalah teratasi) -->
                    

                    <!-- Table -->
                    <div class="table-responsive">
                        <table class="table table-hover" id="pengaduanTable">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="10%">Tanggal</th>
                                    <th width="12%">Kode Laporan</th>
                                    <th width="15%">Klasifikasi</th>
                                    <th width="25%">Judul Laporan</th>
                                    <th width="15%">Bagian Terkait</th>
                                    <th width="10%">Status</th>
                                    <th width="8%">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporan as $index => $item)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $item->kd_laporan }}</span>
                                    </td>
                                    <td>
                                        @if($item->klasifikasi == 'aspirasi')
                                            <span class="badge bg-info">
                                                <i class="fas fa-lightbulb me-1"></i>Aspirasi
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-exclamation-triangle me-1"></i>Pengaduan
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $item->judul_laporan }}">
                                            {{ $item->judul_laporan }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($item->bagianTerkait)
                                            <span class="badge bg-primary">{{ $item->bagianTerkait->nama_bagian }}</span>
                                        @elseif($item->bagian_terkait)
                                            <span class="badge bg-primary">{{ $item->bagian_terkait }}</span>
                                        @else
                                            <span class="badge bg-secondary">Tidak ada</span>
                                        @endif
                                    </td>
                                    <td>
                                        @switch($item->status)
                                        @case('checking')
                                            <span class="badge bg-warning">Checking</span>
                                            @break
                                        @case('process')
                                            <span class="badge bg-info">Process</span>
                                            @break
                                        @case('selesai')
                                            <span class="badge bg-success">Selesai</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Rejected</span>
                                            @break
                                        @endswitch
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.pengaduan.show', $item->id) }}" 
                                           class="btn btn-sm btn-outline-primary" 
                                           title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center">
                                        <div class="py-4">
                                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">
                                                @if(request('search'))
                                                    Tidak ada pengaduan yang sesuai dengan pencarian
                                                @else
                                                    Belum ada pengaduan
                                                @endif
                                            </p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Search on Enter key
    $('#searchInput').on('keypress', function(e) {
        if (e.which == 13) { // Enter key
            $('#filterForm').submit();
        }
    });

    // Tooltip initialization
    $('[title]').tooltip();

    // Show loading when form is submitted
    $('#filterForm').on('submit', function() {
        $('button[type="submit"]').html('<i class="fas fa-spinner fa-spin me-1"></i>Loading...');
    });

    // Focus on search input when page loads
    $('#searchInput').focus();
});
</script>
@endpush

@push('styles')
<style>
.card {
    border: none;
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

.table thead th {
    border: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
}

.table tbody td {
    border-top: 1px solid #e9ecef;
    vertical-align: middle;
}

.table tbody tr:hover {
    background-color: #f8f9fa;
}

.badge {
    font-size: 0.75rem;
    padding: 0.4em 0.8em;
    border-radius: 50px;
}

.btn-outline-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,123,255,.25);
}

.form-select, .form-control {
    border-radius: 0.375rem;
    border: 1px solid #ced4da;
}

.form-select:focus, .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

.form-label {
    font-weight: 600;
    color: #495057;
    margin-bottom: 0.5rem;
}

.alert-info {
    background-color: #d1ecf1;
    border-color: #bee5eb;
    color: #0c5460;
}

.input-group .btn {
    border-left: 0;
}

.input-group .form-control {
    border-right: 0;
}

.input-group .form-control:focus {
    box-shadow: none;
    border-color: #ced4da;
}

.input-group .btn:focus {
    box-shadow: 0 0 0 0.2rem rgba(0,123,255,.25);
}

/* Enhanced search input */
.input-group .form-control {
    font-size: 1rem;
    padding: 0.75rem 1rem;
    border-radius: 0.375rem 0 0 0.375rem;
}

.input-group .btn {
    padding: 0.75rem 1.25rem;
    border-radius: 0 0.375rem 0.375rem 0;
}

#searchInput::placeholder {
    color: #6c757d;
    font-style: italic;
}
</style>
@endpush
@endsection