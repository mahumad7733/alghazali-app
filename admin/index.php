<?php
require_once 'header.php';

// جلب الإحصائيات
$total_visits = $pdo->query("SELECT COUNT(*) FROM statistics WHERE type='visit'")->fetchColumn();
$total_queries = $pdo->query("SELECT COUNT(*) FROM statistics WHERE type='query'")->fetchColumn();
$total_passports = $pdo->query("SELECT COUNT(*) FROM passports")->fetchColumn();
$total_messages = $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn();

// إحصائيات اليوم
$today = date('Y-m-d');
$today_passports = $pdo->query("SELECT COUNT(*) FROM passports WHERE DATE(created_at) = '$today'")->fetchColumn();
$today_queries = $pdo->query("SELECT COUNT(*) FROM statistics WHERE type='query' AND DATE(created_at) = '$today'")->fetchColumn();

// إحصائيات الحالات
$status_stats = $pdo->query("
    SELECT s.status_name, s.status_color as color, COUNT(p.id) as count 
    FROM statuses s 
    LEFT JOIN passports p ON s.id = p.status_id 
    GROUP BY s.id
")->fetchAll();
?>

<style>
    .welcome-banner {
        background: linear-gradient(135deg, #2d5a27, #1a3a17);
        color: white;
        padding: 40px;
        border-radius: 15px;
        margin-bottom: 30px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        position: relative;
        overflow: hidden;
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 300px;
        height: 300px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .stat-card-new {
        background: white;
        border-radius: 20px;
        padding: 25px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: 0.3s;
        border: 1px solid #f0f0f0;
        height: 100%;
        position: relative;
        overflow: hidden;
    }
    .stat-card-new:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 15px;
    }
    .stat-label { color: #888; font-weight: 600; font-size: 0.9rem; }
    .stat-value { font-size: 1.8rem; font-weight: 800; color: #333; margin-bottom: 5px; }
    .stat-trend { font-size: 0.8rem; font-weight: 600; }
    .trend-up { color: #28a745; }
    
    .card-custom {
        border-radius: 20px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    }
    .card-header-custom {
        background: white;
        border-bottom: 1px solid #f0f0f0;
        padding: 20px;
        border-radius: 20px 20px 0 0 !important;
        font-weight: 800;
    }
    .status-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 12px 0;
        border-bottom: 1px solid #f8f9fa;
    }
    .status-item:last-child { border-bottom: none; }
</style>

<div class="container-fluid">
    <!-- Welcome Banner -->
    <div class="welcome-banner d-flex justify-content-between align-items-center">
        <div>
            <h2 class="fw-bold mb-1">مرحباً بك، مدير النظام!</h2>
            <p class="mb-0 opacity-90">إليك نظرة سريعة على أداء وكالتك اليوم.</p>
        </div>
        <div class="d-none d-md-block">
            <i class="fas fa-chart-line fa-4x opacity-25"></i>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4">
        <div class="col-md-3">
            <div class="stat-card-new">
                <div class="stat-icon bg-light-primary text-primary" style="background: #e7f1ff;">
                    <i class="fas fa-passport"></i>
                </div>
                <div class="stat-label">إجمالي الجوازات</div>
                <div class="stat-value"><?php echo number_format($total_passports); ?></div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-plus me-1"></i> <?php echo $today_passports; ?> اليوم
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-new">
                <div class="stat-icon bg-light-success text-success" style="background: #e8f5e9;">
                    <i class="fas fa-search"></i>
                </div>
                <div class="stat-label">استعلامات الزبائن</div>
                <div class="stat-value"><?php echo number_format($total_queries); ?></div>
                <div class="stat-trend trend-up">
                    <i class="fas fa-bolt me-1"></i> <?php echo $today_queries; ?> اليوم
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-new">
                <div class="stat-icon bg-light-warning text-warning" style="background: #fff3e0;">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-label">رسائل جديدة</div>
                <div class="stat-value"><?php echo $total_messages; ?></div>
                <div class="stat-trend text-muted">بانتظار الرد</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-new">
                <div class="stat-icon bg-light-info text-info" style="background: #e0f7fa;">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-label">إجمالي الزيارات</div>
                <div class="stat-value"><?php echo number_format($total_visits); ?></div>
                <div class="stat-trend text-muted">منذ انطلاق الموقع</div>
            </div>
        </div>
    </div>

    <div class="row mt-4 g-4">
        <!-- Status Distribution -->
        <div class="col-md-6">
            <div class="card card-custom h-100">
                <div class="card-header-custom">
                    <i class="fas fa-pie-chart me-2 text-primary"></i> توزيع الحالات
                </div>
                <div class="card-body">
                    <?php foreach($status_stats as $stat): 
                        $percent = $total_passports > 0 ? ($stat['count'] / $total_passports) * 100 : 0;
                    ?>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="fw-bold"><?php echo $stat['status_name']; ?></span>
                            <span class="text-muted small"><?php echo $stat['count']; ?> جواز</span>
                        </div>
                        <div class="progress" style="height: 8px; border-radius: 10px;">
                            <div class="progress-bar" role="progressbar" 
                                 style="width: <?php echo $percent; ?>%; background-color: <?php echo $stat['color']; ?>; border-radius: 10px;"></div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Quick Actions & Latest Messages -->
        <div class="col-md-6">
            <div class="card card-custom h-100">
                <div class="card-header-custom">
                    <i class="fas fa-bolt me-2 text-warning"></i> إجراءات سريعة
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <a href="passports.php?action=add" class="btn btn-outline-primary w-100 py-3 rounded-4">
                                <i class="fas fa-plus-circle d-block mb-2 fa-lg"></i> إضافة جواز
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="news.php" class="btn btn-outline-success w-100 py-3 rounded-4">
                                <i class="fas fa-newspaper d-block mb-2 fa-lg"></i> نشر خبر
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="settings.php" class="btn btn-outline-info w-100 py-3 rounded-4">
                                <i class="fas fa-cog d-block mb-2 fa-lg"></i> الإعدادات
                            </a>
                        </div>
                        <div class="col-6">
                            <a href="users.php" class="btn btn-outline-secondary w-100 py-3 rounded-4">
                                <i class="fas fa-users d-block mb-2 fa-lg"></i> المستخدمين
                            </a>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <h6 class="fw-bold mb-3">آخر الرسائل</h6>
                    <?php
                    $latest_msgs = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 3")->fetchAll();
                    if(empty($latest_msgs)): ?>
                        <p class="text-muted small text-center">لا توجد رسائل حالياً.</p>
                    <?php else:
                        foreach($latest_msgs as $msg):
                    ?>
                    <div class="d-flex align-items-center mb-3 p-2 rounded-3 bg-light">
                        <div class="flex-shrink-0">
                            <div class="rounded-circle bg-white p-2 text-primary shadow-sm"><i class="fas fa-user"></i></div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <div class="fw-bold small"><?php echo $msg['name']; ?></div>
                            <div class="text-muted" style="font-size: 0.75rem;"><?php echo substr($msg['message'], 0, 40); ?>...</div>
                        </div>
                        <a href="messages.php?view=<?php echo $msg['id']; ?>" class="btn btn-sm btn-link text-primary"><i class="fas fa-chevron-left"></i></a>
                    </div>
                    <?php endforeach; endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
