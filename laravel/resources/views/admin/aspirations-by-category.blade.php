@extends('layouts.app')

@section('title', 'Aspirasi Per Kategori')

@section('content')
<h2>Aspirasi Per Kategori</h2>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>Kategori</th>
                <th>Jumlah Aspirasi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>{{ $category->aspirations_count }}</td>
                <td>
                    <a href="{{ route('admin.aspirations', ['category' => $category->id]) }}" class="btn btn-primary">Lihat Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
