<!-- resources/views/admin/dashboard/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Dashboard - SIDUMA Admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="container-fluid p-0">
    <!-- Super Admin Panel Access Button (Only for Super Admin) -->
    @if(auth()->guard('admin')->check() && auth()->guard('admin')->user()->isSuperAdmin())
    <div class="row mb-3">
        <div class="col-12">
            <div class="alert alert-info border-0 d-flex align-items-center justify-content-between" style="background: linear-gradient(135deg, rgba(13, 202, 240, 0.1) 0%, rgba(13, 110, 253, 0.1) 100%); border-left: 4px solid #0dcaf0 !important;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-crown text-warning me-2"></i>
                    <span><strong>Mode Super Admin:</strong> Anda sedang mengakses panel admin dengan role Super Administrator</span>
                </div>
                <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-user-shield me-1"></i> Dashboard Super Admin
                </a>
            </div>
        </div>
    </div>
    @endif

    <div class="row">
        <!-- Total Laporan -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card bg-white">
                <div class="card-body">
                    <div class="dashboard-stat-icon bg-primary bg-opacity-10 text-primary">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3 class="dashboard-stat-value">{{ $totalLaporan ?? 0 }}</h3>
                    <p class="dashboard-stat-label">Total Laporan</p>
                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 100%;" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Checking -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card bg-white">
                <div class="card-body">
                    <div class="dashboard-stat-icon bg-warning bg-opacity-10 text-warning">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="dashboard-stat-value">{{ $totalChecking ?? 0 }}</h3>
                    <p class="dashboard-stat-label">Checking</p>
                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $persentaseChecking ?? 0 }}%;" aria-valuenow="{{ $persentaseChecking ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Process -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card bg-white">
                <div class="card-body">
                    <div class="dashboard-stat-icon bg-info bg-opacity-10 text-info">
                        <i class="fas fa-spinner"></i>
                    </div>
                    <h3 class="dashboard-stat-value">{{ $totalProcess ?? 0 }}</h3>
                    <p class="dashboard-stat-label">Dalam Proses</p>
                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-info" role="progressbar" style="width: {{ $persentaseProcess ?? 0 }}%;" aria-valuenow="{{ $persentaseProcess ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Laporan Completed -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-stat-card bg-white">
                <div class="card-body">
                    <div class="dashboard-stat-icon bg-success bg-opacity-10 text-success">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="dashboard-stat-value">{{ $totalCompleted ?? 0 }}</h3>
                    <p class="dashboard-stat-label">Selesai</p>
                    <div class="progress mt-3" style="height: 5px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $persentaseCompleted ?? 0 }}%;" aria-valuenow="{{ $persentaseCompleted ?? 0 }}" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Grafik Aduan Berdasarkan Status -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Statistik Aduan Bulan Ini</h5>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-light" type="button" id="chartDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-ellipsis-v"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="chartDropdown">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-download me-2"></i>Download Report</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-sync me-2"></i>Refresh</a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-body">
                    <div style="height: 350px;">
                        <canvas id="aduanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian Terkait -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Bagian Terkait</h5>
                    <a href="{{ route('admin.bagian-terkait.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Nama Bagian</th>
                                    <th>Total Aduan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($bagianTerkait) && count($bagianTerkait) > 0)
                                    @foreach($bagianTerkait as $bagian)
                                    <tr>
                                        <td>{{ $bagian->nama_bagian ?? 'N/A' }}</td>
                                        <td>{{ $bagian->laporan_count ?? 0 }}</td>
                                        <td>
                                            @php $status = strtolower($bagian->status ?? '') @endphp
                                            @if($status == 'aktif')
                                                <span class="badge bg-success">Aktif</span>
                                            @else
                                                <span class="badge bg-danger">Tidak Aktif</span>
                                            @endif

                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="3" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Aduan Terbaru -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Aduan Terbaru</h5>
                    <a href="{{ route('admin.pengaduan.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Judul</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if(isset($laporanTerbaru) && count($laporanTerbaru) > 0)
                                    @foreach($laporanTerbaru as $laporan)
                                    <tr>
                                        <td>{{ $laporan->kd_laporan ?? 'N/A' }}</td>
                                        <td>{{ Str::limit($laporan->judul_laporan ?? 'N/A', 30) }}</td>
                                        <td>{{ isset($laporan->created_at) ? $laporan->created_at->format('d/m/Y') : 'N/A' }}</td>
                                        <td>
                                            @php
                                                $status = strtolower($laporan->status ?? '');
                                            @endphp
                                            @if($status == 'checking')
                                                <span class="badge status-checking">Checking</span>
                                            @elseif($status == 'process')
                                                <span class="badge status-process">Process</span>
                                            @elseif($status == 'selesai')
                                                <span class="badge status-selesai">Selesai</span>
                                            @elseif($status == 'rejected')
                                                <span class="badge status-rejected">Ditolak</span>
                                            @else
                                                <span class="badge bg-secondary">Tidak Diketahui</span>
                                            @endif

                                        </td>
                                    </tr>
                                    @endforeach
                                @else
                                    <tr>
                                        <td colspan="4" class="text-center">Tidak ada data</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Klasifikasi Aduan -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Klasifikasi Aduan</h5>
                </div>
                <div class="card-body">
                    <div style="height: 300px;">
                        <canvas id="klasifikasiChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Chart untuk Statistik Aduan
    const aduanCtx = document.getElementById('aduanChart').getContext('2d');
    const aduanChart = new Chart(aduanCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Total Aduan',
                data: {!! json_encode($chartData['data']) !!},
                backgroundColor: 'rgba(13, 110, 253, 0.2)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 2,
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        display: true,
                        drawBorder: false
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Chart untuk Klasifikasi Aduan
    const klasifikasiCtx = document.getElementById('klasifikasiChart').getContext('2d');
    const klasifikasiChart = new Chart(klasifikasiCtx, {
        type: 'doughnut',
        data: {
            labels: ['Aspirasi', 'Pengaduan'],
            datasets: [{
                data: [{{ $totalAspirasi }}, {{ $totalPengaduan }}],
                backgroundColor: [
                    'rgba(23, 162, 184, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(23, 162, 184, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 1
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
</script>
@endsection