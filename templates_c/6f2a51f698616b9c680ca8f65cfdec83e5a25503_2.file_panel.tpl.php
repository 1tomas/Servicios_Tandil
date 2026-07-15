<?php
/* Smarty version 5.8.0, created on 2026-07-15 13:44:02
  from 'file:./Templates/Profesional/panel.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a5772825dbcf0_52566312',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6f2a51f698616b9c680ca8f65cfdec83e5a25503' => 
    array (
      0 => './Templates/Profesional/panel.tpl',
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
function content_6a5772825dbcf0_52566312 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Profesional';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container">
    <h3 class="mb-4">Mi panel de profesional</h3>

    <div class="alert <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>alert-success<?php } else { ?>alert-warning<?php }?> mb-4">
        <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>
            ✓ Tu identidad fue validada. Tu perfil ya es visible en el catálogo.
        <?php } else { ?>
            ⏳ Tu identidad todavía no fue validada por un administrador.
            Subí tus documentos para poder publicar tu perfil.
        <?php }?>
    </div>

    <?php if ($_smarty_tpl->getValue('profesional')->motivo_rechazo) {?>
        <div class="alert alert-danger mb-4">
            <strong>Tu documentación fue rechazada:</strong> <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->motivo_rechazo), ENT_QUOTES, 'UTF-8');?>

            <br><small>Volvé a subir los documentos corregidos más abajo.</small>
        </div>
    <?php }?>

    <?php if ($_smarty_tpl->getValue('exito')) {?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('exito')), ENT_QUOTES, 'UTF-8');?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php }?>
    <?php if ($_smarty_tpl->getValue('error')) {?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('error')), ENT_QUOTES, 'UTF-8');?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php }?>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Documentos de identidad</h5>

                <?php if ($_smarty_tpl->getValue('profesional')->documento_validado) {?>
                    <div class="text-center py-4">
                        <div class="display-6 text-success mb-2">✓</div>
                        <h5 class="text-success">Identidad Validada</h5>
                        <p class="text-muted small mb-0">
                            Tus documentos ya fueron revisados y aprobados por un administrador.
                            No es necesario volver a subirlos.
                        </p>
                    </div>
                <?php } else { ?>
                <form action="profesional/subirDocumentos" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">

                    <div class="mb-3">
                        <label class="form-label">Foto del DNI (frente)</label>
                        <input type="file" class="form-control" name="dni_frente" accept="image/*">
                        <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_frente) {?>
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        <?php }?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Foto del DNI (dorso)</label>
                        <input type="file" class="form-control" name="dni_dorso" accept="image/*">
                        <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_dni_dorso) {?>
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        <?php }?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Selfie sosteniendo el DNI</label>
                        <input type="file" class="form-control" name="selfie" accept="image/*">
                        <?php if ($_smarty_tpl->getValue('profesional')->ruta_foto_selfie) {?>
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        <?php }?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Comprobante de CUIT/CUIL o matrícula
                            <small class="text-muted">(opcional)</small>
                        </label>
                        <input type="file" class="form-control" name="comprobante" accept="image/*,.pdf">
                        <?php if ($_smarty_tpl->getValue('profesional')->ruta_comprobante) {?>
                            <div class="form-text text-success">✓ Ya subiste este archivo.</div>
                        <?php }?>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Subir documentos</button>
                </form>
                <?php }?>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 mb-4">
                <h5 class="mb-3">Foto y contacto</h5>
                <form action="profesional/guardarPerfil" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">

                    <div class="mb-3">
                        <label class="form-label">Foto de perfil</label>
                        <input type="file" class="form-control" name="foto_perfil" accept="image/*">
                        <?php if ($_smarty_tpl->getValue('profesional')->foto_perfil) {?>
                            <img src="<?php echo htmlspecialchars((string) ((defined('BASE_URL') ? constant('BASE_URL') : null)), ENT_QUOTES, 'UTF-8');?>
Public/uploads/docs/<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->foto_perfil), ENT_QUOTES, 'UTF-8');?>
"
                                 class="rounded-circle mt-2" style="width:80px; height:80px; object-fit:cover;">
                        <?php }?>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control" name="whatsapp"
                                   value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->whatsapp), ENT_QUOTES, 'UTF-8');?>
" placeholder="549XXXXXXXXXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono"
                                   value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('profesional')->telefono), ENT_QUOTES, 'UTF-8');?>
" placeholder="Opcional">
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="acepta_resenas"
                               id="acepta_resenas" <?php if ($_smarty_tpl->getValue('profesional')->acepta_resenas) {?>checked<?php }?>>
                        <label class="form-check-label" for="acepta_resenas">
                            Aceptar nuevas reseñas de clientes
                        </label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Guardar</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        
        <div class="col-md-4">
            <div class="card p-4 border-primary">
                <h5 class="mb-3 text-primary">Mi servicio</h5>
                <p class="small text-muted">Elegí tu rubro y contale a los clientes qué servicio ofrecés dentro de ese rubro. Un administrador lo revisa antes de publicarlo.</p>
                <form action="proponer" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars((string) ($_SESSION['csrf_token']), ENT_QUOTES, 'UTF-8');?>
">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Rubro</label>
                        <select class="form-select" name="categoria" required>
                            <option value="">Elegí tu rubro...</option>
                            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('categorias'), 'c');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('c')->value) {
$foreach0DoElse = false;
?>
                                <option value="<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('c')), ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('c')), ENT_QUOTES, 'UTF-8');?>
</option>
                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        </select>
                        <div class="form-text">Si no encontrás tu rubro, pedile a un administrador que lo agregue.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nombre de tu servicio</label>
                        <input type="text" class="form-control" name="titulo" required placeholder="Ej: Colocador de muebles">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción</label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Contale a los clientes en qué consiste tu servicio..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Precio</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" name="precio" placeholder="0.00" step="0.01">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Enviar a revisión</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card p-4">
                <h5 class="mb-3">Mis Servicios Publicados / En Revisión</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Servicio / Categoría</th>
                                <th>Precio base</th>
                                <th>Estado</th>
                                <th>Feedback del Admin</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($_smarty_tpl->getValue('servicios')) {?>
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('servicios'), 's');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach1DoElse = false;
?>
                                <tr>
                                    <td>
                                        <strong><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->titulo), ENT_QUOTES, 'UTF-8');?>
</strong><br>
                                        <span class="badge bg-secondary"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->categoria), ENT_QUOTES, 'UTF-8');?>
</span>
                                    </td>
                                    <td>$<?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->precio), ENT_QUOTES, 'UTF-8');?>
</td>
                                    <td>
                                        <?php if ($_smarty_tpl->getValue('s')->estado == 'aprobado') {?>
                                            <span class="badge bg-success">✓ Aprobado</span>
                                        <?php } elseif ($_smarty_tpl->getValue('s')->estado == 'pendiente') {?>
                                            <span class="badge bg-warning text-dark">⏳ En Revisión</span>
                                        <?php } elseif ($_smarty_tpl->getValue('s')->estado == 'rechazado') {?>
                                            <span class="badge bg-danger">✕ Rechazado</span>
                                        <?php } else { ?>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('capitalize')($_smarty_tpl->getValue('s')->estado)), ENT_QUOTES, 'UTF-8');?>
</span>
                                        <?php }?>
                                    </td>
                                    <td>
                                        <?php if ($_smarty_tpl->getValue('s')->estado == 'rechazado' && $_smarty_tpl->getValue('s')->motivo_rechazo) {?>
                                            <small class="text-danger"><?php echo htmlspecialchars((string) ($_smarty_tpl->getValue('s')->motivo_rechazo), ENT_QUOTES, 'UTF-8');?>
</small>
                                        <?php } elseif ($_smarty_tpl->getValue('s')->estado == 'aprobado') {?>
                                            <small class="text-success">Visible en el catálogo</small>
                                        <?php } else { ?>
                                            <span class="text-muted">-</span>
                                        <?php }?>
                                    </td>
                                </tr>
                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                            <?php } else { ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Todavía no propusiste ningún servicio. Usá el formulario para empezar.
                                    </td>
                                </tr>
                            <?php }?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    </div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
