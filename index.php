<?php
require __DIR__.'/includes/herbal.php';
require __DIR__.'/includes/password.php';
require __DIR__.'/includes/uploads.php';
if ($account) go(homePage());
$practice=q('role')==='practitioner';
$error='';
if (submitted()) {
    try {
        $username=post('username',50);
        $email=post('email');
        if (!preg_match('/^[a-zA-Z0-9._-]{3,50}$/D',$username)) fail('Choose a username with 3–50 letters, numbers, dots, underscores or hyphens.');
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)||!post('firstname',50)||!post('lastname',50)) fail('Check the names and email.');
        $password=newPassword();
        $phone=ltrim(post('phone'),'0');
        if (!$practice && (!preg_match('/^[267][0-9]{8}$/D',$phone) || !post('address'))) fail('Check the address and local phone number.');
        foreach ($routes as $tableName) {
            if (sql("SELECT 1 FROM $tableName WHERE username=?",[$username])->fetch()) fail('Please choose a different username.');
        }
        $args=[post('firstname'),post('lastname'),$username,$password,$email,saveFile('profile')];
        if ($practice) {
            sql("INSERT INTO practitioner (fname,lname,username,password,email,profile,phone,office_name,address,professionality,bio,nida,businesslicense,facebook,twitter,license) VALUES (?,?,?,?,?,?,0,'','','','','','','','','')",$args);
            finishUploads();
            loginAs('practitioners',['id'=>$db->lastInsertId(),'password'=>$password]);
        }
        sql('INSERT INTO patients (fname,lname,username,password,email,profile,phone,address) VALUES (?,?,?,?,?,?,?,?)',[...$args,$phone,post('address')]);
        finishUploads();
        go('login.php','Account created. Please sign in.');
    } catch (DomainException $ex) {$error=$ex->getMessage();}
}
page('Create an account');
?>
<div class="simple"><h1>Create an account</h1>
<nav class="tabs"><a href="index.php" <?=$practice?'':'aria-current="page"'?>>Patient</a>
<a href="?role=practitioner" <?=$practice?'aria-current="page"':''?>>Practitioner</a>
<a href="login.php">Sign in</a></nav>
<?php notice($error); ?>
<form method="post" enctype="multipart/form-data" class="stack"><?=csrf()?>
<div class="split stack"><?php field('firstname','First name',post('firstname'),'text',50);field('lastname','Last name',post('lastname'),'text',50);?></div>
<?php field('username','Username',post('username'),'text',50); field('email','Email',post('email'),'email');
if (!$practice) {field('phone','Local phone number',post('phone'),'tel',10);field('address','Address',post('address'));}
uploadField('profile','Photo (optional, JPG or PNG up to 2 MB)');
passwordFields(); ?>
<button class="primary"><?=$practice?'Continue to practice details':'Create account'?></button>
</form></div>
<?php endPage(); ?>
