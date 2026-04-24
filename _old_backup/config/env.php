<?php
/**
 * Environment File Loader
 * Reads .env file and loads variables into $_ENV and getenv()
 */

function loadEnv($path) {
    if (!file_exists($path)) {
        die("<b>Error:</b> .env file not found at: " . htmlspecialchars($path) . 
            "<br>Copy <code>.env.example</code> to <code>.env</code> and configure your settings.");
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    foreach ($lines as $line) {
        // Skip comments
        $line = trim($line);
        if (empty($line) || $line[0] === '#') {
            continue;
        }

        // Parse KEY=VALUE
        if (strpos($line, '=') === false) {
            continue;
        }

        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);

        // Remove surrounding quotes
        if (strlen($value) >= 2) {
            if (($value[0] === '"' && substr($value, -1) === '"') ||
                ($value[0] === "'" && substr($value, -1) === "'")) {
                $value = substr($value, 1, -1);
            }
        }

        // Convert boolean-like strings
        if (strtolower($value) === 'true') $value = true;
        elseif (strtolower($value) === 'false') $value = false;
        elseif (strtolower($value) === 'null') $value = null;

        // Set in environment
        $_ENV[$key] = $value;
        putenv("$key=$value");
    }
}

/**
 * Get environment variable with default fallback
 */
function env($key, $default = null) {
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

// Auto-load .env from project root
loadEnv(__DIR__ . '/../.env');
