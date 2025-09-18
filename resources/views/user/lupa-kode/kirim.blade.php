@extends('user.layouts.app')
@section('title', 'Kode Dikirim')
@section('content')
<style>
    .kode-wrapper {
        background-color: #253B80;
        color: white;
        padding: 30px 20px;
        border-radius: 15px;
        text-align: center;
        max-width: 500px;
        margin: 20px auto 30px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    
    .kode-wrapper h4 {
        font-size: 1.3rem;
        margin-bottom: 1rem;
        font-weight: bold;
    }
    
    .kode-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #f0ad4e;
        color: white;
        padding: 8px 15px;
        font-size: 16px;
        font-weight: bold;
        border-radius: 8px;
        margin: 15px 0;
        max-width: 100%;
        word-break: break-all;
    }
    
    .btn-copy {
        background: none;
        border: none;
        color: white;
        font-size: 18px;
        margin-left: 8px;
        cursor: pointer;
        flex-shrink: 0;
    }
    
    .btn-copy:hover {
        color: #ffc107;
    }
    
    .info-text {
        font-size: 0.9rem;
        line-height: 1.4;
        margin-bottom: 1rem;
    }
    
    .btn-dashboard {
        margin-top: 20px;
        background-color: white;
        color: #253B80;
        font-weight: 600;
        padding: 12px 20px;
        border-radius: 25px;
        border: 2px solid white;
        text-decoration: none;
        transition: 0.3s;
        display: inline-block;
        font-size: 0.9rem;
    }
    
    .btn-dashboard:hover {
        background-color: #ffc107;
        color: white;
        border-color: #ffc107;
        text-decoration: none;
    }

    /* Tablet styles */
    @media (min-width: 576px) {
        .kode-wrapper {
            padding: 40px 25px;
            border-radius: 18px;
            margin: 30px auto 35px;
            max-width: 550px;
        }
        
        .kode-wrapper h4 {
            font-size: 1.5rem;
            margin-bottom: 1.2rem;
        }
        
        .kode-box {
            padding: 10px 18px;
            font-size: 17px;
            margin: 18px 0;
        }
        
        .btn-copy {
            font-size: 19px;
            margin-left: 10px;
        }
        
        .info-text {
            font-size: 1rem;
        }
        
        .btn-dashboard {
            padding: 12px 25px;
            font-size: 1rem;
        }
    }

    /* Desktop styles */
    @media (min-width: 768px) {
        .kode-wrapper {
            padding: 50px 30px;
            border-radius: 20px;
            margin: 40px auto;
            max-width: 600px;
        }
        
        .kode-wrapper h4 {
            font-size: 1.7rem;
        }
        
        .kode-box {
            padding: 10px 20px;
            font-size: 18px;
            margin: 20px 0;
        }
        
        .btn-copy {
            font-size: 20px;
        }
        
        .info-text {
            font-size: 15px;
        }
        
        .btn-dashboard {
            margin-top: 25px;
            padding: 10px 25px;
            border-radius: 30px;
        }
    }

    /* Large desktop styles */
    @media (min-width: 992px) {
        .kode-wrapper {
            padding: 60px 40px;
        }
        
        .kode-wrapper h4 {
            font-size: 1.8rem;
        }
        
        .btn-dashboard {
            padding: 12px 30px;
        }
    }
</style>

<div class="kode-wrapper">
    <h4 class="mb-3">Kode laporan berhasil ditemukan!</h4>
    <p class="info-text">Kode berhasil terkirim, Silakan cek inbox pada email yang Anda masukkan.</p>
   
    <a href="{{ route('user.home') }}" class="btn-dashboard">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
    </a>
</div>

{{-- Script Copy --}}
<script>
    function copyKode() {
        const kode = document.getElementById("kode").textContent.trim();
        navigator.clipboard.writeText(kode).then(function () {
            alert("Kode berhasil disalin!");
        }, function () {
            alert("Gagal menyalin kode.");
        });
    }
</script>
@endsection