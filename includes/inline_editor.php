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
(function () {
    const pageKey = <?= json_encode($inlinePageKey, JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
    const overrides = <?= json_encode($inlineOverrides, JSON_UNESCAPED_UNICODE|JSON_HEX_TAG|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_HEX_AMP) ?>;
    const isAdmin = <?= $inlineIsAdmin ? 'true' : 'false' ?>;
    const csrf = <?= json_encode($inlineCsrf) ?>;
    const saveUrl = <?= json_encode(url('admin/inline-save.php')) ?>;
    const main = document.querySelector('main');
    if (!main) return;

    function pathFor(el) {
        const parts = [];
        let node = el;
        while (node && node !== main) {
            let index = 1;
            let prev = node.previousElementSibling;
            while (prev) {
                if (prev.tagName === node.tagName) index++;
                prev = prev.previousElementSibling;
            }
            parts.unshift(node.tagName.toLowerCase() + ':nth-of-type(' + index + ')');
            node = node.parentElement;
        }
        return parts.join('>');
    }

    function setPlainText(el, value) {
        while (el.firstChild) el.removeChild(el.firstChild);
        String(value).split('\n').forEach((line, index) => {
            if (index) el.appendChild(document.createElement('br'));
            el.appendChild(document.createTextNode(line));
        });
    }

    const textSelector = 'h1,h2,h3,h4,h5,p,li';
    const textElements = Array.from(main.querySelectorAll(textSelector)).filter(el =>
        !el.closest('form,.booking-mini,button,nav,footer,.navbar,.site-footer,[data-no-inline-edit]')
    );
    const imageElements = Array.from(main.querySelectorAll('img')).filter(el =>
        !el.closest('form,.booking-mini,button,nav,footer,.navbar,.site-footer,[data-no-inline-edit]')
    );

    [...textElements, ...imageElements].forEach(el => {
        const key = pathFor(el);
        const saved = overrides[key];
        if (saved && saved.type === 'text' && textElements.includes(el)) setPlainText(el, saved.value || '');
        if (saved && saved.type === 'image' && imageElements.includes(el) && saved.value) el.src = saved.value;
        el.dataset.inlineKey = key;
    });

    if (!isAdmin) return;

    const toolbar = document.createElement('div');
    toolbar.className = 'inline-editor-toolbar';
    toolbar.innerHTML = '<button type="button" class="inline-editor-toggle">Редактировать страницу</button><span class="inline-editor-status" role="status"></span>';
    document.body.appendChild(toolbar);
    const toggle = toolbar.querySelector('button');
    const status = toolbar.querySelector('.inline-editor-status');
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
    fileInput.hidden = true;
    document.body.appendChild(fileInput);

    let active = false;
    let selectedImage = null;
    const allEditable = [...textElements, ...imageElements];

    function notify(message, failed) {
        status.textContent = message;
        status.classList.toggle('is-error', !!failed);
    }

    async function save(payload, file) {
        const form = new FormData();
        form.append('csrf_token', csrf);
        form.append('page_key', pageKey);
        form.append('element_key', payload.key);
        form.append('type', payload.type);
        if (payload.value !== undefined) form.append('value', payload.value);
        if (file) form.append('image', file);
        notify('Сохранение…');
        try {
            const response = await fetch(saveUrl, { method: 'POST', body: form, credentials: 'same-origin' });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.error || 'Не удалось сохранить');
            notify('Сохранено');
            return result;
        } catch (error) {
            notify(error.message || 'Ошибка сохранения', true);
            throw error;
        }
    }

    function setMode(enabled) {
        active = enabled;
        document.body.classList.toggle('inline-editor-active', active);
        toggle.textContent = active ? 'Завершить редактирование' : 'Редактировать страницу';
        allEditable.forEach(el => {
            if (textElements.includes(el)) {
                el.contentEditable = active ? 'true' : 'false';
                el.spellcheck = active;
            }
            el.classList.toggle('inline-editable', active);
        });
        notify(active ? 'Нажмите на текст или изображение, чтобы изменить его' : '');
    }

    textElements.forEach(el => {
        el.addEventListener('blur', async () => {
            if (!active) return;
            const value = el.innerText.replace(/\r/g, '');
            try { await save({ key: el.dataset.inlineKey, type: 'text', value }); } catch (_) {}
        });
        el.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                el.blur();
                setMode(false);
            }
        });
    });

    imageElements.forEach(el => {
        el.addEventListener('click', event => {
            if (!active) return;
            event.preventDefault();
            selectedImage = el;
            fileInput.click();
        });
    });

    fileInput.addEventListener('change', async () => {
        if (!selectedImage || !fileInput.files || !fileInput.files[0]) return;
        try {
            const result = await save({ key: selectedImage.dataset.inlineKey, type: 'image' }, fileInput.files[0]);
            if (result.url) selectedImage.src = result.url;
        } catch (_) {}
        fileInput.value = '';
        selectedImage = null;
    });

    toggle.addEventListener('click', () => setMode(!active));
})();
</script>
<style>
.inline-editor-toolbar{position:fixed;right:18px;bottom:18px;z-index:99999;display:flex;align-items:center;gap:12px;padding:10px 12px;background:#1a1612;color:#fff;border-radius:10px;box-shadow:0 8px 30px rgba(0,0,0,.22);font:14px/1.4 system-ui,sans-serif}
.inline-editor-toggle{border:0;border-radius:7px;background:#c4a35a;color:#1a1612;padding:10px 14px;font-weight:600;cursor:pointer}
.inline-editor-status{max-width:220px;color:rgba(255,255,255,.8)}
.inline-editor-status.is-error{color:#ffb4a9}
.inline-editor-active .inline-editable{outline:1px dashed #c4a35a;outline-offset:3px;cursor:text}
.inline-editor-active img.inline-editable{cursor:pointer;outline:2px dashed #c4a35a}
@media(max-width:600px){.inline-editor-toolbar{left:10px;right:10px;bottom:10px;justify-content:space-between}.inline-editor-status{max-width:42%}}
</style>
