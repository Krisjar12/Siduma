@extends('user.layouts.app')
@section('title', 'Beranda')
@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
    .hero-section {
        background-color: #253B80;
        border-bottom-left-radius: 50px;
        border-bottom-right-radius: 50px;
        color: white;
        padding: 30px 15px;
        text-align: center;
    }
    
    .hero-section h2 {
        font-size: 1.8rem;
        margin-bottom: 1rem;
    }
    
    .hero-section p {
        font-size: 0.95rem;
        line-height: 1.5;
        margin-bottom: 2rem;
    }
    
    .btn-hero {
        border: 2px solid white;
        background: none;
        color: white;
        padding: 12px 20px;
        border-radius: 25px;
        margin: 8px 5px;
        font-weight: bold;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        min-width: 140px;
    }
    
    .btn-hero:hover {
        background-color: white;
        color: #253B80;
        text-decoration: none;
    }
    
    .btn-faq {
        background-color: #f8f9fa;
        color: #253B80;
        border: 2px solid #253B80;
        padding: 12px 20px;
        border-radius: 25px;
        margin: 8px 5px;
        font-weight: bold;
        font-size: 0.9rem;
        transition: all 0.3s ease;
        display: inline-block;
        text-decoration: none;
        min-width: 140px;
    }
    
    .btn-faq:hover {
        background-color: #253B80;
        color: white;
        text-decoration: none;
    }
    
    .stat-box {
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 15px;
        margin: 10px 5px;
        font-size: 16px;
        font-weight: bold;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        flex: 1;
        min-width: 120px;
    }
    
    .stat-icon {
        font-size: 20px;
        margin-right: 8px;
    }
    
    .orange-box {
        border-left: 5px solid #f0ad4e;
        background-color: #fff7e6;
        color: #f0ad4e;
    }
    
    .blue-box {
        border-left: 5px solid #0275d8;
        background-color: #e6f0ff;
        color: #0275d8;
    }
    
    .green-box {
        border-left: 5px solid #5cb85c;
        background-color: #eaffea;
        color: #5cb85c;
    }
    
    .stat-wrapper {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        padding: 0 15px;
        margin-top: 2rem;
    }
    
    .rating-star i {
        font-size: 16px;
        margin-right: 2px;
    }
    
    .komentar-card {
        background: #ffffff;
        border-radius: 10px;
        padding: 15px;
        margin-bottom: 15px;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .komentar-card h5 {
        font-size: 1.1rem;
        margin-bottom: 0.5rem;
        line-height: 1.3;
    }
    
    .komentar-card small {
        font-size: 12px;
        color: #888;
    }
    
    .komentar-card p {
        font-size: 0.9rem;
        line-height: 1.4;
    }
    
    /* FAQ Modal Styles */
    .faq-item {
        border-bottom: 1px solid #e9ecef;
        padding: 15px 0;
    }
    
    .faq-item:last-child {
        border-bottom: none;
    }
    
    .faq-question {
        font-weight: bold;
        color: #253B80;
        margin-bottom: 10px;
        font-size: 1.1rem;
    }
    
    .faq-answer {
        color: #666;
        line-height: 1.6;
    }
    
    .faq-answer ul {
        margin: 10px 0;
        padding-left: 20px;
    }
    
    .faq-answer li {
        margin-bottom: 5px;
    }
    
    .highlight-text {
        background-color: #fff3cd;
        padding: 2px 6px;
        border-radius: 4px;
        font-weight: bold;
        color: #856404;
    }
    
    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .hero-section {
            padding: 25px 15px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
        }
        
        .hero-section h2 {
            font-size: 1.5rem;
        }
        
        .hero-section p {
            font-size: 0.85rem;
            padding: 0 10px;
        }
        
        .btn-hero, .btn-faq {
            display: block;
            width: 80%;
            max-width: 200px;
            margin: 8px auto;
            padding: 12px 15px;
            font-size: 0.85rem;
        }
        
        .stat-wrapper {
            flex-direction: column;
            padding: 0 15px;
        }
        
        .stat-box {
            margin: 8px 0;
            padding: 12px 15px;
            font-size: 14px;
        }
        
        .stat-icon {
            font-size: 18px;
            margin-right: 6px;
        }
        
        .container {
            padding-left: 15px;
            padding-right: 15px;
        }
        
        .komentar-card {
            padding: 12px;
        }
        
        .komentar-card h5 {
            font-size: 1rem;
        }
        
        .rating-star i {
            font-size: 14px;
        }
        
        .faq-question {
            font-size: 1rem;
        }
        
        .faq-answer {
            font-size: 0.9rem;
        }
    }
    
    /* Extra small devices */
    @media (max-width: 480px) {
        .hero-section {
            padding: 20px 10px;
        }
        
        .hero-section h2 {
            font-size: 1.3rem;
        }
        
        .hero-section p {
            font-size: 0.8rem;
        }
        
        .btn-hero, .btn-faq {
            width: 90%;
            font-size: 0.8rem;
            padding: 10px 15px;
        }
        
        .stat-box {
            font-size: 13px;
            padding: 10px 12px;
        }
        
        .stat-icon {
            font-size: 16px;
        }
        
        .komentar-card h5 {
            font-size: 0.95rem;
        }
        
        .komentar-card p {
            font-size: 0.85rem;
        }
    }
    
    /* Tablet responsive for stats */
    @media (min-width: 769px) and (max-width: 1024px) {
        .stat-wrapper {
            justify-content: space-around;
        }
        
        .stat-box {
            flex: 0 1 30%;
            max-width: 250px;
        }
    }
</style>

<div class="hero-section">
    <h2 class="mb-3">Sistem Aduan Mahasiswa</h2>
    <p class="mb-4">
        SIDUMA adalah sistem informasi pengelolaan aduan dan aspirasi mahasiswa secara digital.<br class="d-none d-md-block">
        Mahasiswa dapat dengan mudah menyampaikan pengaduan atau saran terkait layanan kampus<br class="d-none d-md-block">
        dan memantau proses penanganannya secara transparan dan real-time.
    </p>
    <div>
        <a href="{{ route('user.laporan.create') }}" class="btn btn-hero">BUAT LAPORAN</a>
        <a href="{{ route('user.cek.index') }}" class="btn btn-hero">CEK LAPORAN</a>
    </div>
</div>

<!-- FAQ Modal -->
<div class="modal fade" id="faqModal" tabindex="-1" aria-labelledby="faqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header" style="background-color: #253B80; color: white;">
                <h5 class="modal-title" id="faqModalLabel">
                    <i class="bi bi-question-circle me-2"></i>Panduan Penggunaan SIDUMA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-1-circle-fill me-2"></i>Bagaimana cara membuat laporan?
                    </div>
                    <div class="faq-answer">
                        <ul>
                            <li>Klik tombol <span class="highlight-text">"BUAT LAPORAN"</span> di beranda</li>
                            <li>Isi semua form yang tersedia dengan lengkap dan jelas</li>
                            <li>Jika ingin menjaga privasi, kalian bisa menggunakan <span class="highlight-text">fitur anonim</span></li>
                            <li>Pastikan mengisi <span class="highlight-text">email yang benar dan aktif</span> untuk notifikasi</li>
                            <li>Setelah selesai, klik tombol "Kirim Laporan"</li>
                        </ul>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-2-circle-fill me-2"></i>Apa yang harus dilakukan setelah membuat laporan?
                    </div>
                    <div class="faq-answer">
                        Setelah berhasil membuat laporan, kalian akan mendapatkan <span class="highlight-text">kode laporan unik</span>. 
                        <strong>Sangat penting untuk:</strong>
                        <ul>
                            <li><span class="highlight-text">Salin atau screenshot kode tersebut</span> dan simpan dengan baik</li>
                            <li>Kode ini akan dikirim juga ke email yang kalian daftarkan</li>
                            <li>Kode ini digunakan untuk mengecek status dan perkembangan laporan kalian</li>
                        </ul>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-3-circle-fill me-2"></i>Bagaimana cara mengecek status laporan?
                    </div>
                    <div class="faq-answer">
                        <ul>
                            <li>Klik tombol <span class="highlight-text">"CEK LAPORAN"</span> di beranda</li>
                            <li>Masukkan atau paste kode laporan yang sudah kalian simpan</li>
                            <li>Sistem akan menampilkan status terkini dari laporan kalian</li>
                            <li>Kalian bisa mengecek kapan saja untuk melihat perkembangan penanganan</li>
                        </ul>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-4-circle-fill me-2"></i>Bagaimana jika lupa kode laporan?
                    </div>
                    <div class="faq-answer">
                        Jangan khawatir! Kode laporan sudah dikirim ke <span class="highlight-text">email yang kalian daftarkan</span> saat membuat laporan. 
                        Cek folder inbox atau spam di email kalian. Makanya penting banget mengisi email yang benar dan aktif ya!
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-5-circle-fill me-2"></i>Berapa lama laporan akan ditangani?
                    </div>
                    <div class="faq-answer">
                        Setelah laporan dibuat, <span class="highlight-text">bagian terkait akan mengerjakan</span> sesuai dengan prioritas dan tingkat kompleksitas masalah. 
                        Kalian bisa memantau progresnya melalui fitur "Cek Laporan" menggunakan kode yang sudah disimpan.
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-6-circle-fill me-2"></i>Apakah ada fitur khusus lainnya?
                    </div>
                    <div class="faq-answer">
                        <ul>
                            <li><strong>Fitur Anonim:</strong> Buat laporan tanpa identitas jika merasa perlu</li>
                            <li><strong>Notifikasi Email:</strong> Dapatkan update status laporan langsung ke email</li>
                            <li><strong>Rating & Komentar:</strong> Berikan feedback setelah laporan selesai ditangani</li>
                            <li><strong>Tracking Real-time:</strong> Pantau progres penanganan secara transparan</li>
                        </ul>
                    </div>
                </div>
                
                <div class="faq-item">
                    <div class="faq-question">
                        <i class="bi bi-lightbulb-fill me-2"></i>Tips Penting
                    </div>
                    <div class="faq-answer">
                        <ul>
                            <li>Selalu gunakan <span class="highlight-text">email yang valid dan aktif</span></li>      <li>Simpan kode laporan dengan baik (screenshot atau catat)</li>
                            <li>Berikan informasi yang lengkap dan jelas saat membuat laporan</li>
                            <li>Gunakan fitur anonim jika diperlukan untuk menjaga privasi</li>
                            <li>Cek email secara berkala untuk mendapat notifikasi update</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('user.laporan.create') }}" class="btn" style="background-color: #253B80; color: white;">
                    <i class="bi bi-plus-circle me-2"></i>Buat Laporan Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<div class="stat-wrapper text-center">
    <div class="stat-box orange-box">
        <i class="stat-icon bi bi-chat-dots"></i> 
        <span>{{ $jumlahPengaduan }} Pengaduan</span>
    </div>
    <div class="stat-box blue-box">
        <i class="stat-icon bi bi-chat-left-text"></i> 
        <span>{{ $jumlahTanggapan }} Tanggapan</span>
    </div>
    <div class="stat-box green-box">
        <i class="stat-icon bi bi-check-circle"></i> 
        <span>{{ $jumlahValid }} Tuntas di tangani</span>
    </div>
</div>

<div class="container mt-5">
    <h4 class="mb-4">Komentar & Rating Terbaru</h4>
    @forelse ($laporan as $item)
        <div class="komentar-card">
            <h5>{{ $item->judul_laporan }}</h5>
            <small><i class="bi bi-geo-alt"></i> {{ $item->lokasi_kejadian }}</small>
            <div class="rating-star mt-2">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $i <= $item->rating ? 'bi-star-fill text-warning' : 'bi-star text-secondary' }}"></i>
                @endfor
            </div>
            <p class="mt-2"><em>"{{ $item->komentar }}"</em></p>
        </div>
    @empty
        <p class="text-muted">Belum ada komentar yang masuk.</p>
    @endforelse
</div>

<script>
// Function untuk membuka modal FAQ
function openFAQ() {
    var faqModal = new bootstrap.Modal(document.getElementById('faqModal'));
    faqModal.show();
}

// Event listener untuk tombol FAQ di header
document.addEventListener('DOMContentLoaded', function() {
    // Cari tombol FAQ di header dan tambahkan event listener
    const headerFaqButton = document.querySelector('header .faq-button');
    if (headerFaqButton) {
        headerFaqButton.addEventListener('click', function(e) {
            e.preventDefault();
            openFAQ();
        });
    }
});
</script>
@endsection