<?php

foreach (['/tmp/views', '/tmp/cache/data'] as $dir) {
    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }
}

require __DIR__ . '/../public/index.php';