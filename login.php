<?php
require __DIR__.'/includes/herbal.php';
require __DIR__.'/includes/password.php';
if ($account) go(homePage());
$error='';
if (submitted()) {
    $username=post('username',50);
    $plain=$_POST['password']??'';
    if (!is_string($plain)) $plain='';
    if (($_SESSION['wait']??0)>time()) {
        $error='Too many attempts. Please try again in a minute.';
    } else {
        foreach ($routes as $key=>$name) {
            $matches=sql("SELECT * FROM $name WHERE username=? LIMIT 2",[$username])->fetchAll();
            if (count($matches)!==1 || !passwordMatches($plain,$matches[0]['password'])) continue;
            $row=$matches[0];
            if ($key==='admin' && in_array(strtolower($row['status']),['inactive','blocked','disabled','suspended'],true)) break;
            if (password_needs_rehash($row['password'],PASSWORD_DEFAULT)) {
                $replacement=password_hash($plain,PASSWORD_DEFAULT);
                if (sql("UPDATE $name SET password=? WHERE id=? AND password=?",[$replacement,$row['id'],$row['password']])->rowCount()!==1) break;
                $row['password']=$replacement;
            }
            loginAs($key,$row);
        }
        if (($_SESSION['attempts']=($_SESSION['attempts']??0)+1)>=5) {
            $_SESSION['wait']=time()+60;
            $_SESSION['attempts']=0;
        }
        $error='Check your username and password.';
    }
}
page('Sign in');
?>
<div class="simple">
<img src="assets/leaf.svg" alt=""><h1>Sign in</h1>
<?php notice($error); ?>
<form class="stack" method="post" action="login.php"><?=csrf()?>
<?php field('username','Username',post('username'),'text',50);field('password','Password','','password',255); ?>
<button class="primary" name="login">Sign in</button>
<a href="index.php">Create an account</a>
</form></div>
<?php endPage(); ?>
