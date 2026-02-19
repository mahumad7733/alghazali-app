<?php
require_once 'includes/db.php';
$stmt = $pdo->prepare("SELECT * FROM site_content WHERE section_key = 'about_summary'");
$stmt->execute();
$page_seo = $stmt->fetch();

// تحديث متغيرات SEO قبل تضمين الهيدر
if($page_seo) {
    $settings['meta_description'] = $page_seo['meta_description'] ?: $settings['meta_description'];
    $settings['meta_keywords'] = $page_seo['meta_keywords'] ?: $settings['meta_keywords'];
    $settings['site_name'] = ($page_seo['meta_title'] ?: "من نحن") . " | " . $settings['site_name'];
}

require_once 'includes/header.php';
?>

<div class="container my-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="mb-4">من نحن</h2>
            <p class="lead">نحن وكالة رائدة في مجال خدمات السفر والسياحة، متخصصون في تنظيم رحلات الحج والعمرة بأعلى مستويات الراحة والخدمة.</p>
            
            <div class="card border-0 bg-light mb-4">
                <div class="card-body">
                    <h5 class="text-primary"><i class="fas fa-bullseye me-2"></i> رسالتنا</h5>
                    <p class="mb-0">نسعى للرقي بخدمات الحج والعمرة وبرامج السياحة والسفر بجودة وتميز لنيل رضى عملاءنا من خلال تقديم افضل الخدمات وتلبية التطلعات لنحافظ على مكانتنا المرموقة ونكون الشركة الاولى على الصعيد المحلي في المجال و الزبائن سعداء والمعلمة النجحه.</p>
                </div>
            </div>

            <p>تأسست وكالتنا لتكون الجسر الذي يربط ضيوف الرحمن بأطهر بقاع الأرض، من خلال توفير برامج متكاملة تشمل السكن، النقل، والتأشيرات، مع فريق عمل متخصص يسهر على راحتكم على مدار الساعة.</p>
            <p>رؤيتنا هي التميز في تقديم الخدمات السياحية والدينية، وضمان تجربة سفر لا تُنسى لكل عميل من عملائنا.</p>
        </div>
        <div class="col-md-6">
            <img src="https://images.unsplash.com/photo-1565031491910-e57fac031c41?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80" class="img-fluid rounded shadow" alt="About Us">
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
