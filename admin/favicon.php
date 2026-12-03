<?php
require_once dirname(__DIR__).'/includes/config.php';
require_once __DIR__ . '/i18n.php';
if(empty($_SESSION['admin_logged_in'])){header('Location: login.php');exit;}
if(empty($_SESSION['csrf_favicon']))$_SESSION['csrf_favicon']=bin2hex(random_bytes(32));
$error='';$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf_favicon'],$_POST['csrf']??''))$error='Форма устарела.';
 elseif(empty($_FILES['favicon'])||$_FILES['favicon']['error']!==UPLOAD_ERR_OK)$error='Выберите файл для загрузки.';
 else{
  $f=$_FILES['favicon'];$mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
  $ext=['image/png'=>'png','image/vnd.microsoft.icon'=>'ico','image/x-icon'=>'ico'][$mime]??'';
  if(!$ext||$f['size']>2097152)$error='Разрешены только PNG или ICO размером до 2 МБ.';
  elseif($ext==='png'&&!getimagesize($f['tmp_name']))$error='Файл PNG повреждён.';
  elseif(!is_dir(UPLOADS_PATH)&&!mkdir(UPLOADS_PATH,0755,true))$error='Не удалось создать папку загрузок.';
  else{
   $name='favicon-'.bin2hex(random_bytes(8)).'.'.$ext;
   if(move_uploaded_file($f['tmp_name'],UPLOADS_PATH.'/'.$name)){
    $st=getDB()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');
    $st->execute(['favicon_path','assets/uploads/'.$name]);$message='Иконка сайта обновлена.';
   }else $error='Не удалось сохранить файл.';
  }
 }
}
$current=getSetting('favicon_path','');
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Favicon · TOPTIME</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body style="background:#f4f1ea"><div class="container py-3" style="max-width:760px"><?=adminLangSwitcher()?></div><div class="container pb-5" style="max-width:760px"><a href="index.php">← В админку</a><h1 class="h3 mt-4">Иконка сайта (favicon)</h1><p class="text-muted">Загрузите PNG или ICO. Рекомендуемый размер PNG — 512 × 512 пикселей.</p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?><div class="card border-0 shadow-sm"><div class="card-body"><?php if($current):?><p>Текущая иконка:</p><img src="<?=e(url($current))?>" alt="Favicon" style="width:64px;height:64px;object-fit:contain" class="mb-3"><?php endif;?><form method="post" enctype="multipart/form-data"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf_favicon'])?>"><input type="file" name="favicon" accept=".png,.ico,image/png,image/x-icon" class="form-control mb-3" required><button class="btn btn-dark">Загрузить и применить</button></form></div></div></div></body></html>