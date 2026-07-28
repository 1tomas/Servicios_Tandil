<?php
// Helpers/mailer.helper.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../App/Config/email.php';

/**
 * Envía un email transaccional via SMTP de Brevo.
 *
 * @param string $destinatario  Email del receptor
 * @param string $nombreDest    Nombre del receptor (para el "To: Nombre <email>")
 * @param string $asunto        Asunto del email
 * @param string $htmlBody      Cuerpo del email en HTML
 * @return bool  true si se envió OK, false si falló
 */
function enviarEmail($destinatario, $nombreDest, $asunto, $htmlBody) {
    $mail = new PHPMailer(true);

    try {
        // ── Configuración SMTP ────────────────────────────────────────────
        $mail->isSMTP();
        $mail->Host       = MAIL_SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = MAIL_SMTP_USUARIO;
        $mail->Password   = MAIL_SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = MAIL_SMTP_PORT;
        $mail->CharSet    = 'UTF-8';

        // ── DEBUG TEMPORAL: loguea toda la conversación SMTP al error_log ──
        $mail->SMTPDebug  = SMTP::DEBUG_SERVER;
        $mail->Debugoutput = function($str, $level) {
            error_log('[AppServicios SMTP Debug] ' . $str);
        };

        // ── Remitente y destinatario ──────────────────────────────────────
        $mail->setFrom(MAIL_FROM, MAIL_FROM_NAME);
        $mail->addAddress($destinatario, $nombreDest);

        // ── Contenido ─────────────────────────────────────────────────────
        $mail->isHTML(true);
        $mail->Subject = $asunto;
        $mail->Body    = $htmlBody;
        $mail->AltBody = strip_tags(str_replace(['<br>', '<br/>', '<br />'], "\n", $htmlBody));

        $mail->send();
        error_log('[AppServicios Mailer] ✅ Mail enviado OK a ' . $destinatario);
        return true;

    } catch (Exception $e) {
        error_log('[AppServicios Mailer] ❌ Error al enviar a ' . $destinatario . ': ' . $mail->ErrorInfo);
        return false;
    }
}

/**
 * Templates de email reutilizables
 */
function mailDocumentoAprobado($nombre) {
    return "
    <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:24px;'>
        <h2 style='color:#16a34a;'>✅ ¡Tu identidad fue verificada!</h2>
        <p>Hola <strong>" . htmlspecialchars($nombre) . "</strong>,</p>
        <p>Tu documentación fue revisada y <strong>aprobada</strong> por nuestro equipo.</p>
        <p>Ya podés proponer servicios y aparecer en el catálogo público de AppServicios.</p>
        <a href='" . BASE_URL . "profesional/panel'
           style='display:inline-block;margin-top:16px;padding:12px 24px;background:#16a34a;color:#fff;border-radius:6px;text-decoration:none;'>
           Ir a mi panel
        </a>
        <p style='margin-top:32px;color:#6b7280;font-size:12px;'>AppServicios — Este es un email automático, no respondas a este mensaje.</p>
    </div>";
}

function mailDocumentoRechazado($nombre, $motivo) {
    return "
    <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:24px;'>
        <h2 style='color:#dc2626;'>❌ Documentación no aprobada</h2>
        <p>Hola <strong>" . htmlspecialchars($nombre) . "</strong>,</p>
        <p>Revisamos tu documentación y lamentablemente <strong>no pudo ser aprobada</strong> por el siguiente motivo:</p>
        <blockquote style='border-left:4px solid #dc2626;padding:8px 16px;background:#fef2f2;color:#7f1d1d;margin:16px 0;'>
            " . htmlspecialchars($motivo) . "
        </blockquote>
        <p>Podés volver a subir tus documentos desde tu panel.</p>
        <a href='" . BASE_URL . "profesional/panel'
           style='display:inline-block;margin-top:16px;padding:12px 24px;background:#dc2626;color:#fff;border-radius:6px;text-decoration:none;'>
           Volver a subir documentos
        </a>
        <p style='margin-top:32px;color:#6b7280;font-size:12px;'>AppServicios — Este es un email automático, no respondas a este mensaje.</p>
    </div>";
}

function mailServicioAprobado($nombre, $tituloServicio) {
    return "
    <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:24px;'>
        <h2 style='color:#16a34a;'>✅ Tu servicio fue aprobado</h2>
        <p>Hola <strong>" . htmlspecialchars($nombre) . "</strong>,</p>
        <p>El servicio <strong>\"" . htmlspecialchars($tituloServicio) . "\"</strong> fue aprobado y ya está visible en el catálogo público.</p>
        <a href='" . BASE_URL . "catalogo'
           style='display:inline-block;margin-top:16px;padding:12px 24px;background:#16a34a;color:#fff;border-radius:6px;text-decoration:none;'>
           Ver catálogo
        </a>
        <p style='margin-top:32px;color:#6b7280;font-size:12px;'>AppServicios — Este es un email automático, no respondas a este mensaje.</p>
    </div>";
}

function mailServicioRechazado($nombre, $tituloServicio, $motivo) {
    return "
    <div style='font-family:Arial,sans-serif;max-width:600px;margin:auto;padding:24px;'>
        <h2 style='color:#dc2626;'>❌ Tu servicio no fue aprobado</h2>
        <p>Hola <strong>" . htmlspecialchars($nombre) . "</strong>,</p>
        <p>El servicio <strong>\"" . htmlspecialchars($tituloServicio) . "\"</strong> no pudo ser aprobado por el siguiente motivo:</p>
        <blockquote style='border-left:4px solid #dc2626;padding:8px 16px;background:#fef2f2;color:#7f1d1d;margin:16px 0;'>
            " . htmlspecialchars($motivo) . "
        </blockquote>
        <p>Podés modificarlo y volver a enviarlo desde tu panel.</p>
        <a href='" . BASE_URL . "profesional/panel'
           style='display:inline-block;margin-top:16px;padding:12px 24px;background:#dc2626;color:#fff;border-radius:6px;text-decoration:none;'>
           Ir a mi panel
        </a>
        <p style='margin-top:32px;color:#6b7280;font-size:12px;'>AppServicios — Este es un email automático, no respondas a este mensaje.</p>
    </div>";
}