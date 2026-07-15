-- =====================================================================
-- Migración: Especialidades (selects en cascada) + motivo de rechazo
-- Ejecutar una sola vez en phpMyAdmin (local y en InfinityFree)
-- =====================================================================

-- 1) Especialidades, dependientes de una Categoría existente.
--    Usa el mismo esquema "por nombre" que ya usa `categorias` (no hace
--    falta agregarle un id a `categorias` ni tocar el resto del código
--    que ya filtra/renombra categorías por nombre).
CREATE TABLE IF NOT EXISTS especialidades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_nombre VARCHAR(100) NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    UNIQUE KEY uniq_categoria_especialidad (categoria_nombre, nombre),
    CONSTRAINT fk_especialidad_categoria
        FOREIGN KEY (categoria_nombre) REFERENCES categorias(nombre)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2) Cada servicio puede tener una especialidad (opcional, dentro de su categoría).
ALTER TABLE servicios
    ADD COLUMN IF NOT EXISTS especialidad VARCHAR(100) NULL AFTER categoria;

-- 3) Motivo de rechazo: en vez de borrar la cuenta al rechazar documentos,
--    queda guardado el motivo y el prestador lo ve en su panel.
ALTER TABLE usuarios
    ADD COLUMN IF NOT EXISTS motivo_rechazo VARCHAR(255) NULL;

-- 4) Algunas especialidades de ejemplo (opcional, editable después desde
--    el panel de Admin → Administrar Rubros). Ajustá los nombres de
--    categoría para que coincidan exactamente con los que ya tenés.
-- INSERT IGNORE INTO especialidades (categoria_nombre, nombre) VALUES
--     ('Electricidad', 'Instalaciones nuevas'),
--     ('Electricidad', 'Reparaciones'),
--     ('Electricidad', 'Tableros y disyuntores'),
--     ('Plomería', 'Destapaciones'),
--     ('Plomería', 'Instalación de gas'),
--     ('Plomería', 'Reparación de canillas y pérdidas');
