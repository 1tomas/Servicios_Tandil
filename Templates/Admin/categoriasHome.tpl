{include file="Templates/header.tpl"}
{include file="Templates/navbar.tpl"}

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de Categorías</h3>
        <a href="{$smarty.const.BASE_URL}home" class="btn btn-secondary">Volver al Panel</a>
    </div>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nombre de la Categoría</th>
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
                                <a href="deleteCategoria/{$c->categoria|escape:'url'}"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('¿Eliminar «{$c->categoria}»? Esto afectará a los servicios asociados.')">
                                   🗑️ Eliminar
                                </a>
                            </td>
                        </tr>

                        <!-- Modal de edición para esta categoría -->
                        <div class="modal fade" id="modalEditar{$c->categoria|escape:'url'}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="editCategoria" method="POST">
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
                            <td colspan="2" class="text-center text-muted py-4">No hay categorías registradas.</td>
                        </tr>
                    {/if}
                </tbody>
            </table>
        </div>
    </div>
</div>

{include file="Templates/footer.tpl"}
