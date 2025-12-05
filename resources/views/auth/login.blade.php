<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - ONEE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #e0eafc 0%, #cfdef3 100%);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            min-height: 100vh;
        }
        .navbar-login {
            background: rgba(255,255,255,0.85);
            border-bottom: 1px solid #e9ecef;
            box-shadow: 0 2px 10px rgba(0,0,0,0.04);
            padding: 0.5rem 0;
            backdrop-filter: blur(8px);
        }
        .navbar-login .navbar-brand {
            font-weight: 700;
            color: #0057d9;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-login .navbar-brand img {
            height: 36px;
            width: auto;
        }
        .navbar-login .btn-outline-primary {
            border-radius: 20px;
            font-weight: 600;
        }
        .login-main {
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-split-card {
            display: flex;
            background: rgba(255,255,255,0.95);
            border-radius: 32px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.10);
            max-width: 700px;
            width: 100%;
            overflow: hidden;
        }
        .login-illustration-split {
            flex: 1.1;
            background: linear-gradient(135deg, #cce7ff, #eaf6ff);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1.5rem;
        }
        .login-illustration-split img {
            width: 110px;
            height: 110px;
            object-fit: contain;
            margin-bottom: 1.5rem;
        }
        .login-illustration-split .brand-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #0057d9;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }
        .login-illustration-split .desc {
            color: #0070f3;
            font-size: 1.1rem;
            font-weight: 500;
            text-align: center;
        }
        .login-form-split {
            flex: 1.3;
            padding: 2rem 1.2rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: rgba(255,255,255,0.97);
        }
        .login-form-split h2 {
            font-size: 2rem;
            color: #0070f3;
            font-weight: 800;
            margin-bottom: 0.2rem;
            text-align: center;
        }
        .login-form-split .subtitle {
            color: #555;
            margin-bottom: 1.5rem;
            text-align: center;
        }
        .login-form-split form input {
            width: 100%;
            padding: 0.85rem 1rem;
            margin-bottom: 1.1rem;
            border: 1px solid #cce7ff;
            border-radius: 14px;
            font-size: 1rem;
            background-color: rgba(255,255,255,0.97);
            transition: border 0.2s;
        }
        .login-form-split form input:focus {
            border: 1.5px solid #0070f3;
            outline: none;
        }
        .btn-modern {
            border-radius: 30px;
            font-weight: 700;
            font-size: 1.1rem;
            padding: 0.7rem 2.2rem;
            transition: all 0.2s ease-in-out;
            border: none;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,112,243,0.08);
        }
        .btn-modern-primary {
            background: linear-gradient(90deg, #0070f3, #00c6ff);
            color: white;
            width: 100%;
        }
        .btn-modern-primary:hover {
            background: linear-gradient(90deg, #005bb5, #009ec3);
            transform: translateY(-2px) scale(1.04);
        }
        .login-form-split .text-center.mt-3 a {
            color: #0070f3;
            font-weight: 500;
        }
        .login-form-split .text-center.mt-3 a:hover {
            text-decoration: underline;
            color: #0057d9;
        }
        @media (max-width: 900px) {
            .login-split-card {
                flex-direction: column;
                max-width: 98vw;
            }
            .login-illustration-split {
                padding: 2rem 1rem 1rem 1rem;
            }
            .login-form-split {
                padding: 2rem 1rem;
            }
        }
        @media (max-width: 600px) {
            .login-illustration-split img {
                width: 70px;
                height: 70px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-login w-100">
        <div class="container-fluid justify-content-between" style="max-width: 900px;">
            <a class="navbar-brand" href="/">
                <img src="/logo.png" alt="ONEE Logo" onerror="this.style.display='none'">
                ONEE
            </a>
            <div>
                <a href="/register" class="btn btn-outline-primary">S'inscrire</a>
            </div>
        </div>
    </nav>
    <div class="login-main" style="margin-top: 40px;">
        <div class="login-split-card">
            <div class="login-illustration-split">
                <img src="/logo.png" alt="Illustration ONEE">
                <div class="brand-title">ONEE</div>
                <div class="desc">L’eau, l’énergie, l’avenir.<br>Connectez-vous !</div>
            </div>
            <div class="login-form-split">
                <h2>Connexion</h2>
                <div class="subtitle">Bienvenue ! Connectez-vous à votre espace.</div>
                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3 position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ms-3" style="color:#0070f3; font-size:1.2em;"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control ps-5" id="email" name="email" placeholder="Email" required autocomplete="email" aria-label="Email">
                    </div>
                    <div class="mb-3 position-relative">
                        <span class="position-absolute top-50 start-0 translate-middle-y ms-3" style="color:#0070f3; font-size:1.2em;"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control ps-5 pe-5" id="password" name="password" placeholder="Mot de passe" required autocomplete="current-password" aria-label="Mot de passe">
                        <span class="position-absolute top-50 end-0 translate-middle-y me-3" style="cursor:pointer;" onclick="togglePassword('password', this)">
                            <i class="bi bi-eye-slash" id="togglePasswordIcon"></i>
                        </span>
                    </div>
                    <button type="submit" class="btn btn-modern btn-modern-primary w-100 mb-2" aria-label="Se connecter">Se connecter</button>
                </form>
                @if ($errors->any())
                    <div class="alert alert-danger mt-3" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="text-center mt-3">
                    <a href="{{ route('register') }}">Vous n'avez pas de compte ? S'inscrire</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function togglePassword(id, el) {
        const input = document.getElementById(id);
        const icon = el.querySelector('i');
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        } else {
            input.type = "password";
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        }
    }
    </script>
</body>
</html>