'use strict';
(() => {
    const cfg = window.CardFaroEditor, form = document.querySelector('#cardfaro-form'), links = document.querySelector('#cardfaro-links'), preview = document.querySelector('#cardfaro-preview');
    if (!cfg || !form || !preview || !window.CardFaroCore) return;
    let previewLanguage = 'de'; const images = {photo: cfg.photo || '', logo: cfg.logo || ''};
    const pendingMediaDeletes = {photo: 0, logo: 0};
    const mediaFields = {photo: {id: 'photo_id', url: 'photo_url'}, logo: {id: 'logo_id', url: 'logo_url'}};
    const text = key => cfg.texts[key] || key, escape = window.CardFaroCore.esc;
    function record() { const data = new FormData(form), out = {...cfg.record}; for (const key of ['first','last','organization','role','role_en','email','mobile','phone','website','website_en','street','postal','city','region','country','note','note_en','brand','slogan1','slogan2','slogan1_en','slogan2_en','privacy','privacy_en','legal','legal_en','slug','accent','ink','visibility','photo_id','logo_id','photo_url','logo_url']) out[key] = String(data.get(key) || ''); out.published = data.get('published') === '1'; out.photo = out.visibility === 'protected' ? '' : images.photo; out.logo = out.visibility === 'protected' ? '' : images.logo; out.links = []; links.querySelectorAll('[data-link-row]').forEach(row => out.links.push(Object.fromEntries(['label','label_en','url','url_en'].map(key => [key, row.querySelector(`[data-prop="${key}"]`)?.value || ''])))); return out; }
    function render() { preview.innerHTML = window.CardFaroCore.markup(record(), previewLanguage); }
    function reindex() { links.querySelectorAll('[data-link-row]').forEach((row, index) => row.querySelectorAll('[data-prop]').forEach(input => input.name = `links[${index}][${input.dataset.prop}]`)); }
    function row(values = {}) { const element = document.createElement('div'); element.className = 'cardfaro-link-row'; element.dataset.linkRow = ''; element.innerHTML = `<input data-prop="label" value="${escape(values.label || '')}" placeholder="${escape(text('field.link_label_de'))}"><input data-prop="label_en" value="${escape(values.label_en || '')}" placeholder="${escape(text('field.link_label_en'))}"><input type="url" data-prop="url" value="${escape(values.url || '')}" placeholder="${escape(text('field.link_url'))}"><input type="url" data-prop="url_en" value="${escape(values.url_en || '')}" placeholder="${escape(text('field.link_url_en'))}"><button type="button" class="button button-link-delete" data-remove-link>${escape(text('action.remove_link'))}</button>`; links.append(element); reindex(); return element; }
    links.querySelectorAll('[data-link-row]').forEach(existing => existing.querySelectorAll('input').forEach((input, index) => input.dataset.prop = ['label','label_en','url','url_en'][index])); reindex();
    const visibility = document.querySelector('#cardfaro-visibility'), protection = document.querySelector('#cardfaro-protection'), accessKey = document.querySelector('#cardfaro-access-key'), accessCode = document.querySelector('#cardfaro-access-code'), accessRotate = document.querySelector('#cardfaro-access-rotate'), accessLink = document.querySelector('#cardfaro-access-link'), accessStatus = document.querySelector('#cardfaro-access-status');
    const originalVisibility = cfg.record.visibility || 'noindex';
    function randomToken() { const bytes = crypto.getRandomValues(new Uint8Array(32)); let raw = ''; bytes.forEach(value => raw += String.fromCharCode(value)); return btoa(raw).replace(/\+/g,'-').replace(/\//g,'_').replace(/=+$/,''); }
    function randomCode() { const alphabet='ABCDEFGHJKLMNPQRSTUVWXYZ23456789', bytes=crypto.getRandomValues(new Uint8Array(12)); return Array.from(bytes,value=>alphabet[value%alphabet.length]).join('').match(/.{1,4}/g).join('-'); }
    function protectedUrl(token) { return cfg.base.replace(/\/$/,'') + '/' + String(form.elements.slug.value || 'contact') + '/#cf_access=' + encodeURIComponent(token); }
    function accessStorageKey() { return 'cardfaro_access_' + String(cfg.record.id || form.elements.slug.value || 'card'); }
    function rememberAccess() { try { sessionStorage.setItem(accessStorageKey(), JSON.stringify({key:accessKey.value,code:accessCode.value,link:accessLink.value})); } catch (error) {} }
    function restoreAccess() { try { const saved=JSON.parse(sessionStorage.getItem(accessStorageKey()) || 'null'); if(saved && typeof saved.key==='string' && saved.key.length>=40){accessKey.value=saved.key;accessCode.value=String(saved.code||'');accessLink.value=String(saved.link||'');accessStatus.textContent=text('access.restored');return true;} } catch (error) {} return false; }
    function generateAccess(rotation=true) { const token=randomToken(),code=randomCode();accessKey.value=token;accessCode.value=code;accessLink.value=protectedUrl(token);accessRotate.value=rotation?'1':'0';accessStatus.textContent='';rememberAccess(); }
    function syncProtection() { const configured=cfg.record.access?.configured===true;protection.hidden=visibility.value!=='protected';document.querySelector('#cardfaro-generate-access').hidden=configured;document.querySelector('#cardfaro-rotate-access').hidden=!configured;if(visibility.value==='protected'&&!accessKey.value){if(!(configured&&restoreAccess())&&originalVisibility!=='protected')generateAccess(true);}render(); }
    visibility.addEventListener('change',syncProtection);
    document.querySelector('#cardfaro-generate-access').addEventListener('click',()=>generateAccess(true));
    document.querySelector('#cardfaro-rotate-access').addEventListener('click',()=>{if(confirm(text('access.rotation_warning')))generateAccess(true);});
    document.querySelector('#cardfaro-copy-access').addEventListener('click',async()=>{if(!accessLink.value)return;try{await navigator.clipboard.writeText(accessLink.value);accessStatus.textContent=text('access.copy');}catch{accessLink.select();}});
    document.querySelector('#cardfaro-download-access-qr').addEventListener('click',()=>{if(!accessLink.value||!window.qrcodegen)return;const qr=qrcodegen.QrCode.encodeText(accessLink.value,qrcodegen.QrCode.Ecc.MEDIUM),size=qr.size+8;let d='';for(let y=0;y<qr.size;y++)for(let x=0;x<qr.size;x++)if(qr.getModule(x,y))d+=`M${x+4},${y+4}h1v1h-1z`;const svg=`<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${size} ${size}"><rect width="100%" height="100%" fill="white"/><path d="${d}" fill="black"/></svg>`,url=URL.createObjectURL(new Blob([svg],{type:'image/svg+xml'})),a=document.createElement('a');a.href=url;a.download=(form.elements.slug.value||'contact')+'-protected-qr.svg';a.click();setTimeout(()=>URL.revokeObjectURL(url),1000);});
    let errorBox = document.querySelector('#cardfaro-form-error');
    function ensureErrorBox() {
        if (errorBox) return errorBox;
        const submit = form.querySelector('input[type=submit],button[type=submit]');
        if (!submit || !submit.parentNode) return null;
        errorBox = document.createElement('div');
        errorBox.id = 'cardfaro-form-error';
        errorBox.className = 'cardfaro-form-error';
        errorBox.setAttribute('role', 'alert');
        errorBox.hidden = true;
        submit.parentNode.insertBefore(errorBox, submit);
        return errorBox;
    }
    const trimChars = (value, chars) => {
        let start = 0, end = value.length;
        while (start < end && chars.indexOf(value[start]) !== -1) start++;
        while (end > start && chars.indexOf(value[end - 1]) !== -1) end--;
        return value.slice(start, end);
    };
    // Mirrors WordPress is_email() (without the site filter) so the browser never
    // rejects an address the server would accept.
    const isEmail = value => {
        if (value === '') return true;
        if (value.length < 6 || value.length > 254) return false;
        const at = value.indexOf('@');
        if (at < 1) return false;
        const local = value.slice(0, at), domain = value.slice(at + 1);
        if (!/^[a-zA-Z0-9!#$%&'*+/=?^_`{|}~.-]+$/.test(local)) return false;
        if (/\.{2,}/.test(domain)) return false;
        if (trimChars(domain, ' \t\n\r\x00\x0B.') !== domain) return false;
        const subs = domain.split('.');
        if (subs.length < 2) return false;
        return subs.every(sub => trimChars(sub, ' \t\n\r\x00\x0B-') === sub && /^[a-z0-9-]+$/i.test(sub));
    };
    // Same prefix rule as Record::clean(). The URL parser keeps spaces in the
    // path (esc_url_raw() encodes them) and rejects a missing host.
    const isHttp = value => {
        if (value === '') return true;
        if (!/^https?:\/\//i.test(value)) return false;
        try {
            const url = new URL(value);
            return ('http:' === url.protocol || 'https:' === url.protocol) && url.hostname !== '';
        } catch (error) { return false; }
    };
    function fieldErrors() {
        const value = key => String(form.elements.namedItem(key)?.value ?? '');
        const errors = [];
        const add = (name, key) => { if (!errors.some(error => error.name === name)) errors.push({name, message: text(key)}); };
        if (form.elements.namedItem('published')?.checked && (value('first') + value('last') + value('organization')).trim() === '') add('first', 'error.publish_name');
        if (!isEmail(value('email'))) add('email', 'error.email');
        ['website','website_en','privacy','privacy_en','legal','legal_en','photo_url','logo_url'].forEach(key => { if (!isHttp(value(key))) add(key, 'error.url'); });
        if (!form.elements.namedItem('slug')?.readOnly && (!/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(value('slug')) || value('slug').length > 80)) add('slug', 'error.slug');
        let badRow = null;
        links.querySelectorAll('[data-link-row]').forEach(row => {
            const prop = name => String(row.querySelector(`[data-prop="${name}"]`)?.value || '');
            const label = prop('label').trim(), labelEn = prop('label_en').trim(), url = prop('url'), urlEn = prop('url_en');
            if ((label + labelEn + url + urlEn).trim() === '') return;
            if (url === '' || (label === '' && labelEn === '') || !isHttp(url) || !isHttp(urlEn)) { if (!badRow) badRow = row; }
        });
        if (badRow) errors.push({name: 'links', message: text('error.link'), row: badRow});
        return errors;
    }
    function showFieldErrors(errors, focus) {
        form.querySelectorAll('[aria-invalid="true"]').forEach(element => element.removeAttribute('aria-invalid'));
        const box = ensureErrorBox();
        if (!box) return;
        box.textContent = '';
        if (!errors.length) { box.hidden = true; return; }
        box.hidden = false;
        const title = document.createElement('strong'), list = document.createElement('ul');
        title.textContent = text('editor.validation_summary');
        errors.forEach(error => { const item = document.createElement('li'); item.textContent = error.message; list.append(item); });
        box.append(title, list);
        errors.forEach(error => {
            if (error.row) { error.row.querySelectorAll('input').forEach(input => input.setAttribute('aria-invalid', 'true')); return; }
            const element = form.elements.namedItem(error.name);
            if (element && element.setAttribute) element.setAttribute('aria-invalid', 'true');
        });
        if (focus) {
            const first = errors[0];
            const target = first.row ? (first.row.querySelector('[data-prop="url"]') || first.row.querySelector('input')) : (form.elements.namedItem(first.name) || links.querySelector('[data-prop="url"]'));
            if (target) { target.focus(); if (target.scrollIntoView) target.scrollIntoView({block: 'center'}); }
            if (box.scrollIntoView) box.scrollIntoView({block: 'nearest'});
        }
    }
    form.addEventListener('submit', event => {
        if (visibility.value === 'protected' && !(cfg.record.access?.configured || accessKey.value)) { event.preventDefault(); generateAccess(true); accessStatus.textContent = text('error.access_secret'); return; }
        const errors = fieldErrors();
        showFieldErrors(errors, true);
        if (errors.length) event.preventDefault();
    });
    document.querySelector('#cardfaro-add-link').addEventListener('click', () => { if (links.children.length >= 20) { alert(text('error.links_limit')); return; } row().querySelector('input').focus(); render(); });
    links.addEventListener('click', event => { if (event.target.matches('[data-remove-link]')) { event.target.closest('[data-link-row]').remove(); reindex(); render(); } });
    form.addEventListener('input', () => { if(accessKey.value)accessLink.value=protectedUrl(accessKey.value); if(errorBox&&!errorBox.hidden)showFieldErrors(fieldErrors(),false); render(); }); form.addEventListener('change', render);
    const languageForm = document.querySelector('#cardfaro-language-form'), languageSelect = languageForm?.querySelector('select[name="language"]');
    languageSelect?.addEventListener('change', () => { languageForm.setAttribute('aria-busy', 'true'); languageForm.querySelector('button[type="submit"]').disabled = true; languageForm.requestSubmit(); });
    document.querySelectorAll('[data-preview-language]').forEach(button => button.addEventListener('click', () => { previewLanguage = button.dataset.previewLanguage; document.querySelectorAll('[data-preview-language]').forEach(item => item.classList.toggle('active', item === button)); render(); }));
    document.querySelector('#cardfaro-export-vcard').addEventListener('click', () => { const value = window.CardFaroCore.vcard(record(), previewLanguage), href = URL.createObjectURL(new Blob([value], {type: 'text/vcard;charset=utf-8'})), anchor = document.createElement('a'); anchor.href = href; anchor.download = (record().slug || 'contact') + '-contact.vcf'; anchor.click(); setTimeout(() => URL.revokeObjectURL(href), 1000); document.querySelector('#cardfaro-preview-status').textContent = text('editor.vcard_saved'); });
    function mediaInputs(kind) {
        const map = mediaFields[kind];
        return {
            id: document.querySelector('#cardfaro-' + map.id),
            url: document.querySelector('#cardfaro-' + map.url),
            preview: document.querySelector(`[data-cardfaro-media-preview="${kind}"]`),
            status: document.querySelector(`[data-cardfaro-media-status="${kind}"]`),
            deleteWrap: document.querySelector(`[data-cardfaro-delete-wrap="${kind}"]`),
            deleteBox: document.querySelector(`[data-cardfaro-delete="${kind}"]`),
            deleteId: document.querySelector(`[data-cardfaro-delete-id="${kind}"]`),
            remove: document.querySelector(`[data-cardfaro-remove="${kind}"]`)
        };
    }
    function updateMedia(kind) {
        const el = mediaInputs(kind), hasId = Number(el.id.value) > 0, hasImage = !!images[kind];
        el.preview.innerHTML = hasImage ? `<img src="${escape(images[kind])}" alt="">` : '';
        el.status.textContent = hasImage ? text('media.selected') : text('media.none');
        el.deleteWrap.hidden = !hasId;
        el.deleteBox.disabled = !hasId;
        if (!hasId) {
            el.deleteBox.checked = false;
            if (!pendingMediaDeletes[kind]) el.deleteId.value = '';
        }
    }
    function chooseMedia(kind) {
        const el = mediaInputs(kind);
        if (!window.wp?.media) return;
        const picker = wp.media({multiple: false, library: {type: 'image'}});
        picker.on('select', () => {
            const image = picker.state().get('selection').first().toJSON();
            el.id.value = String(image.id);
            el.url.value = '';
            if (el.remove) el.remove.value = '0';
            images[kind] = image.sizes?.medium?.url || image.url || '';
            el.deleteBox.checked = false;
            el.deleteId.value = '';
            pendingMediaDeletes[kind] = 0;
            updateMedia(kind);
            render();
        });
        picker.open();
    }
    function removeMedia(kind) {
        const el = mediaInputs(kind), attachmentId = Number(el.id.value);
        if (attachmentId > 0 && el.deleteBox.checked) {
            if (!window.confirm(text('media.delete_warning'))) return;
            pendingMediaDeletes[kind] = attachmentId;
            el.deleteId.value = String(attachmentId);
        } else {
            pendingMediaDeletes[kind] = 0;
            el.deleteId.value = '';
        }
        el.id.value = '0';
        el.url.value = '';
        if (el.remove) el.remove.value = '1';
        images[kind] = '';
        el.deleteBox.checked = false;
        updateMedia(kind);
        render();
    }
    document.querySelectorAll('.cardfaro-media-choose').forEach(button => button.addEventListener('click', () => chooseMedia(button.dataset.mediaKind)));
    document.querySelectorAll('.cardfaro-media-clear').forEach(button => button.addEventListener('click', () => removeMedia(button.dataset.mediaKind)));
    Object.keys(mediaFields).forEach(kind => {
        const el = mediaInputs(kind);
        el.url.addEventListener('input', () => {
            el.id.value = '0';
            if (el.remove) el.remove.value = '0';
            images[kind] = el.url.value.trim();
            el.deleteBox.checked = false;
            el.deleteId.value = '';
            pendingMediaDeletes[kind] = 0;
            updateMedia(kind);
            render();
        });
        updateMedia(kind);
    });
    const copyUrlButton = document.getElementById('cardfaro-copy-public-url'), publicUrl = document.getElementById('cardfaro-public-url');
    if (copyUrlButton && publicUrl) {
        copyUrlButton.addEventListener('click', async () => {
            const original = copyUrlButton.textContent;
            try {
                if (navigator.clipboard && window.isSecureContext) await navigator.clipboard.writeText(publicUrl.value);
                else { publicUrl.select(); document.execCommand('copy'); }
                copyUrlButton.textContent = text('editor.url_copied');
                setTimeout(() => { copyUrlButton.textContent = original; }, 2000);
            } catch (error) {
                publicUrl.select();
                copyUrlButton.textContent = text('editor.copy_url');
            }
        });
    }
    syncProtection();
})();
