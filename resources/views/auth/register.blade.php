<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account — Computer Lab Booking</title>
    <style>
        :root {
            --navy:       #123458;
            --navy-dark:  #0d2440;
            --teal:       #4E8D9C;
            --teal-dark:  #3a6e7c;
            --teal-pale:  #d6edf1;
            --mint:       #85C79A;
            --mint-dark:  #65a87c;
            --mint-pale:  #d4f0de;
            --lime:       #EDF7BD;
            --white:      #ffffff;
            --bg:         #f4f7fa;
            --grey-50:    #f8f9fa;
            --grey-200:   #e9ecef;
            --grey-600:   #6c757d;
            --text:       #1a2e45;
            --danger:     #d93f2e;
            --danger-pale:#fce8e6;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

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
            width: 350px; height: 350px;
            border-radius: 50%;
            background: rgba(133,199,154,.15);
            top: -60px; left: -80px;
        }

        .panel-left::after {
            content: '';
            position: absolute;
            width: 280px; height: 280px;
            border-radius: 50%;
            background: rgba(78,141,156,.15);
            bottom: -60px; right: -60px;
        }

        .panel-left .content { position: relative; z-index: 1; text-align: center; }

        .big-icon {
            width: 80px; height: 80px;
            background: var(--mint);
            border-radius: 20px;
            display: flex; align-items: center; justify-content: center;
            font-size: 2.4rem;
            margin: 0 auto 24px;
            box-shadow: 0 8px 24px rgba(0,0,0,.2);
        }

        .panel-left h1 {
            color: var(--white);
            font-size: 1.7rem;
            font-weight: 800;
            line-height: 1.25;
            margin-bottom: 12px;
        }

        .panel-left p {
            color: rgba(255,255,255,.65);
            font-size: .92rem;
            line-height: 1.6;
            max-width: 300px;
        }

        .steps {
            list-style: none;
            margin-top: 32px;
            text-align: left;
            counter-reset: step;
        }

        .steps li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            color: rgba(255,255,255,.75);
            font-size: .88rem;
            padding: 8px 0;
            counter-increment: step;
        }

        .steps li .num {
            width: 22px; height: 22px;
            border-radius: 50%;
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.3);
            display: flex; align-items: center; justify-content: center;
            font-size: .72rem;
            font-weight: 700;
            color: var(--white);
            flex-shrink: 0;
            margin-top: 1px;
        }

        .panel-right {
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 32px;
        }

        .form-box {
            width: 100%;
            max-width: 440px;
        }

        .form-box .top-label {
            font-size: .78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .8px;
            color: var(--mint-dark);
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
            margin-bottom: 28px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
            margin-bottom: 16px;
        }

        .form-group { margin-bottom: 16px; }
        .form-group.no-mb { margin-bottom: 0; }

        .form-group label {
            display: block;
            font-size: .84rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 5px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid var(--grey-200);
            border-radius: 8px;
            font-size: .93rem;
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

        .form-hint {
            font-size: .78rem;
            color: var(--grey-600);
            margin-top: 4px;
        }

        .input-err .form-control { border-color: var(--danger); }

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
            margin-top: 20px;
            transition: background .15s, transform .1s;
            letter-spacing: .2px;
        }

        .btn-submit:hover  { background: var(--teal-dark); }
        .btn-submit:active { transform: scale(.99); }

        .switch-link {
            text-align: center;
            margin-top: 18px;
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
            .form-row { grid-template-columns: 1fr; }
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

    <div class="panel-left">
        <div class="content">
            <div class="big-icon">&#128100;</div>
            <h1>Join the Lab Booking System</h1>
            <p>Create your account and start managing computer lab reservations right away.</p>
            <ol class="steps">
                <li><span class="num">1</span> Create your account below</li>
                <li><span class="num">2</span> Sign in with your credentials</li>
                <li><span class="num">3</span> Book any lab in seconds</li>
                <li><span class="num">4</span> Track and manage your reservations</li>
            </ol>
        </div>
    </div>

    <div class="panel-right">
        <div class="form-box">
            <div class="top-label">Get started</div>
            <h2>Create your account</h2>
            <p class="tagline">Fill in your details to register. It only takes a moment.</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group {{ $errors->has('name') ? 'input-err' : '' }}">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name') }}" required autofocus placeholder="e.g. Aarav Sharma">
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group {{ $errors->has('email') ? 'input-err' : '' }}">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email') }}" required placeholder="you@example.com">
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group no-mb {{ $errors->has('password') ? 'input-err' : '' }}">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="form-control"
                               required placeholder="Min. 8 characters">
                        <div class="form-hint">At least 8 characters</div>
                        @error('password')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group no-mb">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="form-control" required placeholder="Repeat password">
                    </div>
                </div>

                <button type="submit" class="btn-submit">Create Account &#8594;</button>
            </form>

            <div class="switch-link">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>
        </div>
    </div>

</body>
</html>
