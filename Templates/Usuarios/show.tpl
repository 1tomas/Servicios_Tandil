{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <a href="usuariosHome" class="btn btn-outline-secondary btn-sm mb-3">← Volver a usuarios</a>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h4>{$usuario->nombre} {$usuario->apellido}</h4>
                <hr>
                <p><strong>ID:</strong> {$usuario->id}</p>
                <p><strong>DNI:</strong> <code>{$usuario->dni}</code></p>
                <p><strong>Email:</strong> {$usuario->email}</p>
                <p><strong>Rol:</strong>
                    <span class="badge {if $usuario->rol == 'prestador'}bg-primary{else}bg-secondary{/if}">
                        {$usuario->rol}
                    </span>
                </p>
                <p><strong>Estado:</strong>
                    <span class="badge {if $usuario->activo}bg-success{else}bg-danger{/if}">
                        {if $usuario->activo}Activo{else}Inactivo{/if}
                    </span>
                </p>
                <p><strong>Documento:</strong>
                    <span class="badge {if $usuario->documento_validado}bg-success{else}bg-warning text-dark{/if}">
                        {if $usuario->documento_validado}Validado{else}Pendiente{/if}
                    </span>
                </p>
                <p><strong>Registrado:</strong> {$usuario->creado_en|date_format:'%d/%m/%Y'}</p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h5>Foto del DNI (frente)</h5>
                {if $usuario->ruta_foto_dni_frente}
                    <img src="{$smarty.const.BASE_URL}Public/uploads/docs/{$usuario->ruta_foto_dni_frente}"
                         alt="Foto del DNI" class="img-fluid rounded mb-3">
                    {if isset($smarty.session.readyLogged) && !$usuario->documento_validado}
                        <div class="btn-group w-100">
                            <form action="validarDocumento/{$usuario->id}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Validar el documento?')">
                                <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                <button type="submit" class="btn btn-success">✓ Validar</button>
                            </form>
                            <form action="rechazarDocumento/{$usuario->id}" method="POST" class="d-inline"
                                  onsubmit="return confirm('¿Rechazar el documento?')">
                                <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                <input type="hidden" name="motivo" value="Rechazado por el administrador.">
                                <button type="submit" class="btn btn-danger">✕ Rechazar</button>
                            </form>
                        </div>
                    {/if}
                {else}
                    <p class="text-muted">Este usuario no subió ningún documento.</p>
                {/if}
            </div>
        </div>
    </div>

    {if isset($smarty.session.readyLogged)}
        {include file="Templates/Usuarios/edit.tpl"}
    {/if}
</div>

{include file="Templates/Shared/footer.tpl"}
