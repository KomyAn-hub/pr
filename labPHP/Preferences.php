<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $bg_color = $_POST['bg_color'] ?? '#1a1a2e';
    $theme    = $_POST['theme'] ?? 'dark';

    if ($username === '') {
        $error = 'Будь ласка, введіть ім\'я користувача.';
    } else {
        $_SESSION['username'] = htmlspecialchars($username);
        $_SESSION['theme']    = $theme;

        setcookie('bg_color', $bg_color, time() + 30 * 24 * 3600, '/');

        header('Location: dashboard.php');
        exit;
    }
}

$saved_username = $_SESSION['username'] ?? '';
$saved_theme    = $_SESSION['theme']    ?? 'dark';
$saved_color    = $_COOKIE['bg_color']  ?? '#1a1a2e';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Налаштування · PersonaBoard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;800&family=Fira+Code:wght@300;400&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink:    #0d0d0d;
            --paper:  #f5f0e8;
            --accent: #ff4d00;
            --muted:  #888;
            --border: #0d0d0d;
            --radius: 0px;
            --mono:   'Fira Code', monospace;
            --sans:   'Syne', sans-serif;
        }

        body {
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow-x: hidden;
        }

        /* Сітка на фоні */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                    linear-gradient(rgba(13,13,13,.06) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(13,13,13,.06) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .card {
            background: var(--paper);
            border: 2px solid var(--border);
            width: 100%;
            max-width: 520px;
            padding: 3rem;
            position: relative;
            box-shadow: 6px 6px 0 var(--ink);
            animation: slideUp .5s cubic-bezier(.16,1,.3,1) both;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }


        h1 {
            font-size: 2.4rem;
            font-weight: 800;
            line-height: 1;
            margin-bottom: .4rem;
        }

        .error-box {
            border: 2px solid var(--accent);
            background: #fff0ec;
            padding: .75rem 1rem;
            margin-bottom: 1.5rem;
            font-size: .8rem;
            color: var(--accent);
        }

        .field { margin-bottom: 1.6rem; }

        label {
            display: block;
            font-weight: 600;
            font-size: .8rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            margin-bottom: .5rem;
        }

        input[type="text"] {
            width: 100%;
            border: 2px solid var(--ink);
            background: transparent;
            font-size: .95rem;
            padding: .7rem .9rem;
            outline: none;
            transition: box-shadow .15s;
        }

        input[type="text"]:focus {
            box-shadow: 4px 4px 0 var(--ink);
        }

        /* Колір */
        .color-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        input[type="color"] {
            width: 52px;
            height: 52px;
            border: 2px solid var(--ink);
            padding: 2px;
            cursor: pointer;
            background: none;
        }

        .color-hint {
            font-size: .75rem;
            color: var(--muted);
        }

        /* Тема — кастомні кнопки */
        .theme-toggle {
            display: flex;
            border: 2px solid var(--ink);
            overflow: hidden;
        }

        .theme-toggle input { display: none; }

        .theme-toggle label {
            flex: 1;
            text-align: center;
            padding: .65rem;
            cursor: pointer;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 0;
            transition: background .15s, color .15s;
            border: none;
            font-weight: 600;
        }

        .theme-toggle input:checked + label {
            background: var(--ink);
            color: var(--paper);
        }

        /* Роздільник між кнопками теми */
        .theme-toggle label:first-of-type {
            border-right: 2px solid var(--ink);
        }

        .btn-submit {
            width: 100%;
            margin-top: 2rem;
            padding: .9rem;
            background: var(--accent);
            color: #fff;
            border: 2px solid var(--ink);
            font-size: 1rem;
            font-weight: 800;
            letter-spacing: .04em;
            text-transform: uppercase;
            cursor: pointer;
            box-shadow: 4px 4px 0 var(--ink);
            transition: box-shadow .1s, transform .1s;
        }

        .btn-submit:hover {
            box-shadow: 2px 2px 0 var(--ink);
            transform: translate(2px, 2px);
        }

        .btn-submit:active {
            box-shadow: 0 0 0 var(--ink);
            transform: translate(4px, 4px);
        }

        /* Кут-декор */
        .card::after {
            content: '◆';
            position: absolute;
            top: 1.2rem;
            right: 1.2rem;
            font-size: 1.2rem;
            color: var(--accent);
        }
    </style>
</head>
<body>

<div class="card">
    <h1>Ваш<br>профіль</h1>

    <?php if (!empty($error)): ?>
        <div class="error-box">⚠ <?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="field">
            <label for="username">Ім'я користувача</label>
            <input
                type="text"
                id="username"
                name="username"
                placeholder="введіть ваше ім'я…"
                value="<?= htmlspecialchars($saved_username) ?>"
                autocomplete="off"
            >
        </div>

        <div class="field">
            <label>Улюблений колір фону</label>
            <div class="color-row">
                <span class="color-hint">обраний колір збережеться на 30 днів</span>
            </div>
        </div>

        <div class="field">
            <label>Режим теми</label>
            <div class="theme-toggle">
                <input
                    type="radio"
                    id="light"
                    name="theme"
                    value="light"
                    <?= $saved_theme === 'light' ? 'checked' : '' ?>
                >
                <label for="light">☀ Світла</label>

                <input
                    type="radio"
                    id="dark"
                    name="theme"
                    value="dark"
                    <?= $saved_theme === 'dark'  ? 'checked' : '' ?>
                >
                <label for="dark">◑ Темна</label>
            </div>
        </div>

        <button type="submit" class="btn-submit">Зберегти і продовжити →</button>
    </form>
</div>

</body>
</html>
