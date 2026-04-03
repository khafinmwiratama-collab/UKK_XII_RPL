@extends('layouts.app')

@section('title', 'Statistik Aspirasi')

@section('content')
<h2>Statistik Aspirasi</h2>

<div class="card">
    <h3>Aspirasi Per Kategori</h3>
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($totalByCategory as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->aspirations_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="card">
    <h3>Distribusi Berdasarkan Status</h3>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($statusDistribution as $stat)
            <tr>
                <td>
                    @if($stat->status === 'Menunggu Proses Selesai')
                        <span class="status-badge status-pending">{{ $stat->status }}</span>
                    @elseif($stat->status === 'Diproses')
                        <span class="status-badge status-processing">{{ $stat->status }}</span>
                    @else
                        <span class="status-badge status-completed">{{ $stat->status }}</span>
                    @endif
                </td>
                <td>{{ $stat->count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
