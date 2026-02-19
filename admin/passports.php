<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

session_start();
if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$error = null;

$arabic_months = [
    1 => 'يناير', 2 => 'فبراير', 3 => 'مارس', 4 => 'أبريل', 5 => 'مايو', 6 => 'يونيو',
    7 => 'يوليو', 8 => 'أغسطس', 9 => 'سبتمبر', 10 => 'أكتوبر', 11 => 'نوفمبر', 12 => 'ديسمبر'
];

function emptyToNull($value) {
    return (empty($value) || $value == '') ? null : $value;
}

// معالجة طلبات POST قبل أي إخراج HTML
if(isset($_POST['add_passport'])) {
    $stmt = $pdo->prepare("INSERT INTO passports (full_name, passport_number, status_id, batch_id, office_name, received_date, sent_to_embassy_date, embassy_exit_date, transport_delivery_date, delivery_date, cancellation_date, cancellation_reason, visa_number, visa_issue_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['full_name'], 
        $_POST['passport_number'], 
        $_POST['status_id'], 
        emptyToNull($_POST['batch_id']), 
        $_POST['office_name'], 
        emptyToNull($_POST['received_date']), 
        emptyToNull($_POST['sent_to_embassy_date']), 
        emptyToNull($_POST['embassy_exit_date']), 
        emptyToNull($_POST['transport_delivery_date']), 
        emptyToNull($_POST['delivery_date']), 
        emptyToNull($_POST['cancellation_date']), 
        $_POST['cancellation_reason'],
        emptyToNull($_POST['visa_number']),
        emptyToNull($_POST['visa_issue_date'])
    ]);
    echo "<script>location.href='passports.php?success=1';</script>";
    exit();
}

// تحديث بيانات جواز
if(isset($_POST['update_passport'])) {
    $stmt = $pdo->prepare("UPDATE passports SET 
        full_name = ?, passport_number = ?, status_id = ?, batch_id = ?, 
        office_name = ?, received_date = ?, sent_to_embassy_date = ?, 
        embassy_exit_date = ?, transport_delivery_date = ?, delivery_date = ?, cancellation_date = ?, cancellation_reason = ?,
        visa_number = ?, visa_issue_date = ?
        WHERE id = ?");
    $stmt->execute([
        $_POST['full_name'], 
        $_POST['passport_number'], 
        $_POST['status_id'], 
        emptyToNull($_POST['batch_id']), 
        $_POST['office_name'], 
        emptyToNull($_POST['received_date']), 
        emptyToNull($_POST['sent_to_embassy_date']), 
        emptyToNull($_POST['embassy_exit_date']), 
        emptyToNull($_POST['transport_delivery_date']), 
        emptyToNull($_POST['delivery_date']), 
        emptyToNull($_POST['cancellation_date']), 
        $_POST['cancellation_reason'], 
        emptyToNull($_POST['visa_number']),
        emptyToNull($_POST['visa_issue_date']),
        $_POST['passport_id']
    ]);
    echo "<script>location.href='passports.php?success=2';</script>";
    exit();
}

// الآن يمكننا استدعاء header.php بأمان
require_once 'header.php';

// الفلاتر
$where_clauses = ["1=1"];
if(isset($_GET['status_filter']) && !empty($_GET['status_filter'])) {
    $where_clauses[] = "p.status_id = " . intval($_GET['status_filter']);
}
if(isset($_GET['batch_filter']) && !empty($_GET['batch_filter'])) {
    $where_clauses[] = "p.batch_id = " . intval($_GET['batch_filter']);
}
$where_sql = implode(" AND ", $where_clauses);

$passports = $pdo->query("
    SELECT p.*, s.status_name, s.status_color, b.batch_day, b.batch_month, b.batch_year, b.batch_month_name 
    FROM passports p 
    LEFT JOIN statuses s ON p.status_id = s.id 
    LEFT JOIN batches b ON p.batch_id = b.id 
    WHERE $where_sql
    ORDER BY p.created_at DESC
")->fetchAll();

$statuses = $pdo->query("SELECT * FROM statuses")->fetchAll();
$batches = $pdo->query("SELECT * FROM batches WHERE is_closed = 0 ORDER BY created_at DESC")->fetchAll();
$all_batches = $pdo->query("SELECT * FROM batches ORDER BY created_at DESC")->fetchAll();
$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fas fa-passport me-2 text-primary"></i> إدارة الجوازات</h3>
        <button class="btn btn-primary shadow-sm rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#addPassportModal">
            <i class="fas fa-plus me-1"></i> إضافة جواز جديد
        </button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3">
            <?php echo $_GET['success'] == 1 ? 'تمت إضافة الجواز بنجاح.' : 'تم تحديث بيانات الجواز بنجاح.'; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- فلاتر البحث -->
    <div class="card mb-4 border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form method="GET" class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" id="dynamicSearch" class="form-control bg-light border-0" placeholder="بحث سريع بالاسم أو رقم الجواز...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select name="status_filter" class="form-select bg-light border-0" onchange="this.form.submit()">
                        <option value="">كل الحالات</option>
                        <?php foreach($statuses as $s): ?>
                            <option value="<?php echo $s['id']; ?>" <?php echo (isset($_GET['status_filter']) && $_GET['status_filter'] == $s['id']) ? 'selected' : ''; ?>>
                                <?php echo $s['status_name']; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="batch_filter" class="form-select bg-light border-0" onchange="this.form.submit()">
                        <option value="">كل الدفعات</option>
                        <?php foreach($all_batches as $b): ?>
                            <option value="<?php echo $b['id']; ?>" <?php echo (isset($_GET['batch_filter']) && $_GET['batch_filter'] == $b['id']) ? 'selected' : ''; ?>>
                                دفعة <?php echo $b['batch_month_name'] ?: $arabic_months[$b['batch_month']]; ?> (<?php echo $b['batch_day'].'/'.$b['batch_month']; ?>)
                                <?php echo $b['is_closed'] ? '[مغلقة]' : ''; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <a href="passports.php" class="btn btn-outline-secondary w-100 rounded-pill border-0 bg-light">
                        <i class="fas fa-undo me-1"></i> إعادة ضبط
                    </a>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="passportsTable">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">الاسم الرباعي</th>
                            <th>رقم الجواز</th>
                            <th>الدفعة</th>
                            <th>الحالة</th>
                            <th>رقم التأشيرة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($passports as $p): ?>
                        <tr class="passport-row">
                            <td class="px-4 py-3 fw-bold passport-name"><?php echo $p['full_name']; ?></td>
                            <td class="passport-number"><span class="badge bg-light text-dark border px-3 py-2"><?php echo $p['passport_number']; ?></span></td>
                            <td>
                                <?php if($p['batch_id']): ?>
                                    <small class="fw-bold text-primary">
                                        دفعة <?php echo $p['batch_month_name'] ?: $arabic_months[$p['batch_month']]; ?>
                                    </small>
                                <?php else: ?>
                                    <span class="text-muted small">بدون دفعة</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-2" style="background-color: <?php echo $p['status_color']; ?>; color: #fff;">
                                    <?php echo $p['status_name']; ?>
                                </span>
                            </td>
                            <td>
                                <?php if($p['visa_number']): ?>
                                    <small class="fw-bold text-success"><?php echo $p['visa_number']; ?></small>
                                <?php else: ?>
                                    <span class="text-muted small">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editPassportModal<?php echo $p['id']; ?>">
                                    <i class="fas fa-edit me-1"></i> تعديل
                                </button>
                            </td>
                        </tr>

                        <!-- Modal تعديل الجواز -->
                        <div class="modal fade" id="editPassportModal<?php echo $p['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content border-0 shadow-lg">
                                    <form method="POST">
                                        <div class="modal-header bg-primary text-white py-3">
                                            <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i> تعديل بيانات الجواز: <?php echo $p['passport_number']; ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="passport_id" value="<?php echo $p['id']; ?>">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">الاسم الرباعي</label>
                                                    <input type="text" name="full_name" class="form-control" value="<?php echo $p['full_name']; ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">رقم الجواز</label>
                                                    <input type="text" name="passport_number" class="form-control" value="<?php echo $p['passport_number']; ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">الدفعة (اختياري)</label>
                                                    <select name="batch_id" class="form-select">
                                                        <option value="">بدون دفعة</option>
                                                        <?php foreach($all_batches as $b): ?>
                                                            <option value="<?php echo $b['id']; ?>" <?php echo $p['batch_id'] == $b['id'] ? 'selected' : ''; ?>>
                                                                دفعة <?php echo $b['batch_month_name'] ?: $arabic_months[$b['batch_month']]; ?> (<?php echo $b['batch_day'].'/'.$b['batch_month']; ?>)
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">اسم المكتب المورد</label>
                                                    <input type="text" name="office_name" class="form-control" value="<?php echo $p['office_name']; ?>">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">الحالة الحالية</label>
                                                    <select name="status_id" class="form-select" required>
                                                        <?php foreach($statuses as $s): ?>
                                                            <option value="<?php echo $s['id']; ?>" <?php echo $p['status_id'] == $s['id'] ? 'selected' : ''; ?>>
                                                                <?php echo $s['status_name']; ?>
                                                            </option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">تاريخ الاستلام</label>
                                                    <input type="date" name="received_date" class="form-control" value="<?php echo $p['received_date']; ?>">
                                                </div>
                                                
                                                <div class="col-md-12"><hr></div>
                                                
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">رقم التأشيرة</label>
                                                    <input type="text" name="visa_number" class="form-control" value="<?php echo $p['visa_number']; ?>" placeholder="يملأ عند صدور التأشيرة">
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">تاريخ إصدار التأشيرة</label>
                                                    <input type="date" name="visa_issue_date" class="form-control" value="<?php echo $p['visa_issue_date']; ?>">
                                                </div>

                                                <div class="col-md-12"><hr></div>

                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">تاريخ الإرسال للقنصلية</label>
                                                    <input type="date" name="sent_to_embassy_date" class="form-control" value="<?php echo $p['sent_to_embassy_date']; ?>">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">تاريخ الخروج من القنصلية</label>
                                                    <input type="date" name="embassy_exit_date" class="form-control" value="<?php echo $p['embassy_exit_date']; ?>">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">تاريخ التسليم للنقل</label>
                                                    <input type="date" name="transport_delivery_date" class="form-control" value="<?php echo $p['transport_delivery_date']; ?>">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">تاريخ التسليم النهائي</label>
                                                    <input type="date" name="delivery_date" class="form-control" value="<?php echo $p['delivery_date']; ?>">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">تاريخ الإلغاء</label>
                                                    <input type="date" name="cancellation_date" class="form-control" value="<?php echo $p['cancellation_date']; ?>">
                                                </div>
                                                <div class="col-md-4 mb-3">
                                                    <label class="form-label fw-bold">سبب الإلغاء</label>
                                                    <input type="text" name="cancellation_reason" class="form-control" value="<?php echo $p['cancellation_reason']; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light border-0">
                                            <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                                            <button type="submit" name="update_passport" class="btn btn-primary rounded-pill px-4 shadow-sm">حفظ التغييرات</button>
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

<!-- Modal إضافة جواز جديد -->
<div class="modal fade" id="addPassportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <form method="POST">
                <div class="modal-header bg-primary text-white py-3">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i> إضافة جواز سفر جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الاسم الرباعي</label>
                            <input type="text" name="full_name" class="form-control" placeholder="أدخل الاسم الكامل" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">رقم الجواز</label>
                            <input type="text" name="passport_number" class="form-control" placeholder="مثال: A12345678" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الدفعة (اختياري)</label>
                            <select name="batch_id" class="form-select">
                                <option value="">بدون دفعة</option>
                                <?php foreach($batches as $b): ?>
                                    <option value="<?php echo $b['id']; ?>">
                                        دفعة <?php echo $b['batch_month_name'] ?: $arabic_months[$b['batch_month']]; ?> (<?php echo $b['batch_day'].'/'.$b['batch_month']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">اسم المكتب المورد</label>
                            <input type="text" name="office_name" class="form-control" placeholder="أدخل اسم المكتب">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">الحالة الأولية</label>
                            <select name="status_id" class="form-select" required>
                                <?php foreach($statuses as $s): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo $s['status_name']; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">تاريخ الاستلام</label>
                            <input type="date" name="received_date" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                        </div>

                        <div class="col-md-12"><hr></div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">رقم التأشيرة</label>
                            <input type="text" name="visa_number" class="form-control" placeholder="يملأ عند صدور التأشيرة">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">تاريخ إصدار التأشيرة</label>
                            <input type="date" name="visa_issue_date" class="form-control">
                        </div>

                        <div class="col-md-12"><hr></div>

                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">تاريخ الإرسال للقنصلية</label>
                            <input type="date" name="sent_to_embassy_date" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">تاريخ الخروج من القنصلية</label>
                            <input type="date" name="embassy_exit_date" class="form-control">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">تاريخ التسليم للنقل</label>
                            <input type="date" name="transport_delivery_date" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">إغلاق</button>
                    <button type="submit" name="add_passport" class="btn btn-primary rounded-pill px-4 shadow-sm">إضافة الجواز</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // البحث الديناميكي في الجدول
    document.getElementById('dynamicSearch').addEventListener('keyup', function() {
        let searchValue = this.value.toLowerCase();
        let tableRows = document.querySelectorAll('.passport-row');
        
        tableRows.forEach(row => {
            let name = row.querySelector('.passport-name').textContent.toLowerCase();
            let number = row.querySelector('.passport-number').textContent.toLowerCase();
            
            if(name.includes(searchValue) || number.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>

<?php require_once 'footer.php'; ?>
