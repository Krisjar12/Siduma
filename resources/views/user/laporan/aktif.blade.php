@extends('user.layouts.app')

@section('title', 'Laporan Anda')

@section('content')
<h2>Daftar Laporan Anda</h2>

<table class="table table-bordered table-striped">
    <thead class="table-primary">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Kode Laporan</th>
            <th>Judul</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach($laporan as $key => $l)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $l->created_at->format('d M Y') }}</td>
            <td>{{ $l->kd_laporan }}</td>
            <td>{{ $l->judul_laporan }}</td>
            <td>
                <span class="badge bg-{{ $l->status == 'selesai' ? 'success' : ($l->status == 'checking' ? 'warning' : 'primary') }}">
                    {{ ucfirst($l->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('user.laporan.detail', $l->kd_laporan) }}" class="btn btn-sm btn-info">Detail</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
