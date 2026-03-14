<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>CRUD Superhéroes - Actividad 8</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Lista de Superhéroes</h2>
    <a href="{{ route('superheroes.create') }}" class="btn btn-primary mb-3">Registrar Nuevo</a>
    
    <table class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Foto</th>
                <th>Nombre Real</th>
                <th>Nombre Héroe</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($superheroes as $hero)
            <tr>
                <td><img src="{{ $hero->foto_url }}" width="100" alt="Foto"></td>
                <td>{{ $hero->nombre_real }}</td>
                <td>{{ $hero->nombre_superheroe }}</td>
                <td>
                    <form action="{{ route('superheroes.destroy', $hero->id) }}" method="POST">
                        <a href="{{ route('superheroes.show', $hero->id) }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="{{ route('superheroes.edit', $hero->id) }}" class="btn btn-warning btn-sm">Editar</a>
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Borrar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
</body>
</html>