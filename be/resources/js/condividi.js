const shareDialog = document.querySelector('[data-share-dialog]');

if (shareDialog) {
    const list = shareDialog.querySelector('[data-share-list]');
    const subject = shareDialog.querySelector('[data-share-subject]');
    const status = shareDialog.querySelector('[data-share-status]');
    const enc = encodeURIComponent;
    const labels = shareDialog.dataset;

    const networks = [
        { name: 'Facebook', href: (u) => `https://www.facebook.com/sharer/sharer.php?u=${enc(u)}` },
        { name: 'Instagram', copyAndOpen: 'https://www.instagram.com/' },
        { name: 'TikTok', copyAndOpen: 'https://www.tiktok.com/' },
        { name: 'WhatsApp', href: (u, t) => `https://wa.me/?text=${enc(`${t} ${u}`)}` },
        { name: 'Telegram', href: (u, t) => `https://t.me/share/url?url=${enc(u)}&text=${enc(t)}` },
        { name: 'X', href: (u, t) => `https://twitter.com/intent/tweet?url=${enc(u)}&text=${enc(t)}` },
        { name: 'Pinterest', href: (u, t) => `https://www.pinterest.com/pin/create/button/?url=${enc(u)}&description=${enc(t)}` },
        { name: labels.labelCopy || 'Copia link', copy: true },
    ];

    const copyLink = async (url) => {
        try {
            await navigator.clipboard.writeText(url);
            return true;
        } catch {
            return false;
        }
    };

    const announce = (message) => {
        status.textContent = message;
        subject.textContent = message;
    };

    const openDialog = (url, title) => {
        subject.textContent = title;
        status.textContent = '';
        list.replaceChildren();

        networks.forEach((network) => {
            const item = document.createElement('li');
            const control = document.createElement(network.href ? 'a' : 'button');
            control.className = 'share-option';
            control.textContent = network.name;

            if (network.href) {
                control.href = network.href(url, title);
                control.target = '_blank';
                control.rel = 'noopener noreferrer';
            } else {
                control.type = 'button';
                control.addEventListener('click', async () => {
                    const copied = await copyLink(url);
                    announce(copied ? labels.msgCopied : labels.msgFailed);
                    if (copied && network.copyAndOpen) {
                        window.open(network.copyAndOpen, '_blank', 'noopener,noreferrer');
                        announce(labels.msgPaste.replace(':network', network.name));
                    }
                });
            }

            item.append(control);
            list.append(item);
        });

        shareDialog.showModal();
    };

    document.addEventListener('click', async (event) => {
        const trigger = event.target instanceof Element ? event.target.closest('[data-share]') : null;
        if (!trigger) {
            return;
        }
        event.preventDefault();
        event.stopPropagation();

        const { shareUrl: url, shareTitle: title } = trigger.dataset;
        const touchDevice = window.matchMedia('(pointer: coarse)').matches;

        if (touchDevice && navigator.share) {
            try {
                await navigator.share({ title, url });
            } catch (error) {
                if (error.name !== 'AbortError') {
                    openDialog(url, title);
                }
            }
            return;
        }
        openDialog(url, title);
    });

    shareDialog.querySelector('[data-share-close]').addEventListener('click', () => shareDialog.close());
    shareDialog.addEventListener('click', (event) => {
        if (event.target === shareDialog) {
            shareDialog.close();
        }
    });
}

