@extends('admin.layouts.app')

@section('page-title', 'Laporan')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-bar text-primary"></i> Laporan Statistik
        </h1>
    </div>

    <!-- Alert Messages -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        <!-- Filter Card -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-left-primary h-100">
                <div class="card-header py-3 bg-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-filter me-2"></i>Filter Laporan
                    </h6>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('admin.laporan.index') }}" id="filterForm">
                        <div class="mb-3">
                            <label for="tanggal_awal" class="form-label">
                                <i class="fas fa-calendar-alt text-primary me-1"></i>Tanggal Awal
                            </label>
                            <input type="date" class="form-control" id="tanggal_awal" name="tanggal_awal" 
                                   value="{{ $tanggalAwal }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_akhir" class="form-label">
                                <i class="fas fa-calendar-alt text-primary me-1"></i>Tanggal Akhir
                            </label>
                            <input type="date" class="form-control" id="tanggal_akhir" name="tanggal_akhir" 
                                   value="{{ $tanggalAkhir }}" required>
                        </div>
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-2"></i>Cari Data
                            </button>
                            @if($tanggalAwal && $tanggalAkhir)
                                <a href="{{ route('admin.laporan.cetak', ['tanggal_awal' => $tanggalAwal, 'tanggal_akhir' => $tanggalAkhir]) }}" 
                                   class="btn btn-success" target="_blank">
                                    <i class="fas fa-print me-2"></i>Cetak Laporan
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Data Results -->
        <div class="col-lg-8 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-gradient-primary">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-list me-2"></i>Data Laporan
                        @if($tanggalAwal && $tanggalAkhir)
                            <small class="ms-2">({{ date('d/m/Y', strtotime($tanggalAwal)) }} - {{ date('d/m/Y', strtotime($tanggalAkhir)) }})</small>
                        @endif
                    </h6>
                </div>
                <div class="card-body">
                    @if($laporan->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="dataTable">
                                <thead class="table-primary">
                                    <tr>
                                        <th class="text-center" width="5%">No</th>
                                        <th width="15%">Tanggal</th>
                                        <th width="20%">Kode Laporan</th>
                                        <th width="35%">Judul</th>
                                        <th width="25%">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($laporan as $index => $item)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar me-1"></i>
                                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info text-dark">
                                                    {{ $item->kd_laporan }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($item->klasifikasi == 'pengaduan')
                                                        <i class="fas fa-exclamation-circle text-danger me-2"></i>
                                                    @else
                                                        <i class="fas fa-lightbulb text-warning me-2"></i>
                                                    @endif
                                                    <div>
                                                        <strong>{{ Str::limit($item->judul_laporan, 40) }}</strong>
                                                        <br>
                                                        <small class="text-muted">
                                                            {{ $item->bagianTerkait->nama_bagian ?? 'N/A' }}
                                                        </small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusConfig = [
                                                        'checking' => ['class' => 'warning', 'icon' => 'clock', 'text' => 'Checking'],
                                                        'process' => ['class' => 'info', 'icon' => 'cog', 'text' => 'Process'],
                                                        'selesai' => ['class' => 'success', 'icon' => 'check-circle', 'text' => 'Selesai'],
                                                        'rejected' => ['class' => 'danger', 'icon' => 'times-circle', 'text' => 'Rejected']
                                                    ];
                                                    $config = $statusConfig[$item->status] ?? ['class' => 'secondary', 'icon' => 'question', 'text' => $item->status];
                                                @endphp
                                                <span class="badge bg-{{ $config['class'] }} text-white">
                                                    <i class="fas fa-{{ $config['icon'] }} me-1"></i>
                                                    {{ $config['text'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-search fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak Ada Data</h5>
                            <p class="text-muted">
                                @if($tanggalAwal && $tanggalAkhir)
                                    Tidak ada laporan pada rentang tanggal yang dipilih.
                                @else
                                    Pilih rentang tanggal untuk melihat data laporan.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards - Ubah kondisi pengecekan -->
    @if($stats !== null)
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">
                <i class="fas fa-chart-pie text-primary me-2"></i>Statistik Laporan
            </h4>
        </div>
        
        <!-- Overview Cards -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Laporan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_laporan'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                Pengaduan
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_pengaduan'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Aspirasi
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_aspirasi'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-lightbulb fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Selesai
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['status_completed'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif


@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // Initialize DataTable
    if ($('#dataTable').length) {
        $('#dataTable').DataTable({
            "pageLength": 10,
            "ordering": true,
            "searching": true,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    }

    @if($stats !== null)
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['Checking', 'Process', 'Completed', 'Rejected'],
                datasets: [{
                    data: [
                        {{ $stats['status_checking'] ?? 0 }},
                        {{ $stats['status_process'] ?? 0 }},
                        {{ $stats['status_completed'] ?? 0 }},
                        {{ $stats['status_rejected'] ?? 0 }}
                    ],
                    backgroundColor: [
                        '#ffc107',
                        '#17a2b8',
                        '#28a745',
                        '#dc3545'
                    ],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Monthly Trend Chart
    const trendCtx = document.getElementById('trendChart');
    if (trendCtx && {!! json_encode(isset($stats['monthly_trend']) && count($stats['monthly_trend']) > 0) !!}) {
        new Chart(trendCtx, {
            type: 'line',
            data: {
                labels: [
                    @if(isset($stats['monthly_trend']))
                        @foreach($stats['monthly_trend'] as $trend)
                            '{{ $trend['month'] }}',
                        @endforeach
                    @endif
                ],
                datasets: [{
                    label: 'Jumlah Laporan',
                    data: [
                        @if(isset($stats['monthly_trend']))
                            @foreach($stats['monthly_trend'] as $trend)
                                {{ $trend['count'] }},
                            @endforeach
                        @endif
                    ],
                    borderColor: '#007bff',
                    backgroundColor: 'rgba(0, 123, 255, 0.1)',
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
    @endif

    // Date validation
    $('#tanggal_awal, #tanggal_akhir').on('change', function() {
        const startDate = $('#tanggal_awal').val();
        const endDate = $('#tanggal_akhir').val();
        
        if (startDate && endDate && new Date(startDate) > new Date(endDate)) {
            alert('Tanggal awal tidak boleh lebih besar dari tanggal akhir!');
            $(this).val('');
        }
    });

    // Auto-submit form when both dates are selected
    $('#tanggal_awal, #tanggal_akhir').on('change', function() {
        const startDate = $('#tanggal_awal').val();
        const endDate = $('#tanggal_akhir').val();
        
        if (startDate && endDate) {
            // Small delay to ensure user finished selecting
            setTimeout(() => {
                $('#filterForm').submit();
            }, 500);
        }
    });
});
</script>
@endpush

@push('styles')
<style>
    .border-left-primary {
        border-left: 0.25rem solid #4e73df !important;
    }
    .border-left-danger {
        border-left: 0.25rem solid #e74a3b !important;
    }
    .border-left-warning {
        border-left: 0.25rem solid #f6c23e !important;
    }
    .border-left-success {
        border-left: 0.25rem solid #1cc88a !important;
    }
    .bg-gradient-primary {
        background: linear-gradient(45deg, #4e73df, #224abe);
    }
    .card {
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: translateY(-2px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }
    .table th {
        font-weight: 600;
        font-size: 0.85rem;
    }
    .badge {
        font-size: 0.75rem;
    }
    .badge-success {
        background-color: #28a745 !important;
        color: white !important;
    }
</style>
@endpush
@endsection