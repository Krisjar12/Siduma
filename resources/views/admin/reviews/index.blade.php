@extends('admin.layouts.app')
@section('page-title', 'Review Pengguna')
@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Data Review Laporan</h3>
                </div>
               
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    @if($reviews->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead class="bg-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Kode Laporan</th>
                                        <th>Judul</th>
                                        <th>Nama Pelapor</th>
                                        
                                        <th>Rating</th>
                                        <th>Komentar</th>
                                        <th>Tanggal Review</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($reviews as $review)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration + ($reviews->currentPage() - 1) * $reviews->perPage() }}</td>
                                        <td><strong class="text-primary">{{ $review->kd_laporan }}</strong></td>
                                        <td>{{ Str::limit($review->judul_laporan, 40) }}</td>
                                        <td>{{ $review->nama_display }}</td>
                                        
                                        <td class="text-center">
                                            <div class="rating-stars">
                                                @for($i = 1; $i <= 5; $i++)
                                                    @if($i <= $review->rating)
                                                        <i class="fas fa-star text-warning"></i>
                                                    @else
                                                        <i class="far fa-star text-muted"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <small class="d-block text-muted mt-1">({{ $review->rating }}/5)</small>
                                        </td>
                                        <td>
                                            @if($review->komentar)
                                                <span class="text-wrap">{{ Str::limit($review->komentar, 50) }}</span>
                                            @else
                                                <em class="text-muted">Tidak ada komentar</em>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <small>{{ $review->updated_at->format('d/m/Y') }}</small><br>
                                            <small class="text-muted">{{ $review->updated_at->format('H:i') }}</small>
                                        </td>
                                        <td class="text-center">
                                            <!-- Simple form tanpa modal dulu buat testing -->
                                            <form method="POST" action="{{ route('admin.reviews.destroy', $review->id) }}" 
                                                  style="display:inline;" 
                                                  onsubmit="return confirm('Yakin hapus review untuk laporan {{ $review->kd_laporan }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus Review">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                       
                        <div class="mt-3 d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted">
                                    Menampilkan {{ $reviews->firstItem() ?? 0 }} - {{ $reviews->lastItem() ?? 0 }} 
                                    dari {{ $reviews->total() }} review
                                </small>
                            </div>
                            <div>
                                {{ $reviews->links() }}
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-star fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum Ada Review</h5>
                            <p class="text-muted">Belum ada review yang diberikan untuk laporan apapun.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="deleteConfirmModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteConfirmModalLabel">
                    <i class="fas fa-exclamation-triangle mr-2"></i>Konfirmasi Hapus Review
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <i class="fas fa-trash-alt fa-3x text-danger"></i>
                </div>
                <p id="deleteMessage" class="text-center mb-3">Apakah Anda yakin ingin menghapus review ini?</p>
                <div class="alert alert-info">
                    <small>
                        <i class="fas fa-info-circle mr-1"></i>
                        <strong>Catatan:</strong> Review akan dihapus permanen, tetapi data laporan tetap tersimpan.
                    </small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                    <i class="fas fa-times mr-1"></i>Batal
                </button>
                <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                    <i class="fas fa-trash mr-1"></i>Ya, Hapus Review
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Form hidden untuk hapus review -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

@push('scripts')
<script>
$(document).ready(function() {
    console.log('Review page loaded - Simple form version');
});
</script>
@endpush
@endsection