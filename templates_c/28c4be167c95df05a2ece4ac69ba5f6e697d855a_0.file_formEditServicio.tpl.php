<?php
/* Smarty version 5.8.0, created on 2026-06-17 22:05:20
  from 'file:Templates/Services/formEditServicio.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a32fe00db0237_88084679',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '28c4be167c95df05a2ece4ac69ba5f6e697d855a' => 
    array (
      0 => 'Templates/Services/formEditServicio.tpl',
      1 => 1781301424,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_6a32fe00db0237_88084679 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Services';
?><div class="container mt-4">
    <h5>Editar servicio</h5>
    <form action="editServicio/<?php echo $_smarty_tpl->getValue('servicio')->id;?>
" method="POST">

        <div class="mb-3">
            <label for="titulo" class="form-label">Título</label>
            <input type="text" class="form-control" id="titulo" name="titulo"
                   value="<?php echo $_smarty_tpl->getValue('servicio')->titulo;?>
" required>
        </div>

        <div class="mb-3">
            <label for="descripcion" class="form-label">Descripción</label>
            <textarea class="form-control" id="descripcion" name="descripcion" rows="3"><?php echo $_smarty_tpl->getValue('servicio')->descripcion;?>
</textarea>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="categoria" class="form-label">Categoría</label>
                <input type="text" class="form-control" id="categoria" name="categoria"
                       value="<?php echo $_smarty_tpl->getValue('servicio')->categoria;?>
"
                       list="categorias-edit-list">
                <datalist id="categorias-edit-list">
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('usuarios'), 'u');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('u')->value) {
$foreach0DoElse = false;
?>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    <option value="Hogar">
                    <option value="Tecnología">
                    <option value="Salud">
                    <option value="Educación">
                </datalist>
            </div>
            <div class="col-md-3">
                <label for="precio" class="form-label">Precio (AR$)</label>
                <input type="number" step="0.01" class="form-control" id="precio" name="precio"
                       value="<?php echo $_smarty_tpl->getValue('servicio')->precio;?>
">
            </div>
            <div class="col-md-3">
                <label for="estado" class="form-label">Estado</label>
                <select class="form-select" id="estado" name="estado">
                    <option value="activo"  <?php if ($_smarty_tpl->getValue('servicio')->estado == 'activo') {?> selected<?php }?>>Activo</option>
                    <option value="pausado" <?php if ($_smarty_tpl->getValue('servicio')->estado == 'pausado') {?>selected<?php }?>>Pausado</option>
                </select>
            </div>
        </div>

        <button class="btn btn-primary" type="submit">Guardar cambios</button>
        <a href="serviciosHome" class="btn btn-outline-secondary ms-2">Cancelar</a>
    </form>
</div>
<?php }
}
