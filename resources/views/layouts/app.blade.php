<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Habit Tracker | @yield('title')</title>
  <style>
    /* =================================================================
           Gaya Global & Sticky Footer (Diperbarui)
           ================================================================= */
    body {
      margin: 0;
      font-family: 'Inter', sans-serif; /* Ganti font agar lebih modern */
      background-color: #f7f9fc; /* Background lebih cerah */
      color: #333;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .main-content-wrapper {
      flex-grow: 1;
    }

    .container {
      max-width: 1000px; /* Lebar ditingkatkan */
      margin: 30px auto;
      padding: 30px;
      background-color: #ffffff;
      border-radius: 12px;
      box-shadow: 0 10px 30px rgba(44, 62, 80, 0.08); /* Shadow yang lebih lembut */
    }

    /* Alert Messages */
    .alert-success {
      background-color: #e8f8f5;
      color: #1abc9c; /* Hijau cerah */
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #1abc9c;
    }

    .alert-error {
      background-color: #fdeaea;
      color: #e74c3c; /* Merah tegas */
      padding: 15px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #e74c3c;
    }

    /* =================================================================
           NAVBAR (Diperbarui)
           ================================================================= */
    .navbar {
      background-color: #2c3e50; /* Darker blue/gray */
      padding: 15px 50px;
      color: white;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-shrink: 0;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
    }

    .navbar a {
      color: white;
      text-decoration: none;
      margin-left: 15px;
      font-weight: 500;
      padding: 8px 12px;
      border-radius: 6px;
      transition: background-color 0.3s, color 0.3s;
      border: 1px solid transparent;
    }

    .navbar a:hover {
      background-color: #34495e;
      border-color: #34495e;
    }

    /* =================================================================
           AVATAR DROPDOWN (Penyempurnaan Tampilan)
           ================================================================= */
    .dropdown-container {
      position: relative;
      display: inline-block;
      margin-left: 20px;
    }

    .avatar {
      height: 40px;
      width: 40px;
      background-color: #3498db; /* Biru Primer */
      color: white;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      cursor: pointer;
      font-size: 1.2em;
      border: 3px solid rgba(255, 255, 255, 0.8);
      transition: all 0.2s;
    }
    
    .avatar:hover {
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(52, 152, 219, 0.5);
    }

    .dropdown-menu {
      position: absolute;
      top: 55px;
      right: 0;
      background-color: white;
      min-width: 250px;
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.3);
      border-radius: 8px;
      z-index: 1000;
      overflow: hidden;
      display: none;
      transform-origin: top right;
      animation: fadeIn 0.3s ease-out;
    }

    .dropdown-menu.show {
      display: block;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.9); }
        to { opacity: 1; transform: scale(1); }
    }

    .dropdown-header {
      padding: 15px;
      background-color: #ecf0f1;
      border-bottom: 1px solid #dcdfe4;
    }

    .dropdown-header strong {
      display: block;
      color: #2c3e50;
      font-size: 1.1em;
      margin-bottom: 3px;
    }

    .dropdown-header small {
      color: #7f8c8d;
      font-size: 0.9em;
    }

    .dropdown-item {
      padding: 12px 15px;
      color: #333;
      text-decoration: none;
      display: block;
      transition: background-color 0.15s;
    }

    .dropdown-item:hover {
      background-color: #f5f5f5;
    }
    
    /* Tombol Logout di Dropdown */
    .dropdown-menu button {
        border: none;
        background: none;
        width: 100%;
        text-align: left;
        cursor: pointer;
    }
    .dropdown-menu button:hover {
        background-color: #f5f5f5;
    }


    /* =================================================================
           Gaya Form & Tombol (Diperbarui)
           ================================================================= */
    .form-group {
      margin-bottom: 20px;
    }

    .form-group label {
      display: block;
      margin-bottom: 8px;
      font-weight: 600;
      color: #34495e;
    }

    .form-group input,
    .form-group textarea {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 6px;
      box-sizing: border-box;
      transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.2);
        outline: none;
    }

    .btn-submit {
      background-color: #1abc9c; /* Hijau Primary */
      color: white;
      padding: 12px 25px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s;
    }
    
    .btn-submit:hover {
        background-color: #16a085;
    }

    /* =================================================================
           Gaya Habit Cards & List
           ================================================================= */
    .habit-list {
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .habit-card {
      padding: 20px;
      border-radius: 8px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border: 1px solid #e0e0e0;
      transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .habit-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .completed {
      background-color: #f0fff4; /* Sangat cerah */
      border-left: 5px solid #2ecc71;
    }

    .pending {
      background-color: #fff8f5; /* Background oranye/merah muda */
      border-left: 5px solid #e67e22; /* Oranye tegas */
    }

    .streak-count {
      font-size: 1.5em;
      font-weight: 700;
      color: #f1c40f; /* Kuning Emas */
    }
    
    .action-btn {
      padding: 10px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
      font-weight: 600;
      transition: background-color 0.2s;
      text-decoration: none;
      display: inline-block; /* Agar padding berfungsi pada tag A */
      text-align: center;
    }

    .complete-btn {
      background-color: #2ecc71;
      color: white;
    }
    
    .complete-btn:hover {
        background-color: #27ae60;
    }

    .disabled {
      background-color: #bdc3c7;
      color: #fff;
      cursor: not-allowed;
    }

    .btn-delete {
      background-color: #e74c3c;
      color: white;
    }
    
    .btn-delete:hover {
        background-color: #c0392b;
    }

    .btn-edit {
      background-color: #3498db;
      color: white;
      margin-right: 5px;
    }
    
    .btn-edit:hover {
        background-color: #2980b9;
    }

    /* Gaya Tabel (Index Kebiasaan) */
    .habit-table {
      width: 100%;
      border-collapse: separate; /* Untuk border-radius di cell */
      border-spacing: 0;
      margin-top: 20px;
      overflow: hidden; /* Penting untuk rounded corners */
      border-radius: 8px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
    }

    .habit-table th,
    .habit-table td {
      padding: 15px;
      border-bottom: 1px solid #f0f0f0;
      text-align: left;
    }

    .habit-table th {
      background-color: #ecf0f1;
      font-weight: 600;
      color: #34495e;
    }

    .habit-table tr:last-child td {
        border-bottom: none;
    }
    
    /* =================================================================
           Gaya Dashboard Metrics (Tetap Sama, namun menyesuaikan font)
           ================================================================= */
    .summary-grid {
      display: flex;
      gap: 20px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }

    .stat-card {
      flex: 1;
      min-width: 200px;
      padding: 25px;
      background-color: white;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.05);
      border: 1px solid #ebebeb;
      text-align: center;
    }

    .stat-card h3 {
      margin-top: 0;
      font-size: 0.9em;
      color: #95a5a6;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .stat-card p {
      margin: 5px 0 0;
      font-size: 2.5em;
      font-weight: 800;
    }

    .stat-green { color: #2ecc71; }
    .stat-yellow { color: #f39c12; }
    .stat-blue { color: #3498db; }
    
    /* =================================================================
           Gaya Kalender (Diperbarui untuk Kalender Baru)
           ================================================================= */
    .calendar-grid-container {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 8px;
        margin-top: 20px;
    }
    .calendar-header {
        font-weight: 600;
        text-align: center;
        padding: 10px 0;
        background-color: #ecf0f1;
        border-radius: 4px;
        color: #34495e;
        font-size: 0.9em;
    }
    .calendar-day {
        min-height: 90px;
        padding: 8px;
        background-color: #ffffff;
        border-radius: 6px;
        display: flex;
        flex-direction: column;
        align-items: center;
        cursor: default; 
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        border: 1px solid #eee;
    }
    .calendar-day .day-number {
        font-size: 1.1em;
        font-weight: 700;
        margin-bottom: 5px;
        color: #2c3e50;
    }
    .calendar-day.today {
        background-color: #fffbe6; 
        border: 2px solid #f1c40f;
    }
    .calendar-day.empty {
        background-color: #f7f9fc;
        border: none;
        box-shadow: none;
    }
    .day-stats {
        font-size: 0.9em;
        font-weight: 500;
        margin-top: auto; /* Mendorong statistik ke bawah */
    }
    .calendar-nav {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    
    /* =================================================================
           Gaya Footer
           ================================================================= */
    .footer {
      text-align: center;
      padding: 20px;
      margin-top: auto;
      border-top: 1px solid #e0e0e0;
      color: #7f8c8d;
      font-size: 0.9em;
      background-color: #f7f9fc;
      flex-shrink: 0;
    }

  </style>
</head>

<body>

  {{-- =================================================================
         NAVBAR (Menggunakan struktur Auth bawaan Laravel)
         ================================================================= --}}
  <div class="navbar">
    <div class="logo" style="font-size: 1.6em; font-weight: 700;">
      HabitChain 🔗
    </div>
    <div class="nav-links">
      @guest
          {{-- Tautan untuk tamu/belum login (jika diperlukan) --}}
          <a href="{{ route('login') }}">Login</a>
          <a href="{{ route('register') }}">Register</a>
      @else
          <a href="{{ route('home') }}">Dashboard</a>
          <a href="{{ route('habits.index') }}">Kelola Kebiasaan</a>
          <a href="{{ route('calendar.index') }}">Kalender Riwayat</a>
          <a href="{{ route('pages.about') }}">Tentang Aplikasi</a>

          {{-- AVATAR DROPDOWN --}}
          <div class="dropdown-container">
            <div class="avatar" id="avatarButton">
              {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>

            <div class="dropdown-menu" id="dropdownMenu">
              <div class="dropdown-header">
                <strong>{{ Auth::user()->name }}</strong>
                <small>{{ Auth::user()->email }}</small>
              </div>

              {{-- Tombol Logout --}}
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="dropdown-item" style="width: 100%; text-align: left;">
                  Logout
                </button>
              </form>
            </div>
          </div>
      @endguest
    </div>
  </div>

  {{-- =================================================================
         KONTEN UTAMA (FLEX-GROW: 1)
         ================================================================= --}}
  <div class="main-content-wrapper">
    
    <div class="container">
      {{-- Alert Messages (Penting: harus ada di atas @yield('content') jika ingin di dalam container) --}}
      @if(session('success'))
      <div class="alert-success">{{ session('success') }}</div>
      @endif
      @if(session('error'))
      <div class="alert-error">{{ session('error') }}</div>
      @endif
      
      @yield('content')
    </div>
  </div>

  {{-- =================================================================
         FOOTER (STICKY)
         ================================================================= --}}
  <footer class="footer">
    &copy; {{ date('Y') }} **HabitChain**. Dibuat dengan Laravel.
  </footer>

  {{-- =================================================================
         JAVASCRIPT
         ================================================================= --}}
  <script>
    const avatarButton = document.getElementById('avatarButton');
    const dropdownMenu = document.getElementById('dropdownMenu');

    // Fungsi untuk toggle (buka/tutup) dropdown
    avatarButton.addEventListener('click', () => {
      dropdownMenu.classList.toggle('show');
    });

    // Menutup dropdown jika user mengklik di luar menu
    document.addEventListener('click', (event) => {
      if (!dropdownMenu.contains(event.target) && event.target !== avatarButton) {
        dropdownMenu.classList.remove('show');
      }
    });
  </script>
</body>

</html>