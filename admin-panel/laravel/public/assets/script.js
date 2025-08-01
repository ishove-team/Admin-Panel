document.addEventListener('DOMContentLoaded', function() {
    // ელემენტების შერჩევა
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const languageBtn = document.getElementById('languageBtn');
    const languageDropdown = document.getElementById('languageDropdown');
    const notificationIcon = document.getElementById('notificationIcon');
    const profileDropdown = document.getElementById('profileDropdown');

    // საიდბარის გახსნა
    sidebarToggle.addEventListener('click', function() {
        sidebar.classList.add('show');
        sidebarOverlay.classList.add('show');
        document.body.style.overflow = 'hidden'; // აკრძალვა სქროლის
    });

    // საიდბარის დახურვა
    sidebarClose.addEventListener('click', closeSidebar);
    sidebarOverlay.addEventListener('click', closeSidebar);

    // საიდბარის დახურვის ფუნქცია
    function closeSidebar() {
        sidebar.classList.remove('show');
        sidebarOverlay.classList.remove('show');
        document.body.style.overflow = ''; // სქროლის დაშვება
    }

    // ESC ღილაკით დახურვა
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeSidebar();
        }
    });

    // ენის დროშის დროშა
    languageBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        languageDropdown.classList.toggle('show');
    });

    // პროფილის დროშა
    profileDropdown.addEventListener('click', function(e) {
        e.stopPropagation();
        const dropdownMenu = this.querySelector('.dropdown-menu');
        if (!dropdownMenu) {
            const menu = document.createElement('div');
            menu.className = 'dropdown-menu';
            menu.innerHTML = `
                <a href="#"><i class="fas fa-user"></i> პროფილი</a>
                <a href="#"><i class="fas fa-cog"></i> პარამეტრები</a>
                <a href="#"><i class="fas fa-sign-out-alt"></i> გამოსვლა</a>
            `;
            this.appendChild(menu);
        } else {
            dropdownMenu.classList.toggle('show');
        }
    });

    // დროშების დახურვა გვერდის სხვა ადგილას დაჭერით
    document.addEventListener('click', function() {
        languageDropdown.classList.remove('show');
        const dropdownMenu = document.querySelector('.dropdown-menu');
        if (dropdownMenu) dropdownMenu.classList.remove('show');
    });

    // დროშების დახურვის აკრძალვა თავად დროშებზე დაჭერით
    languageDropdown.addEventListener('click', function(e) {
        e.stopPropagation();
    });

    // რესპონსივობისთვის - პროფილის მენიუ
    function handleProfileDropdown() {
        const dropdownMenu = profileDropdown.querySelector('.dropdown-menu');
        if (dropdownMenu) {
            const isMobile = window.innerWidth < 576;
            if (isMobile) {
                dropdownMenu.style.right = '0';
                dropdownMenu.style.left = 'auto';
            } else {
                dropdownMenu.style.right = 'auto';
                dropdownMenu.style.left = '0';
            }
        }
    }

    // ფანჯრის ზომის ცვლილებაზე რეაგირება
    window.addEventListener('resize', handleProfileDropdown);
    handleProfileDropdown(); // საწყისი ზომის შემოწმება
});