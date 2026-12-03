<?php
require_once dirname(__DIR__) . '/includes/config.php';
require_once __DIR__ . '/i18n.php';
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }

if (empty($_SESSION['csrf_pages'])) $_SESSION['csrf_pages'] = bin2hex(random_bytes(32));
$csrf = $_SESSION['csrf_pages'];
$pdo = getDB();
$error = '';
$message = '';
$editId = (int)($_GET['edit'] ?? 0);
$editing = null;

function page_layout_decode($raw) {
    $data = json_decode((string)$raw, true);
    return is_array($data) && isset($data['blocks']) && is_array($data['blocks']) ? $data : ['blocks' => []];
}
if ($editId) {
    $q = $pdo->prepare('SELECT * FROM pages WHERE id=? LIMIT 1');
    $q->execute([$editId]);
    $editing = $q->fetch();
    if (!$editing) { http_response_code(404); exit('Страница не найдена'); }
    $existingLayout = json_decode((string)($editing['content_ru'] ?? ''), true);
    if (!is_array($existingLayout) || !isset($existingLayout['blocks']) || !is_array($existingLayout['blocks'])) {
        http_response_code(409);
        exit('Эта запись создана в старом формате блоков. Чтобы не потерять содержимое, сначала создайте новую страницу в визуальном редакторе.');
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($csrf, $_POST['csrf'] ?? '')) {
        $error = 'Сессия формы устарела. Обновите страницу и повторите.';
    } else {
        $id = (int)($_POST['id'] ?? 0);
        $slug = strtolower(trim($_POST['slug'] ?? ''));
        $title = trim($_POST['title_ru'] ?? '');
        $metaTitle = adminLimit(trim((string)($_POST['meta_title'] ?? '')), 200);
        $meta = trim($_POST['meta_description'] ?? '');
        $active = isset($_POST['is_active']) ? 1 : 0;
        $layoutRaw = $_POST['layout_json'] ?? '';
        $layout = json_decode($layoutRaw, true);
        if (!preg_match('/^[a-z0-9]+(?:-[a-z0-9]+)*$/', $slug)) $error = 'Адрес страницы: латинские буквы, цифры и дефис.';
        elseif ($title === '') $error = 'Укажите название страницы.';
        elseif (!is_array($layout) || !isset($layout['blocks']) || !is_array($layout['blocks'])) $error = 'Не удалось прочитать блоки страницы.';
        else {
            $allowed = ['hero','text','image','cta','rooms','booking'];
            $clean = ['blocks' => []];
            foreach (array_slice($layout['blocks'], 0, 30) as $block) {
                if (!is_array($block) || !in_array($block['type'] ?? '', $allowed, true)) continue;
                $url = trim((string)($block['url'] ?? ''));
                if ($url !== '' && (!preg_match('~^(https?://|/(?!/)|#|mailto:)~i', $url) || preg_match('~^//~', $url))) $url = '';
                $image = trim((string)($block['image'] ?? ''));
                if ($image !== '' && (!preg_match('~^assets/uploads/[A-Za-z0-9._/-]+$~', $image) || preg_match('~(?:^|/)\.\.(?:/|$)~', $image))) $image = '';
                $clean['blocks'][] = [
                    'type' => $block['type'],
                    'title' => adminLimit(trim((string)($block['title'] ?? '')), 200),
                    'text' => adminLimit(trim((string)($block['text'] ?? '')), 10000),
                    'image' => $image,
                    'alt' => adminLimit(trim((string)($block['alt'] ?? '')), 200),
                    'button' => adminLimit(trim((string)($block['button'] ?? '')), 100),
                    'url' => $url,
                    'background' => in_array($block['background'] ?? 'light', ['light','sand','dark','white'], true) ? $block['background'] : 'light',
                    'width' => in_array($block['width'] ?? 'container', ['narrow','container','wide'], true) ? $block['width'] : 'container',
                    'align' => in_array($block['align'] ?? 'left', ['left','center','right'], true) ? $block['align'] : 'left'
                ];
            }
            $json = json_encode($clean, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            try {
                if ($id) {
                    $stmt = $pdo->prepare('UPDATE pages SET slug=?, title_ru=?, content_ru=?, meta_title=?, meta_description=?, is_active=? WHERE id=?');
                    $stmt->execute([$slug,$title,$json,$metaTitle,$meta,$active,$id]);
                } else {
                    $stmt = $pdo->prepare('INSERT INTO pages (slug,title_ru,content_ru,meta_title,meta_description,is_active) VALUES (?,?,?,?,?,?)');
                    $stmt->execute([$slug,$title,$json,$metaTitle,$meta,$active]);
                    $id = (int)$pdo->lastInsertId();
                }
                header('Location: pages.php?edit='.$id.'&saved=1'); exit;
            } catch (PDOException $e) {
                $error = $e->getCode() === '23000' ? 'Такой адрес страницы уже существует.' : 'Ошибка сохранения страницы.';
            }
        }
    }
}
if (isset($_GET['saved'])) $message = 'Страница сохранена.';
if ($editing) $layout = page_layout_decode($editing['content_ru'] ?? '');
else $layout = ['blocks'=>[['type'=>'hero','title'=>'Новая страница','text'=>'Краткое описание страницы','image'=>'','button'=>'','url'=>'']]];
$pages = $pdo->query('SELECT id,slug,title_ru,content_ru,is_active,updated_at FROM pages ORDER BY updated_at DESC,id DESC')->fetchAll();
?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Страницы · TOPTIME Desk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
body{background:#f4f1ea;color:#28251f}.sidebar{min-height:100vh;background:#1a1612;color:#fff}.sidebar a{display:block;color:#ddd;text-decoration:none;padding:.65rem 1rem;border-radius:5px}.sidebar a:hover,.sidebar a.active{background:#383128;color:#fff}.content{padding:2rem}.editor-block{background:#fff;border:1px solid #e5dfd4;border-radius:10px;padding:1rem;margin-bottom:1rem}.block-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:.8rem}.preview{background:#fff;border:1px solid #ddd;border-radius:10px;min-height:180px;padding:1.5rem}.preview img{max-width:100%;max-height:180px;object-fit:cover}
@media(max-width:767px){.sidebar{min-height:auto}.content{padding:1rem}}
</style></head><body><div class="container-fluid"><div class="row"><div class="col-12 px-4 pt-3"><?=adminLangSwitcher()?></div></div><div class="row"><aside class="col-md-3 col-lg-2 sidebar p-3"><div class="fw-bold p-2 mb-3">TOPTIME Desk</div>
<a href="index.php">Дашборд</a><a href="rooms.php">Апартаменты</a><a href="posts.php">Путеводитель</a><a class="active" href="pages.php"><?=e(adminT('pages'))?> · <?=e(adminT('page_blocks'))?></a><a href="settings.php">Настройки</a><a href="version.php">Версия</a><a href="logout.php">Выход</a></aside>
<main class="col-md-9 col-lg-10 content"><div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4"><div><h1 class="h3 mb-1"><?=e(adminT('page_title'))?></h1><p class="text-muted mb-0"><?=e(adminT('page_intro'))?></p></div><a class="btn btn-dark" href="pages.php"><i class="bi bi-plus-lg me-1"></i><?=e(adminT('new_page_action'))?></a></div>
<?php if($error):?><div class="alert alert-danger"><?=e($error)?></div><?php endif;?><?php if($message):?><div class="alert alert-success"><?=e($message)?></div><?php endif;?>
<div class="row g-4"><section class="col-xl-4"><div class="card border-0 shadow-sm"><div class="card-body"><h2 class="h5"><?=e(adminT('existing_pages'))?></h2><?php foreach($pages as $p): $parsed=json_decode((string)$p['content_ru'],true); $visual=is_array($parsed)&&isset($parsed['blocks'])&&is_array($parsed['blocks']);?><div class="d-flex justify-content-between align-items-center border-bottom py-2 gap-2"><div><strong><?=e($p['title_ru'])?></strong><div class="small text-muted">/page.php?slug=<?=e($p['slug'])?> · <?=$p['is_active']?'Опубликована':'Черновик'?><?= $visual?'':' · старый формат' ?></div></div><?php if($visual):?><a class="btn btn-sm btn-outline-dark" href="?edit=<?=(int)$p['id']?>">Изменить</a><?php else:?><span class="badge text-bg-secondary">Архивный формат</span><?php endif;?></div><?php endforeach;?></div></div></section>
<section class="col-xl-8"><form method="post" id="page-form"><input type="hidden" name="csrf" value="<?=e($csrf)?>"><input type="hidden" name="id" value="<?=(int)($editing['id']??0)?>"><input type="hidden" name="layout_json" id="layout-json">
<div class="card border-0 shadow-sm mb-3"><div class="card-body"><h2 class="h5"><?=e(adminT($editing?'edit_page':'create_page'))?></h2><div class="row g-3"><div class="col-md-7"><label class="form-label"><?=e(adminT('page_name'))?></label><input class="form-control" name="title_ru" required value="<?=e($editing['title_ru']??'')?>"></div><div class="col-md-5"><label class="form-label"><?=e(adminT('page_address'))?></label><input class="form-control" name="slug" required pattern="[a-z0-9]+(-[a-z0-9]+)*" placeholder="about-us" value="<?=e($editing['slug']??'')?>"><div class="form-text"><?=e(adminT('home_slug_help'))?></div></div><div class="col-12"><label class="form-label"><?=e(adminT('seo_title'))?></label><input class="form-control" name="meta_title" maxlength="200" value="<?=e($editing['meta_title']??'')?>"><div class="form-text"><?=e(adminT('seo_title_help'))?></div></div><div class="col-12"><label class="form-label"><?=e(adminT('seo_description'))?></label><textarea class="form-control" name="meta_description" rows="2"><?=e($editing['meta_description']??'')?></textarea></div><div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" id="active" <?=!$editing||$editing['is_active']?'checked':''?>><label class="form-check-label" for="active"><?=e(adminT('publish_page'))?></label></div></div></div></div></div>
<div class="d-flex justify-content-between align-items-center mb-2"><h2 class="h5 mb-0"><?=e(adminT('page_blocks'))?></h2><select id="add-type" class="form-select" style="max-width:190px"><option value="hero"><?=e(adminT('cover'))?></option><option value="text"><?=e(adminT('text_block'))?></option><option value="image"><?=e(adminT('image_block'))?></option><option value="cta"><?=e(adminT('cta_block'))?></option><option value="rooms"><?=e(adminT('rooms_block'))?></option><option value="booking"><?=e(adminT('booking_block'))?></option></select><button type="button" class="btn btn-outline-dark" id="add-block"><i class="bi bi-plus-lg"></i> <?=e(adminT('add_block'))?></button></div>
<div id="blocks"></div><div class="card border-0 shadow-sm mb-3"><div class="card-body"><h3 class="h6"><?=e(adminT('preview'))?></h3><div class="preview" id="preview"></div></div></div><button class="btn btn-dark btn-lg" type="submit"><?=e(adminT('save'))?></button> <a class="btn btn-outline-secondary btn-lg" href="pages.php"><?=e(adminT('cancel'))?></a></form></section></div></main></div></div>
<script>
const initialLayout=<?=json_encode($layout,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP)?>;
const blocksRoot=document.getElementById('blocks');
function esc(v){return String(v||'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));}
function collect(){return [...blocksRoot.querySelectorAll('.editor-block')].map(el=>({type:el.dataset.type,title:el.querySelector('[data-f=title]').value,text:el.querySelector('[data-f=text]').value,image:el.querySelector('[data-f=image]').value,alt:el.querySelector('[data-f=alt]').value,button:el.querySelector('[data-f=button]').value,url:el.querySelector('[data-f=url]').value,background:el.querySelector('[data-f=background]').value,width:el.querySelector('[data-f=width]').value,align:el.querySelector('[data-f=align]').value}));}
function renderPreview(){const b=collect();document.getElementById('preview').innerHTML=b.map(x=>{const cls='builder-preview bg-'+x.background+' width-'+x.width+' align-'+x.align;if(x.type==='rooms')return '<section class="'+cls+' mb-3"><h3>'+esc(x.title||'Апартаменты')+'</h3><div class="row g-2"><div class="col-md-4"><div class="border rounded p-3">Карточка апартамента</div></div><div class="col-md-4"><div class="border rounded p-3">Карточка апартамента</div></div></div></section>';if(x.type==='booking')return '<section class="'+cls+' mb-3"><h3>'+esc(x.title||'Бронирование')+'</h3><div class="row g-2"><div class="col"><input class="form-control" disabled value="Заезд"></div><div class="col"><input class="form-control" disabled value="Выезд"></div><div class="col"><button class="btn btn-dark" disabled>Найти</button></div></div></section>';return '<section class="'+cls+' mb-3">'+(x.image?'<img class="mb-3 rounded" src="'+esc(x.image)+'" alt="">':'')+(x.type==='hero'?'<h2>'+esc(x.title)+'</h2>':'<h3 class="h5">'+esc(x.title)+'</h3>')+'<p>'+esc(x.text).replace(/\n/g,'<br>')+'</p>'+(x.button?'<span class="btn btn-dark btn-sm">'+esc(x.button)+'</span>':'')+'</section>';}).join('')||'<p class="text-muted">Добавьте первый блок</p>';}
function addBlock(data={type:'text',title:'Новый блок',text:'',image:'',button:'',url:''}){const el=document.createElement('div');el.className='editor-block';el.dataset.type=data.type;el.innerHTML='<div class="block-top"><strong>'+(<?=json_encode(['hero'=>adminT('cover'),'text'=>adminT('text_block'),'image'=>adminT('image_block'),'cta'=>adminT('cta_block'),'rooms'=>adminT('rooms_block'),'booking'=>adminT('booking_block')],JSON_UNESCAPED_UNICODE)?>[data.type])+'</strong><div><button type="button" class="btn btn-sm btn-outline-secondary up">↑</button> <button type="button" class="btn btn-sm btn-outline-secondary down">↓</button> <button type="button" class="btn btn-sm btn-outline-danger remove"><?=e(adminT('remove'))?></button></div></div><div class="row g-2"><div class="col-12"><label class="form-label"><?=e(adminT('block_title'))?></label><input class="form-control" data-f="title" value="'+esc(data.title)+'"></div><div class="col-12"><label class="form-label"><?=e(adminT('block_text'))?></label><textarea class="form-control" data-f="text" rows="3">'+esc(data.text)+'</textarea></div><div class="col-md-6"><label class="form-label"><?=e(adminT('block_image'))?></label><input class="form-control mb-2" data-f="image" value="'+esc(data.image)+'" placeholder="assets/uploads/photo.jpg"><input type="file" class="form-control form-control-sm" data-upload accept="image/jpeg,image/png,image/webp,image/gif"><div class="form-text upload-status"></div><label class="form-label mt-2"><?=e(adminT('image_alt'))?></label><input class="form-control" data-f="alt" value="'+esc(data.alt||'')+'" placeholder="Вид на горы и апартаменты"></div><div class="col-md-6"><label class="form-label"><?=e(adminT('button_url'))?></label><input class="form-control" data-f="url" value="'+esc(data.url)+'"></div><div class="col-md-6"><label class="form-label"><?=e(adminT('button_text'))?></label><input class="form-control" data-f="button" value="'+esc(data.button)+'"></div><div class="col-md-4"><label class="form-label"><?=e(adminT('block_background'))?></label><select class="form-select" data-f="background"><option value="light" '+((data.background||'light')==='light'?'selected':'')+'<?=e(adminT('light'))?></option><option value="sand" '+(data.background==='sand'?'selected':'')+'<?=e(adminT('sand'))?></option><option value="dark" '+(data.background==='dark'?'selected':'')+'<?=e(adminT('dark'))?></option><option value="white" '+(data.background==='white'?'selected':'')+'<?=e(adminT('white'))?></option></select></div><div class="col-md-4"><label class="form-label"><?=e(adminT('block_width'))?></label><select class="form-select" data-f="width"><option value="narrow" '+(data.width==='narrow'?'selected':'')+'<?=e(adminT('narrow'))?></option><option value="container" '+((data.width||'container')==='container'?'selected':'')+'<?=e(adminT('normal'))?></option><option value="wide" '+(data.width==='wide'?'selected':'')+'<?=e(adminT('wide'))?></option></select></div><div class="col-md-4"><label class="form-label"><?=e(adminT('alignment'))?></label><select class="form-select" data-f="align"><option value="left" '+((data.align||'left')==='left'?'selected':'')+'<?=e(adminT('left'))?></option><option value="center" '+(data.align==='center'?'selected':'')+'<?=e(adminT('center'))?></option><option value="right" '+(data.align==='right'?'selected':'')+'<?=e(adminT('right'))?></option></select></div></div>';
el.addEventListener('input',renderPreview);
el.querySelector('[data-upload]').addEventListener('change',async function(){
 const file=this.files[0]; if(!file)return;
 const status=el.querySelector('.upload-status');status.textContent=<?=json_encode(adminT('uploading'),JSON_UNESCAPED_UNICODE)?>;
 const fd=new FormData();fd.append('file',file);fd.append('prefix','page');fd.append('csrf',<?=json_encode($csrf)?>);
 try{const response=await fetch('upload.php',{method:'POST',body:fd,credentials:'same-origin'});const result=await response.json();
 if(!response.ok||!result.ok)throw new Error(result.error||'Ошибка загрузки');
 el.querySelector('[data-f=image]').value='assets/uploads/'+result.filename;status.textContent=<?=json_encode(adminT('uploaded'),JSON_UNESCAPED_UNICODE)?>;renderPreview();
 }catch(err){status.textContent=err.message||'Ошибка загрузки';}
 this.value='';
});
el.querySelector('.remove').onclick=()=>{el.remove();renderPreview();};el.querySelector('.up').onclick=()=>{if(el.previousElementSibling)blocksRoot.insertBefore(el,el.previousElementSibling);renderPreview();};el.querySelector('.down').onclick=()=>{if(el.nextElementSibling)blocksRoot.insertBefore(el.nextElementSibling,el);renderPreview();};blocksRoot.appendChild(el);renderPreview();}
(initialLayout.blocks||[]).forEach(addBlock);document.getElementById('add-block').onclick=()=>addBlock({type:document.getElementById('add-type').value,title:'',text:'',image:'',button:'',url:''});
document.getElementById('page-form').addEventListener('submit',e=>{document.getElementById('layout-json').value=JSON.stringify({blocks:collect()});});
</script></body></html>