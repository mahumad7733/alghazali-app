<?php
function getSettings($pdo) {
    $stmt = $pdo->query("SELECT * FROM settings LIMIT 1");
    return $stmt->fetch();
}

function getNews($pdo, $limit = 5) {
    $stmt = $pdo->prepare("SELECT * FROM news WHERE is_active = 1 ORDER BY created_at DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function getServices($pdo) {
    $stmt = $pdo->query("
        SELECT s.*, c.currency_name, c.currency_symbol 
        FROM services s 
        LEFT JOIN currencies c ON s.currency_id = c.id 
        ORDER BY s.created_at DESC
    ");
    return $stmt->fetchAll();
}

function logVisit($pdo) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $pdo->prepare("INSERT INTO statistics (type, ip_address) VALUES ('visit', ?)");
    $stmt->execute([$ip]);
}

function logQuery($pdo) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $stmt = $pdo->prepare("INSERT INTO statistics (type, ip_address) VALUES ('query', ?)");
    $stmt->execute([$ip]);
}

/**
 * SEO Functions
 */

// توليد وصف Meta ذكي بناءً على الصفحة
function getPageDescription($settings, $currentPage = 'index') {
    $base_desc = $settings['meta_description'] ?? '';
    switch($currentPage) {
        case 'about': return "تعرف على " . $settings['site_name'] . "، وكالتكم الموثوقة للسفر والسياحة والحج والعمرة في اليمن. خبرة طويلة وخدمات متميزة.";
        case 'services': return "استكشف خدمات " . $settings['site_name'] . ": تأشيرات، تذاكر طيران، رحلات سياحية، وبرامج حج وعمرة متكاملة بأفضل الأسعار.";
        case 'contact': return "تواصل مع " . $settings['site_name'] . " للاستفسار عن خدمات السفر والسياحة. نحن هنا لخدمتكم على مدار الساعة.";
        default: return $base_desc;
    }
}

// توليد كلمات مفتاحية ذكية بناءً على الصفحة
function getPageKeywords($settings, $currentPage = 'index') {
    $base_keys = $settings['meta_keywords'] ?? '';
    $extra = "سفريات اليمن، وكالة سياحة، حجز تذاكر، فيزا، حج وعمرة";
    switch($currentPage) {
        case 'about': return "عن الوكالة، من نحن، خبرة الغزالي، " . $base_keys;
        case 'services': return "خدمات سفر، حجز طيران، برامج عمرة، رحلات سياحية، " . $base_keys;
        case 'contact': return "اتصل بنا، تواصل، رقم مكتب الغزالي، عنوان الوكالة، " . $base_keys;
        default: return $base_keys . ", " . $extra;
    }
}

// توليد Schema Markup (JSON-LD) لوكالة السفر
function generateSchemaMarkup($settings) {
    $schema = [
        "@context" => "https://schema.org",
        "@type" => "TravelAgency",
        "name" => $settings['site_name'],
        "image" => "https://" . $_SERVER['HTTP_HOST'] . "/assets/uploads/" . $settings['site_logo'],
        "@id" => "https://" . $_SERVER['HTTP_HOST'],
        "url" => "https://" . $_SERVER['HTTP_HOST'],
        "telephone" => $settings['phone'],
        "email" => $settings['email'],
        "address" => [
            "@type" => "PostalAddress",
            "streetAddress" => $settings['address'],
            "addressLocality" => "Sana'a",
            "addressCountry" => "YE"
        ],
        "geo" => [
            "@type" => "GeoCoordinates",
            "latitude" => $settings['latitude'],
            "longitude" => $settings['longitude']
        ],
        "sameAs" => [] // سيتم ملؤه من روابط التواصل
    ];
    return json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
}
?>
