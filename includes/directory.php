<?php
require_once __DIR__.'/herbal.php';
require_once __DIR__.'/uploads.php';

$script=basename($_SERVER['SCRIPT_NAME']);
$admin=$role==='admin';
$owner=$role==='practitioners';
$checking=$script==='verifypractitioners.php';
$isMed=in_array($script,['medicines.php','mymedicines.php','directory-medicines.php'],true);
$listing=$isMed?$script:($checking?'verifypractitioners.php':'practitioners.php');
$search=q('search');
$state=q('status');
if (isset($_GET['verified'])) $state='verified';
if (isset($_GET['pending'])) $state='pending';
if (isset($_GET['notverified'])) $state='notverified';
if (isset($_GET['disaproved'])||isset($_GET['disapproved'])) $state='hidden';
$filters=['search'=>$search,'status'=>$state,'region'=>q('region'),'added-by'=>q('added-by'),'page'=>q('page')];
function linkTo(string $path, array $changes=[]):string {
    global $filters;
    $query=http_build_query(array_filter(array_replace($filters,$changes),fn($v)=>$v!=='' && $v!==null));
    return $path.($query?'?'.$query:'');
}
$back=linkTo($listing);
function locationOf(array $row):array {
    $parts=array_values(array_filter(array_map('trim',explode(',',$row['address']))));
    $region=array_pop($parts);
    return [implode(', ',$parts),$region??''];
}
function visibility(array $p):string {
    return match((int)$p['verified']) { 1=>'Verified', 2=>'Pending', default=>'Not verified' };
}
function medicineCard(array $m,string $url): void {
    global $root;
    $src=imagePath($m['image'])?:$root.'assets/leaf.svg';
    ?>
    <a class="medicine" href="<?=h($url)?>"><img alt="" src="<?=h($src)?>" loading="lazy">
    <span><b><?=h($m['mname'])?></b><small><?=h($m['mcategory'])?><?=$m['status']!=='Allowed'?' · Hidden':''?></small><strong>View details</strong></span></a>
    <?php
}
$conditions=['1=1'];$args=[];
if ($isMed) {
    $from='medicine m JOIN practitioner p ON p.username=m.added_by';
    $select='m.*,p.fname,p.lname,p.verified';
    $sort='m.id DESC';
    if ($owner && $script==='mymedicines.php') { $conditions[]='m.added_by=?';$args[]=$account['username']; }
    if (!$admin && (!$owner || $script==='directory-medicines.php')) { $conditions[]="p.verified=1 AND m.status='Allowed'"; }
    elseif ($state==='hidden') $conditions[]="m.status='disaproved'";
    elseif ($state==='visible') $conditions[]="m.status='Allowed'";
    if (q('added-by')!=='') { $conditions[]='m.added_by=?';$args[]=q('added-by'); }
    $fields=['m.mname','m.mcategory','m.added_by','m.mdescription','p.fname','p.lname'];
} else {
    $from='practitioner p';
    $select='p.id,p.fname,p.lname,p.username,p.professionality,p.address,p.verified,p.profile';
    $sort='p.id';
    if (!$admin) $conditions[]='p.verified=1';
    if ($owner) { $conditions[]='p.username<>?';$args[]=$account['username']; }
    if ($checking) $conditions[]='p.verified=2';
    elseif ($admin && in_array($state,['verified','notverified','pending'],true)) {
        $conditions[]='p.verified=?';
        $args[]=match($state){'verified'=>1,'pending'=>2,default=>0};
    }
    $fields=['p.fname','p.lname','p.professionality','p.office_name','p.address','p.username'];
}
$where=fn(array $terms)=>' WHERE '.implode(' AND ',$terms);
if ($script==='pr-profile.php'||isset($_GET['id'])||($isMed && isset($_GET['medicine']))) {
    if (!$isMed) {
        $select.=',p.office_name,p.bio,p.phone,p.email,p.joined_on,p.facebook,p.twitter';
        if ($checking) $select.=',p.license,p.businesslicense,p.nida';
    }
    $id=q('id');
    if ($id!=='' && preg_match('/^[1-9][0-9]*$/D',$id)) {
        $conditions[]=$isMed?'m.id=?':'p.id=?'; $args[]=$id;
    } elseif (!$isMed && q('practitioner')!=='') {
        $conditions[]='p.username=?'; $args[]=q('practitioner');
    } elseif ($isMed && q('medicine')!=='') {
        $conditions[]='m.mname=?'; $args[]=q('medicine');
    } else unavailable($back);
    $item=sql("SELECT $select FROM $from".$where($conditions),$args)->fetch();
    if (!$item) unavailable($back);
    if (submitted()) {
        $action=post('action');
        if ($isMed && $admin && in_array($action,['Allowed','disaproved'],true)) {
            $update=sql('UPDATE medicine SET status=? WHERE id=? AND status=?',[$action,$item['id'],post('previous')]);
            go($back,$update->rowCount()?'Listing updated.':'The listing changed. Please check again.');
        }
        if ($isMed && $owner && $script==='mymedicines.php' && $action==='delete' && post('confirm')==='yes') {
            $update=sql('DELETE FROM medicine WHERE id=? AND added_by=?',[$item['id'],$account['username']]);
            go($back,$update->rowCount()?'Listing removed.':'Listing no longer available.');
        }
        if ($checking && $admin && $action==='verify' && post('confirm')==='yes' && $item['nida'] && documentPath($item,'license') && documentPath($item,'businesslicense')) {
            $update=sql('UPDATE practitioner SET verified=1 WHERE id=? AND verified=2',[$item['id']]);
            go($back,$update->rowCount()?'Practitioner verified.':'Status has already changed.');
        }
        http_response_code(403);exit('This action is not available.');
    }
    require __DIR__.($isMed?'/medicine.php':'/practitioner.php');
    exit;
}

if (submitted()) { http_response_code(405);exit; }
$options=[];
if (!$isMed) {
    $places=sql("SELECT DISTINCT p.address FROM $from".$where($conditions),$args)->fetchAll();
    foreach ($places as $place) {
        [, $region]=locationOf($place);
        if ($region!=='') $options[$region]=$region;
    }
    natcasesort($options);
} else {
    $options=sql("SELECT DISTINCT m.mcategory FROM $from".$where($conditions).' ORDER BY m.mcategory',$args)->fetchAll(PDO::FETCH_COLUMN);
}
if (q('region')!=='') {
    $filter=q('region');
    if ($isMed) { $conditions[]='m.mcategory=?'; $args[]=$filter; }
    else {
        $conditions[]="(p.address=? OR p.address LIKE ? ESCAPE '!' OR p.address LIKE ? ESCAPE '!')";
        $end=strtr($filter,['!'=>'!!','%'=>'!%','_'=>'!_']);
        array_push($args,$filter,'%, '.$end,'%,'.$end);
    }
}
if ($search!=='') {
    foreach(array_slice(preg_split('/\s+/',$search),0,8) as $part){
        $conditions[]='('.implode(' OR ',array_map(fn($f)=>"$f LIKE ? ESCAPE '!'", $fields)).')';
        $pattern='%'.strtr($part,['!'=>'!!','%'=>'!%','_'=>'!_']).'%';
        array_push($args,...array_fill(0,count($fields),$pattern));
    }
}
$query=' FROM '.$from.$where($conditions);
$count=(int)sql('SELECT COUNT(*)'.$query,$args)->fetchColumn();
$size=4;
$current=max(1,min((int)ceil($count/$size),(int)q('page')));
$offset=($current-1)*$size;
$rows=sql("SELECT $select $query ORDER BY $sort LIMIT $size OFFSET $offset",$args)->fetchAll();
$ownList=$script==='mymedicines.php';
$title=$isMed?($ownList?'My medicines':'Find a medicine'):($checking?'Verify practitioners':'Find a practitioner');
$filtering=q('region')!=='' || $state!=='';
page($title);
?>
<h1><?=$title?></h1>
<form method="get" role="search">
<div class="field">
<button type="submit" aria-label="Search"><?=icon('search')?></button>
<input type="search" name="search" value="<?=h($search)?>" placeholder="<?=$isMed?'Name or category':'Name, practice or location'?>" aria-label="<?=$isMed?'Search medicines':'Search practitioners'?>" maxlength="120">
<button type="button" aria-label="Filters" aria-controls="filters" aria-expanded="true" data-active="<?=$filtering?'true':'false'?>"><?=icon('tune',18)?></button></div>
<?php if (q('added-by')!==''): ?><input type="hidden" name="added-by" value="<?=h(q('added-by'))?>"><?php endif; ?>
<div class="stack card" id="filters">
<label><?=$isMed?'Category':'Location'?><select name="region"><option value="">All</option>
<?php foreach ($options as $opt): ?><option <?=q('region')===$opt?'selected':''?>><?=h($opt)?></option><?php endforeach; ?>
</select></label>
<?php if (!$checking && ($admin || ($ownList))): ?>
<label>Status<select name="status"><option value="">All</option>
<?php foreach(($isMed?['hidden'=>'Hidden','visible'=>'Allowed']:['verified'=>'Verified','pending'=>'Pending','notverified'=>'Not verified']) as $key=>$label): ?>
<option value="<?=$key?>" <?=$key===$state?'selected':''?>><?=$label?></option>
<?php endforeach; ?></select></label>
<?php endif; ?>
<div class="actions"><button class="primary">Apply filters</button><a href="<?=$listing?>">Clear all</a></div></div></form>
<nav class="tabs" aria-label="Directory">
<a <?=$isMed||$checking?'':'aria-current="page"'?> href="practitioners.php">Practitioners</a>
<a <?=$isMed && $script!=='directory-medicines.php'?'aria-current="page"':''?> href="<?=$owner?'mymedicines.php':'medicines.php'?>"><?=$owner?'My medicines':'Medicines'?></a>
<?php if ($script==='directory-medicines.php'): ?><a href="directory-medicines.php" aria-current="page">Directory</a><?php endif; ?>
<?php if ($admin): ?><a <?=$checking?'aria-current="page"':''?> href="verifypractitioners.php">Verify</a><?php endif; ?>
</nav>
<?php if ($ownList): ?><a class="primary" href="addmedicine.php">Add medicine</a><?php endif; ?>
<?php if (q('added-by')!==''): ?><p role="status">Listed by <?=h(q('added-by'))?> · <a href="<?=$listing?>">Show all</a></p><?php endif; ?>
<?php foreach ($rows as $row):
  $url=linkTo($isMed||$checking?$listing:'pr-profile.php',['id'=>$row['id']]);
  if ($isMed) { medicineCard($row,$url); continue; }
  [, $region]=locationOf($row);
?>
<a class="row" href="<?=h($url)?>"><?=avatar($row)?>
<div><h2><?=h(nameOf($row))?></h2><p><?=h(implode(' · ',array_filter([$row['professionality'],$region,$admin?visibility($row):''])))?></p></div>
<?=icon('next',18)?></a>
<?php endforeach; ?>
<?php if (!$count): ?>
<section><h2><?=$search||$filtering?'No matches':'No listings yet'?></h2>
<?php if ($search||$filtering): ?><a href="<?=$listing?>">Clear search and filters</a><?php endif; ?></section>
<?php else: ?>
<nav class="line pager" aria-label="Results">
<small><?=$offset+1?>–<?=$offset+count($rows)?> of <?=$count?></small>
<span><?php if ($current>1): ?><a href="<?=h(linkTo($listing,['page'=>$current-1]))?>"><?=icon('prev',16)?> Previous</a><?php endif; ?>
<?php if ($offset+$size<$count): ?><a href="<?=h(linkTo($listing,['page'=>$current+1]))?>">Next <?=icon('next',16)?></a><?php endif; ?></span></nav>
<?php endif; endPage(); ?>
