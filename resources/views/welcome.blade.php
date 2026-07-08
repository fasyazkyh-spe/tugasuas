<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sistem Pendaftaran Klinik</title>

    @vite(['resources/sass/app.scss','resources/js/app.js'])
</head>
<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center vh-100">

        <div class="col-md-8">

            <div class="card shadow-lg border-0 rounded-4">

                <div class="card-body text-center p-5">

                    <h1 class="display-4 mb-3">
                        🏥
                    </h1>

                    <h2 class="fw-bold text-success">
                        Sistem Pendaftaran Klinik
                    </h2>

                    <p class="text-muted fs-5 mt-3">
                        Selamat datang di aplikasi pendaftaran pasien secara online.
                    </p>

                    <hr>

                    <div class="mt-4">

                        <a href="{{ route('login') }}"
                           class="btn btn-success btn-lg rounded-pill px-4">

                            🔐 Login

                        </a>

                        <a href="{{ route('register') }}"
                           class="btn btn-outline-success btn-lg rounded-pill px-4 ms-2">

                            📝 Register

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</body>
</html>