<?php
session_start();
require_once '../includes/db.php';
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'] ?? $_SESSION['admin_id'];
$u = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$u->execute([$user_id]);
$currentUser = $u->fetch();

$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();

// جلب عدد الرسائل غير المقروءة
$unread_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();

// جلب عدد المشتركين الجدد (غير المقروءين)
$new_subscribers = $pdo->query("SELECT COUNT(*) FROM subscribers WHERE is_read = 0")->fetchColumn();

// جلب عدد الرسائل الداخلية غير المقروءة
$admin_id = $_SESSION['admin_id'];
$unread_internal = $pdo->prepare("SELECT COUNT(*) FROM internal_messages WHERE receiver_id = ? AND is_read = 0");
$unread_internal->execute([$admin_id]);
$unread_internal_count = $unread_internal->fetchColumn();
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>لوحة التحكم | <?php echo $settings['site_name']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        :root {
            --sidebar-width: 260px;
            --primary-green: #000000;
            --dark-bg: #212529;
        }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; overflow-x: hidden; }
        
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            right: 0;
            background: var(--dark-bg);
            color: #fff;
            z-index: 9999;
            transition: transform 0.3s ease;
            overflow-y: auto;
        }
        
        .main-wrapper {
            margin-right: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-right 0.3s ease;
        }
        
        .top-navbar {
            background: #fff;
            padding: 15px 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 1001;
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 9998;
        }

        @media (max-width: 991.98px) {
            .sidebar { transform: translateX(100%); right: 0; }
            .sidebar.show { transform: translateX(0); }
            .main-wrapper { margin-right: 0 !important; }
            .sidebar-overlay.show { display: block !important; }
            #sidebarToggle { display: block !important; }
        }
        
        @media (min-width: 992px) {
            #sidebarToggle { display: none !important; }
        }

        .sidebar-header { padding: 25px 20px; text-align: center; background: #1a1d20; border-bottom: 1px solid rgba(255,255,255,0.05); }
        .sidebar-menu { padding: 10px 0; }
        .sidebar-menu a { color: #adb5bd; text-decoration: none; padding: 12px 20px; display: flex; align-items: center; transition: 0.2s; position: relative; }
        .sidebar-menu a i { width: 25px; font-size: 1.1rem; }
        .sidebar-menu a:hover, .sidebar-menu a.active { color: #fff; background: rgba(255,255,255,0.05); border-right: 4px solid var(--primary-green); }
        
        .badge-notify {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 0.7rem;
            padding: 3px 7px;
            border-radius: 50px;
            font-weight: bold;
        }

        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 20px; }
        .card-header { background: #fff; border-bottom: 1px solid #f0f0f0; padding: 15px 20px; font-weight: bold; }
        .badge { padding: 6px 12px; border-radius: 6px; }
    </style>
    
    <script>
        function toggleSidebarMenu(event) {
            if (event) {
                event.preventDefault();
                event.stopPropagation();
            }
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mainWrapper = document.querySelector('.main-wrapper');
            
            if (sidebar && overlay) {
                sidebar.classList.toggle('show');
                overlay.classList.toggle('show');
                
                // للتحكم في المساحة في الشاشات الكبيرة
                if (window.innerWidth >= 992) {
                    if (sidebar.style.display === 'none') {
                        sidebar.style.display = 'block';
                        mainWrapper.style.marginRight = 'var(--sidebar-width)';
                    } else {
                        sidebar.style.display = 'none';
                        mainWrapper.style.marginRight = '0';
                    }
                }
            }
            return false;
        }

        // إخفاء القائمة الجانبية تلقائياً في صفحة المراسلة إذا طلب ذلك
        document.addEventListener('DOMContentLoaded', function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('hide_sidebar') || window.location.pathname.includes('internal_messages.php')) {
                const sidebar = document.getElementById('sidebar');
                const mainWrapper = document.querySelector('.main-wrapper');
                if (sidebar && mainWrapper && window.innerWidth >= 992) {
                    sidebar.style.display = 'none';
                    mainWrapper.style.marginRight = '0';
                }
            }
        });
    </script>
</head>
<body>
    <div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebarMenu(event)"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h5 class="mb-0 text-white"><?php echo $settings['site_name']; ?></h5>
            <small class="text-muted">لوحة التحكم</small>
        </div>
        <div class="sidebar-menu">
            <?php 
                $user_role = $_SESSION['role'] ?? 'editor';
                $is_admin = ($user_role === 'admin' || $user_role === 'developer');
            ?>
            <a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home"></i> الرئيسية
            </a>

            <a href="internal_messages.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'internal_messages.php' ? 'active' : ''; ?>">
                <i class="fas fa-comments"></i> المراسلة الداخلية
                <?php if($unread_internal_count > 0): ?>
                    <span class="badge bg-danger badge-notify"><?php echo $unread_internal_count; ?></span>
                <?php endif; ?>
            </a>

            <?php if($is_admin || $settings['allow_editor_batches']): ?>
            <a href="batches.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'batches.php' ? 'active' : ''; ?>">
                <i class="fas fa-layer-group"></i> إدارة الدفعات
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_passports']): ?>
            <a href="passports.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'passports.php' ? 'active' : ''; ?>">
                <i class="fas fa-passport"></i> إدارة الجوازات
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_statuses']): ?>
            <a href="statuses.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'statuses.php' ? 'active' : ''; ?>">
                <i class="fas fa-info-circle"></i> إدارة الحالات
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_services']): ?>
            <a href="services.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'services.php' ? 'active' : ''; ?>">
                <i class="fas fa-concierge-bell"></i> إدارة الخدمات
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_currencies']): ?>
            <a href="currencies.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'currencies.php' ? 'active' : ''; ?>">
                <i class="fas fa-coins"></i> إدارة العملات
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_news']): ?>
            <a href="news.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'news.php' ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i> إدارة الأخبار
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_messages']): ?>
            <a href="messages.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'messages.php' ? 'active' : ''; ?>">
                <i class="fas fa-envelope"></i> الرسائل
                <?php if($unread_messages > 0): ?>
                    <span class="badge bg-danger badge-notify"><?php echo $unread_messages; ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_subscribers']): ?>
            <a href="subscribers.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'subscribers.php' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i> المشتركين
                <?php if($new_subscribers > 0): ?>
                    <span class="badge bg-warning text-dark badge-notify"><?php echo $new_subscribers; ?></span>
                <?php endif; ?>
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_home_content']): ?>
            <a href="home_content.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'home_content.php' ? 'active' : ''; ?>">
                <i class="fas fa-home-edit"></i> إدارة محتوى الرئيسية
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_pages']): ?>
            <a href="content.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'content.php' ? 'active' : ''; ?>">
                <i class="fas fa-edit"></i> إدارة الصفحات الأخرى
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_slider']): ?>
            <a href="slider.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'slider.php' ? 'active' : ''; ?>">
                <i class="fas fa-images"></i> إدارة السلايدر
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_users']): ?>
            <a href="users.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'users.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-shield"></i> إدارة المستخدمين
            </a>
            <?php endif; ?>

            <?php if($is_admin || $settings['allow_editor_settings']): ?>
            <a href="settings.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'settings.php' ? 'active' : ''; ?>">
                <i class="fas fa-cogs"></i> الإعدادات
            </a>
            <?php endif; ?>
            <hr class="mx-3 opacity-10">
            <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">
                <i class="fas fa-user-circle"></i> الملف الشخصي
            </a>
            <a href="logout.php" class="text-danger">
                <i class="fas fa-sign-out-alt"></i> تسجيل الخروج
            </a>
        </div>
    </div>

    <!-- Main Wrapper -->
    <div class="main-wrapper">
        <nav class="top-navbar">
            <button class="btn btn-light" id="sidebarToggle" onclick="toggleSidebarMenu(event)" style="z-index: 10000;">
                <i class="fas fa-bars"></i>
            </button>
            <div class="dropdown">
                <div class="d-flex align-items-center dropdown-toggle" role="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                    <div class="bg-light rounded-circle me-2 d-flex align-items-center justify-content-center position-relative overflow-hidden shadow-sm" style="width: 35px; height: 35px; border: 1px solid #eee;">
                        <?php if($currentUser['profile_image']): ?>
                            <img src="../assets/uploads/profiles/<?php echo $currentUser['profile_image']; ?>" style="width: 100%; height: 100%; object-fit: cover;">
                        <?php else: ?>
                            <i class="fas fa-user text-muted small"></i>
                        <?php endif; ?>
                        <?php if($unread_internal_count > 0): ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.6rem; padding: 4px 6px; z-index: 10;">
                                <?php echo $unread_internal_count; ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <span class="fw-bold d-none d-md-inline me-1">مرحباً، <?php echo $currentUser['full_name'] ?: $currentUser['username']; ?></span>
                    <i class="fas fa-chevron-down small text-muted ms-1 d-none d-md-inline"></i>
                </div>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2" aria-labelledby="userDropdown">
                    <li>
                        <a class="dropdown-item py-2" href="internal_messages.php?hide_sidebar=1">
                            <i class="fas fa-comments me-2 text-info"></i> الرسائل الداخلية
                            <?php if($unread_internal_count > 0): ?>
                                <span class="badge bg-danger ms-2"><?php echo $unread_internal_count; ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="profile.php">
                            <i class="fas fa-user-edit me-2 text-primary"></i> تعديل الملف الشخصي
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="../index.php" target="_blank">
                            <i class="fas fa-external-link-alt me-2 text-success"></i> معاينة الموقع
                        </a>
                    </li>
                    <li><hr class="dropdown-divider opacity-50"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger" href="logout.php">
                            <i class="fas fa-sign-out-alt me-2"></i> تسجيل الخروج
                        </a>
                    </li>
                </ul>
            </div>
        </nav>
        <div class="content-body p-4">
