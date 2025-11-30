@extends('layouts.app')

@section('title', 'Edit Kebiasaan')

@section('content')

<h1>Edit Kebiasaan: {{ $habit->name }}</h1>

@if ($errors->any())
<div class="alert-error" style="margin-bottom: 20px;">
  <strong>Terjadi Kesalahan:</strong>
  <ul>
    @foreach ($errors->all() as $error)
    <li>{{ $error }}</li>
    @endforeach
  </ul>
</div>
@endif

<form action="{{ route('habits.update', $habit->id) }}" method="POST">
  @csrf
  @method('PUT')

  <div class="form-group">
    <label for="name">Nama Kebiasaan <small style="color: red;">*</small></label>
    <input type="text" id="name" name="name" value="{{ old('name', $habit->name) }}" required>
  </div>

  <div class="form-group">
    <label for="description">Deskripsi Singkat (Opsional)</label>
    <textarea id="description" name="description">{{ old('description', $habit->description) }}</textarea>
  </div>

  {{-- FORM PILIHAN HARI PELAKSANAAN --}}
  <div class="form-group">
    <label>Hari Pelaksanaan <small style="color: red;">*</small></label>
    <div style="display: flex; gap: 15px; flex-wrap: wrap; margin-top: 5px; padding: 10px; border: 1px solid #ccc; border-radius: 4px;">
      @php
      $days = [
      'Mon' => 'Senin', 'Tue' => 'Selasa', 'Wed' => 'Rabu',
      'Thu' => 'Kamis', 'Fri' => 'Jumat', 'Sat' => 'Sabtu', 'Sun' => 'Minggu'
      ];
      // Ambil hari yang sudah tersimpan di DB atau gunakan old input jika ada error validasi
      $habitDays = $habit->recurrence_days ?? [];
      $selectedDays = old('recurrence_days', $habitDays);
      @endphp
      @foreach ($days as $key => $name)
      <label style="display: flex; align-items: center; cursor: pointer; font-weight: normal;">
        <input
          type="checkbox"
          name="recurrence_days[]"
          value="{{ $key }}"
          {{ in_array($key, $selectedDays) ? 'checked' : '' }}
          style="margin-right: 5px;">
        {{ $name }}
      </label>
      @endforeach
    </div>
    <small style="color: #7f8c8d;">Pilih hari di mana kebiasaan ini harus dilacak.</small>
  </div>

  <button type="submit" class="btn-submit">Perbarui Kebiasaan</button>
  <a href="{{ route('habits.index') }}" class="action-btn btn-edit">Batal</a>
</form>

@endsection