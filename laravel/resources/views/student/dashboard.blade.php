@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<h2>Dashboard Saya</h2>

<div class="stats-grid">
    <div class="stat-card">
        <h3>Total Aspirasi</h3>
        <div class="number">{{ $totalAspirations }}</div>
    </div>
    <div class="stat-card">
        <h3>Sedang Diproses</h3>
        <div class="number" style="color: #f39c12;">{{ $processingAspirations }}</div>
    </div>
    <div class="stat-card">
        <h3>Selesai</h3>
        <div class="number" style="color: #27ae60;">{{ $completedAspirations }}</div>
    </div>
</div>

<div class="card">
    <h2>Aspirasi Terbaru Saya</h2>
    @if(count($recentAspirations) > 0)
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentAspirations as $aspiration)
                <tr>
                    <td>{{ $aspiration->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $aspiration->category->name }}</td>
                    <td>{{ substr($aspiration->description, 0, 30) }}...</td>
                    <td>
                        @if($aspiration->status === 'Menunggu Proses Selesai')
                            <span class="status-badge status-pending">{{ $aspiration->status }}</span>
                        @elseif($aspiration->status === 'Diproses')
                            <span class="status-badge status-processing">{{ $aspiration->status }}</span>
                        @else
                            <span class="status-badge status-completed">{{ $aspiration->status }}</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('student.show', $aspiration) }}" class="btn btn-primary">Lihat Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Anda belum membuat aspirasi apapun.</p>
    @endif

    <a href="{{ route('student.aspirations') }}" class="btn btn-primary" style="margin-top: 20px;">Lihat Semua Aspirasi</a>
    <a href="{{ route('student.create') }}" class="btn btn-success" style="margin-top: 20px;">+ Tambah Aspirasi</a>
</div>
@endsection
