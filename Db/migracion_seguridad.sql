-- =====================================================================
-- Migración: seguridad y funcionalidades pendientes
-- (rate limiting de login, verificación de email, recuperación de contraseña)
-- Ejecutar una sola vez en phpMyAdmin (local y en InfinityFree)
-- =====================================================================

-- 1) Rate limiting de login: registro de intentos fallidos por email.
CREATE TABLE IF NOT EXISTS intentos_login (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150) NOT NULL,
    intentado_en DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email_fecha (email, intentado_en)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2) Verificación de email al registrarse.
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS email_verificado TINYINT(1) NOT NULL DEFAULT 0;
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS token_verificacion VARCHAR(64) NULL;

-- 3) Recuperación de contraseña.
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS token_reset VARCHAR(64) NULL;
ALTER TABLE usuarios ADD COLUMN IF NOT EXISTS token_reset_expira DATETIME NULL;
