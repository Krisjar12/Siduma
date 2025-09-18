@extends('user.layouts.app')

@section('title', 'Hasil Laporan')

@section('content')
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
        {{ $errors->first() }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<style>
    .hasil-container {
        background-color: #253B80;
        color: white;
        padding: 30px 20px;
        border-radius: 20px;
        max-width: 850px;
        margin: 30px auto;
        text-align: center;
    }

    .kode-box {
        display: inline-flex;
        align-items: center;
        background-color: white;
        color: #253B80;
        padding: 6px 15px;
        border-radius: 6px;
        margin: 5px 0;
        font-weight: bold;
        font-size: 14px;
        word-break: break-all;
        max-width: 100%;
    }

    .btn-copy {
        background: none;
        border: none;
        color: #253B80;
        margin-left: 8px;
        font-size: 18px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .btn-copy:hover {
        color: #ffc107;
    }

    .progress-line-wrapper {
        position: relative;
        width: 100%;
        height: 2px;
        background-color: #ccc;
        margin-top: 20px;
        margin-bottom: 15px;
        z-index: 0;
    }

    .progress-line-fill {
        height: 100%;
        background-color: #28a745;
        position: absolute;
        top: 0;
        left: 0;
        z-index: 1;
        transition: width 0.4s ease;
    }

    .progress-step {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 10px;
        position: relative;
        z-index: 2;
    }

    .step {
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        padding: 5px;
    }

    .step-icon {
        font-size: 20px;
        margin-bottom: 4px;
    }

    .step small {
        font-size: 11px;
        line-height: 1.2;
        word-wrap: break-word;
    }

    .text-red {
        color: #ff5e5e;
    }

    .rating-stars {
        margin: 15px 0;
    }

    .rating-stars i {
        color: #ffc107;
        font-size: 24px;
        cursor: pointer;
        margin: 0 3px;
        transition: transform 0.2s ease;
    }

    .rating-stars i:hover {
        transform: scale(1.1);
    }

    .form-komentar {
        margin-top: 20px;
        text-align: left;
    }

    .form-komentar textarea {
        resize: none;
        min-height: 80px;
    }

    .btn-kirim {
        background-color: white;
        color: #253B80;
        border: none;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: bold;
        margin-top: 10px;
        transition: 0.3s;
        width: 100%;
    }

    .btn-kirim:hover {
        background-color: #ffc107;
        color: white;
    }

    .info-section {
        text-align: left;
        margin: 20px 0;
    }

    .info-item {
        margin-bottom: 10px;
        padding: 8px 0;
        border-bottom: 1px solid rgba(255,255,255,0.2);
    }

    .info-item:last-child {
        border-bottom: none;
    }

    .info-label {
        font-weight: bold;
        display: block;
        margin-bottom: 2px;
        font-size: 13px;
        opacity: 0.9;
    }

    .info-value {
        font-size: 15px;
        word-wrap: break-word;
    }

    /* Mobile Responsive Styles */
    @media (max-width: 768px) {
        .hasil-container {
            border-radius: 15px;
            margin: 15px;
            padding: 20px 15px;
        }

        .kode-box {
            font-size: 13px;
            padding: 8px 12px;
            flex-wrap: wrap;
        }

        .progress-step {
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .step-icon {
            font-size: 18px;
        }

        .step small {
            font-size: 10px;
        }

        .rating-stars i {
            font-size: 22px;
            margin: 0 2px;
        }

        .info-item {
            padding: 6px 0;
        }

        .info-label {
            font-size: 12px;
        }

        .info-value {
            font-size: 14px;
        }
    }

    @media (max-width: 576px) {
        .hasil-container {
            border-radius: 10px;
            margin: 10px;
            padding: 15px 12px;
        }

        h4 {
            font-size: 1.3rem;
        }

        .kode-box {
            font-size: 12px;
            padding: 6px 10px;
        }

        .btn-copy {
            font-size: 16px;
        }

        .progress-line-wrapper {
            margin-top: 15px;
            margin-bottom: 10px;
        }

        .progress-step {
            grid-template-columns: 1fr;
            gap: 8px;
            text-align: center;
        }

        .step {
            flex-direction: row;
            justify-content: flex-start;
            text-align: left;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .step:last-child {
            border-bottom: none;
        }

        .step-icon {
            font-size: 16px;
            margin-right: 10px;
            margin-bottom: 0;
        }

        .step small {
            font-size: 12px;
        }

        .rating-stars {
            margin: 10px 0;
            text-align: center;
        }

        .rating-stars i {
            font-size: 20px;
            margin: 0 1px;
        }

        .form-komentar textarea {
            min-height: 70px;
            font-size: 14px;
        }

        .btn-kirim {
            padding: 10px 20px;
            font-size: 14px;
        }

        .info-label {
            font-size: 11px;
        }

        .info-value {
            font-size: 13px;
        }
    }

    /* Landscape orientation fixes */
    @media (max-width: 768px) and (orientation: landscape) {
        .progress-step {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 576px) and (orientation: landscape) {
        .progress-step {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

@php
    $progressWidth = match($currentStep) {
        1 => '10%',
        2 => '30%',
        3 => '50%',
        4 => '70%',
        5 => '90%',
        default => '100%'
    };

    $steps = [
        'Laporan Dibuat',
        'Laporan Diterima',
        'Staff Ditugaskan',
        'Dalam Pengerjaan',
        'Pekerjaan Selesai',
        'Laporan Selesai',
    ];
@endphp

<div class="hasil-container">
    <h4 class="mb-3">Hasil Laporan</h4>

    <p class="mb-1">Kode Kamu</p>
    <div class="kode-box" id="kodeLaporan">
        {{ $laporan->kd_laporan }}
        <button class="btn-copy" onclick="copyKode()" title="Salin Kode">
            <i class="bi bi-clipboard"></i>
        </button>
    </div>

    {{-- Info Section with Better Mobile Layout --}}
    <div class="info-section">
        <div class="info-item">
            <span class="info-label">Judul Laporan:</span>
            <span class="info-value">{{ $laporan->judul_laporan }}</span>
        </div>
        <div class="info-item">
            <span class="info-label">Status:</span>
            <span class="info-value">{{ ucfirst(strtolower($laporan->status)) }}</span>
        </div>
        <div class="info-item">
            <span class="info-label text-red">
                <i class="bi bi-geo-alt-fill"></i> Lokasi Kejadian:
            </span>
            <span class="info-value">{{ $laporan->lokasi_kejadian }}</span>
        </div>
    </div>

    {{-- Progress Bar Dinamis --}}
    <div class="position-relative">
        <div class="progress-line-wrapper">
            <div class="progress-line-fill" style="width: {{ $progressWidth }};"></div>
        </div>
        <div class="progress-step">
            @foreach ($steps as $index => $label)
                <div class="step">
                    @if ($currentStep >= $index + 1)
                        <i class="bi bi-check-circle-fill step-icon text-success"></i>
                    @else
                        <i class="bi bi-circle step-icon text-muted"></i>
                    @endif
                    <small>{{ $label }}</small>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Form Rating dan Komentar --}}
    <div class="form-komentar">
        <p class="mb-2 text-center">Bagaimana penilaian kamu terhadap hasil pekerjaan?</p>
        <form action="{{ route('user.laporan.rating', $laporan->id) }}" method="POST">
            @csrf
            <div class="rating-stars text-center" id="ratingStars">
                @for ($i = 1; $i <= 5; $i++)
                    <i class="bi {{ $laporan->rating >= $i ? 'bi-star-fill' : 'bi-star' }}" data-value="{{ $i }}"></i>
                @endfor
            </div>
            <input type="hidden" name="rating" id="ratingInput" value="{{ old('rating', $laporan->rating) }}" required>

            <textarea name="komentar" class="form-control" placeholder="Komentar (opsional)">{{ old('komentar', $laporan->komentar) }}</textarea>
            <button type="submit" class="btn btn-kirim">Kirim Penilaian</button>
        </form>
    </div>
</div>

{{-- Script Copy Kode & Rating --}}
<script>
    function copyKode() {
        const kodeElement = document.getElementById("kodeLaporan");
        const kode = kodeElement.textContent.trim().replace(/\s+/g, ' ').split(' ')[0]; // Get only the code part
        
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(kode).then(() => {
                showCopyFeedback();
            }).catch(() => {
                fallbackCopyTextToClipboard(kode);
            });
        } else {
            fallbackCopyTextToClipboard(kode);
        }
    }

    function fallbackCopyTextToClipboard(text) {
        const textArea = document.createElement("textarea");
        textArea.value = text;
        textArea.style.top = "0";
        textArea.style.left = "0";
        textArea.style.position = "fixed";
        textArea.style.opacity = "0";
        
        document.body.appendChild(textArea);
        textArea.focus();
        textArea.select();
        
        try {
            document.execCommand('copy');
            showCopyFeedback();
        } catch (err) {
            alert("Gagal menyalin kode.");
        }
        
        document.body.removeChild(textArea);
    }

    function showCopyFeedback() {
        const copyBtn = document.querySelector('.btn-copy');
        const originalHTML = copyBtn.innerHTML;
        
        copyBtn.innerHTML = '<i class="bi bi-check-lg"></i>';
        copyBtn.style.color = '#28a745';
        
        setTimeout(() => {
            copyBtn.innerHTML = originalHTML;
            copyBtn.style.color = '#253B80';
        }, 1500);
    }

    document.addEventListener('DOMContentLoaded', function () {
        const stars = document.querySelectorAll('#ratingStars i');
        const ratingInput = document.getElementById('ratingInput');

        stars.forEach((star, index) => {
            star.addEventListener('click', () => {
                const rating = star.getAttribute('data-value');
                ratingInput.value = rating;

                stars.forEach((s, i) => {
                    if (i < rating) {
                        s.classList.remove('bi-star');
                        s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill');
                        s.classList.add('bi-star');
                    }
                });
            });

            // Add hover effect for better UX
            star.addEventListener('mouseenter', () => {
                const rating = star.getAttribute('data-value');
                stars.forEach((s, i) => {
                    if (i < rating) {
                        s.style.opacity = '1';
                    } else {
                        s.style.opacity = '0.5';
                    }
                });
            });

            star.addEventListener('mouseleave', () => {
                stars.forEach((s) => {
                    s.style.opacity = '1';
                });
            });
        });

        // Auto-hide alerts
        setTimeout(() => {
            let alert = document.querySelector('.alert');
            if (alert) {
                alert.style.transition = 'opacity 0.5s ease';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            }
        }, 4000);
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@endsection