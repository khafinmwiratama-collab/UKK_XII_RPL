@extends('layouts.app')

@section('title', 'Aspirasi Saya')

@section('content')
<h2>Aspirasi Saya</h2>

<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <h3>Daftar Aspirasi</h3>
        <a href="{{ route('student.create') }}" class="btn btn-success">+ Tambah Aspirasi</a>
    </div>

    <form method="GET" action="{{ route('student.aspirations') }}" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <select name="status" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="Menunggu Proses Selesai" @selected(request('status') === 'Menunggu Proses Selesai')>Menunggu Diproses</option>
                <option value="Diproses" @selected(request('status') === 'Diproses')>Sedang Diproses</option>
                <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
            </select>
        </div>
    </form>

    @if(count($aspirations) > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($aspirations as $key => $aspiration)
                <tr>
                    <td>{{ ($aspirations->currentPage() - 1) * $aspirations->perPage() + $key + 1 }}</td>
                    <td>{{ $aspiration->created_at->format('d/m/Y') }}</td>
                    <td>{{ $aspiration->category->name }}</td>
                    <td>{{ substr($aspiration->description, 0, 40) }}...</td>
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
                        <a href="{{ route('student.show', $aspiration) }}" class="btn btn-primary">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $aspirations->links() }}
        </div>
    @else
        <p>Anda belum membuat aspirasi apapun.</p>
        <a href="{{ route('student.create') }}" class="btn btn-success">+ Buat Aspirasi Pertama Anda</a>
    @endif
</div>
@endsection
