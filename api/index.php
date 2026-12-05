<?php

foreach (['/tmp/views', '/tmp/framework/cache', '/tmp/framework/sessions'] as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

register_shutdown_function(function () {
    $e = error_get_last();
    if ($e) {
        error_log('FATAL: ' . $e['message'] . ' @ ' . $e['file'] . ':' . $e['line']);
    }
});

require __DIR__ . '/../public/index.php';