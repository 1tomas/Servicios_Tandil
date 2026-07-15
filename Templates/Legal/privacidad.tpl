{include file="Templates/Shared/header.tpl"}
{include file="Templates/Shared/navbar.tpl"}

<div class="container mb-5" style="max-width: 780px;">
    <h2 class="mb-4">Política de Privacidad</h2>
    <p class="text-muted">Última actualización: {$smarty.now|date_format:"%d/%m/%Y"}</p>

    <h5 class="mt-4">1. Qué datos recolectamos</h5>
    <p>Al registrarte pedimos nombre, apellido, DNI, teléfono y email. Si te registrás como
    prestador, además pedimos: foto de perfil, foto del frente y dorso del DNI, una selfie
    sosteniendo el DNI, y opcionalmente un comprobante de CUIT/CUIL o matrícula profesional.</p>

    <h5 class="mt-4">2. Para qué usamos estos datos</h5>
    <ul>
        <li>Verificar que quien se registra como prestador es una persona real (validación manual, sin uso de inteligencia artificial para el cotejo de documentos).</li>
        <li>Mostrar tu nombre, foto y servicios en el catálogo público, si sos prestador aprobado.</li>
        <li>Contactarte por email ante novedades relacionadas a tu cuenta o a la aprobación de tus documentos/servicios.</li>
    </ul>

    <h5 class="mt-4">3. Quién ve tus documentos de identidad</h5>
    <p>Las fotos de DNI, selfie y comprobante son visibles únicamente para los administradores de la
    plataforma, con el único fin de validar tu identidad. No se muestran públicamente ni se comparten
    con otros usuarios ni con terceros.</p>

    <h5 class="mt-4">4. Conservación de datos</h5>
    <p>Conservamos tus datos mientras tu cuenta esté activa. Si querés que eliminemos tu cuenta y tus
    documentos, podés solicitarlo contactando a la administración.</p>

    <h5 class="mt-4">5. Tus derechos</h5>
    <p>De acuerdo a la Ley de Protección de Datos Personales (Ley 25.326) de la República Argentina,
    tenés derecho a acceder, rectificar y solicitar la eliminación de tus datos personales.</p>

    <h5 class="mt-4">6. Seguridad</h5>
    <p>Las contraseñas se almacenan de forma encriptada (nunca en texto plano). Se toman medidas
    razonables para proteger tus datos, aunque ningún sistema es 100% infalible.</p>

    <h5 class="mt-4">7. Contacto</h5>
    <p>Ante cualquier consulta sobre tus datos personales, podés contactarte con la administración de
    la plataforma por los medios habilitados en el sitio.</p>
</div>

{include file="Templates/Shared/footer.tpl"}
