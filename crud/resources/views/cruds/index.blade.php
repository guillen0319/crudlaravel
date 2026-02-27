<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Inscritos</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #0f172a;
            color: #e5e7eb;
            margin: 0;
            padding: 40px;
        }

        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        h1 {
            font-size: 28px;
            color: #38bdf8;
            margin: 0;
        }

        .button-new {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
            transition: transform 0.2s;
        }

        .button-new:hover {
            transform: scale(1.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #020617;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0,0,0,0.4);
        }

        thead {
            background: #020617;
        }

        th, td {
            padding: 14px;
            text-align: center;
        }

        th {
            color: #38bdf8;
            border-bottom: 1px solid #1e293b;
        }

        tbody tr {
            border-bottom: 1px solid #1e293b;
        }

        tbody tr:hover {
            background: #020617;
        }

        .actions {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .button-edit {
            background: #0ea5e9;
            color: white;
            padding: 6px 12px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .button-edit:hover {
            background: #0284c7;
        }

        .form-delete {
            display: inline;
        }

        .button-delete {
            background: #dc2626;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .button-delete:hover {
            background: #b91c1c;
        }

        footer {
            margin-top: 40px;
            text-align: center;
            font-size: 13px;
            color: #94a3b8;
        }
    </style>
</head>

<body>

<header>
    <h1>📊 Lista de Inscritos</h1>
    <a href="{{ route('usuarios.create') }}" class="button-new">
        ➕ Nueva inscripción
    </a>
</header>

<table>
    <thead>
        <tr>
            <th>Código</th>
            <th>Nombre</th>
            <th>Correo</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        @foreach($usuarios as $usuario)
        <tr>
            <td>{{ $usuario->codigo }}</td>
            <td>{{ $usuario->nombre }}</td>
            <td>{{ $usuario->correo }}</td>
            <td class="actions">
                <a href="{{ route('usuarios.edit', $usuario->codigo) }}" class="button-edit">
                    ✏️ Editar
                </a>

                <form action="{{ route('usuarios.destroy', $usuario->codigo) }}" method="POST" class="form-delete">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="button-delete">
                        🗑️ Eliminar
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<footer>
    Sistema CRUD · Ingeniería de Sistemas Tecnológicos · Laravel
</footer>

</body>
</html>