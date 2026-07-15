{if $standalone ?? false}{include file="Templates/Shared/header.tpl"}{include file="Templates/Shared/navbar.tpl"}{/if}
<div class="container mt-4">
    <h5>Editar usuario</h5>
    {if $error != ""}
        <div class="alert alert-danger">{$error}</div>
    {/if}
    <form action="editUsuario/{$usuario->id}" method="POST">
    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       value="{$usuario->nombre}" required>
            </div>
            <div class="col-md-6">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido"
                       value="{$usuario->apellido}" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="dni" class="form-label">DNI</label>
                <input type="text" class="form-control" id="dni" name="dni"
                       value="{$usuario->dni}" required>
            </div>
            <div class="col-md-6">
                <label for="rol" class="form-label">Rol</label>
                <select class="form-select" id="rol" name="rol">
                    <option value="cliente"   {if $usuario->rol == 'cliente'}  selected{/if}>Cliente</option>
                    <option value="prestador" {if $usuario->rol == 'prestador'}selected{/if}>Prestador</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="{$usuario->email}" required>
        </div>

        <button class="btn btn-primary" type="submit">Guardar cambios</button>
        <a href="usuariosHome" class="btn btn-outline-secondary ms-2">Cancelar</a>
    </form>
</div>
{if $standalone ?? false}{include file="Templates/Shared/footer.tpl"}{/if}
