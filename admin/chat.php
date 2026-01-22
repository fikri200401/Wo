<?php
require_once '../config/config.php';
requireAdmin();

$conn = getConnection();

// Get all orders with chat
$orders_with_chat = $conn->query("
    SELECT o.*, c.nama as customer_name, c.no_telpon, p.nama_paket,
           (SELECT COUNT(*) FROM chat_messages WHERE order_id = o.id AND sender_type = 'customer' AND is_read = 0) as unread_count,
           (SELECT MAX(created_at) FROM chat_messages WHERE order_id = o.id) as last_message_time
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN paket_wedding p ON o.paket_id = p.id
    WHERE o.status_order NOT IN ('cancelled')
    ORDER BY last_message_time DESC, o.created_at DESC
");

// If specific chat selected
$selected_order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : null;
$messages = [];
$selected_order = null;

if ($selected_order_id) {
    // Get order details
    $stmt = $conn->prepare("
        SELECT o.*, c.nama as customer_name, c.no_telpon, p.nama_paket
        FROM orders o
        JOIN customers c ON o.customer_id = c.id
        JOIN paket_wedding p ON o.paket_id = p.id
        WHERE o.id = ?
    ");
    $stmt->bind_param("i", $selected_order_id);
    $stmt->execute();
    $selected_order = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    // Get messages
    $stmt = $conn->prepare("
        SELECT cm.*, c.nama as customer_name, a.nama as admin_name
        FROM chat_messages cm
        LEFT JOIN customers c ON cm.sender_id = c.id AND cm.sender_type = 'customer'
        LEFT JOIN admin a ON cm.sender_id = a.id AND cm.sender_type = 'admin'
        WHERE cm.order_id = ?
        ORDER BY cm.created_at ASC
    ");
    $stmt->bind_param("i", $selected_order_id);
    $stmt->execute();
    $messages = $stmt->get_result();
    $stmt->close();

    // Mark customer messages as read
    $conn->query("UPDATE chat_messages SET is_read = 1 WHERE order_id = $selected_order_id AND sender_type = 'customer'");
}

// Handle send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $message = sanitize($_POST['message']);
    $admin_id = $_SESSION['admin_id'];
    
    if (isset($_POST['order_id'])) {
        // Send to order chat
        $order_id = (int)$_POST['order_id'];
        
        $stmt = $conn->prepare("
            INSERT INTO chat_messages (order_id, sender_type, sender_id, message)
            VALUES (?, 'admin', ?, ?)
        ");
        $stmt->bind_param("iis", $order_id, $admin_id, $message);
        $stmt->execute();
        $stmt->close();
        
        redirect("admin/chat.php?order_id=$order_id");
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>💬 Live Chat - Admin</title>
    <link rel="stylesheet" href="assets/css/admin-layout.css">
    <link rel="stylesheet" href="assets/css/admin-common.css">
    <style>
        /* Chat Specific Styles */
        .chat-layout {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 1.5rem;
            height: calc(100vh - 200px);
        }

        .chat-list {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
        }

        .chat-list-header {
            padding: 1.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .chat-list-body {
            overflow-y: auto;
            max-height: calc(100vh - 300px);
        }

        .chat-item {
            padding: 1.2rem 1.5rem;
            border-bottom: 1px solid #f0f0f0;
            cursor: pointer;
            transition: all 0.3s;
            text-decoration: none;
            color: #333;
            display: block;
            position: relative;
        }

        .chat-item:hover {
            background: #f8f9fa;
            transform: translateX(5px);
        }

        .chat-item.active {
            background: #e3f2fd;
            border-left: 4px solid #667eea;
        }

        .chat-item-name {
            font-weight: 600;
            margin-bottom: 0.3rem;
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chat-item-preview {
            font-size: 0.85rem;
            color: #666;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }

        .unread-badge {
            background: #ff4757;
            color: white;
            border-radius: 50%;
            padding: 0.2rem 0.5rem;
            font-size: 0.7rem;
            font-weight: bold;
            min-width: 20px;
            text-align: center;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }

        .chat-container {
            background: white;
            border-radius: 15px;
            display: flex;
            flex-direction: column;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .chat-header {
            padding: 1.5rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .chat-header h3 {
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }

        .chat-header p {
            opacity: 0.9;
            font-size: 0.9rem;
        }

        .chat-messages {
            flex: 1;
            padding: 2rem;
            overflow-y: auto;
            background: linear-gradient(to bottom, #f8f9fa 0%, #ffffff 100%);
            max-height: calc(100vh - 450px);
        }

        .chat-messages::-webkit-scrollbar {
            width: 8px;
        }

        .chat-messages::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        .message {
            margin-bottom: 1.5rem;
            display: flex;
            gap: 0.8rem;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .message.admin {
            justify-content: flex-end;
        }

        .message-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
        }

        .message.customer .message-avatar {
            background: #e3f2fd;
        }

        .message.admin .message-avatar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            order: 2;
        }

        .message-content {
            max-width: 65%;
            padding: 1rem 1.3rem;
            border-radius: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            position: relative;
        }

        .message.customer .message-content {
            background: white;
            border: 2px solid #e0e0e0;
            border-top-left-radius: 5px;
        }

        .message.admin .message-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-top-right-radius: 5px;
        }

        .message-content p {
            margin: 0;
            line-height: 1.5;
        }

        .message-time {
            font-size: 0.7rem;
            opacity: 0.7;
            margin-top: 0.5rem;
            display: block;
        }

        .chat-input {
            padding: 1.5rem 2rem;
            background: white;
            border-top: 2px solid #f0f0f0;
        }

        .input-group {
            display: flex;
            gap: 1rem;
            align-items: flex-end;
        }

        .input-group textarea {
            flex: 1;
            padding: 1rem 1.3rem;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            resize: none;
            font-family: inherit;
            font-size: 0.95rem;
            transition: all 0.3s;
        }

        .input-group textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .btn-send {
            padding: 1rem 2.5rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            font-size: 0.95rem;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }

        .btn-send:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }

        .btn-send:active {
            transform: translateY(0);
        }

        .btn-logout {
            padding: 0.7rem 1.5rem;
            background: #dc3545;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-logout:hover {
            background: #c82333;
            transform: translateY(-2px);
        }

        .empty-state {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #999;
            text-align: center;
            flex-direction: column;
            gap: 1rem;
        }

        .empty-state-icon {
            font-size: 4rem;
            opacity: 0.5;
        }

        .empty-state h3 {
            color: #666;
            margin-bottom: 0.5rem;
        }

        .empty-state p {
            color: #999;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .chat-layout {
                grid-template-columns: 280px 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                overflow: hidden;
            }

            .main-content {
                margin-left: 0;
                padding: 1rem;
            }

            .chat-layout {
                grid-template-columns: 1fr;
                height: calc(100vh - 150px);
            }

            .chat-list {
                display: none;
            }

            .message-content {
                max-width: 85%;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <?php include 'sidebar.php'; ?>

        <main class="main-content">
            <div class="top-bar">
                <h1>💬 Live Chat</h1>
                <div class="admin-info">
                    <span>👤 <?= htmlspecialchars($_SESSION['admin_name']) ?></span>
                    <a href="logout.php" class="btn-logout">Logout</a>
                </div>
            </div>

            <div class="chat-layout">
                <!-- Chat List -->
                <div class="chat-list">
                    <div class="chat-list-header">
                        💬 Percakapan
                    </div>
                    <div class="chat-list-body">
                        <?php if ($orders_with_chat->num_rows > 0): ?>
                            <!-- Order Chats -->
                            <div style="padding: 0.8rem 1.5rem; background: #f0f0f0; font-weight: 600; font-size: 0.85rem; color: #666;">
                                📦 Order Chat (<?= $orders_with_chat->num_rows ?>)
                            </div>
                            <?php while ($order = $orders_with_chat->fetch_assoc()): ?>
                                <a href="chat.php?order_id=<?= $order['id'] ?>" 
                                   class="chat-item <?= $selected_order_id == $order['id'] ? 'active' : '' ?>">
                                    <div class="chat-item-name">
                                        👤 <?= htmlspecialchars($order['customer_name']) ?>
                                        <?php if ($order['unread_count'] > 0): ?>
                                            <span class="unread-badge"><?= $order['unread_count'] ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="chat-item-preview">
                                        📋 Order #<?= $order['id'] ?> - <?= htmlspecialchars($order['nama_paket']) ?>
                                    </div>
                                    <?php if ($order['last_message_time']): ?>
                                        <div class="chat-item-preview" style="margin-top: 0.3rem;">
                                            🕐 <?= date('d M Y H:i', strtotime($order['last_message_time'])) ?>
                                        </div>
                                    <?php endif; ?>
                                </a>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <div style="padding: 2rem; text-align: center; color: #999;">
                                <div style="font-size: 3rem; margin-bottom: 1rem;">📭</div>
                                <p>Belum ada percakapan</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Chat Container -->
                <div class="chat-container">
                    <?php if ($selected_order): ?>
                        <!-- Order Chat -->
                        <div class="chat-header">
                            <h3>💬 <?= htmlspecialchars($selected_order['customer_name']) ?></h3>
                            <p>
                                📋 Order #<?= $selected_order['id'] ?> - <?= htmlspecialchars($selected_order['nama_paket']) ?><br>
                                📱 <?= $selected_order['no_telpon'] ?>
                            </p>
                        </div>

                        <div class="chat-messages" id="chatMessages">
                            <?php if ($messages->num_rows > 0): ?>
                                <?php while ($msg = $messages->fetch_assoc()): ?>
                                    <div class="message <?= $msg['sender_type'] ?>">
                                        <div class="message-avatar">
                                            <?= $msg['sender_type'] === 'customer' ? '👤' : '👨‍💼' ?>
                                        </div>
                                        <div class="message-content">
                                            <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                                            <span class="message-time">
                                                <?= date('d M Y H:i', strtotime($msg['created_at'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <div class="empty-state">
                                    <div class="empty-state-icon">💬</div>
                                    <h3>Belum ada pesan</h3>
                                    <p>Mulai percakapan dengan customer</p>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="chat-input">
                            <form method="POST" id="chatForm">
                                <input type="hidden" name="order_id" value="<?= $selected_order['id'] ?>">
                                <div class="input-group">
                                    <textarea name="message" 
                                             id="messageInput"
                                             rows="2" 
                                             placeholder="Ketik pesan Anda..." 
                                             required></textarea>
                                    <button type="submit" name="send_message" class="btn-send">
                                        📤 Kirim
                                    </button>
                                </div>
                            </form>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">💬</div>
                            <h3>Pilih Percakapan</h3>
                            <p>Klik salah satu chat di sebelah kiri untuk memulai</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Auto scroll to bottom
        const chatMessages = document.getElementById('chatMessages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }

        // Focus on input
        const messageInput = document.getElementById('messageInput');
        if (messageInput) {
            messageInput.focus();
        }

        // Submit with Enter (Shift+Enter for new line)
        if (messageInput) {
            messageInput.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    document.getElementById('chatForm').submit();
                }
            });
        }

        // Auto refresh messages using AJAX every 3 seconds if chat is selected
        <?php if ($selected_order_id): ?>
        let lastMessageCount = <?= $messages->num_rows ?>;
        let isRefreshing = false;

        setInterval(async () => {
            if (isRefreshing) return;
            isRefreshing = true;

            try {
                const response = await fetch(`get_admin_messages.php?order_id=<?= $selected_order_id ?>`);
                const data = await response.json();
                
                if (data.count > lastMessageCount) {
                    // New messages arrived, reload to show them
                    location.reload();
                }
                lastMessageCount = data.count;
            } catch (error) {
                console.error('Error fetching messages:', error);
            } finally {
                isRefreshing = false;
            }
        }, 3000);

        // Mark customer messages as read
        window.addEventListener('load', () => {
            fetch(`mark_admin_read.php?order_id=<?= $selected_order_id ?>`);
        });
        <?php endif; ?>

        // Refresh order list every 10 seconds to check for new chats
        setInterval(() => {
            // Refresh the page to update unread counts without disturbing current chat
            const currentUrl = window.location.href;
            if (currentUrl.includes('order_id=')) {
                // Don't refresh if viewing a chat
            } else {
                location.reload();
            }
        }, 10000);
    </script>
</body>
</html>
