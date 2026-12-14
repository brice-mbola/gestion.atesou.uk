<?php
class Upload {
  static function image($f,$dir){
    if(!$f||($f['error']??UPLOAD_ERR_NO_FILE)===UPLOAD_ERR_NO_FILE) return null;
    if($f['error']!==UPLOAD_ERR_OK||$f['size']>2*1024*1024) throw new Exception('Échec du téléversement (image de 2 Mo maximum)');
    $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']); $ext=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime]??null;
    if(!$ext||!@getimagesize($f['tmp_name'])) throw new Exception('Image JPG, PNG ou WebP requise');
    if(!is_dir($dir)) @mkdir($dir,0775,true); $name=bin2hex(random_bytes(8)).'.'.$ext;
    if(!move_uploaded_file($f['tmp_name'],"$dir/$name")) throw new Exception("Impossible d'enregistrer l'image (droits du dossier uploads)");
    return $name; }
  static function remove($dir,$name){ if($name) @unlink($dir.'/'.basename($name)); }
}
