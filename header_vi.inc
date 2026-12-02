<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="EduTechies tạo ra các công cụ và nền tảng học tập số dễ tiếp cận cho giáo dục.">
    <title>EduTechies | Học tập mở ra cơ hội</title>
    <link rel="stylesheet" href="styles/styles.css">
    <link rel="stylesheet" href="styles/styles_animation.css">
    <link rel="stylesheet" href="styles/styles_darkmode.css">
    <style>
        .hero-copy { max-width: 560px; }
    </style>
</head>
<body>
    <a class="skip-link" href="#main">Chuyển đến nội dung chính</a>
    
    <header class="site-header glass-panel">
        <div class="header-inner">
            <a class="brand" href="index_vi.php">
                <img src="images/Logoweb.png" width="55" alt="EduTechies logo">
                <span class="brand-name">EduTechies</span>
            </a>
            
            <?php $currentPage = $active_page ?? ''; ?>
            <nav class="main-nav glass-panel" aria-label="Điều hướng chính">
                <ul>
                    <li><a href="index_vi.php" <?php echo ($currentPage === 'home') ? 'aria-current="page"' : ''; ?>>Trang chủ</a></li>
                    <li><a href="jobs_vi.php" <?php echo ($currentPage === 'careers') ? 'aria-current="page"' : ''; ?>>Tuyển dụng</a></li>
                    <li><a href="apply_vi.php" <?php echo ($currentPage === 'apply') ? 'aria-current="page"' : ''; ?>>Ứng tuyển</a></li>
                    <li><a href="about_vi.php" <?php echo ($currentPage === 'about') ? 'aria-current="page"' : ''; ?>>Về chúng tôi</a></li>
                </ul>
            </nav>
            
            <div class="header-controls">
                <!-- Nút chuyển Sáng/Tối -->
                <div class="theme-switch-button">
                    <span class="theme-text">☀️SÁNG</span>
                    <input type="checkbox" id="theme-checkbox">
                    <label for="theme-checkbox" class="theme-switch" aria-label="Bật chế độ sáng hoặc tối"></label>
                    <span class="theme-text">TỐI🌕</span>
                </div>
                
                <!-- Nút chuyển ngôn ngữ -->
                <div class="language-switch vi" role="group" aria-label="Chọn ngôn ngữ">
                    <span class="language-switch-thumb" aria-hidden="true"></span>
                    <a class="language-option" href="index_en.php" lang="en" aria-label="English"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 40" width="28" height="19" role="img" aria-hidden="true"><rect width="60" height="40" fill="#012169"/><path d="M0,0 L60,40 M60,0 L0,40" stroke="#fff" stroke-width="8"/><path d="M0,0 L60,40 M60,0 L0,40" stroke="#C8102E" stroke-width="4"/><path d="M30,0 V40 M0,20 H60" stroke="#fff" stroke-width="14"/><path d="M30,0 V40 M0,20 H60" stroke="#C8102E" stroke-width="8"/></svg></a>
                    <a class="language-option" href="index_vi.php" lang="vi" aria-label="Tiếng Việt" aria-current="page"><svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 60 40" width="28" height="19" role="img" aria-hidden="true"><rect width="60" height="40" fill="#da251d"/><polygon points="30,9 32.9,18 42.3,18 35,23.4 37.6,32.5 30,27.2 22.4,32.5 25,23.4 17.7,18 27.1,18" fill="#ff0"/></svg></a>
                </div>

                <!-- ĐIỀU KHIỂN ADMIN / KHÁCH -->
                <div class="user-welcome" style="display: inline-flex; align-items: center; gap: 8px; margin-left: 10px; font-size: 14px;">
                    <?php if (isset($_SESSION['user_id']) && ($_SESSION['role'] ?? '') === 'manager'): ?>
                        <?php $adminName = $_SESSION['username'] ?? 'admin'; ?>
                        <span style="color: #1e3a8a; font-weight: 500;">Xin chào, <strong><?php echo htmlspecialchars($adminName); ?></strong>!</span>
                        <a href="manage.php" style="color: #1d467d !important; background: #dbeafe !important; padding: 4px 10px; border-radius: 4px; text-decoration: none; font-weight: bold;">Quản lý EOI</a>
                        <a href="logout.php" style="color: #dc3545 !important; background: #fee2e2 !important; padding: 4px 10px; border-radius: 4px; text-decoration: none; font-weight: bold;" class="btn-logout">Đăng xuất</a>
                    <?php else: ?>
                        <span style="color: #475569; font-weight: 500;">Khách</span>
                        <a href="login.php" style="color: #1e3a8a !important; background: #e0e7ff !important; padding: 4px 10px; border-radius: 4px; text-decoration: none; font-weight: bold;">Đăng nhập Admin</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>