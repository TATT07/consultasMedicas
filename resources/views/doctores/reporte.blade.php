<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Doctores</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
        th { background-color: #1976D2; color: white; }
        h2 { text-align: center; color: #1976D2; }
    </style>
</head>
<body>
    <h2>🏥 Reporte de Doctores</h2>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Horario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($doctores as $d)
                <tr>
                    <td>{{ $d->nombre }}</td>
                    <td>{{ $d->especialidad }}</td>
                    <td>{{ $d->email }}</td>
                    <td>{{ $d->telefono }}</td>
                    <td>{{ $d->horario }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
