<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Sign in · ACCO Inquiries</title>
    <script>
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('theme'); } catch (e) {}
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (dark) document.documentElement.classList.add('dark-theme');
        })();
    </script>
    <meta name="theme-color" content="#1E356B">
    <link rel="manifest" href="@modernAsset('manifest.webmanifest')">
    <link rel="icon" type="image/png" href="@modernAsset('assets/img/Favicon.png')">
    <link rel="apple-touch-icon" href="@modernAsset('assets/img/app-icon-192.png')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="@modernAsset('css/acco-app.css')?v=@assetVersion('css/acco-app.css')">
</head>
<body class="acco acco-login">
    <main class="login">
        <section class="login-art" aria-hidden="true">
            <svg class="login-plan" viewBox="0 0 600 800" preserveAspectRatio="xMidYMid slice">
                <defs>
                    <pattern id="login-grid" width="24" height="24" patternUnits="userSpaceOnUse"><path d="M24 0H0V24" fill="none" stroke="rgba(255,255,255,.06)"/></pattern>
                </defs>
                <rect width="600" height="800" fill="url(#login-grid)"/>
                <g transform="translate(40 -150) scale(.9)">
                <g fill="none" stroke="rgba(255,255,255,.28)" stroke-width="1.5">
                    <path d="M120 600V350l150-110 150 110v250z"/>
                    <path d="M120 350h300M180 600V430h70v170M310 430h70v70h-70z"/>
                    <path d="M270 240V170h-30"/>
                    <path d="M60 600h480" stroke="#7CC1FF" stroke-width="2"/>
                </g>
                <g fill="none" stroke="rgba(255,255,255,.16)">
                    <path d="M100 640h340M100 634v12M440 634v12"/>
                    <path d="M460 350v250M454 350h12M454 600h12"/>
                </g>
                <text x="270" y="662" fill="rgba(255,255,255,.45)" font-size="13" text-anchor="middle" font-family="Plus Jakarta Sans, sans-serif">35' 0"</text>
                </g>
            </svg>
            <img src="@modernAsset('assets/img/Logo.png')" alt="" class="login-logo">
            <div class="login-copy">
                <h2>Every inquiry, from first call to signed quotation.</h2>
                <p>Ahmed Construction Company · Inquiries portal</p>
            </div>
        </section>

        <section class="login-form-wrap">
            <button type="button" class="acco-icon-btn login-theme" id="theme-toggle-btn" data-theme-toggle aria-label="Switch theme">
                <i class="bi bi-moon-stars"></i>
            </button>

            <div class="login-form">
                <span class="acco-mark login-mark" aria-hidden="true">A</span>
                <h1>Sign in</h1>
                <p class="login-sub">Use your ACCO staff account.</p>

                @if($errors->any())
                    <div class="login-error" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span>{{ $errors->first() === 'Invalid credentials' ? 'That email and password do not match. Check them and try again.' : $errors->first() }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}" novalidate>
                    @csrf
                    <div class="acco-field">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" class="acco-input" value="{{ old('email') }}" placeholder="name@company.com" autocomplete="username" required autofocus>
                    </div>
                    <div class="acco-field">
                        <label for="password">Password</label>
                        <div class="pw-wrap">
                            <input type="password" id="password" name="password" class="acco-input" autocomplete="current-password" required>
                            <button type="button" class="pw-toggle" id="pw-toggle" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye"></i></button>
                        </div>
                    </div>
                    <button type="submit" class="acco-btn acco-btn-primary acco-btn-block login-submit">Sign in</button>
                </form>
                <p class="login-help">Trouble signing in? Ask the office admin to reset your password.</p>
            </div>
        </section>
    </main>

    <script src="@modernAsset('js/acco-app.js')?v=@assetVersion('js/acco-app.js')"></script>
    <script>
        (function () {
            var btn = document.getElementById('pw-toggle');
            var input = document.getElementById('password');
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-pressed', show);
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                btn.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
                input.focus();
            });
        })();
    </script>
</body>
</html>
