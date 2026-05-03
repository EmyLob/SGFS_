<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SGFS — Iniciar Sesión</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #eeede8; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .wrap { width: 100%; max-width: 420px; }
        .logo { text-align: center; margin-bottom: 28px; }
        .logo .icon { width: 60px; height: 60px; background: #1e6b3e; border-radius: 16px; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 14px; box-shadow: 0 8px 24px rgba(30,107,62,.35); }
        .logo h1 { font-size: 22px; font-weight: 800; color: #1a1a1a; letter-spacing: -.02em; }
        .logo p { font-size: 14px; color: #787870; margin-top: 4px; }
        .card { background: #fff; border-radius: 18px; border: 1px solid #d8d6cf; padding: 36px 32px; box-shadow: 0 6px 24px rgba(0,0,0,.08); }
        .fg { margin-bottom: 18px; }
        .fg label { display: block; font-size: 13px; font-weight: 700; color: #4e4e48; margin-bottom: 7px; }
        .fg input { width: 100%; border: 1.5px solid #ccc; border-radius: 10px; padding: 12px 15px; font-size: 15px; font-family: inherit; color: #1a1a1a; outline: none; transition: border-color .15s, box-shadow .15s; background: #fafaf8; }
        .fg input:focus { border-color: #1e6b3e; box-shadow: 0 0 0 4px rgba(30,107,62,.1); background: #fff; }
        .btn { width: 100%; background: #1e6b3e; color: #fff; border: none; border-radius: 10px; padding: 14px; font-size: 15px; font-weight: 700; font-family: inherit; cursor: pointer; transition: background .15s; box-shadow: 0 2px 8px rgba(30,107,62,.3); margin-top: 6px; }
        .btn:hover { background: #145530; }
        .alert { background: #fee2e2; color: #991b1b; border-left: 4px solid #dc2626; border-radius: 8px; padding: 12px 14px; font-size: 13px; font-weight: 500; margin-bottom: 20px; display: flex; align-items: center; gap: 8px; }
        .foot { text-align: center; margin-top: 22px; font-size: 12px; color: #aaa; }
    </style>
</head>
<body>
<div class="wrap">
    <div class="logo">
        <div class="icon">
            <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                <path d="M12 3C8 3 5 7 5 11c0 3 2 5.5 4.5 6.5L12 21l2.5-3.5C17 16.5 19 14 19 11c0-4-3-8-7-8z" fill="rgba(255,255,255,.92)"/>
                <path d="M9 11c1-2 3-3 5-2" stroke="#1e6b3e" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>
        <h1>Gestión del Semillero</h1>
        <p>Universidad Simón Bolívar — Cúcuta</p>
    </div>
    <div class="card">
        <?php if (!empty($error)): ?>
        <div class="alert">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        <form action="index.php?action=login" method="POST" novalidate>
            <div class="fg">
                <label>Correo electrónico</label>
                <input type="email" name="email" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" placeholder="correo@universidad.edu.co" autocomplete="email">
            </div>
            <div class="fg">
                <label>Contraseña</label>
                <input type="password" name="password" required placeholder="••••••••" autocomplete="current-password">
            </div>
            <button type="submit" class="btn">Iniciar sesión</button>
        </form>
    </div>
    <div class="foot">SGFS v1.0 · <?= date('Y') ?></div>
</div>
</body>
</html>