{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de Categorías</h3>
        <a href="{$smarty.const.BASE_URL}home" class="btn btn-secondary">Volver al Panel</a>
    </div>

    <!-- Nueva categoría -->
    <div class="card p-3 mb-4">
        <form action="crearCategoria" method="POST" class="row g-2 align-items-end">
            <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
            <div class="col-auto flex-grow-1">
                <label class="form-label mb-1">Nueva categoría</label>
                <input type="text" class="form-control" name="nombre" placeholder="Ej: Jardinería" required>
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-primary">+ Agregar</button>
            </div>
        </form>
    </div>

    <!-- Categorías activas -->
    <div class="card p-3 mb-4">
        <h5 class="mb-3">Categorías activas</h5>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    {if $categorias}
                        {foreach $categorias as $c}
                        <tr>
                            <td><strong>{$c->categoria}</strong></td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditar{$c->categoria|escape:'url'}">
                                    ✏️ Editar
                                </button>
                                <form action="deleteCategoria/{$c->categoria|escape:'url'}" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar «{$c->categoria}»? Los servicios con ese rubro quedarán sin categoría activa.')">
                                    <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">🗑️ Eliminar</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal de edición -->
                        <div class="modal fade" id="modalEditar{$c->categoria|escape:'url'}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="editCategoria" method="POST">
                                        <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                        <input type="hidden" name="viejo_nombre" value="{$c->categoria}">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar categoría</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label">Nuevo nombre</label>
                                            <input type="text" class="form-control" name="nuevo_nombre"
                                                   value="{$c->categoria}" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        {/foreach}
                    {else}
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">No hay categorías activas.</td>
                        </tr>
                    {/if}
                </tbody>
            </table>
        </div>
    </div>

    <!-- Categorías eliminadas que tienen servicios activos -->
    {if $categorias_huerfanas}
    <div class="card p-3 border-warning">
        <h5 class="mb-1">Rubros eliminados con servicios activos
            <span class="badge bg-warning text-dark">{$categorias_huerfanas|count}</span>
        </h5>
        <p class="text-muted small mb-3">
            Estos rubros fueron eliminados pero hay servicios aprobados que los usan.
            Podés restaurarlos para que vuelvan a aparecer como filtro en el catálogo.
        </p>
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Rubro</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    {foreach $categorias_huerfanas as $rubro}
                    <tr>
                        <td class="text-muted"><em>{$rubro}</em></td>
                        <td class="text-center">
                            <form action="restaurarCategoria/{$rubro|escape:'url'}" method="POST">
                                <input type="hidden" name="csrf_token" value="{$smarty.session.csrf_token}">
                                <button type="submit" class="btn btn-sm btn-success">↩ Restaurar</button>
                            </form>
                        </td>
                    </tr>
                    {/foreach}
                </tbody>
            </table>
        </div>
    </div>
    {/if}

</div>

{include file="Templates/Shared/footer.tpl"}
