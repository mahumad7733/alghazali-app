<?php
// ملف اختبار معالج AJAX
session_start();
require_once '../includes/db.php';

// محاكاة جلسة المستخدم
$_SESSION['admin_id'] = 1;

// محاكاة طلب AJAX
$_POST['ajax_update_profile'] = 1;
$_POST['full_name'] = 'محمد';
$_POST['username'] = 'admin';
$_POST['current_image'] = '';
$_POST['cropped_image'] = '';

// تشغيل معالج AJAX
header('Content-Type: application/json; charset=utf-8');
ob_clean();

$user_id = $_SESSION['admin_id'];
$upload_dir = '../assets/uploads/profiles/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$full_name = $_POST['full_name'] ?? '';
$username = $_POST['username'] ?? '';
$profile_image = $_POST['current_image'] ?? '';

try {
    $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, profile_image = ? WHERE id = ?");
    $stmt->execute([$full_name, $username, $profile_image, $user_id]);
    
    $_SESSION['username'] = $username;
    echo json_encode(['status' => 'success', 'message' => 'تم تحديث الملف الشخصي بنجاح'], JSON_UNESCAPED_UNICODE);
} catch (Exception $e) {
    error_log('Profile update error: ' . $e->getMessage());
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
?>
