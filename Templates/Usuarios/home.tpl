{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Usuarios</h3>
        <div class="btn-group">
            <a href="usuariosHome" class="btn btn-sm {if $filtro_rol == ''}btn-secondary{else}btn-outline-secondary{/if}">Todos</a>
            <a href="usuariosHome?rol=cliente" class="btn btn-sm {if $filtro_rol == 'cliente'}btn-secondary{else}btn-outline-secondary{/if}">Clientes</a>
            <a href="usuariosHome?rol=prestador" class="btn btn-sm {if $filtro_rol == 'prestador'}btn-secondary{else}btn-outline-secondary{/if}">Prestadores</a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nombre</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Rol</th>
                    <th>Estado</th>
                    <th>Documento</th>
                    <th class="text-center">Acciones</th>
                </tr>
            </thead>
            <tbody>
                {if $usuarios}
                    {foreach $usuarios as $u}
                    <tr class="{if !$u->activo}table-secondary{/if}">
                        <td>{$u->id}</td>
                        <td>
                            <a href="getUsuario/{$u->id}" class="text-decoration-none fw-bold">
                                {$u->nombre} {$u->apellido}
                            </a>
                            <br><small class="text-muted">{$u->creado_en|date_format:'%d/%m/%Y'}</small>
                        </td>
                        <td><code>{$u->dni}</code></td>
                        <td>{$u->email}</td>
                        <td>
                            <span class="badge {if $u->rol == 'prestador'}bg-primary{else}bg-secondary{/if}">
                                {$u->rol}
                            </span>
                        </td>
                        <td>
                            <span class="badge {if $u->activo}bg-success{else}bg-danger{/if}">
                                {if $u->activo}Activo{else}Inactivo{/if}
                            </span>
                        </td>
                        <td>
                            <span class="badge {if $u->documento_validado}bg-success{else}bg-warning text-dark{/if}">
                                {if $u->documento_validado}Validado{else}Pendiente{/if}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group">
                                <a href="getUsuario/{$u->id}" class="btn btn-sm btn-outline-info">Ver</a>
                                {if isset($smarty.session.readyLogged)}
                                    <a href="editUsuario/{$u->id}" class="btn btn-sm btn-warning">Editar</a>
                                    <form action="toggleUsuario/{$u->id}" method="POST" class="d-inline"
                                          onsubmit="return confirm('{if $u->activo}¿Desactivar{else}¿Activar{/if} a {$u->nombre}?')">
                                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                        <button type="submit" class="btn btn-sm {if $u->activo}btn-outline-secondary{else}btn-outline-success{/if}">
                                            {if $u->activo}Desactivar{else}Activar{/if}
                                        </button>
                                    </form>
                                    <form action="deleteUsuario/{$u->id}" method="POST" class="d-inline"
                                          onsubmit="return confirm('¿Eliminar permanentemente a {$u->nombre} {$u->apellido}?')">
                                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                        <button type="submit" class="btn btn-sm btn-danger">Borrar</button>
                                    </form>
                                {/if}
                            </div>
                        </td>
                    </tr>
                    {/foreach}
                {else}
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">No hay usuarios registrados.</td>
                    </tr>
                {/if}
            </tbody>
        </table>
    </div>
</div>

{include file="Templates/Shared/footer.tpl"}
