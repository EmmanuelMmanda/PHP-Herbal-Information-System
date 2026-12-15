<?php
declare(strict_types=1);

// One session, database and role check across the original public routes.
ini_set('display_errors', '0');
header("Content-Security-Policy: default-src 'self'; object-src 'none'; base-uri 'none'; frame-ancestors 'none'; form-action 'self'");
header('Cache-Control: no-store, private');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header('X-Robots-Tag: noindex, nofollow');
set_exception_handler(function (Throwable $e) {
    error_log('Herbal: '.get_class($e).' in '.basename($e->getFile()).':'.$e->getLine());
    if (!headers_sent()) http_response_code(503);
    exit('This page is temporarily unavailable. Please try again.');
});
$folder = basename(dirname($_SERVER['SCRIPT_NAME']));
$area = in_array($folder, ['patients','practitioners','admin','includes'], true) ? $folder : '';
$root = $area ? '../' : './';
if ($area==="includes" && basename($_SERVER["SCRIPT_NAME"])!=="logout.php") { http_response_code(404); exit; }
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1','::1'], true);
$https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
if (!$local && !$https) { http_response_code(403); exit('Please use HTTPS.'); }
session_name('herbal_directory');
session_start(['use_strict_mode'=>1, 'cookie_httponly'=>1, 'cookie_secure'=>(int)$https, 'cookie_samesite'=>'Lax']);
if (($_SESSION['seen'] ?? time()) + 1800 < time()) {
    $_SESSION = [];
    session_regenerate_id(true);
}
$_SESSION['seen'] = time();
$_SESSION['token'] ??= bin2hex(random_bytes(32));
$routes = ['patients'=>'patients', 'practitioners'=>'practitioner', 'admin'=>'admin'];
$dsn = getenv('HERBAL_DSN') ?: '';
if (!str_starts_with($dsn, 'mysql:') && !($local && str_starts_with($dsn, 'sqlite:'))) {
    throw new RuntimeException('Missing database configuration');
}
$db = new PDO($dsn, getenv('HERBAL_USER') ?: null, getenv('HERBAL_PASS') ?: null,
    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,
     PDO::ATTR_EMULATE_PREPARES=>false]);
function sql(string $query, array $params=[]): PDOStatement {
    global $db;
    $stmt=$db->prepare($query);
    $stmt->execute($params);
    return $stmt;
}
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function value(array $data, string $field, int $limit=120): string {
    $val=$data[$field] ?? '';
    if (!is_string($val)) return '';
    $val=trim($val);
    return strlen($val)<=$limit ? $val : '';
}
function q(string $key): string { return value($_GET,$key,255); }
function post(string $key,int $limit=255): string { return value($_POST,$key,$limit); }
function go(string $href, string $note=''): never {
    if ($note !== '') $_SESSION['notice']=$note;
    header("Location: ".$href,true,303);
    exit;
}
function csrf(): string {
    return '<input type="hidden" name="token" value="'.h($_SESSION['token']).'">';
}
function submitted(): bool { return $_SERVER['REQUEST_METHOD']==='POST'; }
if (submitted() && !hash_equals($_SESSION['token'],post('token'))) {
    http_response_code(403);
    exit('This form expired. Go back and reload the page.');
}
$role=$_SESSION['area'] ?? '';
$account=null;
if (isset($routes[$role])) {
    $table=$routes[$role];
    $account=sql("SELECT * FROM $table WHERE id=?",[$_SESSION['account']])->fetch();
    if (!$account || ($role==='admin' && in_array(strtolower($account['status']),['inactive','blocked','disabled','suspended'],true)) || !hash_equals($_SESSION['account_stamp'],hash('sha256',$account['password']))) {
        $_SESSION=[];
        go($root.'login.php','Please sign in again.');
    }
}
if (isset($routes[$area]) && $area!==$role) {
    if (!$account) go($root.'login.php');
    http_response_code(403);
    exit('This page is not available for your account.');
}
function homePage(): string {
    global $root,$role;
    return $root.match($role){
        'admin'=>'admin/admin.php','practitioners'=>'practitioners/index.php',
        'patients'=>'patients/practitioners.php',default=>'login.php'
    };
}
function loginAs(string $area, array $user): never {
    session_regenerate_id(true);
    $_SESSION=['area'=>$area,'account'=>$user['id'],'account_stamp'=>hash('sha256',$user['password'])];
    $GLOBALS['role']=$area;
    go(homePage());
}
if ($role==='practitioners' && !(int)$account['is_new'] && !in_array(basename($_SERVER['SCRIPT_NAME']),['finishregister.php','logout.php'],true)) {
    go($root.'practitioners/finishregister.php');
}
require_once __DIR__.'/layout.php';
