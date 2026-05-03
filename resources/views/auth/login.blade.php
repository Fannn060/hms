<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Warnet HMS</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            /* Background gelap dengan aksen biru/ungu ala gaming */
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        /* Lingkaran cahaya di background biar nggak sepi */
        .glow-circle {
            position: absolute;
            width: 300px;
            height: 300px;
            background: #3b82f6;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.3;
            top: -50px;
            left: -50px;
            z-index: 0;
        }
        .glow-circle-2 {
            position: absolute;
            width: 250px;
            height: 250px;
            background: #8b5cf6;
            border-radius: 50%;
            filter: blur(90px);
            opacity: 0.2;
            bottom: -50px;
            right: -50px;
            z-index: 0;
        }

        /* Kotak Login Transparan */
        .glass-login {
            background: rgba(30, 41, 59, 0.6);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            padding: 3rem;
            width: 100%;
            max-width: 450px;
            position: relative;
            z-index: 1;
        }

        /* Form Input Custom */
        .form-control-custom {
            background: rgba(15, 23, 42, 0.6);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: white;
            border-radius: 10px;
            padding: 12px 15px 12px 45px;
            transition: all 0.3s;
        }
        .form-control-custom:focus {
            background: rgba(15, 23, 42, 0.8);
            border-color: #3b82f6;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
            color: white;
        }

        /* Ikon di dalam input */
        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .btn-neon {
            background: linear-gradient(45deg, #2563eb, #3b82f6);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            letter-spacing: 1px;
            transition: 0.3s;
            box-shadow: 0 0 15px rgba(59, 130, 246, 0.4);
        }
        .btn-neon:hover {
            transform: translateY(-2px);
            box-shadow: 0 0 25px rgba(59, 130, 246, 0.7);
            color: white;
        }
    </style>
</head>
<body>

    <div class="glow-circle"></div>
    <div class="glow-circle-2"></div>

    <div class="glass-login text-center">
        <h2 class="fw-bold mb-1 text-uppercase" style="letter-spacing: 2px;">
            <span style="color: #3b82f6;">Warnet</span> HMS
        </h2>
        <p class="text-secondary mb-4 small">Masuk untuk memulai sesi permainanmu</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small border-0" style="background: rgba(220, 53, 69, 0.2); color: #ff6b6b;">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
            @csrf <div class="position-relative mb-3 text-start">
                <i class="bi bi-envelope input-icon"></i>
                <input type="email" name="email" class="form-control form-control-custom" placeholder="Email Akun" required>
            </div>

            <div class="position-relative mb-4 text-start">
                <i class="bi bi-lock input-icon"></i>
                <input type="password" name="password" class="form-control form-control-custom" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-neon w-100 text-uppercase">
                Login <i class="bi bi-box-arrow-in-right ms-1"></i>
            </button>
        </form>

        <div class="mt-4 pt-3 border-top border-secondary border-opacity-25">
            <small class="text-secondary">Belum punya akun Member?</small><br>
            <a href="#" class="text-decoration-none" style="color: #3b82f6;">Daftar di Kasir sekarang!</a>
        </div>
    </div>

</body>
</html>