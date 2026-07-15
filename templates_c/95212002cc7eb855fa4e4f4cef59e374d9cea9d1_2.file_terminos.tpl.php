<?php
/* Smarty version 5.8.0, created on 2026-07-15 13:39:58
  from 'file:./Templates/Legal/terminos.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.8.0',
  'unifunc' => 'content_6a57718e0c4a76_97212649',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '95212002cc7eb855fa4e4f4cef59e374d9cea9d1' => 
    array (
      0 => './Templates/Legal/terminos.tpl',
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
function content_6a57718e0c4a76_97212649 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app_servicios\\app_servicios\\Templates\\Legal';
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/header.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate("file:Templates/Shared/navbar.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="container mb-5" style="max-width: 780px;">
    <h2 class="mb-4">Términos y Condiciones</h2>
    <p class="text-muted">Última actualización: <?php echo htmlspecialchars((string) ($_smarty_tpl->getSmarty()->getModifierCallback('date_format')(time(),"%d/%m/%Y")), ENT_QUOTES, 'UTF-8');?>
</p>

    <h5 class="mt-4">1. Qué es AppServicios</h5>
    <p>AppServicios es una plataforma que conecta personas que buscan un servicio (clientes) con
    profesionales y prestadores independientes que los ofrecen. AppServicios no presta los servicios
    en sí, no emplea a los prestadores, y no es parte del acuerdo comercial entre cliente y prestador.</p>

    <h5 class="mt-4">2. Registro y validación</h5>
    <p>Para publicar un servicio, el prestador debe registrarse y subir documentación de identidad
    (DNI y una selfie sosteniéndolo, y opcionalmente matrícula/CUIT). Esta documentación es revisada
    manualmente por un administrador antes de habilitar el perfil. AppServicios verifica que la persona
    sea real y que el servicio publicado sea coherente con la categoría elegida, pero no garantiza la
    calidad, puntualidad ni resultado del trabajo realizado por el prestador.</p>

    <h5 class="mt-4">3. Responsabilidad</h5>
    <p>La contratación, el pago y la ejecución del servicio son acordados directamente entre cliente y
    prestador, fuera de la plataforma. AppServicios no participa en esa negociación ni se responsabiliza
    por daños, incumplimientos o conflictos derivados de un servicio contratado a través del catálogo.</p>

    <h5 class="mt-4">4. Reseñas</h5>
    <p>Las reseñas reflejan la opinión de quien las escribe. AppServicios se reserva el derecho de
    eliminar reseñas que contengan lenguaje ofensivo, información falsa o que violen estos términos.</p>

    <h5 class="mt-4">5. Cuentas y uso indebido</h5>
    <p>Cada usuario es responsable de la confidencialidad de su contraseña. Está prohibido registrar
    datos falsos, suplantar identidad, o usar la plataforma para fines distintos a los previstos.
    AppServicios puede suspender o eliminar cuentas que incumplan estos términos.</p>

    <h5 class="mt-4">6. Cambios</h5>
    <p>Estos términos pueden actualizarse. Se recomienda revisarlos periódicamente.</p>

    <h5 class="mt-4">7. Contacto</h5>
    <p>Ante dudas o reclamos, podés contactarte con la administración de la plataforma por los medios
    habilitados en el sitio.</p>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:Templates/Shared/footer.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
