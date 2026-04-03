@extends('layouts.app')

@section('title', 'Progress Aspirasi')

@section('content')
<h2>Progress Aspirasi Saya</h2>

<div class="card">
    <h3>Ringkasan Status</h3>
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Menunggu Diproses</h3>
            <div class="number" style="color: #f39c12;">{{ $statusCounts['pending'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Sedang Diproses</h3>
            <div class="number" style="color: #3498db;">{{ $statusCounts['processing'] }}</div>
        </div>
        <div class="stat-card">
            <h3>Selesai</h3>
            <div class="number" style="color: #27ae60;">{{ $statusCounts['completed'] }}</div>
        </div>
    </div>
</div>

<div class="card">
    <h3>Tingkat Penyelesaian</h3>
    <div style="margin: 30px 0;">
        <div style="background-color: #ecf0f1; border-radius: 4px; height: 30px; overflow: hidden;">
            <div style="background-color: #27ae60; height: 100%; width: {{ $completionRate }}%; transition: width 0.3s; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                {{ round($completionRate) }}%
            </div>
        </div>
        <p style="margin-top: 10px;">{{ $statusCounts['completed'] }} dari {{ $statusCounts['pending'] + $statusCounts['processing'] + $statusCounts['completed'] }} aspirasi telah selesai</p>
    </div>
</div>
@endsection
