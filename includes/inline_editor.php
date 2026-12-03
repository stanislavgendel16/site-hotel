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
.inline-editor-toolbar select{max-width:170px;min-width:110px;border:1px solid rgba(255,255,255,.2);border-radius:7px;background:#302a23;color:#fff;padding:9px 10px;font:13px system-ui,sans-serif}
.inline-editor-toolbar .inline-editor-section{max-width:220px}
.inline-editor-toolbar .inline-editor-save-style{background:#e8e0d0}
main section.inline-section-selected{outline:2px dashed #c4a35a;outline-offset:-4px}
main section.inline-section-bg-light{background:#f5f2eb}
main section.inline-section-bg-sand{background:#e9dfcc}
main section.inline-section-bg-dark{background:#1a1612;color:#f8f5ee}
main section.inline-section-bg-dark h1,main section.inline-section-bg-dark h2,main section.inline-section-bg-dark h3,main section.inline-section-bg-dark p{color:inherit}
main section.inline-section-align-left,main section.inline-section-align-left .container,main section.inline-section-align-left .container *{text-align:left}
main section.inline-section-align-center,main section.inline-section-align-center .container,main section.inline-section-align-center .container *{text-align:center}
main section.inline-section-align-right,main section.inline-section-align-right .container,main section.inline-section-align-right .container *{text-align:right}
main section.inline-section-bg-dark a{color:#d9bd7a}
main section.inline-section-width-narrow>.container,main section.inline-section-width-narrow .container{max-width:760px}
main section.inline-section-width-wide>.container,main section.inline-section-width-wide .container{max-width:1440px}
main section.inline-section-padding-compact{padding-top:2rem!important;padding-bottom:2rem!important}
main section.inline-section-padding-normal{padding-top:4rem!important;padding-bottom:4rem!important}
main section.inline-section-padding-spacious{padding-top:6rem!important;padding-bottom:6rem!important}
.inline-editor-toolbar button:disabled{opacity:.4;cursor:not-allowed}

.inline-editor-active .inline-editable{outline:1px dashed #c4a35a;outline-offset:3px;cursor:text}
.inline-editor-active img.inline-editable{cursor:pointer;outline:2px dashed #c4a35a}
@media(max-width:700px){.inline-editor-toolbar{left:10px;right:10px;bottom:10px;justify-content:center}.inline-editor-status{max-width:100%;width:100%;text-align:center}}
</style>
