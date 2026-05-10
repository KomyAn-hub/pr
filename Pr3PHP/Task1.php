<?php

$errors  = [];
$old     = [];
$success = false;
$result  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name    = trim(htmlspecialchars($_POST['name']    ?? '', ENT_QUOTES, 'UTF-8'));
    $email   = trim(htmlspecialchars($_POST['email']   ?? '', ENT_QUOTES, 'UTF-8'));
    $message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));

    $old = compact('name', 'email', 'message');

    if ($name === '') {
        $errors['name'] = "Ім'я є обов'язковим полем.";
    } elseif (mb_strlen($name) < 2) {
        $errors['name'] = "Ім'я має містити щонайменше 2 символи.";
    } elseif (mb_strlen($name) > 80) {
        $errors['name'] = "Ім'я не може перевищувати 80 символів.";
    }

    // Email — PHP filter + додаткова перевірка домену
    $rawEmail = $_POST['email'] ?? '';
    if ($rawEmail === '') {
        $errors['email'] = 'Email є обов\'язковим полем.';
    } elseif (!filter_var($rawEmail, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Введіть коректну email-адресу (наприклад: user@example.com).';
    } elseif (mb_strlen($rawEmail) > 120) {
        $errors['email'] = 'Email не може перевищувати 120 символів.';
    }

    // Повідомлення
    $rawMessage = $_POST['message'] ?? '';
    $msgLen = mb_strlen(trim($rawMessage));
    if (trim($rawMessage) === '') {
        $errors['message'] = 'Повідомлення є обов\'язковим полем.';
    } elseif ($msgLen < 20) {
        $errors['message'] = "Повідомлення занадто коротке — $msgLen/20 символів.";
    } elseif ($msgLen > 2000) {
        $errors['message'] = 'Повідомлення не може перевищувати 2000 символів.';
    }

    // 3. Успіх
    if (empty($errors)) {
        $success = true;
        $result = [
            'name'    => $name,
            'email'   => htmlspecialchars($rawEmail, ENT_QUOTES, 'UTF-8'),
            'message' => $message,
            'time'    => date('d.m.Y H:i'),
        ];
    }
}

function old(string $key): string {
    global $old;
    return $old[$key] ?? '';
}

function err(string $key): string {
    global $errors;
    if (!isset($errors[$key])) return '';
    return '<p class="error-msg"><span class="err-icon">⚠</span>'
        . $errors[$key] . '</p>';
}

function hasErr(string $key): string {
    global $errors;
    return isset($errors[$key]) ? ' error-field' : '';
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Форма зворотного зв'язку</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#faf8f4; --surface:#fff; --text:#1a1814; --muted:#8a8478;
            --border:#e2ddd5; --accent:#c4531a; --accent-light:#f5ede7;
            --success-bg:#edf7f2; --success:#1a7a4a;
            --error:#c4531a; --shadow:0 2px 20px rgba(0,0,0,.07);
            --input-bg:#faf8f4;
        }
        *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
        body{background:var(--bg);color:var(--text);font-family:'DM Sans',sans-serif;
            font-weight:300;min-height:100vh;display:flex;align-items:center;
            justify-content:center;padding:2.5rem 1rem;
            background-image:
                    radial-gradient(circle at 15% 85%,rgba(196,83,26,.04) 0%,transparent 50%),
                    radial-gradient(circle at 85% 15%,rgba(196,83,26,.03) 0%,transparent 50%)}

        .wrapper{width:100%;max-width:560px}

        /* Header */
        .header{margin-bottom:2.5rem;position:relative;padding-left:1.5rem}
        .header::before{content:'';position:absolute;left:0;top:0;bottom:0;width:3px;
            background:linear-gradient(to bottom,var(--accent),transparent);border-radius:3px}
        .eyebrow{font-size:.72rem;letter-spacing:.25em;text-transform:uppercase;
            color:var(--accent);font-weight:500;margin-bottom:.5rem}
        h1{font-family:'Playfair Display',serif;font-size:clamp(2rem,5vw,3rem);
            font-weight:900;line-height:1.1;letter-spacing:-.01em}
        h1 em{font-style:italic;color:var(--accent)}
        .subtitle{margin-top:.6rem;font-size:.9rem;color:var(--muted);line-height:1.5}

        /* Card */
        .card{background:var(--surface);border-radius:16px;box-shadow:var(--shadow);
            border:1px solid var(--border);padding:2.5rem;position:relative}

        /* Error banner */
        .error-banner{background:#fff5f5;border:1px solid rgba(196,83,26,.3);
            border-radius:10px;padding:1rem 1.2rem;margin-bottom:1.75rem;
            font-size:.84rem;color:var(--error)}
        .error-banner strong{display:block;margin-bottom:.3rem;font-weight:500}

        /* Fields */
        .field{margin-bottom:1.6rem}
        label.field-label{display:block;font-size:.78rem;font-weight:500;
            letter-spacing:.08em;text-transform:uppercase;color:var(--muted);margin-bottom:.5rem}
        .req{color:var(--error);margin-left:2px}

        input[type=text],input[type=email],textarea{
            width:100%;background:var(--input-bg);border:1.5px solid var(--border);
            border-radius:10px;color:var(--text);font-family:'DM Sans',sans-serif;
            font-size:.97rem;font-weight:300;padding:.85rem 1rem;outline:none;
            transition:border-color .2s,box-shadow .2s,background .2s;appearance:none}
        input:focus,textarea:focus{border-color:var(--accent);background:#fff;
            box-shadow:0 0 0 3px rgba(196,83,26,.1)}
        textarea{resize:vertical;min-height:130px;line-height:1.65}

        .error-msg{margin-top:.4rem;font-size:.8rem;color:var(--error);
            display:flex;align-items:center;gap:.35rem}
        .err-icon{font-size:.72rem}

        .field-footer{display:flex;justify-content:flex-end;margin-top:.35rem}
        .char-count{font-size:.75rem;color:var(--muted)}

        /* Submit */
        .submit-btn{width:100%;padding:.95rem 1.5rem;background:var(--accent);color:#fff;
            font-family:'DM Sans',sans-serif;font-size:.9rem;font-weight:500;
            letter-spacing:.05em;border:none;border-radius:10px;cursor:pointer;
            transition:background .2s,transform .15s,box-shadow .2s;
            display:flex;align-items:center;justify-content:center;gap:.5rem;margin-top:.25rem}
        .submit-btn:hover{background:#a8441a;transform:translateY(-1px);
            box-shadow:0 6px 20px rgba(196,83,26,.25)}
        .submit-btn:active{transform:translateY(0)}

        /* Progress bar */
        .progress-bar{height:3px;background:var(--border);border-radius:3px;
            margin-bottom:2rem;overflow:hidden}
        .progress-fill{height:100%;background:linear-gradient(90deg,var(--accent),#e07a40);
            border-radius:3px;transition:width .3s ease}

        /* Success */
        .success-card{background:var(--surface);border-radius:16px;box-shadow:var(--shadow);
            border:1px solid var(--border);padding:3rem 2.5rem;text-align:center;
            animation:fadeUp .4s ease forwards}
        @keyframes fadeUp{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:translateY(0)}}
        .success-badge{width:64px;height:64px;background:var(--success-bg);
            border:2px solid var(--success);border-radius:50%;display:flex;
            align-items:center;justify-content:center;font-size:1.8rem;
            margin:0 auto 1.25rem;
            animation:popIn .5s .1s cubic-bezier(.175,.885,.32,1.275) both}
        @keyframes popIn{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}
        .success-title{font-family:'Playfair Display',serif;font-size:1.7rem;font-weight:700;
            color:var(--success);margin-bottom:.5rem}
        .success-sub{color:var(--muted);font-size:.9rem;margin-bottom:1.75rem}

        .summary{background:#f9f7f4;border:1px solid var(--border);border-radius:12px;padding:1.4rem;text-align:left}
        .summary-row{display:grid;grid-template-columns:90px 1fr;gap:.5rem;
            padding:.55rem 0;border-bottom:1px solid var(--border);
            font-size:.88rem;line-height:1.5;align-items:baseline}
        .summary-row:last-child{border-bottom:none}
        .summary-key{font-weight:500;color:var(--muted);font-size:.78rem;
            text-transform:uppercase;letter-spacing:.05em}
        .summary-val{color:var(--text);word-break:break-word}
        .msg-preview{display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}

        .back-btn{display:inline-block;margin-top:1.25rem;padding:.7rem 1.75rem;
            background:transparent;color:var(--text);font-family:'DM Sans',sans-serif;
            font-size:.88rem;font-weight:500;border:1.5px solid var(--border);
            border-radius:50px;cursor:pointer;text-decoration:none;
            transition:border-color .2s,color .2s}
        .back-btn:hover{border-color:var(--accent);color:var(--accent)}
    </style>
</head>
<body>
<div class="wrapper">

    <div class="header">
        <h1>Зворотний<br><em>зв'язок</em></h1>
        <p class="subtitle">Ваш відгук важливий для нас. Заповніть форму нижче.</p>
    </div>

    <?php if ($success): ?>
        <div class="success-card">
            <div class="success-badge">✓</div>
            <div class="success-title">Повідомлення надіслано!</div>
            <p class="success-sub">Дякуємо за ваш відгук. Ми отримали ваше повідомлення.</p>
            <div class="summary">
                <div class="summary-row">
                    <span class="summary-key">Ім'я</span>
                    <span class="summary-val"><?= $result['name'] ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Email</span>
                    <span class="summary-val"><?= $result['email'] ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Повідомлення</span>
                    <span class="summary-val msg-preview"><?= $result['message'] ?></span>
                </div>
                <div class="summary-row">
                    <span class="summary-key">Надіслано</span>
                    <span class="summary-val"><?= $result['time'] ?></span>
                </div>
            </div>
            <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="back-btn">← Надіслати ще одне</a>
        </div>

    <?php else: ?>
        <!-- ── FORM ── -->
        <div class="card">

            <?php if (!empty($errors)): ?>
                <div class="error-banner">
                    <strong>⚠ Будь ласка, виправте помилки у формі:</strong>
                    <ul style="padding-left:1.1rem;line-height:2">
                        <?php foreach ($errors as $e): ?>
                            <li><?= $e ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php
            $filled = 0;
            if (old('name') !== '') $filled++;
            if (old('email') !== '') $filled++;
            if (mb_strlen(old('message')) >= 20) $filled++;
            $progress = round(($filled / 3) * 100);
            ?>

            <div class="progress-bar">
                <div class="progress-fill" id="progressFill" style="width:<?= $progress ?>%"></div>
            </div>

            <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" novalidate>

                <!-- Ім'я -->
                <div class="field">
                    <label class="field-label" for="name">Ім'я <span class="req">*</span></label>
                    <input type="text" id="name" name="name"
                           class="<?= hasErr('name') ?>"
                           value="<?= old('name') ?>"
                           placeholder="Як вас звати?" maxlength="80" autocomplete="name">
                    <?= err('name') ?>
                </div>

                <!-- Email -->
                <div class="field">
                    <label class="field-label" for="email">Електронна пошта <span class="req">*</span></label>
                    <input type="email" id="email" name="email"
                           class="<?= hasErr('email') ?>"
                           value="<?= old('email') ?>"
                           placeholder="your@email.com" maxlength="120" autocomplete="email">
                    <?= err('email') ?>
                </div>

                <div class="field">
                    <label class="field-label" for="message">Повідомлення <span class="req">*</span> <small style="text-transform:none;letter-spacing:0;font-weight:300;color:var(--muted)">(мін. 20 символів)</small></label>
                    <textarea id="message" name="message"
                              class="<?= hasErr('message') ?>"
                              maxlength="2000"
                              placeholder="Напишіть своє повідомлення..."><?= old('message') ?></textarea>
                    <div class="field-footer">
                        <span class="char-count" id="msgCount"><?= mb_strlen(old('message')) ?>/2000</span>
                    </div>
                    <?= err('message') ?>
                </div>

                <button type="submit" class="submit-btn">
                    Надіслати повідомлення
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M3 8h10M9 4l4 4-4 4" stroke="white" stroke-width="1.5"
                              stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </button>

            </form>
        </div>
    <?php endif; ?>

</div>
<script>
    const msg = document.getElementById('message');
    const cnt = document.getElementById('msgCount');
    const bar = document.getElementById('progressFill');

    function calcProgress() {
        const name  = document.getElementById('name')?.value.trim() || '';
        const email = document.getElementById('email')?.value.trim() || '';
        const m     = msg?.value.trim() || '';
        let done = 0;
        if (name.length >= 2)  done++;
        if (/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(email)) done++;
        if (m.length >= 20)    done++;
        if (bar) bar.style.width = Math.round(done / 3 * 100) + '%';
    }

    if (msg && cnt) {
        msg.addEventListener('input', () => {
            const l = msg.value.length;
            cnt.textContent = l + '/2000';
            cnt.classList.toggle('warn', l > 1800);
            calcProgress();
        });
    }
    ['name','email'].forEach(id => {
        document.getElementById(id)?.addEventListener('input', calcProgress);
    });
</script>
</body>
</html>