@extends('user.layouts.app')
@section('title', 'Cek Laporan')
@section('content')
<style>
    .cek-section {
        background-color: #253B80;
        color: white;
        padding: 50px 30px;
        border-bottom-left-radius: 50px;
        border-bottom-right-radius: 50px;
        text-align: center;
        margin-bottom: 0;
    }

    .form-container {
        position: relative;
        max-width: 400px;
        margin: 0 auto;
        display: flex;
        align-items: center;
    }

    .input-kode {
        border: 2px solid #f0ad4e;
        border-radius: 30px;
        padding: 15px 60px 15px 25px;
        width: 100%;
        box-sizing: border-box;
        outline: none;
        font-size: 16px;
        transition: all 0.3s ease;
        background: white;
    }

    .input-kode:focus {
        border-color: #ffc107;
        box-shadow: 0 0 0 0.2rem rgba(255, 193, 7, 0.25);
        transform: translateY(-1px);
    }

    .btn-cek {
        position: absolute;
        right: 8px;
        top: 50%;
        transform: translateY(-50%);
        background: linear-gradient(45deg, #4CAF50, #45a049);
        color: white;
        border: none;
        border-radius: 50%;
        width: 50px;
        height: 50px;
        cursor: pointer;
        transition: all 0.3s ease;
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        z-index: 2;
    }

    .btn-cek:hover {
        transform: translateY(-50%) scale(1.1);
        box-shadow: 0 6px 20px rgba(76, 175, 80, 0.5);
        background: linear-gradient(45deg, #5cbf60, #4CAF50);
    }

    .btn-cek:active {
        transform: translateY(-50%) scale(0.95);
    }

    .btn-cek:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        transform: translateY(-50%);
    }

    /* Loading state */
    .btn-cek.loading {
        animation: pulse 1.5s ease-in-out infinite;
    }

    @keyframes pulse {
        0% {
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }
        50% {
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.6);
        }
        100% {
            box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
        }
    }

    /* Spinner animation for loading */
    .btn-loading {
        animation: spin 1s linear infinite;
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .stat-box {
        margin-top: 40px;
        display: flex;
        justify-content: center;
        gap: 25px;
        flex-wrap: wrap;
        padding: 0 20px;
    }

    .box {
        padding: 15px 25px;
        border-radius: 12px;
        font-weight: bold;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        min-width: 120px;
        text-align: center;
        transition: transform 0.2s ease;
    }

    .box:hover {
        transform: translateY(-2px);
    }

    .box.orange {
        background-color: #fff7e6;
        color: #f0ad4e;
        border-left: 5px solid #f0ad4e;
    }

    .box.blue {
        background-color: #e6f0ff;
        color: #0275d8;
        border-left: 5px solid #0275d8;
    }

    .box.green {
        background-color: #eaffea;
        color: #5cb85c;
        border-left: 5px solid #5cb85c;
    }

    .lupa-link {
        display: inline-block;
        margin-top: 15px;
        color: #ffffff;
        font-size: 14px;
        text-decoration: underline;
        transition: color 0.3s ease;
    }

    .lupa-link:hover {
        color: #ffc107;
        text-decoration: none;
    }

    .back-button-container {
        text-align: center;
        margin-top: 30px;
        padding: 0 20px;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 12px 24px;
        background-color: white;
        color: #253B80;
        border: 2px solid #253B80;
        border-radius: 25px;
        text-decoration: none;
        font-weight: bold;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .btn-back:hover {
        background-color: #253B80;
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .alert {
        border-radius: 15px;
        border: none;
        padding: 12px 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .cek-section {
            padding: 40px 20px;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
        }

        .form-container {
            max-width: 100%;
            margin: 0 auto;
        }

        .input-kode {
            font-size: 16px; /* Prevents zoom on iOS */
            padding: 14px 55px 14px 20px;
        }

        .btn-cek {
            width: 45px;
            height: 45px;
            right: 6px;
            font-size: 16px;
        }

        .stat-box {
            gap: 15px;
            margin-top: 30px;
            padding: 0 10px;
        }

        .box {
            flex: 1;
            min-width: calc(50% - 7.5px);
            max-width: calc(50% - 7.5px);
            padding: 12px 15px;
            font-size: 14px;
        }

        .back-button-container {
            margin-top: 25px;
            padding: 0 15px;
        }

        .btn-back {
            padding: 12px 20px;
            font-size: 14px;
        }

        .alert {
            margin: 0 15px 20px;
            padding: 10px 15px;
            font-size: 14px;
        }
    }

    @media (max-width: 576px) {
        .cek-section {
            padding: 30px 15px;
            border-bottom-left-radius: 20px;
            border-bottom-right-radius: 20px;
        }

        .cek-section h3 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .form-container {
            max-width: 320px;
        }

        .input-kode {
            padding: 12px 50px 12px 18px;
            font-size: 15px;
        }

        .btn-cek {
            width: 40px;
            height: 40px;
            right: 5px;
            font-size: 14px;
        }

        .stat-box {
            flex-direction: column;
            gap: 12px;
            margin-top: 25px;
        }

        .box {
            min-width: auto;
            max-width: none;
            width: 100%;
            margin: 0 auto;
            max-width: 250px;
        }

        .lupa-link {
            margin-top: 12px;
            font-size: 13px;
        }

        .back-button-container {
            margin-top: 20px;
        }

        .btn-back {
            padding: 10px 18px;
            font-size: 13px;
            gap: 6px;
        }
    }

    /* Extra small screens */
    @media (max-width: 360px) {
        .cek-section {
            padding: 25px 10px;
        }

        .form-container {
            max-width: 280px;
        }

        .input-kode {
            padding: 12px 45px 12px 16px;
            font-size: 14px;
        }

        .btn-cek {
            width: 38px;
            height: 38px;
            font-size: 13px;
        }

        .box {
            padding: 10px 12px;
            font-size: 13px;
        }
    }

    /* Focus and accessibility improvements */
    .input-kode:focus,
    .btn-cek:focus,
    .btn-back:focus,
    .lupa-link:focus {
        outline: 2px solid #ffc107;
        outline-offset: 2px;
    }

    /* Success state animation */
    .form-container.success .input-kode {
        border-color: #4CAF50;
        background-color: #f8fff8;
    }

    .form-container.success .btn-cek {
        background: linear-gradient(45deg, #4CAF50, #45a049);
        animation: successPulse 0.6s ease;
    }

    @keyframes successPulse {
        0% { transform: translateY(-50%) scale(1); }
        50% { transform: translateY(-50%) scale(1.2); }
        100% { transform: translateY(-50%) scale(1); }
    }
</style>

<div class="cek-section">
    <h3 class="mb-4">CEK LAPORAN</h3>
    
    @if(session('error'))
        <div class="alert alert-danger mx-auto" style="max-width: 400px;">
            {{ session('error') }}
        </div>
    @endif
    
    <form method="POST" action="{{ route('user.cek.search') }}" id="cekForm">
        @csrf
        <div class="form-container" id="formContainer">
            <input type="text" 
                   name="kd_laporan" 
                   class="input-kode" 
                   required 
                   placeholder="Masukkan Kode Laporan"
                   autocomplete="off"
                   maxlength="20"
                   id="inputKode">
            <button type="submit" class="btn-cek" id="btnCek" title="Cek Laporan">
                <span class="btn-icon">→</span>
                <span class="btn-loading d-none">⟳</span>
            </button>
        </div>
    </form>
    
    <a href="{{ route('user.kode.index') }}" class="lupa-link">
        🔍 Lupa Kode Laporan?
    </a>

    {{-- Statistics boxes --}}
    <div class="stat-box">
        <div class="box orange">
            <div>Pending</div>
            <div style="font-size: 12px; margin-top: 5px;">Menunggu</div>
        </div>
        <div class="box blue">
            <div>Progress</div>
            <div style="font-size: 12px; margin-top: 5px;">Dikerjakan</div>
        </div>
        <div class="box green">
            <div>Selesai</div>
            <div style="font-size: 12px; margin-top: 5px;">Completed</div>
        </div>
    </div>
</div>

<div class="back-button-container">
    <a href="{{ route('user.home') }}" class="btn-back">
        <span>←</span>
        <span>Kembali ke Dashboard</span>
    </a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('cekForm');
    const btnCek = document.getElementById('btnCek');
    const btnIcon = btnCek.querySelector('.btn-icon');
    const btnLoading = btnCek.querySelector('.btn-loading');
    const inputKode = document.getElementById('inputKode');
    const formContainer = document.getElementById('formContainer');

    // Form submission with loading state
    form.addEventListener('submit', function(e) {
        // Prevent double submission
        if (btnCek.disabled) {
            e.preventDefault();
            return;
        }

        // Set loading state
        btnCek.disabled = true;
        btnCek.classList.add('loading');
        btnIcon.classList.add('d-none');
        btnLoading.classList.remove('d-none');
        
        // Add visual feedback to input
        inputKode.style.borderColor = '#ffc107';
        
        // Show loading text in button title
        btnCek.title = 'Mencari laporan...';
    });

    // Auto-uppercase input and real-time validation
    inputKode.addEventListener('input', function() {
        this.value = this.value.toUpperCase();
        
        // Reset any error states
        if (this.value.length > 0) {
            this.style.borderColor = '#f0ad4e';
            formContainer.classList.remove('error');
        }
    });

    // Enhanced focus effects
    inputKode.addEventListener('focus', function() {
        formContainer.classList.add('focused');
    });

    inputKode.addEventListener('blur', function() {
        formContainer.classList.remove('focused');
    });

    // Auto-hide error alerts with animation
    const alert = document.querySelector('.alert');
    if (alert) {
        setTimeout(() => {
            alert.style.transition = 'all 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px) scale(0.9)';
            setTimeout(() => {
                if (alert.parentNode) {
                    alert.remove();
                }
            }, 500);
        }, 5000);
    }

    // Enter key handling with animation
    inputKode.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            
            // Add small animation to button
            btnCek.style.transform = 'translateY(-50%) scale(0.95)';
            setTimeout(() => {
                btnCek.style.transform = 'translateY(-50%) scale(1)';
                form.submit();
            }, 100);
        }
    });

    // Add ripple effect to button click
    btnCek.addEventListener('click', function(e) {
        if (!this.disabled) {
            // Create ripple effect
            const ripple = document.createElement('span');
            const rect = this.getBoundingClientRect();
            const size = Math.max(rect.height, rect.width);
            
            ripple.style.width = ripple.style.height = size + 'px';
            ripple.style.left = (e.clientX - rect.left - size / 2) + 'px';
            ripple.style.top = (e.clientY - rect.top - size / 2) + 'px';
            ripple.style.position = 'absolute';
            ripple.style.borderRadius = '50%';
            ripple.style.background = 'rgba(255,255,255,0.6)';
            ripple.style.transform = 'scale(0)';
            ripple.style.animation = 'ripple 0.6s linear';
            ripple.style.pointerEvents = 'none';

            this.style.overflow = 'hidden';
            this.appendChild(ripple);

            setTimeout(() => {
                if (ripple.parentNode) {
                    ripple.remove();
                }
            }, 600);
        }
    });

    // Prevent form submission if input is empty
    form.addEventListener('submit', function(e) {
        if (inputKode.value.trim() === '') {
            e.preventDefault();
            inputKode.focus();
            inputKode.style.borderColor = '#dc3545';
            
            // Shake animation for error
            inputKode.style.animation = 'shake 0.5s ease-in-out';
            setTimeout(() => {
                inputKode.style.animation = '';
            }, 500);
        }
    });
});

// Add CSS animation for ripple and shake effects
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
        20%, 40%, 60%, 80% { transform: translateX(5px); }
    }
    
    .form-container.focused .input-kode {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(240, 173, 78, 0.2);
    }
`;
document.head.appendChild(style);
</script>

@endsection