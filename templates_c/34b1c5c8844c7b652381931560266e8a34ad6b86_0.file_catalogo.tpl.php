<?php
/* Smarty version 5.8.0, created on 2026-07-13 18:07:53
  from 'file:./Templates/Cliente/catalogo.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a550d59142407_19990917',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '34b1c5c8844c7b652381931560266e8a34ad6b86' => 
    array (
      0 => './Templates/Cliente/catalogo.tpl',
      1 => 1783796290,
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
function content_6a550d59142407_19990917 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Cliente';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>Profesionales disponibles</h3>
        <form method="GET" action="catalogo" class="d-flex">
            <select class="form-select" name="rubro" onchange="this.form.submit()">
                <option value="">Todos los rubros</option>
                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rubros'), 'r');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach0DoElse = false;
?>
                    <option value="<?php echo $_smarty_tpl->getValue('r')->categoria;?>
" <?php if ($_smarty_tpl->getValue('rubro_activo') == $_smarty_tpl->getValue('r')->categoria) {?>selected<?php }?>>
                        <?php echo $_smarty_tpl->getValue('r')->categoria;?>

                    </option>
                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
            </select>
            <input type="hidden" name="action" value="catalogo">
        </form>
    </div>

    <div class="row" id="catalogoGrid">
        <?php if ($_smarty_tpl->getValue('profesionales')) {?>
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('profesionales'), 'p');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('p')->value) {
$foreach1DoElse = false;
?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">
                    <?php if ($_smarty_tpl->getValue('p')->foto_perfil) {?>
                        <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('p')->foto_perfil;?>
"
                             class="card-img-top" style="height:200px; object-fit:cover;"
                             alt="<?php echo $_smarty_tpl->getValue('p')->nombre;?>
">
                    <?php } else { ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white"
                             style="height:200px; font-size:42px;">
                            <?php echo mb_strtoupper((string) substr((string) $_smarty_tpl->getValue('p')->nombre, (int) 0, (int) 1) ?? '', 'UTF-8');?>

                        </div>
                    <?php }?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $_smarty_tpl->getValue('p')->nombre;?>
 <?php echo $_smarty_tpl->getValue('p')->apellido;?>
</h5>

                        <?php if ($_smarty_tpl->getValue('p')->categoria) {?>
                            <span class="badge bg-secondary mb-2"><?php echo $_smarty_tpl->getValue('p')->categoria;?>
</span>
                        <?php }?>

                        <p class="card-text text-muted">
                            <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('truncate')((($tmp = $_smarty_tpl->getValue('p')->descripcion_servicio ?? null)===null||$tmp==='' ? 'Sin descripción.' ?? null : $tmp),90);?>

                        </p>

                        <div class="mb-2">
                            <?php if ($_smarty_tpl->getValue('p')->cantidad_resenas > 0) {?>
                                <span class="text-warning">★</span>
                                <small class="text-muted"><?php echo sprintf("%.1f",$_smarty_tpl->getValue('p')->promedio_puntuacion);?>
 (<?php echo $_smarty_tpl->getValue('p')->cantidad_resenas;?>
 reseñas)</small>
                            <?php } else { ?>
                                <small class="text-muted">Sin reseñas todavía</small>
                            <?php }?>
                        </div>

                        <a href="verProfesional/<?php echo $_smarty_tpl->getValue('p')->profesional_id;?>
" class="btn btn-primary w-100">Ver perfil</a>
                    </div>
                </div>
            </div>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        <?php } else { ?>
            <div class="col-12">
                <p class="text-center text-muted py-5">No hay profesionales disponibles en este rubro todavía.</p>
            </div>
        <?php }?>
    </div>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
