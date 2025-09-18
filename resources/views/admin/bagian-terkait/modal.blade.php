<!-- resources/views/admin/bagian-terkait/modal.blade.php -->

<!-- Add Bagian Modal -->
<div class="modal fade" id="addBagianModal" tabindex="-1" aria-labelledby="addBagianModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="addBagianModalLabel">
                    <i class="fas fa-plus-circle me-2"></i>Tambah Bagian Terkait
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addBagianForm">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="namaBagian" class="form-label fw-semibold">
                                    <i class="fas fa-building text-primary me-2"></i>Nama Bagian *
                                </label>
                                <input type="text" class="form-control form-control-lg" id="namaBagian" name="nama_bagian" required>
                                <div class="form-text">Masukkan nama bagian yang akan menangani aduan</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="pic" class="form-label fw-semibold">
                                    <i class="fas fa-user text-primary me-2"></i>Person In Charge (PIC)
                                </label>
                                <input type="text" class="form-control form-control-lg" id="pic" name="pic" required>
                                <div class="form-text">Nama penanggung jawab bagian</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="no_telp" class="form-label fw-semibold">
                                    <i class="fas fa-phone text-primary me-2"></i>Nomor Telepon
                                </label>
                                <input type="text" class="form-control form-control-lg" id="no_telp" name="no_telp" required>
                                <div class="form-text">Nomor telepon yang bisa dihubungi</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label fw-semibold">
                                    <i class="fas fa-envelope text-primary me-2"></i>Email
                                </label>
                                <input type="email" class="form-control form-control-lg" id="email" name="email" required>
                                <div class="form-text">Alamat email bagian</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="jamOperasional" class="form-label fw-semibold">
                                    <i class="fas fa-clock text-primary me-2"></i>Jam Operasional
                                </label>
                                <input type="text" class="form-control form-control-lg" id="jamOperasional" name="jam_operasional" placeholder="08:00 - 16:00" required>
                                <div class="form-text">Jam layanan bagian (contoh: 08:00 - 16:00)</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label fw-semibold">
                                    <i class="fas fa-toggle-on text-primary me-2"></i>Status *
                                </label>
                                <select class="form-select form-select-lg" id="status" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Tidak aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="lokasi" class="form-label fw-semibold">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>Lokasi
                        </label>
                        <textarea class="form-control" id="lokasi" name="lokasi" rows="3" placeholder="Alamat lengkap atau lokasi bagian " required></textarea>
                        <div class="form-text">Lokasi atau alamat bagian secara detail</div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Bagian Modal -->
<div class="modal fade" id="editBagianModal" tabindex="-1" aria-labelledby="editBagianModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-white">
                <h5 class="modal-title fw-bold" id="editBagianModalLabel">
                    <i class="fas fa-edit me-2"></i>Edit Bagian Terkait
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editBagianForm">
                <input type="hidden" id="editBagianId" name="id">
                <input type="hidden" name="_method" value="PUT">
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editNamaBagian" class="form-label fw-semibold">
                                    <i class="fas fa-building text-warning me-2"></i>Nama Bagian *
                                </label>
                                <input type="text" class="form-control form-control-lg" id="editNamaBagian" name="nama_bagian" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editPic" class="form-label fw-semibold">
                                    <i class="fas fa-user text-warning me-2"></i>Person In Charge (PIC)
                                </label>
                                <input type="text" class="form-control form-control-lg" id="editPic" name="pic">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editNoTelp" class="form-label fw-semibold">
                                    <i class="fas fa-phone text-warning me-2"></i>Nomor Telepon
                                </label>
                                <input type="text" class="form-control form-control-lg" id="editNoTelp" name="no_telp">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editEmail" class="form-label fw-semibold">
                                    <i class="fas fa-envelope text-warning me-2"></i>Email
                                </label>
                                <input type="email" class="form-control form-control-lg" id="editEmail" name="email">
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editJamOperasional" class="form-label fw-semibold">
                                    <i class="fas fa-clock text-warning me-2"></i>Jam Operasional
                                </label>
                                <input type="text" class="form-control form-control-lg" id="editJamOperasional" name="jam_operasional">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="editStatus" class="form-label fw-semibold">
                                    <i class="fas fa-toggle-on text-warning me-2"></i>Status *
                                </label>
                                <select class="form-select form-select-lg" id="editStatus" name="status" required>
                                    <option value="">Pilih Status</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Tidak Aktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="editLokasi" class="form-label fw-semibold">
                            <i class="fas fa-map-marker-alt text-warning me-2"></i>Lokasi
                        </label>
                        <textarea class="form-control" id="editLokasi" name="lokasi" rows="3" placeholder="Alamat lengkap atau lokasi bagian"></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-lg" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-warning btn-lg text-white">
                        <i class="fas fa-save me-2"></i>Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Detail Bagian Modal -->
<div class="modal fade" id="detailBagianModal" tabindex="-1" aria-labelledby="detailBagianModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title fw-bold" id="detailBagianModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Detail Bagian Terkait
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <!-- Header Info -->
                <div class="bg-light p-4 border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <div class="d-flex align-items-center">
                                <div class="bg-info bg-opacity-15 rounded-circle p-3 me-3">
                                    <i class="fas fa-building text-info fs-4"></i>
                                </div>
                                <div>
                                    <h4 class="mb-1 fw-bold text-dark" id="detailNamaBagian">-</h4>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-envelope me-1"></i>
                                        <span id="detailEmail">-</span>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 text-end">
                            <div id="detailStatus">
                                <span class="badge bg-secondary">-</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detail Information -->
                <div class="p-4">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-muted fw-semibold mb-2">
                                    <i class="fas fa-user text-info me-2"></i>Person In Charge (PIC)
                                </h6>
                                <p class="mb-0 fw-medium" id="detailPic">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-muted fw-semibold mb-2">
                                    <i class="fas fa-phone text-info me-2"></i>Nomor Telepon
                                </h6>
                                <p class="mb-0 fw-medium" id="detailTelepon">-</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-muted fw-semibold mb-2">
                                    <i class="fas fa-clock text-info me-2"></i>Jam Operasional
                                </h6>
                                <p class="mb-0 fw-medium" id="detailJamOperasional">-</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-4">
                                <h6 class="text-muted fw-semibold mb-2">
                                    <i class="fas fa-file-alt text-info me-2"></i>Total Aduan
                                </h6>
                                <p class="mb-0 fw-medium">
                                    <span class="badge bg-info-soft text-info px-3 py-2" id="detailTotalAduan">0 Aduan</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h6 class="text-muted fw-semibold mb-2">
                            <i class="fas fa-map-marker-alt text-info me-2"></i>Lokasi
                        </h6>
                        <p class="mb-0 fw-medium" id="detailLokasi">-</p>
                    </div>

                    <!-- Additional Info Cards -->
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center py-3">
                                    <i class="fas fa-calendar-alt text-muted fs-4 mb-2"></i>
                                    <h6 class="mb-0 text-muted">Dibuat</h6>
                                    <small class="text-muted" id="detailCreatedAt">-</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body text-center py-3">
                                    <i class="fas fa-edit text-muted fs-4 mb-2"></i>
                                    <h6 class="mb-0 text-muted">Terakhir Update</h6>
                                    <small class="text-muted" id="detailUpdatedAt">-</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Tutup
                </button>
                <button type="button" class="btn btn-warning" id="editDetailBtn">
                    <i class="fas fa-edit me-2"></i>Edit
                </button>
                <button type="button" class="btn btn-danger" id="deleteDetailBtn">
                    <i class="fas fa-trash me-2"></i>Hapus
                </button>
            </div>
        </div>
    </div>
</div>