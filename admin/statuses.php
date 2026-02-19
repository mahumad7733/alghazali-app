<?php
require_once 'header.php';

// التحقق من الصلاحية
$user_role = $_SESSION['role'] ?? 'editor';
if($user_role === 'editor' && !$settings['allow_editor_statuses']) {
    echo "<script>alert('ليس لديك صلاحية للوصول لهذه الصفحة'); location.href='index.php';</script>";
    exit();
}

$success_msg = "";
$error_msg = "";

if(isset($_POST['add_status'])) {
    try {
        $stmt = $pdo->prepare("INSERT INTO statuses (status_name, summary, status_color, show_received_date, show_sent_to_embassy_date, show_embassy_exit_date, show_transport_delivery_date, show_delivery_date, show_cancellation_date, show_summary, show_office_name, show_visa_number, show_visa_issue_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $_POST['status_name'], 
            $_POST['summary'], 
            $_POST['status_color'],
            isset($_POST['show_received_date']) ? 1 : 0,
            isset($_POST['show_sent_to_embassy_date']) ? 1 : 0,
            isset($_POST['show_embassy_exit_date']) ? 1 : 0,
            isset($_POST['show_transport_delivery_date']) ? 1 : 0,
            isset($_POST['show_delivery_date']) ? 1 : 0,
            isset($_POST['show_cancellation_date']) ? 1 : 0,
            isset($_POST['show_summary']) ? 1 : 0,
            isset($_POST['show_office_name']) ? 1 : 0,
            isset($_POST['show_visa_number']) ? 1 : 0,
            isset($_POST['show_visa_issue_date']) ? 1 : 0
        ]);
        $success_msg = "تمت إضافة الحالة الجديدة بنجاح.";
    } catch (PDOException $e) {
        $error_msg = "خطأ أثناء إضافة الحالة: " . $e->getMessage();
    }
}

if(isset($_POST['update_status'])) {
    try {
        $stmt = $pdo->prepare("UPDATE statuses SET status_name = ?, summary = ?, status_color = ?, show_received_date = ?, show_sent_to_embassy_date = ?, show_embassy_exit_date = ?, show_transport_delivery_date = ?, show_delivery_date = ?, show_cancellation_date = ?, show_summary = ?, show_office_name = ?, show_visa_number = ?, show_visa_issue_date = ? WHERE id = ?");
        $stmt->execute([
            $_POST['status_name'], 
            $_POST['summary'], 
            $_POST['status_color'], 
            isset($_POST['show_received_date']) ? 1 : 0,
            isset($_POST['show_sent_to_embassy_date']) ? 1 : 0,
            isset($_POST['show_embassy_exit_date']) ? 1 : 0,
            isset($_POST['show_transport_delivery_date']) ? 1 : 0,
            isset($_POST['show_delivery_date']) ? 1 : 0,
            isset($_POST['show_cancellation_date']) ? 1 : 0,
            isset($_POST['show_summary']) ? 1 : 0,
            isset($_POST['show_office_name']) ? 1 : 0,
            isset($_POST['show_visa_number']) ? 1 : 0,
            isset($_POST['show_visa_issue_date']) ? 1 : 0,
            $_POST['status_id']
        ]);
        $success_msg = "تم تحديث بيانات الحالة بنجاح.";
    } catch (PDOException $e) {
        $error_msg = "خطأ أثناء تحديث الحالة: " . $e->getMessage();
    }
}

$statuses = $pdo->query("SELECT * FROM statuses ORDER BY id ASC")->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold"><i class="fas fa-tasks me-2"></i> إدارة حالات الجوازات</h3>
        <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#addStatusModal">
            <i class="fas fa-plus-circle me-1"></i> إضافة حالة جديدة
        </button>
    </div>

    <?php if($success_msg): ?>
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-check-circle me-2"></i> <?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if($error_msg): ?>
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i> <?php echo $error_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">اسم الحالة</th>
                            <th>الملخص</th>
                            <th>ظهور الملخص</th>
                            <th>الحقول المفعّلة</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($statuses as $s): ?>
                        <tr>
                            <td class="px-4 py-3 fw-bold">
                                <span class="badge rounded-pill px-3 py-2" style="background-color: <?php echo $s['status_color']; ?>; color: #fff; text-shadow: 1px 1px 2px rgba(0,0,0,0.2);">
                                    <?php echo $s['status_name']; ?>
                                </span>
                            </td>
                            <td class="text-muted small"><?php echo $s['summary'] ?: 'لا يوجد ملخص'; ?></td>
                            <td class="text-center">
                                <?php if($s['show_summary']): ?>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3">مفعّل</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary-subtle text-secondary rounded-pill px-3">معطّل</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    <?php if($s['show_received_date']): ?><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">الاستلام</span><?php endif; ?>
                                    <?php if($s['show_sent_to_embassy_date']): ?><span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">السفارة</span><?php endif; ?>
                                    <?php if($s['show_embassy_exit_date']): ?><span class="badge bg-warning-subtle text-warning border border-warning-subtle rounded-pill">خروج سفارة</span><?php endif; ?>
                                    <?php if($s['show_transport_delivery_date']): ?><span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">النقل</span><?php endif; ?>
                                    <?php if($s['show_delivery_date']): ?><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">التسليم</span><?php endif; ?>
                                    <?php if($s['show_cancellation_date']): ?><span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">الإلغاء</span><?php endif; ?>
                                    <?php if($s['show_office_name']): ?><span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill">اسم المكتب</span><?php endif; ?>
                                    <?php if($s['show_visa_number']): ?><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">رقم التأشيرة</span><?php endif; ?>
                                    <?php if($s['show_visa_issue_date']): ?><span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">تاريخ التأشيرة</span><?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#editStatusModal<?php echo $s['id']; ?>">
                                    <i class="fas fa-edit me-1"></i> تعديل
                                </button>
                            </td>
                        </tr>

                        <!-- Modal تعديل الحالة -->
                        <div class="modal fade" id="editStatusModal<?php echo $s['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4">
                                    <form method="POST">
                                        <div class="modal-header border-0 bg-primary text-white py-3">
                                            <h5 class="modal-title fw-bold"><i class="fas fa-edit me-2"></i> تعديل الحالة: <?php echo $s['status_name']; ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="status_id" value="<?php echo $s['id']; ?>">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">اسم الحالة</label>
                                                    <input type="text" name="status_name" class="form-control rounded-3" value="<?php echo $s['status_name']; ?>" required>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label fw-bold">لون الحالة</label>
                                                    <input type="color" name="status_color" class="form-control form-control-color w-100 rounded-3" value="<?php echo $s['status_color']; ?>">
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <label class="form-label fw-bold">الملاحظات</label>
                                                    <textarea name="summary" class="form-control rounded-3" rows="2"><?php echo $s['summary']; ?></textarea>
                                                </div>
                                                <div class="col-md-12 mb-3">
                                                    <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="show_summary" id="show_sum_<?php echo $s['id']; ?>" <?php echo $s['show_summary'] ? 'checked' : ''; ?>>
                                                        <label class="form-check-label fw-bold text-primary" for="show_sum_<?php echo $s['id']; ?>">إظهار الملاحظات للمستخدم عند الاستعلام</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 mb-4">
                                                    <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                                        <input class="form-check-input ms-0 me-2" type="checkbox" name="show_office_name" id="show_office_<?php echo $s['id']; ?>" <?php echo $s['show_office_name'] ? 'checked' : ''; ?>>
                                                        <label class="form-check-label fw-bold text-info" for="show_office_<?php echo $s['id']; ?>">إظهار اسم المكتب</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-12">
                                                    <div class="p-3 rounded-4 border bg-light">
                                                        <label class="form-label fw-bold mb-3 text-primary"><i class="fas fa-eye me-2"></i> إعدادات ظهور حقول التواريخ:</label>
                                                        <div class="row">
                                                            <div class="col-md-4 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_received_date" id="rcv_<?php echo $s['id']; ?>" <?php echo $s['show_received_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="rcv_<?php echo $s['id']; ?>">تاريخ الاستلام</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_sent_to_embassy_date" id="emb_<?php echo $s['id']; ?>" <?php echo $s['show_sent_to_embassy_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="emb_<?php echo $s['id']; ?>">تاريخ السفارة</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_embassy_exit_date" id="exit_<?php echo $s['id']; ?>" <?php echo $s['show_embassy_exit_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="exit_<?php echo $s['id']; ?>">خروج السفارة</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_transport_delivery_date" id="trans_<?php echo $s['id']; ?>" <?php echo $s['show_transport_delivery_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="trans_<?php echo $s['id']; ?>">تاريخ النقل</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_delivery_date" id="del_<?php echo $s['id']; ?>" <?php echo $s['show_delivery_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="del_<?php echo $s['id']; ?>">تاريخ التسليم</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-4 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_cancellation_date" id="can_<?php echo $s['id']; ?>" <?php echo $s['show_cancellation_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="can_<?php echo $s['id']; ?>">تاريخ/سبب الإلغاء</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr class="my-3">
                                                        <label class="form-label fw-bold mb-3 text-success"><i class="fas fa-id-card me-2"></i> حقول التأشيرة:</label>
                                                        <div class="row">
                                                            <div class="col-md-6 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_visa_number" id="visa_num_<?php echo $s['id']; ?>" <?php echo $s['show_visa_number'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="visa_num_<?php echo $s['id']; ?>">رقم التأشيرة</label>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mb-3">
                                                                <div class="form-check form-switch">
                                                                    <input class="form-check-input" type="checkbox" name="show_visa_issue_date" id="visa_date_<?php echo $s['id']; ?>" <?php echo $s['show_visa_issue_date'] ? 'checked' : ''; ?>>
                                                                    <label class="form-check-label" for="visa_date_<?php echo $s['id']; ?>">تاريخ إصدار التأشيرة</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 p-4">
                                            <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                                            <button type="submit" name="update_status" class="btn btn-primary rounded-pill px-5 shadow-sm">حفظ التغييرات</button>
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

<!-- Modal إضافة حالة -->
<div class="modal fade" id="addStatusModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <form method="POST">
                <div class="modal-header border-0 bg-success text-white py-3">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle me-2"></i> إضافة حالة جديدة</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">اسم الحالة</label>
                            <input type="text" name="status_name" class="form-control rounded-3" placeholder="مثال: جاهز للتسليم" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">لون الحالة</label>
                            <input type="color" name="status_color" class="form-control form-control-color w-100 rounded-3" value="#6c757d">
                        </div>
                        <div class="col-md-12 mb-3">
                            <label class="form-label fw-bold">الملاحظات</label>
                            <textarea name="summary" class="form-control rounded-3" rows="2" placeholder="اكتب وصفاً مختصراً يظهر للمستخدم..."></textarea>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="show_summary" id="show_sum_add" checked>
                                <label class="form-check-label fw-bold text-success" for="show_sum_add">إظهار الملاحظات للمستخدم عند الاستعلام</label>
                            </div>
                        </div>
                        <div class="col-md-12 mb-4">
                            <div class="form-check form-switch p-3 bg-light rounded-3 border">
                                <input class="form-check-input ms-0 me-2" type="checkbox" name="show_office_name" id="show_office_add">
                                <label class="form-check-label fw-bold text-info" for="show_office_add">إظهار اسم المكتب</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="p-3 rounded-4 border bg-light">
                                <label class="form-label fw-bold mb-3 text-success"><i class="fas fa-eye me-2"></i> تحديد الحقول التي ستظهر لهذه الحالة:</label>
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_received_date" id="rcv_add">
                                            <label class="form-check-label" for="rcv_add">تاريخ الاستلام</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_sent_to_embassy_date" id="emb_add">
                                            <label class="form-check-label" for="emb_add">تاريخ السفارة</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_embassy_exit_date" id="exit_add">
                                            <label class="form-check-label" for="exit_add">خروج السفارة</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_transport_delivery_date" id="trans_add">
                                            <label class="form-check-label" for="trans_add">تاريخ النقل</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_delivery_date" id="del_add">
                                            <label class="form-check-label" for="del_add">تاريخ التسليم</label>
                                        </div>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_cancellation_date" id="can_add">
                                            <label class="form-check-label" for="can_add">تاريخ/سبب الإلغاء</label>
                                        </div>
                                    </div>
                                </div>
                                <hr class="my-3">
                                <label class="form-label fw-bold mb-3 text-success"><i class="fas fa-id-card me-2"></i> حقول التأشيرة:</label>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_visa_number" id="visa_num_add">
                                            <label class="form-check-label" for="visa_num_add">رقم التأشيرة</label>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" name="show_visa_issue_date" id="visa_date_add">
                                            <label class="form-check-label" for="visa_date_add">تاريخ إصدار التأشيرة</label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_status" class="btn btn-success rounded-pill px-5 shadow-sm">إضافة الحالة</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
