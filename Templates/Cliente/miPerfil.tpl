{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h3 class="mb-4">Mi perfil</h3>

            {if $exito}
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {$exito}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            {/if}
            {if $error}
                <div class="alert alert-danger">{$error}</div>
            {/if}

            <div class="card p-4">
                <form action="guardarMiPerfil" method="POST">
    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre"
                                   value="{$usuario->nombre}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" name="apellido"
                                   value="{$usuario->apellido}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" class="form-control" name="telefono"
                               value="{$usuario->telefono}" placeholder="Opcional">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" value="{$usuario->email}" disabled>
                        <div class="form-text">El email no se puede modificar desde aquí.</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">DNI</label>
                        <input type="text" class="form-control" value="{$usuario->dni}" disabled>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar cambios</button>
                </form>
            </div>

            {if $usuario->rol == 'prestador'}
                <div class="text-center mt-3">
                    <a href="profesional/panel" class="btn btn-link">Ir a mi panel profesional →</a>
                </div>
            {/if}
        </div>
    </div>
</div>

{include file="Templates/Shared/footer.tpl"}
