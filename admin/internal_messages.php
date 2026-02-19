<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$current_user_id = $_SESSION['admin_id'];
$current_username = $_SESSION['username'] ?? 'مستخدم';
$upload_dir = '../assets/uploads/chat/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// جلب دور المستخدم الحالي
$user_role = $_SESSION['role'] ?? 'editor';
$is_admin = ($user_role === 'admin' || $user_role === 'developer');

// تحديث حالة الاتصال والوقت الأخير للمستخدم الحالي
$pdo->prepare("UPDATE users SET is_online = 1, last_seen = NOW() WHERE id = ?")->execute([$current_user_id]);

// معالجة طلبات AJAX قبل تحميل الهيدر
if(isset($_GET['action'])) {
    $action = $_GET['action'];
    header('Content-Type: application/json; charset=utf-8');
    ob_clean();
    
    // إرسال رسالة فردية
    if($action == 'send') {
        $receiver_id = (int)$_POST['receiver_id'];
        $message = $_POST['message'] ?? '';
        $image_path = null;
        
        if($receiver_id == $current_user_id) {
            echo json_encode(['status' => 'error', 'message' => 'لا يمكنك إرسال رسالة لنفسك']);
            exit();
        }
        
        if(!empty($_FILES['chat_image']['name'])) {
            $ext = pathinfo($_FILES['chat_image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            if(move_uploaded_file($_FILES['chat_image']['tmp_name'], $upload_dir . $image_name)) {
                $image_path = 'assets/uploads/chat/' . $image_name;
            }
        }
        
        if($receiver_id > 0 && (!empty($message) || $image_path)) {
            $stmt = $pdo->prepare("INSERT INTO internal_messages (sender_id, receiver_id, message, image_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$current_user_id, $receiver_id, $message, $image_path]);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'بيانات ناقصة']);
        }
        exit();
    }

    // إرسال رسالة جماعية
    if($action == 'send_group') {
        $group_id = (int)$_POST['group_id'];
        $message = $_POST['message'] ?? '';
        $image_path = null;
        
        $member_check = $pdo->prepare("SELECT id FROM group_members WHERE group_id = ? AND user_id = ?");
        $member_check->execute([$group_id, $current_user_id]);
        if(!$member_check->fetch()) {
            echo json_encode(['status' => 'error', 'message' => 'أنت لست عضواً في هذه المجموعة']);
            exit();
        }
        
        if(!empty($_FILES['chat_image']['name'])) {
            $ext = pathinfo($_FILES['chat_image']['name'], PATHINFO_EXTENSION);
            $image_name = time() . '_' . uniqid() . '.' . $ext;
            if(move_uploaded_file($_FILES['chat_image']['tmp_name'], $upload_dir . $image_name)) {
                $image_path = 'assets/uploads/chat/' . $image_name;
            }
        }
        
        if(!empty($message) || $image_path) {
            $stmt = $pdo->prepare("INSERT INTO group_messages (group_id, sender_id, message, image_path) VALUES (?, ?, ?, ?)");
            $stmt->execute([$group_id, $current_user_id, $message, $image_path]);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'بيانات ناقصة']);
        }
        exit();
    }

    // جلب تفاصيل المستخدم
    if($action == 'get_user_info') {
        $user_id = (int)$_GET['user_id'];
        $stmt = $pdo->prepare("SELECT id, full_name, username, profile_image, is_online, last_seen, notification_enabled FROM users WHERE id = ?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch();
        
        if($user) {
            // حساب الوقت منذ آخر ظهور
            $last_seen_time = new DateTime($user['last_seen']);
            $now = new DateTime();
            $interval = $now->diff($last_seen_time);
            
            if($interval->days > 0) {
                $time_ago = $interval->days . ' يوم';
            } elseif($interval->h > 0) {
                $time_ago = $interval->h . ' ساعة';
            } elseif($interval->i > 0) {
                $time_ago = $interval->i . ' دقيقة';
            } else {
                $time_ago = 'الآن';
            }
            
            $display_name = !empty($user['full_name']) ? $user['full_name'] : $user['username'];
            
            echo json_encode([
                'status' => 'success',
                'user' => [
                    'id' => $user['id'],
                    'full_name' => $display_name,
                    'username' => $user['username'],
                    'profile_image' => $user['profile_image'],
                    'is_online' => $user['is_online'],
                    'last_seen' => $user['last_seen'],
                    'time_ago' => $time_ago,
                    'notification_enabled' => $user['notification_enabled']
                ]
            ], JSON_UNESCAPED_UNICODE);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'المستخدم غير موجود']);
        }
        exit();
    }

    // تحديث إعدادات التنبيهات الشخصية
    if($action == 'toggle_user_notification') {
        $user_id = (int)$_POST['user_id'];
        $enabled = (int)$_POST['enabled'];
        
        $stmt = $pdo->prepare("UPDATE users SET notification_enabled = ? WHERE id = ?");
        $stmt->execute([$enabled, $current_user_id]);
        
        echo json_encode(['status' => 'success', 'message' => 'تم تحديث الإعدادات']);
        exit();
    }

    // حذف رسالة فردية
    if($action == 'delete_message') {
        $message_id = (int)$_POST['message_id'];
        $delete_for_both = (int)$_POST['delete_for_both'] ?? 0;
        
        $msg_stmt = $pdo->prepare("SELECT sender_id, receiver_id FROM internal_messages WHERE id = ?");
        $msg_stmt->execute([$message_id]);
        $msg = $msg_stmt->fetch();
        
        if(!$msg || ($msg['sender_id'] != $current_user_id && $msg['receiver_id'] != $current_user_id)) {
            echo json_encode(['status' => 'error', 'message' => 'لا يمكنك حذف هذه الرسالة']);
            exit();
        }
        
        if($delete_for_both) {
            // حذف الرسالة بالكامل
            $pdo->prepare("DELETE FROM internal_messages WHERE id = ?")->execute([$message_id]);
        } else {
            // حذف الرسالة للمستخدم الحالي فقط
            if($msg['sender_id'] == $current_user_id) {
                $pdo->prepare("UPDATE internal_messages SET is_deleted_by_sender = 1 WHERE id = ?")->execute([$message_id]);
            } else {
                $pdo->prepare("UPDATE internal_messages SET is_deleted_by_receiver = 1 WHERE id = ?")->execute([$message_id]);
            }
        }
        
        echo json_encode(['status' => 'success', 'message' => 'تم حذف الرسالة']);
        exit();
    }

    // تعديل رسالة فردية
    if($action == 'edit_message') {
        $message_id = (int)$_POST['message_id'];
        $new_message = $_POST['message'] ?? '';
        
        $msg_stmt = $pdo->prepare("SELECT sender_id FROM internal_messages WHERE id = ?");
        $msg_stmt->execute([$message_id]);
        $msg = $msg_stmt->fetch();
        
        if(!$msg || $msg['sender_id'] != $current_user_id) {
            echo json_encode(['status' => 'error', 'message' => 'لا يمكنك تعديل هذه الرسالة']);
            exit();
        }
        
        $pdo->prepare("UPDATE internal_messages SET message = ?, is_edited = 1, edited_at = NOW() WHERE id = ?")->execute([$new_message, $message_id]);
        
        echo json_encode(['status' => 'success', 'message' => 'تم تعديل الرسالة']);
        exit();
    }

    // حذف رسالة جماعية
    if($action == 'delete_group_message') {
        $message_id = (int)$_POST['message_id'];
        
        $msg_stmt = $pdo->prepare("SELECT sender_id FROM group_messages WHERE id = ?");
        $msg_stmt->execute([$message_id]);
        $msg = $msg_stmt->fetch();
        
        if(!$msg || $msg['sender_id'] != $current_user_id) {
            echo json_encode(['status' => 'error', 'message' => 'لا يمكنك حذف هذه الرسالة']);
            exit();
        }
        
        $pdo->prepare("DELETE FROM group_messages WHERE id = ?")->execute([$message_id]);
        
        echo json_encode(['status' => 'success', 'message' => 'تم حذف الرسالة']);
        exit();
    }

    // تعديل رسالة جماعية
    if($action == 'edit_group_message') {
        $message_id = (int)$_POST['message_id'];
        $new_message = $_POST['message'] ?? '';
        
        $msg_stmt = $pdo->prepare("SELECT sender_id FROM group_messages WHERE id = ?");
        $msg_stmt->execute([$message_id]);
        $msg = $msg_stmt->fetch();
        
        if(!$msg || $msg['sender_id'] != $current_user_id) {
            echo json_encode(['status' => 'error', 'message' => 'لا يمكنك تعديل هذه الرسالة']);
            exit();
        }
        
        $pdo->prepare("UPDATE group_messages SET message = ?, is_edited = 1, edited_at = NOW() WHERE id = ?")->execute([$new_message, $message_id]);
        
        echo json_encode(['status' => 'success', 'message' => 'تم تعديل الرسالة']);
        exit();
    }

    // جلب الرسائل
    if($action == 'fetch') {
        $user_id = (int)$_GET['user'];
        $stmt = $pdo->prepare("
            SELECT im.*, u.username as sender_name, u.full_name, u.profile_image
            FROM internal_messages im
            JOIN users u ON im.sender_id = u.id
            WHERE (im.sender_id = ? AND im.receiver_id = ?) OR (im.sender_id = ? AND im.receiver_id = ?)
            ORDER BY im.created_at ASC
        ");
        $stmt->execute([$current_user_id, $user_id, $user_id, $current_user_id]);
        $messages = $stmt->fetchAll();
        
        $formatted_messages = [];
        foreach($messages as $msg) {
            $formatted_messages[] = [
                'id' => $msg['id'],
                'sender_id' => $msg['sender_id'],
                'sender_name' => $msg['full_name'] ?? $msg['username'],
                'message' => $msg['message'],
                'image_path' => $msg['image_path'],
                'created_at' => $msg['created_at'],
                'is_own' => $msg['sender_id'] == $current_user_id
            ];
        }
        
        echo json_encode(['status' => 'success', 'messages' => $formatted_messages], JSON_UNESCAPED_UNICODE);
        exit();
    }

    // جلب رسائل المجموعة
    if($action == 'fetch_group') {
        $group_id = (int)$_GET['group'];
        $stmt = $pdo->prepare("
            SELECT gm.*, u.username as sender_name, u.full_name, u.profile_image
            FROM group_messages gm
            JOIN users u ON gm.sender_id = u.id
            WHERE gm.group_id = ?
            ORDER BY gm.created_at ASC
        ");
        $stmt->execute([$group_id]);
        $messages = $stmt->fetchAll();
        
        $formatted_messages = [];
        foreach($messages as $msg) {
            $formatted_messages[] = [
                'id' => $msg['id'],
                'sender_id' => $msg['sender_id'],
                'sender_name' => $msg['full_name'] ?? $msg['username'],
                'message' => $msg['message'],
                'image_path' => $msg['image_path'],
                'created_at' => $msg['created_at'],
                'is_own' => $msg['sender_id'] == $current_user_id
            ];
        }
        
        echo json_encode(['status' => 'success', 'messages' => $formatted_messages], JSON_UNESCAPED_UNICODE);
        exit();
    }
}

require_once 'header.php';

// جلب قائمة المستخدمين (بدون المستخدم الحالي)
$users_stmt = $pdo->prepare("
    SELECT id, full_name, username, profile_image, is_online, last_seen, notification_enabled
    FROM users
    WHERE id != ?
    ORDER BY is_online DESC, last_seen DESC
");
$users_stmt->execute([$current_user_id]);
$users = $users_stmt->fetchAll();

// جلب قائمة المجموعات (للمدير والمطور فقط)
$groups = [];
if($is_admin) {
    $groups_stmt = $pdo->prepare("SELECT id, name, description FROM message_groups ORDER BY created_at DESC");
    $groups_stmt->execute();
    $groups = $groups_stmt->fetchAll();
}
?>

<div class="container-fluid">
    <div class="row h-100">
        <!-- الشريط الجانبي -->
        <div class="col-md-3 bg-light border-end" id="sidebarContainer" style="max-height: 90vh; overflow-y: auto;">
            <div class="p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-comments me-2"></i> المراسلات</h5>
                
                <!-- التبويبات -->
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item">
                        <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users-list" role="tab">أفراد</button>
                    </li>
                    <?php if($is_admin): ?>
                    <li class="nav-item">
                        <button class="nav-link" id="groups-tab" data-bs-toggle="tab" data-bs-target="#groups-list" role="tab">مجموعات</button>
                    </li>
                    <?php endif; ?>
                </ul>

                <!-- قائمة المستخدمين -->
                <div class="tab-content">
                    <div class="tab-pane fade show active" id="users-list" role="tabpanel">
                        <?php foreach($users as $user): ?>
                            <div class="card mb-2 border-0 shadow-sm user-item" style="cursor: pointer;" onclick="selectUser(<?php echo $user['id']; ?>, '<?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?>')">
                                <div class="card-body p-2 d-flex align-items-center">
                                    <div class="position-relative me-2" onclick="event.stopPropagation(); showUserSettings(<?php echo $user['id']; ?>)" style="font-size: 24px;">
                                        <i class="fas fa-user-circle" style="color: #007bff; cursor: pointer;"></i>
                                        <span class="position-absolute bottom-0 end-0 bg-<?php echo $user['is_online'] ? 'success' : 'secondary'; ?> rounded-circle" style="width: 12px; height: 12px; border: 2px solid white;"></span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-bold"><?php echo htmlspecialchars($user['full_name'] ?? $user['username']); ?></h6>
                                        <small class="text-muted">@<?php echo htmlspecialchars($user['username']); ?></small>
                                        <br>
                                        <small class="text-muted">
                                            <?php 
                                            if($user['is_online']) {
                                                echo '<span class="badge bg-success">متصل الآن</span>';
                                            } else {
                                                $last_seen = new DateTime($user['last_seen']);
                                                $now = new DateTime();
                                                $interval = $now->diff($last_seen);
                                                
                                                if($interval->days > 0) {
                                                    echo 'آخر ظهور: ' . $interval->days . ' يوم';
                                                } elseif($interval->h > 0) {
                                                    echo 'آخر ظهور: ' . $interval->h . ' ساعة';
                                                } elseif($interval->i > 0) {
                                                    echo 'آخر ظهور: ' . $interval->i . ' دقيقة';
                                                } else {
                                                    echo 'آخر ظهور: الآن';
                                                }
                                            }
                                            ?>
                                        </small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- قائمة المجموعات -->
                    <?php if($is_admin): ?>
                    <div class="tab-pane fade" id="groups-list" role="tabpanel">
                        <button class="btn btn-primary btn-sm w-100 mb-3"><i class="fas fa-plus me-1"></i> مجموعة جديدة</button>
                        <?php foreach($groups as $group): ?>
                            <div class="card mb-2 border-0 shadow-sm" style="cursor: pointer;" onclick="selectGroup(<?php echo $group['id']; ?>, '<?php echo htmlspecialchars($group['name']); ?>')">
                                <div class="card-body p-2">
                                    <h6 class="mb-0 fw-bold"><i class="fas fa-users me-1"></i> <?php echo htmlspecialchars($group['name']); ?></h6>
                                    <small class="text-muted"><?php echo htmlspecialchars($group['description']); ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- منطقة المحادثة -->
        <div class="col-md-9" id="chatContainer" style="max-height: 90vh; display: flex; flex-direction: column;">
            <div class="bg-white border-bottom p-3 d-flex justify-content-between align-items-center">
                <div>
                    <button class="btn btn-sm btn-outline-secondary me-2" id="backBtn" style="display: none;" onclick="goBack()">
                        <i class="fas fa-arrow-right"></i> رجوع
                    </button>
                    <h5 class="mb-0 fw-bold d-inline" id="chatTitle">اختر محادثة</h5>
                </div>
            </div>

            <div class="flex-grow-1 overflow-auto p-3" id="messagesContainer" style="background-color: #f8f9fa;">
                <div class="text-center text-muted">
                    <i class="fas fa-comments fa-3x mb-2"></i>
                    <p>اختر محادثة لبدء المراسلة</p>
                </div>
            </div>

            <div class="bg-white border-top p-3">
                <form id="messageForm" class="d-flex gap-2">
                    <input type="hidden" id="chatType" value="">
                    <input type="hidden" id="chatId" value="">
                    <textarea id="messageInput" class="form-control" placeholder="اكتب رسالتك هنا..." rows="2" style="resize: none;"></textarea>
                    <div>
                        <label for="imageUpload" class="btn btn-secondary btn-sm mb-2">
                            <i class="fas fa-image"></i>
                            <input type="file" id="imageUpload" class="d-none" accept="image/*">
                        </label>
                        <button type="submit" class="btn btn-primary btn-sm d-block">
                            <i class="fas fa-paper-plane"></i> إرسال
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal لإعدادات التنبيهات الشخصية -->
<div class="modal fade" id="userSettingsModal" tabindex="-1" aria-labelledby="userSettingsLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="userSettingsLabel">إعدادات المستخدم</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="userSettingsContent">
        <!-- سيتم ملء المحتوى بواسطة JavaScript -->
      </div>
    </div>
  </div>
</div>

<script src="../assets/js/notification.js"></script>
<script>
let currentChatType = null;
let currentChatId = null;
let messageRefreshInterval = null;

function selectUser(userId, userName) {
    currentChatType = 'user';
    currentChatId = userId;
    document.getElementById('chatType').value = 'user';
    document.getElementById('chatId').value = userId;
    document.getElementById('chatTitle').textContent = userName;
    
    // إخفاء القائمة الجانبية وتوسيع المحادثة
    hideSidebar();
    
    if(messageRefreshInterval) clearInterval(messageRefreshInterval);
    loadMessages();
    messageRefreshInterval = setInterval(loadMessages, 3000);
}

function selectGroup(groupId, groupName) {
    currentChatType = 'group';
    currentChatId = groupId;
    document.getElementById('chatType').value = 'group';
    document.getElementById('chatId').value = groupId;
    document.getElementById('chatTitle').textContent = groupName;
    
    // إخفاء القائمة الجانبية وتوسيع المحادثة
    hideSidebar();
    
    if(messageRefreshInterval) clearInterval(messageRefreshInterval);
    loadMessages();
    messageRefreshInterval = setInterval(loadMessages, 3000);
}

function hideSidebar() {
    const sidebar = document.getElementById('sidebarContainer');
    const chatContainer = document.getElementById('chatContainer');
    const backBtn = document.getElementById('backBtn');
    
    sidebar.style.display = 'none';
    chatContainer.classList.remove('col-md-9');
    chatContainer.classList.add('col-md-12');
    backBtn.style.display = 'inline-block';
}

function goBack() {
    const sidebar = document.getElementById('sidebarContainer');
    const chatContainer = document.getElementById('chatContainer');
    const backBtn = document.getElementById('backBtn');
    const messagesContainer = document.getElementById('messagesContainer');
    
    sidebar.style.display = 'block';
    chatContainer.classList.remove('col-md-12');
    chatContainer.classList.add('col-md-9');
    backBtn.style.display = 'none';
    
    // إعادة تعيين المحادثة
    currentChatType = null;
    currentChatId = null;
    document.getElementById('chatType').value = '';
    document.getElementById('chatId').value = '';
    document.getElementById('chatTitle').textContent = 'اختر محادثة';
    document.getElementById('messageInput').value = '';
    
    if(messageRefreshInterval) clearInterval(messageRefreshInterval);
    
    messagesContainer.innerHTML = `
        <div class="text-center text-muted">
            <i class="fas fa-comments fa-3x mb-2"></i>
            <p>اختر محادثة لبدء المراسلة</p>
        </div>
    `;
}

function showUserSettings(userId) {
    fetch('internal_messages.php?action=get_user_info&user_id=' + userId)
    .then(r => r.json())
    .then(data => {
        if(data.status === 'success') {
            const user = data.user;
            const modal = new bootstrap.Modal(document.getElementById('userSettingsModal'));
            document.getElementById('userSettingsContent').innerHTML = `
                <div class="text-center mb-3">
                    <img src="${user.profile_image ? '../assets/uploads/profiles/' + user.profile_image : 'https://via.placeholder.com/80'}" 
                         class="rounded-circle" width="80" height="80">
                    <h6 class="mt-2 fw-bold">${user.full_name}</h6>
                    <small class="text-muted">@${user.username}</small>
                    <br>
                    <small class="badge ${user.is_online ? 'bg-success' : 'bg-secondary'} mt-2">
                        ${user.is_online ? 'متصل الآن' : 'آخر ظهور: ' + user.time_ago}
                    </small>
                </div>
                <hr>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="notificationToggle" ${user.notification_enabled ? 'checked' : ''}>
                    <label class="form-check-label" for="notificationToggle">
                        تفعيل التنبيهات من هذا المستخدم
                    </label>
                </div>
            `;
            modal.show();
            
            document.getElementById('notificationToggle').addEventListener('change', function() {
                fetch('internal_messages.php?action=toggle_user_notification', {
                    method: 'POST',
                    body: new URLSearchParams({
                        user_id: userId,
                        enabled: this.checked ? 1 : 0
                    })
                });
            });
        }
    });
}

let lastMessageCount = 0;
function loadMessages() {
    if(!currentChatId) return;
    
    const url = currentChatType === 'user' 
        ? `internal_messages.php?action=fetch&user=${currentChatId}`
        : `internal_messages.php?action=fetch_group&group=${currentChatId}`;
    
    fetch(url)
    .then(r => r.json())
    .then(data => {
        const container = document.getElementById('messagesContainer');
        const oldMessageCount = lastMessageCount;
        lastMessageCount = data.messages.length;
        
        if(lastMessageCount > oldMessageCount && oldMessageCount > 0) {
            const newMessages = data.messages.slice(oldMessageCount);
            newMessages.forEach(msg => {
                if(!msg.is_own) {
                    if(currentChatType === 'user') {
                        notificationManager.notifyNewMessage(msg.sender_name, msg.message);
                    } else {
                        const groupName = document.getElementById('chatTitle').textContent;
                        notificationManager.notifyNewGroupMessage(groupName, msg.sender_name, msg.message);
                    }
                }
            });
        }
        
        container.innerHTML = '';
        
        data.messages.forEach(msg => {
            const msgEl = document.createElement('div');
            msgEl.className = `mb-3 d-flex ${msg.is_own ? 'justify-content-end' : 'justify-content-start'}`;
            msgEl.innerHTML = `
                <div class="rounded-3 p-3" style="max-width: 70%; background-color: ${msg.is_own ? '#007bff' : '#e9ecef'}; color: ${msg.is_own ? 'white' : 'black'};">
                    ${msg.image_path ? `<img src="${msg.image_path}" class="rounded mb-2" style="max-width: 100%;">` : ''}
                    <p class="mb-0">${msg.message}</p>
                    <small class="d-block mt-1" style="opacity: 0.7;">${new Date(msg.created_at).toLocaleTimeString('ar-SA')}</small>
                </div>
            `;
            container.appendChild(msgEl);
        });
        
        container.scrollTop = container.scrollHeight;
    });
}

document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const message = document.getElementById('messageInput').value;
    const image = document.getElementById('imageUpload').files[0];
    
    if(!message && !image) return;
    
    const formData = new FormData();
    formData.append('message', message);
    if(image) formData.append('chat_image', image);
    
    if(currentChatType === 'user') {
        formData.append('receiver_id', currentChatId);
        fetch('internal_messages.php?action=send', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('messageInput').value = '';
                document.getElementById('imageUpload').value = '';
                loadMessages();
            }
        });
    } else {
        formData.append('group_id', currentChatId);
        fetch('internal_messages.php?action=send_group', { method: 'POST', body: formData })
        .then(r => r.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('messageInput').value = '';
                document.getElementById('imageUpload').value = '';
                loadMessages();
            }
        });
    }
});
</script>

<?php require_once 'footer.php'; ?>
