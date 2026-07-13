<?php
/* Smarty version 5.8.0, created on 2026-06-17 22:06:50
  from 'file:./Templates/Admin/formEditUsuario.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a32fe5a9b2ce3_81922054',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '15c0a7fc6f64f46a3d2db6ab6ab8fa7a9898b7e6' => 
    array (
      0 => './Templates/Admin/formEditUsuario.tpl',
      1 => 1781162746,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a32fe5a9b2ce3_81922054 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Admin';
?><div class="container mt-4">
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
<?php }
}
