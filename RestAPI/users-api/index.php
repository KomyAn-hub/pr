<?php

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

define('DATA_FILE', __DIR__ . '/users.json');


function readUsers(): array
{
    if (!file_exists(DATA_FILE)) {
        return [];
    }
    $json = file_get_contents(DATA_FILE);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}
function writeUsers(array $users): void
{
    file_put_contents(DATA_FILE, json_encode(array_values($users), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

function respond(int $statusCode, mixed $data): void
{
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

function getRequestBody(): array
{
    $raw = file_get_contents('php://input');
    if (empty($raw)) {
        return [];
    }
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function generateId(array $users): int
{
    if (empty($users)) {
        return 1;
    }
    $ids = array_column($users, 'id');
    return max($ids) + 1;
}

function findUserById(array $users, int $id): array
{
    foreach ($users as $index => $user) {
        if ((int)$user['id'] === $id) {
            return [$index, $user];
        }
    }
    return [null, null];
}

function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

$method = $_SERVER['REQUEST_METHOD'];
$requestUri = $_SERVER['REQUEST_URI'];

$path = parse_url($requestUri, PHP_URL_PATH);
$path = rtrim($path, '/');

$pattern = '#^(?:/index\.php)?/users(?:/(\d+))?$#';

if (!preg_match($pattern, $path, $matches)) {
    respond(404, ['error' => 'Маршрут не знайдено. Доступний маршрут: /users або /users/{id}']);
}

$id = isset($matches[1]) ? (int)$matches[1] : null;

if ($method === 'GET' && $id === null) {
    $users = readUsers();
    respond(200, $users);
}

if ($method === 'GET' && $id !== null) {
    $users = readUsers();
    [, $user] = findUserById($users, $id);

    if ($user === null) {
        respond(404, ['error' => "Користувача з ID $id не знайдено"]);
    }

    respond(200, $user);
}

if ($method === 'POST' && $id === null) {
    $body = getRequestBody();

    if (empty($body['name']) || empty($body['email'])) {
        respond(400, ['error' => 'Поля name та email є обов\'язковими']);
    }

    $name = trim($body['name']);
    $email = trim($body['email']);

    if (empty($name)) {
        respond(400, ['error' => 'Поле name не може бути порожнім']);
    }

    if (!isValidEmail($email)) {
        respond(400, ['error' => 'Невалідний формат email']);
    }

    $users = readUsers();

    $existingEmails = array_column($users, 'email');
    if (in_array($email, $existingEmails, true)) {
        respond(409, ['error' => 'Користувач з таким email вже існує']);
    }

    $newUser = [
        'id' => generateId($users),
        'name' => $name,
        'email' => $email,
    ];

    $users[] = $newUser;
    writeUsers($users);

    respond(201, $newUser);
}

if ($method === 'PUT' && $id !== null) {
    $body = getRequestBody();

    if (empty($body)) {
        respond(400, ['error' => 'Тіло запиту порожнє або не є валідним JSON']);
    }

    $users = readUsers();
    [$index, $user] = findUserById($users, $id);

    if ($index === null) {
        respond(404, ['error' => "Користувача з ID $id не знайдено"]);
    }

    if (isset($body['name'])) {
        $name = trim($body['name']);
        if (empty($name)) {
            respond(400, ['error' => 'Поле name не може бути порожнім']);
        }
        $user['name'] = $name;
    }

    if (isset($body['email'])) {
        $email = trim($body['email']);
        if (!isValidEmail($email)) {
            respond(400, ['error' => 'Невалідний формат email']);
        }
        foreach ($users as $i => $u) {
            if ($i !== $index && $u['email'] === $email) {
                respond(409, ['error' => 'Користувач з таким email вже існує']);
            }
        }
        $user['email'] = $email;
    }

    $users[$index] = $user;
    writeUsers($users);

    respond(200, $user);
}

if ($method === 'DELETE' && $id !== null) {
    $users = readUsers();
    [$index,] = findUserById($users, $id);

    if ($index === null) {
        respond(404, ['error' => "Користувача з ID $id не знайдено"]);
    }

    array_splice($users, $index, 1);
    writeUsers($users);

    respond(200, ['message' => "Користувача з ID $id успішно видалено"]);
}

respond(405, ['error' => "Метод $method не підтримується для цього маршруту"]);