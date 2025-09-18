@extends('super-admin.layouts.app')

@section('title', 'Kelola Admin')
@section('page-title', 'Kelola Admin')

@section('content')
<!-- Stats Row -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stats-mini primary">
            <div class="stats-mini-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stats-mini-content">
                <div class="stats-mini-number">{{ $admins->count() }}</div>
                <div class="stats-mini-label">Total Admin</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-mini success">
            <div class="stats-mini-icon">
                <i class="fas fa-user-check"></i>
            </div>
            <div class="stats-mini-content">
                <div class="stats-mini-number">{{ $admins->where('status', 'active')->count() }}</div>
                <div class="stats-mini-label">Admin Aktif</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stats-mini danger">
            <div class="stats-mini-icon">
                <i class="fas fa-user-times"></i>
            </div>
            <div class="stats-mini-content">
                <div class="stats-mini-number">{{ $admins->where('status', 'inactive')->count() }}</div>
                <div class="stats-mini-label">Admin Nonaktif</div>
            </div>
        </div>
    </div>
</div>

<!-- Main Table Card -->
<div class="row">
    <div class="col-12">
        <div class="table-card">
            <div class="table-card-header">
                <div class="table-card-title">
                    <i class="fas fa-users-cog me-2"></i>
                    Daftar Admin
                </div>
                <button class="btn-add" data-bs-toggle="modal" data-bs-target="#addAdminModal">
                    <i class="fas fa-plus me-2"></i>
                    Tambah Admin
                </button>
            </div>
            <div class="table-card-body">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Admin</th>
                                <th>Kontak</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($admins as $admin)
                            <tr>
                                <td><span class="row-number">{{ $loop->iteration }}</span></td>
                                <td>
                                    <div class="admin-info">
                                        <div class="admin-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div class="admin-details">
                                            <div class="admin-name">{{ $admin->name }}</div>
                                            
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="contact-info">
                                        <div class="contact-email">
                                            <i class="fas fa-envelope me-1"></i>
                                            {{ $admin->email }}
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="status-badge {{ $admin->status }}">
                                        <i class="fas fa-circle me-1"></i>
                                        {{ $admin->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="action-btn edit" onclick="editAdmin({{ $admin->id }})" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="action-btn toggle" onclick="toggleStatus({{ $admin->id }})" title="Toggle Status">
                                            <i class="fas fa-toggle-on"></i>
                                        </button>
                                        <form method="POST" action="{{ route('super-admin.admin-accounts.destroy', $admin->id) }}" 
                                              style="display: inline;" 
                                              onsubmit="return confirm('Yakin hapus admin ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-modal">
            <form method="POST" action="{{ route('super-admin.admin-accounts.store') }}">
                @csrf
                <div class="modal-header">
                    <div class="modal-title">
                        <i class="fas fa-user-plus me-2"></i>
                        Tambah Admin Baru
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-control" required>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Admin Modal -->
<div class="modal fade" id="editAdminModal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-modal">
            <form method="POST" id="editAdminForm">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <div class="modal-title">
                        <i class="fas fa-user-edit me-2"></i>
                        Edit Admin
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="edit_username" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password <small class="text-muted">(kosongkan jika tidak ingin mengubah)</small></label>
                        <input type="password" name="password" id="edit_password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" id="edit_password_confirmation" class="form-control">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Status</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<style>
/* Stats Mini Cards */
.stats-mini {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 16px;
    padding: 1.25rem;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 1rem;
    position: relative;
    overflow: hidden;
}

.stats-mini::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
}

.stats-mini:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.15);
}

.stats-mini.primary::before { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stats-mini.success::before { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.stats-mini.danger::before { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

.stats-mini-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.25rem;
    color: white;
}

.stats-mini.primary .stats-mini-icon { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
.stats-mini.success .stats-mini-icon { background: linear-gradient(135deg, #10b981 0%, #059669 100%); }
.stats-mini.danger .stats-mini-icon { background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); }

.stats-mini-number {
    font-size: 1.5rem;
    font-weight: 700;
    color: #1e293b;
}

.stats-mini-label {
    font-size: 0.875rem;
    color: #64748b;
    font-weight: 500;
}

/* Table Card */
.table-card {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    border: 1px solid rgba(255, 255, 255, 0.2);
    box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
    overflow: hidden;
}

.table-card-header {
    padding: 1.5rem 2rem;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    justify-content: between;
    align-items: center;
}

.table-card-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
    flex: 1;
}

.btn-add {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 0.75rem 1.5rem;
    font-weight: 500;
    transition: all 0.3s ease;
    box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
}

.btn-add:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 15px -3px rgba(0, 0, 0, 0.2);
    color: white;
}

.table-card-body {
    padding: 0;
}

/* Table Styles */
.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin: 0;
}

.admin-table th {
    background: #f8fafc;
    padding: 1rem 1.5rem;
    font-weight: 600;
    color: #374151;
    border-bottom: 1px solid #e5e7eb;
    font-size: 0.875rem;
}

.admin-table td {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #f3f4f6;
    vertical-align: middle;
}

.admin-table tr:hover {
    background: rgba(248, 250, 252, 0.5);
}

.row-number {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    width: 30px;
    height: 30px;
    border-radius: 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 0.875rem;
}

.admin-info {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.admin-avatar {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #64748b;
}

.admin-name {
    font-weight: 600;
    color: #1e293b;
    font-size: 0.95rem;
}

.admin-username {
    font-size: 0.875rem;
    color: #64748b;
}

.contact-email {
    font-size: 0.875rem;
    color: #64748b;
}

.status-badge {
    padding: 0.5rem 1rem;
    border-radius: 20px;
    font-size: 0.875rem;
    font-weight: 500;
    display: inline-flex;
    align-items: center;
}

.status-badge.active {
    background: rgba(16, 185, 129, 0.1);
    color: #065f46;
    border: 1px solid rgba(16, 185, 129, 0.2);
}

.status-badge.inactive {
    background: rgba(239, 68, 68, 0.1);
    color: #7f1d1d;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.action-buttons {
    display: flex;
    gap: 0.5rem;
}

.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 8px;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.3s ease;
    font-size: 0.875rem;
}

.action-btn.edit {
    background: rgba(245, 158, 11, 0.1);
    color: #92400e;
    border: 1px solid rgba(245, 158, 11, 0.2);
}

.action-btn.edit:hover {
    background: #f59e0b;
    color: white;
    transform: translateY(-1px);
}

.action-btn.toggle {
    background: rgba(6, 182, 212, 0.1);
    color: #0891b2;
    border: 1px solid rgba(6, 182, 212, 0.2);
}

.action-btn.toggle:hover {
    background: #06b6d4;
    color: white;
    transform: translateY(-1px);
}

.action-btn.delete {
    background: rgba(239, 68, 68, 0.1);
    color: #dc2626;
    border: 1px solid rgba(239, 68, 68, 0.2);
}

.action-btn.delete:hover {
    background: #ef4444;
    color: white;
    transform: translateY(-1px);
}

/* Modal Styles */
.modern-modal {
    border: none;
    border-radius: 20px;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
    overflow: hidden;
}

.modern-modal .modal-header {
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    border-bottom: 1px solid #e2e8f0;
    padding: 1.5rem 2rem;
}

.modern-modal .modal-title {
    font-size: 1.25rem;
    font-weight: 600;
    color: #1e293b;
}

.modern-modal .modal-body {
    padding: 2rem;
}

.form-group {
    margin-bottom: 1.5rem;
}

.form-label {
    font-weight: 500;
    color: #374151;
    margin-bottom: 0.5rem;
    display: block;
}

.form-control {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    background: #f9fafb;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
    background: white;
}

/* Responsive */
@media (max-width: 768px) {
    .table-card-header {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
    }
    
    .admin-table th,
    .admin-table td {
        padding: 0.75rem;
        font-size: 0.875rem;
    }
    
    .admin-info {
        flex-direction: column;
        text-align: center;
        gap: 0.5rem;
    }
    
    .action-buttons {
        justify-content: center;
    }
}
</style>

<script>
function toggleStatus(id) {
    if(confirm('Yakin ubah status admin ini?')) {
        fetch(`/super-admin/admin-accounts/${id}/toggle-status`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Content-Type': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                location.reload();
            }
        });
    }
}

function editAdmin(id) {
    fetch(`/super-admin/admin-accounts/${id}/edit`, {
        method: 'GET',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById('edit_name').value = data.name;
        document.getElementById('edit_username').value = data.username;
        document.getElementById('edit_email').value = data.email;
        document.getElementById('edit_status').value = data.status;
        
        document.getElementById('edit_password').value = '';
        document.getElementById('edit_password_confirmation').value = '';
        
        document.getElementById('editAdminForm').action = `/super-admin/admin-accounts/${id}`;
        
        var editModal = new bootstrap.Modal(document.getElementById('editAdminModal'));
        editModal.show();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengambil data admin');
    });
}
</script>
@endsection