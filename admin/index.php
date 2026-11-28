<?php
require_once __DIR__ . '/_auth.php';
header('X-Robots-Tag: noindex, nofollow');

if (admin_logged()) redirect('dashboard.php');

$setup = !admin_exists();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_check()) { $error = 'Platnosť stránky vypršala, skúste znova.'; }
    elseif ($setup) {
        $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
        if (!preg_match('/^[a-zA-Z0-9._-]{3,30}$/', $u)) $error = 'Používateľské meno: 3–30 znakov (písmená, čísla, . _ -).';
        elseif (mb_strlen($p) < 10) $error = 'Heslo musí mať aspoň 10 znakov.';
        elseif ($p !== $p2) $error = 'Heslá sa nezhodujú.';
        else {
            $newId = user_create($u, $p);
            session_regenerate_id(true);
            $_SESSION['admin_id'] = $newId;
            redirect('dashboard.php');
        }
    } else {
        // jednoduchá ochrana proti hádaniu hesla
        $_SESSION['fails'] = array_filter($_SESSION['fails'] ?? [], fn($t) => $t > time() - 900);
        if (count($_SESSION['fails']) >= 6) { $error = 'Príliš veľa pokusov. Skúste to o 15 minút.'; }
        else {
            $u = user_by_name(trim($_POST['username'] ?? ''));
            if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int)$u['id'];
                unset($_SESSION['fails']);
                redirect('dashboard.php');
            }
            $_SESSION['fails'][] = time();
            usleep(400000);
            $error = 'Nesprávne meno alebo heslo.';
        }
    }
}
?><!doctype html>
<html lang="sk"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Prihlásenie | Administrácia Košútka</title>
<link rel="icon" type="image/png" href="<?= asset('assets/img/favicon.png') ?>">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,600;12..96,800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= asset('assets/css/admin.css') ?>">
</head><body class="login-body">
<main class="login-card">
  <img src="<?= asset('assets/img/logo.png') ?>" width="110" height="110" alt="Košútka">
  <h1><?= $setup ? 'Prvé nastavenie' : 'Administrácia' ?></h1>
  <p class="muted"><?= $setup ? 'Vytvorte si účet správcu. Toto okno sa zobrazí iba raz.' : 'Prihláste sa, aby ste mohli spravovať rezervácie.' ?></p>
  <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" autocomplete="on">
    <?= csrf_field() ?>
    <label>Používateľské meno<input name="username" required autofocus autocomplete="username" value="<?= e($_POST['username'] ?? '') ?>"></label>
    <label>Heslo<input type="password" name="password" required autocomplete="<?= $setup ? 'new-password' : 'current-password' ?>"></label>
    <?php if ($setup): ?><label>Heslo znova<input type="password" name="password2" required autocomplete="new-password"></label><?php endif; ?>
    <button class="btn btn-primary" type="submit"><?= $setup ? 'Vytvoriť účet' : 'Prihlásiť sa' ?></button>
  </form>
  <a class="back" href="<?= url() ?>">← Späť na web</a>
</main>
</body></html>
