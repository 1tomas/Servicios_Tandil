<?php
/* Smarty version 5.8.0, created on 2026-06-17 22:05:20
  from 'file:./Templates/Services/showOneServicio.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a32fe00c546b3_45790331',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '08a7ac93738ddaaf1f951711149b7aa9fb054d54' => 
    array (
      0 => './Templates/Services/showOneServicio.tpl',
      1 => 1781162774,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Templates/header.tpl' => 1,
    'file:Templates/navbar.tpl' => 1,
    'file:Templates/Services/formEditServicio.tpl' => 1,
    'file:Templates/footer.tpl' => 1,
  ),
))) {
function content_6a32fe00c546b3_45790331 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Services';
$_smarty_tpl->renderSubTemplate("file:Templates/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="serviciosHome" class="btn btn-outline-secondary btn-sm mb-3">← Volver a servicios</a>

    <div class="card p-4 mb-4">
        <h4><?php echo $_smarty_tpl->getValue('servicio')->titulo;?>
</h4>
        <hr>
        <p><strong>ID:</strong> <?php echo $_smarty_tpl->getValue('servicio')->id;?>
</p>
        <p><strong>Prestador:</strong> <?php echo $_smarty_tpl->getValue('servicio')->prestador_nombre;?>
 <?php echo $_smarty_tpl->getValue('servicio')->prestador_apellido;?>
</p>
        <p><strong>Categoría:</strong>
            <?php if ($_smarty_tpl->getValue('servicio')->categoria) {?>
                <span class="badge bg-secondary"><?php echo $_smarty_tpl->getValue('servicio')->categoria;?>
</span>
            <?php } else { ?>
                <span class="text-muted">Sin categoría</span>
            <?php }?>
        </p>
        <p><strong>Descripción:</strong> <?php echo $_smarty_tpl->getValue('servicio')->descripcion;?>
</p>
        <p><strong>Precio:</strong>
            <?php if ($_smarty_tpl->getValue('servicio')->precio > 0) {?>
                <span class="text-success fw-bold">$<?php echo $_smarty_tpl->getValue('servicio')->precio;?>
</span>
            <?php } else { ?>
                <span class="text-muted">A convenir</span>
            <?php }?>
        </p>
        <p><strong>Estado:</strong>
            <span class="badge <?php if ($_smarty_tpl->getValue('servicio')->estado == 'activo') {?>bg-success<?php } else { ?>bg-warning text-dark<?php }?>">
                <?php echo $_smarty_tpl->getValue('servicio')->estado;?>

            </span>
        </p>
    </div>

    <?php if ((true && (true && null !== ($_SESSION['readyLogged'] ?? null)))) {?>
        <?php $_smarty_tpl->renderSubTemplate("file:Templates/Services/formEditServicio.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
