<?php
require_once 'header.php';

// قائمة المنصات الاجتماعية مع الأيقونات
$social_platforms = [
    'Facebook' => 'fab fa-facebook',
    'Twitter' => 'fab fa-twitter',
    'Instagram' => 'fab fa-instagram',
    'LinkedIn' => 'fab fa-linkedin',
    'YouTube' => 'fab fa-youtube',
    'TikTok' => 'fab fa-tiktok',
    'WhatsApp' => 'fab fa-whatsapp',
    'Telegram' => 'fab fa-telegram',
    'Snapchat' => 'fab fa-snapchat',
    'Pinterest' => 'fab fa-pinterest',
    'Reddit' => 'fab fa-reddit',
    'Discord' => 'fab fa-discord'
];

// تحديث الإعدادات العامة
if(isset($_POST['update_settings'])) {
    $site_logo = $_POST['current_logo'] ?? '';
    $site_favicon = $_POST['current_favicon'] ?? '';
    $upload_dir = '../assets/uploads/';

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // معالجة رفع الشعار
    if(!empty($_FILES['site_logo']['name'])) {
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $file_ext = strtolower(pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed_extensions)) {
            $site_logo = time() . '_logo.' . $file_ext;
            if(!move_uploaded_file($_FILES['site_logo']['tmp_name'], $upload_dir . $site_logo)) {
                $error = "فشل رفع شعار الموقع";
            }
        } else {
            $error = "صيغة الشعار غير مدعومة. استخدم JPG أو PNG أو GIF أو WebP";
        }
    }

    // معالجة رفع الأيقونة
    if(!empty($_FILES['site_favicon']['name']) && !isset($error)) {
        $allowed_extensions = ['ico', 'png', 'jpg', 'jpeg', 'gif'];
        $file_ext = strtolower(pathinfo($_FILES['site_favicon']['name'], PATHINFO_EXTENSION));
        
        if(in_array($file_ext, $allowed_extensions)) {
            $site_favicon = time() . '_favicon.' . $file_ext;
            if(!move_uploaded_file($_FILES['site_favicon']['tmp_name'], $upload_dir . $site_favicon)) {
                $error = "فشل رفع أيقونة المتصفح";
            }
        } else {
            $error = "صيغة الأيقونة غير مدعومة. استخدم ICO أو PNG أو JPG";
        }
    }

    if(!isset($error)) {
        // معالجة الروابط الاجتماعية المتعددة
        $social_links = [];
        if(!empty($_POST['social_platforms'])) {
            foreach($_POST['social_platforms'] as $index => $platform) {
                if(!empty($platform) && !empty($_POST['social_urls'][$index])) {
                    $social_links[] = [
                        'platform' => htmlspecialchars($platform),
                        'url' => filter_var($_POST['social_urls'][$index], FILTER_VALIDATE_URL) ? $_POST['social_urls'][$index] : '',
                        'icon' => htmlspecialchars($_POST['social_icons'][$index] ?? '')
                    ];
                }
            }
        }
        $social_links_json = !empty($social_links) ? json_encode($social_links, JSON_UNESCAPED_UNICODE) : null;

        // معالجة قيم الـ Checkbox
        $slider_autoplay = isset($_POST['slider_autoplay']) ? 1 : 0;
        $slider_controls = isset($_POST['slider_controls']) ? 1 : 0;
        $show_ticker = isset($_POST['show_ticker']) ? 1 : 0;
        $show_office_name = isset($_POST['show_office_name']) ? 1 : 0;
        $show_passport_query = isset($_POST['show_passport_query']) ? 1 : 0;
        $auto_delete_messages = isset($_POST['auto_delete_messages']) ? 1 : 0;

        // معالجة صلاحيات المحررين
        $allow_editor_delete = isset($_POST['allow_editor_delete']) ? 1 : 0;
        $allow_editor_users = isset($_POST['allow_editor_users']) ? 1 : 0;
        $allow_editor_settings = isset($_POST['allow_editor_settings']) ? 1 : 0;
        $allow_editor_slider = isset($_POST['allow_editor_slider']) ? 1 : 0;
        $allow_editor_pages = isset($_POST['allow_editor_pages']) ? 1 : 0;
        $allow_editor_home_content = isset($_POST['allow_editor_home_content']) ? 1 : 0;
        $allow_editor_messages = isset($_POST['allow_editor_messages']) ? 1 : 0;
        $allow_editor_batches = isset($_POST['allow_editor_batches']) ? 1 : 0;
        $allow_editor_passports = isset($_POST['allow_editor_passports']) ? 1 : 0;
        $allow_editor_statuses = isset($_POST['allow_editor_statuses']) ? 1 : 0;
        $allow_editor_services = isset($_POST['allow_editor_services']) ? 1 : 0;
        $allow_editor_currencies = isset($_POST['allow_editor_currencies']) ? 1 : 0;
        $allow_editor_news = isset($_POST['allow_editor_news']) ? 1 : 0;
        $allow_editor_subscribers = isset($_POST['allow_editor_subscribers']) ? 1 : 0;

        // التحقق من صحة البيانات
        $errors = [];
        
        if(empty($_POST['site_name'])) {
            $errors[] = "اسم الموقع مطلوب";
        }
        
        if(!empty($_POST['email']) && !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "البريد الإلكتروني غير صحيح";
        }
        
        if(!empty($_POST['latitude']) && !is_numeric($_POST['latitude'])) {
            $errors[] = "خط العرض يجب أن يكون رقماً";
        }
        
        if(!empty($_POST['longitude']) && !is_numeric($_POST['longitude'])) {
            $errors[] = "خط الطول يجب أن يكون رقماً";
        }
        
        if(!empty($_POST['batch_repeat_days']) && !is_numeric($_POST['batch_repeat_days'])) {
            $errors[] = "عدد أيام تكرار الدفعة يجب أن يكون رقماً";
        }
        
        if(!empty($_POST['ticker_speed']) && !is_numeric($_POST['ticker_speed'])) {
            $errors[] = "سرعة الشريط يجب أن تكون رقماً";
        }
        
        if(!empty($_POST['slider_interval']) && !is_numeric($_POST['slider_interval'])) {
            $errors[] = "فترة الشريط يجب أن تكون رقماً";
        }

        if(!empty($errors)) {
            $error = implode("<br>", $errors);
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE settings SET 
                    site_name = ?, site_logo = ?, site_favicon = ?, email = ?, phone = ?, address = ?, 
                    latitude = ?, longitude = ?, primary_color = ?, secondary_color = ?, header_color = ?, 
                    footer_color = ?, batch_repeat_days = ?, ticker_speed = ?, ticker_bg_color = ?, 
                    sidebar_color = ?, menu_btn_color = ?, slider_autoplay = ?, slider_controls = ?, 
                    slider_interval = ?, show_ticker = ?, show_office_name = ?, copyright_text = ?, 
                    developer_name = ?, developer_link = ?, show_passport_query = ?, query_bg_color = ?, 
                    query_btn_color = ?, query_title = ?, meta_description = ?, meta_keywords = ?,
                    social_links = ?, auto_delete_messages = ?,
                    allow_editor_delete = ?, allow_editor_users = ?, allow_editor_settings = ?, 
                    allow_editor_slider = ?, allow_editor_pages = ?, allow_editor_home_content = ?, 
                    allow_editor_messages = ?, allow_editor_batches = ?, allow_editor_passports = ?, 
                    allow_editor_statuses = ?, allow_editor_services = ?, allow_editor_currencies = ?, 
                    allow_editor_news = ?, allow_editor_subscribers = ?,
                    query_placeholder = ?, query_success_message = ?, query_error_message = ?,
                    query_loading_text = ?, query_modal_width = ?, query_text_color = ?, query_border_radius = ?
                    WHERE id = 1");
                    
                $stmt->execute([
                    $_POST['site_name'], $site_logo, $site_favicon, $_POST['email'] ?? '', $_POST['phone'] ?? '', $_POST['address'] ?? '', 
                    $_POST['latitude'] ?? '', $_POST['longitude'] ?? '', $_POST['primary_color'] ?? '#0d6efd', $_POST['secondary_color'] ?? '#6c757d', 
                    $_POST['header_color'] ?? '#212529', $_POST['footer_color'] ?? '#212529', $_POST['batch_repeat_days'] ?? 15, $_POST['ticker_speed'] ?? 40, $_POST['ticker_bg_color'] ?? '#82c91e', 
                    $_POST['sidebar_color'] ?? '#212529', $_POST['menu_btn_color'] ?? '#82c91e', $slider_autoplay, $slider_controls, 
                    $_POST['slider_interval'] ?? 5000, $show_ticker, $show_office_name, $_POST['copyright_text'] ?? '', 
                    $_POST['developer_name'] ?? '', $_POST['developer_link'] ?? '', $show_passport_query, $_POST['query_bg_color'] ?? 'rgba(255, 255, 255, 0.1)', 
                    $_POST['query_btn_color'] ?? '#0d6efd', $_POST['query_title'] ?? 'استعلم عن حالة جوازك', $_POST['meta_description'] ?? '', $_POST['meta_keywords'] ?? '',
                    $social_links_json, $auto_delete_messages,
                    $allow_editor_delete, $allow_editor_users, $allow_editor_settings, 
                    $allow_editor_slider, $allow_editor_pages, $allow_editor_home_content, 
                    $allow_editor_messages, $allow_editor_batches, $allow_editor_passports, 
                    $allow_editor_statuses, $allow_editor_services, $allow_editor_currencies, 
                    $allow_editor_news, $allow_editor_subscribers,
                    $_POST['query_placeholder'] ?? 'أدخل رقم الجواز هنا...', $_POST['query_success_message'] ?? 'تم العثور على بيانات الجواز',
                    $_POST['query_error_message'] ?? 'لم يتم العثور على الجواز', $_POST['query_loading_text'] ?? 'جاري البحث...',
                    $_POST['query_modal_width'] ?? '600px', $_POST['query_text_color'] ?? '#ffffff', $_POST['query_border_radius'] ?? '15px'
                ]);
                
                $success = "تم حفظ الإعدادات بنجاح!";
            } catch (PDOException $e) {
                $error = "خطأ في قاعدة البيانات: " . $e->getMessage();
            }
        }
    }
}

// جلب الإعدادات الحالية
try {
    $settings = $pdo->query("SELECT * FROM settings WHERE id = 1 LIMIT 1")->fetch();
    if(!$settings) {
        $error = "لم يتم العثور على إعدادات الموقع";
    }
    
    // فك ترميز الروابط الاجتماعية
    $social_links_array = [];
    if(!empty($settings['social_links'])) {
        $social_links_array = json_decode($settings['social_links'], true) ?? [];
    }
} catch (PDOException $e) {
    $error = "خطأ في جلب الإعدادات: " . $e->getMessage();
}
?>

<style>
    .settings-card { border: none; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.05); overflow: hidden; background: #fff; }
    .nav-tabs-custom { border-bottom: none; background: #f8f9fa; padding: 10px 20px 0; gap: 10px; }
    .nav-tabs-custom .nav-link { border: none; border-radius: 12px 12px 0 0; padding: 12px 25px; font-weight: 600; color: #6c757d; transition: 0.3s; }
    .nav-tabs-custom .nav-link.active { background: #fff; color: #0d6efd; box-shadow: 0 -5px 15px rgba(0,0,0,0.02); }
    .form-label { font-weight: 600; color: #495057; margin-bottom: 8px; font-size: 0.95rem; }
    .form-control, .form-select { border-radius: 12px; padding: 12px 15px; border: 1.5px solid #eee; transition: 0.3s; }
    .form-control:focus, .form-select:focus { border-color: #0d6efd; box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25); }
    .color-input-wrapper { display: flex; align-items: center; gap: 15px; background: #f8f9fa; padding: 10px; border-radius: 15px; border: 1.5px solid #eee; }
    .form-control-color { width: 50px; height: 50px; border: none; border-radius: 10px; cursor: pointer; }
    .section-title { font-size: 1.1rem; font-weight: 700; color: #0d6efd; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
    .section-title::after { content: ''; flex: 1; height: 2px; background: #f0f0f0; }
    .upload-preview { max-height: 100px; border-radius: 10px; margin-top: 10px; border: 1px solid #eee; object-fit: contain; }
    .required::after { content: ' *'; color: #dc3545; }
    .form-check-input { width: 1.5em; height: 1.5em; cursor: pointer; }
    .form-check-label { cursor: pointer; user-select: none; }
    .social-link-item { background: #f8f9fa; padding: 15px; border-radius: 12px; border: 1px solid #eee; margin-bottom: 10px; }
    .social-link-item .btn-remove { float: left; }
    .social-link-item::after { content: ''; display: table; clear: both; }
    .add-social-btn { margin-top: 10px; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4 px-3">
        <div>
            <h2 class="fw-bold text-dark mb-1">إعدادات الموقع الشاملة</h2>
            <p class="text-muted">تحكم كامل في الهوية، التصميم، والوظائف المتقدمة</p>
        </div>
    </div>

    <?php if(isset($success)): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-4 p-3 mb-4">
            <i class="fas fa-check-circle me-2"></i><?php echo $success; ?>
        </div>
    <?php endif; ?>
    
    <?php if(isset($error)): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-4 p-3 mb-4">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error; ?>
        </div>
    <?php endif; ?>

    <?php if(isset($settings)): ?>
    <form method="POST" enctype="multipart/form-data">
        <div class="settings-card">
            <ul class="nav nav-tabs nav-tabs-custom" id="settingsTabs" role="tablist">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#general" type="button"><i class="fas fa-globe me-2"></i> الهوية</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#design" type="button"><i class="fas fa-palette me-2"></i> التصميم</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#seo" type="button"><i class="fab fa-google me-2"></i> SEO وجوجل</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#contact" type="button"><i class="fas fa-headset me-2"></i> التواصل</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#query" type="button"><i class="fas fa-search me-2"></i> الاستعلامات</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#permissions" type="button"><i class="fas fa-user-lock me-2"></i> الصلاحيات</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#advanced" type="button"><i class="fas fa-sliders-h me-2"></i> متقدم</button></li>
            </ul>

            <div class="tab-content p-4 p-lg-5">
                <!-- الهوية -->
                <div class="tab-pane fade show active" id="general">
                    <div class="section-title">المعلومات الأساسية</div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label required">اسم الموقع</label>
                            <input type="text" name="site_name" class="form-control" value="<?php echo htmlspecialchars($settings['site_name'] ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">حقوق الملكية (Footer Text)</label>
                            <input type="text" name="copyright_text" class="form-control" value="<?php echo htmlspecialchars($settings['copyright_text'] ?? ''); ?>" placeholder="© 2026 جميع الحقوق محفوظة">
                        </div>
                    </div>
                    <div class="section-title">الشعارات</div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">شعار الموقع</label>
                            <input type="file" name="site_logo" class="form-control" accept="image/*">
                            <input type="hidden" name="current_logo" value="<?php echo htmlspecialchars($settings['site_logo'] ?? ''); ?>">
                            <small class="text-muted">الصيغ المدعومة: JPG, PNG, GIF, WebP</small>
                            <?php if(!empty($settings['site_logo'])): ?>
                                <div class="mt-2">
                                    <img src="../assets/uploads/<?php echo htmlspecialchars($settings['site_logo']); ?>" class="upload-preview" alt="شعار الموقع">
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">أيقونة المتصفح (Favicon)</label>
                            <input type="file" name="site_favicon" class="form-control" accept="image/*">
                            <input type="hidden" name="current_favicon" value="<?php echo htmlspecialchars($settings['site_favicon'] ?? ''); ?>">
                            <small class="text-muted">الصيغ المدعومة: ICO, PNG, JPG</small>
                            <?php if(!empty($settings['site_favicon'])): ?>
                                <div class="mt-2">
                                    <img src="../assets/uploads/<?php echo htmlspecialchars($settings['site_favicon']); ?>" class="upload-preview" style="width: 50px;" alt="أيقونة المتصفح">
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- التصميم -->
                <div class="tab-pane fade" id="design">
                    <div class="section-title">الألوان</div>
                    <div class="row g-4">
                        <?php 
                        $colors = [
                            'primary_color' => 'اللون الأساسي', 
                            'secondary_color' => 'اللون الثانوي',
                            'header_color' => 'لون الهيدر', 
                            'footer_color' => 'لون الفوتر',
                            'sidebar_color' => 'لون القائمة الجانبية', 
                            'menu_btn_color' => 'لون أزرار القائمة',
                            'ticker_bg_color' => 'لون خلفية الشريط'
                        ];
                        foreach($colors as $key => $label): ?>
                        <div class="col-md-4">
                            <label class="form-label"><?php echo $label; ?></label>
                            <div class="color-input-wrapper">
                                <input type="color" name="<?php echo $key; ?>" class="form-control-color" value="<?php echo htmlspecialchars($settings[$key] ?? '#0d6efd'); ?>">
                                <span class="small text-uppercase text-muted"><?php echo htmlspecialchars($settings[$key] ?? '#0d6efd'); ?></span>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                    <div class="section-title mt-5">إعدادات الشريط الدوار (Slider)</div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">فترة التبديل (ميلي ثانية)</label>
                            <input type="number" name="slider_interval" class="form-control" value="<?php echo htmlspecialchars($settings['slider_interval'] ?? 5000); ?>" min="1000" step="500">
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch p-3 bg-light rounded-3 h-100 d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" name="slider_autoplay" id="slider_autoplay" <?php echo ($settings['slider_autoplay'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold ms-2" for="slider_autoplay">التشغيل التلقائي</label>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-check form-switch p-3 bg-light rounded-3 h-100 d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" name="slider_controls" id="slider_controls" <?php echo ($settings['slider_controls'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold ms-2" for="slider_controls">عرض التحكم</label>
                            </div>
                        </div>
                    </div>

                    <div class="section-title mt-5">إعدادات الشريط الإخباري (Ticker)</div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label">سرعة الشريط</label>
                            <input type="number" name="ticker_speed" class="form-control" value="<?php echo htmlspecialchars($settings['ticker_speed'] ?? 40); ?>" min="1" max="100">
                        </div>
                        <div class="col-md-8">
                            <div class="form-check form-switch p-3 bg-light rounded-3 h-100 d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" name="show_ticker" id="show_ticker" <?php echo ($settings['show_ticker'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold ms-2" for="show_ticker">عرض الشريط الإخباري</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SEO -->
                <div class="tab-pane fade" id="seo">
                    <div class="section-title">إعدادات محركات البحث (SEO)</div>
                    <div class="mb-4">
                        <label class="form-label">وصف الموقع (Meta Description)</label>
                        <textarea name="meta_description" class="form-control" rows="3" placeholder="وصف قصير عن موقعك (160 حرف تقريباً)"><?php echo htmlspecialchars($settings['meta_description'] ?? ''); ?></textarea>
                        <small class="text-muted">هذا الوصف يظهر في نتائج البحث في جوجل</small>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">الكلمات المفتاحية (Meta Keywords)</label>
                        <input type="text" name="meta_keywords" class="form-control" value="<?php echo htmlspecialchars($settings['meta_keywords'] ?? ''); ?>" placeholder="كلمة1, كلمة2, كلمة3">
                        <small class="text-muted">افصل الكلمات بفواصل</small>
                    </div>
                </div>

                <!-- التواصل -->
                <div class="tab-pane fade" id="contact">
                    <div class="section-title">معلومات الاتصال</div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">البريد الإلكتروني</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($settings['email'] ?? ''); ?>" placeholder="info@example.com">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رقم الهاتف</label>
                            <input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($settings['phone'] ?? ''); ?>" placeholder="+966 XX XXX XXXX">
                        </div>
                        <div class="col-md-12">
                            <label class="form-label">العنوان</label>
                            <input type="text" name="address" class="form-control" value="<?php echo htmlspecialchars($settings['address'] ?? ''); ?>" placeholder="العنوان الكامل">
                        </div>
                    </div>

                    <div class="section-title">الموقع الجغرافي (للخريطة)</div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">خط العرض (Latitude)</label>
                            <input type="text" name="latitude" class="form-control" value="<?php echo htmlspecialchars($settings['latitude'] ?? ''); ?>" placeholder="21.3891">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">خط الطول (Longitude)</label>
                            <input type="text" name="longitude" class="form-control" value="<?php echo htmlspecialchars($settings['longitude'] ?? ''); ?>" placeholder="39.8579">
                        </div>
                    </div>

                    <div class="section-title">روابط التواصل الاجتماعي (متعددة واختيارية)</div>
                    <div id="social_links_container">
                        <?php if(!empty($social_links_array)): ?>
                            <?php foreach($social_links_array as $index => $link): ?>
                            <div class="social-link-item">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">المنصة</label>
                                        <select name="social_platforms[]" class="form-select platform-select" onchange="updateSocialIcon(this)">
                                            <option value="">-- اختر المنصة --</option>
                                            <?php foreach($social_platforms as $platform => $icon): ?>
                                                <option value="<?php echo $platform; ?>" data-icon="<?php echo $icon; ?>" <?php echo $link['platform'] === $platform ? 'selected' : ''; ?>><?php echo $platform; ?></option>
                                            <?php endforeach; ?>
                                            <option value="Custom" <?php echo $link['platform'] === 'Custom' ? 'selected' : ''; ?>>مخصص</option>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">الرابط</label>
                                        <input type="url" name="social_urls[]" class="form-control" value="<?php echo htmlspecialchars($link['url'] ?? ''); ?>" placeholder="https://...">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">الأيقونة <span class="social-icon-preview" style="margin-right: 10px; font-size: 1.3rem;"><i class="<?php echo htmlspecialchars($link['icon'] ?? 'fas fa-link'); ?>"></i></span></label>
                                        <input type="text" name="social_icons[]" class="form-control social-icon-input" value="<?php echo htmlspecialchars($link['icon'] ?? ''); ?>" placeholder="fab fa-facebook">
                                    </div>
                                    <div class="col-md-2 d-flex align-items-end">
                                        <button type="button" class="btn btn-sm btn-danger w-100 btn-remove" onclick="this.closest('.social-link-item').remove();">
                                            <i class="fas fa-trash me-1"></i> حذف
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" class="btn btn-sm btn-success add-social-btn" onclick="addSocialLink();">
                        <i class="fas fa-plus me-1"></i> إضافة رابط تواصل جديد
                    </button>
                </div>

                <!-- الاستعلامات -->
                <div class="tab-pane fade" id="query">
                    <div class="section-title">إعدادات نموذج الاستعلام عن الجوازات</div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-12">
                            <label class="form-label">عنوان الاستعلام</label>
                            <input type="text" name="query_title" class="form-control" value="<?php echo htmlspecialchars($settings['query_title'] ?? 'استعلم عن حالة جوازك'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نص العنصر النائب (Placeholder)</label>
                            <input type="text" name="query_placeholder" class="form-control" value="<?php echo htmlspecialchars($settings['query_placeholder'] ?? 'أدخل رقم الجواز هنا...'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">نص التحميل</label>
                            <input type="text" name="query_loading_text" class="form-control" value="<?php echo htmlspecialchars($settings['query_loading_text'] ?? 'جاري البحث...'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رسالة النجاح</label>
                            <input type="text" name="query_success_message" class="form-control" value="<?php echo htmlspecialchars($settings['query_success_message'] ?? 'تم العثور على بيانات الجواز'); ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رسالة الخطأ</label>
                            <input type="text" name="query_error_message" class="form-control" value="<?php echo htmlspecialchars($settings['query_error_message'] ?? 'لم يتم العثور على الجواز'); ?>">
                        </div>
                    </div>

                    <div class="section-title">تصميم النافذة (Modal)</div>
                    <div class="row g-4">
                        <div class="col-md-4">
                            <label class="form-label">عرض النافذة</label>
                            <input type="text" name="query_modal_width" class="form-control" value="<?php echo htmlspecialchars($settings['query_modal_width'] ?? '600px'); ?>" placeholder="600px">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">لون النص</label>
                            <input type="color" name="query_text_color" class="form-control" value="<?php echo htmlspecialchars($settings['query_text_color'] ?? '#ffffff'); ?>" style="height: 45px;">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">تقوس الزوايا</label>
                            <input type="text" name="query_border_radius" class="form-control" value="<?php echo htmlspecialchars($settings['query_border_radius'] ?? '15px'); ?>" placeholder="15px">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">لون خلفية النافذة</label>
                            <input type="text" name="query_bg_color" class="form-control" value="<?php echo htmlspecialchars($settings['query_bg_color'] ?? 'rgba(255, 255, 255, 0.1)'); ?>" placeholder="rgba(255, 255, 255, 0.1)">
                            <small class="text-muted">استخدم صيغة rgba أو hex</small>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">لون زر الاستعلام</label>
                            <input type="color" name="query_btn_color" class="form-control" value="<?php echo htmlspecialchars($settings['query_btn_color'] ?? '#0d6efd'); ?>" style="height: 45px;">
                        </div>
                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 bg-light rounded-3">
                                <input class="form-check-input" type="checkbox" name="show_passport_query" id="show_passport_query" <?php echo ($settings['show_passport_query'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="show_passport_query">عرض نموذج الاستعلام عن الجوازات</label>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- الصلاحيات -->
                <div class="tab-pane fade" id="permissions">
                    <div class="section-title">صلاحيات المحررين (Editor Permissions)</div>
                    <p class="text-muted mb-4">حدد الوحدات التي يمكن للمحررين الوصول إليها وتعديلها</p>
                    <div class="row g-3">
                        <?php 
                        $perms = [
                            'allow_editor_passports' => 'إدارة الجوازات', 
                            'allow_editor_batches' => 'إدارة الدفعات',
                            'allow_editor_statuses' => 'إدارة الحالات', 
                            'allow_editor_services' => 'إدارة الخدمات',
                            'allow_editor_news' => 'إدارة الأخبار', 
                            'allow_editor_messages' => 'إدارة الرسائل',
                            'allow_editor_home_content' => 'إدارة محتوى الرئيسية', 
                            'allow_editor_settings' => 'إدارة الإعدادات',
                            'allow_editor_slider' => 'إدارة الشريط الدوار',
                            'allow_editor_pages' => 'إدارة الصفحات',
                            'allow_editor_users' => 'إدارة المستخدمين',
                            'allow_editor_delete' => 'حذف العناصر'
                        ];
                        foreach($perms as $key => $label): ?>
                        <div class="col-md-4">
                            <div class="form-check form-switch p-3 bg-light rounded-3">
                                <input class="form-check-input" type="checkbox" name="<?php echo $key; ?>" id="<?php echo $key; ?>" <?php echo ($settings[$key] ?? 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="<?php echo $key; ?>"><?php echo $label; ?></label>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- الإعدادات المتقدمة -->
                <div class="tab-pane fade" id="advanced">
                    <div class="section-title">معلومات المطور</div>
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label">اسم المطور</label>
                            <input type="text" name="developer_name" class="form-control" value="<?php echo htmlspecialchars($settings['developer_name'] ?? ''); ?>" placeholder="اسم المطور أو الشركة">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">رابط المطور</label>
                            <input type="url" name="developer_link" class="form-control" value="<?php echo htmlspecialchars($settings['developer_link'] ?? ''); ?>" placeholder="https://example.com">
                        </div>
                    </div>

                    <div class="section-title">إعدادات الدفعات والرسائل</div>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label">عدد أيام تكرار الدفعة</label>
                            <input type="number" name="batch_repeat_days" class="form-control" value="<?php echo htmlspecialchars($settings['batch_repeat_days'] ?? 15); ?>" min="1">
                        </div>
                        <div class="col-md-6">
                            <div class="form-check form-switch p-3 bg-light rounded-3 h-100 d-flex align-items-center">
                                <input class="form-check-input" type="checkbox" name="auto_delete_messages" id="auto_delete_messages" <?php echo ($settings['auto_delete_messages'] ?? 0) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold ms-2" for="auto_delete_messages">حذف الرسائل تلقائياً</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-check form-switch p-3 bg-light rounded-3">
                                <input class="form-check-input" type="checkbox" name="show_office_name" id="show_office_name" <?php echo ($settings['show_office_name'] ?? 1) ? 'checked' : ''; ?>>
                                <label class="form-check-label fw-bold" for="show_office_name">عرض اسم المكتب في الرسائل</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-4 bg-light border-top text-center">
                <button type="submit" name="update_settings" class="btn btn-primary px-5 py-3 rounded-pill fw-bold">
                    <i class="fas fa-save me-2"></i> حفظ كافة الإعدادات
                </button>
            </div>
        </div>
    </form>
    <?php else: ?>
        <div class="alert alert-warning border-0 shadow-sm rounded-4 p-4">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <strong>تنبيه:</strong> لم يتم العثور على إعدادات الموقع. يرجى التحقق من قاعدة البيانات.
        </div>
    <?php endif; ?>
</div>

<script src="js/social-links.js"></script>

<?php require_once 'footer.php'; ?>
