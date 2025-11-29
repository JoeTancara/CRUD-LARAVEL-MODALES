<!DOCTYPE html>
<html>
<head>
    <title>CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="p-4">
<button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#createModal">
    AGREGAR
</button>

<table class="table table-bordered">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>NOMBRE</th>
            <th>PRECIO</th>
            <th>DESCRIPCION</th>
            <th>ACCIONES</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($menu as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->nombre }}</td>
            <td>{{ $m->precio }}</td>
            <td>{{ $m->descripcion }}</td>
            <td>
                <button 
                    class="btn btn-warning btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#editModal{{ $m->id }}">
                    Editar
                </button>
                <button 
                    class="btn btn-danger btn-sm"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteModal{{ $m->id }}">
                    Borrar
                </button>
            </td>
        </tr>
        <div class="modal fade" id="editModal{{ $m->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('menu.update', $m->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">MODAL DE EDITAR MENU</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            <label>Nombre:</label>
                            <input type="text" name="nombre" class="form-control" value="{{ $m->nombre}}" required>

                            <label class="mt-2">Precio:</label>
                            <input type="number" step="0.01" name="precio" class="form-control"  value="{{ $m->precio}}" required>

                            <label class="mt-2">Descripción:</label>
                            <textarea name="descripcion" class="form-control">{{ $m->descripcion }}</textarea>
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button class="btn btn-primary">ACTULIZAR</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        <div class="modal fade" id="deleteModal{{ $m->id }}" tabindex="-1">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('menu.destroy', $m->id) }}">
                    @csrf
                    @method('DELETE')

                    <div class="modal-content">
                        <div class="modal-header bg-danger text-white">
                            <h5 class="modal-title">MODAL DE ELIMINAR MENU</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">
                            Quieres eliminar el siguiente menu => {{$m->nombre}}
                        </div>

                        <div class="modal-footer">
                            <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button class="btn btn-primary">ELIMINAR</button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
        @endforeach
    </tbody>
</table>

<div class="modal fade" id="createModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="{{ route('menu.store') }}">
            @csrf

            <div class="modal-content">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">MODAL DE AGREGAR MENU</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label>Nombre:</label>
                    <input type="text" name="nombre" class="form-control" required>

                    <label class="mt-2">Precio:</label>
                    <input type="number" step="0.01" name="precio" class="form-control" required>

                    <label class="mt-2">Descripción:</label>
                    <textarea name="descripcion" class="form-control"></textarea>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button class="btn btn-primary">Guardar</button>
                </div>
            </div>

        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
