@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<h1>Selamat Datang, {{ Auth::user()->name }}! 👋</h1>

{{-- KALIMAT FUNGSI APLIKASI --}}
<p style="font-size: 1.1em; color: #555; margin-bottom: 20px; text-align: justify;">
  <b>HabitChain</b> adalah aplikasi pelacak kebiasaan yang bertujuan membantu Anda membangun kebiasaan baik setiap hari. <b>Jangan Putus Rantai (Don't Break The Chain)!</b>
</p>

<hr>

{{-- =================================================================
         1. SUMMARY METRICS (GRID)
         Variabel dikirim dari HomeController, hanya menghitung kebiasaan yang relevan hari ini.
         ================================================================= --}}
<h2>Ringkasan Pencapaian Hari Ini</h2>
<div class="summary-grid">

  {{-- Total Kebiasaan Aktif (yang HARUS dilacak hari ini) --}}
  <div class="stat-card">
    <h3>Target Hari Ini</h3>
    <p class="stat-blue">{{ $totalHabitsCount }}</p>
  </div>

  {{-- Streak Tertinggi Global (dari semua kebiasaan, terlepas dari hari ini) --}}
  <div class="stat-card">
    <h3>Streak Tertinggi Global</h3>
    <p class="stat-yellow">{{ $maxStreak }} Hari</p>
  </div>

  {{-- Status Penyelesaian Hari Ini --}}
  <div class="stat-card">
    <h3>Selesai</h3>
    <p class="stat-green">{{ $completedTodayCount }} / {{ $totalHabitsCount }}</p>
  </div>
</div>

<hr>

{{-- =================================================================
         2. BEST HABIT / MOTIVASI
         Variabel: $bestHabit (Objek Habit dengan streak tertinggi)
         ================================================================= --}}
@if($bestHabit && $bestHabit->current_streak > 0)
<h2>Kebiasaan Terbaik Anda Saat Ini:</h2>
<div class="habit-card completed" style="border-left: 5px solid #3498db; background-color: #f0f8ff;">
  <div>
    <h3 style="color: #3498db;">{{ $bestHabit->name }}</h3>
    <p>Streak yang sedang berjalan: <span class="streak-count stat-blue" style="font-size: 1.5em;">{{ $bestHabit->current_streak }}</span> hari 🔥</p>
    <p style="font-size: 0.9em; color: #7f8c8d;">Pertahankan rantai ini, jadikan kebiasaan permanen!</p>
  </div>
  <a href="{{ route('habits.index') }}" class="action-btn btn-edit">Kelola Kebiasaan</a>
</div>
<hr>
@endif


{{-- =================================================================
         3. DAFTAR KEBIASAAN HARI INI
         Variabel $habits hanya berisi kebiasaan yang harus dilacak hari ini (sudah difilter di Controller)
         ================================================================= --}}
<h2>Tugas Harian ({{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd') }})</h2>

@if($habits->isEmpty() && $totalHabitsCount > 0)
{{-- Kondisi ini tercapai jika user punya habit, tapi tidak ada yang harus dilacak hari ini --}}
<div class="alert-success">Selamat! Tidak ada kebiasaan yang harus dilacak hari ini. Nikmati istirahat Anda.</div>
@elseif($totalHabitsCount == 0)
{{-- Kondisi ini tercapai jika user belum punya habit sama sekali --}}
<div class="alert-error">Anda belum memiliki kebiasaan yang dilacak. Silakan <a href="{{ route('habits.index') }}">buat kebiasaan baru</a>!</div>
@else
<div class="habit-list">
  @foreach ($habits as $habit)
  @php
  $isCompleted = $habit->is_completed_today;
  $cardClass = $isCompleted ? 'completed' : 'pending';
  $buttonClass = $isCompleted ? 'disabled' : 'complete-btn';
  $buttonText = $isCompleted ? 'Sudah Selesai ✅' : 'Tandai Selesai';
  @endphp

  <div class="habit-card {{ $cardClass }}">
    <div>
      <h3>{{ $habit->name }}</h3>
      <p>Streak: <span class="streak-count">{{ $habit->current_streak }}</span> hari</p>
      <p style="font-size: 0.8em; color: #7f8c8d;">
        Terakhir selesai:
        {{
                                $habit->last_completed_at 
                                ? \Carbon\Carbon::parse($habit->last_completed_at)->locale('id')->isoFormat('D MMMM YYYY') 
                                : 'Belum pernah' 
                            }}
      </p>
    </div>
    {{-- Form untuk melacak penyelesaian --}}
    <form action="{{ route('habits.track', $habit->id) }}" method="POST">
      @csrf
      @method('PATCH')
      <button type="submit" class="action-btn {{ $buttonClass }}" {{ $isCompleted ? 'disabled' : '' }}>
        {{ $buttonText }}
      </button>
    </form>
  </div>
  @endforeach
</div>
@endif

<hr>

<h2>Aksi Cepat</h2>
<a href="{{ route('calendar.index') }}" class="action-btn stat-blue" style="display: inline-block; padding: 10px 20px; text-decoration: none; color: white; background-color: #3498db;">
  Lihat Kalender Riwayat 🗓️
</a>

@endsection