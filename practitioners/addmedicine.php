<?php
require dirname(__DIR__).'/includes/herbal.php';
require dirname(__DIR__).'/includes/uploads.php';
$allowed=(int)$account['verified']===1;
$error='';
if (submitted()) {
    if (!$allowed) {http_response_code(403);exit('Practitioner verification required.');}
    try {
        if (!post('mname') || !post('mcategory') || !post('mdescription',2000)) fail('Check your listing.');
        if (sql('SELECT 1 FROM medicine WHERE mname=?',[post('mname')])->fetch()) fail('This medicine is already listed.');
        $image=saveFile('image','',true);
        $stmt=sql('INSERT INTO medicine (mname,mcategory,mdescription,added_by,image) SELECT ?,?,?,username,? FROM practitioner WHERE id=? AND verified=1',
          [post('mname'),post('mcategory'),post('mdescription',2000),$image,$account['id']]);
        if ($stmt->rowCount()!==1) fail('Verification required. Check your profile.');
        finishUploads();
        go('mymedicines.php','Medicine listed.');
    } catch (DomainException $e){$error=$e->getMessage();}
}
page('Add medicine');
?>
<h1>Add medicine</h1>
<?php if (!$allowed): ?>
<p role="status">Only verified practitioners can add medicines.</p><a class="primary" href="profile.php">Check verification</a>
<?php else: notice($error); ?>
<form class="stack" method="post" enctype="multipart/form-data"><?=csrf()?>
<?php field('mname','Medicine name',post('mname')); field('mcategory','Category',post('mcategory')); ?>
<label>Description<textarea name="mdescription" required maxlength="2000"><?=h(post('mdescription',2000))?></textarea></label>
<?php uploadField('image','Photo (JPG or PNG up to 2 MB)'); ?>
<button class="primary">Add medicine</button></form>
<?php endif; endPage(); ?>
