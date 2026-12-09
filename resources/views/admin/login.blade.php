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
    @include('partials.preloader', ['always' => ! $errors->any()])
    {{-- Scene: liquid shapes, glossy spheres and striped discs in the ACCO blues --}}
    <div class="glass-scene" aria-hidden="true">
        <svg class="liquid" viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice">
            <defs>
                <linearGradient id="lq-a" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#4FB3FF"/>
                    <stop offset=".55" stop-color="#2991FB"/>
                    <stop offset="1" stop-color="#1E4FB8"/>
                </linearGradient>
                <linearGradient id="lq-b" x1="1" y1="0" x2="0" y2="1">
                    <stop offset="0" stop-color="#2B6FE0"/>
                    <stop offset="1" stop-color="#1E356B"/>
                </linearGradient>
            </defs>
            <path class="lq lq-1" fill="url(#lq-a)" d="M330 150c120-70 300-40 380 40s110 170 230 190 210 90 190 210-150 170-280 150-190-90-330-60-280 60-350-40-60-240 20-330 20-150 140-160z"/>
            <path class="lq lq-2" fill="url(#lq-b)" d="M880 560c90-40 220-20 280 50s40 160-50 200-210 40-280-10-40-200 50-240z"/>
        </svg>
        <span class="disc d1"></span>
        <span class="disc d2"></span>
        <span class="disc d3"></span>
        <span class="orb o1"></span>
        <span class="orb o2"></span>
        <span class="orb o3"></span>
        <span class="orb o4"></span>
        <span class="orb o5"></span>
        <span class="orb o6"></span>
    </div>

    <main class="auth">
        <button type="button" class="auth-theme" id="theme-toggle-btn" data-theme-toggle aria-label="Switch theme">
            <i class="bi bi-moon-stars"></i>
        </button>

        <div class="glass-card">
            <img src="@modernAsset('assets/img/Logo.png')" alt="ACCO Architecture &amp; Construction" class="glass-logo stagger" style="--i:0">
            <h1 class="stagger" style="--i:1">Sign in</h1>
            <p class="glass-sub stagger" style="--i:2">Inquiries portal · Ahmed Construction Company</p>

            @if($errors->any())
                <div class="glass-error stagger" style="--i:3" role="alert">
                    <i class="bi bi-exclamation-octagon-fill"></i>
                    <span>{{ $errors->first() === 'Invalid credentials' ? 'That email and password do not match. Check them and try again.' : $errors->first() }}</span>
                </div>
            @endif

            <form method="POST" action="{{ url('/login') }}" id="auth-form" novalidate>
                @csrf
                <div class="glass-field stagger" style="--i:4">
                    <label for="email">Email address</label>
                    <div class="glass-input">
                        <i class="bi bi-envelope" aria-hidden="true"></i>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="name@company.com" autocomplete="username" required autofocus class="{{ $errors->any() ? 'is-invalid' : '' }}">
                    </div>
                </div>

                <div class="glass-field stagger" style="--i:5">
                    <div class="glass-label-row">
                        <label for="password">Password</label>
                        <button type="button" class="glass-link" id="forgot-btn" aria-expanded="false" aria-controls="forgot-note">Forgot password?</button>
                    </div>
                    <div class="glass-input">
                        <i class="bi bi-lock" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required class="{{ $errors->any() ? 'is-invalid' : '' }}">
                        <button type="button" class="pw-toggle" id="pw-toggle" aria-label="Show password" aria-pressed="false"><i class="bi bi-eye"></i></button>
                    </div>
                    <p class="glass-note" id="forgot-note" hidden><i class="bi bi-info-circle"></i>Ask the office admin to reset your password.</p>
                    <p class="glass-note warn" id="caps-warn" hidden><i class="bi bi-capslock-fill"></i>Caps Lock is on</p>
                </div>

                {{-- On submit: the label slides away, a truck rolls in, an ACCO block drops
                     into its bed, the truck drives off and the button settles on a tick. --}}
                <button type="submit" class="glass-submit truck-btn stagger" style="--i:6" id="auth-submit">
                    <span class="tb-default"><span class="lbl">Sign in</span><i class="bi bi-arrow-right" aria-hidden="true"></i></span>
                    <span class="tb-success" aria-hidden="true"><i class="bi bi-check2-circle"></i>Welcome back</span>
                    <span class="tb-road" aria-hidden="true"></span>
                    <span class="tb-vehicle" aria-hidden="true">
                    <span class="tb-block">A</span>
                    <svg class="tb-truck" viewBox="0 0 74 36">
                        <rect class="bed" x="2" y="6" width="46" height="20" rx="3"/>
                        <path class="cab" d="M50 10h12l9 9v7a2 2 0 0 1-2 2H50z"/>
                        <path class="glass" d="M54 13h7l5 5h-12z"/>
                        <rect class="lamp" x="69" y="21" width="3" height="3" rx="1"/>
                        <circle class="wheel" cx="14" cy="28" r="5"/><circle class="hub" cx="14" cy="28" r="2"/>
                        <circle class="wheel" cx="60" cy="28" r="5"/><circle class="hub" cx="60" cy="28" r="2"/>
                    </svg>
                    </span>
                    <span class="visually-hidden" aria-live="polite" id="tb-status"></span>
                </button>
            </form>

            <p class="glass-foot stagger" style="--i:7"><i class="bi bi-shield-lock"></i>Staff access only</p>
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

            var forgot = document.getElementById('forgot-btn');
            var note = document.getElementById('forgot-note');
            forgot.addEventListener('click', function () {
                note.hidden = !note.hidden;
                forgot.setAttribute('aria-expanded', String(!note.hidden));
            });

            var caps = document.getElementById('caps-warn');
            var checkCaps = function (e) { if (e.getModifierState) caps.hidden = !e.getModifierState('CapsLock'); };
            pw.addEventListener('keydown', checkCaps);
            pw.addEventListener('keyup', checkCaps);
            pw.addEventListener('blur', function () { caps.hidden = true; });

            document.querySelectorAll('.glass-input input').forEach(function (input) {
                input.addEventListener('input', function () {
                    document.querySelectorAll('.glass-input input.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
                });
            });

            var form = document.getElementById('auth-form');
            var submit = document.getElementById('auth-submit');
            var email = document.getElementById('email');
            var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            var ANIMATION_MS = 1650; // keep in step with the truck keyframes in acco-app.css

            form.addEventListener('submit', function (e) {
                if (form.dataset.go === '1') return;           // second pass: really submit
                e.preventDefault();
                if (submit.classList.contains('animating')) return;

                // Empty field: no truck ride, just a nudge and focus.
                var missing = !email.value.trim() ? email : (!pw.value ? pw : null);
                if (missing) {
                    missing.classList.add('is-invalid');
                    missing.focus();
                    submit.classList.remove('nudge'); void submit.offsetWidth; submit.classList.add('nudge');
                    return;
                }

                submit.classList.add('animating');
                submit.setAttribute('aria-busy', 'true');
                document.getElementById('tb-status').textContent = 'Signing in';
                var go = function () { form.dataset.go = '1'; form.requestSubmit ? form.requestSubmit(submit) : form.submit(); };
                setTimeout(go, reduced ? 0 : ANIMATION_MS);
            });

            // Coming back with the Back button: reset the button.
            window.addEventListener('pageshow', function () {
                form.dataset.go = '';
                submit.classList.remove('animating');
                submit.removeAttribute('aria-busy');
            });
        })();
    </script>
</body>
</html>
