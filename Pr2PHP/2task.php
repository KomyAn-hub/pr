<?php
#[Attribute(Attribute::TARGET_FUNCTION | Attribute::TARGET_METHOD)]
class ValidatePassword
{
    public function logFailure(string $functionName, int $failCount): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] #[ValidatePassword] у '{$functionName}': невдалих спроб = {$failCount}\n";
        file_put_contents(__DIR__ . '/password_log.txt', $logEntry, FILE_APPEND);
    }
}

$failedAttempts = 0;

#[ValidatePassword]
function isStrongPassword(string $password): bool
{
    $hasUpper  = (bool) preg_match('/[A-Z]/', $password);
    $hasDigit  = (bool) preg_match('/[0-9]/', $password);
    $hasLength = mb_strlen($password) >= 8;
    return $hasUpper && $hasDigit && $hasLength;
}
function generatePassword(int $length, callable $validator): ?string
{
    global $failedAttempts;

    $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*';
    $maxTries = 100;

    for ($i = 0; $i < $maxTries; $i++) {
        $password = '';
        for ($j = 0; $j < $length; $j++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }

        if ($validator($password)) {
            return $password;
        }
        $failedAttempts++;
    }
    return null;
}

function generatePasswords(int $count, int $length, callable $validator): array
{
    global $failedAttempts;
    $failedAttempts = 0;

    $passwords = [];
    for ($i = 0; $i < $count; $i++) {
        $pwd = generatePassword($length, $validator);
        if ($pwd !== null) {
            $passwords[] = $pwd;
        }
    }

    // Логування через Reflection API
    $reflection = new ReflectionFunction('isStrongPassword');
    $attributes = $reflection->getAttributes(ValidatePassword::class);
    foreach ($attributes as $attr) {
        $attr->newInstance()->logFailure('isStrongPassword', $failedAttempts);
    }

    return $passwords;
}

$count    = 5;
$length   = 12;
$passwords = [];
$error    = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $count  = max(1, min(50, (int)($_POST['count']  ?? 5)));
    $length = max(8, min(64, (int)($_POST['length'] ?? 12)));
    $passwords = generatePasswords($count, $length, 'isStrongPassword');
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Варіант 2 — Генератор паролів</title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 30px;
            color: #333;
        }
        h1 { color: #2c3e50; margin-bottom: 6px; }
        p.subtitle { color: #666; margin-top: 0; margin-bottom: 24px; font-size: 14px; }

        /* Форма */
        form {
            background: #fff;
            padding: 24px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            max-width: 480px;
            margin-bottom: 30px;
        }
        .form-row {
            display: flex;
            gap: 16px;
            align-items: flex-end;
            flex-wrap: wrap;
        }
        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            min-width: 120px;
        }
        label { font-size: 13px; font-weight: bold; color: #555; }
        input[type="number"] {
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            width: 100%;
        }
        input[type="number"]:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52,152,219,0.15);
        }
        button[type="submit"] {
            padding: 9px 24px;
            background: #2ecc71;
            color: #fff;
            border: none;
            border-radius: 6px;
            font-size: 15px;
            cursor: pointer;
            font-weight: bold;
            transition: background 0.2s;
            white-space: nowrap;
        }
        button[type="submit"]:hover { background: #27ae60; }

        /* Таблиця паролів */
        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 540px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-radius: 8px;
            overflow: hidden;
        }
        thead { background: #2ecc71; color: #fff; }
        thead th { padding: 11px 16px; text-align: left; font-size: 14px; }
        tbody tr:nth-child(even) { background: #f4fdf7; }
        tbody tr:hover { background: #e8f8ef; }
        tbody td {
            padding: 9px 16px;
            font-size: 14px;
            border-bottom: 1px solid #e8e8e8;
        }
        .pwd-cell {
            font-family: 'Courier New', monospace;
            letter-spacing: 0.5px;
            font-size: 15px;
        }
        .copy-btn {
            background: none;
            border: 1px solid #bbb;
            border-radius: 4px;
            padding: 2px 8px;
            cursor: pointer;
            font-size: 12px;
            color: #555;
            transition: all 0.15s;
        }
        .copy-btn:hover { background: #f0f0f0; border-color: #888; }

        /* Критерії */
        .criteria {
            margin-top: 20px;
            max-width: 540px;
            background: #eaf4fb;
            border-left: 4px solid #3498db;
            padding: 12px 16px;
            font-size: 13px;
            border-radius: 4px;
        }
        .criteria ul { margin: 6px 0 0 0; padding-left: 18px; }
        .criteria li { margin-bottom: 4px; }

        .log-info {
            margin-top: 16px;
            max-width: 540px;
            background: #fff8e1;
            border-left: 4px solid #f39c12;
            padding: 12px 16px;
            font-size: 13px;
            border-radius: 4px;
        }
        .attempts-badge {
            display: inline-block;
            background: #e74c3c;
            color: #fff;
            border-radius: 10px;
            padding: 1px 8px;
            font-size: 12px;
            font-weight: bold;
        }
    </style>
</head>
<body>

<h1>🔐 Генератор безпечних паролів</h1>
<p class="subtitle">Паролі перевіряються callback-функцією <code>isStrongPassword()</code> з атрибутом <code>#[ValidatePassword]</code></p>

<form method="POST">
    <div class="form-row">
        <div class="form-group">
            <label for="count">Кількість паролів</label>
            <input type="number" id="count" name="count"
                   min="1" max="50"
                   value="<?= htmlspecialchars((string)$count) ?>">
        </div>
        <div class="form-group">
            <label for="length">Довжина паролю</label>
            <input type="number" id="length" name="length"
                   min="8" max="64"
                   value="<?= htmlspecialchars((string)$length) ?>">
        </div>
        <button type="submit">⚙️ Генерувати</button>
    </div>
</form>

<?php if (!empty($passwords)): ?>
<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Пароль</th>
            <th>Довжина</th>
            <th>Копіювати</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($passwords as $i => $pwd): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td class="pwd-cell" id="pwd-<?= $i ?>"><?= htmlspecialchars($pwd) ?></td>
            <td><?= mb_strlen($pwd) ?></td>
            <td>
                <button class="copy-btn" onclick="copyPwd(<?= $i ?>)">📋 Копія</button>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="log-info">
    📋 <strong>Логування #[ValidatePassword]:</strong>
    Під час генерації було <span class="attempts-badge"><?= $failedAttempts ?></span>
    невдалих спроб. Деталі записано у <code>password_log.txt</code>.
</div>
<?php endif; ?>

<div class="criteria">
    <strong>🛡 Критерії сильного паролю:</strong>
    <ul>
        <li>Мінімальна довжина — <strong>8 символів</strong></li>
        <li>Хоча б одна <strong>велика літера</strong> (A–Z)</li>
        <li>Хоча б одна <strong>цифра</strong> (0–9)</li>
    </ul>
</div>

<script>
function copyPwd(i) {
    const el = document.getElementById('pwd-' + i);
    navigator.clipboard.writeText(el.textContent).then(() => {
        const btn = el.closest('tr').querySelector('.copy-btn');
        btn.textContent = '✅ Скопійовано';
        setTimeout(() => btn.textContent = '📋 Копія', 1500);
    });
}
</script>

</body>
</html>
