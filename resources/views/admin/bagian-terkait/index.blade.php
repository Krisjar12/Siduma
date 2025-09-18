<!-- resources/views/admin/bagian-terkait/index.blade.php -->
@extends('admin.layouts.app')

@section('title', 'Bagian Terkait - SIDUMA Admin')

@section('page-title', 'Bagian Terkait')

@section('content')
<div class="container-fluid p-0">
    <!-- Header Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h4 class="mb-1 text-dark fw-bold">Manajemen Bagian Terkait</h4>
                            <p class="text-muted mb-0">Kelola bagian-bagian yang menangani aduan mahasiswa</p>
                        </div>
                        <button type="button" class="btn btn-primary btn-lg shadow-sm" data-bs-toggle="modal" data-bs-target="#addBagianModal">
                            <i class="fas fa-plus me-2"></i>Tambah Bagian
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->

    <!-- Main Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-dark fw-semibold">Daftar Bagian Terkait</h5>
                        <div class="d-flex gap-2">
                            <div class="input-group" style="width: 300px;">
                                <input type="text" class="form-control" placeholder="Cari bagian..." id="searchInput">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="fw-semibold text-dark" style="width: 5%;">No</th>
                                    <th class="fw-semibold text-dark" style="width: 25%;">Nama Bagian</th>
                                    <th class="fw-semibold text-dark" style="width: 20%;">PIC</th>
                                    <th class="fw-semibold text-dark" style="width: 15%;">Telepon</th>
                                    <th class="fw-semibold text-dark" style="width: 10%;">Status</th>
                                    <th class="fw-semibold text-dark" style="width: 10%;">Total Aduan</th>
                                    <th class="fw-semibold text-dark text-center" style="width: 15%;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($bagianTerkait as $index => $bagian)
                                <tr>
                                    <td class="align-middle">
                                        <span class="fw-semibold text-muted">{{ $index + 1 }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="fas fa-building text-primary"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-semibold">{{ $bagian->nama_bagian }}</h6>
                                                <small class="text-muted">{{ $bagian->email ?? 'Email tidak tersedia' }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        <span class="fw-medium">{{ $bagian->pic ?? 'Tidak ada PIC' }}</span>
                                    </td>
                                    <td class="align-middle">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-phone text-muted me-2"></i>
                                            <span>{{ $bagian->no_telp ?? 'Tidak ada telepon' }}</span>
                                        </div>
                                    </td>
                                    <td class="align-middle">
                                        @if(strtolower($bagian->status) == 'aktif')
                                            <span class="badge bg-success-soft text-success fw-medium px-3 py-2">
                                                <i class="fas fa-check-circle me-1"></i>Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-danger-soft text-danger fw-medium px-3 py-2">
                                                <i class="fas fa-times-circle me-1"></i>Tidak Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                        <span class="badge bg-info-soft text-info fw-semibold px-3 py-2">
                                            {{ $bagian->laporan_count ?? 0 }} Aduan
                                        </span>
                                    </td>
                                    <td class="align-middle text-center">
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#detailBagianModal"
                                                    onclick="showDetail({{ $bagian->id }})"
                                                    title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-warning"
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#editBagianModal"
                                                    onclick="editBagian({{ $bagian->id }})"
                                                    title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-outline-danger"
                                                    onclick="deleteBagian({{ $bagian->id }})"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox fs-1 mb-3"></i>
                                            <h5>Belum ada data bagian terkait</h5>
                                            <p>Klik tombol "Tambah Bagian" untuk menambah data pertama</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($bagianTerkait->hasPages())
                <div class="card-footer bg-white border-top">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="text-muted">
                            Menampilkan {{ $bagianTerkait->firstItem() }} - {{ $bagianTerkait->lastItem() }} 
                            dari {{ $bagianTerkait->total() }} data
                        </div>
                        {{ $bagianTerkait->links() }}
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@include('admin.bagian-terkait.modal')
@endsection

@section('scripts')
<script>// Improved form validation script - replace the existing script section

document.addEventListener('DOMContentLoaded', function() {
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('tbody tr');
    
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase();
            
            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                if (text.includes(searchTerm)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    }
});

// Function to clear validation errors
function clearValidationErrors(form) {
    // Remove error classes and messages
    form.querySelectorAll('.is-invalid').forEach(element => {
        element.classList.remove('is-invalid');
    });
    
    form.querySelectorAll('.invalid-feedback').forEach(element => {
        element.remove();
    });
}

// Function to display validation errors
function displayValidationErrors(form, errors) {
    Object.keys(errors).forEach(fieldName => {
        const field = form.querySelector(`[name="${fieldName}"]`);
        if (field) {
            field.classList.add('is-invalid');
            
            // Create error message element
            const errorDiv = document.createElement('div');
            errorDiv.className = 'invalid-feedback';
            errorDiv.textContent = errors[fieldName][0]; // Display first error message
            
            // Insert error message after the field
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        }
    });
}

function showDetail(id) {
    fetch(`/admin/bagian-terkait/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const bagian = data.data;

                document.getElementById('detailNamaBagian').textContent = bagian.nama_bagian;
                document.getElementById('detailPic').textContent = bagian.pic || 'Tidak ada PIC';
                document.getElementById('detailJamOperasional').textContent = bagian.jam_operasional || 'Tidak diatur';
                document.getElementById('detailTelepon').textContent = bagian.no_telp || 'Tidak ada telepon';
                document.getElementById('detailEmail').textContent = bagian.email || 'Tidak ada email';
                document.getElementById('detailStatus').innerHTML = bagian.status == 'aktif' 
                    ? '<span class="badge bg-success">Aktif</span>'
                    : '<span class="badge bg-danger">Tidak Aktif</span>';
                document.getElementById('detailLokasi').textContent = bagian.lokasi || 'Tidak diatur';
                document.getElementById('detailTotalAduan').textContent = `${bagian.laporan_count || 0} Aduan`;

                // ➕ Tambahan untuk tanggal
                document.getElementById('detailCreatedAt').textContent = bagian.created_at 
                    ? new Date(bagian.created_at).toLocaleString('id-ID') 
                    : '-';

                document.getElementById('detailUpdatedAt').textContent = bagian.updated_at 
                    ? new Date(bagian.updated_at).toLocaleString('id-ID') 
                    : '-';

                // Set tombol aksi
                document.getElementById('editDetailBtn').setAttribute('onclick', `editBagian(${bagian.id})`);
                document.getElementById('deleteDetailBtn').setAttribute('onclick', `deleteBagian(${bagian.id})`);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            Swal.fire('Error', 'Gagal memuat detail bagian', 'error');
        });
}


function editBagian(id) {
    // Close detail modal first
    const detailModal = bootstrap.Modal.getInstance(document.getElementById('detailBagianModal'));
    if (detailModal) {
        detailModal.hide();
    }
    
    // Fetch bagian data and populate edit form
    fetch(`/admin/bagian-terkait/${id}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const bagian = data.data;
                const editForm = document.getElementById('editBagianForm');
                
                // Clear any existing validation errors
                clearValidationErrors(editForm);
                
                document.getElementById('editBagianId').value = bagian.id;
                document.getElementById('editNamaBagian').value = bagian.nama_bagian;
                document.getElementById('editPic').value = bagian.pic || '';
                document.getElementById('editJamOperasional').value = bagian.jam_operasional || '';
                document.getElementById('editNoTelp').value = bagian.no_telp || '';
                document.getElementById('editEmail').value = bagian.email || '';
                document.getElementById('editStatus').value = bagian.status;
                document.getElementById('editLokasi').value = bagian.lokasi || '';
                
                // Show edit modal
                const editModal = new bootstrap.Modal(document.getElementById('editBagianModal'));
                document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
                document.body.classList.remove('modal-open');
                document.body.style = '';

                editModal.show();
            }
        });
}

function deleteBagian(id) {
    Swal.fire({
        title: 'Hapus Bagian Terkait?',
        text: 'Data yang dihapus tidak dapat dikembalikan!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#6c757d',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Create form and submit
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/admin/bagian-terkait/${id}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('meta[name="csrf-token"]').content;
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    });
}

// Add Bagian Form submission with improved validation
document.getElementById('addBagianForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Clear previous validation errors
    clearValidationErrors(form);
    
    // Disable submit button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
    
    fetch('/admin/bagian-terkait', {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => Promise.reject(data));
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error!', data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Handle validation errors (422 status)
        if (error.errors) {
            displayValidationErrors(form, error.errors);
            Swal.fire({
                title: 'Periksa Input Anda',
                text: 'Mohon lengkapi field yang masih kosong atau tidak valid',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        } else {
            // Handle other errors (500, network, etc.)
            Swal.fire('Error!', 'Terjadi kesalahan sistem. Silakan coba lagi.', 'error');
        }
    })
    .finally(() => {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Simpan';
    });
});

// Edit Bagian Form submission with improved validation
document.getElementById('editBagianForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const form = this;
    const formData = new FormData(form);
    const bagianId = document.getElementById('editBagianId').value;
    const submitBtn = form.querySelector('button[type="submit"]');
    
    // Clear previous validation errors
    clearValidationErrors(form);
    
    // Disable submit button and show loading
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memperbarui...';
    
    fetch(`/admin/bagian-terkait/${bagianId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
    })
    .then(response => {
        if (!response.ok) {
            return response.json().then(data => Promise.reject(data));
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            Swal.fire({
                title: 'Berhasil!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                location.reload();
            });
        } else {
            Swal.fire('Error!', data.message || 'Terjadi kesalahan', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        
        // Handle validation errors (422 status)
        if (error.errors) {
            displayValidationErrors(form, error.errors);
            Swal.fire({
                title: 'Periksa Input Anda',
                text: 'Mohon lengkapi field yang masih kosong atau tidak valid',
                icon: 'warning',
                confirmButtonText: 'OK'
            });
        } else {
            // Handle other errors (500, network, etc.)
            Swal.fire('Error!', 'Terjadi kesalahan sistem. Silakan coba lagi.', 'error');
        }
    })
    .finally(() => {
        // Re-enable submit button
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-save me-2"></i>Update';
    });
});

// Clear validation errors when user starts typing
document.addEventListener('input', function(e) {
    if (e.target.matches('input, select, textarea')) {
        if (e.target.classList.contains('is-invalid')) {
            e.target.classList.remove('is-invalid');
            
            // Remove associated error message
            const errorDiv = e.target.parentNode.querySelector('.invalid-feedback');
            if (errorDiv) {
                errorDiv.remove();
            }
        }
    }
});

// Clear validation errors when modal is closed
document.addEventListener('hidden.bs.modal', function(e) {
    const forms = e.target.querySelectorAll('form');
    forms.forEach(form => {
        clearValidationErrors(form);
    });
});
</script>
@endsection

@section('styles')
<style>
/* Gradient backgrounds */
.bg-gradient-primary {
    background: linear-gradient(45deg, #0d6efd, #3498db);
}

.bg-gradient-success {
    background: linear-gradient(45deg, #198754, #27ae60);
}

.bg-gradient-warning {
    background: linear-gradient(45deg, #fd7e14, #f39c12);
}

.bg-gradient-info {
    background: linear-gradient(45deg, #0dcaf0, #3498db);
}

/* Soft background colors */
.bg-success-soft {
    background-color: rgba(25, 135, 84, 0.1);
}

.bg-danger-soft {
    background-color: rgba(220, 53, 69, 0.1);
}

.bg-info-soft {
    background-color: rgba(13, 202, 240, 0.1);
}

/* Table styling */
.table-hover tbody tr:hover {
    background-color: rgba(13, 110, 253, 0.05);
}

/* Button group styling */
.btn-group .btn {
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

/* Card styling */
.card {
    border-radius: 12px;
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

/* Badge styling */
.badge {
    font-size: 0.75rem;
    padding: 0.5rem 0.75rem;
    border-radius: 6px;
}

/* Form validation error styles */
.is-invalid {
    border-color: #dc3545 !important;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.is-invalid:focus {
    border-color: #dc3545;
    box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.invalid-feedback {
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #dc3545;
    display: block;
    font-weight: 500;
}

/* Select field error styling */
select.is-invalid {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e"), url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-position: right 0.75rem center, right 2.25rem center;
    background-size: 16px 12px, calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

/* Textarea error styling */
textarea.is-invalid {
    background-position: top calc(0.375em + 0.1875rem) right calc(0.375em + 0.1875rem);
}

/* Form group error animation */
.form-group.has-error {
    animation: shake 0.5s ease-in-out;
}

@keyframes shake {
    0%, 20%, 40%, 60%, 80% {
        transform: translateX(0);
    }
    10%, 30%, 50%, 70%, 90% {
        transform: translateX(-5px);
    }
}

/* Success state styling */
.is-valid {
    border-color: #198754;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%23198754' d='m2.3 6.73.94-.94 1.96 1.96 2.68-2.68.94.94-3.62 3.62z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

.is-valid:focus {
    border-color: #198754;
    box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
}

.valid-feedback {
    width: 100%;
    margin-top: 0.25rem;
    font-size: 0.875rem;
    color: #198754;
    display: block;
}

/* Enhanced form styling */
.form-control:focus,
.form-select:focus {
    border-color: #86b7fe;
    outline: 0;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

/* Modal form enhancements */
.modal-body .form-control,
.modal-body .form-select {
    transition: all 0.3s ease;
}

.modal-body .form-control:hover:not(.is-invalid):not(:focus),
.modal-body .form-select:hover:not(.is-invalid):not(:focus) {
    border-color: #b0b0b0;
}

/* Loading state for submit buttons */
.btn:disabled {
    opacity: 0.65;
    cursor: not-allowed;
}

.btn .fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
@endsection