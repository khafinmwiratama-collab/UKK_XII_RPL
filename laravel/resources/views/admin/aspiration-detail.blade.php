@extends('layouts.app')

@section('title', 'Detail Aspirasi')

@section('content')
<h2>Detail Aspirasi</h2>

<div class="card">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 30px;">
        <div>
            <h3>Informasi Aspirasi</h3>
            <p><strong>Siswa:</strong> {{ $aspiration->user->name }}</p>
            <p><strong>Email:</strong> {{ $aspiration->user->email }}</p>
            <p><strong>Kategori:</strong> {{ $aspiration->category->name }}</p>
            <p><strong>Tanggal Pengajuan:</strong> {{ $aspiration->created_at->format('d/m/Y H:i') }}</p>
            <hr>
            <h4>Deskripsi Aspirasi:</h4>
            <p>{{ $aspiration->description }}</p>
        </div>

        <div>
            <h3>Update Status</h3>
            <form method="POST" action="{{ route('admin.update-status', $aspiration) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Status Saat Ini: <span class="status-badge 
                        @if($aspiration->status === 'Menunggu Proses Selesai') status-pending 
                        @elseif($aspiration->status === 'Diproses') status-processing 
                        @else status-completed @endif
                    ">{{ $aspiration->status }}</span></label>
                </div>

                <div class="form-group">
                    <label for="status">Perbarui Status:</label>
                    <select name="status" id="status" required>
                        <option value="Menunggu Proses Selesai" @selected($aspiration->status === 'Menunggu Proses Selesai')>Menunggu Diproses</option>
                        <option value="Diproses" @selected($aspiration->status === 'Diproses')>Sedang Diproses</option>
                        <option value="Selesai" @selected($aspiration->status === 'Selesai')>Selesai</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="admin_notes">Catatan Admin:</label>
                    <textarea name="admin_notes" id="admin_notes" placeholder="Masukkan catatan">{{ $aspiration->admin_notes }}</textarea>
                </div>

                <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            </form>

            @if($aspiration->admin_notes)
                <hr style="margin: 30px 0;">
                <h4>Catatan Admin Sebelumnya:</h4>
                <p>{{ $aspiration->admin_notes }}</p>
            @endif

            @if($aspiration->status === 'Selesai')
                <hr style="margin: 30px 0;">
                <p><strong>Tanggal Selesai:</strong> {{ $aspiration->completed_at->format('d/m/Y H:i') }}</p>
            @endif
        </div>
    </div>
</div>

<div style="margin-top: 20px;">
    <a href="{{ route('admin.aspirations') }}" class="btn btn-primary">← Kembali</a>
</div>
@endsection
