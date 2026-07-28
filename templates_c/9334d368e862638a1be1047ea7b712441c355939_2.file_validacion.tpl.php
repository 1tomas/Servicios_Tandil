<?php
/* Smarty version 5.8.0, created on 2026-07-28 09:46:04
  from 'file:./Templates/Admin/validacion.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a685e3c2130b5_77017606',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '9334d368e862638a1be1047ea7b712441c355939' => 
    array (
      0 => './Templates/Admin/validacion.tpl',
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
function content_6a685e3c2130b5_77017606 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Admin';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <a href="home" class="btn btn-outline-secondary btn-sm mb-3">← Volver al panel</a>

    <?php if ($_smarty_tpl->getValue('profesional')) {?>
    <div class="card p-4 mb-4">
        <h4><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->nombre), ENT_QUOTES, 'UTF-8');?>
 <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->apellido), ENT_QUOTES, 'UTF-8');?>
</h4>
        <p class="text-muted mb-1">DNI: <code><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->dni), ENT_QUOTES, 'UTF-8');?>
</code> &middot; Email: <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->email), ENT_QUOTES, 'UTF-8');?>
</p>
        <span class="badge <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>bg-success<?php } else { ?>bg-warning text-dark<?php }?>">
            <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>Validado<?php } else { ?>Pendiente<?php }?>
        </span>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>DNI — Frente</h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_frente) {?>
                    <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_frente), ENT_QUOTES, 'UTF-8');?>
"
                         class="img-fluid rounded" alt="DNI frente">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>DNI — Dorso</h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_dorso) {?>
                    <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_dorso), ENT_QUOTES, 'UTF-8');?>
"
                         class="img-fluid rounded" alt="DNI dorso">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>Selfie sosteniendo el DNI</h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_selfie) {?>
                    <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->ruta_foto_selfie), ENT_QUOTES, 'UTF-8');?>
"
                         class="img-fluid rounded" alt="Selfie con DNI">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card p-3 h-100">
                <h6>Comprobante CUIT/CUIL o matrícula <small class="text-muted">(opcional)</small></h6>
                <?php if ($_smarty_tpl->getValue('profesional')->ruta_comprobante) {?>
                    <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->ruta_comprobante), ENT_QUOTES, 'UTF-8');?>
"
                         class="img-fluid rounded" alt="Comprobante">
                <?php } else { ?>
                    <p class="text-muted">No subido.</p>
                <?php }?>
            </div>
        </div>
    </div>

    <?php if ($_smarty_tpl->getValue('profesional')->motivo_rechazo) {?>
    <div class="alert alert-danger">
        <strong>Rechazado anteriormente:</strong> <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->motivo_rechazo), ENT_QUOTES, 'UTF-8');?>

    </div>
    <?php }?>

    <div class="card p-3">
        <div class="btn-group">
            <form action="validarDocumento/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST" class="d-inline"
                  onsubmit="return confirm('¿Aprobar el documento de <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->nombre), ENT_QUOTES, 'UTF-8');?>
? Su perfil pasará a estar visible en el catálogo.')">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                <button type="submit" class="btn btn-success">✓ Aprobar documento</button>
            </form>
            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#modalRechazo">
               ✕ Rechazar
            </button>
        </div>
    </div>

    <!-- Modal de motivo de rechazo -->
    <div class="modal fade" id="modalRechazo" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form action="rechazarDocumento/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->id), ENT_QUOTES, 'UTF-8');?>
" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                    <div class="modal-header">
                        <h5 class="modal-title">Rechazar documentación de <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->nombre), ENT_QUOTES, 'UTF-8');?>
</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label">Motivo de rechazo</label>
                        <textarea class="form-control" name="motivo" rows="3" required
                                  placeholder="Ej: La foto del DNI está borrosa, no coincide con la selfie..."></textarea>
                        <div class="form-text">El prestador va a ver este mensaje y va a tener que volver a subir sus documentos.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-danger">Confirmar rechazo</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <?php } else { ?>
        <p class="text-center text-muted py-5">Profesional no encontrado.</p>
    <?php }?>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
