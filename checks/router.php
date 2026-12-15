<?php
if (PHP_SAPI!=='cli-server') exit;
if (!in_array($_SERVER["REMOTE_ADDR"], ["127.0.0.1","::1"], true)) {http_response_code(403);exit;}
$path=parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (!preg_match('~^/(?:assets/[A-Za-z0-9._-]+\.(?:woff2|css|js|svg)|includes/logout\.php|(?:patients/|admin/|practitioners/)?[a-zA-Z-]+\.php|(?:patients/|practitioners/|admin/)?$)~D',$path) || $path==='/readme.php') {
    http_response_code(404);exit;
}
putenv('HERBAL_PREVIEW=1');
putenv('HERBAL_DSN=sqlite:'.dirname(__DIR__).'/private/preview.sqlite');
putenv('HERBAL_STORAGE='.dirname(__DIR__).'/private');
return false;
