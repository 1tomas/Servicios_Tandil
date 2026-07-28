<?php
/* Smarty version 5.8.0, created on 2026-07-15 16:01:53
  from 'file:./Templates/Admin/categorias.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5792d1c3b752_55437353',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e3f89982cf28c0b1256caca511ed009d4584926b' => 
    array (
      0 => './Templates/Admin/categorias.tpl',
      1 => 1784127128,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/Shared/header.tpl' => 1,
    'file:Templates/Shared/navbar.tpl' => 1,
    'file:Templates/Shared/footer.tpl' => 1,
  ),
))) {
function content_6a5792d1c3b752_55437353 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Admin';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de Categorías</h3>
        <a href="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
home" class="btn btn-secondary">Volver al Panel</a>
    </div>

    <!-- Nueva categoría -->
    <div class="card p-3 mb-4">
        <form action="crearCategoria" method="POST" class="row g-2 align-items-end">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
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
                    <?php if ($_smarty_tpl->getValue('categorias')) {?>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('categorias'), 'c');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('c')->value) {
$foreach0DoElse = false;
?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('c')->categoria), ENT_QUOTES, 'UTF-8');?>
</strong></td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditar<?php echo rawurlencode((string)$_smarty_tpl->getValue('c')->categoria);?>
">
                                    ✏️ Editar
                                </button>
                                <form action="deleteCategoria/<?php echo rawurlencode((string)$_smarty_tpl->getValue('c')->categoria);?>
" method="POST" class="d-inline"
                                      onsubmit="return confirm('¿Eliminar «<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('c')->categoria), ENT_QUOTES, 'UTF-8');?>
»? Los servicios con ese rubro quedarán sin categoría activa.')">
                                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">🗑️ Eliminar</button>
                                </form>
                            </td>
                        </tr>

                        <!-- Modal de edición -->
                        <div class="modal fade" id="modalEditar<?php echo rawurlencode((string)$_smarty_tpl->getValue('c')->categoria);?>
" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="editCategoria" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                        <input type="hidden" name="viejo_nombre" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('c')->categoria), ENT_QUOTES, 'UTF-8');?>
">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar categoría</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label">Nuevo nombre</label>
                                            <input type="text" class="form-control" name="nuevo_nombre"
                                                   value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('c')->categoria), ENT_QUOTES, 'UTF-8');?>
" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">Guardar</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="2" class="text-center text-muted py-4">No hay categorías activas.</td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Categorías eliminadas que tienen servicios activos -->
    <?php if ($_smarty_tpl->getValue('categorias_huerfanas')) {?>
    <div class="card p-3 border-warning">
        <h5 class="mb-1">Rubros eliminados con servicios activos
            <span class="badge bg-warning text-dark"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('categorias_huerfanas'))), ENT_QUOTES, 'UTF-8');?>
</span>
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
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('categorias_huerfanas'), 'rubro');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('rubro')->value) {
$foreach1DoElse = false;
?>
                    <tr>
                        <td class="text-muted"><em><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('rubro')), ENT_QUOTES, 'UTF-8');?>
</em></td>
                        <td class="text-center">
                            <form action="restaurarCategoria/<?php echo rawurlencode((string)$_smarty_tpl->getValue('rubro'));?>
" method="POST">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                                <button type="submit" class="btn btn-sm btn-success">↩ Restaurar</button>
                            </form>
                        </td>
                    </tr>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </tbody>
            </table>
        </div>
    </div>
    <?php }?>

</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
