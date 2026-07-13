<?php
// Helpers/auth.helper.php

class AuthHelper {

    public function __construct() {}

    function checkLoggedIn() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['readyLogged'])) {
            header("Location: " . BASE_URL . 'login');
            exit();
        }
    }

    function checkAdmin() {
        if (session_status() === PHP_SESSION_NONE) session_start();
        if (!isset($_SESSION['readyLogged']) || $_SESSION['rol'] !== 'admin') {
            header("Location: " . BASE_URL . 'login');
            exit();
        }
    }
}
