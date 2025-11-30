@extends('layouts.app')

@section('title', 'Kalender Riwayat')

@section('content')

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
        <h1 style="font-weight: 700; font-size: 1.8em; color: #2d3436;">
            🗓️ Riwayat Penyelesaian  
            <span style="color: #0984e3;">
                {{ $currentMonth->locale('id')->isoFormat('MMMM YYYY') }}
            </span>
        </h1>

        {{-- Navigasi Bulan --}}
        <div class="calendar-nav">
            <a href="{{ route('calendar.index', ['year' => $prevMonth->year, 'month' => $prevMonth->month]) }}"
               class="calendar-nav-btn">← {{ $prevMonth->locale('id')->isoFormat('MMM') }}</a>

            <a href="{{ route('calendar.index', ['year' => now()->year, 'month' => now()->month]) }}"
               class="calendar-nav-btn calendar-nav-current">Bulan Ini</a>

            <a href="{{ route('calendar.index', ['year' => $nextMonth->year, 'month' => $nextMonth->month]) }}"
               class="calendar-nav-btn">{{ $nextMonth->locale('id')->isoFormat('MMM') }} →</a>
        </div>
    </div>

    <hr style="margin: 15px 0;">

    @if($habits->isEmpty())
        <div class="alert-error" style="margin-top: 20px;">
            Anda harus membuat kebiasaan terlebih dahulu untuk melihat riwayat kalender.
        </div>
    @else

        {{-- Grid Kalender --}}
        <div class="calendar-grid-container">
            
            {{-- Header Hari --}}
            @php
                $dayNames = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
            @endphp

            @foreach ($dayNames as $dayName)
                <div class="calendar-header">{{ $dayName }}</div>
            @endforeach

            {{-- Hitung Struktur Kalender --}}
            @php
                $startDay = $currentMonth->copy()->startOfMonth();
                $startOfWeek = $startDay->dayOfWeekIso - 1;
                $paddingDays = $startOfWeek;
                $endDay = $currentMonth->copy()->endOfMonth()->day;
                $todayDate = now()->toDateString();
            @endphp

            {{-- Kotak Kosong Sebelum Tanggal 1 --}}
            @for ($i = 0; $i < $paddingDays; $i++)
                <div class="calendar-day empty"></div>
            @endfor

            {{-- Loop Tanggal --}}
            @for ($day = 1; $day <= $endDay; $day++)
                @php
                    $date = $currentMonth->copy()->day($day);
                    $dateString = $date->toDateString();
                    $isToday = $dateString === $todayDate;

                    $completionStatus = $completionsByDate[$dateString] ?? ['count' => 0, 'info' => ''];
                    $shortDay = $date->format('D');

                    $dailyTarget = $habits->filter(fn($habit) => in_array($shortDay, $habit->recurrence_days ?? []))->count();
                    $percent = $dailyTarget ? round(($completionStatus['count'] / $dailyTarget) * 100) : 0;

                    // Warna progress
                    if ($dailyTarget == 0) {
                        $color = '#dfe6e9';
                    } elseif ($percent === 100) {
                        $color = '#00b894';
                    } elseif ($percent > 0) {
                        $color = '#fdcb6e';
                    } else {
                        $color = '#d63031';
                    }

                    // Tooltip
                    $tooltipText = $date->locale('id')->isoFormat('D MMMM YYYY') . "\n";
                    if ($dailyTarget == 0) {
                        $tooltipText .= "Tidak ada kebiasaan yang dijadwalkan hari ini.";
                    } else {
                        $tooltipText .= "Target: $dailyTarget kebiasaan.\nSelesai: {$completionStatus['count']} ({$percent}%)";
                        if ($completionStatus['info']) $tooltipText .= "\n--- {$completionStatus['info']}";
                    }
                @endphp

                <div class="calendar-day {{ $isToday ? 'today' : '' }}" style="border-left: 6px solid {{ $color }};" title="{{ $tooltipText }}">
                    <div class="day-number">{{ $day }}</div>

                    @if ($dailyTarget > 0)
                        <div class="day-stats" style="color: {{ $color }};">
                            {{ $completionStatus['count'] }} / {{ $dailyTarget }}
                        </div>
                    @else
                        <div class="day-stats" style="color: #b2bec3; font-size: 0.8em;">Istirahat</div>
                    @endif
                </div>

            @endfor

        </div>

    @endif

@endsection


<style>
    /* NAVIGASI */
    .calendar-nav {
        display: flex;
        gap: 12px;
        align-items: center;
    }
    .calendar-nav-btn {
        padding: 7px 14px;
        border-radius: 8px;
        background: #dfe6e9;
        color: #2d3436;
        font-weight: 600;
        text-decoration: none;
        transition: 0.2s;
        border: 1px solid transparent;
    }
    .calendar-nav-btn:hover {
        background: #b2bec3;
    }
    .calendar-nav-current {
        background: #0984e3 !important;
        color: white !important;
    }

    /* GRID KALENDER */
    .calendar-grid-container {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 12px;
        padding: 20px;
        margin-top: 20px;
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0px 3px 8px rgba(0, 0, 0, 0.09);
    }

    .calendar-header {
        text-align: center;
        font-weight: 700;
        padding: 10px 0;
        background: #ecf0f1;
        border-radius: 6px;
        color: #2c3e50;
    }

    /* HARI */
    .calendar-day {
        background: #f8f9fa;
        border-radius: 8px;
        min-height: 95px;
        padding: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        border: 1px solid #dcdde1;
        transition: 0.2s;
        cursor: pointer;
    }
    .calendar-day:hover {
        background: #ecf0f1;
    }
    .calendar-day.empty {
        background: #fafafa;
        border: none;
        cursor: default;
    }

    .day-number {
        font-size: 1.3em;
        font-weight: 700;
        color: #2d3436;
        margin-bottom: 5px;
    }

    .day-stats {
        font-weight: 600;
    }

    .today {
        background: #fffbe6 !important;
        border: 1px solid #ffeaa7 !important;
    }
</style>
