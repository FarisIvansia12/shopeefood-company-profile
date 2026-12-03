<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | ShopeeFood</title>
    @vite(['resources/css/app.scss', 'resources/js/app.js'])
</head>
<body class="bg-light">
    <main class="container min-vh-100 d-flex align-items-center justify-content-center py-5">
        <div class="card border-0 shadow-sm w-100" style="max-width: 440px">
            <div class="card-body p-4 p-md-5">
                <a class="text-decoration-none fw-bold text-dark" href="{{ route('home') }}">ShopeeFood</a>
                <p class="text-primary text-uppercase fw-bold small mt-4 mb-2">Administrator</p>
                <h1 class="h3 mb-2">Masuk ke dashboard</h1>
                <p class="text-secondary mb-4">Gunakan akun admin untuk mengelola konten website.</p>

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.login.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input class="form-control" id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" id="password" name="password" type="password" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-primary w-100" type="submit">Login</button>
                </form>
                <a class="d-inline-block mt-4 small text-secondary" href="{{ route('home') }}">Kembali ke website</a>
            </div>
        </div>
    </main>
</body>
</html>
