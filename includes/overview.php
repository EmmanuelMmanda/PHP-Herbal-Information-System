<?php
require __DIR__.'/herbal.php';
page('Overview');
$items=match($role){
    'patients'=>[
      ['Verified practitioners','practitioners.php',"SELECT COUNT(*) FROM practitioner WHERE verified=1"],
      ['Listed medicines','medicines.php',"SELECT COUNT(*) FROM medicine m JOIN practitioner p ON p.username=m.added_by WHERE p.verified=1 AND m.status='Allowed'"],
      ['Write a review','reviews.php','']
    ],
    'practitioners'=>[
      ['My medicines','mymedicines.php','SELECT COUNT(*) FROM medicine WHERE added_by=?'],
      ['Add medicine','addmedicine.php',''],
      ['Other practitioners','practitioners.php','SELECT COUNT(*) FROM practitioner WHERE verified=1 AND username<>?'],
      ['Profile','profile.php','']
    ],
    'admin'=>[
      ['Awaiting verification','verifypractitioners.php','SELECT COUNT(*) FROM practitioner WHERE verified=2'],
      ['Practitioners','practitioners.php','SELECT COUNT(*) FROM practitioner'],
      ['Verified practitioners','practitioners.php?verified','SELECT COUNT(*) FROM practitioner WHERE verified=1'],
      ['Medicines','medicines.php','SELECT COUNT(*) FROM medicine m JOIN practitioner p ON p.username=m.added_by'],
      ['Hidden medicines','medicines.php?disaproved',"SELECT COUNT(*) FROM medicine m JOIN practitioner p ON p.username=m.added_by WHERE m.status='disaproved'"],
      ['Reviews','reviews.php','SELECT COUNT(*) FROM reviews'],
      ['Patients','','SELECT COUNT(*) FROM patients']
    ]
};
?>
<h1><?=$role==='admin'?'Administration':($role==='practitioners'?'My practice':'Overview')?></h1>
<?php if ($role==='practitioners'): ?>
<p role="status"><?=match((int)$account['verified']){1=>'Verified practitioner',2=>'Verification pending',default=>'Not yet verified'}?> · <a href="profile.php">View profile</a></p>
<?php endif; ?>
<section>
<?php foreach ($items as [$label,$href,$query]):
    $amount=$query?sql($query,str_contains($query,'?')?[$account['username']]:[])->fetchColumn():null; ?>
<?php if ($href): ?><a class="row" href="<?=$href?>"><?php else: ?><div class="row"><?php endif; ?>
<h2><?=$label?></h2><?php if ($amount!==null): ?><b><?=$amount?></b><?php endif; ?>
<?php if ($href): ?><?=icon('next',18)?></a><?php else: ?></div><?php endif; ?>
<?php endforeach; ?></section>
<?php endPage(); ?>
