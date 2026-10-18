'use strict';
document.querySelectorAll('.bc-shell').forEach(root => {
    const english = root.dataset.bcLang === 'en';
    const url = root.querySelector('.bc-qr-panel p').textContent;
    const status = root.querySelector('.bc-status');
    const panel = root.querySelector('.bc-qr-panel');
    root.querySelector('.bc-qr-button').addEventListener('click', () => {
        const target = root.querySelector('.bc-qr-image');
        if (!target.firstChild) {
            const qr = qrcodegen.QrCode.encodeText(url, qrcodegen.QrCode.Ecc.MEDIUM);
            const ns = 'http://www.w3.org/2000/svg';
            const svg = document.createElementNS(ns, 'svg');
            svg.setAttribute('viewBox', '0 0 ' + (qr.size + 8) + ' ' + (qr.size + 8));
            svg.setAttribute('role', 'img');
            svg.setAttribute('aria-label', english ? 'Contact page QR code' : 'QR-Code der Kontaktseite');
            const background = document.createElementNS(ns, 'rect');
            background.setAttribute('width', '100%');background.setAttribute('height', '100%');background.setAttribute('fill', '#fff');
            svg.append(background);
            let d = '';
            for (let y = 0; y < qr.size; y++) for (let x = 0; x < qr.size; x++) if (qr.getModule(x, y)) d += `M${x+4},${y+4}h1v1h-1z`;
            const path = document.createElementNS(ns, 'path');path.setAttribute('d', d);path.setAttribute('fill', '#000');svg.append(path);target.append(svg);
        }
        panel.hidden = false;
    });
    root.querySelector('.bc-close-qr').addEventListener('click', () => {panel.hidden = true;root.querySelector('.bc-qr-button').focus();});
    root.querySelector('.bc-download-qr').addEventListener('click', () => {
        const svg = root.querySelector('.bc-qr-image svg').cloneNode(true);
        svg.setAttribute('xmlns', 'http://www.w3.org/2000/svg');
        svg.setAttribute('width', '1024');svg.setAttribute('height', '1024');
        const blobUrl = URL.createObjectURL(new Blob([new XMLSerializer().serializeToString(svg)], {type: 'image/svg+xml'}));
        const link = document.createElement('a');link.href = blobUrl;link.download = 'contact-qr.svg';link.click();
        setTimeout(() => URL.revokeObjectURL(blobUrl), 1000);
    });
    root.querySelector('.bc-share-button').addEventListener('click', async () => {
        try {
            if (navigator.share) await navigator.share({url, title: document.title});
            else if (navigator.clipboard) {await navigator.clipboard.writeText(url);status.textContent = english ? 'Link copied.' : 'Link kopiert.';}
            else status.textContent = url;
        } catch (error) {if (error.name !== 'AbortError') status.textContent = url;}
    });
});
