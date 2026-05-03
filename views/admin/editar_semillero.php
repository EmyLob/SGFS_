<?php
// views/admin/editar_semillero.php
$page_title = 'Editar Semillero';
require_once __DIR__ . '/_layout.php';
?>

<div class="a-card" style="max-width:680px">
    <div class="a-card-hd">
        <h5><i class="bi bi-diagram-3" style="color:var(--verde)"></i> Editar semillero</h5>
        <a href="index.php?action=admin_semilleros" class="btn-o"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
    <div style="padding:20px">
        <form action="index.php?action=admin_actualizar_semillero" method="POST" autocomplete="off">
            <input type="hidden" name="id_semillero" value="<?= (int)$semillero['id_semillero'] ?>">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-bottom:14px">
                <div class="fg" style="grid-column:1/3">
                    <label>Nombre <span style="color:#dc2626">*</span></label>
                    <input type="text" name="nombre" required value="<?= htmlspecialchars($semillero['nombre']) ?>">
                </div>
                <div class="fg">
                    <label>Acrónimo</label>
                    <input type="text" name="acronimo" maxlength="10" value="<?= htmlspecialchars($semillero['acronimo'] ?? '') ?>">
                </div>
                <div class="fg">
                    <label>Programa <span style="color:#dc2626">*</span></label>
                    <select name="id_programa" required>
                        <option value="">— Seleccionar —</option>
                        <?php foreach ($programas as $p): ?>
                            <option value="<?= $p['id'] ?>" <?= (int)$semillero['id_programa']===(int)$p['id']?'selected':'' ?>><?= htmlspecialchars($p['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fg">
                    <label>Grupo de investigación</label>
                    <select name="id_grupo">
                        <option value="">— Sin grupo —</option>
                        <?php foreach ($grupos as $g): ?>
                            <option value="<?= $g['id_grupo'] ?>" <?= (int)$semillero['id_grupo']===(int)$g['id_grupo']?'selected':'' ?>><?= htmlspecialchars($g['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="fg">
                    <label>Coordinador</label>
                    <select name="id_coordinador">
                        <option value="">— Sin coordinador —</option>
                        <?php foreach ($coordinadores as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= (int)$semillero['id_coordinador']===(int)$c['id']?'selected':'' ?>><?= htmlspecialchars($c['nombre']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div style="display:flex;justify-content:flex-end;gap:8px">
                <a href="index.php?action=admin_semilleros" class="btn-o">Cancelar</a>
                <button type="submit" class="btn-v"><i class="bi bi-cloud-arrow-up"></i> Guardar cambios</button>
            </div>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/_layout_footer.php'; ?>