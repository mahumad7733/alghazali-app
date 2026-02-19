<?php
require_once 'db.php';
require_once 'functions.php';
$settings = getSettings($pdo);
$social_links = $pdo->query("SELECT * FROM social_links")->fetchAll();
$news_list = $pdo->query("SELECT * FROM news WHERE is_active = 1 ORDER BY created_at DESC LIMIT 10")->fetchAll();

// تحديد الصفحة الحالية
$current_file = basename($_SERVER['PHP_SELF'], ".php");

// إعدادات شريط الأخبار
$show_ticker = $settings['show_ticker'] ?? 1;
$ticker_speed = $settings['ticker_speed'] ?? 25;
$ticker_bg = $settings['ticker_bg_color'] ?? '#82c91e';

// SEO المتقدم
$page_title = ($current_file == 'index' ? '' : ' - ') . $settings['site_name'];
if($current_file == 'about') $page_title = "من نحن" . $page_title;
elseif($current_file == 'services') $page_title = "خدماتنا" . $page_title;
elseif($current_file == 'contact') $page_title = "اتصل بنا" . $page_title;
else $page_title = $settings['site_name'];

$meta_desc = getPageDescription($settings, $current_file);
$meta_keys = getPageKeywords($settings, $current_file);
$canonical_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title; ?></title>
    
    <!-- SEO Meta Tags المتقدمة -->
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <meta name="keywords" content="<?php echo $meta_keys; ?>">
    <meta name="author" content="<?php echo $settings['site_name']; ?>">
    <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
    <link rel="canonical" href="<?php echo $canonical_url; ?>">
    
    <!-- Schema.org Markup (JSON-LD) لتحسين ظهور جوجل -->
    <script type="application/ld+json">
    <?php echo generateSchemaMarkup($settings); ?>
    </script>
    
    <!-- Google Search Console Verification -->
    <?php if(!empty($settings['google_verification'])): ?>
    <meta name="google-site-verification" content="<?php echo $settings['google_verification']; ?>" />
    <?php endif; ?>

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo $canonical_url; ?>">
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $meta_desc; ?>">
    <meta property="og:site_name" content="<?php echo $settings['site_name']; ?>">
    <meta property="og:locale" content="ar_AR">
    <?php if($settings['site_logo']): ?>
    <meta property="og:image" content="assets/uploads/<?php echo $settings['site_logo']; ?>">
    <meta property="og:image:alt" content="<?php echo $settings['site_name']; ?>">
    <?php endif; ?>

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $page_title; ?>">
    <meta name="twitter:description" content="<?php echo $meta_desc; ?>">

    <link rel="icon" href="assets/uploads/<?php echo $settings['site_favicon']; ?>">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <style>
        :root {
            --primary-color: <?php echo $settings['primary_color'] ?? '#82c91e'; ?>;
            --secondary-color: <?php echo $settings['secondary_color'] ?? '#6c757d'; ?>;
            --header-bg: <?php echo $settings['header_color'] ?? '#ffffff'; ?>;
            --footer-bg: <?php echo $settings['footer_color'] ?? '#343a40'; ?>;
            --qawafel-green: #82c91e;
            --ticker-bg: <?php echo $ticker_bg; ?>;
            --menu-btn-color: <?php echo $settings['menu_btn_color'] ?? '#82c91e'; ?>;
        }
        html, body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background-color: #ffffff; 
            padding-top: 0; 
            overflow-x: hidden !important; 
            width: 100% !important;
            position: relative;
            margin: 0;
        }
        .navbar { background-color: var(--header-bg) !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .navbar-brand { color: #333 !important; font-weight: bold; }
        .nav-link { color: #555 !important; font-weight: 500; }
        .nav-link:hover { color: var(--primary-color) !important; }
        .navbar-toggler { background-color: var(--menu-btn-color) !important; border-color: var(--menu-btn-color) !important; }
        
        /* شريط الأخبار */
        .news-ticker-container {
            background-color: var(--ticker-bg);
            color: white;
            height: 42px;
            display: flex;
            align-items: center;
            overflow: hidden;
            position: relative;
            z-index: 1000;
        }
        .ticker-label {
            background-color: rgba(0,0,0,0.15);
            padding: 0 20px;
            height: 100%;
            display: flex;
            align-items: center;
            font-weight: bold;
            font-size: 0.9rem;
            z-index: 5;
            white-space: nowrap;
        }
        .ticker-scroll {
            display: flex;
            white-space: nowrap;
            height: 100%;
            align-items: center;
            position: absolute;
            right: 0;
            animation: ticker-move <?php echo $ticker_speed; ?>s linear infinite;
        }
        @keyframes ticker-move {
            0% { transform: translateX(0); }
            100% { transform: translateX(100%); }
        }
        
        /* زر التواصل العائم */
        .floating-social {
            position: fixed;
            bottom: 30px;
            left: 30px;
            z-index: 9999;
        }
        .social-btn-main {
            width: 60px;
            height: 60px;
            background-color: var(--qawafel-green);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: 0.3s;
        }
        .social-btn-main:hover { transform: scale(1.1); }
        .social-menu {
            position: absolute;
            bottom: 70px;
            left: 0;
            display: none;
            flex-direction: column;
            gap: 10px;
        }
        .social-menu.show { display: flex; }
        .social-item {
            width: 50px;
            height: 50px;
            background-color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            color: #333;
            text-decoration: none;
            transition: 0.3s;
        }
        .social-item:hover { transform: translateX(5px); background-color: #f8f9fa; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <?php if($settings['site_logo']): ?>
                    <img src="assets/uploads/<?php echo $settings['site_logo']; ?>" alt="<?php echo $settings['site_name']; ?> - وكالة سفريات وسياحة" height="45">
                <?php else: ?>
                    <?php echo $settings['site_name']; ?>
                <?php endif; ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="تبديل القائمة">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="about.php">من نحن</a></li>
                    <li class="nav-item"><a class="nav-link" href="services.php">خدماتنا</a></li>
                    <li class="nav-item"><a class="nav-link" href="contact.php">اتصل بنا</a></li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-success btn-sm rounded-pill px-3 mt-2 mt-lg-0" href="admin/login.php">
                            <i class="fas fa-sign-in-alt me-1"></i> تسجيل دخول
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <?php if($show_ticker && !empty($news_list)): ?>
    <div class="news-ticker-container">
        <div class="ticker-label">آخر الأخبار</div>
        <div class="ticker-content-box" style="flex:1; overflow:hidden; position:relative; height:100%;">
            <div class="ticker-scroll">
                <?php foreach($news_list as $news): ?>
                    <div class="ticker-news-item" style="padding:0 50px;">
                        <strong><?php echo htmlspecialchars($news['title']); ?>:</strong>
                        <span><?php echo htmlspecialchars($news['content'] ?? ''); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <div class="floating-social">
        <div class="social-menu" id="socialMenu">
            <?php foreach($social_links as $link): ?>
                <a href="<?php echo $link['link_url']; ?>" target="_blank" class="social-item" title="<?php echo $link['platform_name']; ?>">
                    <i class="<?php echo $link['platform_icon']; ?>"></i>
                </a>
            <?php endforeach; ?>
        </div>
        <div class="social-btn-main" onclick="document.getElementById('socialMenu').classList.toggle('show')">
            <i class="fas fa-comments"></i>
        </div>
    </div>
    <div class="content-wrapper">
