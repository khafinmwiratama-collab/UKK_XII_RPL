@extends('layouts.app')

@section('title', 'Daftar Aspirasi')

@section('content')
<h2>Daftar Aspirasi</h2>

<div class="card">
    <h3>Filter Aspirasi</h3>
    <form method="GET" action="{{ route('admin.aspirations') }}" style="display: flex; gap: 10px; margin-bottom: 20px;">
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <select name="status" onchange="this.form.submit()">
                <option value="">-- Semua Status --</option>
                <option value="Menunggu Proses Selesai" @selected(request('status') === 'Menunggu Proses Selesai')>Menunggu Diproses</option>
                <option value="Diproses" @selected(request('status') === 'Diproses')>Sedang Diproses</option>
                <option value="Selesai" @selected(request('status') === 'Selesai')>Selesai</option>
            </select>
        </div>
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <select name="category" onchange="this.form.submit()">
                <option value="">-- Semua Kategori --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
    </form>
</div>

<div class="card">
    @if(count($aspirations) > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Siswa</th>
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
                    <td>{{ $aspiration->user->name }}</td>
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
                        <a href="{{ route('admin.show', $aspiration) }}" class="btn btn-primary">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $aspirations->links() }}
        </div>
    @else
        <p>Tidak ada aspirasi yang ditemukan.</p>
    @endif
</div>
@endsection
