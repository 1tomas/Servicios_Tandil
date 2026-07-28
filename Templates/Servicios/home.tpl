{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de Servicios Publicados</h3>
        <a href="{$smarty.const.BASE_URL}serviciosPendientes" class="btn btn-warning fw-bold">
            Ir a Servicios Pendientes ⏳
        </a>
    </div>
    
    <p class="text-muted">Acá podés auditar y eliminar los servicios que ya están en el catálogo. Para aprobar las nuevas propuestas de los prestadores, usá la Bandeja de Pendientes.</p>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Prestador</th>
                        <th>Servicio</th>
                        <th>Categoría</th>
                        <th>Precio base</th>
                        <th>Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {if $servicios}
                        {foreach $servicios as $s}
                        <tr>
                            <td><strong>{$s->nombre} {$s->apellido}</strong></td>
                            <td>
                                {$s->titulo}<br>
                                <small class="text-muted">{$s->descripcion|truncate:60}</small>
                            </td>
                            <td><span class="badge bg-secondary">{$s->categoria}</span></td>
                            <td>${$s->precio}</td>
                            <td>
                                {if $s->estado == 'aprobado'}
                                    <span class="badge bg-success">Aprobado</span>
                                {else}
                                    <span class="badge bg-warning text-dark">{$s->estado|capitalize}</span>
                                {/if}
                            </td>
                            <td class="text-center">
                                <form action="deleteServicio/{$s->id}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Estás seguro de que querés dar de baja este servicio de forma permanente?')">
                                    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">🗑️ Eliminar</button>
                                </form>
                            </td>
                        </tr>
                        {/foreach}
                    {else}
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No hay servicios publicados en el sistema.</td>
                        </tr>
                    {/if}
                </tbody>
            </table>
        </div>
    </div>
</div>

{include file="Templates/Shared/footer.tpl"}