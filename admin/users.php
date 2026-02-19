<?php
require_once 'header.php';

// التحقق من الصلاحية
$user_role = $_SESSION['role'] ?? 'editor';
if($user_role === 'editor' && !$settings['allow_editor_users']) {
    echo "<script>alert('ليس لديك صلاحية للوصول لهذه الصفحة'); location.href='index.php';</script>";
    exit();
}

// إضافة مستخدم جديد
if(isset($_POST['add_user'])) {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    try {
        $stmt = $pdo->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
        $stmt->execute([$username, $password, $role]);
        echo "<script>location.href='users.php?success=1';</script>";
    } catch (PDOException $e) {
        $error = "اسم المستخدم موجود مسبقاً!";
    }
}

// تحديث مستخدم
if(isset($_POST['update_user'])) {
    $user_id = $_POST['user_id'];
    $username = $_POST['username'];
    $role = $_POST['role'];

    if(!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("UPDATE users SET username = ?, password = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $password, $role, $user_id]);
    } else {
        $stmt = $pdo->prepare("UPDATE users SET username = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $role, $user_id]);
    }
    echo "<script>location.href='users.php?success=2';</script>";
}

// حذف مستخدم
if(isset($_GET['delete'])) {
    $user_id = $_GET['delete'];
    // منع حذف المستخدم الحالي
    if($user_id != $_SESSION['admin_id']) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        echo "<script>location.href='users.php?success=3';</script>";
    } else {
        $error = "لا يمكنك حذف حسابك الحالي!";
    }
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3>إدارة المستخدمين</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
            <i class="fas fa-user-plus me-1"></i> إضافة مستخدم جديد
        </button>
    </div>

    <?php if(isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php 
            if($_GET['success'] == 1) echo "تمت إضافة المستخدم بنجاح.";
            if($_GET['success'] == 2) echo "تم تحديث بيانات المستخدم بنجاح.";
            if($_GET['success'] == 3) echo "تم حذف المستخدم بنجاح.";
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo $error; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th class="px-4 py-3">اسم المستخدم</th>
                            <th>الصلاحية</th>
                            <th>تاريخ الإنشاء</th>
                            <th class="text-center">الإجراءات</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td class="px-4 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="avatar-sm me-3 bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <span class="fw-bold"><?php echo $user['username']; ?></span>
                                </div>
                            </td>
                            <td>
                                <?php if($user['role'] == 'developer'): ?>
                                    <span class="badge bg-success"><i class="fas fa-code me-1"></i> مبرمج</span>
                                <?php elseif($user['role'] == 'admin'): ?>
                                    <span class="badge bg-primary"><i class="fas fa-user-shield me-1"></i> مدير نظام</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary"><i class="fas fa-edit me-1"></i> محرر</span>
                                <?php endif; ?>
                            </td>
                            <td><span class="text-muted small"><?php echo date('Y-m-d', strtotime($user['created_at'])); ?></span></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary me-1" data-bs-toggle="modal" data-bs-target="#editUserModal<?php echo $user['id']; ?>">
                                    <i class="fas fa-edit"></i> تعديل
                                </button>
                                <?php if($user['id'] != $_SESSION['admin_id']): ?>
                                <a href="users.php?delete=<?php echo $user['id']; ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                    <i class="fas fa-trash"></i> حذف
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <!-- Modal تعديل المستخدم -->
                        <div class="modal fade" id="editUserModal<?php echo $user['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content border-0 shadow">
                                    <form method="POST">
                                        <div class="modal-header bg-primary text-white">
                                            <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i> تعديل المستخدم: <?php echo $user['username']; ?></h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body p-4">
                                            <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">اسم المستخدم</label>
                                                <input type="text" name="username" class="form-control" value="<?php echo $user['username']; ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">كلمة المرور الجديدة</label>
                                                <input type="password" name="password" class="form-control" placeholder="اتركها فارغة للإبقاء على الحالية">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">الصلاحية</label>
                                                <select name="role" class="form-select">
                                                    <option value="admin" <?php echo $user['role'] == 'admin' ? 'selected' : ''; ?>>مدير نظام</option>
                                                    <option value="editor" <?php echo $user['role'] == 'editor' ? 'selected' : ''; ?>>محرر</option>
                                                    <option value="developer" <?php echo $user['role'] == 'developer' ? 'selected' : ''; ?>>مبرمج</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer bg-light">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                            <button type="submit" name="update_user" class="btn btn-primary px-4">حفظ التغييرات</button>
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

<!-- Modal إضافة مستخدم -->
<div class="modal fade" id="addUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form method="POST">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i> إضافة مستخدم جديد</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">اسم المستخدم</label>
                        <input type="text" name="username" class="form-control" placeholder="أدخل اسم المستخدم" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">كلمة المرور</label>
                        <input type="password" name="password" class="form-control" placeholder="أدخل كلمة المرور" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">الصلاحية</label>
                        <select name="role" class="form-select">
                            <option value="admin">مدير نظام</option>
                            <option value="editor">محرر</option>
                            <option value="developer">مبرمج</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" name="add_user" class="btn btn-primary px-4">إضافة المستخدم</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
