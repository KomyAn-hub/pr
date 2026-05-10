<?php

$errors  = [];
$old     = [];
$success = false;
$result  = [];

$allowed_genders = ['Чоловіча', 'Жіноча', 'Інша', 'Не вказую'];
$allowed_hobbies = ['Музика','Спорт','Читання','Подорожі','Кулінарія','Ігри','Малювання','Програмування'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name   = trim(htmlspecialchars($_POST['name']   ?? '', ENT_QUOTES, 'UTF-8'));
    $age    = trim(htmlspecialchars($_POST['age']    ?? '', ENT_QUOTES, 'UTF-8'));
    $gender = trim(htmlspecialchars($_POST['gender'] ?? '', ENT_QUOTES, 'UTF-8'));
    $bio    = trim(htmlspecialchars($_POST['bio']    ?? '', ENT_QUOTES, 'UTF-8'));

    $raw_hobbies = $_POST['hobbies'] ?? [];
    $hobbies = [];
    if (is_array($raw_hobbies)) {
        foreach ($raw_hobbies as $h) {
            $h = trim(htmlspecialchars($h, ENT_QUOTES, 'UTF-8'));
            if (in_array($h, $allowed_hobbies, true)) {
                $hobbies[] = $h;
            }
        }
    }

    $old = compact('name', 'age', 'gender', 'bio', 'hobbies');

    if ($name === '') {
        $errors['name'] = "Ім'я є обов'язковим полем.";
    } elseif (mb_strlen($name) < 2) {
        $errors['name'] = "Ім'я має містити щонайменше 2 символи.";
    } elseif (mb_strlen($name) > 60) {
        $errors['name'] = "Ім'я не може перевищувати 60 символів.";
    }

    if ($age === '') {
        $errors['age'] = 'Вік є обов\'язковим полем.';
    } elseif (!ctype_digit($age)) {
        $errors['age'] = 'Вік повинен бути цілим числом.';
    } elseif ((int)$age < 10 || (int)$age > 100) {
        $errors['age'] = 'Вік має бути від 10 до 100 років.';
    }

    if ($gender === '' || !in_array($gender, $allowed_genders, true)) {
        $errors['gender'] = 'Будь ласка, оберіть стать.';
    }

    if (empty($hobbies)) {
        $errors['hobbies'] = 'Оберіть хоча б одне хобі.';
    }

    if ($bio !== '' && mb_strlen($bio) < 10) {
        $errors['bio'] = 'Опис має бути не менше 10 символів або залиште поле порожнім.';
    } elseif (mb_strlen($bio) > 500) {
        $errors['bio'] = 'Опис не може перевищувати 500 символів.';
    }

    if (empty($errors)) {
        $success = true;
        $result  = [
            'name'    => $name,
            'age'     => (int)$age,
            'gender'  => $gender,
            'hobbies' => $hobbies,
            'bio'     => $bio,
        ];
    }
}

function old(string $key, $default = ''): string {
    global $old;
    $v = $old[$key] ?? $default;
    return is_string($v) ? $v : $default;
}

function isChecked(string $value): string {
    global $old;
    return (!empty($old['hobbies']) && in_array($value, $old['hobbies'], true)) ? 'checked' : '';
}

function isSelected(string $value): string {
    return old('gender') === $value ? 'checked' : '';
}

function err(string $key): string {
    global $errors;
    if (!isset($errors[$key])) return '';
    return '<p class="error-msg"><span>⚠</span>' . $errors[$key] . '</p>';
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
<title>Анкета користувача</title>
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;700;900&family=Syne:wght@400;600&display=swap" rel="stylesheet">
<style>
  :root {
    --bg:#0d0d0f; --surface:#16161a; --border:#2a2a32;
    --accent:#c8f53e; --accent2:#7c5cfc;
    --text:#e8e8ee; --muted:#6b6b7e;
    --error:#ff4d6d; --success:#3effa3;
    --input-bg:#1c1c22;
  }
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  body{background:var(--bg);color:var(--text);font-family:'Syne',sans-serif;
    min-height:100vh;display:flex;align-items:center;justify-content:center;
    padding:2rem 1rem;position:relative;overflow-x:hidden}
  body::before{content:'';position:fixed;top:-30%;right:-20%;width:600px;height:600px;
    background:radial-gradient(circle,rgba(124,92,252,.12) 0%,transparent 70%);pointer-events:none}
  body::after{content:'';position:fixed;bottom:-20%;left:-10%;width:500px;height:500px;
    background:radial-gradient(circle,rgba(200,245,62,.07) 0%,transparent 70%);pointer-events:none}

  .wrapper{width:100%;max-width:600px;position:relative;z-index:1}

  .header{margin-bottom:2.5rem}
  h1{font-family:'Unbounded',sans-serif;font-size:clamp(1.8rem,5vw,2.8rem);
    font-weight:900;line-height:1.1;letter-spacing:-.02em}
  h1 span{color:var(--accent)}

  .card{background:var(--surface);border:1px solid var(--border);border-radius:20px;
    padding:2.5rem;position:relative;overflow:hidden}
  .card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;
    background:linear-gradient(90deg,var(--accent2),var(--accent))}

  .field{margin-bottom:1.75rem}
  label.field-label{display:block;font-size:.78rem;font-weight:600;letter-spacing:.1em;
    text-transform:uppercase;color:var(--muted);margin-bottom:.6rem}
  .req{color:var(--error);margin-left:2px}

  input[type=text],input[type=number],textarea{
    width:100%;background:var(--input-bg);border:1px solid var(--border);
    border-radius:10px;color:var(--text);font-family:'Syne',sans-serif;
    font-size:1rem;padding:.85rem 1.1rem;outline:none;
    transition:border-color .2s,box-shadow .2s;appearance:none}
  textarea{resize:vertical;min-height:110px;line-height:1.6}

  .error-msg{margin-top:.45rem;font-size:.8rem;color:var(--error);
    display:flex;align-items:center;gap:.35rem}
  .error-msg span{font-size:.7rem}

  /* Radio */
  .radio-group{display:flex;gap:.75rem;flex-wrap:wrap}
  .radio-label{display:flex;align-items:center;gap:.5rem;cursor:pointer;
    padding:.6rem 1.1rem;border:1px solid var(--border);border-radius:50px;
    font-size:.9rem;color:var(--text);transition:all .2s;user-select:none}
  .radio-label:hover{border-color:var(--accent2)}
  .radio-label input{width:16px;height:16px;accent-color:var(--accent2);cursor:pointer}
  .radio-label:has(input:checked){border-color:var(--accent2);background:rgba(124,92,252,.1)}
  .radio-label:has(input:checked) span{color:var(--accent)}

  /* Checkboxes */
  .checkbox-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(150px,1fr));gap:.6rem}
  .checkbox-label{display:flex;align-items:center;gap:.5rem;cursor:pointer;
    padding:.55rem .9rem;border:1px solid var(--border);border-radius:8px;
    font-size:.88rem;color:var(--text);transition:all .2s;user-select:none}
  .checkbox-label:hover{border-color:var(--accent)}
  .checkbox-label:has(input:checked){border-color:var(--accent);background:rgba(200,245,62,.08);color:var(--accent)}
  .checkbox-label input{width:15px;height:15px;accent-color:var(--accent);cursor:pointer;flex-shrink:0}

  /* Submit */
  .submit-btn{width:100%;margin-top:.5rem;padding:1rem;background:var(--accent);
    color:#0d0d0f;font-family:'Unbounded',sans-serif;font-size:.85rem;font-weight:700;
    letter-spacing:.08em;text-transform:uppercase;border:none;border-radius:12px;
    cursor:pointer;transition:transform .15s,box-shadow .2s}
  .submit-btn:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(200,245,62,.25)}
  .submit-btn:active{transform:translateY(0)}

  /* Char count */
  .char-count{text-align:right;font-size:.75rem;color:var(--muted);margin-top:.35rem}

  /* Error summary banner */
  .error-banner{background:rgba(255,77,109,.1);border:1px solid rgba(255,77,109,.35);
    border-radius:12px;padding:1rem 1.25rem;margin-bottom:1.75rem;
    font-size:.85rem;color:var(--error);display:flex;gap:.6rem;align-items:flex-start}
  .error-banner strong{display:block;margin-bottom:.25rem}

  /* Success */
  .success-card{background:var(--surface);border:1px solid rgba(62,255,163,.3);
    border-radius:20px;padding:3rem 2.5rem;text-align:center;position:relative;overflow:hidden}
  .success-card::before{content:'';position:absolute;top:0;left:0;right:0;height:3px;
    background:linear-gradient(90deg,var(--success),var(--accent))}
  .success-icon{width:72px;height:72px;background:rgba(62,255,163,.1);border:2px solid var(--success);
    border-radius:50%;display:flex;align-items:center;justify-content:center;
    font-size:2rem;margin:0 auto 1.5rem;
    animation:popIn .4s cubic-bezier(.175,.885,.32,1.275)}
  @keyframes popIn{from{transform:scale(0);opacity:0}to{transform:scale(1);opacity:1}}
  .success-title{font-family:'Unbounded',sans-serif;font-size:1.5rem;font-weight:700;
    margin-bottom:.75rem;color:var(--success)}
  .success-data{margin-top:1.5rem;text-align:left;background:var(--input-bg);
    border:1px solid var(--border);border-radius:12px;padding:1.25rem;
    font-size:.9rem;line-height:1.9}
  .success-data strong{color:var(--accent);font-weight:600}
  .hobby-tag{display:inline-block;background:rgba(200,245,62,.12);color:var(--accent);
    padding:2px 10px;border-radius:4px;font-size:.82rem;margin:2px}
  .reset-btn{margin-top:1.5rem;padding:.75rem 2rem;background:transparent;color:var(--text);
    font-family:'Syne',sans-serif;font-size:.9rem;border:1px solid var(--border);
    border-radius:50px;cursor:pointer;text-decoration:none;display:inline-block;
    transition:border-color .2s,color .2s}
  .reset-btn:hover{border-color:var(--accent2);color:var(--accent2)}
</style>
</head>
<body>
<div class="wrapper">

  <div class="header">
    <h1>Анкета<br><span>користувача</span></h1>
  </div>

<?php if ($success): ?>
  <!-- ── SUCCESS ── -->
  <div class="success-card">
    <div class="success-icon">✓</div>
    <div class="success-title">Анкету надіслано!</div>
    <p style="color:var(--muted);font-size:.9rem">Дані успішно отримано та безпечно відображено нижче</p>
    <div class="success-data">
      <div><strong>Ім'я:</strong> <?= $result['name'] ?></div>
      <div><strong>Вік:</strong> <?= $result['age'] ?> р.</div>
      <div><strong>Стать:</strong> <?= $result['gender'] ?></div>
      <div><strong>Хобі:</strong>
        <?php foreach ($result['hobbies'] as $h): ?>
          <span class="hobby-tag"><?= $h ?></span>
        <?php endforeach; ?>
      </div>
      <?php if ($result['bio'] !== ''): ?>
      <div><strong>Про себе:</strong> <?= $result['bio'] ?></div>
      <?php endif; ?>
    </div>
    <a href="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" class="reset-btn">← Заповнити ще раз</a>
  </div>

<?php else: ?>
  <!-- ── FORM ── -->
  <div class="card">

    <?php if (!empty($errors)): ?>
    <div class="error-banner">
      <span style="font-size:1.1rem">⚠</span>
      <div>
        <strong>Будь ласка, виправте помилки:</strong>
        <?= implode(' &bull; ', array_values($errors)) ?>
      </div>
    </div>
    <?php endif; ?>

    <form method="POST" action="<?= htmlspecialchars($_SERVER['PHP_SELF']) ?>" novalidate>

      <!-- Ім'я -->
      <div class="field">
        <label class="field-label" for="name">Ім'я <span class="req">*</span></label>
        <input type="text" id="name" name="name"
               class="<?= hasErr('name') ?>"
               value="<?= old('name') ?>"
               placeholder="Введіть ваше ім'я" maxlength="60">
        <?= err('name') ?>
      </div>

      <!-- Вік -->
      <div class="field">
        <label class="field-label" for="age">Вік <span class="req">*</span></label>
        <input type="number" id="age" name="age"
               class="<?= hasErr('age') ?>"
               value="<?= old('age') ?>"
               placeholder="10 – 100" min="10" max="100">
        <?= err('age') ?>
      </div>

      <!-- Стать -->
      <div class="field">
        <label class="field-label">Стать <span class="req">*</span></label>
        <div class="radio-group">
          <?php foreach ($allowed_genders as $g): ?>
          <label class="radio-label">
            <input type="radio" name="gender" value="<?= htmlspecialchars($g) ?>" <?= isSelected($g) ?>>
            <span><?= htmlspecialchars($g) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
        <?= err('gender') ?>
      </div>

      <!-- Хобі -->
      <div class="field">
        <label class="field-label">Хобі <span class="req">*</span></label>
        <div class="checkbox-grid">
          <?php
          $icons = ['Музика'=>'🎵','Спорт'=>'⚽','Читання'=>'📚','Подорожі'=>'✈️',
                    'Кулінарія'=>'🍳','Ігри'=>'🎮','Малювання'=>'🎨','Програмування'=>'💻'];
          foreach ($allowed_hobbies as $h): ?>
          <label class="checkbox-label">
            <input type="checkbox" name="hobbies[]" value="<?= htmlspecialchars($h) ?>" <?= isChecked($h) ?>>
            <span><?= ($icons[$h] ?? '') . ' ' . htmlspecialchars($h) ?></span>
          </label>
          <?php endforeach; ?>
        </div>
        <?= err('hobbies') ?>
      </div>

      <!-- Опис -->
      <div class="field">
        <label class="field-label" for="bio">Короткий опис</label>
        <textarea id="bio" name="bio"
                  class="<?= hasErr('bio') ?>"
                  maxlength="500"
                  placeholder="Розкажіть про себе..."><?= old('bio') ?></textarea>
        <div class="char-count"><span id="bioCount"><?= mb_strlen(old('bio')) ?></span>/500</div>
        <?= err('bio') ?>
      </div>

      <button type="submit" class="submit-btn">Надіслати анкету →</button>
    </form>
  </div>
<?php endif; ?>

</div>
<script>
  const bio = document.getElementById('bio');
  const cnt = document.getElementById('bioCount');
  if (bio && cnt) {
    bio.addEventListener('input', () => { cnt.textContent = bio.value.length; });
  }
</script>
</body>
</html>