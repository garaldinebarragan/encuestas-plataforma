<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — GDCH</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap');

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: #EEF2FF;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .bg-circles {
            position: fixed;
            inset: 0;
            overflow: hidden;
            z-index: 0;
            pointer-events: none;
        }

        .circle {
            position: absolute;
            border-radius: 50%;
            opacity: 0.15;
        }

        .c1 {
            width: 420px;
            height: 420px;
            background: #4F6AF0;
            top: -130px;
            right: -100px;
        }

        .c2 {
            width: 280px;
            height: 280px;
            background: #38BDF8;
            bottom: -80px;
            left: -70px;
        }

        .login-wrapper {
            position: relative;
            z-index: 1;
            display: flex;
            width: 100%;
            max-width: 780px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 12px 40px rgba(79, 106, 240, 0.15);
        }

        .panel-left {
            width: 40%;
            background: #1E2A3A;
            padding: 48px 36px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-icon {
            width: 44px;
            height: 44px;
            background: #4F6AF0;
            border-radius: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 32px;
        }

        .brand-icon svg {
            width: 22px;
            height: 22px;
        }

        .left-title {
            font-size: 20px;
            font-weight: 600;
            color: #fff;
            line-height: 1.35;
            margin-bottom: 10px;
        }

        .left-sub {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.35);
            line-height: 1.6;
        }

        .left-footer {
            border-left: 2px solid #4F6AF0;
            padding-left: 12px;
            margin-top: 40px;
        }

        .left-footer p {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.3);
            font-style: italic;
            line-height: 1.6;
        }

        .panel-right {
            flex: 1;
            background: #fff;
            padding: 52px 44px;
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
            margin-bottom: 6px;
        }

        .form-title {
            font-size: 24px;
            font-weight: 600;
            color: #1E2A3A;
            margin-bottom: 32px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #64748B;
            margin-bottom: 6px;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1.5px solid #E2E8F0;
            border-radius: 9px;
            background: #F8FAFC;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            color: #1E2A3A;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
            margin-bottom: 16px;
        }

        .form-control:focus {
            border-color: #4F6AF0;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(79, 106, 240, 0.1);
        }

        .form-control::placeholder {
            color: #CBD5E1;
        }

        .btn-primary {
            width: 100%;
            padding: 12px;
            background: #4F6AF0 !important;
            border: none !important;
            border-radius: 9px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            font-weight: 600;
            color: #fff !important;
            cursor: pointer;
            margin-top: 4px;
            transition: background 0.15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-primary:hover {
            background: #3B55D4 !important;
        }

        .btn-primary svg {
            width: 15px;
            height: 15px;
            stroke: #fff;
            fill: none;
            stroke-width: 1.6;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .alert-danger {
            background: #FEF2F2;
            color: #DC2626;
            border: 1px solid #FECACA;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 13px;
            margin-bottom: 16px;
        }

        .recover {
            margin-top: 16px;
            text-align: center;
            font-size: 12px;
            color: #94A3B8;
        }

        .recover a {
            color: #4F6AF0;
            text-decoration: none;
            font-weight: 500;
        }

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

    <div class="bg-circles">
        <div class="circle c1"></div>
        <div class="circle c2"></div>
    </div>

    <div class="login-wrapper">

        <div class="panel-left">
            <div>
                <div class="brand-icon">
                    <svg viewBox="0 0 22 22" fill="none" stroke="#fff" stroke-width="1.5" stroke-linecap="round">
                        <path d="M3 5h16M3 10h11M3 15h8" />
                    </svg>
                </div>
                <div class="left-title">Gestión y Desarrollo de Capital Humano</div>
                <div class="left-sub">Plataforma de encuestas y evaluaciones.</div>
            </div>
            <div class="left-footer">
                <p>Tu opinión impulsa el desarrollo de la organización.</p>
            </div>
        </div>

        <div class="panel-right">
            <div class="form-eyebrow">Bienvenido</div>
            <div class="form-title">Iniciar sesión</div>

            @if (session('error'))
                <div class="alert-danger">{{ session('error') }}</div>
            @endif

            <form id="loginForm">
              
                <label class="form-label">Número de nómina</label>
                <input type="text" name="usuario" class="form-control" placeholder="Ej. 000123" required>

                <label class="form-label">Contraseña</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••" required>

                <button type="submit" class="btn btn-primary">
                    Entrar
                    <svg viewBox="0 0 16 16">
                        <path d="M3 8h10M9 4l4 4-4 4" />
                    </svg>
                </button>
            </form>

            <div class="recover"><a href="#">¿Olvidaste tu contraseña?</a></div>
        </div>

    </div>
</body>
<script>
    document.addEventListener('DOMContentLoaded', function() {
    
        const form = document.getElementById('loginForm');
    
        form.addEventListener('submit', async function(e) {
            e.preventDefault(); // 🔥 evita recarga
    
            const usuario = document.querySelector('[name="usuario"]').value;
            const password = document.querySelector('[name="password"]').value;
    
            try {
                const response = await fetch("{{ route('login.post') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ usuario, password })
                });
    
                const data = await response.json();
    
                if (data.success) {
                    // 🔥 guardar token
                    localStorage.setItem('token', data.token);
    
                    console.log('Login correcto');
    
                    // 🔥 REDIRECCIÓN
                    window.location.href = "{{ url('/menu') }}";
    
                } else {
                    alert(data.message);
                }
    
            } catch (error) {
                console.error(error);
                alert('Error al iniciar sesión');
            }
        });
    
    });
    </script>

</html>
