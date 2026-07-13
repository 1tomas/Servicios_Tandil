<?php
/* Smarty version 5.8.0, created on 2026-07-11 17:41:03
  from 'file:./Templates/Profesional/panel.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a52640f535ee4_18335149',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6f2a51f698616b9c680ca8f65cfdec83e5a25503' => 
    array (
      0 => './Templates/Profesional/panel.tpl',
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
function content_6a52640f535ee4_18335149 (\Smarty\Template $_smarty_tpl) {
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

    <?php if ($_smarty_tpl->getValue('profesional')->perfil_pendiente) {?>
        <div class="alert alert-warning mb-4">
            ⏳ Cambiaste tu rubro. Tu perfil quedó oculto del catálogo hasta que un administrador lo revise nuevamente.
        </div>
    <?php }?>

    <?php if ($_smarty_tpl->getValue('exito')) {?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php echo $_smarty_tpl->getValue('exito');?>

            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php }?>
    <?php if ($_smarty_tpl->getValue('error')) {?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <?php echo $_smarty_tpl->getValue('error');?>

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
                <h5 class="mb-3">Mi perfil público</h5>
                <form action="profesional/guardarPerfil" method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label">Foto de perfil</label>
                        <input type="file" class="form-control" name="foto_perfil" accept="image/*">
                        <?php if ($_smarty_tpl->getValue('profesional')->foto_perfil) {?>
                            <img src="Public/uploads/docs/<?php echo $_smarty_tpl->getValue('profesional')->foto_perfil;?>
"
                                 class="rounded-circle mt-2" style="width:80px; height:80px; object-fit:cover;">
                        <?php }?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rubro</label>
                        <input type="text" class="form-control" name="rubro"
                               value="<?php echo $_smarty_tpl->getValue('profesional')->rubro;?>
" placeholder="Ej: Plomería, Electricidad...">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Descripción de tu servicio</label>
                        <textarea class="form-control" name="descripcion" rows="4"
                                  placeholder="Contale a los clientes qué hacés..."><?php echo $_smarty_tpl->getValue('profesional')->descripcion_servicio;?>
</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp</label>
                            <input type="text" class="form-control" name="whatsapp"
                                   value="<?php echo $_smarty_tpl->getValue('profesional')->whatsapp;?>
" placeholder="549XXXXXXXXXX">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Teléfono</label>
                            <input type="text" class="form-control" name="telefono"
                                   value="<?php echo $_smarty_tpl->getValue('profesional')->telefono;?>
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

                    <button type="submit" class="btn btn-primary w-100">Guardar perfil</button>
                </form>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        
        <div class="col-md-4">
            <div class="card p-4 border-primary">
                <h5 class="mb-3 text-primary">Proponer Nuevo Servicio</h5>
                <p class="small text-muted">Completá los datos y envialos para que un administrador los apruebe y los publique en el catálogo.</p>
                <form action="proponer" method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Título del Servicio</label>
                        <input type="text" class="form-control" name="titulo" required placeholder="Ej: Instalación de Aire Acondicionado">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Categoría (Rubro)</label>
                        <input type="text" class="form-control" name="categoria" required placeholder="Ej: Refrigeración">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Precio / Tarifa base</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" class="form-control" name="precio" placeholder="0.00" step="0.01">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Descripción detallada</label>
                        <textarea class="form-control" name="descripcion" rows="3" placeholder="Detallá qué incluye y qué no incluye tu servicio..."></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Enviar a Revisión</button>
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
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach0DoElse = false;
?>
                                <tr>
                                    <td>
                                        <strong><?php echo $_smarty_tpl->getValue('s')->titulo;?>
</strong><br>
                                        <span class="badge bg-secondary"><?php echo $_smarty_tpl->getValue('s')->categoria;?>
</span>
                                    </td>
                                    <td>$<?php echo $_smarty_tpl->getValue('s')->precio;?>
</td>
                                    <td>
                                        <?php if ($_smarty_tpl->getValue('s')->estado == 'aprobado') {?>
                                            <span class="badge bg-success">✓ Aprobado</span>
                                        <?php } elseif ($_smarty_tpl->getValue('s')->estado == 'pendiente') {?>
                                            <span class="badge bg-warning text-dark">⏳ En Revisión</span>
                                        <?php } elseif ($_smarty_tpl->getValue('s')->estado == 'rechazado') {?>
                                            <span class="badge bg-danger">✕ Rechazado</span>
                                        <?php } else { ?>
                                            <span class="badge bg-secondary"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('capitalize')($_smarty_tpl->getValue('s')->estado);?>
</span>
                                        <?php }?>
                                    </td>
                                    <td>
                                        <?php if ($_smarty_tpl->getValue('s')->estado == 'rechazado' && $_smarty_tpl->getValue('s')->motivo_rechazo) {?>
                                            <small class="text-danger"><?php echo $_smarty_tpl->getValue('s')->motivo_rechazo;?>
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
