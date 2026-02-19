<?php
require_once 'header.php';

// اختبار معالجة AJAX للرفع
if(isset($_POST['ajax_update_profile'])) {
    header('Content-Type: application/json');
    
    error_log("=== اختبار رفع الصورة ===");
    error_log("POST data: " . json_encode($_POST));
    error_log("FILES data: " . json_encode($_FILES));
    
    $full_name = $_POST['full_name'] ?? '';
    $username = $_POST['username'] ?? '';
    $profile_image = $_POST['current_image'] ?? '';
    $cropped_image = $_POST['cropped_image'] ?? '';
    
    error_log("Full name: $full_name");
    error_log("Username: $username");
    error_log("Current image: $profile_image");
    error_log("Cropped image length: " . strlen($cropped_image));
    
    try {
        if(!empty($cropped_image)) {
            error_log("معالجة الصورة المقصوصة...");
            
            if (preg_match('/^data:image\/(\w+);base64,/', $cropped_image, $type)) {
                error_log("نوع الصورة: " . $type[1]);
                
                $data = substr($cropped_image, strpos($cropped_image, ',') + 1);
                $type = strtolower($type[1]);
                
                if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                    throw new Exception('نوع الملف غير مدعوم');
                }
                
                $data = base64_decode($data);
                if ($data === false) {
                    throw new Exception('فشل في فك تشفير الصورة');
                }
                
                error_log("حجم البيانات المفكوكة: " . strlen($data));
                
                $new_name = 'profile_' . $user_id . '_' . time() . '.' . $type;
                $upload_dir = '../assets/uploads/profiles/';
                
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                    error_log("تم إنشاء مجلد التحميل");
                }
                
                $target_path = $upload_dir . $new_name;
                file_put_contents($target_path, $data);
                error_log("تم حفظ الصورة في: $target_path");
                
                $profile_image = $new_name;
            } else {
                throw new Exception('صيغة الصورة غير صحيحة');
            }
        }
        
        // تحديث قاعدة البيانات
        $stmt = $pdo->prepare("UPDATE users SET full_name = ?, username = ?, profile_image = ? WHERE id = ?");
        $result = $stmt->execute([$full_name, $username, $profile_image, $user_id]);
        
        if ($result) {
            error_log("تم تحديث قاعدة البيانات بنجاح");
            echo json_encode(['status' => 'success', 'message' => 'تم تحديث الملف الشخصي بنجاح']);
        } else {
            error_log("فشل تحديث قاعدة البيانات");
            echo json_encode(['status' => 'error', 'message' => 'فشل تحديث قاعدة البيانات']);
        }
    } catch (Exception $e) {
        error_log("خطأ: " . $e->getMessage());
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    exit;
}

?>
<div class="container mt-5">
    <h3>اختبار رفع وقص الصورة</h3>
    <p>هذه صفحة اختبار لفحص عملية رفع وقص الصورة الشخصية</p>
    <p>افتح console في المتصفح (F12) لرؤية السجلات</p>
    <a href="profile.php" class="btn btn-primary">العودة إلى الملف الشخصي</a>
</div>

<?php require_once 'footer.php'; ?>
