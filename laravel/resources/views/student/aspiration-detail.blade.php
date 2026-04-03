@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
<h2>Detail Aspirasi</h2>

<div class="card">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div>
            <h3>Informasi Aspirasi</h3>
            <p><strong>Kategori:</strong> {{ $aspiration->category->name }}</p>
            <p><strong>Tanggal Pengajuan:</strong> {{ $aspiration->created_at->format('d/m/Y H:i') }}</p>
            <p><strong>Status:</strong> 
                @if($aspiration->status === 'Menunggu Proses Selesai')
                    <span class="status-badge status-pending">{{ $aspiration->status }}</span>
                @elseif($aspiration->status === 'Diproses')
                    <span class="status-badge status-processing">{{ $aspiration->status }}</span>
                @else
                    <span class="status-badge status-completed">{{ $aspiration->status }}</span>
                @endif
            </p>
            <hr>
            <h4>Deskripsi Aspirasi:</h4>
            <p>{{ $aspiration->description }}</p>
        </div>

        <div>
            <h3>Informasi Pemrosesan</h3>
            @if($aspiration->admin_notes)
                <h4>Catatan dari Admin:</h4>
                <p>{{ $aspiration->admin_notes }}</p>
            @else
                <p><em>Belum ada catatan dari admin.</em></p>
            @endif

            @if($aspiration->status === 'Selesai')
                <hr>
                <p><strong>Tanggal Selesai:</strong> {{ $aspiration->completed_at->format('d/m/Y H:i') }}</p>
            @endif
        </div>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('student.aspirations') }}" class="btn btn-primary">← Kembali</a>
</div>
@endsection
