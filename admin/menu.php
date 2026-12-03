<?php
require_once dirname(__DIR__).'/includes/config.php';
require_once __DIR__ . '/i18n.php';
if(empty($_SESSION['admin_logged_in'])){header('Location: login.php');exit;}
if(empty($_SESSION['csrf_menu']))$_SESSION['csrf_menu']=bin2hex(random_bytes(32));
$defaults=[
['ru'=>'Главная','en'=>'Home','de'=>'Startseite','url'=>'/','visible'=>1],
['ru'=>'Апартаменты','en'=>'Apartments','de'=>'Apartments','url'=>'apartments.php','visible'=>1],
['ru'=>'Путеводитель','en'=>'Guide','de'=>'Reiseführer','url'=>'guide.php','visible'=>1],
['ru'=>'Услуги','en'=>'Services','de'=>'Service','url'=>'services.php','visible'=>1],
['ru'=>'Заезд','en'=>'Your stay','de'=>'Anreise','url'=>'stay.php','visible'=>1],
['ru'=>'Контакты','en'=>'Contacts','de'=>'Kontakt','url'=>'contacts.php','visible'=>1],
['ru'=>'Бронь','en'=>'Book','de'=>'Buchen','url'=>'booking.php','visible'=>1]];
$items=json_decode((string)getSetting('site_menu_json',''),true);if(!is_array($items))$items=$defaults;
$error='';$message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 if(!hash_equals($_SESSION['csrf_menu'],$_POST['csrf']??''))$error='Форма устарела. Обновите страницу.';
 else{$raw=json_decode($_POST['items_json']??'',true);if(!is_array($raw))$error='Ошибка данных меню.';else{
  $clean=[];foreach(array_slice($raw,0,20) as $it){$url=trim((string)($it['url']??''));if($url===''||preg_match('~^(?!(https?://|mailto:|tel:|/|#))[a-z][a-z0-9+.-]*:~i',$url)||preg_match('~^//~',$url))continue;
   $clean[]=['ru'=>adminLimit(trim((string)($it['ru']??'')),80),'en'=>adminLimit(trim((string)($it['en']??'')),80),'de'=>adminLimit(trim((string)($it['de']??'')),80),'url'=>$url,'visible'=>!empty($it['visible'])?1:0];}
  $st=getDB()->prepare('INSERT INTO settings(setting_key,setting_value) VALUES(?,?) ON DUPLICATE KEY UPDATE setting_value=VALUES(setting_value)');$st->execute(['site_menu_json',json_encode($clean,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES)]);$items=$clean;$message='Меню сохранено.';
 }}
}
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Меню сайта</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><style>body{background:#f4f1ea}.side{min-height:100vh;background:#1a1612}.side a{display:block;color:#eee;padding:.7rem;text-decoration:none}.main{padding:2rem}.item{background:white;border:1px solid #e5dfd4;border-radius:9px;padding:1rem;margin-bottom:.8rem}</style></head><body><div class="container-fluid"><div class="row"><div class="col-12 px-4 pt-3"><?=adminLangSwitcher()?></div></div><div class="row"><aside class="col-md-3 col-lg-2 side p-3"><b class="text-white">TOPTIME Desk</b><a href="index.php"><?=e(adminT('dashboard'))?></a><a href="pages.php"><?=e(adminT('pages'))?></a><a href="menu.php"><?=e(adminT('menu'))?></a><a href="settings.php"><?=e(adminT('settings'))?></a><a href="logout.php"><?=e(adminT('logout'))?></a></aside><main class="col-md-9 col-lg-10 main"><h1 class="h3"><?=e(adminT('menu_title'))?></h1><p class="text-muted"><?=e(adminT('menu_intro'))?></p><?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?><form method="post" id="f"><input type="hidden" name="csrf" value="<?=e($_SESSION['csrf_menu'])?>"><input type="hidden" name="items_json" id="json"><div id="items"></div><button type="button" class="btn btn-outline-dark" id="add">+ <?=e(adminT('add_item'))?></button> <button class="btn btn-dark"><?=e(adminT('save_menu'))?></button></form></main></div></div><script>
const data=<?=json_encode($items,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)?>,root=document.getElementById('items');
function esc(v){return String(v||'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function add(v={}){let d=document.createElement('div');d.className='item';d.innerHTML='<div class="row g-2"><div class="col-md-3"><label><?=e(adminT('russian'))?></label><input class="form-control" data-k="ru" value="'+esc(v.ru)+'"></div><div class="col-md-3"><label><?=e(adminT('english'))?></label><input class="form-control" data-k="en" value="'+esc(v.en)+'"></div><div class="col-md-3"><label><?=e(adminT('german'))?></label><input class="form-control" data-k="de" value="'+esc(v.de)+'"></div><div class="col-md-3"><label><?=e(adminT('link'))?></label><input class="form-control" data-k="url" value="'+esc(v.url)+'"></div><div class="col-8"><label><input type="checkbox" data-k="visible" '+(v.visible?'checked':'')+'> <?=e(adminT('show_item'))?></label></div><div class="col-4 text-end"><button type="button" class="btn btn-sm btn-outline-danger"><?=e(adminT('delete'))?></button></div></div>';d.querySelector('button').onclick=()=>d.remove();root.appendChild(d);}
data.forEach(add);document.getElementById('add').onclick=()=>add();document.getElementById('f').onsubmit=()=>{let a=[...root.children].map(d=>{let o={};d.querySelectorAll('[data-k]').forEach(x=>o[x.dataset.k]=x.type==='checkbox'?x.checked:x.value);return o});document.getElementById('json').value=JSON.stringify(a)};
</script></body></html>