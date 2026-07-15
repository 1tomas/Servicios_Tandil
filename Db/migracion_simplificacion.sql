-- =====================================================================
-- Migración: Simplificación del perfil de prestador
-- Ejecutar una sola vez en phpMyAdmin (local y en InfinityFree)
--
-- Si NUNCA llegaste a correr `migracion_especialidades.sql`, los DROP de
-- abajo van a fallar con "unknown column/table" — es esperable, solo
-- salteate esas líneas puntuales y segui con el resto.
-- =====================================================================

-- 1) Revertir la capa de Especialidad (se decidió simplificar: alcanza
--    con Categoría + nombre libre del servicio).
ALTER TABLE servicios DROP COLUMN IF EXISTS especialidad;
DROP TABLE IF EXISTS especialidades;

-- 2) Sacar del perfil los campos que quedaron redundantes con `servicios`
--    (categoria/titulo/descripcion/precio ya viven ahí, por servicio).
ALTER TABLE usuarios DROP COLUMN IF EXISTS rubro;
ALTER TABLE usuarios DROP COLUMN IF EXISTS descripcion_servicio;
ALTER TABLE usuarios DROP COLUMN IF EXISTS perfil_pendiente;

-- Nota: `usuarios.motivo_rechazo` NO se toca — sigue en uso (rechazo de
-- documentos de identidad, con motivo visible para el prestador).
