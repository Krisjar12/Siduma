@extends('super-admin.layouts.app')
@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4">
    <!-- Stats Cards -->
    <div class="col-md-3">
        <div class="stats-card primary">
            <div class="stats-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number">{{ $stats['total_admins'] }}</div>
                <div class="stats-label">Total Admin</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card success">
            <div class="stats-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number">{{ $stats['active_admins'] }}</div>
                <div class="stats-label">Admin Aktif</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card danger">
            <div class="stats-icon">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number">{{ $stats['inactive_admins'] }}</div>
                <div class="stats-label">Admin Nonaktif</div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stats-card info">
            <div class="stats-icon">
                <i class="fas fa-crown"></i>
            </div>
            <div class="stats-content">
                <div class="stats-number">{{ $stats['total_super_admins'] }}</div>
                <div class="stats-label">Super Admin</div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="row mt-4">
    <div class="col-12">
        <div class="welcome-card">
            <div class="welcome-icon">
                <i class="fas fa-hand-sparkles"></i>
            </div>
            <div class="welcome-content">
                <h5>Selamat Datang, Super Admin!</h5>
                <p>Anda masuk sebagai Super Administrator sistem SIDUMA. Gunakan menu di sebelah kiri untuk mengelola admin dan sistem.</p>
                <div class="quick-actions">
                    <a href="{{ route('super-admin.admin-accounts.index') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-users-cog me-1"></i> Kelola Admin
                    </a>
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-tachometer-alt me-1"></i> Dashboard Admin
                    </a>
                    <a href="{{ route('super-admin.profile.index') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-user-edit me-1"></i> Edit Profile
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
/* Stats Cards */
.stats-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 1.5rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
    height: 120px;
    display: flex;
    align-items: center;
    gap: 1rem;
}

.stats-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    transition: all 0.3s ease;
}

.stats-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.15);
}

.stats-card.primary::before { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stats-card.success::before { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.stats-card.danger::before { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
.stats-card.info::before { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); }

.stats-icon {
    width: 60px;
    height: 60px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    color: white;
    flex-shrink: 0;
}

.stats-card.primary .stats-icon { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stats-card.success .stats-icon { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.stats-card.danger .stats-icon { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }
.stats-card.info .stats-icon { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); }

.stats-content {
    flex: 1;
}

.stats-number {
    font-size: 2rem;
    font-weight: 700;
    color: #1e293b;
    line-height: 1;
}

.stats-label {
    font-size: 0.875rem;
    color: #64748b;
    margin-top: 0.25rem;
    font-weight: 500;
}

/* Welcome Card */
.welcome-card {
    background: linear-gradient(135deg, rgba(255, 255, 255, 0.95) 0%, rgba(248, 250, 252, 0.95) 100%);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 2rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    gap: 1.5rem;
    position: relative;
    overflow: hidden;
}

.welcome-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.welcome-icon {
    width: 80px;
    height: 80px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2rem;
    color: white;
    flex-shrink: 0;
}

.welcome-content h5 {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
    margin-bottom: 0.5rem;
}

.welcome-content p {
    color: #64748b;
    margin-bottom: 1rem;
    line-height: 1.6;
}

.quick-actions {
    display: flex;
    gap: 0.75rem;
    flex-wrap: wrap;
}

.quick-actions .btn {
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease;
}

.quick-actions .btn:hover {
    transform: translateY(-1px);
}

/* Responsive */
@media (max-width: 768px) {
    .welcome-card {
        flex-direction: column;
        text-align: center;
        padding: 1.5rem;
    }
    
    .welcome-icon {
        width: 60px;
        height: 60px;
        font-size: 1.5rem;
    }
    
    .stats-card {
        height: auto;
        padding: 1rem;
    }
    
    .stats-number {
        font-size: 1.5rem;
    }
}
</style>
@endsection