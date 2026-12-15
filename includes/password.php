<?php
function newPassword():string {
    $pw=$_POST['pass']??'';
    if (!is_string($pw)|| strlen($pw)<12 || strlen($pw)>72) fail('Choose a password between 12 and 72 bytes.');
    if ($pw!==($_POST['pass2']??null)) fail('The passwords do not match.');
    return password_hash($pw,PASSWORD_DEFAULT);
}
function passwordMatches(string $plain,string $hash):bool {
    // Legacy sign-in only. Upgrade a matched record to a modern hash on the same request.
    return password_verify($plain,$hash) ||
        (preg_match('/^[a-f0-9]{32}$/D',$hash) && hash_equals($hash,md5($plain)));
}
function passwordFields(): void {
    field('pass','New password','','password',72);
    field('pass2','Confirm password','','password',72);
}
