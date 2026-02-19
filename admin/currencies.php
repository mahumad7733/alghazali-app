<?php
require_once 'header.php';

// التحقق من الصلاحية
$user_role = $_SESSION['role'] ?? 'editor';
if($user_role === 'editor' && !$settings['allow_editor_currencies']) {
    echo "<script>alert('ليس لديك صلاحية للوصول لهذه الصفحة'); location.href='index.php';</script>";
    exit();
}

// إضافة عملة جديدة
if(isset($_POST['add_currency'])) {
    try {
        $is_default = isset($_POST['is_default']) ? 1 : 0;
        if($is_default) { $pdo->query("UPDATE currencies SET is_default = 0"); }

        $stmt = $pdo->prepare("INSERT INTO currencies (currency_name, currency_symbol, currency_code, exchange_rate, is_default) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['currency_name'], 
            $_POST['currency_symbol'], 
            $_POST['currency_code'], 
            $_POST['exchange_rate'], 
            $is_default
        ]);
        header("Location: currencies.php?success=1");
        exit;
    } catch (PDOException $e) {
        $error_msg = "خطأ في الإضافة: " . $e->getMessage();
    }
}

// تحديث عملة
if(isset($_POST['update_currency'])) {
    try {
        $is_default = isset($_POST['is_default']) ? 1 : 0;
        if($is_default) { $pdo->query("UPDATE currencies SET is_default = 0"); }

        $stmt = $pdo->prepare("UPDATE currencies SET currency_name = ?, currency_symbol = ?, currency_code = ?, exchange_rate = ?, is_default = ? WHERE id = ?");
        $stmt->execute([
            $_POST['currency_name'], 
            $_POST['currency_symbol'], 
            $_POST['currency_code'], 
            $_POST['exchange_rate'], 
            $is_default, 
            $_POST['currency_id']
        ]);
        header("Location: currencies.php?updated=1");
        exit;
    } catch (PDOException $e) {
        $error_msg = "خطأ في التحديث: " . $e->getMessage();
    }
}

// حذف عملة
if(isset($_GET['delete'])) {
    try {
        $id = (int)$_GET['delete'];
        $pdo->prepare("DELETE FROM currencies WHERE id = ? AND is_default = 0")->execute([$id]);
        header("Location: currencies.php?deleted=1");
        exit;
    } catch (PDOException $e) {
        $error_msg = "خطأ في الحذف: " . $e->getMessage();
    }
}

$currencies = $pdo->query("SELECT * FROM currencies ORDER BY is_default DESC, currency_name ASC")->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fas fa-coins me-2 text-warning"></i> إدارة العملات وأسعار الصرف</h3>
        <button class="btn btn-warning shadow-sm rounded-pill px-4 text-dark fw-bold" data-bs-toggle="modal" data-bs-target="#addCurrencyModal">
            <i class="fas fa-plus me-1"></i> إضافة عملة جديدة
        </button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success border-0 shadow-sm rounded-3">تم إضافة العملة بنجاح!</div>
    <?php endif; ?>
    <?php if(isset($_GET['updated'])): ?>
        <div class="alert alert-info border-0 shadow-sm rounded-3">تم تحديث بيانات العملة بنجاح.</div>
    <?php endif; ?>
    <?php if(isset($_GET['deleted'])): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3">تم حذف العملة بنجاح.</div>
    <?php endif; ?>
    <?php if(isset($error_msg)): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3"><?php echo $error_msg; ?></div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">اسم العملة</th>
                            <th>الرمز / الكود</th>
                            <th>سعر الصرف</th>
                            <th>الحالة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($currencies)): ?>
                            <tr><td colspan="5" class="text-center py-5 text-muted">لا توجد عملات مضافة حالياً.</td></tr>
                        <?php endif; ?>
                        <?php foreach($currencies as $c): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold">
                                <?php echo htmlspecialchars($c['currency_name']); ?>
                                <?php if($c['is_default']): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success ms-2 small">الافتراضية</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark border px-2"><?php echo htmlspecialchars($c['currency_symbol']); ?></span>
                                <span class="badge bg-dark text-white px-2"><?php echo htmlspecialchars($c['currency_code']); ?></span>
                            </td>
                            <td class="fw-bold text-primary"><?php echo number_format($c['exchange_rate'], 4); ?></td>
                            <td>
                                <?php if($c['is_default']): ?>
                                    <span class="text-success small"><i class="fas fa-check-circle me-1"></i> مفعلة كافتراضية</span>
                                <?php else: ?>
                                    <span class="text-muted small">عملة إضافية</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3 me-1" data-bs-toggle="modal" data-bs-target="#editCurrencyModal<?php echo $c['id']; ?>">
                                    <i class="fas fa-edit"></i> تعديل
                                </button>
                                <?php if(!$c['is_default']): ?>
                                <a href="?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('هل أنت متأكد من حذف هذه العملة؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal تعديل العملة -->
                        <div class="modal fade" id="editCurrencyModal<?php echo $c['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <form method="POST">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title">تعديل عملة: <?php echo htmlspecialchars($c['currency_name']); ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="currency_id" value="<?php echo $c['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">اسم العملة</label>
                                                <input type="text" name="currency_name" class="form-control" value="<?php echo htmlspecialchars($c['currency_name']); ?>" required>
                                            </div>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">الرمز (مثلاً: $)</label>
                                                    <input type="text" name="currency_symbol" class="form-control" value="<?php echo htmlspecialchars($c['currency_symbol']); ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">الكود (مثلاً: USD)</label>
                                                    <input type="text" name="currency_code" class="form-control" value="<?php echo htmlspecialchars($c['currency_code']); ?>" required>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">سعر الصرف (مقابل العملة المحلية)</label>
                                                <input type="number" step="0.0001" name="exchange_rate" class="form-control" value="<?php echo $c['exchange_rate']; ?>" required>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_default" id="defEdit<?php echo $c['id']; ?>" <?php echo $c['is_default'] ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="defEdit<?php echo $c['id']; ?>">تعيين كعملة افتراضية للموقع</label>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="submit" name="update_currency" class="btn btn-primary px-4 shadow-sm rounded-pill">حفظ التغييرات</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal إضافة عملة -->
<div class="modal fade" id="addCurrencyModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title fw-bold">إضافة عملة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم العملة</label>
                        <input type="text" name="currency_name" class="form-control" placeholder="مثال: ريال سعودي" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الرمز</label>
                            <input type="text" name="currency_symbol" class="form-control" placeholder="مثال: ر.س" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الكود</label>
                            <input type="text" name="currency_code" class="form-control" placeholder="مثال: SAR" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">سعر الصرف</label>
                        <input type="number" step="0.0001" name="exchange_rate" class="form-control" value="1.0000" required>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_default" id="addDefCheck">
                        <label class="form-check-label" for="addDefCheck">تعيين كعملة افتراضية</label>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="submit" name="add_currency" class="btn btn-warning px-4 text-dark fw-bold shadow-sm rounded-pill">إضافة العملة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
