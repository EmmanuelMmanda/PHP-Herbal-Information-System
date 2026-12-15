<?php
// New uploads live outside the document root. Original uploads can be moved there intact.
function storage(): string {
    $path=realpath(getenv('HERBAL_STORAGE') ?: '/nonexistent');
    $web=realpath($_SERVER['DOCUMENT_ROOT']);
    if (!$path || !$web || str_starts_with($path.DIRECTORY_SEPARATOR,$web.DIRECTORY_SEPARATOR)) {
        throw new RuntimeException('Private storage unavailable');
    }
    return $path;
}
function fileAt(string $name, string $folder=''): ?string {
    if (!$name || $name!==basename($name) || str_contains($name,"\0")) return null;
    $file=realpath(storage().'/'.$folder.$name);
    return $file && is_file($file) && str_starts_with($file,storage().DIRECTORY_SEPARATOR)?$file:null;
}
function imagePath(string $name): ?string {
    global $root;
    return fileAt($name) ? $root.'media.php?image='.rawurlencode($name):null;
}
function documentPath(array $row,string $kind): ?string {
    if (!in_array($kind,['license','businesslicense'],true)) return null;
    return fileAt($row[$kind],$kind==='license'?'license/':'buslicense/');
}
function saveFile(string $key,string $folder='',bool $required=false): string {
    $f=$_FILES[$key]??null;
    if (!$required && (!$f || $f['error']===UPLOAD_ERR_NO_FILE)) return '';
    if (!$f || $f['error']!==UPLOAD_ERR_OK || $f['size']>2*1024*1024) fail('Choose a file under 2 MB.');
    $types=['image/jpeg'=>'jpg','image/png'=>'png'];
    if ($folder) $types['application/pdf']='pdf';
    $mime=mime_content_type($f['tmp_name']);
    if (!isset($types[$mime])) fail($folder?'Choose a PDF, JPG or PNG file.':'Choose a JPG or PNG image.');
    if ($mime!=='application/pdf') {
        $size=@getimagesize($f['tmp_name']);
        if (!$size || $size[0]*$size[1]>16000000) fail('Choose a smaller image.');
    }
    $name=bin2hex(random_bytes(16)).'.'.$types[$mime];
    $target=storage().'/'.$folder.$name;
    if (!move_uploaded_file($f['tmp_name'],$target)) fail('File not saved. Please try again.');
    chmod($target,0600);
    $GLOBALS['staged'][]=$target;
    return $name;
}
function finishUploads(): void { $GLOBALS['staged']=[]; }
register_shutdown_function(function () {
    foreach ($GLOBALS['staged']??[] as $path) if (is_file($path)) unlink($path);
});
function uploadField(string $key,string $label,bool $doc=false): void {
    echo '<label>'.h($label).'<input type="file" name="'.$key.'" accept="image/png,image/jpeg'.($doc?',application/pdf" required':'"').'></label>';
}
