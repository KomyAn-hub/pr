<?php
#[Attribute(Attribute::TARGET_FUNCTION | Attribute::TARGET_METHOD)]
class OnlyAdults
{
    public function log(string $functionName): void
    {
        $timestamp = date('Y-m-d H:i:s');
        $logEntry = "[{$timestamp}] Функція '{$functionName}' позначена #[OnlyAdults] була викликана.\n";

        file_put_contents(__DIR__ . '/adults_log.txt', $logEntry, FILE_APPEND);

        echo "<!-- LOG: {$logEntry} -->\n";
    }
}

$users = [
    ['name' => 'Олександр Коваль',    'age' => 25, 'email' => 'oleksandr@example.com'],
    ['name' => 'Марія',                'age' => 16, 'email' => 'maria@example.com'],
    ['name' => 'Іван Петренко',        'age' => 30, 'email' => 'ivan@example.com'],
    ['name' => 'Анна Сидоренко',       'age' => 17, 'email' => 'anna@example.com'],
    ['name' => 'Дмитро',               'age' => 22, 'email' => 'dmytro@example.com'],
    ['name' => 'Катерина Бондаренко',  'age' => 19, 'email' => 'kateryna@example.com'],
    ['name' => 'Юрій Шевченко',        'age' => 15, 'email' => 'yurii@example.com'],
    ['name' => 'Наталія Мельник',      'age' => 28, 'email' => 'nataliia@example.com'],
    ['name' => 'Олег Кравченко',       'age' => 18, 'email' => 'oleh@example.com'],
    ['name' => 'Вікторія Лисенко',     'age' => 14, 'email' => 'viktoriia@example.com'],
    ['name' => 'Сергій',               'age' => 35, 'email' => 'serhii@example.com'],
    ['name' => 'Тетяна Поліщук',       'age' => 21, 'email' => 'tetiana@example.com'],
];

#[OnlyAdults]
function filterAdults(array $users): array
{
    $reflection = new ReflectionFunction(__FUNCTION__);
    $attributes = $reflection->getAttributes(OnlyAdults::class);
    foreach ($attributes as $attr) {
        $attr->newInstance()->log(__FUNCTION__);
    }

    return array_values(array_filter($users, fn($user) => $user['age'] >= 18));
}

function compareByNameLength(array $a, array $b): int
{
    return mb_strlen($a['name']) <=> mb_strlen($b['name']);
}

$adults = filterAdults($users);
usort($adults, 'compareByNameLength');

?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <title>Варіант 1 — Користувачі (18+)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f4f8;
            padding: 30px;
            color: #333;
        }
        h1 { color: #2c3e50; margin-bottom: 6px; }
        p.subtitle { color: #666; margin-top: 0; margin-bottom: 20px; font-size: 14px; }

        table {
            border-collapse: collapse;
            width: 100%;
            max-width: 700px;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            border-radius: 8px;
            overflow: hidden;
        }
        thead {
            background: #3498db;
            color: #fff;
        }
        thead th {
            padding: 12px 16px;
            text-align: left;
            font-size: 14px;
            letter-spacing: 0.5px;
        }
        tbody tr:nth-child(even) { background: #f7fbff; }
        tbody tr:hover { background: #eaf4fb; }
        tbody td {
            padding: 10px 16px;
            font-size: 14px;
            border-bottom: 1px solid #e0e0e0;
        }
        .len-badge {
            display: inline-block;
            background: #ecf0f1;
            color: #555;
            border-radius: 12px;
            padding: 2px 8px;
            font-size: 12px;
            margin-left: 6px;
        }
        .log-info {
            margin-top: 20px;
            max-width: 700px;
            background: #fff8e1;
            border-left: 4px solid #f39c12;
            padding: 12px 16px;
            font-size: 13px;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h1>👥 Користувачі віком 18+</h1>
<p class="subtitle">
    Відфільтровано: <strong><?= count($adults) ?></strong> з <?= count($users) ?> &nbsp;|&nbsp;
    Сортування: за зростанням довжини імені
</p>

<table>
    <thead>
        <tr>
            <th>#</th>
            <th>Ім'я</th>
            <th>Вік</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($adults as $i => $user): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td>
                <?= htmlspecialchars($user['name']) ?>
                <span class="len-badge"><?= mb_strlen($user['name']) ?> симв.</span>
            </td>
            <td><?= $user['age'] ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="log-info">
    📋 <strong>Логування #[OnlyAdults]:</strong>
    Виклик функції <code>filterAdults()</code> зафіксовано у файлі <code>adults_log.txt</code>
    (також видно в HTML-коментарі сторінки).
</div>

</body>
</html>

