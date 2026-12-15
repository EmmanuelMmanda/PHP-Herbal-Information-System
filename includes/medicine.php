<?php
if ((int)q('from')>0) {
    $back=($admin && q('source')==='verifypractitioners.php'?'verifypractitioners.php':'pr-profile.php').'?'.http_build_query(
        ['id'=>(int)q('from'),'search'=>q('s'),'page'=>q('p'),'region'=>q('r'),'status'=>q('t')]);
}
page('Medicine details',$back,$listing);
?>
<div class="lead"><img alt="" src="<?=h(imagePath($item['image'])?:'../assets/leaf.svg')?>"><div>
<h1><?=h($item['mname'])?></h1><p><?=h($item['mcategory'])?></p></div></div>
<dl><?php info('Listed by',nameOf($item)); if ($owner||$admin) info('Status',$item['status']==='Allowed'?'Allowed':'Hidden'); ?></dl>
<?php if ($item['mdescription']): ?><section><h3>Practitioner’s description</h3><p><?=h($item['mdescription'])?></p></section><?php endif; ?>
<?php if ($admin): ?>
<form class="stack" method="post"><?=csrf()?><input type="hidden" name="previous" value="<?=h($item['status'])?>">
<?php if ($item['status']==='Allowed'): ?><button class="primary" name="action" value="disaproved">Hide listing</button>
<?php else: ?><button class="primary" name="action" value="Allowed">Allow listing</button><?php endif; ?></form>
<?php elseif ($owner && $script==='mymedicines.php'): ?>
<form class="stack" method="post"><?=csrf()?>
<label class="check"><input type="checkbox" name="confirm" value="yes" required> Remove this listing permanently</label>
<button class="danger" name="action" value="delete">Delete medicine</button></form>
<?php elseif (!$owner): ?>
<a class="primary" href="pr-profile.php?practitioner=<?=rawurlencode($item['added_by'])?>">View practitioner</a>
<div class="actions"><a href="reviews.php?medicine=<?=(int)$item['id']?>">Write a review</a></div>
<?php endif; endPage(); ?>
