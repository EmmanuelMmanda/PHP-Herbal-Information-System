<?php
// Copy only the working routes and the assets that they use. Never serve a checkout.
if (PHP_SAPI !== 'cli') exit;
umask(0077);
$root = dirname(__DIR__);
$files = [
    'admin/Passwords.php',
    'admin/admin.php',
    'admin/diseases.php',
    'admin/medicines.php',
    'admin/pr-profile.php',
    'admin/practitioners.php',
    'admin/reviews.php',
    'admin/verifypractitioners.php',
    'assets/OFL-Figtree.txt',
    'assets/figtree-latin-variable.woff2',
    'assets/herbal.css',
    'assets/herbal.js',
    'assets/leaf.svg',
    'document.php',
    'includes/change-password.php',
    'includes/directory.php',
    'includes/herbal.php',
    'includes/layout.php',
    'includes/logout.php',
    'includes/medicine.php',
    'includes/overview.php',
    'includes/password.php',
    'includes/practitioner.php',
    'includes/profile.php',
    'includes/uploads.php',
    'index.php',
    'login.php',
    'loginval.php',
    'media.php',
    'patients/Passwords.php',
    'patients/index.php',
    'patients/medicines.php',
    'patients/pr-profile.php',
    'patients/practitioners.php',
    'patients/profile.php',
    'patients/reviews.php',
    'patval.php',
    'practitioners/Passwords.php',
    'practitioners/addmedicine.php',
    'practitioners/directory-medicines.php',
    'practitioners/finishregister.php',
    'practitioners/index.php',
    'practitioners/mymedicines.php',
    'practitioners/pr-profile.php',
    'practitioners/practitioners.php',
    'practitioners/profile.php',
    'practval.php',
];
$digest = hash_init('sha256');
foreach ($files as $path) {
    $file = $root.'/'.$path;
    if (is_link($file) || !is_file($file)) throw new RuntimeException('Missing source: '.$path);
    hash_update($digest, $path.' '.hash_file('sha256', $file)."\n");
}
$build = $root.'/.build/'.substr(hash_final($digest), 0, 16);
if (!is_dir($build)) {
    $stage = $root.'/.build/new-'.bin2hex(random_bytes(10));
    foreach ($files as $path) {
        $parent = dirname($stage.'/'.$path);
        if (!is_dir($parent) && !mkdir($parent, 0700, true)) throw new RuntimeException('Cannot create build folder.');
        if (!copy($root.'/'.$path, $stage.'/'.$path)) throw new RuntimeException('Cannot stage '.$path);
    }
    if (!rename($stage, $build)) throw new RuntimeException('Could not finalize build.');
}
foreach ($files as $path) {
    if (is_link($build.'/'.$path) || hash_file('sha256', $root.'/'.$path) !== hash_file('sha256', $build.'/'.$path)) {
        throw new RuntimeException('Modified build: '.$path.'. Use a clean checkout.');
    }
}
echo $build, PHP_EOL;
