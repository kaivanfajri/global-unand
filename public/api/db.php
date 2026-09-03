<?php
function getEnvValues($filePath)
{
    $env = [];
    if (!file_exists($filePath)) {
        throw new Exception("The .env file does not exist.");
    }

    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        if (substr($value, 0, 1) === '"' && substr($value, -1) === '"') {
            $value = substr($value, 1, -1);
        } elseif (substr($value, 0, 1) === "'" && substr($value, -1) === "'") {
            $value = substr($value, 1, -1);
        }

        $env[$key] = $value;
    }

    return $env;
}

function getDatabaseConfig($envValues)
{
    $dbConfig = [
        'DB_CONNECTION' => $envValues['DB_CONNECTION'] ?? null,
        'DB_HOST' => $envValues['DB_HOST'] ?? null,
        'DB_PORT' => $envValues['DB_PORT'] ?? null,
        'DB_DATABASE' => $envValues['DB_DATABASE'] ?? null,
        'DB_USERNAME' => $envValues['DB_USERNAME'] ?? null,
        'DB_PASSWORD' => $envValues['DB_PASSWORD'] ?? null,
    ];

    return $dbConfig;
}

function doConnect($index = 0)
{
    try {
        $sub = [
            '../../.env',
            '../../sub-wcu/.env',
            '../../sub-alumni/.env',
            '../../sub-inovasi/.env',
            '../../sub-kerjasama/.env',
            '../../sub-sdgs/.env',
        ];

        $envValues = getEnvValues($sub[$index]);
        $dbConfig = getDatabaseConfig($envValues);

        return mysqli_connect($dbConfig['DB_HOST'], $dbConfig['DB_USERNAME'], $dbConfig['DB_PASSWORD'], $dbConfig['DB_DATABASE']);
    } catch (Exception $e) {
        echo "Error: " . $e->getMessage();
    }
}
