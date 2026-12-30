<div class="p-4" wire:key="user-management-component">
    @if (session()->has('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
    @endif

    <div class="card p-3">
        <h5>{{ $isEditing ? 'Editando Usuario' : 'Registrar Nuevo Usuario' }}</h5>
        <div class="row">
            <div class="col-md-3 mt-2"><input wire:model="name" class="form-control" placeholder="Nombres">@error('name') <small class="text-danger">{{ $message }}</small> @enderror</div>
            <div class="col-md-3 mt-2"><input wire:model="apellido" class="form-control" placeholder="Apellidos">@error('apellido') <small class="text-danger">{{ $message }}</small> @enderror</div>
            <div class="col-md-3 mt-2"><input wire:model="ci" class="form-control" placeholder="CI">@error('ci') <small class="text-danger">{{ $message }}</small> @enderror</div>
            <div class="col-md-3 mt-2"><input wire:model="celular" class="form-control" placeholder="Celular">@error('celular') <small class="text-danger">{{ $message }}</small> @enderror</div>
            <div class="col-md-3 mt-2"><input wire:model="nickname" class="form-control" placeholder="Nickname">@error('nickname') <small class="text-danger">{{ $message }}</small> @enderror</div>
            <div class="col-md-3 mt-2"><input wire:model="email" class="form-control" placeholder="Email">@error('email') <small class="text-danger">{{ $message }}</small> @enderror</div>
            <div class="col-md-3 mt-2">
                <select wire:model="role" class="form-control">
                    <option value="empleado">Empleado</option>
                    <option value="administrador">Administrador</option>
                </select>
            </div>
            <div class="col-md-3 mt-2"><input type="password" wire:model="password" class="form-control" placeholder="Contraseña">@error('password') <small class="text-danger">{{ $message }}</small> @enderror</div>
        </div>

        <div class="mt-3">
            @if($isEditing)
            <button wire:click="update" class="btn btn-success">Actualizar Cambios</button>
            <button wire:click="closeModal" class="btn btn-secondary">Cancelar Edición</button>
            @else
            <button wire:click="save" class="btn btn-primary">Guardar Usuario</button>
            @endif
        </div>
    </div>

    <table class="table table-bordered mt-4">
        <thead style="background-color: #1a429b; color: white;">
            <tr>
                <th>Nombre Completo</th>
                <th>Nickname</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->name }} {{ $user->apellido }}</td>
                <td>{{ $user->nickname }}</td>
                <td>{{ $user->email }}</td>
                <td>
                    <button wire:click="edit({{ $user->id }})" class="btn btn-sm btn-warning">Editar</button>
                    <button onclick="confirm('¿Está seguro de eliminar a {{ $user->name }}?') || event.stopImmediatePropagation()" wire:click="delete({{ $user->id }})" class="btn btn-sm btn-danger">Eliminar</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="modal fade" id="userModal" wire:ignore.self>
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header" style="background: #1a429b; color: white;">
                    <h5 class="modal-title">{{ $isEditing ? 'Editar Usuario' : 'Nuevo Usuario' }}</h5>
                </div>
                <div class="modal-body">
                    <small class="text-muted">Deja en blanco los campos que no deseas cambiar.</small>
                    <input wire:model="name" class="form-control mb-2" placeholder="Nombre">
                    <input wire:model="apellido" class="form-control mb-2" placeholder="Apellido">
                    <input wire:model="email" class="form-control mb-2" placeholder="Email">
                    @error('email') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror
                    <input wire:model="ci" class="form-control mb-2" placeholder="CI">
                    <input wire:model="celular" class="form-control mb-2" placeholder="Celular">
                    <input wire:model="nickname" class="form-control mb-2" placeholder="Nickname">
                    @error('nickname') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror
                    <hr>
                    <input type="password" wire:model="password" class="form-control mb-2" placeholder="Nueva contraseña (opcional)">
                    @error('password') <small class="text-danger d-block mb-2">{{ $message }}</small> @enderror
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" wire:click="closeModal" data-dismiss="modal">Cerrar</button>

                    <div @if($isEditing) style="display:block" @else style="display:none" @endif>
                        <button wire:click="update" class="btn btn-success">Actualizar Usuario</button>
                    </div>

                    <div @if(!$isEditing) style="display:block" @else style="display:none" @endif>
                        <button wire:click="save" class="btn btn-primary">Guardar Usuario</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4 p-3">
        <h5>Historial de Movimientos (Usuarios)</h5>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Acción</th>
                    <th>Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                @foreach($logs as $log)
                <tr>
                    <td>{{ $log->user->name ?? 'Sistema' }}</td>
                    <td>{{ $log->action }}</td>
                    <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>