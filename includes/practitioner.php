<?php
[$district,$region]=locationOf($item);
$contact=(string)$item['phone'];
$preview=getenv('HERBAL_PREVIEW')==='1';
function contactUrl(string $href): string {
    global $preview;
    return $preview?'#preview-contact':h($href);
}
$listed=sql("SELECT id,mname,mcategory,image,status FROM medicine WHERE added_by=? AND status='Allowed' ORDER BY id DESC",[$item['username']])->fetchAll();
page('Practitioner profile',$back,$listing);
?>
<div class="lead"><?=avatar($item)?><div><h1><?=h(nameOf($item))?></h1><p><?=h($item['professionality'])?></p></div></div>
<dl><?php
info('Practice',$item['office_name']);
if ($district!=='') { info('Region',$region); info('District',$district); }
else info('Address',$region);
if ($admin) info('Status',visibility($item));
?></dl>
<?php if (preg_match('/^[67]\d{8}$/D',$contact)): ?>
<a class="primary" <?=$preview?'':'target="_blank" rel="noopener noreferrer"'?> href="<?=contactUrl('https://wa.me/255'.$contact)?>" ><?=icon('msg')?> Contact on WhatsApp</a>
<?php endif; ?>
<?php if ($checking): ?>
<section><h2>Verification</h2>
<?php if ($item['nida']): ?><dl><?php info('National ID',$item['nida']); ?></dl><?php endif; ?>
<div class="actions"><?php foreach (['license'=>'Practice licence','businesslicense'=>'Business licence'] as $key=>$label):
if (documentPath($item,$key)): ?>
<a href="../document.php?id=<?=(int)$item['id']?>&amp;kind=<?=$key?>"><?=$label?></a>
<?php endif; endforeach; ?></div>
<?php if ($item['nida'] && documentPath($item,'license') && documentPath($item,'businesslicense')): ?>
<form method="post" class="stack"><?=csrf()?>
<label class="check"><input type="checkbox" name="confirm" value="yes" required> I checked the identity and both licences.</label>
<button class="primary" name="action" value="verify">Verify practitioner</button></form>
<?php else: ?><p>Verification documents are incomplete.</p><?php endif; ?></section>
<?php endif; ?>
<section><h2>Listed medicines</h2>
<?php if (!$listed): ?><p class="muted">No medicines listed.</p><?php endif; ?>
<?php foreach ($listed as $m):
    $url=($owner?'directory-medicines.php':'medicines.php').'?'.http_build_query(['id'=>$m['id'],'from'=>$item['id'],'source'=>$listing,'s'=>$search,'p'=>q('page'),'r'=>q('region'),'t'=>$state]);
    medicineCard($m,$url);
endforeach; ?>
</section>
<?php if ($item['bio']!==''): ?><section><h3>About the practice</h3><p><?=h($item['bio'])?></p></section><?php endif; ?>
<section><h3>Contact</h3><div class="actions">
<?php if (preg_match('/^[267]\d{8}$/D',$contact)): ?>
<a href="<?=contactUrl('tel:+255'.$contact)?>" >Call</a><a href="<?=contactUrl('sms:+255'.$contact)?>" >SMS</a>
<?php endif; ?>
<?php if (filter_var($item['email'],FILTER_VALIDATE_EMAIL)): ?><a href="<?=contactUrl('mailto:'.$item['email'])?>" >Email</a><?php endif; ?>
<?php foreach (['facebook'=>'Facebook','twitter'=>'X'] as $key=>$label):
    $url=preg_replace('~^https?://~i','',$item[$key]);
    if (preg_match('~^(?:www\.)?'.($key==='facebook'?'facebook':'(?:twitter|x)').'\.com/[\w./-]+$~iD',$url)): ?>
<a href="<?=contactUrl('https://'.$url)?>" <?=$preview?'':'target="_blank"'?> rel="noopener noreferrer"><?=$label?></a>
<?php endif; endforeach; ?></div>
<small>Joined <?=h($item['joined_on'])?></small></section>
<?php if ($role==='patients'): ?><a class="primary" href="reviews.php?practitioner=<?=(int)$item['id']?>">Write a review</a><?php endif; ?>
<?php if ($preview): ?><p class="contact-note" id="preview-contact" role="status">Private preview. Contact is unavailable for test profiles.</p><?php endif; ?>
<?php endPage(); ?>
