<?php
require_once 'includes/header.php';

$passport_number = isset($_GET['passport']) ? $_GET['passport'] : '';
$passport_data = null;
$error_message = '';

if (!empty($passport_number)) {
    // جلب البيانات من قاعدة البيانات مع التحقق من حالة الدفعة
    $stmt = $pdo->prepare("
        SELECT p.*, 
               s.status_name, s.status_color, s.summary as status_summary, s.show_summary,
               s.show_received_date, s.show_sent_to_embassy_date, s.show_embassy_exit_date, 
               s.show_transport_delivery_date, s.show_delivery_date, s.show_cancellation_date,
               s.show_visa_number, s.show_visa_issue_date, s.show_office_name,
               b.is_closed
        FROM passports p 
        LEFT JOIN statuses s ON p.status_id = s.id 
        LEFT JOIN batches b ON p.batch_id = b.id
        WHERE p.passport_number = ?
    ");
    $stmt->execute([$passport_number]);
    $passport_data = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($passport_data) {
        // إخفاء الجواز إذا كانت الدفعة مغلقة
        if ($passport_data['is_closed'] == 1) {
            $error_message = 'عذراً، لم يتم العثور على بيانات لهذا الرقم أو أن الدفعة المرتبطة به قد تم إغلاقها وأرشفتها.';
            $passport_data = null;
        } else {
            // زيادة عداد الاستعلامات
            $updateStmt = $pdo->prepare("UPDATE passports SET query_count = query_count + 1 WHERE id = ?");
            $updateStmt->execute([$passport_data['id']]);
        }
    } else {
        $error_message = 'عذراً، لم يتم العثور على جواز سفر بهذا الرقم في النظام حالياً.';
    }
} else {
    header("Location: index.php");
    exit;
}
?>

<style>
.passport-info-table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 12px;
    overflow: hidden;
}

.passport-info-table thead {
    background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
}

.passport-info-table thead th {
    color: white;
    font-size: 1.8rem;
    font-weight: bold;
    padding: 25px;
    text-align: center;
    letter-spacing: 1px;
}

.passport-info-table tbody tr {
    border-bottom: 1px solid #e0e0e0;
}

.passport-info-table tbody tr:last-child {
    border-bottom: none;
}

.passport-info-table tbody td {
    padding: 20px 25px;
    font-size: 1.1rem;
}

.passport-info-table tbody td:first-child {
    text-align: right;
    font-weight: 600;
    color: #495057;
    width: 40%;
    background: #f8f9fa;
}

.passport-info-table tbody td:last-child {
    text-align: left;
    font-weight: bold;
    color: #212529;
    font-size: 1.2rem;
}

.status-row td:last-child {
    color: #28a745 !important;
    font-size: 1.15rem !important;
    line-height: 1.6;
}

.back-button {
    display: inline-block;
    margin-top: 30px;
    padding: 12px 40px;
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: bold;
    box-shadow: 0 4px 15px rgba(0, 123, 255, 0.3);
    transition: all 0.3s ease;
}

.back-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(0, 123, 255, 0.4);
    color: white;
}

@media (max-width: 768px) {
    .passport-info-table tbody td {
        padding: 15px 20px;
        font-size: 1rem;
    }
    
    .passport-info-table tbody td:last-child {
        font-size: 1.05rem;
    }
    
    .passport-info-table thead th {
        font-size: 1.4rem;
        padding: 20px;
    }
}
</style>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <?php if ($passport_data): ?>
                <div data-aos="fade-up">
                    <table class="passport-info-table">
                        <thead>
                            <tr>
                                <th colspan="2">نتيجة الاستعلام</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>رقم الجواز:</td>
                                <td><?php echo htmlspecialchars($passport_data['passport_number']); ?></td>
                            </tr>
                            <tr>
                                <td>الاسم:</td>
                                <td><?php echo htmlspecialchars($passport_data['full_name']); ?></td>
                            </tr>
                            <tr class="status-row">
                                <td>الحالة الحالية:</td>
                                <td>
                                    <span style="color: <?php echo $passport_data['status_color']; ?>;"><?php echo $passport_data['status_name']; ?></span>
                                    <?php if ($passport_data['show_summary'] && !empty($passport_data['status_summary'])): ?>
                                        <br><small style="font-size: 0.95rem; color: #6c757d;"><?php echo $passport_data['status_summary']; ?></small>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            
                            <?php if ($passport_data['show_office_name'] && !empty($passport_data['office_name'])): ?>
                            <tr>
                                <td>اسم المكتب:</td>
                                <td><?php echo htmlspecialchars($passport_data['office_name']); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_received_date'] && !empty($passport_data['received_date'])): ?>
                            <tr>
                                <td>تاريخ الاستلام:</td>
                                <td><?php echo date('Y-m-d', strtotime($passport_data['received_date'])); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_sent_to_embassy_date'] && !empty($passport_data['sent_to_embassy_date'])): ?>
                            <tr>
                                <td>تاريخ الإرسال للسفارة:</td>
                                <td><?php echo date('Y-m-d', strtotime($passport_data['sent_to_embassy_date'])); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_embassy_exit_date'] && !empty($passport_data['embassy_exit_date'])): ?>
                            <tr>
                                <td>تاريخ الخروج من السفارة:</td>
                                <td><?php echo date('Y-m-d', strtotime($passport_data['embassy_exit_date'])); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_transport_delivery_date'] && !empty($passport_data['transport_delivery_date'])): ?>
                            <tr>
                                <td>تاريخ التسليم للنقل:</td>
                                <td><?php echo date('Y-m-d', strtotime($passport_data['transport_delivery_date'])); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_delivery_date'] && !empty($passport_data['delivery_date'])): ?>
                            <tr>
                                <td>تاريخ التسليم النهائي:</td>
                                <td><?php echo date('Y-m-d', strtotime($passport_data['delivery_date'])); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_visa_number'] && !empty($passport_data['visa_number'])): ?>
                            <tr style="background: #e8f5e9;">
                                <td style="background: #c8e6c9 !important;">رقم التأشيرة:</td>
                                <td style="color: #2e7d32 !important;"><?php echo htmlspecialchars($passport_data['visa_number']); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_visa_issue_date'] && !empty($passport_data['visa_issue_date'])): ?>
                            <tr style="background: #e8f5e9;">
                                <td style="background: #c8e6c9 !important;">تاريخ إصدار التأشيرة:</td>
                                <td style="color: #2e7d32 !important;"><?php echo date('Y-m-d', strtotime($passport_data['visa_issue_date'])); ?></td>
                            </tr>
                            <?php endif; ?>
                            
                            <?php if ($passport_data['show_cancellation_date'] && !empty($passport_data['cancellation_date'])): ?>
                            <tr style="background: #ffebee;">
                                <td style="background: #ffcdd2 !important;">تاريخ الإلغاء:</td>
                                <td style="color: #c62828 !important;"><?php echo date('Y-m-d', strtotime($passport_data['cancellation_date'])); ?></td>
                            </tr>
                            <?php if (!empty($passport_data['cancellation_reason'])): ?>
                            <tr style="background: #ffebee;">
                                <td style="background: #ffcdd2 !important;">سبب الإلغاء:</td>
                                <td style="color: #c62828 !important;"><?php echo htmlspecialchars($passport_data['cancellation_reason']); ?></td>
                            </tr>
                            <?php endif; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    
                    <div class="text-center">
                        <a href="index.php" class="back-button">
                            <i class="fas fa-search me-2"></i> استعلام عن جواز آخر
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <div class="text-center py-5" data-aos="fade-up">
                    <div class="card border-0 shadow-lg rounded-4 p-5">
                        <div class="mb-4 text-danger">
                            <i class="fas fa-exclamation-triangle fa-5x"></i>
                        </div>
                        <h3 class="fw-bold text-dark mb-3"><?php echo $error_message; ?></h3>
                        <p class="text-muted mb-4">يرجى التأكد من صحة رقم الجواز المدخل. إذا كنت تعتقد أن هناك خطأ، يرجى التواصل مع إدارة وكالة الغزالي.</p>
                        <a href="index.php" class="btn btn-primary rounded-pill px-5 py-3 shadow-sm">
                            <i class="fas fa-undo me-2"></i> العودة لصفحة الاستعلام
                        </a>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
