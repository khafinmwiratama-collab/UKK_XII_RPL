@extends('layouts.app')

@section('title', 'Tambah Aspirasi')

@section('content')
<h2>Tambah Aspirasi Baru</h2>

<div class="card" style="max-width: 600px;">
    <form method="POST" action="{{ route('student.store') }}">
        @csrf

        <div class="form-group">
            <label for="category_id">Kategori:</label>
            <select name="category_id" id="category_id" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($categories as $category)
                <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <span style="color: #e74c3c;">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Aspirasi:</label>
            <textarea name="description" id="description" required placeholder="Jelaskan aspirasi Anda..." minlength="10" maxlength="1000"></textarea>
            @error('description')
                <span style="color: #e74c3c;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 10px;">
            <button type="submit" class="btn btn-success">Simpan Aspirasi</button>
            <a href="{{ route('student.aspirations') }}" class="btn btn-primary">Batal</a>
        </div>
    </form>
</div>
@endsection
