<?php
/* Smarty version 5.8.0, created on 2026-07-11 17:42:56
  from 'file:./Templates/Servicios/pendientes.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a526480bdd134_02154427',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b68a1e5812f88af62833c6c4c4766ca426d2c05d' => 
    array (
      0 => './Templates/Servicios/pendientes.tpl',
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
function content_6a526480bdd134_02154427 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Servicios';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="home" class="btn btn-outline-secondary btn-sm mb-3">← Volver al panel</a>

    <h3 class="mb-4">Servicios pendientes de aprobación
        <span class="badge bg-warning text-dark"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('pendientes'));?>
</span>
    </h3>

    <?php if ($_smarty_tpl->getValue('pendientes')) {?>
        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('pendientes'), 's');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach0DoElse = false;
?>
        <div class="card p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-1"><?php echo $_smarty_tpl->getValue('s')->titulo;?>
</h5>
                    <p class="text-muted mb-1">
                        Propuesto por <strong><?php echo $_smarty_tpl->getValue('s')->nombre;?>
 <?php echo $_smarty_tpl->getValue('s')->apellido;?>
</strong> (<?php echo $_smarty_tpl->getValue('s')->email;?>
)
                    </p>
                    <span class="badge bg-secondary mb-2"><?php echo $_smarty_tpl->getValue('s')->categoria;?>
</span>
                    <p class="mb-1"><?php echo $_smarty_tpl->getValue('s')->descripcion;?>
</p>
                    <p class="mb-0">
                        <strong>Precio:</strong>
                        <?php if ($_smarty_tpl->getValue('s')->precio > 0) {?>$<?php echo $_smarty_tpl->getValue('s')->precio;
} else { ?><span class="text-muted">A convenir</span><?php }?>
                    </p>
                    <small class="text-muted">Propuesto el <?php echo $_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('s')->creado_en,'%d/%m/%Y');?>
</small>
                </div>
                <div class="d-flex flex-column gap-2" style="min-width:160px;">
                    <a href="aprobarServicio/<?php echo $_smarty_tpl->getValue('s')->id;?>
"
                       class="btn btn-success btn-sm"
                       onclick="return confirm('¿Aprobar el servicio «<?php echo $_smarty_tpl->getValue('s')->titulo;?>
»? Se publicará en el catálogo.')">
                       ✓ Aprobar
                    </a>
                    <button type="button" class="btn btn-danger btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalRechazo<?php echo $_smarty_tpl->getValue('s')->id;?>
">
                       ✕ Rechazar
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de motivo de rechazo -->
        <div class="modal fade" id="modalRechazo<?php echo $_smarty_tpl->getValue('s')->id;?>
" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="rechazarServicio/<?php echo $_smarty_tpl->getValue('s')->id;?>
" method="POST">
                        <div class="modal-header">
                            <h5 class="modal-title">Rechazar «<?php echo $_smarty_tpl->getValue('s')->titulo;?>
»</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <label class="form-label">Motivo de rechazo</label>
                            <textarea class="form-control" name="motivo_rechazo" rows="3" required
                                      placeholder="Ej: Descripción demasiado corta, precio irreal..."></textarea>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Confirmar rechazo</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <?php } else { ?>
        <p class="text-center text-muted py-5">No hay servicios pendientes de revisión. ¡Todo al día!</p>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
