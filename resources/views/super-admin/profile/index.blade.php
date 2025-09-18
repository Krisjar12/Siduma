@extends('super-admin.layouts.app')
@section('title', 'Profile Super Admin')
@section('page-title', 'Profile')

@section('content')
<style>
.profile-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 20px;
    box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.profile-card .card-header {
    background: var(--primary);
    color: white;
    border: none;
    padding: 1.5rem;
    font-weight: 600;
}

.form-control {
    border-radius: 12px;
    border: 1px solid var(--border);
    padding: 0.875rem 1rem;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

.btn-primary {
    background: var(--primary);
    border: none;
    border-radius: 12px;
    padding: 0.875rem 2rem;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow);
}

.info-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.75rem 0;
    border-bottom: 1px solid var(--border);
}

.info-item:last-child {
    border-bottom: none;
}

.info-label {
    font-weight: 600;
    color: var(--text-secondary);
}

.password-section {
    background: rgba(16, 185, 129, 0.05);
    border: 1px solid rgba(16, 185, 129, 0.1);
    border-radius: 12px;
    padding: 1.5rem;
    margin: 1.5rem 0;
}

.section-title {
    color: var(--accent);
    font-weight: 600;
    margin-bottom: 1rem;
    display: flex;
    align-items: center;
    gap: 8px;
}
</style>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="profile-card">
            <div class="card-header">
                <i class="fas fa-user-edit me-2"></i>
                Update Profile
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('super-admin.profile.update') }}">
                    @csrf
                    @method('PUT')
                   
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ $admin->name }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ $admin->username }}" required>
                            @error('username')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ $admin->email }}" required>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="password-section">
                        <div class="section-title">
                            <i class="fas fa-lock"></i>
                            Ganti Password (Opsional)
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Password Lama</label>
                                <input type="password" name="current_password" class="form-control">
                                @error('current_password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Password Baru</label>
                                <input type="password" name="password" class="form-control">
                                @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Konfirmasi Password</label>
                                <input type="password" name="password_confirmation" class="form-control">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>
                            Update Profile
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
   
    <div class="col-lg-4">
        <div class="profile-card">
            <div class="card-header">
                <i class="fas fa-info-circle me-2"></i>
                Info Akun
            </div>
            <div class="card-body p-4">
                <div class="info-item">
                    <span class="info-label">Role</span>
                    <span class="fw-semibold">{{ ucfirst(str_replace('_', ' ', $admin->role)) }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="badge bg-{{ $admin->status == 'active' ? 'success' : 'danger' }} px-3 py-2">
                        {{ ucfirst($admin->status) }}
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Bergabung</span>
                    <span class="fw-semibold">{{ $admin->created_at->format('d M Y') }}</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Update Terakhir</span>
                    <span class="fw-semibold">{{ $admin->updated_at->format('d M Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection