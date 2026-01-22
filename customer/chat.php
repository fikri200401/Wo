<?php
require_once '../config/config.php';
requireLogin();

$conn = getConnection();
$customer_id = $_SESSION['customer_id'];
$order_id = (int)$_GET['order_id'];

// Verify order belongs to customer
$stmt = $conn->prepare("
    SELECT o.*, p.nama_paket, c.nama as customer_name
    FROM orders o
    JOIN paket_wedding p ON o.paket_id = p.id
    JOIN customers c ON o.customer_id = c.id
    WHERE o.id = ? AND o.customer_id = ?
");
$stmt->bind_param("ii", $order_id, $customer_id);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$order) {
    redirect('customer/dashboard.php');
}

// Get chat messages
$stmt = $conn->prepare("
    SELECT cm.*, c.nama as customer_name, a.nama as admin_name
    FROM chat_messages cm
    LEFT JOIN customers c ON cm.sender_id = c.id AND cm.sender_type = 'customer'
    LEFT JOIN admin a ON cm.sender_id = a.id AND cm.sender_type = 'admin'
    WHERE cm.order_id = ?
    ORDER BY cm.created_at ASC
");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$messages = $stmt->get_result();
$stmt->close();

// Mark admin messages as read
$conn->query("UPDATE chat_messages SET is_read = 1 WHERE order_id = $order_id AND sender_type = 'admin'");

// Handle send message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    $message = sanitize($_POST['message']);
    
    $stmt = $conn->prepare("
        INSERT INTO chat_messages (order_id, sender_type, sender_id, message)
        VALUES (?, 'customer', ?, ?)
    ");
    $stmt->bind_param("iis", $order_id, $customer_id, $message);
    $stmt->execute();
    $stmt->close();
    
    // Redirect to refresh messages
    redirect("customer/chat.php?order_id=$order_id");
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chat dengan Admin - Perfect Wedding Organizer</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }

        header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem 2rem;
        }

        .header-content {
            max-width: 900px;
            margin: 0 auto;
        }

        .order-info {
            background: rgba(255,255,255,0.2);
            padding: 1rem;
            border-radius: 10px;
            margin-top: 1rem;
        }

        .order-info p {
            margin-bottom: 0.5rem;
        }

        .container {
            max-width: 900px;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .chat-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            display: flex;
            flex-direction: column;
            height: 600px;
        }

        .chat-header {
            padding: 1.5rem;
            border-bottom: 2px solid #f0f0f0;
        }

        .chat-header h2 {
            color: #667eea;
        }

        .chat-messages {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
            background: #f8f9fa;
        }

        .message {
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
        }

        .message.customer {
            justify-content: flex-end;
        }

        .message-content {
            max-width: 70%;
            padding: 1rem;
            border-radius: 15px;
            position: relative;
        }

        .message.customer .message-content {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-bottom-right-radius: 5px;
        }

        .message.admin .message-content {
            background: white;
            border: 2px solid #e0e0e0;
            color: #333;
            border-bottom-left-radius: 5px;
        }

        .message-sender {
            font-weight: bold;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .message.customer .message-sender {
            color: #fff;
        }

        .message.admin .message-sender {
            color: #667eea;
        }

        .message-text {
            word-wrap: break-word;
        }

        .message-time {
            font-size: 0.75rem;
            margin-top: 0.5rem;
            opacity: 0.7;
        }

        .chat-input {
            padding: 1.5rem;
            border-top: 2px solid #f0f0f0;
            background: white;
        }

        .input-group {
            display: flex;
            gap: 1rem;
        }

        .input-group textarea {
            flex: 1;
            padding: 0.8rem;
            border: 2px solid #ddd;
            border-radius: 25px;
            resize: none;
            font-family: inherit;
            font-size: 1rem;
        }

        .input-group textarea:focus {
            outline: none;
            border-color: #667eea;
        }

        .btn-send {
            padding: 0.8rem 2rem;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-weight: bold;
            transition: transform 0.3s;
        }

        .btn-send:hover {
            transform: translateY(-2px);
        }

        .back-link {
            display: inline-block;
            margin-bottom: 1rem;
            color: #667eea;
            text-decoration: none;
        }

        .empty-chat {
            text-align: center;
            padding: 3rem;
            color: #999;
        }
    </style>
</head>
<body>
    <header>
        <div class="header-content">
            <h1>💬 Chat dengan Admin</h1>
            <div class="order-info">
                <p><strong>Order ID:</strong> #<?= $order['id'] ?></p>
                <p><strong>Paket:</strong> <?= htmlspecialchars($order['nama_paket']) ?></p>
                <p><strong>Tanggal Acara:</strong> <?= date('d F Y', strtotime($order['tanggal_acara'])) ?></p>
            </div>
        </div>
    </header>

    <div class="container">
        <a href="dashboard.php" class="back-link">← Kembali ke Dashboard</a>

        <div class="chat-container">
            <div class="chat-header">
                <h2>Percakapan</h2>
                <p style="color: #666;">Diskusikan detail acara Anda dengan tim kami</p>
            </div>

            <div class="chat-messages" id="chatMessages">
                <?php if ($messages->num_rows > 0): ?>
                    <?php while ($msg = $messages->fetch_assoc()): ?>
                        <div class="message <?= $msg['sender_type'] ?>">
                            <div class="message-content">
                                <div class="message-sender">
                                    <?= $msg['sender_type'] === 'customer' ? 'Anda' : 'Admin' ?>
                                </div>
                                <div class="message-text">
                                    <?= nl2br(htmlspecialchars($msg['message'])) ?>
                                </div>
                                <div class="message-time">
                                    <?= date('d M Y H:i', strtotime($msg['created_at'])) ?>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-chat">
                        <p>Belum ada pesan. Mulai percakapan dengan admin!</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="chat-input">
                <form method="POST" id="chatForm">
                    <div class="input-group">
                        <textarea name="message" id="messageInput" rows="2" 
                                  placeholder="Ketik pesan Anda..." required></textarea>
                        <button type="submit" name="send_message" class="btn-send">Kirim</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Auto scroll to bottom
        const chatMessages = document.getElementById('chatMessages');
        chatMessages.scrollTop = chatMessages.scrollHeight;

        // Store last message count
        let lastMessageCount = <?= $messages->num_rows ?>;
        let isRefreshing = false;

        // Auto refresh messages using AJAX every 3 seconds
        setInterval(async () => {
            if (isRefreshing) return;
            isRefreshing = true;

            try {
                const response = await fetch(`get_messages.php?order_id=<?= $order_id ?>`);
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

        // Handle form submit
        document.getElementById('chatForm').addEventListener('submit', function(e) {
            const input = document.getElementById('messageInput');
            if (!input.value.trim()) {
                e.preventDefault();
                alert('Pesan tidak boleh kosong!');
            }
        });

        // Enter to send (Shift+Enter for new line)
        document.getElementById('messageInput').addEventListener('keydown', function(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                document.getElementById('chatForm').submit();
            }
        });

        // Mark messages as read
        window.addEventListener('load', () => {
            fetch(`mark_read.php?order_id=<?= $order_id ?>&type=customer`);
        });
    </script>
</body>
</html>
