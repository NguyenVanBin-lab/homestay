<?php
// Sidebar include for admin pages
?>
<!-- Visual styles for admin are linked from each admin page head (includes/admin.css) -->
<aside class="sidebar">
    <h4>ADMIN</h4>
    <a href="dashboard.php">📊 Thống Kê</a>
    <a href="bookings.php">📅 Đặt phòng</a>



    <a href="customers.php">👥 Khách Hàng</a>
    <a href="rooms.php">🛏️ Phòng</a>
    <a href="logout.php" style="margin-top:8px;color:#ffdddd;">🔒 Đăng xuất</a>
</aside>
<script>
// Centralized PJAX-like navigation for admin pages (keeps sidebar persistent)
;(function(){
    function parseHTML(text) { return new DOMParser().parseFromString(text, 'text/html'); }
    function executeScripts(container) {
        Array.from(container.querySelectorAll('script')).forEach(old => {
            const script = document.createElement('script');
            if (old.src) {
                script.src = old.src;
            } else {
                script.textContent = old.textContent;
            }
            document.body.appendChild(script);
            old.parentNode && old.parentNode.removeChild(old);
        });
    }
    async function loadPage(url, addHistory = true) {
        try {
            const res = await fetch(url, { headers: { 'X-PJAX': 'true' } });
            const text = await res.text();
            const doc = parseHTML(text);
            const newMain = doc.querySelector('.main-panel');
            if (newMain) {
                const main = document.querySelector('.main-panel');
                if (!main) { window.location.href = url; return; }
                main.innerHTML = newMain.innerHTML;
                const newTitle = doc.querySelector('title'); if (newTitle) document.title = newTitle.textContent;
                executeScripts(main);
                if (addHistory) history.pushState({url: url}, '', url);
                initPjax();
            } else {
                window.location.href = url;
            }
        } catch (e) {
            console.error('PJAX load failed', e);
            window.location.href = url;
        }
    }
    function initPjax() {
        const links = document.querySelectorAll('.sidebar a');
        links.forEach(a => {
            a.removeEventListener('click', onClick);
            a.addEventListener('click', onClick);
        });
    }
    function onClick(e) {
        const a = e.currentTarget;
        const href = a.getAttribute('href');
        if (!href) return;
        // allow external links and logout to proceed normally
        try {
            if ((href.startsWith('http') && new URL(href).origin !== location.origin) || href.includes('logout.php')) return;
        } catch (err) {}
        e.preventDefault();
        const url = new URL(href, location.href).href;
        loadPage(url, true);
    }
    window.addEventListener('popstate', (e) => { const url = location.href; loadPage(url, false); });
    document.addEventListener('DOMContentLoaded', () => { initPjax(); });
})();
</script>