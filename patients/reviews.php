<?php
require dirname(__DIR__).'/includes/herbal.php';
$choices=['other'=>'Other feedback'];
foreach (sql('SELECT id,fname,lname,username FROM practitioner WHERE verified=1 ORDER BY fname,lname') as $p) {
    $choices['p'.$p['id']]=nameOf($p).' · '.$p['username'];
}
foreach (sql("SELECT m.id,m.mname FROM medicine m JOIN practitioner p ON p.username=m.added_by WHERE p.verified=1 AND m.status='Allowed' ORDER BY m.mname") as $m) {
    $choices['m'.$m['id']]=$m['mname'];
}
$error='';
$choice=post('choice') ?: (q('practitioner')?'p'.q('practitioner'):(q('medicine')?'m'.q('medicine'):'other'));
if (submitted()) {
    try {
        if (!isset($choices[$choice]) || !post('review',700) || !post('consent')) fail('Check your selection and review.');
        $practitioner=$choice[0]==='p'?sql('SELECT username FROM practitioner WHERE id=? AND verified=1',[(int)substr($choice,1)])->fetchColumn():'';
        $medicine=$choice[0]==='m'?$choices[$choice]:'';
        if ($practitioner===false) fail('This profile is no longer listed.');
        sql('INSERT INTO reviews (username,review_type,medicine_name,practitioner_name,review_description) VALUES (?,?,?,?,?)',
          [$account['username'],$practitioner?'practitioners':($medicine?'medicine':'Other Reviews'),$medicine,$practitioner,post('review',700)]);
        go('reviews.php','Review sent.');
    } catch (DomainException $ex){$error=$ex->getMessage();}
}
page('Write a review');
?><h1>Write a review</h1><?php notice($error); ?>
<form class="stack" method="post"><?=csrf()?>
<label>Reviewing<select name="choice">
<?php foreach($choices as $key=>$value): ?><option value="<?=h($key)?>" <?=$choice===$key?'selected':''?>><?=h($value)?></option><?php endforeach; ?>
</select></label>
<label>Feedback<textarea name="review" required maxlength="700"><?=h(post('review',700))?></textarea></label>
<small>Do not include private health information.</small>
<label class="check"><input type="checkbox" name="consent" required> Share my username and review with administrators.</label>
<button class="primary">Send review</button></form>
<?php endPage(); ?>
