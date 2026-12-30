<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – Computer Lab Booking</title>
    <style>
        :root {
            --beige-lightest: #faf6ee;
            --beige-light:    #f5f0e6;
            --beige:          #ebe0cc;
            --beige-dark:     #d4c4a8;
            --brown-light:    #a87850;
            --brown:          #8b5a2b;
            --brown-medium:   #6b4423;
            --brown-dark:     #4a2f1a;
            --brown-darkest:  #3e2723;
            --cream:          #fdfaf3;
            --white:          #ffffff;
            --text-dark:      #3e2723;
            --text-muted:     #8a7560;
            --danger:         #a04030;
            --danger-bg:      #f5e6e0;
            --success:        #5a7d4f;
            --success-bg:     #e8f0e3;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, var(--brown-dark) 0%, var(--brown-medium) 50%, var(--brown-light) 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .brand .icon {
            font-size: 3rem;
            line-height: 1;
            margin-bottom: 8px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.3));
        }

        .brand h1 {
            color: var(--beige-lightest);
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .brand p {
            color: var(--beige-dark);
            font-size: 0.88rem;
            margin-top: 4px;
        }

        .card {
            background: var(--cream);
            border-radius: 14px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, var(--beige) 0%, var(--beige-dark) 100%);
            padding: 20px 28px 16px;
            border-bottom: 1px solid var(--beige-dark);
        }

        .card-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--brown-darkest);
        }

        .card-header p {
            font-size: 0.85rem;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .card-body {
            padding: 28px;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.88rem;
            font-weight: 500;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success);
            border: 1px solid #c5d9bd;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            font-size: 0.88rem;
            color: var(--brown-darkest);
        }

        .form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--beige-dark);
            border-radius: 7px;
            font-size: 0.95rem;
            color: var(--text-dark);
            background: var(--white);
            font-family: inherit;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--brown);
            box-shadow: 0 0 0 3px rgba(139,90,43,0.15);
        }

        .form-error {
            color: var(--danger);
            font-size: 0.82rem;
            margin-top: 4px;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 22px;
        }

        .remember-row input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: var(--brown);
            cursor: pointer;
        }

        .remember-row label {
            font-size: 0.88rem;
            color: var(--text-muted);
            cursor: pointer;
        }

        .btn {
            display: block;
            width: 100%;
            padding: 11px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            font-family: inherit;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn:active { transform: scale(0.99); }

        .btn-primary {
            background: var(--brown);
            color: var(--white);
        }

        .btn-primary:hover { background: var(--brown-medium); }

        .card-footer {
            padding: 16px 28px 24px;
            text-align: center;
            font-size: 0.88rem;
            color: var(--text-muted);
        }

        .card-footer a {
            color: var(--brown);
            font-weight: 600;
            text-decoration: none;
        }

        .card-footer a:hover { text-decoration: underline; }

        .input-error .form-control {
            border-color: var(--danger);
        }
    </style>
</head>
<body>

    <div class="brand">
        <div class="icon">&#128187;</div>
        <h1>Computer Lab Booking</h1>
        <p>Sign in to manage reservations</p>
    </div>

    <div class="card">
        <div class="card-header">
            <h2>Welcome back</h2>
            <p>Enter your credentials to continue</p>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">&#10003; {{ session('success') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="form-group {{ $errors->has('email') ? 'input-error' : '' }}">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email') }}" required autofocus placeholder="you@example.com">
                    @error('email') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="form-group {{ $errors->has('password') ? 'input-error' : '' }}">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control"
                           required placeholder="••••••••">
                    @error('password') <div class="form-error">{{ $message }}</div> @enderror
                </div>

                <div class="remember-row">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Remember me</label>
                </div>

                <button type="submit" class="btn btn-primary">Sign In</button>
            </form>
        </div>
        <div class="card-footer">
            Don't have an account? <a href="{{ route('register') }}">Create one</a>
        </div>
    </div>

</body>
</html>
