<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['theme'])) {
    header('Location: index.php');
    exit;
}

$username  = $_SESSION['username'];
$theme     = $_SESSION['theme'];           // 'light' | 'dark'
$bg_color  = $_COOKIE['bg_color'] ?? '#1a1a2e';

$visits = isset($_COOKIE['visits']) ? (int)$_COOKIE['visits'] + 1 : 1;
setcookie('visits', $visits, time() + 30 * 24 * 3600, '/');

$hour = (int)date('H');
if ($hour < 6)       $greeting = 'Добраніч';
elseif ($hour < 12)  $greeting = 'Доброго ранку';
elseif ($hour < 18)  $greeting = 'Доброго дня';
else                 $greeting = 'Доброго вечора';

if ($theme === 'dark') {
    $bg_base   = '#0d0d0d';
    $surface   = '#1a1a1a';
    $text      = '#f0ebe0';
    $muted     = '#666';
    $border    = '#2a2a2a';
    $card_bg   = '#161616';
} else {
    $bg_base   = '#f5f0e8';
    $surface   = '#fff';
    $text      = '#0d0d0d';
    $muted     = '#888';
    $border    = '#ddd8cc';
    $card_bg   = '#fff';
}

$accent = $bg_color;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard · <?= htmlspecialchars($username) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;800&family=Fira+Code:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:      <?= $bg_base ?>;
            --surface: <?= $surface ?>;
            --text:    <?= $text ?>;
            --muted:   <?= $muted ?>;
            --border:  <?= $border ?>;
            --card:    <?= $card_bg ?>;
            --accent:  <?= $accent ?>;
            --sans:    'Syne', sans-serif;
            --mono:    'Fira Code', monospace;
        }

        body {
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Фонова сітка */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                    linear-gradient(rgba(128,128,128,.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(128,128,128,.05) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* Акцентна смуга зверху */
        body::after {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 4px;
            background: var(--accent);
            z-index: 100;
        }

        .wrapper {
            max-width: 900px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            animation: fadeIn .6s ease both;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── HEADER ── */
        header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .header-left {}

        .badge {
            font-size: .65rem;
            letter-spacing: .12em;
            text-transform: uppercase;
            border: 1px solid var(--muted);
            color: var(--muted);
            display: inline-block;
            padding: .2rem .6rem;
            margin-bottom: .8rem;
        }

        .greeting {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1;
        }

        .greeting span {
            color: var(--accent);
        }

        .nav-btns {
            display: flex;
            gap: .7rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .btn {
            font-weight: 600;
            font-size: .8rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            text-decoration: none;
            padding: .6rem 1.2rem;
            border: 2px solid var(--text);
            color: var(--text);
            cursor: pointer;
            background: transparent;
            transition: background .15s, color .15s, box-shadow .1s, transform .1s;
            box-shadow: 3px 3px 0 var(--text);
            white-space: nowrap;
        }

        .btn:hover {
            background: var(--text);
            color: var(--bg);
            box-shadow: 1px 1px 0 var(--text);
            transform: translate(2px, 2px);
        }

        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: #fff;
            box-shadow: 3px 3px 0 var(--text);
        }

        .btn-accent:hover {
            background: var(--accent);
            color: #fff;
            box-shadow: 1px 1px 0 var(--text);
        }

        /* ── GRID ── */
        .grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.2rem;
        }

        @media (max-width: 600px) {
            .grid { grid-template-columns: 1fr; }
            .greeting { font-size: 2rem; }
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            padding: 1.8rem;
            position: relative;
            transition: box-shadow .15s, transform .15s;
        }

        .card:hover {
            box-shadow: 4px 4px 0 var(--accent);
            transform: translate(-2px, -2px);
        }

        .card-label {
            font-size: .65rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .6rem;
        }

        .card-value {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
        }

        .card-sub {
            font-size: .75rem;
            color: var(--muted);
            margin-top: .4rem;
        }

        /* Кольоровий рядок */
        .color-swatch {
            width: 100%;
            height: 60px;
            background: var(--accent);
            margin-top: .8rem;
            border: 1px solid var(--border);
        }

        /* Тема-іконка */
        .theme-icon {
            font-size: 3rem;
            line-height: 1;
        }

        /* Сесія/кукі інфо */
        .info-block {
            margin-top: 2rem;
            padding: 1.2rem 1.5rem;
            border: 1px solid var(--border);
            background: var(--card);
        }

        .info-block h3 {
            font-size: .7rem;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: .8rem;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: .4rem 0;
            border-bottom: 1px solid var(--border);
            font-size: .8rem;
            gap: 1rem;
        }

        .info-row:last-child { border-bottom: none; }

        .info-key  { color: var(--muted); }
        .info-val  { font-weight: 400; word-break: break-all; }

        .dot {
            display: inline-block;
            width: 8px; height: 8px;
            border-radius: 50%;
            margin-right: .4rem;
        }

        .dot-session { background: #22c55e; }
        .dot-cookie  { background: #f59e0b; }

        footer {
            margin-top: 3rem;
            font-size: .7rem;
            color: var(--muted);
            text-align: center;
            padding: 1.5rem 0 0;
            border-top: 1px solid var(--border);
        }
    </style>
</head>
<body>
<div class="wrapper">

    <header>
        <div class="header-left">
            <div class="badge">◆ персональний простір</div>
            <div class="greeting">
                <?= $greeting ?>,<br><span><?= htmlspecialchars($username) ?></span>
            </div>
        </div>
        <nav class="nav-btns">
            <a href="Preferences.php" class="btn">⚙ Змінити налаштування</a>
            <a href="logout.php"      class="btn btn-accent">→ Вийти</a>
        </nav>
    </header>

    <!-- Картки -->
    <div class="grid">

        <div class="card">
            <div class="card-label">👤 ім'я користувача</div>
            <div class="card-value"><?= htmlspecialchars($username) ?></div>
            <div class="card-sub">// збережено в сесії</div>
        </div>

        <div class="card">
            <div class="card-label">◑ режим теми</div>
            <div class="card-value theme-icon">
                <?= $theme === 'dark' ? '🌑' : '☀️' ?>
            </div>
            <div class="card-sub">// <?= $theme === 'dark' ? 'темна тема' : 'світла тема' ?> · збережено в сесії</div>
        </div>

        <div class="card">
            <div class="card-label">🎨 улюблений колір фону</div>
                <?= htmlspecialchars($bg_color) ?>
            </div>
            <div class="color-swatch"></div>
            <div class="card-sub">// збережено в кукі на 30 днів</div>
        </div>

        <div class="card">
            <div class="card-label">📊 кількість візитів</div>
            <div class="card-value"><?= $visits ?></div>
            <div class="card-sub">// лічильник зберігається в кукі</div>
        </div>

    </div>

    <!-- Детальна інформація про сесію / кукі -->
    <div class="info-block">
        <h3>// дані сесії та кукі</h3>

        <div class="info-row">
            <span class="info-key"><span class="dot dot-session"></span>SESSION[username]</span>
            <span class="info-val"><?= htmlspecialchars($_SESSION['username']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-key"><span class="dot dot-session"></span>SESSION[theme]</span>
            <span class="info-val"><?= htmlspecialchars($_SESSION['theme']) ?></span>
        </div>
        <div class="info-row">
            <span class="info-key"><span class="dot dot-cookie"></span>COOKIE[bg_color]</span>
            <span class="info-val"><?= htmlspecialchars($bg_color) ?></span>
        </div>
        <div class="info-row">
            <span class="info-key"><span class="dot dot-cookie"></span>COOKIE[visits]</span>
            <span class="info-val"><?= $visits ?></span>
        </div>
        <div class="info-row">
            <span class="info-key">Session ID</span>
            <span class="info-val"><?= session_id() ?></span>
        </div>
    </div>

    <footer>
        PersonaBoard · <?= date('Y') ?> · session: <?= session_id() ?>
    </footer>

</body>
</html>
