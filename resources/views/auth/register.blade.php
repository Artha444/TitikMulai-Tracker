<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register | HabitChain</title>
    <style>
        /* Menggunakan CSS yang sama dengan halaman login agar konsisten */
        body { 
            font-family: sans-serif; 
            background-color: #f4f7f6; 
            display: flex; 
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0;
        }
        .auth-container {
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            text-align: center;
        }
        h1 { 
            color: #34495e; 
            margin-bottom: 30px; 
            font-size: 1.8em;
        }
        .form-group { 
            margin-bottom: 20px; 
            text-align: left;
        }
        .form-group label { 
            display: block; 
            margin-bottom: 8px; 
            font-weight: bold; 
            color: #555;
        }
        .form-group input { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            box-sizing: border-box; 
            transition: border-color 0.3s;
        }
        .form-group input:focus {
            border-color: #2ecc71; /* Warna hijau untuk register */
            outline: none;
        }
        .btn-submit { 
            width: 100%;
            background-color: #2ecc71; /* Warna hijau untuk Register */
            color: white; 
            padding: 12px 20px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-size: 1.1em;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn-submit:hover {
            background-color: #27ae60;
        }
        .register-link {
            margin-top: 25px;
            font-size: 0.9em;
            color: #7f8c8d;
        }
        .register-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }
        .alert {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <h1>Daftar ke HabitChain</h1>

        @if($errors->any())
            <div class="alert">
                <p>⚠️ Terdapat kesalahan:</p>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="/register">
            @csrf
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" name="name" id="name" required value="{{ old('name') }}" placeholder="Contoh: Rendi Ahmad">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required value="{{ old('email') }}" placeholder="Masukkan alamat email Anda">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required placeholder="Minimal 8 karakter">
            </div>
            
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation" required placeholder="Ulangi password Anda">
            </div>
            
            <button type="submit" class="btn-submit">Daftar Akun Baru</button>
        </form>
        
        <p class="register-link">
            Sudah punya akun? <a href="/login">Login di sini</a>
        </p>
    </div>
</body>
</html>