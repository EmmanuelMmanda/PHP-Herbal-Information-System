<?php
function icon(string $name, int $size=20): string {
    $path = [
      'leaf'=>'M4 19C-1 4 13 6 21 2Q22 22 8 19M3 22l13-13',
      'person'=>'M8 8a4 4 0 1 0 8 0 4 4 0 1 0-8 0M4 21v-1q0-5 8-5t8 5v1',
      'back'=>'m10 5-7 7 7 7M3 12h18','next'=>'m9 6 6 6-6 6','prev'=>'m15 6-6 6 6 6',
      'search'=>'M10 3a7 7 0 1 0 0 14 7 7 0 1 0 0-14m5 12 6 6',
      'tune'=>'M3 7h4m4 0h10M7 5h4v4H7zM3 17h10m4 0h4m-8-2h4v4h-4z',
      'msg'=>'M21 16a3 3 0 0 1-3 3H9l-5 3V7a3 3 0 0 1 3-3h11q3 0 3 3zM8 10h9m-9 4h6'
    ];
    return '<svg aria-hidden="true" width="'.$size.'" height="'.$size.'" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="'.$path[$name].'"/></svg>';
}
function navigation(): array {
    global $role;
    return match($role){
      'admin'=>['admin.php'=>'Overview','practitioners.php'=>'Practitioners','verifypractitioners.php'=>'Verification','medicines.php'=>'Medicines','reviews.php'=>'Reviews','Passwords.php'=>'Change password'],
      'patients'=>['index.php'=>'Overview','practitioners.php'=>'Practitioners','medicines.php'=>'Medicines','reviews.php'=>'Write a review','profile.php'=>'Profile','Passwords.php'=>'Change password'],
      'practitioners'=>['index.php'=>'Overview','practitioners.php'=>'Practitioners','mymedicines.php'=>'My medicines','addmedicine.php'=>'Add medicine','profile.php'=>'Profile','Passwords.php'=>'Change password'],
      default=>[]
    };
}
function page(string $title,string $back='',string $active=''): void {
    global $root,$role,$account;
    $active=$active ?: basename($_SERVER['SCRIPT_NAME']);
    $links=navigation();
    $to=$root.$role.'/';
    ?>
<!doctype html><html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="theme-color" content="#114c37">
<title><?=h($title)?> · Herbal Information</title>
<link rel="stylesheet" href="<?=$root?>assets/herbal.css">
<link rel="icon" href="<?=$root?>assets/leaf.svg" type="image/svg+xml">
<script defer src="<?=$root?>assets/herbal.js"></script></head>
<body><a class="skip" href="#content">Skip to content</a>
<header><div class="bar">
<?php if ($back): ?>
<a class="brand" href="<?=h($back)?>" aria-label="Back to results"><?=icon('back',24)?><?=h($title)?></a>
<?php else: ?>
<a class="brand" href="<?=homePage()?>"><?=icon('leaf',24)?>Herbal Information</a>
<?php endif; ?>
<?php if ($links): ?>
<nav class="wide" aria-label="Main">
<?php foreach (array_slice($links,0,4,true) as $url=>$label): ?>
<a href="<?=$to.$url?>" <?=$url===$active?'aria-current="page"':''?>><?=$label?></a>
<?php endforeach; ?></nav>
<details class="menu"><summary aria-label="Account and navigation"><?=icon($back?'leaf':'person',22)?></summary>
<nav aria-label="Account"><strong><?=h($account['username'])?></strong>
<?php foreach ($links as $url=>$label): ?>
<a href="<?=$to.$url?>" <?=$url===$active?'aria-current="page"':''?>><?=$label?></a>
<?php endforeach; ?>
<form method="post" action="<?=$root?>includes/logout.php"><?=csrf()?><button>Sign out</button></form>
</nav></details>
<?php endif; ?></div></header>
<main id="content">
<?php
    if (isset($_SESSION['notice'])) {
        echo '<p role="status">'.h($_SESSION['notice']).'</p>';
        unset($_SESSION['notice']);
    }
}
function endPage(): void { echo '</main></body></html>'; }
function unavailable(string $back, string $message='This listing is no longer available.'): never {
    http_response_code(404);
    page('Listing unavailable');
    echo '<h1>Listing unavailable</h1><p>'.h($message).'</p><a class="primary" href="'.h($back).'">Back to listings</a>';
    endPage();
    exit;
}
function nameOf(array $p): string { return trim($p['fname'].' '.$p['lname']); }
function avatar(array $p): string {
    $initials='';
    foreach (['fname','lname'] as $field) {
        if (preg_match('/^\X/u',trim($p[$field]),$match)) $initials.=$match[0];
    }
    if (!empty($p['profile']) && ($photo=imagePath($p['profile']))) {
        return '<img class="initial" alt="" src="'.h($photo).'">';
    }
    return '<span aria-hidden="true" class="initial">'.h(strtoupper($initials)).'</span>';
}
function field(string $name,string $label,string $v='',string $type='text',int $limit=255,bool $required=true): void {
    $auto=match($name){'username'=>'username','pass','pass2'=>'new-password','password'=>'current-password',default=>'off'};
    echo '<label>'.h($label).'<input type="'.$type.'" name="'.$name.'" value="'.h($v).'" autocomplete="'.$auto.'" maxlength="'.$limit.'" '.($required?'required':'').'></label>';
}
function notice(string $error): void {
    if ($error) echo '<p role="alert">'.h($error).'</p>';
}
function info(string $label, $v): void {
    if ((string)$v!=='') echo '<div><dt>'.h($label).'</dt><dd>'.h($v).'</dd></div>';
}
function fail(string $message): never { throw new DomainException($message); }
