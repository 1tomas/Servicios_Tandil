<?php
/* Smarty version 5.8.0, created on 2026-07-15 16:01:51
  from 'file:./Templates/Servicios/pendientes.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5792cff39640_77319824',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b68a1e5812f88af62833c6c4c4766ca426d2c05d' => 
    array (
      0 => './Templates/Servicios/pendientes.tpl',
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
function content_6a5792cff39640_77319824 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Servicios';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="home" class="btn btn-outline-secondary btn-sm mb-3">← Volver al panel</a>

    <h3 class="mb-4">Servicios pendientes de aprobación
        <span class="badge bg-warning text-dark"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('pendientes'))), ENT_QUOTES, 'UTF-8');?>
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
                    <h5 class="mb-1"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->titulo), ENT_QUOTES, 'UTF-8');?>
</h5>
                    <p class="text-muted mb-1">
                        Propuesto por <strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->apellido), ENT_QUOTES, 'UTF-8');?>
</strong> (<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->email), ENT_QUOTES, 'UTF-8');?>
)
                    </p>
                    <span class="badge bg-secondary mb-2"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->categoria), ENT_QUOTES, 'UTF-8');?>
</span>
                    <p class="mb-1"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->descripcion), ENT_QUOTES, 'UTF-8');?>
</p>
                    <p class="mb-0">
                        <strong>Precio:</strong>
                        <?php if ($_smarty_tpl->getValue('s')->precio > 0) {?>$<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->precio), ENT_QUOTES, 'UTF-8');
} else { ?><span class="text-muted">A convenir</span><?php }?>
                    </p>
                    <small class="text-muted">Propuesto el <?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('date_format')($_smarty_tpl->getValue('s')->creado_en,'%d/%m/%Y')), ENT_QUOTES, 'UTF-8');?>
</small>
                </div>
                <div class="d-flex flex-column gap-2" style="min-width:160px;">
                    <form action="aprobarServicio/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST"
                          onsubmit="return confirm('¿Aprobar el servicio «<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->titulo), ENT_QUOTES, 'UTF-8');?>
»? Se publicará en el catálogo.')">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                        <button type="submit" class="btn btn-success btn-sm w-100">✓ Aprobar</button>
                    </form>
                    <button type="button" class="btn btn-danger btn-sm"
                            data-bs-toggle="modal" data-bs-target="#modalRechazo<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->id), ENT_QUOTES, 'UTF-8');?>
">
                       ✕ Rechazar
                    </button>
                </div>
            </div>
        </div>

        <!-- Modal de motivo de rechazo -->
        <div class="modal fade" id="modalRechazo<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->id), ENT_QUOTES, 'UTF-8');?>
" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="rechazarServicio/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                        <div class="modal-header">
                            <h5 class="modal-title">Rechazar «<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->titulo), ENT_QUOTES, 'UTF-8');?>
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
