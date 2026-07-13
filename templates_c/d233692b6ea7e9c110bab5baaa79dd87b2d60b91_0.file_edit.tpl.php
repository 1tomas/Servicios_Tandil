<?php
/* Smarty version 5.8.0, created on 2026-07-11 18:00:40
  from 'file:Templates/Usuarios/edit.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5268a83e5448_26022886',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd233692b6ea7e9c110bab5baaa79dd87b2d60b91' => 
    array (
      0 => 'Templates/Usuarios/edit.tpl',
      1 => 1783725320,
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
function content_6a5268a83e5448_26022886 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Usuarios';
if ($_smarty_tpl->getValue('standalone') ?? false) {
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}?>
<div class="container mt-4">
    <h5>Editar usuario</h5>
    <?php if ($_smarty_tpl->getValue('error') != '') {?>
        <div class="alert alert-danger"><?php echo $_smarty_tpl->getValue('error');?>
</div>
    <?php }?>
    <form action="editUsuario/<?php echo $_smarty_tpl->getValue('usuario')->id;?>
" method="POST">

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" class="form-control" id="nombre" name="nombre"
                       value="<?php echo $_smarty_tpl->getValue('usuario')->nombre;?>
" required>
            </div>
            <div class="col-md-6">
                <label for="apellido" class="form-label">Apellido</label>
                <input type="text" class="form-control" id="apellido" name="apellido"
                       value="<?php echo $_smarty_tpl->getValue('usuario')->apellido;?>
" required>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="dni" class="form-label">DNI</label>
                <input type="text" class="form-control" id="dni" name="dni"
                       value="<?php echo $_smarty_tpl->getValue('usuario')->dni;?>
" required>
            </div>
            <div class="col-md-6">
                <label for="rol" class="form-label">Rol</label>
                <select class="form-select" id="rol" name="rol">
                    <option value="cliente"   <?php if ($_smarty_tpl->getValue('usuario')->rol == 'cliente') {?>  selected<?php }?>>Cliente</option>
                    <option value="prestador" <?php if ($_smarty_tpl->getValue('usuario')->rol == 'prestador') {?>selected<?php }?>>Prestador</option>
                </select>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email"
                   value="<?php echo $_smarty_tpl->getValue('usuario')->email;?>
" required>
        </div>

        <button class="btn btn-primary" type="submit">Guardar cambios</button>
        <a href="usuariosHome" class="btn btn-outline-secondary ms-2">Cancelar</a>
    </form>
</div>
<?php if ($_smarty_tpl->getValue('standalone') ?? false) {
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
}
