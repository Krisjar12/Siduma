<div class="text-center mb-3">
    <i class="{{ $kontributor->badge_icon }} fa-3x"></i>
    <h5 class="mt-2">{{ $kontributor->nama }} ({{ $kontributor->nim }})</h5>
    <p class="text-muted">Peringkat #{{ $kontributor->rank }} - {{ $kontributor->email }}</p>
</div>

<ul class="list-group">
    <li class="list-group-item">Total Aduan: <strong>{{ $kontributor->total_aduan }}</strong></li>
    <li class="list-group-item">Pengaduan: {{ $kontributor->total_pengaduan }}</li>
    <li class="list-group-item">Aspirasi: {{ $kontributor->total_aspirasi }}</li>
</ul>
