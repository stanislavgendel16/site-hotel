<?php
$inlinePageKey = (string)($inlinePageKey ?? $currentPage ?? basename($_SERVER['PHP_SELF'] ?? 'page'));
$inlinePageKey = preg_replace('/[^a-zA-Z0-9_-]/', '-', $inlinePageKey);
$inlineRaw = (string)getSetting('inline_content_' . $inlinePageKey, '{}');
$inlineOverrides = json_decode($inlineRaw, true);
if (!is_array($inlineOverrides)) $inlineOverrides = [];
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
    overrides: <?= json_encode($inlineOverrides, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>,
    isAdmin: <?= $inlineIsAdmin ? 'true' : 'false' ?>,
    csrf: <?= json_encode($inlineCsrf) ?>,
    saveUrl: <?= json_encode(url('admin/inline-save.php')) ?>
};
</script>
<script src="<?= e(url('assets/js/inline-editor.js')) ?>" defer></script>
<style>
.inline-editor-toolbar{position:fixed;right:18px;bottom:18px;z-index:99999;display:flex;align-items:center;gap:8px;flex-wrap:wrap;padding:10px 12px;background:#1a1612;color:#fff;border-radius:10px;box-shadow:0 8px 30px rgba(0,0,0,.22);font:14px/1.4 system-ui,sans-serif}
.inline-editor-toolbar button{border:0;border-radius:7px;background:#c4a35a;color:#1a1612;padding:10px 14px;font-weight:600;cursor:pointer}
.inline-editor-status{max-width:220px;color:rgba(255,255,255,.8)}
.inline-editor-status.is-error{color:#ffb4a9}
.inline-editor-active .inline-editable{outline:1px dashed #c4a35a;outline-offset:3px;cursor:text}
.inline-editor-active img.inline-editable{cursor:pointer;outline:2px dashed #c4a35a}
@media(max-width:700px){.inline-editor-toolbar{left:10px;right:10px;bottom:10px;justify-content:center}.inline-editor-status{max-width:100%;width:100%;text-align:center}}
</style>
