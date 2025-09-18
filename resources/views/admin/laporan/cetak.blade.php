<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan SIDUMA - {{ date('d/m/Y', strtotime($tanggalAwal)) }} sampai {{ date('d/m/Y', strtotime($tanggalAkhir)) }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none !important; }
            .print-break { page-break-after: always; }
            body { font-size: 12px; }
            .table { font-size: 11px; }
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }
        
        .header-section {
            background: linear-gradient(135deg, #007bff, #0056b3);
            color: white;
            padding: 2rem;
            margin-bottom: 2rem;
            border-radius: 10px;
        }
        
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 1.5rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 1.5rem;
        }
        
        .stat-item {
            text-align: center;
            padding: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #007bff;
        }
        
        .stat-label {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .table th {
            background-color: #007bff;
            color: white;
            font-weight: 600;
            border: none;
        }
        
        .table td {
            vertical-align: middle;
            border-color: #dee2e6;
        }
        
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .status-completed { background-color: #d4edda; color: #155724; }
        .status-process { background-color: #d1ecf1; color: #0c5460; }
        .status-checking { background-color: #fff3cd; color: #856404; }
        .status-rejected { background-color: #f8d7da; color: #721c24; }
        
        .signature-section {
            margin-top: 3rem;
            text-align: right;
        }
        
        .logo {
            width: 60px;
            height: 60px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #007bff;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <!-- Print Button -->
        <div class="no-print mb-3">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fas fa-print me-2"></i>Cetak Laporan
            </button>
            <button onclick="window.close()" class="btn btn-secondary ms-2">
                <i class="fas fa-times me-2"></i>Tutup
            </button>
        </div>

        <!-- Header -->
        <div class="header-section">
            <div class="row align-items-center">
                <div class="col-auto">
                    <div class="logo">S</div>
                </div>
                <div class="col">
                    <h1 class="mb-1">SIDUMA</h1>
                    <p class="mb-0">Sistem Pengaduan Mahasiswa</p>
                    <small>Laporan Periode: {{ date('d F Y', strtotime($tanggalAwal)) }} - {{ date('d F Y', strtotime($tanggalAkhir)) }}</small>
                </div>
                <div class="col-auto text-end">
                    <h5 class="mb-0">{{ date('d F Y') }}</h5>
                    <small>Tanggal Cetak</small>
                </div>
            </div>
        </div>
        
        <!-- Statistics Overview -->
        <div class="stats-card">
            <h4 class="text-center mb-4">Ringkasan Statistik</h4>
            <div class="row">
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number">{{ $stats['total_laporan'] }}</div>
                        <div class="stat-label">Total Laporan</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-danger">{{ $stats['total_pengaduan'] }}</div>
                        <div class="stat-label">Pengaduan</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-warning">{{ $stats['total_aspirasi'] }}</div>
                        <div class="stat-label">Aspirasi</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stat-item">
                        <div class="stat-number text-success">{{ $stats['status_completed'] }}</div>
                        <div class="stat-label">Selesai</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Distribution -->
        <div class="stats-card">
            <h5 class="mb-3">Distribusi Status Laporan</h5>
            <div class="row">
                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded p-3 text-center">
                        <h4 class="text-warning mb-1">{{ $stats['status_checking'] }}</h4>
                        <small class="text-muted">Checking</small>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded p-3 text-center">
                        <h4 class="text-info mb-1">{{ $stats['status_process'] }}</h4>
                        <small class="text-muted">Process</small>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded p-3 text-center">
                        <h4 class="text-success mb-1">{{ $stats['status_completed'] }}</h4>
                        <small class="text-muted">Completed</small>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-3">
                    <div class="border rounded p-3 text-center">
                        <h4 class="text-danger mb-1">{{ $stats['status_rejected'] }}</h4>
                        <small class="text-muted">Rejected</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Top Bagian Terkait -->
        @if($stats['top_bagian']->count() > 0)
        <div class="stats-card">
            <h5 class="mb-3">Top 5 Bagian Terkait</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th width="10%">Rank</th>
                            <th width="60%">Bagian</th>
                            <th width="20%">Jumlah</th>
                            <th width="10%">%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['top_bagian'] as $index => $bagian)
                        <tr>
                            <td>
                                <span class="badge bg-primary rounded-pill">{{ $index + 1 }}</span>
                            </td>
                            <td>{{ $bagian->bagianTerkait->nama_bagian ?? 'N/A' }}</td>
                            <td><strong>{{ $bagian->total }}</strong></td>
                            <td>{{ number_format(($bagian->total / $stats['total_laporan']) * 100, 1) }}%</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endif

        <!-- Data Laporan Selesai -->
        <div class="table-container">
            <h5 class="mb-3">Detail Laporan yang Selesai</h5>
            @if($laporan->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Tanggal</th>
                                <th width="15%">Kode Laporan</th>
                                <th width="10%">Klasifikasi</th>
                                <th width="25%">Judul</th>
                                <th width="20%">Bagian Terkait</th>
                                <th width="10%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($laporan as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>
                                    <small>{{ $item->created_at->format('d/m/Y') }}</small>
                                </td>
                                <td>
                                    <code>{{ $item->kd_laporan }}</code>
                                </td>
                                <td>
                                    @if($item->klasifikasi == 'pengaduan')
                                        <span class="badge bg-danger">Pengaduan</span>
                                    @else
                                        <span class="badge bg-warning">Aspirasi</span>
                                    @endif
                                </td>
                                <td>{{ Str::limit($item->judul_laporan, 50) }}</td>
                                <td>{{ $item->bagianTerkait->nama_bagian ?? 'N/A' }}</td>
                                <td>
                                    @php
                                        $statusConfig = [
                                            'checking' => ['class' => 'status-checking', 'text' => 'Checking'],
                                            'process' => ['class' => 'status-process', 'text' => 'Process'],
                                            'completed' => ['class' => 'status-completed', 'text' => 'Completed'],
                                            'rejected' => ['class' => 'status-rejected', 'text' => 'Rejected']
                                        ];
                                        $config = $statusConfig[$item->status] ?? ['class' => 'status-checking', 'text' => $item->status];
                                    @endphp
                                    <span class="status-badge {{ $config['class'] }}">
                                        {{ $config['text'] }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="alert alert-info text-center">
                    <h5>Tidak Ada Data</h5>
                    <p class="mb-0">Tidak ada laporan yang selesai pada periode yang dipilih.</p>
                </div>
            @endif
        </div>

        <!-- Monthly Trend -->
        <div class="stats-card print-break">
            <h5 class="mb-3">Tren Laporan 6 Bulan Terakhir</h5>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Bulan</th>
                            <th class="text-center">Jumlah Laporan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats['monthly_trend'] as $trend)
                        <tr>
                            <td>{{ $trend['month'] }}</td>
                            <td class="text-center">
                                <strong>{{ $trend['count'] }}</strong>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="stats-card">
        <h5 class="mb-3">Rating Pengguna</h5>
        <div class="row">
            <div class="col-md-6 mb-3">
                <div class="border rounded p-3 text-center">
                    <h4 class="text-primary mb-1">{{ number_format($stats['average_rating'], 1) }}</h4>
                    <small class="text-muted">Rata-rata Rating</small>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="border rounded p-3 text-center">
                    <h4 class="text-success mb-1">{{ $stats['rated_count'] }}</h4>
                    <small class="text-muted">Jumlah Laporan yang Dirating</small>
                </div>
            </div>
        </div>
    </div>


        <!-- Summary Analysis -->
        <div class="stats-card">
            <h5 class="mb-3">Analisis & Rekomendasi</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6>Temuan Utama:</h6>
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            <strong>{{ $stats['total_laporan'] }}</strong> total laporan diterima dalam periode ini
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-chart-pie text-primary me-2"></i>
                            <strong>{{ number_format(($stats['status_completed'] / max($stats['total_laporan'], 1)) * 100, 1) }}%</strong> 
                            tingkat penyelesaian laporan
                        </li>
                        @if($stats['total_pengaduan'] > $stats['total_aspirasi'])
                            <li class="mb-2">
                                <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                                Pengaduan lebih dominan dibanding aspirasi
                            </li>
                        @else
                            <li class="mb-2">
                                <i class="fas fa-lightbulb text-info me-2"></i>
                                Aspirasi lebih dominan dibanding pengaduan
                            </li>
                        @endif
                        @if($stats['rated_count'] > 0)
                            @if($stats['average_rating'] < 3)
                                <li class="mb-2">
                                    <i class="fas fa-frown text-danger me-2"></i>
                                    Rata-rata rating hanya <strong>{{ number_format($stats['average_rating'], 1) }}</strong> — indikasi kepuasan rendah
                                </li>
                            @elseif($stats['average_rating'] >= 4)
                                <li class="mb-2">
                                    <i class="fas fa-smile text-success me-2"></i>
                                    Rating rata-rata <strong>{{ number_format($stats['average_rating'], 1) }}</strong> — pengguna cukup puas dengan layanan
                                </li>
                            @else
                                <li class="mb-2">
                                    <i class="fas fa-meh text-warning me-2"></i>
                                    Rata-rata rating <strong>{{ number_format($stats['average_rating'], 1) }}</strong> — ada ruang untuk perbaikan layanan
                                </li>
                            @endif
                        @endif
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6>Rekomendasi:</h6>
                    <ul class="list-unstyled">
                        @if($stats['status_checking'] > $stats['status_completed'])
                            <li class="mb-2">
                                <i class="fas fa-clock text-warning me-2"></i>
                                Percepat proses review laporan yang masih checking
                            </li>
                        @endif
                        @if($stats['status_rejected'] > 0)
                            <li class="mb-2">
                                <i class="fas fa-info-circle text-info me-2"></i>
                                Evaluasi alasan penolakan untuk perbaikan sistem
                            </li>
                        @endif
                        <li class="mb-2">
                            <i class="fas fa-users text-success me-2"></i>
                            Tingkatkan sosialisasi sistem SIDUMA ke mahasiswa
                        </li>
                        @if($stats['rated_count'] > 0 && $stats['average_rating'] < 3)
                            <li class="mb-2">
                                <i class="fas fa-wrench text-danger me-2"></i>
                                Lakukan survei lanjutan untuk mengetahui penyebab rendahnya rating
                            </li>
                        @endif
                        @if($stats['rated_count'] > 0 && $stats['average_rating'] >= 3)
                            <li class="mb-2">
                                <i class="fas fa-thumbs-up text-primary me-2"></i>
                                Pertahankan kualitas layanan dan terus tingkatkan responsivitas
                            </li>
                        @endif

                    </ul>
                </div>
            </div>
        </div>

        <!-- Footer & Signature -->
        <div class="row mt-4">
            <div class="col-md-6">
                <div class="border-top pt-3">
                    <small class="text-muted">
                        Laporan ini dibuat secara otomatis oleh sistem SIDUMA<br>
                        Dicetak pada: {{ date('d F Y, H:i') }} WIB<br>
                        Total halaman yang dicetak: <span id="pageCount">1</span>
                    </small>
                </div>
            </div>
            <div class="col-md-6">
                <div class="signature-section">
                    <p class="mb-1">Mengetahui,</p>
                    <p class="mb-5"><strong>Administrator SIDUMA</strong></p>
                    <div class="border-top d-inline-block px-4">
                        <small>Tanda Tangan & Stempel</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Disclaimer -->
        <div class="alert alert-light mt-4 no-print">
            <small>
                <i class="fas fa-info-circle me-2"></i>
                <strong>Catatan:</strong> Laporan ini bersifat rahasia dan hanya untuk keperluan internal. 
                Data yang ditampilkan adalah data real-time sesuai dengan periode yang dipilih.
            </small>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://kit.fontawesome.com/your-fontawesome-kit.js"></script>
    <script>
        // Auto print when page loads (optional)
        // window.onload = function() { window.print(); }
        
        // Calculate page count for print
        window.onbeforeprint = function() {
            // This is a simple estimation
            const contentHeight = document.body.scrollHeight;
            const pageHeight = 1056; // A4 height in pixels approximately
            const pageCount = Math.ceil(contentHeight / pageHeight);
            document.getElementById('pageCount').textContent = pageCount;
        }
        
        // Print functionality
        function printReport() {
            window.print();
        }
        
        // Close window
        function closeWindow() {
            window.close();
        }
    </script>
</body>
</html>