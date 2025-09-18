@extends('user.layouts.app')
@section('title', 'Buat Laporan')
@section('content')
<style>
    .form-container {
        width: 100%;
        max-width: 1200px; /* Lebih lebar untuk desktop */
        margin: 0 auto;
        padding: 30px;
        background: #ffffff;
        border-radius: 12px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    }
    
    .form-title {
        color: #253B80;
        font-weight: bold;
        margin-bottom: 2rem;
        text-align: center;
        font-size: 2.2rem;
    }
    
    /* Grid Layout untuk Desktop */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 1.5rem;
    }
    
    .form-grid-full {
        grid-column: 1 / -1;
    }
    
    .form-group {
        margin-bottom: 1.5rem;
    }
    
    .form-label {
        font-weight: 600;
        color: #333;
        margin-bottom: 0.7rem;
        display: block;
        font-size: 1rem;
    }
    
    .form-control {
        width: 100%;
        padding: 14px 18px;
        border: 2px solid #e0e0e0;
        border-radius: 10px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background-color: #fff;
    }
    
    .form-control:focus {
        outline: none;
        border-color: #253B80;
        box-shadow: 0 0 0 4px rgba(37, 59, 128, 0.1);
    }
    
    .form-control:disabled {
        background-color: #f8f9fa;
        color: #6c757d;
        border-color: #dee2e6;
    }
    
    .form-select {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m1 6 7 7 7-7'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 15px center;
        background-size: 16px 12px;
        padding-right: 45px;
    }
    
    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 1.5rem;
        padding: 16px 20px;
        background: linear-gradient(135deg, #f8f9ff, #f0f2ff);
        border-radius: 10px;
        border: 2px solid #e8ecff;
        grid-column: 1 / -1;
    }
    
    .checkbox-input {
        width: 20px;
        height: 20px;
        cursor: pointer;
        accent-color: #253B80;
    }
    
    .checkbox-label {
        margin: 0;
        cursor: pointer;
        font-weight: 600;
        color: #253B80;
        font-size: 1.05rem;
    }
    
    .btn-custom-send {
        background: linear-gradient(135deg, #253B80, #1e2f6b);
        color: white;
        border: none;
        padding: 16px 40px;
        border-radius: 30px;
        font-weight: bold;
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        max-width: 300px;
        margin: 2rem auto 0;
        box-shadow: 0 6px 20px rgba(37, 59, 128, 0.3);
    }
    
    .btn-custom-send:hover {
        background: linear-gradient(135deg, #1e2f6b, #253B80);
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(37, 59, 128, 0.4);
    }
    
    .btn-custom-send:active {
        transform: translateY(-1px);
    }
    
    .file-input-wrapper {
        position: relative;
        display: inline-block;
        width: 100%;
    }
    
    .file-input {
        padding: 16px 18px;
        border: 2px dashed #e0e0e0;
        border-radius: 10px;
        background-color: #fafafa;
        cursor: pointer;
        transition: all 0.3s ease;
        font-size: 1rem;
    }
    
    .file-input:hover {
        border-color: #253B80;
        background-color: #f8f9ff;
    }
    
    .required-asterisk {
        color: #dc3545;
        margin-left: 3px;
    }
    
    .textarea-control {
        min-height: 140px;
        resize: vertical;
        line-height: 1.6;
    }
    
    .text-muted {
        color: #6c757d !important;
        font-size: 0.9rem;
        margin-top: 5px;
        display: block;
    }
    
    /* Large Desktop (1200px+) */
    @media (min-width: 1200px) {
        .form-container {
            max-width: 1400px;
            padding: 40px 50px;
        }
        
        .form-title {
            font-size: 2.5rem;
            margin-bottom: 2.5rem;
        }
        
        .form-grid {
            gap: 30px;
        }
        
        .form-control {
            padding: 16px 20px;
            font-size: 1.05rem;
        }
        
        .form-label {
            font-size: 1.1rem;
            margin-bottom: 0.8rem;
        }
        
        .textarea-control {
            min-height: 160px;
        }
    }
    
    /* Standard Desktop (992px - 1199px) */
    @media (min-width: 992px) and (max-width: 1199px) {
        .form-container {
            max-width: 1000px;
            padding: 35px 40px;
        }
        
        .form-grid {
            gap: 25px;
        }
    }
    
    /* Tablet (768px - 991px) */
    @media (min-width: 768px) and (max-width: 991px) {
        .form-container {
            max-width: 750px;
            margin: 20px;
            padding: 30px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }
        
        .form-title {
            font-size: 2rem;
        }
        
        .checkbox-container {
            padding: 14px 18px;
        }
    }
    
    /* Mobile Large (481px - 767px) */
    @media (max-width: 767px) {
        .form-container {
            margin: 15px;
            padding: 20px;
            border-radius: 10px;
        }
        
        .form-grid {
            grid-template-columns: 1fr;
            gap: 15px;
        }
        
        .form-title {
            font-size: 1.7rem;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.2rem;
        }
        
        .form-control {
            padding: 12px 15px;
            font-size: 0.95rem;
        }
        
        .form-label {
            font-size: 0.95rem;
        }
        
        .checkbox-container {
            padding: 12px 15px;
        }
        
        .checkbox-label {
            font-size: 1rem;
        }
        
        .btn-custom-send {
            padding: 14px 30px;
            font-size: 1rem;
            max-width: 100%;
        }
        
        .textarea-control {
            min-height: 120px;
        }
    }
    
    /* Mobile Small (max 480px) */
    @media (max-width: 480px) {
        .form-container {
            margin: 10px;
            padding: 15px;
        }
        
        .form-title {
            font-size: 1.5rem;
        }
        
        .form-control {
            padding: 10px 12px;
            font-size: 0.9rem;
        }
        
        .form-label {
            font-size: 0.9rem;
        }
        
        .checkbox-container {
            padding: 10px 12px;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
        
        .checkbox-label {
            font-size: 0.95rem;
        }
        
        .btn-custom-send {
            padding: 12px 25px;
            font-size: 0.95rem;
        }
        
        .textarea-control {
            min-height: 100px;
        }
    }
</style>

<div class="container-fluid">
    <div class="form-container">
        <h2 class="form-title">Buat Laporan</h2>
        <form method="POST" action="{{ route('user.laporan.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="form-grid">
                <div class="form-group">
                    <label class="form-label">Klasifikasi<span class="required-asterisk">*</span></label>
                    <select name="klasifikasi" class="form-control form-select" required>
                        <option value="">Pilih Klasifikasi</option>
                        <option value="aspirasi">Aspirasi</option>
                        <option value="pengaduan">Pengaduan</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="bagian_terkait" class="form-label">Bagian Terkait<span class="required-asterisk">*</span></label>
                    <select name="bagian_terkait" id="bagian_terkait" class="form-control form-select" required>
                        <option value="">Pilih Bagian Terkait</option>
                        @foreach ($bagian as $b)
                            <option value="{{ $b->id }}">{{ $b->nama_bagian }}</option>
                        @endforeach
                    </select>
                </div>
                
                
                
                <div class="form-group">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama lengkap">
                </div>
                
                <div class="form-group">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" name="nim" id="nim" class="form-control" placeholder="Masukkan NIM">
                </div>

                <div class="checkbox-container">
                    <input type="checkbox" name="anonim" id="anonim" value="1" class="checkbox-input">
                    <label for="anonim" class="checkbox-label">Kirim sebagai anonim</label>
                </div>
                
                <div class="form-group form-grid-full">
                    <label for="judul_laporan" class="form-label">Judul Laporan<span class="required-asterisk">*</span></label>
                    <input type="text" name="judul_laporan" id="judul_laporan" class="form-control" required placeholder="Masukkan judul laporan">
                </div>
                
                <div class="form-group form-grid-full">
                    <label for="isi_laporan" class="form-label">Isi Laporan<span class="required-asterisk">*</span></label>
                    <textarea name="isi_laporan" id="isi_laporan" class="form-control textarea-control" required placeholder="Jelaskan detail laporan Anda..."></textarea>
                </div>
                
                <div class="form-group">
                    <label for="lokasi_kejadian" class="form-label">Lokasi Kejadian<span class="required-asterisk">*</span></label>
                    <input type="text" name="lokasi_kejadian" id="lokasi_kejadian" class="form-control" required placeholder="Masukkan lokasi kejadian">
                </div>
                
                <div class="form-group">
                    <label for="email" class="form-label">Email<span class="required-asterisk">*</span></label>
                    <input type="email" name="email" id="email" class="form-control" required placeholder="contoh@email.com">
                </div>
                
                <div class="form-group form-grid-full">
                    <label for="file_pendukung" class="form-label">File Pendukung (opsional)</label>
                    <input type="file" name="file_pendukung" id="file_pendukung" class="form-control file-input" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx">
                    <small class="text-muted">Format yang didukung: JPG, PNG, PDF, DOC, DOCX (Max: 5MB)</small>
                </div>
            </div>
            
            <button type="submit" class="btn btn-custom-send">
                <i class="bi bi-send-fill"></i> Kirim Laporan
            </button>
        </form>
    </div>
</div>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        const checkbox = document.getElementById('anonim');
        const namaInput = document.getElementById('nama');
        const nimInput = document.getElementById('nim');
        
        function toggleInput() {
            if (checkbox.checked) {
                namaInput.disabled = true;
                nimInput.disabled = true;
                namaInput.value = '';
                nimInput.value = '';
                namaInput.placeholder = 'Nama akan disembunyikan (anonim)';
                nimInput.placeholder = 'NIM akan disembunyikan (anonim)';
            } else {
                namaInput.disabled = false;
                nimInput.disabled = false;
                namaInput.placeholder = 'Masukkan nama lengkap';
                nimInput.placeholder = 'Masukkan NIM';
            }
        }
        
        checkbox.addEventListener('change', toggleInput);
        toggleInput();
        
        // Form validation feedback
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    field.style.borderColor = '#28a745';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                alert('Mohon lengkapi semua field yang wajib diisi!');
            }
        });
    });
</script>
@endsection