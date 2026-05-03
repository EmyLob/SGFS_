<?php
// views/admin/periodos.php
$page_title = 'Períodos';
require_once __DIR__ . '/_layout.php';
?>

<?php if (isset($_GET['mensaje'])): ?>
<div class="alert-ok"><i class="bi bi-check-circle-fill"></i> <?= htmlspecialchars($_GET['mensaje']) ?></div>
<?php endif; ?>

<div class="a-card" style="max-width:680px">
    <div class="a-card-hd">
        <h5><i class="bi bi-calendar3" style="color:var(--verde)"></i> Períodos académicos</h5>
        <button class="btn-v" onclick="toggleInline('fNuevo')"><i class="bi bi-plus-lg"></i> Nuevo período</button>
    </div>

    <div class="f-inline" id="fNuevo">
        <div class="f-title">Crear período</div>
        <form action="index.php?action=admin_guardar_periodo" method="POST">
            <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:14px">
                <div class="fg">
                    <label>Nombre <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nombre" required placeholder="Ej: 2026-2">
                </div>
                <div class="fg">
                    <label>Fecha inicio</label>
                    <input type="date" name="fecha_inicio">
                </div>
                <div class="fg">
                    <label>Fecha fin</label>
                    <input type="date" name="fecha_fin">
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <button type="button" class="btn-o" onclick="toggleInline('fNuevo')">Cancelar</button>
                <button type="submit" class="btn-v"><i class="bi bi-calendar-plus"></i> Crear</button>
            </div>
        </form>
    </div>

    <table class="at">
        <thead><tr><th>Período</th><th>Fecha inicio</th><th>Fecha fin</th><th>Estado</th><th style="text-align:center">Acciones</th></tr></thead>
        <tbody>
            <?php if (!empty($periodos)): foreach ($periodos as $p): ?>
            <tr>
                <td style="font-weight:600"><?= htmlspecialchars($p['nombre']) ?></td>
                <td style="color:#787870;font-size:12px"><?= $p['fecha_inicio'] ? date('d/m/Y', strtotime($p['fecha_inicio'])) : '—' ?></td>
                <td style="color:#787870;font-size:12px"><?= $p['fecha_fin'] ? date('d/m/Y', strtotime($p['fecha_fin'])) : '—' ?></td>
                <td><span class="pill <?= $p['activo']?'p-green':'p-gray' ?>"><?= $p['activo']?'Activo':'Inactivo' ?></span></td>
                <td>
                    <div style="display:flex;gap:5px;justify-content:center">
                        <a href="index.php?action=admin_estado_periodo&id=<?= $p['id'] ?>"
                           class="ib" title="<?= $p['activo']?'Desactivar':'Activar' ?>">
                            <i class="bi bi-<?= $p['activo']?'toggle-on text-warning':'toggle-off text-success' ?>" style="font-size:14px"></i>
                        </a>
                        <a href="index.php?action=admin_eliminar_periodo&id=<?= $p['id'] ?>"
                           class="ib danger" title="Eliminar"
                           onclick="return confirm('¿Eliminar el período «<?= htmlspecialchars(addslashes($p['nombre'])) ?>»?')">
                            <i class="bi bi-trash" style="font-size:12px;color:#dc2626"></i>
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; else: ?>
            <tr><td colspan="5" style="text-align:center;color:#aaa;padding:28px">No hay períodos.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/_layout_footer.php'; ?>