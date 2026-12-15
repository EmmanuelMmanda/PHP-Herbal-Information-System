<?php
require dirname(__DIR__).'/includes/herbal.php';
$page=max(1,min(100000,(int)q('page')));
$offset=($page-1)*15;
$rows=sql("SELECT * FROM reviews ORDER BY id DESC LIMIT 16 OFFSET $offset")->fetchAll();
page('Reviews');
?><h1>Reviews</h1>
<section class="stack">
<?php if (!$rows): ?><p>No reviews on this page.</p><?php endif; ?>
<?php foreach (array_slice($rows,0,15) as $review): ?>
<article class="card">
<h2><?=h($review['medicine_name']?:($review['practitioner_name']?:'Other feedback'))?></h2>
<p><?=h($review['review_description'])?></p>
<small><?=h($review['username'])?> · <?=h($review['submitted_on'])?></small>
</article><?php endforeach; ?></section>
<nav class="actions"><?php if ($page>1): ?><a href="?page=<?=$page-1?>">Previous</a><?php endif; ?>
<?php if (count($rows)>15): ?><a href="?page=<?=$page+1?>">Next</a><?php endif; ?></nav>
<?php endPage(); ?>
