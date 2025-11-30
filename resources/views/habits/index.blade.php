@extends('layouts.app')

@section('title', 'Kelola Kebiasaan')

@section('content')

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
  <h1>Daftar Kebiasaan Anda</h1>
  <a href="{{ route('habits.create') }}" class="btn-submit" style="text-decoration: none; padding: 10px 15px;">+ Buat Kebiasaan Baru</a>
</div>

@if($habits->isEmpty())
<div class="alert-error">Anda belum memiliki kebiasaan yang dilacak. Klik tombol di atas untuk memulai!</div>
@else
<table class="habit-table">
  <thead>
    <tr>
      <th>Kebiasaan</th>
      <th style="width: 15%;">Streak</th>
      <th style="width: 25%;">Jadwal</th>
      <th style="width: 20%;">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($habits as $habit)
    <tr>
      <td>
        <strong>{{ $habit->name }}</strong>
        <p style="font-size: 0.9em; color: #7f8c8d;">{{ $habit->description }}</p>
      </td>
      <td>
        <span class="streak-count">{{ $habit->current_streak }}</span> hari
      </td>
      <td>
        {{-- Tampilkan hari yang dipilih --}}
        @if ($habit->recurrence_days)
        @php
        $daysMap = [
        'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 'Thu' => 'Kam',
        'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Min'
        ];
        $displayDays = collect($habit->recurrence_days)->map(fn($day) => $daysMap[$day] ?? $day)->implode(', ');
        @endphp
        <small style="display: block; color: #34495e; font-weight: bold;">{{ $displayDays }}</small>
        @else
        <small style="color: #e74c3c;">Belum diatur</small>
        @endif
      </td>
      <td>
        <a href="{{ route('habits.edit', $habit->id) }}" class="action-btn btn-edit">Edit</a>

        <form action="{{ route('habits.destroy', $habit->id) }}" method="POST" style="display: inline-block;">
          @csrf
          @method('DELETE')
          <button type="submit" class="action-btn btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus kebiasaan ini? Semua riwayat akan hilang.')">Hapus</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
@endif

@endsection