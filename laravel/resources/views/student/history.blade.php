@extends('layouts.app')

@section('title', 'Riwayat Aspirasi')

@section('content')
<h2>Riwayat Aspirasi yang Selesai</h2>

<div class="card">
    @if(count($completedAspirations) > 0)
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Pengajuan</th>
                    <th>Tanggal Selesai</th>
                    <th>Kategori</th>
                    <th>Deskripsi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($completedAspirations as $key => $aspiration)
                <tr>
                    <td>{{ ($completedAspirations->currentPage() - 1) * $completedAspirations->perPage() + $key + 1 }}</td>
                    <td>{{ $aspiration->created_at->format('d/m/Y') }}</td>
                    <td>{{ $aspiration->completed_at->format('d/m/Y') }}</td>
                    <td>{{ $aspiration->category->name }}</td>
                    <td>{{ substr($aspiration->description, 0, 40) }}...</td>
                    <td>
                        <a href="{{ route('student.show', $aspiration) }}" class="btn btn-primary">Detail</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination">
            {{ $completedAspirations->links() }}
        </div>
    @else
        <p>Anda belum memiliki aspirasi yang selesai.</p>
    @endif
</div>
@endsection
