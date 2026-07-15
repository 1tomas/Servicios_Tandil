<?php
/* Smarty version 5.8.0, created on 2026-07-15 13:43:57
  from 'file:./Templates/Cliente/catalogo.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a57727dbf1d65_79163139',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '34b1c5c8844c7b652381931560266e8a34ad6b86' => 
    array (
      0 => './Templates/Cliente/catalogo.tpl',
      1 => 1784126304,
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
function content_6a57727dbf1d65_79163139 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Cliente';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <h3 class="mb-0">Profesionales disponibles</h3>
        <form method="GET" action="catalogo" class="d-flex gap-2 flex-wrap">
            <input type="hidden" name="action" value="catalogo">
            <input type="search" class="form-control" name="q" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('busqueda')), ENT_QUOTES, 'UTF-8');?>
"
                   placeholder="Buscar por servicio o nombre..." style="min-width:220px;">
            <select class="form-select" name="rubro" onchange="this.form.submit()">
                <option value="">Todos los rubros</option>
                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('rubros'), 'r');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach0DoElse = false;
?>
                    <option value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('r')->categoria), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->getValue('rubro_activo') == $_smarty_tpl->getValue('r')->categoria) {?>selected<?php }?>>
                        <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('r')->categoria), ENT_QUOTES, 'UTF-8');?>

                    </option>
                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
            </select>
            <button type="submit" class="btn btn-primary">Buscar</button>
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
                        <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->foto_perfil), ENT_QUOTES, 'UTF-8');?>
"
                             class="card-img-top" style="height:200px; object-fit:cover;"
                             alt="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->nombre), ENT_QUOTES, 'UTF-8');?>
">
                    <?php } else { ?>
                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center text-white"
                             style="height:200px; font-size:42px;">
                            <?php echo htmlspecialchars((string) (mb_strtoupper((string) substr((string) $_smarty_tpl->getValue('p')->nombre, (int) 0, (int) 1) ?? '', 'UTF-8')), ENT_QUOTES, 'UTF-8');?>

                        </div>
                    <?php }?>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->apellido), ENT_QUOTES, 'UTF-8');?>
</h5>

                        <?php if ($_smarty_tpl->getValue('p')->categoria) {?>
                            <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->categoria), ENT_QUOTES, 'UTF-8');?>
</span>
                        <?php }?>

                        <p class="mb-1"><strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->titulo), ENT_QUOTES, 'UTF-8');?>
</strong></p>
                        <p class="card-text text-muted">
                            <?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('truncate')((($tmp = $_smarty_tpl->getValue('p')->descripcion ?? null)===null||$tmp==='' ? 'Sin descripción.' ?? null : $tmp),90)), ENT_QUOTES, 'UTF-8');?>

                        </p>

                        <div class="mb-2">
                            <?php if ($_smarty_tpl->getValue('p')->cantidad_resenas > 0) {?>
                                <span class="text-warning">★</span>
                                <small class="text-muted"><?php echo htmlspecialchars((string) (sprintf("%.1f",$_smarty_tpl->getValue('p')->promedio_puntuacion)), ENT_QUOTES, 'UTF-8');?>
 (<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->cantidad_resenas), ENT_QUOTES, 'UTF-8');?>
 reseñas)</small>
                            <?php } else { ?>
                                <small class="text-muted">Sin reseñas todavía</small>
                            <?php }?>
                        </div>

                        <a href="verProfesional/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')->profesional_id), ENT_QUOTES, 'UTF-8');?>
" class="btn btn-primary w-100">Ver perfil</a>
                    </div>
                </div>
            </div>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        <?php } else { ?>
            <div class="col-12">
                <p class="text-center text-muted py-5">
                    <?php if ($_smarty_tpl->getValue('busqueda')) {?>
                        No encontramos resultados para "<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('busqueda')), ENT_QUOTES, 'UTF-8');?>
".
                    <?php } else { ?>
                        No hay profesionales disponibles en este rubro todavía.
                    <?php }?>
                </p>
            </div>
        <?php }?>
    </div>

    <?php if ($_smarty_tpl->getValue('total_paginas') > 1) {?>
    <nav class="d-flex justify-content-center mt-3 mb-5">
        <ul class="pagination">
            <?php
$_smarty_tpl->assign('p', null);$_smarty_tpl->tpl_vars['p']->step = 1;$_smarty_tpl->tpl_vars['p']->total = (int) ceil(($_smarty_tpl->tpl_vars['p']->step > 0 ? $_smarty_tpl->getValue('total_paginas')+1 - (1) : 1-($_smarty_tpl->getValue('total_paginas'))+1)/abs($_smarty_tpl->tpl_vars['p']->step));
if ($_smarty_tpl->tpl_vars['p']->total > 0) {
for ($_smarty_tpl->tpl_vars['p']->value = 1, $_smarty_tpl->tpl_vars['p']->iteration = 1;$_smarty_tpl->tpl_vars['p']->iteration <= $_smarty_tpl->tpl_vars['p']->total;$_smarty_tpl->tpl_vars['p']->value += $_smarty_tpl->tpl_vars['p']->step, $_smarty_tpl->tpl_vars['p']->iteration++) {
$_smarty_tpl->tpl_vars['p']->first = $_smarty_tpl->tpl_vars['p']->iteration === 1;$_smarty_tpl->tpl_vars['p']->last = $_smarty_tpl->tpl_vars['p']->iteration === $_smarty_tpl->tpl_vars['p']->total;?>
                <li class="page-item <?php if ($_smarty_tpl->getValue('p') == $_smarty_tpl->getValue('pagina')) {?>active<?php }?>">
                    <a class="page-link"
                       href="catalogo?pagina=<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')), ENT_QUOTES, 'UTF-8');
if ($_smarty_tpl->getValue('rubro_activo')) {?>&rubro=<?php echo rawurlencode((string)$_smarty_tpl->getValue('rubro_activo'));
}
if ($_smarty_tpl->getValue('busqueda')) {?>&q=<?php echo rawurlencode((string)$_smarty_tpl->getValue('busqueda'));
}?>">
                        <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('p')), ENT_QUOTES, 'UTF-8');?>

                    </a>
                </li>
            <?php }
}
?>
        </ul>
    </nav>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
