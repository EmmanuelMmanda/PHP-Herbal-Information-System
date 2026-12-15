<?php
require __DIR__.'/includes/herbal.php';
require __DIR__.'/includes/uploads.php';
if ($role!=='admin') { http_response_code(403);exit; }
$row=sql('SELECT license,businesslicense FROM practitioner WHERE id=? AND verified=2',[(int)q('id')])->fetch();
$path=$row?documentPath($row,q('kind')):null;
$ext=$path?(['application/pdf'=>'pdf','image/png'=>'png','image/jpeg'=>'jpg'][mime_content_type($path)]??''):null;
if (!$ext) {http_response_code(404); exit;}
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="document.'.$ext.'"');
readfile($path);
