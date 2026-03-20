<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #F0F4F8;
            font-family: 'Inter', 'Segoe UI', sans-serif;
            padding: 20px;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 820px;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.10);
        }

        /* Panel izquierdo */
        .panel-left {
            width: 42%;
            background: #1E2A3A;
            padding: 44px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-icon {
            width: 40px;
            height: 40px;
            background: #4F6AF0;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
        }

        .brand-icon svg {
            width: 20px;
            height: 20px;
        }

        .brand-title {
            font-size: 22px;
            font-weight: 600;
            color: #fff;
            line-height: 1.3;
            margin-bottom: 10px;
        }

        .brand-sub {
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.3);
            margin-bottom: 32px;
        }

        .brand-quote {
            border-left: 2px solid #4F6AF0;
            padding-left: 14px;
        }

        .brand-quote p {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
            line-height: 1.6;
            font-style: italic;
        }

        .decorative-dots {
            display: flex;
            gap: 6px;
            margin-top: 36px;
        }

        .decorative-dots span {
            width: 6px;
            height: 6px;
            border-radius: 50%;
        }

        .dot-1 {
            background: #4F6AF0;
        }

        .dot-2 {
            background: rgba(79, 106, 240, 0.4);
        }

        .dot-3 {
            background: rgba(79, 106, 240, 0.2);
        }

        /* Panel derecho */
        .panel-right {
            flex: 1;
            background: #fff;
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-eyebrow {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #4F6AF0;
            margin-bottom: 8px;
        }

        .form-title {
            font-size: 26px;
            font-weight: 600;
            color: #1E2A3A;
            margin-bottom: 32px;
        }

        .form-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748B;
            margin-bottom: 7px;
            display: block;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            background: #F8FAFC;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #1E2A3A;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 18px;
        }

        .form-control:focus {
            border-color: #4F6AF0;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(79, 106, 240, 0.12);
        }

        .form-control::placeholder {
            color: #94A3B8;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: #4F6AF0 !important;
            border: none !important;
            border-radius: 8px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #fff !important;
            cursor: pointer;
            margin-top: 6px;
            transition: background 0.15s, transform 0.1s;
            letter-spacing: 0.02em;
        }

        .btn-primary:hover {
            background: #3B55D4 !important;
        }

        .btn-primary:active {
            transform: scale(0.99);
        }

        .alert-danger {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        /* Responsive */
        @media (max-width: 600px) {
            .panel-left {
                display: none;
            }

            .panel-right {
                padding: 36px 28px;
            }

            .login-wrapper {
                max-width: 400px;
            }
        }
    </style>
</head>

<body>

    <div class="login-wrapper">

        {{-- Panel izquierdo --}}
        <div class="panel-left">
            <div>
                <div class="brand-icon">
                    <svg viewBox="0 0 20 20" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round">
                        <circle cx="10" cy="6.5" r="3.2" />
                        <path d="M2.5 18c0-4.142 3.358-7.5 7.5-7.5s7.5 3.358 7.5 7.5" />
                    </svg>
                </div>
                <div class="brand-title">Gestión y Desarrollo de Capital Humano</div>
                <div class="brand-sub">GDCH Platform</div>
                <div class="brand-quote">
                    <p>Las personas son el activo más valioso de toda organización.</p>
                </div>
            </div>
            <div class="decorative-dots">
                <span class="dot-1"></span>
                <span class="dot-2"></span>
                <span class="dot-3"></span>
            </div>
        </div>

        {{-- Panel derecho --}}
        <div class="panel-right">
            <div class="form-eyebrow">Bienvenido de vuelta</div>
            <div class="form-title">Iniciar sesión</div>

            @if (session('error'))
                <div class="alert-danger">{{ session('error') }}</div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="mb-1">
                    <label class="form-label">Usuario o Email</label>
                    <input type="text" name="usuario" class="form-control" placeholder="nombre@empresa.com" required>
                </div>
                <div class="mb-1">
                    <label class="form-label">Contraseña</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <button type="submit" class="btn btn-primary">Entrar</button>
            </form>
        </div>

    </div>

</body>

</html>
