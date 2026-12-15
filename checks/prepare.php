<?php
if (PHP_SAPI!=='cli') exit;
umask(0077);
$base=dirname(__DIR__);
$dir=$base.'/private';
foreach ([$dir,$dir.'/license',$dir.'/buslicense',$base.'/sessions'] as $folder) {
    if (!is_dir($folder)) mkdir($folder,0700,true);
}
if (is_file($dir.'/preview.sqlite')) exit("An existing private preview was found. Keep your original password.\n");
$pass=bin2hex(random_bytes(9));
$hash=password_hash($pass,PASSWORD_DEFAULT);
$pdo=new PDO('sqlite:'.$dir.'/preview.sqlite');
$pdo->exec(file_get_contents(__DIR__.'/sqlite.sql'));
$pdo->prepare("INSERT INTO patients(fname,lname,username,password,email,phone,profile,address) VALUES ('Sam','Mfano','visitor',?,'sam@example.invalid',0,'','')")->execute([$hash]);
$pdo->prepare("INSERT INTO admin(firstname,lastname,username,password,status,joined_on) VALUES ('Review','Team','reviewer',?,'active','2026-11-01')")->execute([$hash]);
$rows=[
 ['Neema','Mti','Kinondoni, Dar es Salaam'],['Hassan','Maji','Arusha'],['Zawadi','Mvua','Morogoro'],['Asha','Nyasi','Dodoma'],
 ['Maua','Mti','Iringa'],['Mwanga','Mbegu','Morogoro'],['Bahati','Mti','Dar es Salaam'],['Jua','Maji','Lindi'],
 ['Zawadi','Nyasi','Mbeya'],['Heri','Mbegu','Temeke, Dar es Salaam'],['Neema','Nyasi','Moshi'],['Kito','Maji','Arusha'],
 ['Pending','Example','Kinondoni, Dar es Salaam'],['Draft','Example','Arusha']
];
foreach ($rows as $i=>[$first,$last,$location]) {
    $username=$i===0?'practice':'record'.($i+1);
    $bio=$i===0?'Consultations by appointment in Kinondoni, Dar es Salaam.':'';
    $pdo->prepare("INSERT INTO practitioner(fname,lname,phone,email,office_name,address,username,password,profile,professionality,bio,nida,businesslicense,facebook,twitter,is_new,license,verified) VALUES (?,?,?,?,'Traditional medicine',?,?,?,'','Herbalist',?,'','','','',1,'',?)")->execute(
      [$first,$last,$i===0?700000000:0,$username.'@example.invalid',$location,$username,$hash,$bio,$i<12?1:($i===12?2:0)]);
}
$pdo->exec("INSERT INTO medicine(mname,mdescription,mcategory,added_by,status,image) VALUES ('Moringa leaves','Dried leaves, finely ground.','Powder','practice','Allowed',''),('Hidden item','','Sample','practice','disaproved','')");
echo "Private test accounts: visitor, practice, reviewer\nLocal test password: ".$pass."\nSynthetic records only. Do not contact listed accounts.\n";
