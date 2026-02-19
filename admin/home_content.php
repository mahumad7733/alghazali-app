<?php
require_once 'header.php';

// التحقق من الصلاحية
$user_role = $_SESSION['role'] ?? 'editor';
if($user_role === 'editor' && !$settings['allow_editor_home_content']) {
    echo "<script>alert('ليس لديك صلاحية للوصول لهذه الصفحة'); location.href='index.php';</script>";
    exit();
}

// تحديث المحتوى
if(isset($_POST['update_content'])) {
    foreach($_POST['sections'] as $key => $data) {
        $stmt = $pdo->prepare("UPDATE site_content SET section_title = ?, section_text = ?, meta_title = ?, meta_description = ?, meta_keywords = ? WHERE section_key = ?");
        $stmt->execute([
            $data['title'], 
            $data['text'], 
            $data['meta_title'] ?? '', 
            $data['meta_description'] ?? '', 
            $data['meta_keywords'] ?? '', 
            $key
        ]);
    }
    
    // معالجة رفع الصور إذا وجدت
    if(!empty($_FILES['section_images']['name'])) {
        foreach($_FILES['section_images']['name'] as $key => $name) {
            if(!empty($name)) {
                $tmp_name = $_FILES['section_images']['tmp_name'][$key];
                $new_name = time() . '_' . $name;
                if(move_uploaded_file($tmp_name, '../assets/uploads/' . $new_name)) {
                    $stmt = $pdo->prepare("UPDATE site_content SET section_image = ? WHERE section_key = ?");
                    $stmt->execute([$new_name, $key]);
                }
            }
        }
    }
    echo "<script>location.href='home_content.php?success=1';</script>";
    exit();
}

$contents = [];
$stmt = $pdo->query("SELECT * FROM site_content");
while($row = $stmt->fetch()) {
    $contents[$row['section_key']] = $row;
}
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fas fa-edit me-2 text-primary"></i> إدارة محتوى الصفحات و SEO</h3>
        <div class="text-muted small">يمكنك تخصيص إعدادات SEO لكل قسم بشكل مستقل</div>
    </div>
    
    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle me-2"></i> تم تحديث المحتوى وإعدادات SEO بنجاح.
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="row">
            <!-- قسم من نحن -->
            <div class="col-md-12 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> قسم "من نحن" (About Us)</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">العنوان الرئيسي</label>
                                    <input type="text" name="sections[about_summary][title]" class="form-control rounded-3" value="<?php echo $contents['about_summary']['section_title'] ?? ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">النص الوصفي</label>
                                    <textarea name="sections[about_summary][text]" class="form-control rounded-3" rows="5"><?php echo $contents['about_summary']['section_text'] ?? ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">الصورة المصاحبة</label>
                                    <input type="file" name="section_images[about_summary]" class="form-control rounded-3">
                                    <?php if(!empty($contents['about_summary']['section_image'])): ?>
                                        <img src="../assets/uploads/<?php echo $contents['about_summary']['section_image']; ?>" height="60" class="mt-2 border rounded shadow-sm">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6 bg-light rounded-4 p-4">
                                <h6 class="fw-bold text-primary mb-3"><i class="fas fa-search me-2"></i> إعدادات SEO لهذا القسم</h6>
                                <div class="mb-3">
                                    <label class="form-label small">عنوان الصفحة (Meta Title)</label>
                                    <input type="text" name="sections[about_summary][meta_title]" class="form-control form-control-sm" value="<?php echo $contents['about_summary']['meta_title'] ?? ''; ?>" placeholder="اتركه فارغاً لاستخدام اسم الموقع">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">وصف SEO (Meta Description)</label>
                                    <textarea name="sections[about_summary][meta_description]" class="form-control form-control-sm" rows="2"><?php echo $contents['about_summary']['meta_description'] ?? ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">الكلمات المفتاحية (Keywords)</label>
                                    <input type="text" name="sections[about_summary][meta_keywords]" class="form-control form-control-sm" value="<?php echo $contents['about_summary']['meta_keywords'] ?? ''; ?>" placeholder="كلمة1, كلمة2...">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- قسم الحج والعمرة -->
            <div class="col-md-12 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-success text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-kaaba me-2"></i> قسم "الحج والعمرة"</h5>
                    </div>
                    <div class="card-body p-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label fw-bold">العنوان</label>
                                    <input type="text" name="sections[hajj_umrah][title]" class="form-control rounded-3" value="<?php echo $contents['hajj_umrah']['section_title'] ?? ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">النص</label>
                                    <textarea name="sections[hajj_umrah][text]" class="form-control rounded-3" rows="5"><?php echo $contents['hajj_umrah']['section_text'] ?? ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-bold">الصورة</label>
                                    <input type="file" name="section_images[hajj_umrah]" class="form-control rounded-3">
                                    <?php if(!empty($contents['hajj_umrah']['section_image'])): ?>
                                        <img src="../assets/uploads/<?php echo $contents['hajj_umrah']['section_image']; ?>" height="60" class="mt-2 border rounded shadow-sm">
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6 bg-light rounded-4 p-4">
                                <h6 class="fw-bold text-success mb-3"><i class="fas fa-search me-2"></i> إعدادات SEO لهذا القسم</h6>
                                <div class="mb-3">
                                    <label class="form-label small">عنوان الصفحة (Meta Title)</label>
                                    <input type="text" name="sections[hajj_umrah][meta_title]" class="form-control form-control-sm" value="<?php echo $contents['hajj_umrah']['meta_title'] ?? ''; ?>">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">وصف SEO (Meta Description)</label>
                                    <textarea name="sections[hajj_umrah][meta_description]" class="form-control form-control-sm" rows="2"><?php echo $contents['hajj_umrah']['meta_description'] ?? ''; ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small">الكلمات المفتاحية (Keywords)</label>
                                    <input type="text" name="sections[hajj_umrah][meta_keywords]" class="form-control form-control-sm" value="<?php echo $contents['hajj_umrah']['meta_keywords'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- الأهداف والرسالة والرؤية -->
            <?php 
            $icons = ['goal' => ['الهدف', 'bg-info'], 'mission' => ['الرسالة', 'bg-warning'], 'vision' => ['الرؤية', 'bg-dark']];
            foreach($icons as $key => $info): 
            ?>
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                    <div class="card-header <?php echo $info[1]; ?> text-white py-3"><?php echo $info[0]; ?></div>
                    <div class="card-body p-3">
                        <div class="mb-2">
                            <label class="form-label small fw-bold">العنوان</label>
                            <input type="text" name="sections[<?php echo $key; ?>][title]" class="form-control form-control-sm" value="<?php echo $contents[$key]['section_title'] ?? ''; ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold">النص</label>
                            <textarea name="sections[<?php echo $key; ?>][text]" class="form-control form-control-sm" rows="3"><?php echo $contents[$key]['section_text'] ?? ''; ?></textarea>
                        </div>
                        <div class="bg-light p-2 rounded-3">
                            <label class="form-label x-small fw-bold text-muted">SEO Keywords</label>
                            <input type="text" name="sections[<?php echo $key; ?>][meta_keywords]" class="form-control form-control-sm" value="<?php echo $contents[$key]['meta_keywords'] ?? ''; ?>" placeholder="كلمات مفتاحية...">
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="sticky-bottom bg-white p-3 border-top shadow-lg rounded-top-4 mt-4">
            <button type="submit" name="update_content" class="btn btn-primary btn-lg w-100 rounded-pill shadow">
                <i class="fas fa-save me-2"></i> حفظ كافة التعديلات وإعدادات SEO
            </button>
        </div>
    </form>
</div>

<style>
    .x-small { font-size: 0.75rem; }
    .sticky-bottom { z-index: 1020; }
</style>

<?php require_once 'footer.php'; ?>
