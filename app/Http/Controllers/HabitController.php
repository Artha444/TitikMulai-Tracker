<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Habit;
use App\Models\Completion;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class HabitController extends Controller
{
    /**
     * Menampilkan daftar semua kebiasaan.
     */
    public function index()
    {
        $habits = Auth::user()->habits()->orderBy('id', 'desc')->get();
        return view('habits.index', compact('habits'));
    }

    /**
     * Menampilkan formulir untuk membuat kebiasaan baru.
     */
    public function create()
    {
        return view('habits.create');
    }

    /**
     * Menyimpan kebiasaan baru ke database.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            // Validasi hari: harus berupa array dan minimal 1 hari dipilih
            'recurrence_days' => 'required|array|min:1', 
        ]);

        Habit::create([
            'user_id' => Auth::id(),
            'name' => $request->name,
            'description' => $request->description,
            'recurrence_days' => $request->recurrence_days, // Simpan array hari yang dipilih
            'current_streak' => 0,
        ]);

        return redirect()->route('home')->with('success', 'Kebiasaan berhasil ditambahkan!');
    }

    /**
     * Menampilkan formulir untuk mengedit kebiasaan tertentu.
     */
    public function edit(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Anda tidak diizinkan mengubah kebiasaan ini.');
        }
        return view('habits.edit', compact('habit'));
    }

    /**
     * Memperbarui kebiasaan tertentu di database.
     */
    public function update(Request $request, Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Anda tidak diizinkan mengubah kebiasaan ini.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'recurrence_days' => 'required|array|min:1', 
        ]);

        $habit->update([
            'name' => $request->name,
            'description' => $request->description,
            'recurrence_days' => $request->recurrence_days, // Update array hari yang dipilih
        ]);

        return redirect()->route('habits.index')->with('success', 'Kebiasaan berhasil diperbarui!');
    }

    /**
     * Menghapus kebiasaan tertentu dari database.
     */
    public function destroy(Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Anda tidak diizinkan menghapus kebiasaan ini.');
        }

        // Hapus semua catatan penyelesaian terkait (optional, tergantung relasi database)
        $habit->completions()->delete(); 
        
        $habit->delete();
        return redirect()->route('habits.index')->with('success', 'Kebiasaan berhasil dihapus!');
    }

    /**
     * Menandai kebiasaan sebagai selesai untuk hari ini (Tracking Logic).
     * Route: habits.track (menggunakan method PATCH)
     */
    public function track(Request $request, Habit $habit)
    {
        if ($habit->user_id !== Auth::id()) {
            return redirect()->route('home')->with('error', 'Akses ditolak.');
        }

        $today = Carbon::today();
        
        // Cek apakah kebiasaan sudah ditandai selesai hari ini
        $isCompleted = Completion::where('habit_id', $habit->id)
                                 ->where('completed_date', $today->toDateString())
                                 ->exists();

        if ($isCompleted) {
            // Jika sudah selesai, abaikan atau implementasikan logika undo jika diperlukan
            return redirect()->route('home')->with('error', 'Kebiasaan ini sudah selesai hari ini.');
        }

        // 1. Tambahkan catatan penyelesaian
        Completion::create([
            'habit_id' => $habit->id,
            'completed_date' => $today->toDateString(),
        ]);

        // 2. Perbarui Streak Logic
        $yesterday = $today->copy()->subDay();
        $lastCompletionDate = $habit->last_completed_at ? Carbon::parse($habit->last_completed_at)->startOfDay() : null;

        // Cek apakah completion terakhir adalah kemarin, atau ini adalah completion pertama
        if (!$lastCompletionDate || $lastCompletionDate->equalTo($yesterday) || $lastCompletionDate->lessThan($yesterday)) {
            // Perbarui streak (tambah 1)
            $newStreak = $habit->current_streak + 1;
        } else {
            // Jika ada gap (missed day), tapi karena kita hanya melacak completion,
            // kita anggap jika tidak sama dengan kemarin, streak akan direset oleh logika background.
            // Namun, untuk sementara, kita hanya menambah 1 jika ini adalah completion berurutan.
            $newStreak = $habit->current_streak + 1;
        }

        // Catatan: Logika reset streak yang ketat biasanya dilakukan di background task/Middleware, 
        // tapi kita masukkan penambahan streak di sini.

        $habit->update([
            'current_streak' => $newStreak,
            'last_completed_at' => $today,
        ]);
        
        return redirect()->route('home')->with('success', 'Berhasil! Rantai Anda bertambah panjang!');
    }
}