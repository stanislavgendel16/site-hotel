/* TOPTIME visual editor v2.1.
 * - Edits texts incl. inline formatting (br, strong, em, span, icons nearby)
 * - Edits photos incl. placeholders and card images
 * - Texts/photos/links are stored per language; section style & order are shared
 */
(function () {
    const config = window.TOPTIME_INLINE_EDITOR || {};
    const basePageKey = config.pageKey || 'page';
    const langPageKey = config.langPageKey || basePageKey;
    const overrides = config.overrides && typeof config.overrides === 'object' ? config.overrides : {};
    const isAdmin = config.isAdmin === true;
    const csrf = config.csrf || '';
    const saveUrl = config.saveUrl || '';
    const main = document.querySelector('main');
    if (!main) return;

    const INLINE_TAGS = ['BR', 'STRONG', 'EM', 'B', 'I', 'U', 'SMALL', 'SPAN', 'CODE', 'SUP', 'SUB'];
    const EXCLUDED_TAGS = ['INPUT', 'SELECT', 'TEXTAREA', 'OPTION', 'BUTTON', 'SCRIPT', 'STYLE'];

    /* ---------- helpers ---------- */

    function sanitizeInlineHtml(html) {
        return String(html)
            .replace(/<script[\s\S]*?<\/script>/gi, '')
            .replace(/<style[\s\S]*?<\/style>/gi, '')
            .replace(/<!--[\s\S]*?-->/g, '')
            .replace(/<\/(div|p)>\s*<(div|p)[^>]*>/gi, '<br>')
            .replace(/<\/?(div|p)[^>]*>/gi, '')
            .replace(/<\/?([a-z][a-z0-9]*)\b[^>]*>/gi, function (m, tag) {
                tag = String(tag).toLowerCase();
                if (INLINE_TAGS.map(function (t) { return t.toLowerCase(); }).indexOf(tag) === -1) return '';
                if (m.charAt(1) === '/') return '</' + tag + '>';
                return tag === 'br' ? '<br>' : '<' + tag + '>';
            });
    }

    function setPlainText(el, value) {
        while (el.firstChild) el.removeChild(el.firstChild);
        String(value).split('\n').forEach((line, index) => {
            if (index) el.appendChild(document.createElement('br'));
            el.appendChild(document.createTextNode(line));
        });
    }

    function usesInlineHtml(el) {
        return el.querySelector('br,strong,em,b,i,u,small,span,code,sup,sub') !== null;
    }

    function looksLikeHtml(value) {
        return /<\s*(br|strong|em|b|i|u|small|span|code|sup|sub)[\s>/]/i.test(String(value));
    }

    function getTextValue(el) {
        if (usesInlineHtml(el)) return sanitizeInlineHtml(el.innerHTML);
        return el.innerText.replace(/\r/g, '');
    }

    function setTextValue(el, value) {
        value = value == null ? '' : String(value);
        if (usesInlineHtml(el) || looksLikeHtml(value)) {
            el.innerHTML = sanitizeInlineHtml(value).replace(/\n/g, '<br>');
        } else {
            setPlainText(el, value);
        }
    }

    function applySectionStyle(section, style) {
        style = style || {};
        section.classList.remove('inline-section-bg-light', 'inline-section-bg-sand', 'inline-section-bg-dark');
        section.classList.remove('inline-section-align-left', 'inline-section-align-center', 'inline-section-align-right');
        section.classList.remove('inline-section-width-narrow', 'inline-section-width-wide');
        section.classList.remove('inline-section-padding-compact', 'inline-section-padding-normal', 'inline-section-padding-spacious');
        const backgrounds = ['light', 'sand', 'dark'];
        const alignments = ['left', 'center', 'right'];
        const widths = ['narrow', 'wide'];
        const paddings = ['compact', 'normal', 'spacious'];
        if (backgrounds.includes(style.background)) section.classList.add('inline-section-bg-' + style.background);
        if (alignments.includes(style.alignment)) section.classList.add('inline-section-align-' + style.alignment);
        if (widths.includes(style.width)) section.classList.add('inline-section-width-' + style.width);
        if (paddings.includes(style.padding)) section.classList.add('inline-section-padding-' + style.padding);
    }

    function applyImage(el, src) {
        if (!src) return;
        if (el.tagName === 'IMG') {
            el.src = src;
            return;
        }
        el.classList.add('has-photo');
        let img = el.querySelector('img.inline-photo');
        if (!img) {
            img = document.createElement('img');
            img.className = 'inline-photo';
            img.alt = '';
            el.insertBefore(img, el.firstChild);
        }
        img.src = src;
    }

    function setLinkText(a, text) {
        const kids = Array.from(a.childNodes);
        const textNodes = kids.filter(n => n.nodeType === 3 && n.textContent.trim() !== '');
        if (!kids.some(n => n.nodeType === 1)) {
            a.textContent = text;
            return;
        }
        if (textNodes.length) {
            // Keep icons/elements, replace the largest text part.
            let best = textNodes[0];
            textNodes.forEach(n => { if (n.textContent.length > best.textContent.length) best = n; });
            const leading = /^(\s*)/.exec(best.textContent)[1] || ' ';
            best.textContent = leading + text;
            textNodes.forEach(n => { if (n !== best) n.textContent = n.textContent.trim() === '' ? n.textContent : ''; });
        } else {
            a.insertBefore(document.createTextNode(' ' + text), a.firstChild);
        }
    }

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

    function isExcluded(el) {
        if (EXCLUDED_TAGS.includes(el.tagName)) return true;
        return !!el.closest('nav,footer,.navbar,.site-footer,.hero-slider-nav,.inline-editor-toolbar,[data-no-inline-edit]');
    }

    function isTextEditable(el) {
        if (el.tagName === 'A' && el.hasAttribute('href')) return false; // links have their own editor
        if (el.classList.contains('page-content')) return true;
        // Strict: every child element must be a flat inline tag, otherwise
        // saving plain text would destroy nested links/blocks.
        const children = Array.from(el.children);
        for (const c of children) {
            if (INLINE_TAGS.indexOf(c.tagName) === -1) return false;
            if (c.children.length > 0) return false;
        }
        if (!el.dataset.inlineKey && el.querySelector('[data-inline-key]')) return false; // edit inner keyed node instead
        if (el.dataset.inlineKey) return true; // keyed nodes stay editable even when emptied
        return el.textContent.trim() !== '';
    }

    /* ---------- collect elements ---------- */

    const contentRoot = main.querySelector('.content-page') || main;

    // Restore added blocks first.
    Object.entries(overrides).forEach(([key, saved]) => {
        if (key.startsWith('added-text-') && saved && saved.type === 'text') {
            const p = document.createElement('p');
            p.className = 'inline-added-text';
            p.dataset.inlineKey = key;
            setTextValue(p, saved.value || '');
            contentRoot.appendChild(p);
        } else if (key.startsWith('added-image-') && saved && saved.type === 'image' && saved.value) {
            const img = document.createElement('img');
            img.className = 'img-fluid rounded my-3 inline-added-image';
            img.alt = '';
            img.src = saved.value;
            img.dataset.inlineKey = key;
            contentRoot.appendChild(img);
        }
    });

    const sectionElements = Array.from(main.children).filter(el => el.tagName === 'SECTION');
    sectionElements.forEach((section, index) => {
        const key = 'section-style-' + (index + 1);
        section.dataset.inlineSectionKey = key;
        const saved = overrides[key];
        if (saved && saved.type === 'section_style' && saved.value) applySectionStyle(section, saved.value);
    });

    const textCandidates = Array.from(main.querySelectorAll(
        '.page-content,h1,h2,h3,h4,h5,h6,p,li,.badge,.hero-badge,.hero-pill,[data-inline-key]'
    )).filter(el => !isExcluded(el) && isTextEditable(el));

    const imageCandidates = Array.from(main.querySelectorAll(
        'img,[data-inline-image],.img-placeholder,.room-card-img,.guide-card'
    )).filter(el => {
        if (isExcluded(el)) return false;
        if (el.closest('.inline-editor-toolbar')) return false;
        // Skip tiny icons/logos.
        if (el.tagName === 'IMG') {
            const w = el.naturalWidth || el.width || 100;
            if (w < 24 && el.src && el.src.startsWith('data:')) return false;
        }
        return true;
    });

    const linkCandidates = Array.from(main.querySelectorAll('a[href]')).filter(el => !isExcluded(el));

    function keyFor(el, prefix) {
        if (el.dataset.inlineKey) return el.dataset.inlineKey;
        if (prefix === 'img' && el.dataset.inlineImage) return 'img:' + el.dataset.inlineImage;
        return pathFor(el);
    }

    textCandidates.forEach(el => {
        const key = keyFor(el, 'text');
        const saved = overrides[key];
        if (saved && saved.type === 'text') setTextValue(el, saved.value || '');
        el.dataset.inlineKey = key;
    });

    imageCandidates.forEach(el => {
        const key = keyFor(el, 'img');
        const saved = overrides[key];
        if (saved && saved.type === 'image' && saved.value) applyImage(el, saved.value);
        el.dataset.inlineKey = key;
    });

    // Restore saved section order AFTER keys are assigned from original markup.
    const savedOrder = overrides['section-order'];
    if (savedOrder && savedOrder.type === 'section_order' && Array.isArray(savedOrder.value)) {
        const byKey = new Map(sectionElements.map(section => [section.dataset.inlineSectionKey, section]));
        savedOrder.value.forEach(key => {
            const section = byKey.get(key);
            if (section && section.parentNode === main) main.appendChild(section);
        });
    }

    linkCandidates.forEach(el => {
        const key = keyFor(el, 'link');
        const saved = overrides[key];
        if (saved && saved.type === 'link' && saved.value && typeof saved.value === 'object') {
            if (typeof saved.value.text === 'string' && saved.value.text !== '') setLinkText(el, saved.value.text);
            if (typeof saved.value.href === 'string' && saved.value.href !== '') el.setAttribute('href', saved.value.href);
        }
        el.dataset.inlineKey = key;
    });

    if (!isAdmin) return;

    /* ---------- admin toolbar ---------- */

    const toolbar = document.createElement('div');
    toolbar.className = 'inline-editor-toolbar';
    toolbar.innerHTML =
        '<div class="inline-editor-group">' +
            '<button type="button" class="inline-editor-toggle">Редактировать страницу</button>' +
            '<span class="inline-editor-status" role="status"></span>' +
        '</div>' +
        '<div class="inline-editor-group inline-editor-controls" hidden>' +
            '<button type="button" class="inline-editor-link" disabled>Изменить ссылку</button>' +
            '<button type="button" class="inline-editor-add-text">+ Текст</button>' +
            '<button type="button" class="inline-editor-add-image">+ Фото</button>' +
        '</div>' +
        '<div class="inline-editor-group inline-editor-controls" hidden>' +
            '<select class="inline-editor-section" aria-label="Выбрать блок"></select>' +
            '<select class="inline-editor-bg" aria-label="Фон блока">' +
                '<option value="">Фон: как было</option>' +
                '<option value="light">Светлый</option>' +
                '<option value="sand">Песочный</option>' +
                '<option value="dark">Тёмный</option>' +
            '</select>' +
            '<select class="inline-editor-align" aria-label="Выравнивание">' +
                '<option value="">Выравнивание: как было</option>' +
                '<option value="left">Слева</option>' +
                '<option value="center">По центру</option>' +
                '<option value="right">Справа</option>' +
            '</select>' +
            '<select class="inline-editor-width" aria-label="Ширина">' +
                '<option value="">Ширина: как было</option>' +
                '<option value="narrow">Узкая</option>' +
                '<option value="wide">Широкая</option>' +
            '</select>' +
            '<select class="inline-editor-padding" aria-label="Отступы">' +
                '<option value="">Отступы: как было</option>' +
                '<option value="compact">Маленькие</option>' +
                '<option value="normal">Обычные</option>' +
                '<option value="spacious">Большие</option>' +
            '</select>' +
            '<button type="button" class="inline-editor-move-up" title="Переместить блок выше">↑</button>' +
            '<button type="button" class="inline-editor-move-down" title="Переместить блок ниже">↓</button>' +
            '<button type="button" class="inline-editor-save-style">Сохранить стиль</button>' +
            '<button type="button" class="inline-editor-reset-style">Сбросить</button>' +
        '</div>';
    document.body.appendChild(toolbar);

    const toggle = toolbar.querySelector('.inline-editor-toggle');
    const status = toolbar.querySelector('.inline-editor-status');
    const controlGroups = Array.from(toolbar.querySelectorAll('.inline-editor-controls'));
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
    const resetStyleButton = toolbar.querySelector('.inline-editor-reset-style');

    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/jpeg,image/png,image/webp,image/gif';
    fileInput.hidden = true;
    document.body.appendChild(fileInput);

    let active = false;
    let selectedImage = null;
    let selectedLink = null;
    let addedCounter = 0;

    sectionElements.forEach((section, index) => {
        const option = document.createElement('option');
        option.value = section.dataset.inlineSectionKey;
        const heading = section.querySelector('h1,h2,h3');
        option.textContent = 'Блок ' + (index + 1) + (heading && heading.innerText.trim() ? ' · ' + heading.innerText.trim().slice(0, 26) : '');
        sectionSelect.appendChild(option);
    });
    const hasSections = sectionElements.length > 0;
    [sectionSelect, backgroundSelect, alignmentSelect, widthSelect, paddingSelect, moveUpButton, moveDownButton, saveStyleButton, resetStyleButton]
        .forEach(el => { el.hidden = !hasSections; });

    function notify(message, failed) {
        status.textContent = message || '';
        status.classList.toggle('is-error', !!failed);
    }

    async function save(payload, file) {
        const form = new FormData();
        form.append('csrf_token', csrf);
        form.append('page_key', payload.pageKey || langPageKey);
        form.append('element_key', payload.key);
        form.append('type', payload.type);
        if (payload.value !== undefined) form.append('value', payload.value);
        if (file) form.append('image', file);
        notify(payload.type === 'delete' ? 'Удаление…' : 'Сохранение…');
        try {
            const response = await fetch(saveUrl, { method: 'POST', body: form, credentials: 'same-origin' });
            const result = await response.json();
            if (!response.ok || !result.success) throw new Error(result.error || 'Не удалось сохранить');
            notify(payload.type === 'delete' ? 'Удалено' : 'Сохранено ✓');
            return result;
        } catch (error) {
            notify(error.message || 'Ошибка сохранения', true);
            throw error;
        }
    }

    function selectedSection() {
        return sectionElements.find(section => section.dataset.inlineSectionKey === sectionSelect.value) || null;
    }

    function refreshMoveButtons() {
        const section = selectedSection();
        if (!section || !hasSections) return;
        const siblings = Array.from(section.parentElement.children).filter(item => item.tagName === 'SECTION');
        const index = siblings.indexOf(section);
        moveUpButton.disabled = index <= 0;
        moveDownButton.disabled = index < 0 || index >= siblings.length - 1;
    }

    function loadSectionControls() {
        const section = selectedSection();
        if (!section) return;
        const saved = overrides[section.dataset.inlineSectionKey];
        const style = saved && saved.type === 'section_style' ? saved.value : {};
        backgroundSelect.value = style.background || '';
        alignmentSelect.value = style.alignment || '';
        widthSelect.value = style.width || '';
        paddingSelect.value = style.padding || '';
        sectionElements.forEach(item => item.classList.toggle('inline-section-selected', item === section && active));
        refreshMoveButtons();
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
            await save({ pageKey: basePageKey, key: 'section-order', type: 'section_order', value: JSON.stringify(order) });
            overrides['section-order'] = { type: 'section_order', value: order };
            refreshMoveButtons();
        } catch (_) { /* status already shown */ }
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
            await save({ pageKey: basePageKey, key: section.dataset.inlineSectionKey, type: 'section_style', value: JSON.stringify(style) });
            overrides[section.dataset.inlineSectionKey] = { type: 'section_style', value: style };
            applySectionStyle(section, style);
        } catch (_) { /* status already shown */ }
    });

    resetStyleButton.addEventListener('click', async () => {
        const section = selectedSection();
        if (!section) return;
        try {
            await save({ pageKey: basePageKey, key: section.dataset.inlineSectionKey, type: 'delete' });
            delete overrides[section.dataset.inlineSectionKey];
            applySectionStyle(section, {});
            loadSectionControls();
        } catch (_) { /* status already shown */ }
    });

    /* ----- text editing ----- */

    function attachText(el) {
        if (el.dataset.inlineTextAttached) return;
        el.dataset.inlineTextAttached = '1';
        el.addEventListener('blur', async () => {
            if (!active) return;
            const value = getTextValue(el);
            try {
                await save({ key: el.dataset.inlineKey, type: 'text', value });
                overrides[el.dataset.inlineKey] = { type: 'text', value };
            } catch (_) { /* status already shown */ }
        });
        el.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                el.blur();
                setMode(false);
            }
        });
    }

    function attachImage(el) {
        if (el.dataset.inlineImageAttached) return;
        el.dataset.inlineImageAttached = '1';
        el.addEventListener('click', event => {
            if (!active) return;
            event.preventDefault();
            event.stopPropagation();
            selectedImage = el;
            notify('Выберите файл для загрузки…');
            fileInput.click();
        });
    }

    textCandidates.forEach(attachText);
    imageCandidates.forEach(attachImage);

    // While editing, block form submits and in-text link clicks from navigating away.
    document.addEventListener('submit', event => {
        if (active && main.contains(event.target)) {
            event.preventDefault();
            notify('Режим редактирования: отправка форм отключена. Нажмите «Готово».', true);
        }
    });
    // Clicking a submit button (e.g. its editable label) must not submit while editing.
    document.addEventListener('click', event => {
        if (!active) return;
        const btn = event.target.closest ? event.target.closest('button[type="submit"],input[type="submit"]') : null;
        if (btn && main.contains(btn)) {
            event.preventDefault();
            event.stopPropagation();
        }
    }, true);

    linkCandidates.forEach(el => el.addEventListener('click', event => {
        if (!active) return;
        event.preventDefault(); // never navigate away while editing
        // Clicks on editable text inside a link should edit text, not select the link.
        if (event.target.closest && event.target.closest('[contenteditable="true"]')) return;
        linkCandidates.forEach(a => a.classList.remove('inline-link-selected'));
        selectedLink = el;
        el.classList.add('inline-link-selected');
        editLinkButton.disabled = false;
        notify('Ссылка выбрана — нажмите «Изменить ссылку»');
    }));

    editLinkButton.addEventListener('click', async () => {
        if (!selectedLink) return;
        const currentText = selectedLink.textContent.trim().replace(/\s+/g, ' ').slice(0, 200);
        const text = window.prompt('Текст ссылки:', currentText);
        if (text === null) return;
        const href = window.prompt('Адрес ссылки (URL, /page, #anchor, https://…, mailto:, tel:):', selectedLink.getAttribute('href') || '');
        if (href === null) return;
        if (!text.trim() || !href.trim()) {
            notify('Укажите текст и адрес ссылки', true);
            return;
        }
        try {
            const value = { text: text.trim(), href: href.trim() };
            await save({ key: selectedLink.dataset.inlineKey, type: 'link', value: JSON.stringify(value) });
            setLinkText(selectedLink, value.text);
            selectedLink.setAttribute('href', value.href);
            overrides[selectedLink.dataset.inlineKey] = { type: 'link', value };
        } catch (_) { /* status already shown */ }
    });

    /* ----- added blocks ----- */

    function markAddedBadges(show) {
        main.querySelectorAll('.inline-added-remove').forEach(b => b.remove());
        if (!show) return;
        main.querySelectorAll('.inline-added-text, .inline-added-image').forEach(el => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'inline-added-remove';
            btn.textContent = '× Удалить';
            btn.addEventListener('click', async ev => {
                ev.preventDefault();
                ev.stopPropagation();
                if (!window.confirm('Удалить этот добавленный блок?')) return;
                try {
                    await save({ key: el.dataset.inlineKey, type: 'delete' });
                    delete overrides[el.dataset.inlineKey];
                    btn.remove();
                    el.remove();
                } catch (_) { /* status already shown */ }
            });
            el.after(btn);
        });
    }

    addTextButton.addEventListener('click', () => {
        const p = document.createElement('p');
        p.className = 'inline-added-text';
        p.dataset.inlineKey = 'added-text-' + Date.now() + '-' + (++addedCounter);
        p.textContent = 'Новый текст — нажмите, чтобы изменить';
        contentRoot.appendChild(p);
        textCandidates.push(p);
        p.classList.add('inline-editable');
        p.contentEditable = 'true';
        attachText(p);
        markAddedBadges(true);
        p.focus();
        p.scrollIntoView({ behavior: 'smooth', block: 'center' });
        notify('Новый текст добавлен. Измените его и кликните мимо — сохранится автоматически.');
    });

    addImageButton.addEventListener('click', () => {
        const img = document.createElement('img');
        img.className = 'img-fluid rounded my-3 inline-added-image inline-editable';
        img.alt = '';
        img.src = 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent('<svg xmlns="http://www.w3.org/2000/svg" width="640" height="240"><rect width="100%" height="100%" fill="#eee8dc"/><text x="50%" y="50%" text-anchor="middle" fill="#6b6358" font-size="22">Новое фото — выберите файл</text></svg>');
        img.dataset.inlineKey = 'added-image-' + Date.now() + '-' + (++addedCounter);
        contentRoot.appendChild(img);
        imageCandidates.push(img);
        attachImage(img);
        selectedImage = img;
        markAddedBadges(true);
        fileInput.click();
    });

    fileInput.addEventListener('change', async () => {
        if (!selectedImage || !fileInput.files || !fileInput.files[0]) return;
        const file = fileInput.files[0];
        if (file.size > 8 * 1024 * 1024) {
            notify('Файл больше 8 МБ — выберите изображение поменьше', true);
            fileInput.value = '';
            selectedImage = null;
            return;
        }
        try {
            const result = await save({ key: selectedImage.dataset.inlineKey, type: 'image' }, file);
            if (result.url) {
                applyImage(selectedImage, result.url);
                overrides[selectedImage.dataset.inlineKey] = { type: 'image', value: result.url };
            }
        } catch (_) { /* status already shown */ }
        fileInput.value = '';
        selectedImage = null;
    });

    /* ----- mode toggle ----- */

    function setMode(enabled) {
        active = enabled;
        document.body.classList.toggle('inline-editor-active', active);
        toggle.textContent = active ? 'Готово ✓' : 'Редактировать страницу';
        controlGroups.forEach(g => { g.hidden = !active; });
        editLinkButton.disabled = !selectedLink;
        textCandidates.forEach(el => {
            el.contentEditable = active ? 'true' : 'false';
            el.spellcheck = active;
            el.classList.toggle('inline-editable', active);
        });
        imageCandidates.forEach(el => el.classList.toggle('inline-editable', active));
        if (!active) {
            linkCandidates.forEach(a => a.classList.remove('inline-link-selected'));
            selectedLink = null;
            sectionElements.forEach(item => item.classList.remove('inline-section-selected'));
        } else {
            loadSectionControls();
        }
        markAddedBadges(active);
        notify(active ? 'Кликните на текст, чтобы править. Клик на фото — заменить. Сохранение автоматическое.' : '');
    }

    toggle.addEventListener('click', () => setMode(!active));
})();
