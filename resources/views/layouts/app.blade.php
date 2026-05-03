<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - HMS Warnet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root { --glass-bg: rgba(30, 41, 59, 0.6); }
        body { background: radial-gradient(circle at top right, #1e293b, #0f172a); color: white; min-height: 100vh; }
        .glass-panel { background: var(--glass-bg); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 20px; }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-transparent border-bottom border-secondary border-opacity-25 mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🚀 HMS WARNET</a>
            <div class="ms-auto">
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-primary rounded-pill px-4">Logout</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-outline-primary rounded-pill px-4">Login</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content') </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: "{{ session('success') }}",
            background: '#1e293b',
            color: '#fff',
            confirmButtonColor: '#3b82f6',
            timer: 3000
        });
    @endif

    @if($errors->any())
        Swal.fire({
            icon: 'error',
            title: 'Waduh Error!',
            text: "{{ $errors->first() }}",
            background: '#1e293b',
            color: '#fff',
            confirmButtonColor: '#ef4444'
        });
    @endif
</script>
</body>
</html>