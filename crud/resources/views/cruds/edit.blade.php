<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Inscripción</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;
            color: #e5e7eb;
            margin: 0;
            padding: 40px;
        }

        h1 {
            text-align: center;
            color: #38bdf8;
            margin-bottom: 30px;
        }

        .container {
            max-width: 520px;
            margin: auto;
            background: #020617;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.5);
        }

        label {
            font-weight: bold;
            color: #94a3b8;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
            margin-bottom: 20px;
            border-radius: 6px;
            border: none;
            background: #020617;
            color: #e5e7eb;
            outline: 1px solid #1e293b;
        }

        input[readonly] {
            background: #020617;
            color: #94a3b8;
            cursor: not-allowed;
        }

        input:focus {
            outline: 2px solid #38bdf8;
        }

        .button-container {
            display: flex;
            justify-content: space-between;
            margin-top: 25px;
        }

        .form-button {
            padding: 10px 20px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-weight: bold;
            text-decoration: none;
            text-align: center;
        }

        .update-button {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            color: white;
        }

        .update-button:hover {
            background: linear-gradient(135deg, #0284c7, #0369a1);
        }

        .back-button {
            background: #334155;
            color: white;
        }

        .back-button:hover {
            background: #1e293b;
        }
    </style>
</head>

<body>

<h1>✏️ Editar Inscripción</h1>

<div class="container">
    <form method="POST" action="{{ route('usuarios.update', $usuario->codigo) }}">
        @csrf
        @method('PUT')

        <label for="codigo">Código</label>
        <input type="text" id="codigo" name="codigo" value="{{ $usuario->codigo }}" readonly>

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ $usuario->nombre }}" required>

        <label for="correo">Correo</label>
        <input type="email" id="correo" name="correo" value="{{ $usuario->correo }}" required>

        <div class="button-container">
            <a href="{{ route('usuarios.index') }}" class="form-button back-button">
                ⬅ Volver
            </a>

            <button type="submit" class="form-button update-button">
                🔄 Actualizar
            </button>
        </div>
    </form>
</div>

</body>
</html>