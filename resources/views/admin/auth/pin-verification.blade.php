<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi PIN - SIDUMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .pin-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            margin: 0 auto;
            text-align: center;
        }
        
        .pin-icon {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            margin: 0 auto 20px;
            box-shadow: 0 10px 20px rgba(33, 150, 243, 0.3);
        }
        
        .pin-input {
            border: 2px solid #e0e6ed;
            border-radius: 15px;
            padding: 15px 20px;
            font-size: 1.5rem;
            text-align: center;
            font-weight: bold;
            letter-spacing: 5px;
            margin: 20px 0;
            transition: all 0.3s ease;
        }
        
        .pin-input:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
            outline: none;
        }
        
        .btn-verify {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            border: none;
            border-radius: 15px;
            padding: 15px 40px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-verify:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(33, 150, 243, 0.4);
        }
        
        .security-info {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            border-left: 4px solid #2196F3;
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .back-link {
            color: #2196F3;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .back-link:hover {
            color: #1976D2;
            text-decoration: underline;
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="pin-container">
            <div class="pin-icon pulse">
                <i class="fas fa-shield-keyhole"></i>
            </div>
            
            <h2 class="fw-bold text-dark mb-2">Verifikasi PIN Keamanan</h2>
            <p class="text-muted mb-4">Masukkan PIN khusus untuk membuat akun administrator baru</p>
            
            @if($errors->has('pin'))
                <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ $errors->first('pin') }}
                </div>
            @endif
            
            <form method="POST" action="{{ route('admin.register.verify-pin') }}">
                @csrf
                
                <div class="mb-4">
                    <input type="password" 
                           name="pin" 
                           class="form-control pin-input @error('pin') is-invalid @enderror"
                           placeholder="••••••" 
                           maxlength="10"
                           required 
                           autofocus
                           autocomplete="off">
                    <small class="text-muted">Masukkan PIN yang terdiri dari 6 digit atau lebih</small>
                </div>
                
                <button type="submit" class="btn btn-primary btn-verify">
                    <i class="fas fa-key me-2"></i>
                    Verifikasi PIN
                </button>
            </form>
            
            <div class="security-info">
                <div class="d-flex align-items-center mb-2">
                    <i class="fas fa-info-circle text-primary me-2"></i>
                    <strong>Informasi Keamanan</strong>
                </div>
                <small class="text-muted">
                    PIN ini diperlukan untuk mencegah pembuatan akun admin yang tidak sah. 
                    Hubungi administrator sistem jika Anda tidak memiliki PIN.
                </small>
            </div>
            
                                        <div class="mt-4">
                <a href="{{ route('admin.login') }}" class="back-link">
                    <i class="fas fa-arrow-left me-1"></i>
                    Kembali ke Login
                </a>
            </div>
            
            <!-- Demo PIN Info (untuk development) -->
            <div class="mt-3 p-2 bg-warning bg-opacity-10 rounded">
                <small class="text-warning">
                    <i class="fas fa-info-circle me-1"></i>
                    <strong>Demo PIN:</strong> <code>123456</code>
                </small>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-focus PIN input
        document.querySelector('.pin-input').focus();
        
        // Only allow numbers in PIN input
        document.querySelector('.pin-input').addEventListener('input', function(e) {
            // Allow numbers and some special characters for PIN
            this.value = this.value.replace(/[^0-9a-zA-Z]/g, '');
        });
        
        // Auto-hide alerts
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    alert.remove();
                }, 500);
            });
        }, 5000);
        
        // Form submission loading state
        document.querySelector('form').addEventListener('submit', function(e) {
            const button = document.querySelector('.btn-verify');
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memverifikasi...';
            button.disabled = true;
        });
    </script>
</body>
</html>