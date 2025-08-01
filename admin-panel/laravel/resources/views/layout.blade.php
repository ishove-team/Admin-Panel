<!DOCTYPE html>
<html lang="ka">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>სამართავი დაფა - ადმინ პანელი</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{asset('assets/style.css') }}">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-cube"></i>
                <h2>ადმინ პანელი</h2>
            </div>
            <div class="sidebar-close" id="sidebarClose">
                <i class="fas fa-times"></i>
            </div>
        </div>
        <div class="sidebar-menu">
            <div class="menu-title">მთავარი</div>
            <a href="#" class="menu-item">
                <i class="fas fa-home"></i>
                <span>მთავარი გვერდი</span>
            </a>
            <a href="/" class="menu-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>სამართავი დაფა</span>
            </a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-users"></i>
                <span>მეპატრონე-სია</span>
            </a>

            <div class="menu-title">ჩანართები და გვერდები</div>
            <a href="/admin/table" class="menu-item">
    <i class="fas fa-users"></i>
    <span>მომხარებლები</span>
</a>
<a href="/admin/table" class="menu-item">
    <i class="fas fa-user-friends"></i>
    <span>ჩვენი გუნდი</span>
</a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-building"></i>
                <span>აპარტამენტები</span>
            </a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-hotel"></i>
                <span>სასტუმროები</span>
            </a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-map-marked-alt"></i>
                <span>მიწები</span>
            </a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-umbrella-beach"></i>
                <span>ტურები</span>
            </a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-map-marker-alt"></i>
                <span>ადგილმდებარეობა</span>
            </a>
            <a href="/admin/table" class="menu-item">
                <i class="fas fa-hand-holding-heart"></i>
                <span>ქველმოქმედება</span>
            </a>
        </div>
    </div>

    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header class="header">
            <div class="header-left">
                <div class="sidebar-toggle" id="sidebarToggle">
                    <i class="fas fa-bars"></i>
                </div>
                <h3>სამართავი დაფა</h3>
            </div>
            <div class="header-right">
                <div class="language-selector">
                    <button class="language-btn" id="languageBtn">
                        <span class="language-flag ka"></span>
                        <span>KA</span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="language-dropdown" id="languageDropdown">
                        <a href="#" class="language-option">
                            <span class="language-flag en"></span>
                            EN
                        </a>
                        <a href="#" class="language-option active">
                            <span class="language-flag ka"></span>
                            KA
                        </a>
                        <a href="#" class="language-option">
                            <span class="language-flag ru"></span>
                            RU
                        </a>
                    </div>
                </div>
                <div class="notification-icon" id="notificationIcon">
                    <i class="fas fa-bell"></i>
                    <span class="notification-badge">3</span>
                </div>
                <div class="user-profile">
                    <div class="profile-dropdown">
                        <img src="https://ui-avatars.com/api/?name=ადმინ&background=793cfb&color=fff" >
                   <a href="/admin/profile" style="text-decoration:none;">     <span>ადმინ</span></a>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                </div>
            </div>
        </header>









 @yield('content')
      





        <!-- Footer -->
        <footer class="footer">
            <div class="footer-content">
                <p>&copy; 2023 <strong>ადმინ პანელი</strong>. ყველა უფლება დაცულია.</p>
            </div>
        </footer>
    </div>

    <script src="{{asset('assets/script.js')}}"></script>
</body>
</html>