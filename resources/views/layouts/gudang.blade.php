<!DOCTYPE html>
<html>
<head>
    <title>Gudang - Toko Indonesia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
        <div class="container">

            <!-- Logo + Nama -->
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <span class="me-2">🏪</span>
                Toko Indonesia
            </a>

            <!-- Button Login Admin -->
            <div>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm">
                    Login Admin
                </a>
            </div>

        </div>
    </nav>

    <!-- CONTENT -->
    <div class="container py-4">
        @yield('content')
    </div>

</body>
</html>