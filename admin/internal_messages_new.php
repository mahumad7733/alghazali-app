<?php
session_start();
require_once '../includes/db.php';

if(!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit();
}

$current_user_id = $_SESSION['admin_id'];
$upload_dir = '../assets/uploads/chat/';
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

// جلب دور المستخدم الحالي
$user_role = $_SESSION['role'] ?? 'editor';
$is_admin = ($user_role === 'admin' || $user_role === 'developer');

// معالجة طلبات AJAX قبل تحميل الهيدر
if(isset($_GET['action'])) {
    $action = $_GET['action'];
    header('Content-Type: application/json');
    ob_clean();
    
    // إرسال رسالة فردية
    if($action == 'send') {
        $receiver_id = (int)$_POST['receiver_id'];
        $message = $_POST['message'] ?? '';
        $image_path = null;
        
        // منع المستخدم من إرسال رسائل لنفسه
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
        
        // التحقق من أن المستخدم عضو في المجموعة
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

    // تحديث إعدادات التنبيهات
    if($action == 'toggle_notification') {
        $type = $_POST['type']; // sound or notification
        $enabled = (int)$_POST['enabled'];
        
        $update_field = ($type == 'sound') ? 'sound_enabled' : 'notification_enabled';
        $stmt = $pdo->prepare("UPDATE notification_settings SET $update_field = ? WHERE user_id = ?");
        $stmt->execute([$enabled, $current_user_id]);
        
        echo json_encode(['status' => 'success']);
        exit();
    }

    // جلب قائمة المستخدمين (بدون المستخدم الحالي)
    if($action == 'get_users') {
        $users = $pdo->prepare("SELECT id, username, full_name, profile_image FROM users WHERE id != ? ORDER BY full_name");
        $users->execute([$current_user_id]);
        $user_list = $users->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['users' => $user_list]);
        exit();
    }

    // جلب قائمة المجموعات
    if($action == 'get_groups') {
        if($is_admin) {
            // المدير يرى جميع المجموعات
            $groups = $pdo->prepare("SELECT mg.*, u.full_name as creator_name FROM message_groups mg JOIN users u ON mg.created_by = u.id ORDER BY mg.created_at DESC");
            $groups->execute();
        } else {
            // المحرر يرى فقط المجموعات التي هو عضو فيها
            $groups = $pdo->prepare("SELECT mg.*, u.full_name as creator_name FROM message_groups mg JOIN users u ON mg.created_by = u.id JOIN group_members gm ON mg.id = gm.group_id WHERE gm.user_id = ? ORDER BY mg.created_at DESC");
            $groups->execute([$current_user_id]);
        }
        $group_list = $groups->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(['groups' => $group_list]);
        exit();
    }

    // إنشاء مجموعة جديدة (للمدير والمطور فقط)
    if($action == 'create_group') {
        if(!$is_admin) {
            echo json_encode(['status' => 'error', 'message' => 'ليس لديك صلاحية لإنشاء مجموعات']);
            exit();
        }
        
        $name = $_POST['name'] ?? '';
        $description = $_POST['description'] ?? '';
        $members = $_POST['members'] ?? [];
        
        if(empty($name)) {
            echo json_encode(['status' => 'error', 'message' => 'اسم المجموعة مطلوب']);
            exit();
        }
        
        $stmt = $pdo->prepare("INSERT INTO message_groups (name, description, created_by) VALUES (?, ?, ?)");
        $stmt->execute([$name, $description, $current_user_id]);
        $group_id = $pdo->lastInsertId();
        
        // إضافة الأعضاء
        if(!empty($members) && is_array($members)) {
            $member_stmt = $pdo->prepare("INSERT INTO group_members (group_id, user_id) VALUES (?, ?)");
            foreach($members as $member_id) {
                $member_stmt->execute([$group_id, (int)$member_id]);
            }
        }
        
        // إضافة المنشئ كعضو
        $member_stmt = $pdo->prepare("INSERT IGNORE INTO group_members (group_id, user_id) VALUES (?, ?)");
        $member_stmt->execute([$group_id, $current_user_id]);
        
        echo json_encode(['status' => 'success', 'group_id' => $group_id]);
        exit();
    }

    // جلب رسائل المحادثة
    if($action == 'fetch') {
        $chat_user_id = (int)$_GET['user'];
        $u1 = isset($_GET['u1']) ? (int)$_GET['u1'] : $current_user_id;
        
        // منع جلب الرسائل من المستخدم لنفسه
        if($chat_user_id == $current_user_id) {
            echo json_encode(['messages' => []]);
            exit();
        }
        
        // التحقق من الحذف التلقائي (سناب شات)
        if($u1 == $current_user_id) {
            $settings = $pdo->query("SELECT auto_delete_messages FROM settings LIMIT 1")->fetch();
            if($settings && $settings['auto_delete_messages']) {
                $receiver_info = $pdo->prepare("SELECT role FROM users WHERE id = ?");
                $receiver_info->execute([$chat_user_id]);
                $receiver_role = $receiver_info->fetchColumn();
                
                if($user_role == 'editor' && $receiver_role == 'editor') {
                    $pdo->prepare("UPDATE internal_messages SET is_deleted = 1, message = 'تم حذف هذه الرسالة تلقائياً بعد القراءة' WHERE sender_id = ? AND receiver_id = ? AND is_read = 0")->execute([$chat_user_id, $current_user_id]);
                }
            }
            $pdo->prepare("UPDATE internal_messages SET is_read = 1 WHERE sender_id = ? AND receiver_id = ? AND is_read = 0")->execute([$chat_user_id, $current_user_id]);
        }
        
        $msg_stmt = $pdo->prepare("SELECT * FROM internal_messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY created_at ASC");
        $msg_stmt->execute([$u1, $chat_user_id, $chat_user_id, $u1]);
        $messages = $msg_stmt->fetchAll();
        
        $output = [];
        foreach($messages as $msg) {
            if($msg['is_deleted']) continue;
            
            $sender_info = $pdo->prepare("SELECT username, profile_image FROM users WHERE id = ?");
            $sender_info->execute([$msg['sender_id']]);
            $sender = $sender_info->fetch();
            
            $output[] = [
                'id' => $msg['id'],
                'sender_id' => $msg['sender_id'],
                'message' => $msg['message'],
                'image_path' => $msg['image_path'],
                'is_read' => $msg['is_read'],
                'created_at' => $msg['created_at'],
                'sender_name' => $sender['username'],
                'sender_image' => $sender['profile_image'],
                'is_own' => ($msg['sender_id'] == $current_user_id)
            ];
        }
        
        echo json_encode(['messages' => $output]);
        exit();
    }

    // جلب رسائل المجموعة
    if($action == 'fetch_group') {
        $group_id = (int)$_GET['group'];
        
        // التحقق من أن المستخدم عضو في المجموعة
        if(!$is_admin) {
            $member_check = $pdo->prepare("SELECT id FROM group_members WHERE group_id = ? AND user_id = ?");
            $member_check->execute([$group_id, $current_user_id]);
            if(!$member_check->fetch()) {
                echo json_encode(['messages' => []]);
                exit();
            }
        }
        
        $msg_stmt = $pdo->prepare("SELECT * FROM group_messages WHERE group_id = ? ORDER BY created_at ASC");
        $msg_stmt->execute([$group_id]);
        $messages = $msg_stmt->fetchAll();
        
        $output = [];
        foreach($messages as $msg) {
            $sender_info = $pdo->prepare("SELECT username, profile_image FROM users WHERE id = ?");
            $sender_info->execute([$msg['sender_id']]);
            $sender = $sender_info->fetch();
            
            $output[] = [
                'id' => $msg['id'],
                'sender_id' => $msg['sender_id'],
                'message' => $msg['message'],
                'image_path' => $msg['image_path'],
                'created_at' => $msg['created_at'],
                'sender_name' => $sender['username'],
                'sender_image' => $sender['profile_image'],
                'is_own' => ($msg['sender_id'] == $current_user_id)
            ];
        }
        
        echo json_encode(['messages' => $output]);
        exit();
    }
}

require_once 'header.php';

// جلب إعدادات التنبيهات للمستخدم الحالي
$notification_settings = $pdo->prepare("SELECT * FROM notification_settings WHERE user_id = ?");
$notification_settings->execute([$current_user_id]);
$settings = $notification_settings->fetch();
?>

<div class="container-fluid">
    <div class="row h-100">
        <!-- القائمة الجانبية -->
        <div class="col-md-3 border-end" style="max-height: calc(100vh - 100px); overflow-y: auto;">
            <div class="p-3">
                <h5 class="fw-bold mb-3"><i class="fas fa-comments me-2"></i> المحادثات</h5>
                
                <!-- علامات التبويب -->
                <ul class="nav nav-tabs mb-3" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="users-tab" data-bs-toggle="tab" data-bs-target="#users-content" type="button" role="tab">
                            <i class="fas fa-user me-1"></i> أفراد
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="groups-tab" data-bs-toggle="tab" data-bs-target="#groups-content" type="button" role="tab">
                            <i class="fas fa-users me-1"></i> مجموعات
                        </button>
                    </li>
                </ul>

                <!-- محتوى التبويبات -->
                <div class="tab-content">
                    <!-- قائمة المستخدمين -->
                    <div class="tab-pane fade show active" id="users-content" role="tabpanel">
                        <div id="usersList" class="list-group"></div>
                    </div>

                    <!-- قائمة المجموعات -->
                    <div class="tab-pane fade" id="groups-content" role="tabpanel">
                        <?php if($is_admin): ?>
                            <button class="btn btn-sm btn-primary w-100 mb-3" data-bs-toggle="modal" data-bs-target="#createGroupModal">
                                <i class="fas fa-plus me-1"></i> مجموعة جديدة
                            </button>
                        <?php endif; ?>
                        <div id="groupsList" class="list-group"></div>
                    </div>
                </div>

                <!-- إعدادات التنبيهات -->
                <div class="mt-3 p-3 bg-light rounded">
                    <h6 class="fw-bold mb-2"><i class="fas fa-bell me-1"></i> التنبيهات</h6>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="soundToggle" <?php echo $settings['sound_enabled'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="soundToggle">صوت التنبيه</label>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="notificationToggle" <?php echo $settings['notification_enabled'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="notificationToggle">التنبيهات</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- منطقة المحادثة -->
        <div class="col-md-9 d-flex flex-column" style="max-height: calc(100vh - 100px);">
            <!-- رأس المحادثة -->
            <div class="p-3 border-bottom bg-light">
                <h5 id="chatTitle" class="mb-0">اختر محادثة للبدء</h5>
            </div>

            <!-- منطقة الرسائل -->
            <div id="messagesContainer" class="flex-grow-1 overflow-auto p-3" style="background-color: #f8f9fa;">
                <div class="text-center text-muted mt-5">
                    <i class="fas fa-comments fa-3x mb-2"></i>
                    <p>اختر محادثة من القائمة الجانبية</p>
                </div>
            </div>

            <!-- صندوق الكتابة والإرسال -->
            <div class="p-3 border-top bg-white">
                <form id="messageForm" class="d-flex gap-2">
                    <div class="flex-grow-1 position-relative">
                        <textarea id="messageInput" class="form-control rounded-pill" placeholder="اكتب رسالتك هنا..." rows="1" style="resize: none; padding-right: 45px;"></textarea>
                        <label for="imageUpload" class="position-absolute" style="right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #007bff;">
                            <i class="fas fa-image fa-lg"></i>
                            <input type="file" id="imageUpload" class="d-none" accept="image/*">
                        </label>
                    </div>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" style="height: 40px; display: flex; align-items: center;">
                        <i class="fas fa-paper-plane me-1"></i> إرسال
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal لإنشاء مجموعة جديدة -->
<div class="modal fade" id="createGroupModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">إنشاء مجموعة جديدة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">اسم المجموعة</label>
                    <input type="text" id="groupName" class="form-control" placeholder="أدخل اسم المجموعة">
                </div>
                <div class="mb-3">
                    <label class="form-label">الوصف (اختياري)</label>
                    <textarea id="groupDescription" class="form-control" placeholder="أدخل وصف المجموعة" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">اختر الأعضاء</label>
                    <div id="membersList" class="border rounded p-2" style="max-height: 300px; overflow-y: auto;"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="button" class="btn btn-primary" id="createGroupBtn">إنشاء</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentChatType = null; // 'user' or 'group'
let currentChatId = null;
let messageRefreshInterval = null;

// تحميل قائمة المستخدمين
function loadUsers() {
    fetch('internal_messages.php?action=get_users')
        .then(r => r.json())
        .then(data => {
            const usersList = document.getElementById('usersList');
            usersList.innerHTML = '';
            data.users.forEach(user => {
                const userEl = document.createElement('a');
                userEl.href = '#';
                userEl.className = 'list-group-item list-group-item-action d-flex align-items-center';
                userEl.innerHTML = `
                    <img src="../assets/uploads/profiles/${user.profile_image || 'default.png'}" class="rounded-circle me-2" width="40" height="40" onerror="this.src='../assets/images/default-avatar.png'">
                    <div>
                        <div class="fw-bold">${user.full_name}</div>
                        <small class="text-muted">@${user.username}</small>
                    </div>
                `;
                userEl.onclick = (e) => {
                    e.preventDefault();
                    openChat('user', user.id, user.full_name);
                };
                usersList.appendChild(userEl);
            });
        });
}

// تحميل قائمة المجموعات
function loadGroups() {
    fetch('internal_messages.php?action=get_groups')
        .then(r => r.json())
        .then(data => {
            const groupsList = document.getElementById('groupsList');
            groupsList.innerHTML = '';
            data.groups.forEach(group => {
                const groupEl = document.createElement('a');
                groupEl.href = '#';
                groupEl.className = 'list-group-item list-group-item-action';
                groupEl.innerHTML = `
                    <div class="fw-bold"><i class="fas fa-users me-1"></i> ${group.name}</div>
                    <small class="text-muted">بواسطة ${group.creator_name}</small>
                `;
                groupEl.onclick = (e) => {
                    e.preventDefault();
                    openChat('group', group.id, group.name);
                };
                groupsList.appendChild(groupEl);
            });
        });
}

// فتح محادثة
function openChat(type, id, name) {
    currentChatType = type;
    currentChatId = id;
    document.getElementById('chatTitle').textContent = name;
    
    if(messageRefreshInterval) clearInterval(messageRefreshInterval);
    loadMessages();
    messageRefreshInterval = setInterval(loadMessages, 3000);
}

// تحميل الرسائل
function loadMessages() {
    if(!currentChatId) return;
    
    const url = currentChatType === 'user' 
        ? `internal_messages.php?action=fetch&user=${currentChatId}`
        : `internal_messages.php?action=fetch_group&group=${currentChatId}`;
    
    fetch(url)
        .then(r => r.json())
        .then(data => {
            const container = document.getElementById('messagesContainer');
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

// إرسال رسالة
document.getElementById('messageForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    if(!currentChatId) {
        alert('اختر محادثة أولاً');
        return;
    }
    
    const formData = new FormData();
    const message = document.getElementById('messageInput').value;
    const image = document.getElementById('imageUpload').files[0];
    
    if(!message && !image) return;
    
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

// تبديل إعدادات التنبيهات
document.getElementById('soundToggle').addEventListener('change', function() {
    fetch('internal_messages.php?action=toggle_notification', {
        method: 'POST',
        body: new URLSearchParams({
            type: 'sound',
            enabled: this.checked ? 1 : 0
        })
    });
});

document.getElementById('notificationToggle').addEventListener('change', function() {
    fetch('internal_messages.php?action=toggle_notification', {
        method: 'POST',
        body: new URLSearchParams({
            type: 'notification',
            enabled: this.checked ? 1 : 0
        })
    });
});

// تحميل البيانات الأولية
loadUsers();
loadGroups();
</script>

<?php require_once 'footer.php'; ?>
