<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Computer Lab Booking</title>
    <style>
        :root {
            --navy:       #123458;
            --navy-dark:  #0d2440;
            --teal:       #4E8D9C;
            --teal-dark:  #3a6e7c;
            --teal-pale:  #d6edf1;
            --mint:       #85C79A;
            --mint-dark:  #65a87c;
            --lime:       #EDF7BD;
            --lime-dark:  #d8eda0;
            --white:      #ffffff;
            --bg:         #1b2838;
            --grey-50:    #f8f9fa;
            --grey-200:   #e9ecef;
            --grey-400:   #ced4da;
            --grey-600:   #6c757d;
            --text:       #1a2e45;
            --danger:     #d93f2e;
            --danger-pale:#fce8e6;
            --mint-pale:  #d4f0de;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        /* Left panel */
        .panel-left {
            background: linear-gradient(160deg, var(--navy-dark) 0%, var(--navy) 50%, var(--teal-dark) 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 48px 40px;
            position: relative;
            overflow: hidden;
        }

        .panel-left::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(78,141,156,.18);
            top: -100px; right: -100px;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(133,199,154,.12);
            bottom: -80px; left: -60px;
        }

        .panel-left .content { position: relative; z-index: 1; text-align: center; }

        .big-icon {
            width: 80px; height: 80px;
            background: var(--teal);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.4rem;
            margin: 0 auto 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,.2);
        }

        .panel-left h1 {
            color: var(--white);
            font-size: 1.75rem;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 12px;
        }

        .panel-left p {
            color: rgba(255,255,255,.65);
            font-size: .95rem;
            line-height: 1.6;
            max-width: 320px;
        }

        .feature-list {
            list-style: none;
            margin-top: 32px;
            text-align: left;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            color: rgba(255,255,255,.75);
            font-size: .88rem;
            padding: 6px 0;
        }

        .feature-list li .dot {
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--mint);
            flex-shrink: 0;
        }

        /* Right panel */
        .panel-right {
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
        }

        .form-box {
            width: 100%;
            max-width: 420px;
        }

        .form-box .top-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--teal);
            margin-bottom: 6px;
        }

        .form-box h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .form-box .tagline {
            font-size: .9rem;
            color: var(--grey-600);
            margin-bottom: 32px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: .88rem;
            font-weight: 500;
            border-left: 4px solid;
        }

        .alert-success { background: var(--mint-pale); color: #2d7a4a; border-color: var(--mint); }
        .alert-error   { background: var(--danger-pale); color: var(--danger); border-color: var(--danger); }

        .form-group { margin-bottom: 18px; }

        .form-group label {
            display: block;
            font-size: .84rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--grey-200);
            border-radius: 8px;
            font-size: .95rem;
            color: var(--text);
            background: var(--white);
            font-family: inherit;
            transition: border-color .15s, box-shadow .15s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--teal);
            box-shadow: 0 0 0 3px rgba(78,141,156,.18);
        }

        .form-error {
            font-size: .78rem;
            color: var(--danger);
            font-weight: 600;
            margin-top: 4px;
        }

        .input-err .form-control { border-color: var(--danger); }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px; height: 16px;
            accent-color: var(--teal);
            cursor: pointer;
        }

        .remember-row label {
            font-size: .88rem;
            color: var(--grey-600);
            cursor: pointer;
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 13px;
            background: var(--navy);
            color: var(--white);
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background .15s, transform .1s;
            letter-spacing: .2px;
        }

        .btn-submit:hover  { background: var(--teal-dark); }
        .btn-submit:active { transform: scale(.99); }

        .switch-link {
            text-align: center;
            margin-top: 20px;
            font-size: .88rem;
            color: var(--grey-600);
        }

        .switch-link a {
            color: var(--teal);
            font-weight: 700;
            text-decoration: none;
        }

        .switch-link a:hover { text-decoration: underline; }

        @media (max-width: 720px) {
            body { grid-template-columns: 1fr; }
            .panel-left { display: none; }
            .panel-right { background: var(--bg); }
        }
    </style>
</head>
<body>
    <script>
    (function(){
        document.addEventListener('DOMContentLoaded',function(){
            document.body.style.opacity='0';
            document.body.style.transition='opacity .22s ease';
            requestAnimationFrame(function(){ document.body.style.opacity='1'; });
        });
        document.addEventListener('click',function(e){
            var a=e.target.closest('a[href]');
            if(!a) return;
            var href=a.getAttribute('href');
            if(!href||href.startsWith('#')||href.startsWith('mailto')||a.target==='_blank') return;
            e.preventDefault();
            document.body.style.opacity='0';
            setTimeout(function(){ window.location.href=href; },200);
        });
    })();
    </script>

    {{-- Left decorative panel --}}
    <div class="panel-left">
        <div class="content">
            <div class="big-icon">&#128187;</div>
            <h1>Computer Lab Booking System</h1>
            <p>Manage lab reservations, track computer usage, and keep everything organised in one place.</p>
            <ul class="feature-list">
                <li><span class="dot"></span> Book any lab in seconds</li>
                <li><span class="dot"></span> Track pending &amp; approved slots</li>
                <li><span class="dot"></span> Edit or cancel reservations easily</li>
                <li><span class="dot"></span> Clean dashboard with live stats</li>
            </ul>
        </div>
    </div>

    {{-- Right login form --}}
    <div class="panel-right">
        <div class="form-box">
            <div class="top-label">Welcome back</div>
            <h2>Sign in to your account</h2>
            <p class="tagline">Enter your credentials to continue managing bookings.</p>

            @if(session('success'))
                <div class="alert alert-success">&#10003; {{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group {{ $errors->has('email') ? 'input-err' : '' }}">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email') }}" required autofocus placeholder="you@example.com">
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group {{ $errors->has('password') ? 'input-err' : '' }}">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           required placeholder="••••••••">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me for 30 days</label>
                </div>

                <button type="submit" class="btn-submit">Sign In &#8594;</button>
            </form>

            <div class="switch-link">
                Don't have an account? <a href="{{ route('register') }}">Create one</a>
            </div>
        </div>
    </div>

</body>
</html>
