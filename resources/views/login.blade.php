<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Login - Perpustakaan</title>
    <link href="css/style.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Animasi Masuk untuk Card (Fade in + Slide Up) */
        .login-card {
            border: none !important;
            border-radius: 20px !important;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            opacity: 0;
            transform: translateY(40px);
            animation: cardEntrance 0.8s cubic-bezier(0.25, 1, 0.5, 1) forwards;
        }

        @keyframes cardEntrance {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Interaksi Input Field */
        .form-group-animated {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-control-custom {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            outline: none;
            transition: all 0.3s ease;
            background: transparent;
        }

        /* Efek fokus input: border berubah, terangkat sedikit, dan glow halus */
        .form-control-custom:focus {
            border-color: #6366f1;
            box-shadow: 0 0 15px rgba(99, 102, 241, 0.2);
            transform: translateY(-2px);
            background: #fff;
        }

        /* Efek interaktif label saat input di-fokuskan */
        .form-label {
            font-weight: 500;
            color: #4a5568;
            transition: color 0.3s ease;
        }
        .form-control-custom:focus + .form-label,
        input:focus ~ .form-label {
            color: #6366f1;
        }

        /* Animasi Super untuk Button Submit */
        .btn-animated {
            background: linear-gradient(45deg, #4f46e5, #7c3aed);
            border: none;
            color: white;
            padding: 12px;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
            position: relative;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            z-index: 1;
        }

        /* Efek Hover Button: Membesar sedikit, shadow menguat, warna bergeser */
        .btn-animated:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.4);
            background: linear-gradient(45deg, #7c3aed, #4f46e5);
            color: #fff;
        }

        /* Efek Click Button (Pressed down) */
        .btn-animated:active {
            transform: translateY(1px) scale(0.98);
        }

        /* Shimmering effect (Kilauan cahaya lewat pada button) */
        .btn-animated::after {
            content: '';
            position: absolute;
            top: 0;
            left: -50%;
            width: 200%;
            height: 100%;
            background: linear-gradient(to right, rgba(255,255,255,0) 0%, rgba(255,255,255,0.3) 50%, rgba(255,255,255,0) 100%);
            transform: skewX(-25deg);
            transition: 0.75s;
            z-index: -1;
        }
        .btn-animated:hover::after {
            left: 125%;
        }

        /* Animasi link pendaftaran */
        .register-link {
            color: #6366f1;
            text-decoration: none;
            display: inline-block;
            position: relative;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        .register-link:hover {
            color: #4f46e5;
        }
        /* Efek garis bawah berjalan (Underline animation) */
        .register-link::after {
            content: '';
            position: absolute;
            width: 100%;
            transform: scaleX(0);
            height: 2px;
            bottom: -2px;
            left: 0;
            background-color: #4f46e5;
            transform-origin: bottom right;
            transition: transform 0.25s ease-out;
        }
        .register-link:hover::after {
            transform: scaleX(1);
            transform-origin: bottom left;
        }
    </style>
</head>

<body>
    <div class="card login-card mx-auto" style="max-width: 400px; width: 90%;">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4 fw-bold" style="color: #2d3748;">Login Perpustakaan</h3>

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form method="POST" action="/simpanLogin" class="login-form">
                @csrf
                <div class="form-group-animated mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control-custom username" id="username" name="username" required autofocus>
                </div>

                <div class="form-group-animated mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control-custom" id="password" name="password" required>
                </div>

                <button type="submit" class="btn btn-animated w-100">Login</button>
                <p class="text-center mt-4 mb-0 text-muted">Belum punya akun? <a href="/register" class="register-link">Daftar di sini</a></p>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>
</body>

</html>
