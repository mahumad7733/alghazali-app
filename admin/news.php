<?php
require_once 'header.php';

// التحقق من الصلاحية
$user_role = $_SESSION['role'] ?? 'editor';
if($user_role === 'editor' && !$settings['allow_editor_news']) {
    echo "<script>alert('ليس لديك صلاحية للوصول لهذه الصفحة'); location.href='index.php';</script>";
    exit();
}

// إضافة خبر جديد
if(isset($_POST['add_news'])) {
    $stmt = $pdo->prepare("INSERT INTO news (title, content, is_active) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['title'], $_POST['content'], 1]);
    header("Location: news.php?success=1");
    exit();
}

// تعديل خبر
if(isset($_POST['edit_news'])) {
    $stmt = $pdo->prepare("UPDATE news SET title = ?, content = ?, is_active = ? WHERE id = ?");
    $is_active = isset($_POST['is_active']) ? 1 : 0;
    $stmt->execute([$_POST['title'], $_POST['content'], $is_active, $_POST['news_id']]);
    header("Location: news.php?updated=1");
    exit();
}

// حذف خبر
if(isset($_GET['delete'])) {
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
    $stmt->execute([$_GET['delete']]);
    header("Location: news.php?deleted=1");
    exit();
}

$news_list = $pdo->query("SELECT * FROM news ORDER BY created_at DESC")->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark"><i class="fas fa-bullhorn me-2 text-primary"></i> إدارة شريط الأخبار</h3>
        <button class="btn btn-primary shadow-sm rounded-pill px-4 fw-bold" data-bs-toggle="modal" data-bs-target="#addNewsModal">
            <i class="fas fa-plus-circle me-1"></i> إضافة خبر جديد
        </button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3 py-3">
            <i class="fas fa-check-circle me-2"></i> تم إضافة الخبر بنجاح إلى شريط الأخبار!
        </div>
    <?php endif; ?>
    <?php if(isset($_GET['updated'])): ?>
        <div class="alert alert-info border-0 shadow-sm rounded-3 py-3">
            <i class="fas fa-info-circle me-2"></i> تم تحديث بيانات الخبر بنجاح.
        </div>
    <?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 py-3">
            <i class="fas fa-trash-alt me-2"></i> تم حذف الخبر من النظام بنجاح.
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3" style="width: 40%;">عنوان الخبر (يظهر في الشريط)</th>
                            <th style="width: 20%;">تاريخ النشر</th>
                            <th style="width: 15%;">الحالة</th>
                            <th class="text-center" style="width: 25%;">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($news_list)): ?>
                            <tr><td colspan="4" class="text-center py-5 text-muted">لا توجد أخبار مضافة حالياً. ابدأ بإضافة خبرك الأول!</td></tr>
                        <?php endif; ?>
                        <?php foreach($news_list as $news): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold text-dark"><?php echo htmlspecialchars($news['title']); ?></td>
                            <td class="text-muted small"><?php echo date('Y/m/d H:i', strtotime($news['created_at'])); ?></td>
                            <td>
                                <?php if($news['is_active']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2"><i class="fas fa-eye me-1"></i> مفعّل</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-2"><i class="fas fa-eye-slash me-1"></i> مخفي</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1" data-bs-toggle="modal" data-bs-target="#editNewsModal<?php echo $news['id']; ?>">
                                    <i class="fas fa-edit me-1"></i> تعديل
                                </button>
                                <a href="?delete=<?php echo $news['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('هل أنت متأكد من حذف هذا الخبر نهائياً؟')">
                                    <i class="fas fa-trash me-1"></i> حذف
                                </a>
                            </td>
                        </tr>

                        <!-- Modal تعديل الخبر -->
                        <div class="modal fade" id="editNewsModal<?php echo $news['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" class="modal-content border-0 shadow-lg">
                                    <div class="modal-header bg-primary text-white py-3">
                                        <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> تعديل بيانات الخبر</h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4">
                                        <input type="hidden" name="news_id" value="<?php echo $news['id']; ?>">
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">عنوان الخبر</label>
                                            <input type="text" name="title" class="form-control rounded-3 py-2" value="<?php echo htmlspecialchars($news['title']); ?>" placeholder="أدخل العنوان الذي سيظهر للمستخدمين" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">محتوى إضافي (اختياري)</label>
                                            <textarea name="content" class="form-control rounded-3" rows="4" placeholder="تفاصيل الخبر..."><?php echo htmlspecialchars($news['content']); ?></textarea>
                                        </div>
                                        <div class="bg-light p-3 rounded-3">
                                            <div class="form-check form-switch mb-0">
                                                <input class="form-check-input" type="checkbox" name="is_active" id="activeCheck<?php echo $news['id']; ?>" <?php echo $news['is_active'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label fw-bold text-dark" for="activeCheck<?php echo $news['id']; ?>">تفعيل الخبر في الشريط المتحرك</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer bg-light border-0">
                                        <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                                        <button type="submit" name="edit_news" class="btn btn-primary px-4 rounded-pill shadow-sm fw-bold">حفظ التغييرات</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal إضافة خبر -->
<div class="modal fade" id="addNewsModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i> إضافة خبر جديد للشريط</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3">
                    <label class="form-label fw-bold">عنوان الخبر</label>
                    <input type="text" name="title" class="form-control rounded-3 py-2" placeholder="اكتب العنوان هنا ليظهر فوراً في الشريط" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">محتوى الخبر (اختياري)</label>
                    <textarea name="content" class="form-control rounded-3" rows="4" placeholder="تفاصيل إضافية للخبر..."></textarea>
                </div>
                <div class="alert alert-info border-0 py-2 small mb-0">
                    <i class="fas fa-info-circle me-1"></i> سيتم تفعيل الخبر تلقائياً بمجرد إضافته.
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" name="add_news" class="btn btn-primary px-4 rounded-pill shadow-sm fw-bold">إضافة الخبر الآن</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>
