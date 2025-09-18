<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin - SIDUMA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }
        
        .register-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .register-header {
            background: linear-gradient(135deg, #2196F3 0%, #1976D2 100%);
            color: white;
            padding: 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .register-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/><circle cx="20" cy="20" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="80" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: float 15s infinite linear;
        }
        
        .register-header .content {
            position: relative;
            z-index: 1;
        }
        
        @keyframes float {
            0% { transform: translateX(0px); }
            100% { transform: translateX(-100px); }
        }
        
        .register-body {
            padding: 40px;
        }
        
        .form-floating {
            margin-bottom: 20px;
        }
        
        .form-control {
            border: 2px solid #e0e6ed;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
        }
        
        .form-select {
            border: 2px solid #e0e6ed;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-select:focus {
            border-color: #2196F3;
            box-shadow: 0 0 0 0.2rem rgba(33, 150, 243, 0.25);
        }
        
        .btn-create {
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            width: 100%;
        }
        
        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(76, 175, 80, 0.3);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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
        
        .role-card {
            border: 2px solid #e0e6ed;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .role-card:hover {
            border-color: #2196F3;
            background-color: rgba(33, 150, 243, 0.05);
        }
        
        .role-card.selected {
            border-color: #2196F3;
            background-color: rgba(33, 150, 243, 0.1);
        }
        
        .role-icon {
            font-size: 1.5rem;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="register-container">
            <div class="register-header">
                <div class="content">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <i class="fas fa-user-plus me-3" style="font-size: 2rem;"></i>
                        <div>
                            <h2 class="mb-0 fw-bold">Buat Akun Administrator</h2>
                            <p class="mb-0 opacity-75">SIDUMA - Sistem Aduan Mahasiswa</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="register-body">
                @if($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('admin.register.store') }}">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('name') is-invalid @enderror" 
                                       id="name" 
                                       name="name" 
                                       placeholder="Nama Lengkap"
                                       value="{{ old('name') }}" 
                                       required>
                                <label for="name">
                                    <i class="fas fa-user me-2"></i>Nama Lengkap
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       id="username" 
                                       name="username" 
                                       placeholder="Username"
                                       value="{{ old('username') }}" 
                                       required>
                                <label for="username">
                                    <i class="fas fa-at me-2"></i>Username
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="form-floating">
                        <input type="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               id="email" 
                               name="email" 
                               placeholder="Email"
                               value="{{ old('email') }}" 
                               required>
                        <label for="email">
                            <i class="fas fa-envelope me-2"></i>Alamat Email
                        </label>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Password"
                                       required>
                                <label for="password">
                                    <i class="fas fa-lock me-2"></i>Password
                                </label>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="password" 
                                       class="form-control" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Konfirmasi Password"
                                       required>
                                <label for="password_confirmation">
                                    <i class="fas fa-lock me-2"></i>Konfirmasi Password
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">
                            <i class="fas fa-user-cog me-2"></i>Pilih Role Administrator
                        </label>
                        
                        <div class="role-card" onclick="selectRole('admin')">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="role" id="role_admin" value="admin" {{ old('role') == 'admin' ? 'checked' : '' }}>
                                <label class="form-check-label w-100" for="role_admin">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-tie role-icon text-primary me-3"></i>
                                        <div>
                                            <strong>Administrator</strong>
                                            <div class="text-muted small">Akses standar untuk mengelola pengaduan dan laporan</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                        
                        <div class="role-card" onclick="selectRole('super_admin')">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="role" id="role_super_admin" value="super_admin" {{ old('role') == 'super_admin' ? 'checked' : '' }}>
                                <label class="form-check-label w-100" for="role_super_admin">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-shield role-icon text-warning me-3"></i>
                                        <div>
                                            <strong>Super Administrator</strong>
                                            <div class="text-muted small">Akses penuh termasuk manajemen user dan sistem</div>
                                        </div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-success btn-create mb-3">
                        <i class="fas fa-user-plus me-2"></i>
                        Buat Akun Administrator
                    </button>
                </form>
                
                <div class="text-center">
                    <a href="{{ route('admin.login') }}" class="back-link">
                        <i class="fas fa-arrow-left me-1"></i>
                        Kembali ke Login
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Role selection function
        function selectRole(role) {
            // Remove selected class from all cards
            document.querySelectorAll('.role-card').forEach(card => {
                card.classList.remove('selected');
            });
            
            // Add selected class to clicked card
            event.currentTarget.classList.add('selected');
            
            // Check the radio button
            document.getElementById('role_' + role).checked = true;
        }
        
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
            const button = document.querySelector('.btn-create');
            button.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Membuat Akun...';
            button.disabled = true;
        });
        
        // Password confirmation validation
        document.getElementById('password_confirmation').addEventListener('input', function() {
            const password = document.getElementById('password').value;
            const confirmation = this.value;
            
            if (password !== confirmation) {
                this.setCustomValidity('Password tidak cocok');
            } else {
                this.setCustomValidity('');
            }
        });
        
        // Initialize role selection if old input exists
        document.addEventListener('DOMContentLoaded', function() {
            const checkedRole = document.querySelector('input[name="role"]:checked');
            if (checkedRole) {
                checkedRole.closest('.role-card').classList.add('selected');
            }
        });
    </script>
</body>
</html>