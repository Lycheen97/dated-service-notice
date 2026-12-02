(function () {
    const notices = document.querySelectorAll('[data-dated-notice-expires]');
    let timer;

    function removeExpired() {
        clearTimeout(timer);
        const now = Date.now();
        let next = Infinity;
        for (const notice of notices) {
            if (!notice.isConnected) continue;
            const end = Number(notice.dataset.datedNoticeExpires) * 1000;
            if (end <= now) notice.remove();
            else next = Math.min(next, end);
        }
        if (Number.isFinite(next)) {
            timer = setTimeout(removeExpired, Math.min(next - now, 2147483647));
        }
    }

    removeExpired();
    window.addEventListener('pageshow', removeExpired);
})();
