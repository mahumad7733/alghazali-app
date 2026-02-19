<?php
header('Content-Type: application/json');
require_once '../includes/db.php';
require_once '../includes/functions.php';

if(isset($_GET['number'])) {
    $passport_number = $_GET['number'];
    
    // تسجيل الاستعلام في الإحصائيات العامة
    logQuery($pdo);
    
    $stmt = $pdo->prepare("
        SELECT p.*, 
               s.status_name, s.status_color, s.summary as status_summary, s.show_summary,
               s.show_received_date, s.show_sent_to_embassy_date, s.show_embassy_exit_date, 
               s.show_transport_delivery_date, s.show_delivery_date, s.show_cancellation_date,
               b.is_closed
        FROM passports p 
        LEFT JOIN statuses s ON p.status_id = s.id 
        LEFT JOIN batches b ON p.batch_id = b.id
        WHERE p.passport_number = ?
    ");
    $stmt->execute([$passport_number]);
    $passport = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if($passport) {
        // التحقق إذا كانت الدفعة مغلقة
        if($passport['is_closed'] == 1) {
            echo json_encode(['success' => false, 'message' => 'لم يتم العثور على بيانات لهذا الرقم أو أن الدفعة مغلقة']);
            exit;
        }

        // زيادة عداد الاستعلامات الخاص بهذا الجواز تحديداً
        $updateStmt = $pdo->prepare("UPDATE passports SET query_count = query_count + 1 WHERE id = ?");
        $updateStmt->execute([$passport['id']]);
        
        echo json_encode(['success' => true, 'data' => $passport]);
    } else {
        echo json_encode(['success' => false, 'message' => 'لم يتم العثور على بيانات لهذا الرقم']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'رقم الجواز مطلوب']);
}
?>
