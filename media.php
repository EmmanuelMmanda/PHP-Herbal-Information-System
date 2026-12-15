<?php
require __DIR__.'/includes/herbal.php';
require __DIR__.'/includes/uploads.php';
if (!$account) { http_response_code(403);exit; }
$name=q('image');
$path=fileAt($name);
if (!$path) {http_response_code(404); exit;}
$mime=mime_content_type($path);
if (!in_array($mime,['image/jpeg','image/png'],true)) {http_response_code(404);exit;}
$mine=($account['profile']??'')===$name;
$listedProfile=sql("SELECT 1 FROM practitioner WHERE profile=? AND (verified=1 OR ?='admin')",[$name,$role])->fetchColumn();
$ok=$mine||$listedProfile||sql("SELECT 1 FROM medicine m JOIN practitioner p ON p.username=m.added_by WHERE m.image=? AND ((m.status='Allowed' AND p.verified=1) OR ?='admin' OR (?='practitioners' AND p.username=?))",[$name,$role,$role,$account['username']])->fetchColumn();
if (!$ok) { http_response_code(404);exit; }
header('Content-Type: '.$mime);
readfile($path);
