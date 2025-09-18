@extends('user.layouts.app')
@section('title', 'Lupa Kode')
@section('content')
<style>
    .lupa-container {
        background-color: #253B80;
        color: white;
        padding: 40px 20px;
        border-bottom-left-radius: 30px;
        border-bottom-right-radius: 30px;
        text-align: center;
    }
    
    .lupa-container h3 {
        font-size: 1.5rem;
        margin-bottom: 1rem;
    }
    
    .lupa-container p {
        font-size: 0.9rem;
        line-height: 1.4;
        margin-bottom: 1.5rem;
    }
    
    .form-area {
        display: flex;
        justify-content: center;
        margin-top: 20px;
        padding: 0 10px;
    }
    
    .email-wrapper {
        display: flex;
        flex-direction: column;
        background-color: white;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        width: 100%;
        max-width: 400px;
    }
    
    .email-input {
        border: none;
        padding: 15px 20px 15px 50px;
        width: 100%;
        font-size: 16px;
        outline: none;
        color: #253B80;
        box-sizing: border-box;
    }
    
    .btn-kirim {
        border: none;
        background-color: #ffc107;
        color: #253B80;
        font-weight: bold;
        padding: 15px 25px;
        font-size: 16px;
        transition: 0.3s;
        width: 100%;
        cursor: pointer;
    }
    
    .btn-kirim:hover {
        background-color: #e6aa00;
        color: white;
    }
    
    .icon-email {
        position: absolute;
        left: 18px;
        top: 50%;
        transform: translateY(-50%);
        color: #f0ad4e;
        font-size: 20px;
        z-index: 1;
    }
    
    .input-group-relative {
        position: relative;
        width: 100%;
    }
    
    .alert-custom {
        background-color: #fff3cd;
        color: #856404;
        border-radius: 10px;
        padding: 15px 20px;
        margin: 20px 15px;
        font-size: 0.9rem;
        line-height: 1.4;
    }

    /* Tablet styles */
    @media (min-width: 576px) {
        .lupa-container {
            padding: 50px 30px;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }
        
        .lupa-container h3 {
            font-size: 1.8rem;
        }
        
        .lupa-container p {
            font-size: 1rem;
        }
        
        .form-area {
            margin-top: 25px;
        }
        
        .email-wrapper {
            border-radius: 20px;
        }
        
        .alert-custom {
            max-width: 450px;
            margin: 20px auto;
        }
    }

    /* Desktop styles */
    @media (min-width: 768px) {
        .lupa-container {
            padding: 60px 30px;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
        }
        
        .lupa-container h3 {
            font-size: 2rem;
        }
        
        .form-area {
            margin-top: 30px;
        }
        
        .email-wrapper {
            flex-direction: row;
            border-radius: 30px;
            width: auto;
            max-width: 500px;
        }
        
        .email-input {
            width: 300px;
            padding: 12px 20px 12px 45px;
            flex: 1;
        }
        
        .btn-kirim {
            padding: 12px 25px;
            width: auto;
            flex-shrink: 0;
        }
        
        .input-group-relative {
            width: auto;
            flex: 1;
        }
    }

    /* Large desktop styles */
    @media (min-width: 992px) {
        .email-wrapper {
            max-width: 450px;
        }
        
        .email-input {
            width: 320px;
        }
        
        .btn-kirim {
            padding: 12px 30px;
        }
    }
</style>

<div class="lupa-container">
    <h3 class="mb-3 fw-bold">LUPA KODE</h3>
    <p class="mb-4">Masukkan email Anda yang terdaftar untuk menerima tautan reset kode</p>
    @if(session('error'))
        <div class="alert-custom">
            {{ session('error') }}
        </div>
    @endif
    <form method="POST" action="{{ route('user.kode.kirim') }}" class="form-area">
        @csrf
        <div class="email-wrapper">
            <div class="input-group-relative">
                <i class="bi bi-envelope-fill icon-email"></i>
                <input type="email" name="email" class="email-input" placeholder="Masukkan Email" required>
            </div>
            <button type="submit" class="btn-kirim">
                KIRIM <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </div>
    </form>
</div>
@endsection