<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f0f0f0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', system-ui, sans-serif;
            padding: 20px;
        }

        .container {
            background: #f8f9fa;
            border-radius: 24px;
            padding: 2.5rem;
            box-shadow:
                12px 12px 24px rgba(0, 0, 0, 0.1),
                -12px -12px 24px rgba(255, 255, 255, 0.8),
                inset 1px 1px 2px rgba(255, 255, 255, 0.6),
                inset -1px -1px 2px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 400px;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, #e0e0e0, #f8f9fa);
            border-radius: 24px 24px 0 0;
        }

        h3 {
            color: #333;
            font-weight: 700;
            margin-bottom: 1.8rem;
            text-align: center;
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            position: relative;
            padding-bottom: 15px;
        }

        h3::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 25%;
            width: 50%;
            height: 2px;
            background: linear-gradient(90deg, transparent, #aaa, transparent);
        }

        .form-control {
            border-radius: 16px;
            border: none;
            padding: 14px 18px;
            background: #f0f0f0;
            box-shadow:
                inset 4px 4px 8px rgba(0, 0, 0, 0.1),
                inset -4px -4px 8px rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            color: #333;
            font-weight: 500;
        }

        .form-control:focus {
            box-shadow:
                inset 6px 6px 12px rgba(0, 0, 0, 0.1),
                inset -6px -6px 12px rgba(255, 255, 255, 0.7),
                0 0 0 3px rgba(200, 200, 200, 0.5);
            background: #f0f0f0;
            border: none;
            outline: none;
        }

        .mb-3 label {
            color: #555;
            font-weight: 600;
            margin-bottom: 8px;
            text-shadow: 1px 1px 1px rgba(255, 255, 255, 0.8);
            display: block;
        }

        .btn-primary {
            border-radius: 16px;
            padding: 14px;
            background: #f0f0f0;
            border: none;
            font-weight: 700;
            color: #333;
            box-shadow:
                6px 6px 12px rgba(0, 0, 0, 0.1),
                -6px -6px 12px rgba(255, 255, 255, 0.7);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            box-shadow:
                4px 4px 8px rgba(0, 0, 0, 0.1),
                -4px -4px 8px rgba(255, 255, 255, 0.7),
                inset 2px 2px 4px rgba(0, 0, 0, 0.05),
                inset -2px -2px 4px rgba(255, 255, 255, 0.6);
            transform: translateY(2px);
            color: #222;
        }

        .btn-primary:active {
            box-shadow:
                inset 4px 4px 8px rgba(0, 0, 0, 0.1),
                inset -4px -4px 8px rgba(255, 255, 255, 0.7);
            transform: translateY(4px);
        }

        .alert {
            border-radius: 16px;
            border: none;
            box-shadow:
                4px 4px 8px rgba(0, 0, 0, 0.1),
                -4px -4px 8px rgba(255, 255, 255, 0.7);
            padding: 12px 16px;
            font-weight: 500;
        }

        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }

        .decoration {
            position: absolute;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            opacity: 0.1;
            z-index: 0;
        }

        .decoration-1 {
            background: #333;
            top: -40px;
            right: -40px;
            box-shadow: 8px 8px 16px rgba(0, 0, 0, 0.2);
        }

        .decoration-2 {
            background: #666;
            bottom: -50px;
            left: -50px;
            box-shadow: -8px -8px 16px rgba(0, 0, 0, 0.2);
        }
    </style>
</head>

<body>
    <div class="container mt-5" style="max-width:400px;">
        <div class="decoration decoration-1"></div>
        <div class="decoration decoration-2"></div>

        <h3 class="text-center mb-4"> Iniciar sesión</h3>

        @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="mb-3">
                <label>Usuario o Email</label>
                <input type="text" name="usuario" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Contraseña</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-primary w-100">Entrar</button>
        </form>
    </div>
</body>

</html>