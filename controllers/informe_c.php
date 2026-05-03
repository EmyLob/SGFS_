<?php
// ============================================================
//  SGFS — Controlador: Informe Final (CRUD completo)
//  Ubicación: controllers/informe_c.php
// ============================================================

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/informe.php';
require_once __DIR__ . '/../models/semillero.php';

class InformeController {

    private function db() {
        return (new Database())->getConnection();
    }

    // ── Seleccionar período / listar informes existentes ─────
    public function seleccionar($id_semillero) {
        $db       = $this->db();
        $model    = new Informe($db);
        $cabecera = $model->obtenerCabecera($id_semillero);
        $periodos = $model->obtenerPeriodos();

        // Informes ya guardados para este semillero
        $stmt = $db->prepare(
            "SELECT inf.id_informe, inf.id_periodo, inf.proyecto,
                    per.nombre AS semestre
             FROM informe_final inf
             LEFT JOIN periodo per ON per.id = inf.id_periodo
             WHERE inf.id_semillero = :id
             ORDER BY inf.id_periodo DESC"
        );
        $stmt->bindParam(':id', $id_semillero, PDO::PARAM_INT);
        $stmt->execute();
        $informes_existentes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // ── Cargar como TAB dentro del panel del semillero ───
        $semilleroModel   = new Semillero($db);
        $semillero_actual = $semilleroModel->obtenerPorId($id_semillero);

        ob_start();
        require_once __DIR__ . '/../views/informes/seleccionar.php';
        $tab_content = ob_get_clean();

        $tab_activo = 'informe';
        $page_title = 'Informe Final';
        $nav_active = 'inicio';

        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/semilleros/index.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // ── Mostrar formulario de creación/edición ───────────────
    public function formulario($id_semillero, $id_periodo) {
        $db    = $this->db();
        $model = new Informe($db);

        $cabecera         = $model->obtenerCabecera($id_semillero);
        $estudiantes      = $model->obtenerEstudiantes($id_semillero, $id_periodo);
        $informe_previo   = $model->obtenerInforme($id_semillero, $id_periodo);
        $componentes_prev = $informe_previo
            ? $model->obtenerComponentes($informe_previo['id_informe'])
            : [];

        $stmt = $db->prepare("SELECT id AS id_periodo, nombre AS semestre FROM periodo WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id_periodo, PDO::PARAM_INT);
        $stmt->execute();
        $periodo = $stmt->fetch(PDO::FETCH_ASSOC);

        $page_title = 'Informe Final';
        $nav_active = 'inicio';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/informes/crear.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // ── Guardar informe ──────────────────────────────────────
    public function guardar() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php'); exit();
        }

        $db    = $this->db();
        $model = new Informe($db);

        $id_semillero    = (int)($_POST['id_semillero'] ?? 0);
        $id_periodo      = (int)($_POST['id_periodo']   ?? 0);
        $proyecto        = trim($_POST['proyecto']      ?? '');
        $estudiantes_txt = trim($_POST['estudiantes_txt'] ?? '');

        // Obtener id_programa e id_grupo del semillero
        $cabecera    = $model->obtenerCabecera($id_semillero);
        $id_programa = (int)($cabecera['id_programa'] ?? 0);
        $id_grupo    = (int)($cabecera['id_grupo']    ?? 0);

        $id_informe = $model->guardarCabecera(
            $id_semillero, $id_periodo, $id_programa, $id_grupo,
            $proyecto, $estudiantes_txt
        );

        // Componentes
        $nombres       = $_POST['comp_nombre']      ?? [];
        $metas         = $_POST['comp_meta']        ?? [];
        $actividades   = $_POST['comp_actividades'] ?? [];
        $indicadores   = $_POST['comp_indicador']   ?? [];
        $descripciones = $_POST['comp_descripcion'] ?? [];

        $componentes = [];
        foreach ($nombres as $i => $nombre) {
            if (trim($nombre)) {
                $componentes[] = [
                    'componente'  => $nombre,
                    'meta'        => $metas[$i]         ?? '',
                    'actividades' => $actividades[$i]   ?? '',
                    'indicador'   => $indicadores[$i]   ?? '',
                    'descripcion' => $descripciones[$i] ?? '',
                ];
            }
        }
        $model->reemplazarComponentes($id_informe, $componentes);

        // Evidencias (subida de archivos)
        $archivos = $_FILES['evidencia_archivo'] ?? [];
        $descs    = $_POST['evidencia_desc']     ?? [];

        if (!empty($archivos['name'])) {
            $uploadDir = __DIR__ . '/../uploads/evidencias/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

            foreach ($archivos['name'] as $i => $nombre_archivo) {
                if ($archivos['error'][$i] === UPLOAD_ERR_OK && $nombre_archivo) {
                    $ext     = pathinfo($nombre_archivo, PATHINFO_EXTENSION);
                    $nuevo   = uniqid('ev_') . '.' . $ext;
                    $destino = $uploadDir . $nuevo;
                    if (move_uploaded_file($archivos['tmp_name'][$i], $destino)) {
                        $url = 'uploads/evidencias/' . $nuevo;
                        $model->guardarEvidencia($id_informe, $descs[$i] ?? '', $url);
                    }
                }
            }
        }

        header('Location: index.php?action=ver_informe&id=' . $id_semillero . '&id_periodo=' . $id_periodo . '&ok=1');
        exit();
    }

    // ── Ver informe ──────────────────────────────────────────
    public function ver($id_semillero, $id_periodo) {
        $db    = $this->db();
        $model = new Informe($db);

        $cabecera = $model->obtenerCabecera($id_semillero);
        $informe  = $model->obtenerInforme($id_semillero, $id_periodo);

        if (!$informe) {
            header('Location: index.php?action=informe_form&id=' . $id_semillero . '&id_periodo=' . $id_periodo);
            exit();
        }

        $componentes = $model->obtenerComponentes($informe['id_informe']);
        $evidencias  = $model->obtenerEvidencias($informe['id_informe']);

        $stmt = $db->prepare("SELECT id AS id_periodo, nombre AS semestre FROM periodo WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id_periodo, PDO::PARAM_INT);
        $stmt->execute();
        $periodo = $stmt->fetch(PDO::FETCH_ASSOC);

        $page_title = 'Ver Informe Final';
        $nav_active = 'inicio';
        require_once __DIR__ . '/../views/layout/header.php';
        require_once __DIR__ . '/../views/informes/ver.php';
        require_once __DIR__ . '/../views/layout/footer.php';
    }

    // ── Eliminar informe ─────────────────────────────────────
    public function eliminar($id_semillero, $id_periodo) {
        $db = $this->db();

        $stmt = $db->prepare(
            "SELECT id_informe FROM informe_final
             WHERE id_semillero = :id_s AND id_periodo = :id_p LIMIT 1"
        );
        $stmt->bindParam(':id_s', $id_semillero, PDO::PARAM_INT);
        $stmt->bindParam(':id_p', $id_periodo,   PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            $del = $db->prepare("DELETE FROM informe_final WHERE id_informe = :id");
            $del->bindParam(':id', $row['id_informe'], PDO::PARAM_INT);
            $del->execute();
        }

        header('Location: index.php?action=informe&id=' . $id_semillero . '&mensaje=' . urlencode('Informe eliminado correctamente.'));
        exit();
    }

    // ── Descargar .docx ──────────────────────────────────────
    public function descargar($id_semillero, $id_periodo) {
        $db    = $this->db();
        $model = new Informe($db);

        $cabecera    = $model->obtenerCabecera($id_semillero);
        $informe     = $model->obtenerInforme($id_semillero, $id_periodo);
        if (!$informe) { header('Location: index.php?action=informe&id=' . $id_semillero); exit(); }
        $componentes = $model->obtenerComponentes($informe['id_informe']);

        $stmt = $db->prepare("SELECT nombre AS semestre FROM periodo WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id_periodo, PDO::PARAM_INT);
        $stmt->execute();
        $periodo = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->_generarDocx($cabecera, $informe, $componentes, $periodo);
    }

    // ── Descargar PDF ────────────────────────────────────────
    public function descargarPdf($id_semillero, $id_periodo) {
        $db    = $this->db();
        $model = new Informe($db);

        $cabecera    = $model->obtenerCabecera($id_semillero);
        $informe     = $model->obtenerInforme($id_semillero, $id_periodo);
        if (!$informe) { header('Location: index.php?action=informe&id=' . $id_semillero); exit(); }
        $componentes = $model->obtenerComponentes($informe['id_informe']);

        $stmt = $db->prepare("SELECT nombre AS semestre FROM periodo WHERE id = :id LIMIT 1");
        $stmt->bindParam(':id', $id_periodo, PDO::PARAM_INT);
        $stmt->execute();
        $periodo = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->_generarPdf($cabecera, $informe, $componentes, $periodo);
    }

    // ── Generar .docx ────────────────────────────────────────
    private function _generarDocx($cabecera, $informe, $componentes, $periodo) {
        $phpWord = new \PhpOffice\PhpWord\PhpWord();
        $phpWord->setDefaultFontName('Arial');
        $phpWord->setDefaultFontSize(10);

        $VERDE = '1E6B3E';
        $W     = fn($cm) => \PhpOffice\PhpWord\Shared\Converter::cmToTwip($cm);

        $section = $phpWord->addSection([
            'marginTop' => $W(2), 'marginBottom' => $W(2),
            'marginLeft' => $W(2.5), 'marginRight' => $W(2.5),
        ]);

        $section->addText('UNIVERSIDAD SIMÓN BOLÍVAR – Sede Cúcuta',
            ['bold' => true, 'size' => 11], ['alignment' => 'center']);
        $section->addText('PROCESO DE INVESTIGACIÓN',
            ['bold' => true, 'size' => 10], ['alignment' => 'center']);
        $section->addText('Formato Informe de Avance en los Semilleros',
            ['bold' => true, 'size' => 10, 'color' => $VERDE], ['alignment' => 'center', 'spaceAfter' => 120]);

        $BORDE  = ['borderColor' => 'AAAAAA', 'borderSize' => 4];
        $cabTbl = $section->addTable(['unit' => 'pct', 'width' => 5000]);
        $filas  = [
            ['PROGRAMA ACADÉMICO',     $cabecera['programa']            ?? ''],
            ['SEMILLERO',              $cabecera['semillero']           ?? ''],
            ['GRUPO DE INVESTIGACIÓN', $cabecera['grupo_investigacion'] ?? ''],
            ['NOMBRE DEL PROYECTO',    $informe['proyecto']             ?? ''],
            ['ESTUDIANTES',            $informe['estudiantes']          ?? ''],
            ['PERÍODO',                $periodo['semestre']             ?? ''],
        ];
        foreach ($filas as $f) {
            $r = $cabTbl->addRow();
            $r->addCell(1800, array_merge($BORDE, ['bgColor' => 'D9E8DF']))
              ->addText($f[0], ['bold' => true, 'size' => 9]);
            $r->addCell(3200, $BORDE)->addText($f[1], ['size' => 9]);
        }

        $section->addTextBreak(1);
        $section->addText('COMPONENTES DEL INFORME',
            ['bold' => true, 'size' => 10, 'color' => $VERDE], ['spaceAfter' => 60]);

        $compTbl = $section->addTable(['unit' => 'pct', 'width' => 5000]);
        $hRow    = $compTbl->addRow();
        $headers = ['COMPONENTE', 'META', 'ACTIVIDADES', 'INDICADOR OPERATIVO', 'DESCRIPCIÓN Y LOGROS'];
        $wCol    = [900, 1000, 1100, 1000, 1000];
        foreach ($headers as $i => $h) {
            $hRow->addCell($wCol[$i], array_merge($BORDE, ['bgColor' => 'D9E8DF']))
                 ->addText($h, ['bold' => true, 'size' => 8], ['alignment' => 'center']);
        }
        foreach ($componentes as $c) {
            $r      = $compTbl->addRow();
            $campos = ['componente', 'meta', 'actividades', 'indicador_operativo', 'descripcion'];
            foreach ($campos as $i => $campo) {
                $r->addCell($wCol[$i], $BORDE)->addText($c[$campo] ?? '', ['size' => 8]);
            }
        }
        if (empty($componentes)) {
            $r = $compTbl->addRow();
            $r->addCell(5000, $BORDE)->addText('Sin componentes.', ['size' => 8, 'italic' => true]);
        }

        $nombre = 'Informe_' . ($cabecera['semillero'] ?? 'Semillero') . '_' . ($periodo['semestre'] ?? '') . '.docx';
        $nombre = preg_replace('/[^\w\-\.]/u', '_', $nombre);

        if (ob_get_level()) ob_end_clean();
        $tmp = tempnam(sys_get_temp_dir(), 'sgfs_inf_');
        \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007')->save($tmp);
        header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
        header('Content-Disposition: attachment; filename="' . $nombre . '"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        unlink($tmp);
        exit();
    }

    // ── Generar PDF ──────────────────────────────────────────
    private function _generarPdf($cabecera, $informe, $componentes, $periodo) {
        $VERDE = '#1e6b3e';

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>
            body { font-family: Arial, sans-serif; font-size: 8.5pt; }
            h2, h3 { color: ' . $VERDE . '; text-align: center; margin: 4px 0; }
            table { width: 100%; border-collapse: collapse; margin-bottom: 10px; }
            th, td { border: 1px solid #aaa; padding: 4px 6px; font-size: 8pt; vertical-align: top; }
            th { background: #d9e8df; font-weight: bold; text-align: center; }
            .kv-key { background: #d9e8df; font-weight: bold; width: 28%; }
        </style></head><body>';

        $html .= '<h2>UNIVERSIDAD SIMÓN BOLÍVAR – Sede Cúcuta</h2>';
        $html .= '<h3>Informe de Avance — Semilleros de Investigación</h3>';
        $html .= '<table>';
        foreach ([
            ['PROGRAMA',    $cabecera['programa']            ?? ''],
            ['SEMILLERO',   $cabecera['semillero']           ?? ''],
            ['GRUPO',       $cabecera['grupo_investigacion'] ?? ''],
            ['PROYECTO',    $informe['proyecto']             ?? ''],
            ['ESTUDIANTES', $informe['estudiantes']          ?? ''],
            ['PERÍODO',     $periodo['semestre']             ?? ''],
        ] as $f) {
            $html .= '<tr><td class="kv-key">' . $f[0] . '</td><td>' . htmlspecialchars($f[1]) . '</td></tr>';
        }
        $html .= '</table>';

        $html .= '<table><thead><tr>
            <th style="width:18%">COMPONENTE</th>
            <th style="width:20%">META</th>
            <th style="width:22%">ACTIVIDADES</th>
            <th style="width:18%">INDICADOR</th>
            <th style="width:22%">DESCRIPCIÓN Y LOGROS</th>
        </tr></thead><tbody>';
        foreach ($componentes as $c) {
            $html .= '<tr>
                <td>' . htmlspecialchars($c['componente']              ?? '') . '</td>
                <td>' . nl2br(htmlspecialchars($c['meta']              ?? '')) . '</td>
                <td>' . nl2br(htmlspecialchars($c['actividades']       ?? '')) . '</td>
                <td>' . nl2br(htmlspecialchars($c['indicador_operativo'] ?? '')) . '</td>
                <td>' . nl2br(htmlspecialchars($c['descripcion']       ?? '')) . '</td>
            </tr>';
        }
        if (empty($componentes)) {
            $html .= '<tr><td colspan="5" style="text-align:center;color:#888">Sin componentes.</td></tr>';
        }
        $html .= '</tbody></table></body></html>';

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');
        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $nombre = 'Informe_' . ($cabecera['semillero'] ?? 'Semillero') . '_' . ($periodo['semestre'] ?? '') . '.pdf';
        $nombre = preg_replace('/[^\w\-\.]/u', '_', $nombre);

        if (ob_get_level()) ob_end_clean();
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $nombre . '"');
        echo $dompdf->output();
        exit();
    }
}