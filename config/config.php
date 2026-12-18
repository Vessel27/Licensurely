<?php

$envFile = dirname(__DIR__) . '/.env';
if (is_file($envFile)) {
    $envValues = parse_ini_file($envFile, false, INI_SCANNER_RAW);
    if ($envValues === false) {
        throw new RuntimeException('Unable to parse the application .env file.');
    }

    foreach ($envValues as $key => $value) {
        if (getenv($key) === false) {
            putenv($key . '=' . $value);
        }
    }
}

$scriptDirectory = rawurldecode(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')));
$basePath = $scriptDirectory === '/'
    ? ''
    : '/' . implode('/', array_map('rawurlencode', explode('/', trim($scriptDirectory, '/'))));

return [
    'app_name' => getenv('APP_NAME') ?: 'Licensure Review',
    'environment' => getenv('APP_ENV') ?: 'production',
    'base_url' => rtrim(getenv('APP_URL') ?: $basePath, '/'),
    'db' => [
        'host' => getenv('DB_HOST') ?: '127.0.0.1',
        'port' => getenv('DB_PORT') ?: '3306',
        'name' => getenv('DB_NAME') ?: 'licensure_reviewer',
        'user' => getenv('DB_USER') ?: 'root',
        'password' => getenv('DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
];
