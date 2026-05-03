<?php
// ============================================================
//  SGFS — Controlador: Semillero (vista principal del coordinador)
//  Ubicación: controllers/semillero_c.php
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/semillero.php';

class SemilleroController {

    private function db() {
        return (new Database())->getConnection();
    }

    /**
     * Muestra el panel del semillero.
     * - Si $id_semillero > 0: muestra ese semillero específico.
     * - Si $id_semillero = 0: busca el semillero del usuario logueado (coordinador)
     *   o muestra la lista si es admin.
     */
    public function ver(int $id_semillero = 0): void {
        $db  = $this->db();
        $model = new Semillero($db);

        // Si no se pasa id, intentar obtener el del coordinador logueado
        if ($id_semillero <= 0) {
            $usuario_id = (int)($_SESSION['usuario_id'] ?? 0);
            $rol        = $_SESSION['rol'] ?? '';

            if ($rol === 'admin') {
                // Admin sin id → mostrar lista de todos los semilleros
                $semilleros = $model->readAll()->fetchAll(PDO::FETCH_ASSOC);
                $page_title = 'Semilleros';
                $nav_active = 'inicio';
                $semillero_actual = null;
                $tab_activo = '';
                $tab_content = '';
                require_once __DIR__ . '/../views/layout/header.php';
                require_once __DIR__ . '/../views/semilleros/index.php';
                require_once __DIR__ . '/../views/layout/footer.php';
                return;
            }

            // Coordinador → obtener su semillero (por coordinador O por líder)
            $semillero_actual = $model->obtenerPorCoordinador($usuario_id);

            // Si no está como coordinador, buscar como líder
            if (!$semillero_actual) {
                $stmt = $db->prepare(
                    "SELECT s.id_semillero, s.nombre, s.acronimo,
                            s.id_programa, s.id_grupo, s.id_coordinador,
                            p.nombre  AS programa,
                            g.nombre  AS grupo_investigacion,
                            uc.nombre AS coordinador,
                            (SELECT COUNT(*) FROM semillero_estudiante se WHERE se.id_semillero = s.id_semillero) AS total_estudiantes,
                            (SELECT COUNT(*) FROM encuentro e WHERE e.id_semillero = s.id_semillero AND e.activo = 1) AS total_sesiones,
                            (SELECT COUNT(*) FROM plan_trabajo pt WHERE pt.id_semillero = s.id_semillero) AS total_planes,
                            (SELECT COUNT(*) FROM informe_final inf WHERE inf.id_semillero = s.id_semillero) AS total_informes
                     FROM semillero s
                     LEFT JOIN programa p ON p.id = s.id_programa
                     LEFT JOIN grupo_investigacion g ON g.id_grupo = s.id_grupo
                     LEFT JOIN usuarios uc ON uc.id = s.id_coordinador
                     WHERE s.id_lider = :id OR s.id_coordinador = :id2
                     LIMIT 1"
                );
                $stmt->execute([':id' => $usuario_id, ':id2' => $usuario_id]);
                $semillero_actual = $stmt->fetch(PDO::FETCH_ASSOC);
            }

            if (!$semillero_actual) {
                // No tiene semillero asignado → mostrar página informativa (sin redirect)
                $page_title = 'Sin semillero';
                $nav_active = 'inicio';
                require_once __DIR__ . '/../views/layout/header.php';
                echo '<div style="text-align:center;padding:80px 20px;font-family:sans-serif">
                        <h3 style="color:#4e4e48">No tienes un semillero asignado</h3>
                        <p style="color:#787870">Contacta al administrador para que te asigne uno.</p>
                      </div>';
                require_once __DIR__ . '/../views/layout/footer.php';
                return;
            }

            $id_semillero = (int)$semillero_actual['id_semillero'];
        } else {
            $semillero_actual = $model->obtenerPorId($id_semillero);

            if (!$semillero_actual) {
                // Semillero no encontrado → 404 sin redirect
                http_response_code(404);
                $page_title = 'No encontrado';
                $nav_active = 'inicio';
                require_once __DIR__ . '/../views/layout/header.php';
                echo '<div style="text-align:center;padding:80px 20px;font-family:sans-serif">
                        <h3 style="color:#4e4e48">Semillero no encontrado</h3>
                        <p style="color:#787870"><a href="index.php?action=inicio" style="color:#1e6b3e">← Volver al inicio</a></p>
                      </div>';
                require_once __DIR__ . '/../views/layout/footer.php';
                return;
            }
        }

        // Mostrar el panel del semillero con la pestaña por defecto (encuentros)
        $tab_activo  = 'encuentros';
        $tab_content = '';   // Sin contenido de tab → solo muestra las stat cards
        $page_title  = htmlspecialchars($semillero_actual['nombre'] ?? 'Semillero');
        $nav_active  = 'inicio';

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/semilleros/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }
}