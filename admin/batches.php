<?php
require_once 'header.php';

// التحقق من الصلاحية
$user_role = $_SESSION['role'] ?? 'editor';
if($user_role === 'editor' && !$settings['allow_editor_batches']) {
    echo "<script>alert('ليس لديك صلاحية للوصول لهذه الصفحة'); location.href='index.php';</script>";
    exit();
}

$arabic_months = [
    1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو',
    7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
];

// إضافة دفعة جديدة
if(isset($_POST['add_batch'])) {
    $month_num = (int)$_POST['month'];
    $month_name = $arabic_months[$month_num];
    $stmt = $pdo->prepare("INSERT INTO batches (batch_day, batch_month, batch_year, batch_month_name, status_id) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_POST['day'], $month_num, $_POST['year'], $month_name, $_POST['status_id']]);
}

// إغلاق أو فتح الدفعة
if(isset($_GET['toggle_close'])) {
    $batch_id = (int)$_GET['toggle_close'];
    $status = (int)$_GET['status'];
    $stmt = $pdo->prepare("UPDATE batches SET is_closed = ? WHERE id = ?");
    $stmt->execute([$status, $batch_id]);
    header("Location: batches.php");
    exit;
}

// تحديث حالة الدفعة (وتحديث جميع الجوازات التابعة لها)
if(isset($_POST['update_batch_status'])) {
    $batch_id = $_POST['batch_id'];
    $status_id = $_POST['status_id'];
    $status_date = date('Y-m-d');
    
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("UPDATE batches SET status_id = ? WHERE id = ?");
        $stmt->execute([$status_id, $batch_id]);
        
        $stmt = $pdo->prepare("UPDATE passports SET status_id = ?, status_date = ? WHERE batch_id = ?");
        $stmt->execute([$status_id, $status_date, $batch_id]);
        
        $pdo->commit();
    } catch (Exception $e) {
        $pdo->rollBack();
    }
}

$batches = $pdo->query("
    SELECT b.*, s.status_name, s.status_color, COUNT(p.id) as passport_count
    FROM batches b 
    LEFT JOIN statuses s ON b.status_id = s.id 
    LEFT JOIN passports p ON b.id = p.batch_id
    GROUP BY b.id
    ORDER BY b.created_at DESC
")->fetchAll();
$statuses = $pdo->query("SELECT * FROM statuses")->fetchAll();
$settings = $pdo->query("SELECT batch_repeat_days FROM settings LIMIT 1")->fetch();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>إدارة الدفعات</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBatchModal">إضافة دفعة جديدة</button>
    </div>

    <div class="alert alert-info">
        <i class="fas fa-calendar-alt me-2"></i> إعدادات التكرار: يتم تكرار الدفعات كل <strong><?php echo $settings['batch_repeat_days']; ?></strong> يوم. يمكنك تعديل هذا من الإعدادات.
    </div>

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-4 py-3">اسم الدفعة</th>
                            <th>التاريخ</th>
                            <th>عدد الجوازات</th>
                            <th>الحالة الحالية</th>
                            <th>حالة الدفعة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($batches as $b): ?>
                        <tr class="<?php echo $b['is_closed'] ? 'table-light opacity-75' : ''; ?>">
                            <td class="px-4 py-3 fw-bold">
                                دفعة شهر <?php echo $b['batch_month_name'] ?: $arabic_months[$b['batch_month']]; ?> (<?php echo $b['batch_year']; ?>)
                            </td>
                            <td><?php echo $b['batch_day'] . '/' . $b['batch_month'] . '/' . $b['batch_year']; ?></td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <i class="fas fa-file me-1"></i> <?php echo $b['passport_count']; ?> جواز
                                </span>
                            </td>
                            <td>
                                <span class="badge" style="background-color: <?php echo $b['status_color']; ?>;">
                                    <?php echo $b['status_name']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($b['is_closed']): ?>
                                    <span class="badge bg-danger">مغلقة</span>
                                <?php else: ?>
                                    <span class="badge bg-success">مفتوحة</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#updateStatusModal<?php echo $b['id']; ?>">
                                        <i class="fas fa-sync-alt"></i> تغيير الحالة
                                    </button>
                                    <?php if($b['is_closed']): ?>
                                        <a href="?toggle_close=<?php echo $b['id']; ?>&status=0" class="btn btn-sm btn-outline-success" onclick="return confirm('هل تريد إعادة فتح هذه الدفعة؟')">
                                            <i class="fas fa-folder-open"></i> فتح الدفعة
                                        </a>
                                    <?php else: ?>
                                        <a href="?toggle_close=<?php echo $b['id']; ?>&status=1" class="btn btn-sm btn-outline-danger" onclick="return confirm('إغلاق الدفعة سيخفي جميع جوازاتها من العرض العام. هل أنت متأكد؟')">
                                            <i class="fas fa-folder"></i> إغلاق الدفعة
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>

                        <!-- Modal تحديث الحالة -->
                        <div class="modal fade" id="updateStatusModal<?php echo $b['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header"><h5>تحديث حالة الدفعة</h5></div>
                                        <div class="modal-body">
                                            <input type="hidden" name="batch_id" value="<?php echo $b['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">الحالة الجديدة</label>
                                                <select name="status_id" class="form-select">
                                                    <?php foreach($statuses as $status): ?>
                                                        <option value="<?php echo $status['id']; ?>" <?php echo ($status['id'] == $b['status_id']) ? 'selected' : ''; ?>>
                                                            <?php echo $status['status_name']; ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <p class="text-danger small">سيتم تحديث حالة جميع الجوازات في هذه الدفعة تلقائياً.</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="submit" name="update_batch_status" class="btn btn-primary">تحديث الكل</button>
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

<!-- Modal إضافة دفعة -->
<div class="modal fade" id="addBatchModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header"><h5>إضافة دفعة جديدة</h5></div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-4 mb-3">
                            <label class="form-label">اليوم</label>
                            <input type="number" name="day" class="form-control" value="<?php echo date('d'); ?>" required>
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">الشهر</label>
                            <select name="month" class="form-select" required>
                                <?php foreach($arabic_months as $num => $name): ?>
                                    <option value="<?php echo $num; ?>" <?php echo ($num == date('m')) ? 'selected' : ''; ?>><?php echo $name; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-4 mb-3">
                            <label class="form-label">السنة</label>
                            <input type="number" name="year" class="form-control" value="<?php echo date('Y'); ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">الحالة الأولية</label>
                        <select name="status_id" class="form-select" required>
                            <?php foreach($statuses as $status): ?>
                                <option value="<?php echo $status['id']; ?>"><?php echo $status['status_name']; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add_batch" class="btn btn-primary w-100">حفظ الدفعة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
