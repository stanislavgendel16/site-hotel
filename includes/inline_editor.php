<?php
$inlinePageKey = (string)($inlinePageKey ?? $currentPage ?? basename($_SERVER['PHP_SELF'] ?? 'page'));
$inlinePageKey = preg_replace('/[^a-zA-Z0-9_-]/', '-', $inlinePageKey);
if ($inlinePageKey === '') $inlinePageKey = 'page';
// Texts/photos/links are stored per language (e.g. "home__ru"),
// section styles and order stay shared under the base key ("home").
$inlineLang = currentLang();
$inlineLangPageKey = $inlinePageKey . '__' . $inlineLang;
$inlineBase = json_decode((string)getSetting('inline_content_' . $inlinePageKey, '{}'), true);
$inlineLangRaw = json_decode((string)getSetting('inline_content_' . $inlineLangPageKey, '{}'), true);
if (!is_array($inlineBase)) $inlineBase = [];
if (!is_array($inlineLangRaw)) $inlineLangRaw = [];
$inlineOverrides = array_merge($inlineBase, $inlineLangRaw);
$inlineIsAdmin = !empty($_SESSION['admin_logged_in']);
$inlineCsrf = '';
if ($inlineIsAdmin) {
    if (empty($_SESSION['admin_csrf'])) $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
    $inlineCsrf = $_SESSION['admin_csrf'];
}
?>
<script>
window.TOPTIME_INLINE_EDITOR = {
    pageKey: <?= json_encode($inlinePageKey, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,
    langPageKey: <?= json_encode($inlineLangPageKey, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,
    lang: <?= json_encode($inlineLang) ?>,
    overrides: <?= json_encode($inlineOverrides, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,
    isAdmin: <?= $inlineIsAdmin ? 'true' : 'false' ?>,
    csrf: <?= json_encode($inlineCsrf) ?>,
    saveUrl: <?= json_encode(url('admin/inline-save.php')) ?>
};
</script>
<script src="<?= e(url('assets/js/inline-editor.js')) ?>" defer></script>
<style>
.inline-editor-toolbar{position:fixed;left:12px;right:12px;bottom:12px;z-index:99999;display:flex;flex-direction:column;gap:8px;padding:10px 12px;background:rgba(26,22,18,.96);color:#fff;border:1px solid rgba(196,163,90,.45);border-radius:12px;box-shadow:0 12px 40px rgba(0,0,0,.35);font:14px/1.4 system-ui,sans-serif;backdrop-filter:blur(8px)}
.inline-editor-group{display:flex;align-items:center;gap:8px;flex-wrap:wrap}
.inline-editor-toolbar button{border:0;border-radius:8px;background:#c4a35a;color:#1a1612;padding:9px 13px;font-weight:600;font-size:13px;cursor:pointer;white-space:nowrap}
.inline-editor-toolbar button:hover{filter:brightness(1.08)}
.inline-editor-toggle{background:#e8c87e!important;font-size:14px!important}
.inline-editor-reset-style{background:#e8e0d0!important}
.inline-added-remove{background:#a93226!important;color:#fff!important;margin:-6px 0 12px;padding:5px 10px!important;font-size:12px!important}
.inline-editor-status{color:rgba(255,255,255,.85);font-size:13px;min-width:60px}
.inline-editor-status.is-error{color:#ffb4a9}
.inline-editor-toolbar select{max-width:200px;border:1px solid rgba(255,255,255,.25);border-radius:8px;background:#302a23;color:#fff;padding:8px 10px;font:13px system-ui,sans-serif}
.inline-editor-toolbar button:disabled{opacity:.4;cursor:not-allowed}
main section.inline-section-selected{outline:2px dashed #c4a35a;outline-offset:-4px}
main section.inline-section-bg-light{background:#f5f2eb}
main section.inline-section-bg-sand{background:#e9dfcc}
main section.inline-section-bg-dark{background:#1a1612;color:#f8f5ee}
main section.inline-section-bg-dark h1,main section.inline-section-bg-dark h2,main section.inline-section-bg-dark h3,main section.inline-section-bg-dark h4,main section.inline-section-bg-dark p{color:inherit}
main section.inline-section-align-left,main section.inline-section-align-left .container,main section.inline-section-align-left .container *{text-align:left}
main section.inline-section-align-center,main section.inline-section-align-center .container,main section.inline-section-align-center .container *{text-align:center}
main section.inline-section-align-right,main section.inline-section-align-right .container,main section.inline-section-align-right .container *{text-align:right}
main section.inline-section-bg-dark a{color:#d9bd7a}
main section.inline-section-width-narrow>.container,main section.inline-section-width-narrow .container{max-width:760px}
main section.inline-section-width-wide>.container,main section.inline-section-width-wide .container{max-width:1440px}
main section.inline-section-padding-compact{padding-top:2rem!important;padding-bottom:2rem!important}
main section.inline-section-padding-normal{padding-top:4rem!important;padding-bottom:4rem!important}
main section.inline-section-padding-spacious{padding-top:6rem!important;padding-bottom:6rem!important}
.inline-editor-active .inline-editable{outline:1px dashed #c4a35a;outline-offset:3px;cursor:text;transition:outline-color .2s}
.inline-editor-active .inline-editable:hover{outline-style:solid}
.inline-editor-active img.inline-editable,.inline-editor-active [data-inline-image].inline-editable,.inline-editor-active .img-placeholder.inline-editable,.inline-editor-active .room-card-img.inline-editable,.inline-editor-active .guide-card.inline-editable{cursor:pointer;outline:2px dashed #c4a35a}
.inline-editor-active a.inline-link-selected{outline:2px solid #c4a35a;outline-offset:3px;border-radius:4px}
.img-placeholder.has-photo,.room-card-img.has-photo{padding:0}
.img-placeholder.has-photo>span,.room-card-img.has-photo>span{display:none}
.img-placeholder.has-photo>.img-placeholder{display:none}
.room-card-img img.inline-photo,.img-placeholder img.inline-photo{width:100%;height:100%;object-fit:cover;display:block}
@media(max-width:700px){.inline-editor-toolbar{font-size:13px}.inline-editor-status{width:100%}}
</style>
