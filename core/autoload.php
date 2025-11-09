<?php
spl_autoload_register(function ($class) {
    // App namespace
    $prefixApp = 'App\\';
    $baseDirApp = __DIR__ . '/../app/';
    $lenApp = strlen($prefixApp);

    if (strncmp($prefixApp, $class, $lenApp) === 0) {
        $relative_class = substr($class, $lenApp);
        $file = $baseDirApp . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
        return;
    }

    // Core namespace
    $prefixCore = 'Core\\';
    $baseDirCore = __DIR__ . '/';
    $lenCore = strlen($prefixCore);

    if (strncmp($prefixCore, $class, $lenCore) === 0) {
        $relative_class = substr($class, $lenCore);
        $file = $baseDirCore . str_replace('\\', '/', $relative_class) . '.php';
        if (file_exists($file)) {
            require_once $file;
        }
        return;
    }
});
