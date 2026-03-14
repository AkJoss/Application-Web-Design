<div class="container mt-5">
    <h2>Registrar Superhéroe</h2>
    <form action="{{ route('superheroes.store') }}" method="POST">
        @csrf
        <div class="form-group">
            <label>Nombre Real:</label>
            <input type="text" name="nombre_real" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Nombre de Superhéroe:</label>
            <input type="text" name="nombre_superheroe" class="form-control" required>
        </div>
        <div class="form-group">
            <label>URL de la Foto:</label>
            <input type="url" name="foto_url" class="form-control" placeholder="https://ejemplo.com/foto.jpg" required>
        </div>
        <div class="form-group">
            <label>Información Adicional:</label>
            <textarea name="informacion_adicional" class="form-control" rows="3"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('superheroes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>