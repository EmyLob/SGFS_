<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGFS <?= isset($page_title) ? '— ' . htmlspecialchars($page_title) : '' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #eeede8;
            color: #1a1a1a;
            font-size: 16px;
            line-height: 1.65;
        }

        :root {
            --verde:        #1e6b3e;
            --verde-dark:   #145530;
            --verde-light:  #e4f2ea;
            --amber:        #b45309;
            --amber-light:  #fef3e2;
            --blue:         #1d4ed8;
            --blue-light:   #dbeafe;
            --red:          #dc2626;
            --red-light:    #fee2e2;
            --border:       #d8d6cf;
            --border-light: #e8e6e0;
            --bg-card:      #ffffff;
            --bg-muted:     #f5f4f0;
            --bg-hover:     #efede8;
            --text-muted:   #787870;
            --text-dim:     #4e4e48;
            --shadow-sm:    0 1px 5px rgba(0,0,0,.08);
            --shadow-md:    0 6px 20px rgba(0,0,0,.10);
            --radius:       14px;
            --radius-sm:    10px;
        }

        /* NAV */
        .sgfs-nav {
            background: var(--verde);
            padding: 0 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 2px 16px rgba(0,0,0,.22);
        }
        .sgfs-nav .logo {
            display: flex; align-items: center; gap: 14px;
            color: #fff; font-size: 20px; font-weight: 800;
            text-decoration: none; letter-spacing: -.02em;
        }
        .sgfs-nav .user {
            display: flex; align-items: center; gap: 12px;
            color: rgba(255,255,255,.9); font-size: 15px; font-weight: 500;
        }
        .sgfs-nav .avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: rgba(255,255,255,.25);
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; color: #fff;
        }

        /* LAYOUT */
        .sgfs-body { max-width: 1120px; margin: 0 auto; padding: 36px 28px 100px; }

        /* HERO */
        .sgfs-hero { margin-bottom: 28px; }
        .sgfs-hero h1 {
            font-family: 'Lora', serif; font-size: 34px; font-weight: 700;
            color: #1a1a1a; margin: 0 0 8px; letter-spacing: -.02em;
        }
        .sgfs-hero .sub {
            display: flex; align-items: center; gap: 18px;
            font-size: 15px; color: var(--text-muted); flex-wrap: wrap;
        }
        .sgfs-hero .sub span { display: flex; align-items: center; gap: 7px; }
        .sgfs-hero .sep { color: #ccc; }

        /* STAT CARDS */
        .stat-cards { display: grid; grid-template-columns: repeat(3,1fr); gap: 16px; margin-bottom: 30px; }
        .stat-card {
            background: var(--bg-card); border-radius: var(--radius);
            padding: 24px 26px; border: 1px solid var(--border);
            display: flex; align-items: center; gap: 18px;
            cursor: pointer; transition: box-shadow .2s, transform .2s;
            text-decoration: none; color: inherit; box-shadow: var(--shadow-sm);
        }
        .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-3px); color: inherit; text-decoration: none; }
        .stat-icon { width: 58px; height: 58px; border-radius: 14px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .stat-icon.green { background: var(--verde-light); }
        .stat-icon.amber { background: var(--amber-light); }
        .stat-icon.blue  { background: var(--blue-light); }
        .stat-label { font-size: 12px; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: .07em; }
        .stat-value { font-size: 34px; font-weight: 800; color: #1a1a1a; line-height: 1; margin: 4px 0 2px; }
        .stat-hint  { font-size: 13px; color: #aaa; }

        /* PANEL */
        .sgfs-panel { background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border); overflow: hidden; margin-bottom: 22px; box-shadow: var(--shadow-sm); }
        .panel-header { padding: 20px 28px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; gap: 14px; flex-wrap: wrap; }
        .panel-header h2 { font-size: 19px; font-weight: 700; margin: 0; color: #1a1a1a; }

        /* TABS */
        .sgfs-tabs { display: flex; border-bottom: 1px solid var(--border); padding: 0 28px; background: var(--bg-card); overflow-x: auto; gap: 2px; }
        .sgfs-tab { padding: 16px 20px; font-size: 15px; font-weight: 500; color: var(--text-muted); cursor: pointer; border-bottom: 3px solid transparent; margin-bottom: -1px; transition: color .15s, border-color .15s; text-decoration: none; display: block; white-space: nowrap; }
        .sgfs-tab:hover { color: #1a1a1a; text-decoration: none; }
        .sgfs-tab.active { color: var(--verde); border-bottom-color: var(--verde); font-weight: 700; }

        /* TABLA */
        .sgfs-table { width: 100%; border-collapse: collapse; font-size: 15px; }
        .sgfs-table th { text-align: left; padding: 13px 22px; color: var(--text-muted); font-weight: 700; font-size: 12px; text-transform: uppercase; letter-spacing: .06em; background: var(--bg-muted); border-bottom: 1px solid var(--border); }
        .sgfs-table td { padding: 16px 22px; border-bottom: 1px solid var(--border-light); vertical-align: middle; line-height: 1.5; }
        .sgfs-table tr:last-child td { border-bottom: none; }
        .sgfs-table tr:hover td { background: var(--bg-hover); }

        /* BOTONES */
        .btn-verde { background: var(--verde); color: #fff; border: none; border-radius: var(--radius-sm); padding: 11px 22px; font-size: 15px; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; transition: background .15s, box-shadow .15s; text-decoration: none; font-family: 'Plus Jakarta Sans', sans-serif; box-shadow: 0 2px 6px rgba(30,107,62,.28); }
        .btn-verde:hover { background: var(--verde-dark); color: #fff; text-decoration: none; box-shadow: 0 4px 12px rgba(30,107,62,.38); }
        .btn-outline { background: transparent; border: 1.5px solid var(--border); border-radius: var(--radius-sm); padding: 10px 18px; font-size: 15px; cursor: pointer; color: var(--text-dim); transition: background .15s, border-color .15s; font-family: 'Plus Jakarta Sans', sans-serif; display: inline-flex; align-items: center; gap: 7px; text-decoration: none; font-weight: 500; }
        .btn-outline:hover { background: var(--bg-hover); color: #1a1a1a; border-color: #aaa; text-decoration: none; }

        /* ICON BTN */
        .icon-btn { width: 36px; height: 36px; border-radius: 8px; border: 1.5px solid var(--border); background: var(--bg-card); cursor: pointer; display: inline-flex; align-items: center; justify-content: center; transition: background .12s; text-decoration: none; color: var(--text-dim); }
        .icon-btn svg { width: 16px; height: 16px; }
        .icon-btn:hover { background: var(--bg-hover); text-decoration: none; }
        .icon-btn.danger:hover { background: var(--red-light); border-color: #fca5a5; }

        /* PILLS */
        .pill { display: inline-flex; align-items: center; border-radius: 20px; padding: 5px 14px; font-size: 13px; font-weight: 700; }
        .pill.green { background: #dcfce7; color: #15803d; }
        .pill.amber { background: #fef3c7; color: #92400e; }
        .pill.red   { background: var(--red-light); color: #991b1b; }
        .pill.gray  { background: #f1f5f9; color: #4a5568; }
        .badge-count { background: var(--verde-light); color: var(--verde); border-radius: 20px; padding: 4px 12px; font-size: 14px; font-weight: 700; }

        /* FORMULARIOS */
        .inline-form { background: var(--bg-muted); border-bottom: 1px solid var(--border); padding: 24px 28px; }
        .inline-form .form-title { font-size: 12px; font-weight: 800; color: var(--verde); text-transform: uppercase; letter-spacing: .07em; margin-bottom: 18px; }
        .form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 18px; }
        .form-group { display: flex; flex-direction: column; gap: 7px; }
        .form-group label { font-size: 13px; color: var(--text-dim); font-weight: 700; }
        .form-group input, .form-group select, .form-group textarea { border: 1.5px solid #ccc; border-radius: 9px; padding: 11px 14px; font-size: 15px; background: var(--bg-card); color: #1a1a1a; outline: none; transition: border-color .15s, box-shadow .15s; font-family: 'Plus Jakarta Sans', sans-serif; }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus { border-color: var(--verde); box-shadow: 0 0 0 4px rgba(30,107,62,.1); }
        .form-group.full { grid-column: 1 / -1; }
        .form-footer { display: flex; justify-content: flex-end; gap: 12px; margin-top: 10px; }

        /* ALERTAS */
        .sgfs-alert { padding: 15px 20px; border-radius: var(--radius-sm); font-size: 15px; margin-bottom: 22px; display: flex; align-items: center; gap: 12px; font-weight: 500; }
        .sgfs-alert.success { background: var(--verde-light); color: var(--verde); border-left: 4px solid var(--verde); }
        .sgfs-alert.danger  { background: var(--red-light); color: #991b1b; border-left: 4px solid var(--red); }

        /* EMPTY */
        .empty-state { padding: 64px 28px; text-align: center; color: var(--text-muted); font-size: 15px; line-height: 1.7; }
        .empty-state i { font-size: 3rem; display: block; margin-bottom: 14px; opacity: .3; }

        /* UTIL */
        .fw-500 { font-weight: 500; } .fw-600 { font-weight: 600; } .fw-700 { font-weight: 700; }
        .text-muted-sm { color: var(--text-muted); font-size: 14px; }
        .text-dim-sm   { color: var(--text-dim);   font-size: 14px; }
        .action-btns   { display: flex; align-items: center; gap: 7px; }
        .table-wrap    { overflow-x: auto; }
        .cols-2 { grid-template-columns: repeat(2,1fr) !important; }
        .cols-3 { grid-template-columns: repeat(3,1fr) !important; }
        .cols-4 { grid-template-columns: repeat(4,1fr) !important; }

        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #ccc; border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: #aaa; }

        @media (max-width: 900px) { .stat-cards { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 600px) {
            .stat-cards { grid-template-columns: 1fr; }
            .sgfs-body  { padding: 20px 16px 60px; }
            .sgfs-nav   { padding: 0 18px; }
            .sgfs-nav .logo { font-size: 17px; }
            .panel-header { padding: 16px 18px; }
            .sgfs-table th, .sgfs-table td { padding: 12px 14px; }
        }
    </style>
</head>
<body>

<nav class="sgfs-nav">
    <a class="logo" href="index.php?action=inicio">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
            <path d="M12 3C8 3 5 7 5 11c0 3 2 5.5 4.5 6.5L12 21l2.5-3.5C17 16.5 19 14 19 11c0-4-3-8-7-8z" fill="rgba(255,255,255,.92)"/>
            <path d="M9 11c1-2 3-3 5-2" stroke="#1e6b3e" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        Gestión del Semillero
    </a>
    <div class="user">
        <?php if (($_SESSION['rol'] ?? '') === 'admin'): ?>
            <a href="index.php?action=admin_dashboard"
               style="color:rgba(255,255,255,.8);font-size:13px;text-decoration:none;margin-right:4px;display:flex;align-items:center;gap:5px">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                Admin
            </a>
        <?php endif; ?>
        <div class="avatar">
            <?= strtoupper(substr($_SESSION['nombre'] ?? 'U', 0, 1)) . strtoupper(substr(strrchr($_SESSION['nombre'] ?? ' U', ' '), 1, 1)) ?>
        </div>
        <span><?= htmlspecialchars($_SESSION['nombre'] ?? 'Usuario') ?></span>
        <a href="index.php?action=logout"
           style="color:rgba(255,255,255,.7);font-size:13px;text-decoration:none;margin-left:8px;display:flex;align-items:center;gap:5px;padding:6px 10px;border-radius:8px;border:1px solid rgba(255,255,255,.25);transition:background .15s"
           onmouseover="this.style.background='rgba(255,255,255,.15)'"
           onmouseout="this.style.background='transparent'"
           title="Cerrar sesión">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            Salir
        </a>
    </div>
</nav>

<div class="sgfs-body">