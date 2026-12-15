<?php
// Load project settings from the .env file in the project root.
// Existing server environment variables take priority over values in .env.

function loadProjectEnv($filePath)
{
  if (!is_file($filePath) || !is_readable($filePath)) {
    return;
  }

  $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  if ($lines === false) {
    return;
  }

  foreach ($lines as $line) {
    $line = trim($line);

    if ($line === '' || strpos($line, '#') === 0 || strpos($line, '=') === false) {
      continue;
    }

    list($name, $value) = explode('=', $line, 2);
    $name = trim($name);
    $value = trim($value);

    if (!preg_match('/^[A-Z_][A-Z0-9_]*$/i', $name)) {
      continue;
    }

    // Remove one matching pair of surrounding quotes, if present.
    if (strlen($value) >= 2) {
      $first = substr($value, 0, 1);
      $last = substr($value, -1);
      if (($first === '"' && $last === '"') || ($first === "'" && $last === "'")) {
        $value = substr($value, 1, -1);
      }
    }

    // Do not overwrite values already supplied by the server environment.
    if (getenv($name) === false) {
      putenv($name . '=' . $value);
      $_ENV[$name] = $value;
    }
  }
}

function appEnv($name, $default = '')
{
  $value = getenv($name);
  return $value === false ? $default : $value;
}

function appEnvBool($name, $default = false)
{
  $value = appEnv($name, $default ? 'true' : 'false');
  $parsed = filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
  return $parsed === null ? $default : $parsed;
}

loadProjectEnv(dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env');
