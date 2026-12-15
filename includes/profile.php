<?php
require __DIR__.'/herbal.php';
require __DIR__.'/uploads.php';
$practice=$role==='practitioners';
$first=$practice && !(int)$account['is_new'];
$error='';
if (submitted()) {
    try {
        if ($practice && post('action')==='verify') {
            if ((int)$account['verified']!==0 || !post('nida',25)) fail('Check your national ID and verification status.');
            $licence=saveFile('practlicense','license/',true);
            $business=saveFile('buslicense','buslicense/',true);
            if (sql('UPDATE practitioner SET license=?,businesslicense=?,nida=?,verified=2 WHERE id=? AND verified=0',
                [$licence,$business,post('nida'),$account['id']])->rowCount()!==1) fail('Request changed. Refresh and try again.');
            finishUploads();
            go('profile.php','Verification requested.');
        }
        $phone=ltrim(post('phone'),'0');
        if (!preg_match('/^[267][0-9]{8}$/D',$phone)) fail('Enter a local Tanzanian phone number.');
        if (!filter_var(post('email'),FILTER_VALIDATE_EMAIL)||!post('fname',50)||!post('lname',50)||!post('address')) fail('Check your name, email and address.');
        $data=[post('fname'),post('lname'),post('email'),$phone,post('address'),saveFile('image')?:$account['profile']];
        $update='fname=?,lname=?,email=?,phone=?,address=?,profile=?';
        if ($practice) {
            if (!post('office') || !post('speciality') || !post('bio',1000)) fail('Check the practice details.');
            $update.=',office_name=?,professionality=?,bio=?,facebook=?,twitter=?,is_new=1';
            array_push($data,post('office'),post('speciality'),post('bio',1000),post('facebook',250),post('twitter',250));
        }
        sql("UPDATE $table SET $update WHERE id=?",[...$data,$account['id']]);
        finishUploads();
        go($first?'index.php':'profile.php','Profile saved.');
    } catch (DomainException $e) {$error=$e->getMessage();}
}
function saved(string $field,string $column=''):string {
    global $account;
    return isset($_POST[$field])?post($field,1000):$account[$column?:$field];
}
page('Profile');
?>
<div class="lead">
<?php if ($src=imagePath($account['profile'])): ?><img src="<?=h($src)?>" alt="">
<?php else: ?><?=avatar($account)?><?php endif; ?>
<div><h1><?=h($first?'Complete your profile':nameOf($account))?></h1><p><?=h($account['username'])?></p></div></div>
<?php notice($error); ?>
<?php if ($practice && !$first): ?>
<section class="card"><h2>Verification</h2>
<?php if ((int)$account['verified']===0): ?>
<form class="stack" method="post" enctype="multipart/form-data"><?=csrf()?>
<?php field('nida','National ID','','text',25); uploadField('practlicense','Practice licence',true);uploadField('buslicense','Business licence',true); ?>
<small>PDF, JPG or PNG, up to 2 MB each. Only administrators can review these documents.</small>
<button class="primary" name="action" value="verify">Request verification</button></form>
<?php else: ?><p><?=((int)$account['verified']===2)?'Pending review':'Verified'?></p><?php endif; ?></section>
<?php endif; ?>
<section><h2>Contact details</h2>
<form class="stack" method="post" enctype="multipart/form-data"><?=csrf()?>
<div class="split"><?php field('fname','First name',saved('fname'),'text',50);field('lname','Last name',saved('lname'),'text',50); ?></div>
<?php field('email','Email',saved('email'),'email');
$phone=saved('phone')?:'';
field('phone','Local phone number',preg_match('/^[267][0-9]{8}$/D',$phone)?'0'.$phone:$phone,'tel',10);
field('address','Address (district, region)',saved('address'));
uploadField('image','Change photo (JPG or PNG up to 2 MB)');
if ($practice):
    field('office','Practice name',saved('office','office_name'));
    field('speciality','Speciality',saved('speciality','professionality')); ?>
<label>About the practice<textarea name="bio" maxlength="1000" required><?=h(saved('bio'))?></textarea></label>
<?php field('facebook','Facebook (optional)',saved('facebook'),'text',250,false);
field('twitter','X (optional)',saved('twitter'),'text',250,false); ?>
<small>Your practice details and contact options appear in the directory after verification.</small>
<?php endif; ?>
<button class="primary" name="action" value="save">Save profile</button></form></section>
<?php endPage(); ?>
