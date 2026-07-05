<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Bongshal | Admin Panel</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #0a0a0f 0%, #1a0a00 40%, #0a0a0f 100%);
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: absolute;
            top: -100px;
            left: -100px;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(250,76,6,0.12), transparent 65%);
            border-radius: 50%;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            bottom: -150px;
            right: -50px;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(250,76,6,0.08), transparent 65%);
            border-radius: 50%;
            pointer-events: none;
        }

        .admin-login-card {
            background: rgba(255,255,255,0.04);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 440px;
            position: relative;
            z-index: 10;
            box-shadow: 0 20px 60px rgba(0,0,0,0.4);
        }

        .admin-login-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(250,76,6,0.15);
            border: 1px solid rgba(250,76,6,0.3);
            border-radius: 50px;
            padding: 6px 16px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #fa4c06;
            margin-bottom: 24px;
        }

        .admin-login-card h2 {
            color: #fff;
            font-weight: 800;
            font-size: 1.8rem;
            margin-bottom: 6px;
        }
        .admin-login-card .subtitle {
            color: rgba(255,255,255,0.4);
            font-size: 0.9rem;
            margin-bottom: 32px;
        }

        .field-group {
            margin-bottom: 20px;
        }
        .field-group label {
            display: block;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(255,255,255,0.5);
            margin-bottom: 8px;
        }
        .field-group .input-wrap {
            position: relative;
        }
        .field-group .input-wrap i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255,255,255,0.3);
            font-size: 0.9rem;
            z-index: 2;
        }
        .field-group input {
            width: 100%;
            background: rgba(255,255,255,0.06);
            border: 1.5px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            padding: 14px 16px 14px 44px;
            color: #fff;
            font-size: 0.95rem;
            font-family: 'Outfit', sans-serif;
            transition: all 0.3s;
            outline: none;
            position: relative;
            z-index: 1;
        }
        /* Fix for browser autofill hiding text/icons */
        .field-group input:-webkit-autofill,
        .field-group input:-webkit-autofill:hover, 
        .field-group input:-webkit-autofill:focus, 
        .field-group input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 30px #1a1a24 inset !important;
            -webkit-text-fill-color: white !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        .field-group input::placeholder {
            color: rgba(255,255,255,0.25);
        }
        .field-group input:focus {
            border-color: #fa4c06;
            background: rgba(250,76,6,0.05);
            box-shadow: 0 0 0 3px rgba(250,76,6,0.15);
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
        }
        .remember-row input[type="checkbox"] {
            accent-color: #fa4c06;
            width: 16px;
            height: 16px;
        }

        .btn-admin-login {
            width: 100%;
            background: linear-gradient(135deg, #fa4c06, #ff6a2e);
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-size: 1rem;
            font-weight: 700;
            font-family: 'Outfit', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 6px 20px rgba(250,76,6,0.4);
            letter-spacing: 0.5px;
        }
        .btn-admin-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 35px rgba(250,76,6,0.5);
        }

        .error-msg {
            background: rgba(231,76,60,0.1);
            border: 1px solid rgba(231,76,60,0.2);
            border-radius: 10px;
            padding: 10px 14px;
            color: #e74c3c;
            font-size: 0.85rem;
            margin-top: 6px;
        }

        .back-to-site {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: rgba(255,255,255,0.3);
            font-size: 0.82rem;
            text-decoration: none;
            transition: color 0.3s;
        }
        .back-to-site:hover { color: #fa4c06; }

        .footer-note {
            text-align: center;
            margin-top: 16px;
            font-size: 0.75rem;
            color: rgba(255,255,255,0.2);
        }
    </style>
</head>

<body>
    <div class="admin-login-card">
        <div class="admin-login-badge">
            <i class="fas fa-shield-alt"></i> Admin Control Panel
        </div>

        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to the Bongshal admin dashboard</p>

        <form action="{{ route('admin.login') }}" method="post">
            @csrf

            <div class="field-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input type="text" name="email" placeholder="admin@bongshal.com" required autofocus value="{{ old('email') }}">
                </div>
                @error('email')
                    <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <div class="field-group">
                <label>Password</label>
                <div class="input-wrap">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                @error('password')
                    <div class="error-msg"><i class="fas fa-exclamation-circle me-1"></i> {{ $message }}</div>
                @enderror
            </div>

            <label class="remember-row">
                <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                Remember this device
            </label>

            <button type="submit" class="btn-admin-login">
                <i class="fas fa-sign-in-alt me-2"></i> Sign In to Dashboard
            </button>
        </form>

        <a href="{{ url('/') }}" class="back-to-site">
            <i class="fas fa-arrow-left me-1"></i> Back to Bongshal Store
        </a>

        <div class="footer-note">
            <i class="fas fa-lock me-1"></i> Secured admin access · © {{ date('Y') }} Bongshal
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
