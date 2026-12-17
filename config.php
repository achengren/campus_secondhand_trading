<?php

define('DB_HOST', 'localhost');
define('DB_USER', 'ershou');
define('DB_PASS', 'ershou123');
define('DB_NAME', 'ershou');

define('UPLOAD_DIR', __DIR__ . '/public/upload/');
define('UPLOAD_URL', '/upload/');

function h(?string $str): string {
    return htmlspecialchars($str ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8');
}
