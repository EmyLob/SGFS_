<?php
// ============================================================
//  SGFS — Layout Admin compartido
//  Ubicación: views/admin/_layout.php
//  Uso: require __DIR__ . '/_layout.php';
//  Variables requeridas: $nav_active (string), $page_title (string)
// ============================================================
// $nav_active: 'dashboard' | 'semilleros' | 'periodos' | 'usuarios' | 'programas'
$_links = [
    ['action'=>'admin_dashboard', 'key'=>'dashboard',  'icon'=>'bi-grid-1x2',    'label'=>'Dashboard',      'section'=>'General'],
    ['action'=>'admin_semilleros','key'=>'semilleros',  'icon'=>'bi-diagram-3',   'label'=>'Semilleros',     'section'=>'Semilleros'],
    ['action'=>'admin_periodos',  'key'=>'periodos',    'icon'=>'bi-calendar3',   'label'=>'Períodos',       'section'=>''],
    ['action'=>'admin_usuarios',  'key'=>'usuarios',    'icon'=>'bi-people',      'label'=>'Usuarios',       'section'=>'Usuarios'],
    ['action'=>'admin_programas', 'key'=>'programas',   'icon'=>'bi-mortarboard', 'label'=>'Programas',      'section'=>'Sistema'],
    ['action'=>'logout',          'key'=>'logout',      'icon'=>'bi-box-arrow-right','label'=>'Cerrar sesión','section'=>'', 'danger'=>true],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGFS — <?= htmlspecialchars($page_title ?? 'Admin') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root { --verde:#1e6b3e; --verde-dark:#145530; --verde-light:#e4f2ea; }
        *, *::before, *::after { box-sizing: border-box; }
        body { font-family:'Plus Jakarta Sans',sans-serif; background:#eeede8; margin:0; }

        /* NAV */
        .a-nav { background:var(--verde); padding:0 28px; height:60px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:200; box-shadow:0 2px 12px rgba(0,0,0,.2); }
        .a-nav .logo { color:#fff; font-weight:800; font-size:17px; text-decoration:none; display:flex; align-items:center; gap:10px; }
        .a-nav .badge-adm { background:rgba(255,255,255,.2); color:#fff; font-size:10px; font-weight:700; padding:3px 9px; border-radius:20px; letter-spacing:.05em; }
        .a-nav .usr { color:rgba(255,255,255,.9); font-size:13px; display:flex; align-items:center; gap:10px; }
        .a-nav .av { width:32px; height:32px; border-radius:50%; background:rgba(255,255,255,.25); display:flex; align-items:center; justify-content:center; font-size:11px; font-weight:800; color:#fff; }

        /* LAYOUT */
        .a-layout { display:flex; min-height:calc(100vh - 60px); }

        /* SIDEBAR */
        .a-side { width:210px; flex-shrink:0; background:#fff; border-right:1px solid #e0dfd9; padding:16px 0; position:sticky; top:60px; height:calc(100vh - 60px); overflow-y:auto; }
        .side-sect { font-size:9px; font-weight:700; color:#bbb; text-transform:uppercase; letter-spacing:.08em; padding:10px 18px 3px; margin-top:6px; }
        .side-lnk { display:flex; align-items:center; gap:9px; padding:9px 18px; color:#4e4e48; font-size:13px; font-weight:500; text-decoration:none; border-left:3px solid transparent; transition:background .12s, color .12s; }
        .side-lnk:hover { background:#f5f4f0; color:#1a1a1a; text-decoration:none; }
        .side-lnk.active { background:var(--verde-light); color:var(--verde); font-weight:700; border-left-color:var(--verde); }
        .side-lnk.danger { color:#dc2626; }
        .side-lnk i { font-size:15px; width:18px; text-align:center; }

        /* MAIN */
        .a-main { flex:1; padding:26px 30px; min-width:0; }

        /* CARDS */
        .a-card { background:#fff; border-radius:14px; border:1px solid #e0dfd9; overflow:hidden; margin-bottom:20px; box-shadow:0 1px 5px rgba(0,0,0,.06); }
        .a-card-hd { padding:14px 20px; border-bottom:1px solid #e8e6e0; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; }
        .a-card-hd h5 { font-size:15px; font-weight:700; margin:0; color:#1a1a1a; }

        /* TABLA */
        table.at { width:100%; border-collapse:collapse; font-size:13px; }
        table.at th { text-align:left; padding:10px 18px; color:#aaa; font-weight:700; font-size:10px; text-transform:uppercase; letter-spacing:.05em; background:#fafaf8; border-bottom:1px solid #e8e6e0; white-space:nowrap; }
        table.at td { padding:12px 18px; border-bottom:1px solid #f0efeb; vertical-align:middle; }
        table.at tr:last-child td { border-bottom:none; }
        table.at tr:hover td { background:#fafaf8; }

        /* PILLS */
        .pill { display:inline-flex; align-items:center; border-radius:20px; padding:3px 11px; font-size:11px; font-weight:700; }
        .p-green { background:#dcfce7; color:#15803d; }
        .p-red   { background:#fee2e2; color:#991b1b; }
        .p-blue  { background:#dbeafe; color:#1d4ed8; }
        .p-gray  { background:#f1f5f9; color:#4a5568; }
        .p-amber { background:#fef3c7; color:#92400e; }

        /* BOTONES */
        .btn-v { background:var(--verde); color:#fff; border:none; border-radius:8px; padding:8px 16px; font-size:13px; font-weight:700; cursor:pointer; text-decoration:none; display:inline-flex; align-items:center; gap:6px; transition:background .15s; font-family:inherit; }
        .btn-v:hover { background:var(--verde-dark); color:#fff; text-decoration:none; }
        .btn-o { background:transparent; border:1.5px solid #d0cfc8; border-radius:8px; padding:7px 14px; font-size:12px; color:#4e4e48; text-decoration:none; display:inline-flex; align-items:center; gap:5px; font-weight:500; transition:background .12s; font-family:inherit; cursor:pointer; }
        .btn-o:hover { background:#f0efeb; color:#1a1a1a; text-decoration:none; }

        /* ICON BTN */
        .ib { width:30px; height:30px; border-radius:7px; border:1.5px solid #e0dfd9; background:#fff; display:inline-flex; align-items:center; justify-content:center; text-decoration:none; color:#4e4e48; transition:background .12s; }
        .ib:hover { background:#f0efeb; text-decoration:none; }
        .ib.danger:hover { background:#fee2e2; border-color:#fca5a5; }

        /* FORMULARIO INLINE */
        .f-inline { background:#f5f4f0; border-bottom:1px solid #e0dfd9; padding:20px; display:none; }
        .f-inline.open { display:block; }
        .f-title { font-size:10px; font-weight:800; color:var(--verde); text-transform:uppercase; letter-spacing:.07em; margin-bottom:14px; }
        .fg { display:flex; flex-direction:column; gap:5px; }
        .fg label { font-size:11px; font-weight:700; color:#4e4e48; }
        .fg input, .fg select, .fg textarea { border:1.5px solid #ccc; border-radius:8px; padding:9px 12px; font-size:13px; font-family:inherit; outline:none; background:#fff; color:#1a1a1a; transition:border-color .15s; }
        .fg input:focus, .fg select:focus, .fg textarea:focus { border-color:var(--verde); box-shadow:0 0 0 3px rgba(30,107,62,.1); }

        /* ALERTAS */
        .alert-ok  { background:#dcfce7; color:#15803d; border-left:4px solid #16a34a; border-radius:8px; padding:11px 15px; font-size:13px; font-weight:500; margin-bottom:18px; display:flex; align-items:center; gap:8px; }
        .alert-err { background:#fee2e2; color:#991b1b; border-left:4px solid #dc2626; border-radius:8px; padding:11px 15px; font-size:13px; font-weight:500; margin-bottom:18px; display:flex; align-items:center; gap:8px; }

        /* STAT CARDS */
        .stat-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:14px; margin-bottom:24px; }
        .stat-c { background:#fff; border-radius:12px; border:1px solid #e0dfd9; padding:18px 20px; box-shadow:0 1px 5px rgba(0,0,0,.06); }
        .stat-c .lbl { font-size:10px; font-weight:700; color:#aaa; text-transform:uppercase; letter-spacing:.06em; margin-bottom:6px; }
        .stat-c .val { font-size:30px; font-weight:800; color:#1a1a1a; line-height:1; }
        .stat-c .sub { font-size:11px; color:#bbb; margin-top:3px; }
        .s-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; margin-bottom:10px; }
        .si-g { background:#dcfce7; } .si-b { background:#dbeafe; } .si-a { background:#fef3c7; } .si-r { background:#fee2e2; }

        #buscador { border:1.5px solid #ccc; border-radius:8px; padding:8px 13px; font-size:13px; font-family:inherit; outline:none; }
        #buscador:focus { border-color:var(--verde); }

        @media(max-width:900px){ .stat-grid{grid-template-columns:1fr 1fr;} .a-side{display:none;} }
    </style>
</head>
<body>

<nav class="a-nav">
    <div style="display:flex;align-items:center;gap:12px">
        <a href="index.php?action=admin_dashboard" class="logo">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 3C8 3 5 7 5 11c0 3 2 5.5 4.5 6.5L12 21l2.5-3.5C17 16.5 19 14 19 11c0-4-3-8-7-8z" fill="rgba(255,255,255,.92)"/><path d="M9 11c1-2 3-3 5-2" stroke="#1e6b3e" stroke-width="1.5" stroke-linecap="round"/></svg>
            SGFS
        </a>
        <span class="badge-adm">ADMIN</span>
    </div>
    <div class="usr">
        <div class="av"><?= strtoupper(substr($_SESSION['nombre'] ?? 'A', 0, 2)) ?></div>
        <span><?= htmlspecialchars($_SESSION['nombre'] ?? '') ?></span>
        <a href="index.php?action=logout" style="color:rgba(255,255,255,.65);font-size:12px;text-decoration:none;margin-left:6px">
            <i class="bi bi-box-arrow-right"></i> Salir
        </a>
    </div>
</nav>

<div class="a-layout">

    <aside class="a-side">
        <?php
        $prev_section = null;
        foreach ($_links as $lnk):
            if ($lnk['section'] !== '' && $lnk['section'] !== $prev_section):
                $prev_section = $lnk['section'];
        ?>
            <div class="side-sect"><?= $lnk['section'] ?></div>
        <?php endif; ?>
        <a href="index.php?action=<?= $lnk['action'] ?>"
           class="side-lnk <?= ($nav_active ?? '') === $lnk['key'] ? 'active' : '' ?> <?= !empty($lnk['danger']) ? 'danger' : '' ?>"
           <?= (!empty($lnk['danger'])) ? 'onclick="return confirm(\'¿Cerrar sesión?\')"' : '' ?>>
            <i class="bi <?= $lnk['icon'] ?>"></i>
            <?= $lnk['label'] ?>
        </a>
        <?php endforeach; ?>
    </aside>

    <main class="a-main">