<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ToDo List App')</title>

    {{-- Bootstrap & Icon --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
            min-height: 100vh;
            font-family: 'Poppins', sans-serif;
        }

        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }

        h2, h3 {
            font-weight: 600;
            color: #0d6efd;
        }

        .alert {
            border-radius: 12px;
            animation: fadeInDown 0.4s ease;
        }

        @keyframes fadeInDown {
            from {opacity: 0; transform: translateY(-10px);}
            to {opacity: 1; transform: translateY(0);}
        }

        /* Auto fade-out untuk alert */
        .alert-auto-hide {
            animation: fadeOut 1s ease forwards;
            animation-delay: 3s;
        }

        @keyframes fadeOut {
            to {opacity: 0; transform: translateY(-10px);}
        }

        footer {
            text-align: center;
            padding: 20px 0;
            color: #6c757d;
            font-size: 0.9rem;
        }

        a {
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold">📝 Aplikasi ToDo List</h2>
            <p class="text-muted">Catat, kelola, dan selesaikan tugasmu dengan gaya ✨</p>
        </div>

        {{-- Alert Global --}}
        @if (session('success'))
            <div class="alert alert-success alert-auto-hide text-center">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-auto-hide text-center">
                <i class="bi bi-x-circle"></i> {{ session('error') }}
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card p-4">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p>© {{ date('Y') }} ToDo App by <strong>Boss Supreme UI/UX</strong>. All rights reserved.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
