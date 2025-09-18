@extends('user.layouts.app')
@section('title', 'Kode Laporan')
@section('content')
<style>
    .container-wrapper {
        min-height: 60vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }
    
    .kode-box {
        background: linear-gradient(135deg, #253B80, #1e2f6b);
        color: white;
        padding: 50px 40px;
        border-radius: 25px;
        text-align: center;
        box-shadow: 0 8px 25px rgba(37, 59, 128, 0.3);
        max-width: 800px;
        width: 100%;
        margin: 0 auto;
        position: relative;
        overflow: hidden;
    }
    
    .kode-box::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: shimmer 3s ease-in-out infinite;
        pointer-events: none;
    }
    
    @keyframes shimmer {
        0%, 100% { transform: rotate(0deg); opacity: 0.3; }
        50% { transform: rotate(180deg); opacity: 0.6; }
    }
    
    .kode-title {
        font-size: 2.2rem;
        font-weight: bold;
        margin-bottom: 1.5rem;
        position: relative;
        z-index: 1;
    }
    
    .kode-subtitle {
        font-size: 1.1rem;
        margin-bottom: 2rem;
        opacity: 1;
        position: relative;
        z-index: 1;
    }
    
    .kode-container {
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(10px);
        border: 2px solid rgba(255, 255, 255, 0.2);
        border-radius: 20px;
        padding: 25px;
        margin-bottom: 2rem;
        position: relative;
        z-index: 1;
    }
    
    .kode-display {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 15px;
        flex-wrap: wrap;
    }
    
    .kode-value {
        background: linear-gradient(135deg, #f0ad4e, #e49518);
        color: white;
        font-weight: bold;
        font-size: 1.4rem;
        padding: 15px 25px;
        border-radius: 15px;
        display: inline-block;
        letter-spacing: 2px;
        box-shadow: 0 4px 15px rgba(240, 173, 78, 0.4);
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.3);
    }
    
    .kode-value:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(240, 173, 78, 0.6);
    }
    
    .btn-copy {
        background: rgba(255, 255, 255, 0.2);
        border: 2px solid rgba(255, 255, 255, 0.3);
        color: white;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 12px 15px;
        border-radius: 15px;
        transition: all 0.3s ease;
        backdrop-filter: blur(5px);
    }
    
    .btn-copy:hover {
        background: rgba(255, 193, 7, 0.9);
        color: #253B80;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 193, 7, 0.4);
    }
    
    .btn-copy:active {
        transform: translateY(0);
    }
    
    .info-text {
        font-size: 1rem;
        margin-bottom: 2rem;
        opacity: 0.9;
        line-height: 1.6;
        position: relative;
        z-index: 1;
    }
    
    .action-buttons {
        display: flex;
        justify-content: center;
        gap: 15px;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }
    
    .btn-kembali {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: 25px;
        padding: 12px 25px;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: 2px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(5px);
        font-size: 1rem;
    }
    
    .btn-kembali:hover {
        background: rgba(255, 255, 255, 0.9);
        color: #253B80;
        text-decoration: none;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(255, 255, 255, 0.3);
    }
    
    .btn-screenshot {
        background: linear-gradient(135deg, #28a745, #20893d);
        color: white;
        border-radius: 25px;
        padding: 12px 25px;
        font-weight: bold;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s ease;
        border: none;
        cursor: pointer;
        font-size: 1rem;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
    }
    
    .btn-screenshot:hover {
        background: linear-gradient(135deg, #20893d, #28a745);
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(40, 167, 69, 0.4);
    }
    
    /* Success Animation */
    .success-message {
        position: fixed;
        top: 20px;
        right: 20px;
        background: linear-gradient(135deg, #28a745, #20893d);
        color: white;
        padding: 15px 25px;
        border-radius: 15px;
        box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
        transform: translateX(400px);
        transition: all 0.3s ease;
        z-index: 1000;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .success-message.show {
        transform: translateX(0);
    }
    
    /* Large Desktop (1200px+) */
    @media (min-width: 1200px) {
        .kode-box {
            padding: 60px 50px;
            max-width: 900px;
        }
        
        .kode-title {
            font-size: 2.5rem;
        }
        
        .kode-subtitle {
            font-size: 1.2rem;
        }
        
        .kode-value {
            font-size: 1.6rem;
            padding: 18px 30px;
        }
        
        .btn-copy {
            font-size: 1.7rem;
            padding: 15px 18px;
        }
        
        .info-text {
            font-size: 1.1rem;
        }
    }
    
    /* Standard Desktop (992px - 1199px) */
    @media (min-width: 992px) and (max-width: 1199px) {
        .kode-box {
            padding: 45px 40px;
            max-width: 750px;
        }
        
        .kode-title {
            font-size: 2.3rem;
        }
    }
    
    /* Tablet (768px - 991px) */
    @media (min-width: 768px) and (max-width: 991px) {
        .container-wrapper {
            padding: 20px;
        }
        
        .kode-box {
            padding: 40px 30px;
            border-radius: 20px;
        }
        
        .kode-title {
            font-size: 2rem;
        }
        
        .kode-subtitle {
            font-size: 1rem;
        }
        
        .kode-value {
            font-size: 1.3rem;
            padding: 12px 20px;
        }
        
        .btn-copy {
            font-size: 1.4rem;
            padding: 10px 12px;
        }
        
        .action-buttons {
            gap: 12px;
        }
    }
    
    /* Mobile Large (481px - 767px) */
    @media (max-width: 767px) {
        .container-wrapper {
            padding: 15px;
            min-height: 50vh;
        }
        
        .kode-box {
            padding: 30px 25px;
            border-radius: 18px;
        }
        
        .kode-title {
            font-size: 1.8rem;
            margin-bottom: 1rem;
        }
        
        .kode-subtitle {
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }
        
        .kode-container {
            padding: 20px;
            border-radius: 15px;
            margin-bottom: 1.5rem;
        }
        
        .kode-display {
            flex-direction: column;
            gap: 12px;
        }
        
        .kode-value {
            font-size: 1.2rem;
            padding: 12px 18px;
            letter-spacing: 1px;
        }
        
        .btn-copy {
            font-size: 1.3rem;
            padding: 10px 12px;
        }
        
        .info-text {
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }
        
        .action-buttons {
            flex-direction: column;
            gap: 12px;
        }
        
        .btn-kembali,
        .btn-screenshot {
            padding: 12px 20px;
            font-size: 0.95rem;
            width: 100%;
            justify-content: center;
        }
        
        .success-message {
            top: 10px;
            right: 10px;
            left: 10px;
            transform: translateY(-100px);
            font-size: 0.9rem;
            padding: 12px 20px;
        }
        
        .success-message.show {
            transform: translateY(0);
        }
    }
    
    /* Mobile Small (max 480px) */
    @media (max-width: 480px) {
        .container-wrapper {
            padding: 10px;
        }
        
        .kode-box {
            padding: 25px 20px;
            border-radius: 15px;
        }
        
        .kode-title {
            font-size: 1.6rem;
        }
        
        .kode-subtitle {
            font-size: 0.9rem;
        }
        
        .kode-container {
            padding: 15px;
        }
        
        .kode-value {
            font-size: 1.1rem;
            padding: 10px 15px;
            letter-spacing: 0.5px;
        }
        
        .btn-copy {
            font-size: 1.2rem;
            padding: 8px 10px;
        }
        
        .info-text {
            font-size: 0.9rem;
        }
        
        .btn-kembali,
        .btn-screenshot {
            padding: 10px 18px;
            font-size: 0.9rem;
        }
    }
</style>

<div class="container-wrapper">
    <div class="kode-box">
        <h3 class="kode-title">🎉 Laporan Berhasil Dibuat!</h3>
        <p class="kode-subtitle">Simpan kode di bawah ini untuk melacak status laporan Anda</p>
        
        <div class="kode-container">
            <div class="kode-display">
                <span class="kode-value" id="kodeLaporan">{{ $kd_laporan }}</span>
                <button class="btn-copy" onclick="salinKode()" title="Salin Kode">
                    <i class="bi bi-clipboard"></i>
                </button>
            </div>
        </div>
        
        <p class="info-text">
            <i class="bi bi-info-circle me-2"></i>
            Gunakan kode ini untuk mengecek status laporan atau menyimpannya dengan screenshot
        </p>
        
        <div class="action-buttons">
            <button class="btn-screenshot" onclick="ambilScreenshot()" title="Screenshot Halaman">
                <i class="bi bi-camera"></i> Screenshot
            </button>
            <a href="{{ route('user.home') }}" class="btn-kembali">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<script>
    function salinKode() {
        const kode = document.getElementById("kodeLaporan").textContent;
        navigator.clipboard.writeText(kode).then(function() {
            tampilkanPesan("Kode berhasil disalin! ✓", "success");
        }, function(err) {
            // Fallback untuk browser lama
            const textArea = document.createElement("textarea");
            textArea.value = kode;
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            try {
                document.execCommand('copy');
                tampilkanPesan("Kode berhasil disalin! ✓", "success");
            } catch (err) {
                tampilkanPesan("Gagal menyalin kode", "error");
            }
            document.body.removeChild(textArea);
        });
    }
    
    function ambilScreenshot() {
        // Untuk implementasi screenshot yang lebih baik, bisa menggunakan library seperti html2canvas
        tampilkanPesan("Gunakan screenshot built-in perangkat Anda (Ctrl+Shift+S / Cmd+Shift+4)", "info");
    }
    
    function tampilkanPesan(pesan, tipe) {
        // Hapus pesan sebelumnya jika ada
        const existingMessage = document.querySelector('.success-message');
        if (existingMessage) {
            existingMessage.remove();
        }
        
        // Buat elemen pesan
        const messageDiv = document.createElement('div');
        messageDiv.className = 'success-message';
        
        // Atur warna berdasarkan tipe
        if (tipe === 'error') {
            messageDiv.style.background = 'linear-gradient(135deg, #dc3545, #c82333)';
        } else if (tipe === 'info') {
            messageDiv.style.background = 'linear-gradient(135deg, #17a2b8, #138496)';
        }
        
        // Atur ikon berdasarkan tipe
        let ikon = '<i class="bi bi-check-circle"></i>';
        if (tipe === 'error') {
            ikon = '<i class="bi bi-x-circle"></i>';
        } else if (tipe === 'info') {
            ikon = '<i class="bi bi-info-circle"></i>';
        }
        
        messageDiv.innerHTML = ikon + ' ' + pesan;
        document.body.appendChild(messageDiv);
        
        // Tampilkan dengan animasi
        setTimeout(() => {
            messageDiv.classList.add('show');
        }, 100);
        
        // Hilangkan setelah 3 detik
        setTimeout(() => {
            messageDiv.classList.remove('show');
            setTimeout(() => {
                if (messageDiv.parentNode) {
                    messageDiv.parentNode.removeChild(messageDiv);
                }
            }, 300);
        }, 3000);
    }
    
    // Auto copy saat halaman dimuat (opsional)
    document.addEventListener('DOMContentLoaded', function() {
        // Efek shimmer untuk menarik perhatian ke kode
        setTimeout(() => {
            const kodeValue = document.getElementById('kodeLaporan');
            kodeValue.style.animation = 'pulse 2s ease-in-out 3';
        }, 500);
    });
    
    // Animasi pulse
    const style = document.createElement('style');
    style.textContent = `
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection