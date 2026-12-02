
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | TOKO INDONESIA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: #f4f7fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 850px;
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.06);
        }

        .login-form {
            padding: 55px 45px;
        }

        .login-image {
            background: #eaf2fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .login-image img {
            width: 100%;
            max-width: 230px;
            object-fit: contain;
        }

        .brand {
            color: #1d4e89;
            font-size: 24px;
            font-weight: 700;
        }

        .login-title {
            font-size: 27px;
            font-weight: 700;
            color: #26364a;
            margin-top: 35px;
        }

        .login-description {
            color: #8994a3;
            font-size: 14px;
            margin-bottom: 30px;
        }

        .form-label {
            font-size: 13px;
            font-weight: 600;
            color: #34445a;
        }

        .form-control {
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #dce3ec;
            font-size: 14px;
        }

        .form-control:focus {
            border-color: #367ed0;
            box-shadow: 0 0 0 3px rgba(54, 126, 208, 0.1);
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background: #2569b5;
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 12px;
        }

        .btn-login:hover {
            background: #19599e;
            color: white;
        }

        .footer {
            color: #a0aab7;
            font-size: 11px;
            margin-top: 35px;
            text-align: center;
        }

        @media (max-width: 768px) {
            .login-image {
                display: none;
            }

            .login-form {
                padding: 40px 30px;
            }
        }
    </style>
</head>

<body>

    <div class="login-card row g-0">

        <!-- FORM LOGIN -->
        <div class="col-md-100 login-form">

            <div class="brand">
                TOKO INDONESIA.
            </div>

            <h2 class="login-title">Selamat Datang</h2>

            <p class="login-description">
                Silakan login untuk melanjutkan ke sistem.
            </p>

            <!-- PESAN SUKSES -->
            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <!-- PESAN ERROR -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- EMAIL -->
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-control"
                        placeholder="Masukkan email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <!-- PASSWORD -->
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <!-- BUTTON -->
                <button type="submit" class="btn btn-login">
                    Masuk
                </button>
            </form>

            <div class="footer">
                &copy; {{ date('Y') }} TOKO INDONESIA. All Rights Reserved.
            </div>

        </div>
    </div>

</body>
</html>
