document.addEventListener('DOMContentLoaded', () => {
    // 1. Dark/Light Mode Setting
    const themeToggle = document.getElementById('themeToggle');
    const currentTheme = localStorage.getItem('theme') || 'dark';
    
    if (currentTheme === 'light') {
        document.body.setAttribute('data-theme', 'light');
        if (themeToggle) themeToggle.checked = true;
    }

    if (themeToggle) {
        themeToggle.addEventListener('change', (e) => {
            if (e.target.checked) {
                document.body.setAttribute('data-theme', 'light');
                localStorage.setItem('theme', 'light');
            } else {
                document.body.removeAttribute('data-theme');
                localStorage.setItem('theme', 'dark');
            }
        });
    }

    // 2. Settings Tabs Logic
    const settingsNavItems = document.querySelectorAll('.settings-nav-item');
    const settingsSections = document.querySelectorAll('.settings-section');

    settingsNavItems.forEach(item => {
        item.addEventListener('click', () => {
            // Remove active classes
            settingsNavItems.forEach(nav => nav.classList.remove('active'));
            settingsSections.forEach(sec => sec.classList.remove('active'));

            // Add to clicked
            item.classList.add('active');
            const target = document.getElementById(item.getAttribute('data-target'));
            if(target) target.classList.add('active');
        });
    });
});
