<?php
/* Smarty version 5.8.0, created on 2026-06-18 23:39:06
  from 'file:./Templates/Admin/categoriasHome.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a34657a392573_05751972',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '32e38579300900a0125efed020526dd27ff42574' => 
    array (
      0 => './Templates/Admin/categoriasHome.tpl',
      1 => 1781818612,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/header.tpl' => 1,
    'file:Templates/navbar.tpl' => 1,
    'file:Templates/footer.tpl' => 1,
  ),
))) {
function content_6a34657a392573_05751972 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Admin';
$_smarty_tpl->renderSubTemplate("file:Templates/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Gestión de Categorías</h3>
        <a href="<?php echo (defined('BASE_URL') ? constant('BASE_URL') : null);?>
home" class="btn btn-secondary">Volver al Panel</a>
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
                    <?php if ($_smarty_tpl->getValue('categorias')) {?>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('categorias'), 'c');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('c')->value) {
$foreach0DoElse = false;
?>
                        <tr>
                            <td><strong><?php echo $_smarty_tpl->getValue('c')->categoria;?>
</strong></td>
                            <td class="text-center">
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modalEditar<?php echo rawurlencode((string)$_smarty_tpl->getValue('c')->categoria);?>
">
                                    ✏️ Editar
                                </button>
                                <a href="deleteCategoria/<?php echo rawurlencode((string)$_smarty_tpl->getValue('c')->categoria);?>
"
                                   class="btn btn-sm btn-outline-danger"
                                   onclick="return confirm('¿Eliminar «<?php echo $_smarty_tpl->getValue('c')->categoria;?>
»? Esto afectará a los servicios asociados.')">
                                   🗑️ Eliminar
                                </a>
                            </td>
                        </tr>

                        <!-- Modal de edición para esta categoría -->
                        <div class="modal fade" id="modalEditar<?php echo rawurlencode((string)$_smarty_tpl->getValue('c')->categoria);?>
" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form action="editCategoria" method="POST">
                                        <input type="hidden" name="viejo_nombre" value="<?php echo $_smarty_tpl->getValue('c')->categoria;?>
">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Editar categoría</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <label class="form-label">Nuevo nombre</label>
                                            <input type="text" class="form-control" name="nuevo_nombre"
                                                   value="<?php echo $_smarty_tpl->getValue('c')->categoria;?>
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
                            <td colspan="2" class="text-center text-muted py-4">No hay categorías registradas.</td>
                        </tr>
                    <?php }?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
