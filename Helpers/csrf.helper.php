<?php
// Helpers/csrf.helper.php
//
// Protección CSRF simple, sin dependencias. Un token por sesión (no por
// formulario), suficiente para esta app: se genera una vez al iniciar
// sesión y se valida en cada POST.

function csrf_token(): string {
    if (session_status() === PHP_SESSION_NONE) session_start();

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Devuelve true/false. No corta la ejecución: el que llama decide qué hacer.
function csrf_valido(): bool {
    if (session_status() === PHP_SESSION_NONE) session_start();

    $enviado = $_POST['csrf_token'] ?? '';
    $real    = $_SESSION['csrf_token'] ?? '';

    return $enviado !== '' && $real !== '' && hash_equals($real, $enviado);
}
