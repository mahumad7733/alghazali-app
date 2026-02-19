<?php
session_start();
require_once '../includes/db.php';

if(isset($_SESSION['admin_id'])) {
    header('Location: index.php');
    exit();
}

$settings = $pdo->query("SELECT * FROM settings LIMIT 1")->fetch();

$error = '';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();
    
    if($user && password_verify($password, $user['password'])) {
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['role'] = $user['role'] ?? 'admin';
        header('Location: index.php');
        exit();
    } else {
        $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول | <?php echo $settings['site_name']; ?></title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { 
            background: linear-gradient(135deg, #1a1d20 0%, #212529 100%);
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .login-container {
            width: 100%;
            max-width: 450px;
            padding: 20px;
        }
        .login-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            border: none;
        }
        .card-header-custom {
            padding: 40px 20px 20px;
            text-align: center;
            background: #fff;
        }
        .logo-wrapper {
            width: 100px;
            height: 100px;
            margin: 0 auto 20px;
            background: #f8f9fa;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .logo-wrapper img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }
        .login-title {
            color: #212529;
            font-weight: 800;
            font-size: 1.5rem;
            margin-bottom: 5px;
        }
        .login-subtitle {
            color: #6c757d;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }
        .form-control {
            border-radius: 12px;
            padding: 12px 20px;
            background: #f8f9fa;
            border: 1px solid #eee;
            transition: all 0.3s;
        }
        .form-control:focus {
            background: #fff;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.1);
            border-color: #0d6efd;
        }
        .btn-login {
            border-radius: 12px;
            padding: 12px;
            font-weight: bold;
            font-size: 1.1rem;
            background: #0d6efd;
            border: none;
            transition: all 0.3s;
            margin-top: 10px;
        }
        .btn-login:hover {
            background: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }
        .input-group-text {
            background: #f8f9fa;
            border: 1px solid #eee;
            border-radius: 12px;
            color: #6c757d;
        }
        .alert {
            border-radius: 12px;
            font-size: 0.9rem;
            border: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card animate__animated animate__fadeInUp">
            <div class="card-header-custom">
                <div class="logo-wrapper">
                    <?php if($settings['site_logo']): ?>
                        <img src="../assets/uploads/<?php echo $settings['site_logo']; ?>" alt="Logo">
                    <?php else: ?>
                        <i class="fas fa-plane-departure fa-3x text-primary"></i>
                    <?php endif; ?>
                </div>
                <h1 class="login-title"><?php echo $settings['site_name']; ?></h1>
                <p class="login-subtitle">مرحباً بك، يرجى تسجيل الدخول للمتابعة</p>
            </div>
            <div class="card-body p-4 pt-0">
                <?php if($error): ?>
                    <div class="alert alert-danger d-flex align-items-center" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <div><?php echo $error; ?></div>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">اسم المستخدم</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0 bg-light"><i class="fas fa-user"></i></span>
                            <input type="text" name="username" class="form-control border-start-0 bg-light" placeholder="أدخل اسم المستخدم" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-bold text-muted">كلمة المرور</label>
                        <div class="input-group">
                            <span class="input-group-text border-end-0 bg-light"><i class="fas fa-lock"></i></span>
                            <input type="password" name="password" class="form-control border-start-0 bg-light" placeholder="أدخل كلمة المرور" required>
                        </div>
                    </div>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-login">
                            <i class="fas fa-sign-in-alt me-2"></i> دخول لوحة التحكم
                        </button>
                    </div>
                </form>
            </div>
            <div class="card-footer bg-light border-0 text-center py-3">
                <a href="../index.php" class="text-decoration-none text-muted small">
                    <i class="fas fa-arrow-right me-1"></i> العودة للموقع الرئيسي
                </a>
            </div>
        </div>
    </div>
</body>
</html>
