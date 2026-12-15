<?php
require __DIR__.'/herbal.php';
require __DIR__.'/password.php';
$error='';
if (submitted()) {
    try {
        if (!is_string($_POST['password']??null) || !passwordMatches($_POST['password'],$account['password'])) fail('Check your current password.');
        $new=newPassword();
        if (sql("UPDATE $table SET password=? WHERE id=? AND password=?",[$new,$account['id'],$account['password']])->rowCount()!==1) fail('Password changed elsewhere. Please sign in again.');
        $_SESSION=[];
        session_regenerate_id(true);
        go('../login.php','Password changed. Please sign in again.');
    } catch (DomainException $e) { $error=$e->getMessage(); }
}
page('Change password');
?><div class="simple"><h1>Change password</h1><?php notice($error); ?>
<form class="stack" method="post"><?=csrf()?>
<?php field('password','Current password','','password');passwordFields(); ?>
<button class="primary">Save password</button></form></div>
<?php endPage(); ?>
