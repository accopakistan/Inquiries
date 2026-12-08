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
    <meta name="theme-color" content="#0B1A3A">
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
    {{-- Scene: drifting light, a blueprint skyline and a fine grid --}}
    <div class="auth-scene" aria-hidden="true">
        <span class="auth-glow g1"></span>
        <span class="auth-glow g2"></span>
        <span class="auth-glow g3"></span>
        <svg class="auth-skyline" viewBox="0 0 1440 320" preserveAspectRatio="xMidYMax slice">
            <g fill="none" stroke="currentColor" stroke-width="1.2" stroke-linejoin="round">
                <path d="M0 300h1440"/>
                <path d="M70 300V180h90v120M90 200h50M90 225h50M90 250h50M90 275h50"/>
                <path d="M190 300V120h120v180M210 140h80M210 170h80M210 200h80M210 230h80M210 260h80"/>
                <path d="M340 300V210l60-45 60 45v90M380 300v-50h40v50"/>
                <path d="M500 300V90h70v210M512 110h46M512 140h46M512 170h46M512 200h46M512 230h46M512 260h46"/>
                <path d="M600 300V160h150v140M620 180h110M620 210h110M620 240h110M620 270h110"/>
                <path d="M800 300V40M800 40h260M800 40l40 40M840 40v20M1060 40v60M1052 100h16v18h-16zM800 80h34M800 120h34M800 160h34M800 200h34M800 240h34M800 280h34M786 300h28"/>
                <path d="M880 300V170h110v130M896 190h78M896 220h78M896 250h78M896 280h78"/>
                <path d="M1030 300V230l55-40 55 40v70M1070 300v-45h30v45"/>
                <path d="M1180 300V100h100v200M1196 120h68M1196 150h68M1196 180h68M1196 210h68M1196 240h68M1196 270h68"/>
                <path d="M1310 300V190h90v110M1326 210h58M1326 240h58M1326 270h58"/>
            </g>
            <g fill="none" stroke="currentColor" stroke-width=".8" stroke-dasharray="4 6" opacity=".7">
                <path d="M190 112h120M184 120v180M500 82h70M600 152h150"/>
            </g>
        </svg>
    </div>

    <main class="auth">
        <button type="button" class="auth-theme" id="theme-toggle-btn" data-theme-toggle aria-label="Switch theme">
            <i class="bi bi-moon-stars"></i>
        </button>

        <div class="auth-card">
            <div class="auth-brand stagger" style="--i:0">
                <img src="@modernAsset('assets/img/accoLogo.png')" alt="ACCO Architecture &amp; Construction" class="auth-logo auth-logo-light">
                <img src="@modernAsset('assets/img/Logo.png')" alt="ACCO Architecture &amp; Construction" class="auth-logo auth-logo-dark">
            </div>

            <div class="auth-head stagger" style="--i:1">
                <h1>Welcome back</h1>
                <p>Sign in to continue to the inquiries portal</p>
            </div>

            @if($errors->any())
                <div class="auth-error stagger" style="--i:2" role="alert">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <span>{{ $errors->first() === 'Invalid credentials' ? 'That email and password do not match. Check them and try again.' : $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" id="auth-form" novalidate>
                @csrf
                <div class="float-field stagger" style="--i:3">
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder=" " autocomplete="username" required autofocus class="{{ $errors->any() ? 'is-invalid' : '' }}">
                    <label for="email">Email address</label>
                </div>

                <div class="float-field stagger" style="--i:4">
                    <i class="bi bi-lock" aria-hidden="true"></i>
                    <input type="password" id="password" name="password" placeholder=" " autocomplete="current-password" required class="{{ $errors->any() ? 'is-invalid' : '' }}">
                    <label for="password">Password</label>
                    <button type="button" class="pw-toggle" id="pw-toggle" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye"></i></button>
                </div>
                <p class="caps-warn" id="caps-warn" hidden><i class="bi bi-capslock-fill"></i>Caps Lock is on</p>

                <button type="submit" class="auth-submit stagger" style="--i:5" id="auth-submit">
                    <span class="lbl">Sign in</span>
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                    <span class="spin" aria-hidden="true"></span>
                </button>
            </form>

            <div class="auth-meta stagger" style="--i:6">
                <span><i class="bi bi-shield-lock"></i>Staff access only</span>
                <span>Forgot password? Ask the office admin</span>
            </div>
        </div>

        <p class="auth-foot">© {{ date('Y') }} Ahmed Construction Company</p>
    </main>

    <script src="@modernAsset('js/acco-app.js')?v=@assetVersion('js/acco-app.js')"></script>
    <script>
        (function () {
            var pw = document.getElementById('password');
            var toggle = document.getElementById('pw-toggle');
            toggle.addEventListener('click', function () {
                var show = pw.type === 'password';
                pw.type = show ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', show);
                toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                toggle.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
                pw.focus();
            });

            var caps = document.getElementById('caps-warn');
            var checkCaps = function (e) { if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock'); };
            pw.addEventListener('keydown', checkCaps);
            pw.addEventListener('keyup', checkCaps);
            pw.addEventListener('blur', function () { caps.hidden = true; });

            // Clear the error look as soon as the user edits a field.
            document.querySelectorAll('.float-field input').forEach(function (input) {
                input.addEventListener('input', function () {
                    document.querySelectorAll('.float-field input.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
                });
            });

            // Busy state, and no double submits.
            var form = document.getElementById('auth-form');
            var submit = document.getElementById('auth-submit');
            form.addEventListener('submit', function (e) {
                if (submit.classList.contains('busy')) { e.preventDefault(); return; }
                submit.classList.add('busy');
                submit.setAttribute('aria-busy', 'true');
                submit.querySelector('.lbl').textContent = 'Signing in…';
            });
        })();
    </script>
</body>
</html>
