<!DOCTYPE html>
<html>
<head>
    <title>Admin - Toko Indonesia</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background-color:#f4f6f9;">

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Toko Indonesia - Admin</span>
    <a href="{{ route('logout') }}" class="btn btn-danger btn-sm">Logout</a>
</nav>

<div class="container mt-4">
    @yield('content')
</div>

</body>
</html>