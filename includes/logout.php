<?php
require __DIR__.'/herbal.php';
if (!submitted()) { http_response_code(405);exit; }
$_SESSION=[];
session_destroy();
go('../login.php');
