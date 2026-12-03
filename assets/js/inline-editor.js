(function () {
    const config = window.TOPTIME_INLINE_EDITOR || {};
    const pageKey = config.pageKey || 'page';
    const overrides = config.overrides && typeof config.overrides === 'object' ? config.overrides : {};
    const isAdmin = config.isAdmin === true;
    const csrf = config.csrf || '';
    const saveUrl = config.saveUrl || '';
    const main = document.querySelector('main');
    if (!main) return;

    function applySectionStyle(section, style) {
        const backgrounds = ['default', 'light', 'sand', 'dark'];
        const alignments = ['left', 'center', 'right'];
        const widths = ['normal', 'narrow', 'wide'];
        const paddings = ['compact', 'normal', 'spacious'];
        section.classList.remove('inline-section-bg-light', 'inline-section-bg-sand', 'inline-section-bg-dark');
        section.classList.remove('inline-section-align-left', 'inline-section-align-center', 'inline-section-align-right');
        section.classList.remove('inline-section-width-normal', 'inline-section-width-narrow', 'inline-section-width-wide');
        section.classList.remove('inline-section-padding-compact', 'inline-section-padding-normal', 'inline-section-padding-spacious');
        const background = backgrounds.includes(style.background) ? style.background : 'default';
        const alignment = alignments.includes(style.alignment) ? style.alignment : 'left';
        const width = widths.includes(style.width) ? style.width : 'normal';
        const padding = paddings.includes(style.padding) ? style.padding : 'normal';
        if (background !== 'default') section.classList.add('inline-section-bg-' + background);
        section.classList.add('inline-section-align-' + alignment);
        section.classList.add('inline-section-width-' + width);
        section.classList.add('inline-section-padding-' + padding);
    }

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

    const sectionElements = Array.from(main.children).filter(el => el.tagName === 'SECTION');
    sectionElements.forEach((section, index) => {
        const key = 'section-style-' + (index + 1);
        section.dataset.inlineSectionKey = key;
        const saved = overrides[key];
        if (saved && saved.type === 'section_style' && saved.value) applySectionStyle(section, saved.value);
    });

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
    const linkElements = Array.from(main.querySelectorAll('a[href]')).filter(el =>
        !el.closest('form,.booking-mini,button,nav,footer,.navbar,.site-footer,[data-no-inline-edit]')
    );

    [...textElements, ...imageElements].forEach(el => {
        const key = el.dataset.inlineKey || pathFor(el);
        const saved = overrides[key];
        if (saved && saved.type === 'text' && textElements.includes(el)) setPlainText(el, saved.value || '');
        if (saved && saved.type === 'image' && imageElements.includes(el) && saved.value) el.src = saved.value;
        el.dataset.inlineKey = key;
    });

    // Restore the saved order only after element keys have been assigned from
    // the original server markup, keeping text/image override keys stable.
    const savedOrder = overrides['section-order'];
    if (savedOrder && savedOrder.type === 'section_order' && Array.isArray(savedOrder.value)) {
        const byKey = new Map(sectionElements.map(section => [section.dataset.inlineSectionKey, section]));
        savedOrder.value.forEach(key => {
            const section = byKey.get(key);
            if (section && section.parentNode === main) main.appendChild(section);
        });
    }

    linkElements.forEach(el => {
        const key = el.dataset.inlineKey || pathFor(el);
        const saved = overrides[key];
        if (saved && saved.type === 'link' && saved.value && typeof saved.value === 'object') {
            if (typeof saved.value.text === 'string') el.textContent = saved.value.text;
            if (typeof saved.value.href === 'string') el.setAttribute('href', saved.value.href);
        }
        el.dataset.inlineKey = key;
    });

    if (!isAdmin) return;

    const toolbar = document.createElement('div');
    toolbar.className = 'inline-editor-toolbar';
    toolbar.innerHTML = '<button type="button" class="inline-editor-toggle">Редактировать страницу</button><button type="button" class="inline-editor-link" hidden>Изменить ссылку</button><button type="button" class="inline-editor-add-text" hidden>Добавить текст</button><button type="button" class="inline-editor-add-image" hidden>Добавить фото</button><select class="inline-editor-section" aria-label="Выбрать секцию" hidden></select><select class="inline-editor-bg" aria-label="Фон секции" hidden><option value="default">Фон: исходный</option><option value="light">Светлый</option><option value="sand">Песочный</option><option value="dark">Тёмный</option></select><select class="inline-editor-align" aria-label="Выравнивание секции" hidden><option value="left">Слева</option><option value="center">По центру</option><option value="right">Справа</option></select><select class="inline-editor-width" aria-label="Ширина секции" hidden><option value="normal">Обычная ширина</option><option value="narrow">Узкая</option><option value="wide">Широкая</option></select><select class="inline-editor-padding" aria-label="Отступы секции" hidden><option value="compact">Маленькие отступы</option><option value="normal">Обычные отступы</option><option value="spacious">Большие отступы</option></select><button type="button" class="inline-editor-move-up" hidden>↑ Выше</button><button type="button" class="inline-editor-move-down" hidden>↓ Ниже</button><button type="button" class="inline-editor-save-style" hidden>Сохранить стиль блока</button><span class="inline-editor-status" role="status"></span>';
    document.body.appendChild(toolbar);
    const toggle = toolbar.querySelector('.inline-editor-toggle');
    const editLinkButton = toolbar.querySelector('.inline-editor-link');
    const addTextButton = toolbar.querySelector('.inline-editor-add-text');
    const addImageButton = toolbar.querySelector('.inline-editor-add-image');
    const sectionSelect = toolbar.querySelector('.inline-editor-section');
    const backgroundSelect = toolbar.querySelector('.inline-editor-bg');
    const alignmentSelect = toolbar.querySelector('.inline-editor-align');
    const widthSelect = toolbar.querySelector('.inline-editor-width');
    const paddingSelect = toolbar.querySelector('.inline-editor-padding');
    const moveUpButton = toolbar.querySelector('.inline-editor-move-up');
    const moveDownButton = toolbar.querySelector('.inline-editor-move-down');
    const saveStyleButton = toolbar.querySelector('.inline-editor-save-style');

    sectionElements.forEach((section, index) => {
        const option = document.createElement('option');
        option.value = section.dataset.inlineSectionKey;
        const heading = section.querySelector('h1,h2,h3');
        option.textContent = 'Блок ' + (index + 1) + (heading && heading.innerText.trim() ? ' · ' + heading.innerText.trim().slice(0, 24) : '');
        sectionSelect.appendChild(option);
    });

    function selectedSection() {
        return sectionElements.find(section => section.dataset.inlineSectionKey === sectionSelect.value) || null;
    }

    function loadSectionControls() {
        const section = selectedSection();
        if (!section) return;
        const saved = overrides[section.dataset.inlineSectionKey];
        const style = saved && saved.type === 'section_style' ? saved.value : {};
        backgroundSelect.value = style.background || 'default';
        alignmentSelect.value = style.alignment || 'left';
        widthSelect.value = style.width || 'normal';
        paddingSelect.value = style.padding || 'normal';
        sectionElements.forEach(item => item.classList.toggle('inline-section-selected', item === section && active));
    }

    sectionSelect.addEventListener('change', loadSectionControls);
    async function moveSelectedSection(direction) {
        const section = selectedSection();
        if (!section) return;
        const siblings = Array.from(section.parentElement.children).filter(item => item.tagName === 'SECTION');
        const index = siblings.indexOf(section);
        const sibling = siblings[index + direction];
        if (!sibling) return;
        if (direction < 0) section.parentNode.insertBefore(section, sibling);
        else section.parentNode.insertBefore(sibling, section);
        const order = Array.from(main.children).filter(item => item.tagName === 'SECTION').map(item => item.dataset.inlineSectionKey);
        try {
            await save({ key: 'section-order', type: 'section_order', value: JSON.stringify(order) });
            sectionSelect.value = section.dataset.inlineSectionKey;
            loadSectionControls();
            notify('Порядок блоков сохранён');
        } catch (_) {
            notify('Не удалось сохранить порядок блоков', true);
        }
    }
    moveUpButton.addEventListener('click', () => moveSelectedSection(-1));
    moveDownButton.addEventListener('click', () => moveSelectedSection(1));
    saveStyleButton.addEventListener('click', async () => {
        const section = selectedSection();
        if (!section) return;
        const style = {
            background: backgroundSelect.value,
            alignment: alignmentSelect.value,
            width: widthSelect.value,
            padding: paddingSelect.value
        };
        try {
            await save({ key: section.dataset.inlineSectionKey, type: 'section_style', value: JSON.stringify(style) });
            overrides[section.dataset.inlineSectionKey] = { type: 'section_style', value: style };
            applySectionStyle(section, style);
        } catch (_) {}
    });
    const status = toolbar.querySelector('.inline-editor-status');
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
    fileInput.hidden = true;
    document.body.appendChild(fileInput);

    let active = false;
    let selectedImage = null;
    let selectedLink = null;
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
    linkElements.forEach(el => el.addEventListener('click', event => {
        if (!active) return;
        event.preventDefault();
        selectedLink = el;
        editLinkButton.hidden = false;
        notify('Ссылка выбрана — измените её в панели');
    }));
    editLinkButton.addEventListener('click', async () => {
        if (!selectedLink) return;
        const text = window.prompt('Текст ссылки:', selectedLink.textContent.trim());
        if (text === null) return;
        const href = window.prompt('Адрес ссылки (URL):', selectedLink.getAttribute('href') || '');
        if (href === null) return;
        try {
            const value = { text: text.trim(), href: href.trim() };
            await save({ key: selectedLink.dataset.inlineKey, type: 'link', value: JSON.stringify(value) });
            selectedLink.textContent = value.text;
            selectedLink.setAttribute('href', value.href);
            overrides[selectedLink.dataset.inlineKey] = { type: 'link', value };
            notify('Ссылка сохранена');
        } catch (_) {}
    });

    function setMode(enabled) {
        active = enabled;
        document.body.classList.toggle('inline-editor-active', active);
        toggle.textContent = active ? 'Завершить редактирование' : 'Редактировать страницу';
        editLinkButton.hidden = !active || !selectedLink;
        addTextButton.hidden = !active;
        addImageButton.hidden = !active;
        sectionSelect.hidden = !active || sectionElements.length === 0;
        backgroundSelect.hidden = !active || sectionElements.length === 0;
        alignmentSelect.hidden = !active || sectionElements.length === 0;
        widthSelect.hidden = !active || sectionElements.length === 0;
        paddingSelect.hidden = !active || sectionElements.length === 0;
        moveUpButton.hidden = !active || sectionElements.length === 0;
        moveDownButton.hidden = !active || sectionElements.length === 0;
        saveStyleButton.hidden = !active || sectionElements.length === 0;
        sectionElements.forEach(section => section.classList.toggle('inline-section-selected', active && section.dataset.inlineSectionKey === sectionSelect.value));
        allEditable.forEach(el => {
            if (textElements.includes(el)) {
                el.contentEditable = active ? 'true' : 'false';
                el.spellcheck = active;
            }
            el.classList.toggle('inline-editable', active);
        });
        if (active) loadSectionControls();
        notify(active ? 'Меняйте текст, фото и оформление выбранного блока' : '');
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
