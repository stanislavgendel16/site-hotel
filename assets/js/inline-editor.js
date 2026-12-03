(function () {
    const config = window.TOPTIME_INLINE_EDITOR || {};
    const pageKey = config.pageKey || 'page';
    const overrides = config.overrides && typeof config.overrides === 'object' ? config.overrides : {};
    const isAdmin = config.isAdmin === true;
    const csrf = config.csrf || '';
    const saveUrl = config.saveUrl || '';
    const main = document.querySelector('main');
    if (!main) return;

    function setPlainText(el, value) {
        while (el.firstChild) el.removeChild(el.firstChild);
        String(value).split('\n').forEach((line, index) => {
            if (index) el.appendChild(document.createElement('br'));
            el.appendChild(document.createTextNode(line));
        });
    }

    const contentRoot = main.querySelector('.content-page') || main;
    Object.entries(overrides).forEach(([key, saved]) => {
        if (key.startsWith('added-text-') && saved && saved.type === 'text') {
            const p = document.createElement('p');
            p.className = 'inline-added-text';
            p.dataset.inlineKey = key;
            setPlainText(p, saved.value || '');
            contentRoot.appendChild(p);
        } else if (key.startsWith('added-image-') && saved && saved.type === 'image' && saved.value) {
            const img = document.createElement('img');
            img.className = 'img-fluid rounded my-3 inline-added-image';
            img.alt = 'Изображение страницы';
            img.src = saved.value;
            img.dataset.inlineKey = key;
            contentRoot.appendChild(img);
        }
    });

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

    const textElements = Array.from(main.querySelectorAll('.page-content,h1,h2,h3,h4,h5,p,li')).filter(el => {
        if (el.closest('form,.booking-mini,button,nav,footer,.navbar,.site-footer,[data-no-inline-edit]')) return false;
        // Edit the plain page-content container as one text field; avoid flattening
        // nested markup in headings/paragraphs (bold, links, icons, etc.).
        if (el.classList.contains('page-content')) return true;
        return el.children.length === 0;
    });
    const imageElements = Array.from(main.querySelectorAll('img')).filter(el =>
        !el.closest('form,.booking-mini,button,nav,footer,.navbar,.site-footer,[data-no-inline-edit]')
    );

    [...textElements, ...imageElements].forEach(el => {
        const key = el.dataset.inlineKey || pathFor(el);
        const saved = overrides[key];
        if (saved && saved.type === 'text' && textElements.includes(el)) setPlainText(el, saved.value || '');
        if (saved && saved.type === 'image' && imageElements.includes(el) && saved.value) el.src = saved.value;
        el.dataset.inlineKey = key;
    });

    if (!isAdmin) return;

    const toolbar = document.createElement('div');
    toolbar.className = 'inline-editor-toolbar';
    toolbar.innerHTML = '<button type="button" class="inline-editor-toggle">Редактировать страницу</button><button type="button" class="inline-editor-add-text" hidden>Добавить текст</button><button type="button" class="inline-editor-add-image" hidden>Добавить фото</button><span class="inline-editor-status" role="status"></span>';
    document.body.appendChild(toolbar);
    const toggle = toolbar.querySelector('.inline-editor-toggle');
    const addTextButton = toolbar.querySelector('.inline-editor-add-text');
    const addImageButton = toolbar.querySelector('.inline-editor-add-image');
    const status = toolbar.querySelector('.inline-editor-status');
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
    fileInput.hidden = true;
    document.body.appendChild(fileInput);

    let active = false;
    let selectedImage = null;
    let addedCounter = 0;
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

    function attachText(el) {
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
    }

    function attachImage(el) {
        el.addEventListener('click', event => {
            if (!active) return;
            event.preventDefault();
            selectedImage = el;
            fileInput.click();
        });
    }

    textElements.forEach(attachText);
    imageElements.forEach(attachImage);

    function setMode(enabled) {
        active = enabled;
        document.body.classList.toggle('inline-editor-active', active);
        toggle.textContent = active ? 'Завершить редактирование' : 'Редактировать страницу';
        addTextButton.hidden = !active;
        addImageButton.hidden = !active;
        allEditable.forEach(el => {
            if (textElements.includes(el)) {
                el.contentEditable = active ? 'true' : 'false';
                el.spellcheck = active;
            }
            el.classList.toggle('inline-editable', active);
        });
        notify(active ? 'Нажмите на текст или фото, чтобы изменить' : '');
    }

    toggle.addEventListener('click', () => setMode(!active));

    addTextButton.addEventListener('click', () => {
        const p = document.createElement('p');
        p.className = 'inline-added-text';
        p.dataset.inlineKey = 'added-text-' + Date.now() + '-' + (++addedCounter);
        p.textContent = 'Новый текст — нажмите, чтобы изменить';
        contentRoot.appendChild(p);
        textElements.push(p);
        allEditable.push(p);
        p.classList.add('inline-editable');
        p.contentEditable = 'true';
        attachText(p);
        p.focus();
    });

    addImageButton.addEventListener('click', () => {
        const img = document.createElement('img');
        img.className = 'img-fluid rounded my-3 inline-added-image inline-editable';
        img.alt = 'Новое изображение';
        img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="640" height="240"><rect width="100%" height="100%" fill="#eee8dc"/><text x="50%" y="50%" text-anchor="middle" fill="#6b6358" font-size="22">Нажмите, чтобы загрузить фото</text></svg>');
        img.dataset.inlineKey = 'added-image-' + Date.now() + '-' + (++addedCounter);
        contentRoot.appendChild(img);
        imageElements.push(img);
        allEditable.push(img);
        attachImage(img);
        selectedImage = img;
        fileInput.click();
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
})();
