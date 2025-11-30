<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habit;
use App\Models\Completion;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Tampilkan dashboard utama (index) dengan ringkasan dan daftar kebiasaan harian.
     */
    public function index()
    {
        $user = Auth::user();

        // Tentukan hari ini dalam format singkat (e.g., 'Mon', 'Tue')
        // Carbon::now() akan menggunakan zona waktu aplikasi/server
        $todayShortDay = now()->format('D');
        $todayDate = now()->toDateString();

        $habits = $user->habits()
            ->orderBy('current_streak', 'desc')
            ->get()
            ->map(function ($habit) use ($todayShortDay, $todayDate) {

                // **FOKUS DI SINI:** Pastikan $habit->recurrence_days adalah array
                $recurrenceDays = $habit->recurrence_days;
                if (!is_array($recurrenceDays)) {
                    // Asumsikan kebiasaan lama yang null/kosong adalah Harian
                    // ATAU gunakan array kosong [] jika Anda ingin memaksa user mengeditnya
                    $recurrenceDays = ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"];
                }

                // 1. Tentukan apakah habit harus dilacak hari ini
                $habit->should_be_tracked_today = in_array($todayShortDay, $recurrenceDays);

                // ... (Logika status completion lainnya sama) ...

                // 2. Cek status penyelesaian HANYA jika habit harus dilacak hari ini
                if ($habit->should_be_tracked_today) {
                    $habit->is_completed_today = DB::table('completions')
                        ->where('habit_id', $habit->id)
                        ->where('completed_date', $todayDate)
                        ->exists();
                } else {
                    // Jika BUKAN hari pelaksanaannya, kita anggap sudah "selesai" (diabaikan)
                    $habit->is_completed_today = true;
                }

                return $habit;
            });

        // 3. Filter kebiasaan yang HARUS dilacak hari ini untuk ditampilkan di daftar tugas dan dihitung metriknya
        $habitsToDisplay = $habits->where('should_be_tracked_today', true);

        // 4. Hitungan Metrik Dashboard
        $totalHabitsCount = $habitsToDisplay->count();
        $completedTodayCount = $habitsToDisplay->where('is_completed_today', true)->count();

        // Hitung Max Streak Global (Streak tertinggi dari SEMUA kebiasaan, terlepas dari hari pelaksanaannya)
        $maxStreak = $habits->max('current_streak') ?? 0;

        // Tentukan Kebiasaan Terbaik (untuk Kartu Motivasi)
        $bestHabit = $habits->sortByDesc('current_streak')->first();

        return view('home', [
            // Kirim hanya habit yang perlu ditampilkan hari ini
            'habits' => $habitsToDisplay,
            'completedTodayCount' => $completedTodayCount,
            'totalHabitsCount' => $totalHabitsCount, // Total habit yang HARUS dilacak hari ini
            'maxStreak' => $maxStreak,
            'bestHabit' => $bestHabit,
        ]);
    }

    /**
     * Tampilkan halaman kalender dengan visualisasi riwayat penyelesaian bulanan.
     */
    public function calendar($year = null, $month = null)
    {
        $user = Auth::user();

        // 1. Tentukan Bulan yang Akan Ditampilkan dari parameter URL
        if ($year && $month) {
            try {
                // Buat objek Carbon dari parameter URL
                $currentMonth = Carbon::createFromDate($year, $month, 1);
            } catch (\Exception $e) {
                $currentMonth = Carbon::now();
            }
        } else {
            $currentMonth = Carbon::now();
        }

        // Hitung bulan sebelumnya dan bulan berikutnya untuk tautan navigasi
        $prevMonth = $currentMonth->copy()->subMonth();
        $nextMonth = $currentMonth->copy()->addMonth();

        // 2. Ambil data habits dan hitung total
        $habits = $user->habits()->get();
        $totalHabits = $habits->count();

        // 3. Ambil data riwayat penyelesaian untuk bulan yang dipilih
        $startOfMonth = $currentMonth->copy()->startOfMonth()->toDateString();
        $endOfMonth = $currentMonth->copy()->endOfMonth()->toDateString();

        // Menggunakan JOIN untuk mengambil tanggal dan nama kebiasaan secara efisien
        $allCompletionsData = DB::table('completions')
            ->join('habits', 'completions.habit_id', '=', 'habits.id')
            ->where('habits.user_id', $user->id)
            ->whereBetween('completed_date', [$startOfMonth, $endOfMonth])
            ->select('completed_date', 'habits.name')
            ->get();

        // Kelompokkan data menjadi array untuk digunakan di tooltip
        $completionsByDate = $allCompletionsData->groupBy('completed_date')
            ->mapWithKeys(function ($items, $date) {
                // Format string untuk atribut title (tanpa \n)
                $habitNames = $items->pluck('name')->toArray();
                $habitListString = implode(", ", $habitNames);
                $infoString = "✅ Selesai: " . $habitListString;

                return [
                    $date => [
                        'count' => count($habitNames),
                        'info' => $infoString,
                    ]
                ];
            });

        return view('calendar.index', [
            'habits' => $habits,
            'currentMonth' => $currentMonth,
            'prevMonth' => $prevMonth,
            'nextMonth' => $nextMonth,
            'completionsByDate' => $completionsByDate,
            'totalHabits' => $totalHabits,
        ]);
    }

    /**
     * Tampilkan halaman Tentang Aplikasi dan Kontak.
     */
    public function about()
    {
        // View 'pages.about' yang baru dibuat
        return view('pages.about');
    }

    public function getDailyCompletions($date)
    {
        $userId = Auth::id();
        $targetDate = Carbon::parse($date);
        $shortDay = $targetDate->format('D'); // e.g., 'Mon', 'Tue'

        // 1. Ambil semua kebiasaan yang dijadwalkan pada hari itu
        $scheduledHabits = Habit::where('user_id', $userId)
            ->get()
            ->filter(function ($habit) use ($shortDay) {
                // Filter hanya kebiasaan yang punya jadwal di hari ini
                return in_array($shortDay, $habit->recurrence_days ?? []);
            });

        $details = $scheduledHabits->map(function ($habit) use ($targetDate) {

            // Cek apakah kebiasaan ini selesai di tanggal target
            $isCompleted = $habit->completions()
                ->whereDate('completed_at', $targetDate)
                ->exists();

            return [
                'id' => $habit->id,
                'name' => $habit->name,
                'is_completed' => $isCompleted,
            ];
        })->values();

        return response()->json([
            'date' => $targetDate->toDateString(),
            'details' => $details,
            'target_count' => $details->count(),
            'completed_count' => $details->where('is_completed', true)->count(),
        ]);
    }
}
