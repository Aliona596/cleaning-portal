<?php
require_once 'config.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') header('Location: login.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_request'])) {
    $status = $_POST['status'];
    $cancel_reason = ($status === 'cancelled') ? $_POST['cancel_reason'] : null;
    $stmt = $pdo->prepare("UPDATE requests SET status = ?, cancel_reason = ? WHERE id = ?");
    $stmt->execute([$status, $cancel_reason, $_POST['request_id']]);
    header('Location: admin.php');
    exit;
}

$requests = $pdo->query("
    SELECT r.*, u.full_name, u.phone, u.email, s.name as service_name 
    FROM requests r 
    JOIN users u ON r.user_id = u.id 
    JOIN services s ON r.service_id = s.id
    ORDER BY r.created_at DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Панель администратора</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #f0f2f5;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 20px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            font-size: 24px;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
        }
        
        .request-card {
            background: white;
            border-radius: 20px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.2s;
        }
        
        .request-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
        }
        
        .request-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #667eea;
        }
        
        .info-row {
            display: flex;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }
        
        .info-label {
            font-weight: 600;
            width: 120px;
            color: #666;
        }
        
        .info-value {
            flex: 1;
            color: #333;
        }
        
        .status {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-new { background: #ffeaa7; color: #d4a000; }
        .status-in_progress { background: #74b9ff; color: #76c6fc; }
        .status-completed { background: #55efc4; color: #006d48; }
        .status-cancelled { background: #ff7675; color: #a00000; }
        
        select, input, button {
            padding: 10px;
            margin: 5px 5px 5px 0;
            border-radius: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        
        button {
            background: #252d52;
            color: white;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        
        button:hover {
            background: #a2a9e9;
        }
        
        .cancel-reason {
            color: #e74c3c;
            font-size: 13px;
            margin-top: 10px;
            padding: 8px;
            background: #fee;
            border-radius: 10px;
        }
        
        @media (max-width: 600px) {
            body {
                padding: 10px;
            }
            
            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }
            
            select, input, button {
                width: 100%;
                margin: 5px 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Все заявки</h1>
            <a href="logout.php" class="logout-btn"> Выйти</a>
        </div>
        
        <?php foreach ($requests as $req): ?>
        <div class="request-card">
            <div class="request-title">
                 Заявка #<?= $req['id'] ?> — <?= htmlspecialchars($req['service_name']) ?>
            </div>
            
            <div class="info-row">
                <div class="info-label">Заявитель:</div>
                <div class="info-value"><?= htmlspecialchars($req['full_name']) ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label"> Телефон:</div>
                <div class="info-value"><?= $req['phone'] ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label"> Email:</div>
                <div class="info-value"><?= $req['email'] ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Адрес:</div>
                <div class="info-value"><?= htmlspecialchars($req['address']) ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label"> Дата/время:</div>
                <div class="info-value"><?= $req['preferred_date'] ?> в <?= $req['preferred_time'] ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label"> Оплата:</div>
                <div class="info-value"><?= $req['payment_type'] === 'cash' ? 'Наличные' : 'Карта' ?></div>
            </div>
            
            <div class="info-row">
                <div class="info-label">Статус:</div>
                <div class="info-value">
                    <span class="status status-<?= $req['status'] ?>">
                        <?php
                        $statuses = ['new' => ' Новая', 'in_progress' => ' В работе', 'completed' => ' Выполнено', 'cancelled' => ' Отменено'];
                        echo $statuses[$req['status']];
                        ?>
                    </span>
                </div>
            </div>
            
            <?php if ($req['cancel_reason']): ?>
            <div class="cancel-reason">
                ❗ Причина отмены: <?= htmlspecialchars($req['cancel_reason']) ?>
            </div>
            <?php endif; ?>
            
            <form method="POST" style="margin-top: 15px;">
                <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                <select name="status">
                    <option value="new" <?= $req['status'] == 'new' ? 'selected' : '' ?>>Новая</option>
                    <option value="in_progress" <?= $req['status'] == 'in_progress' ? 'selected' : '' ?>> В работе</option>
                    <option value="completed" <?= $req['status'] == 'completed' ? 'selected' : '' ?>> Выполнено</option>
                    <option value="cancelled" <?= $req['status'] == 'cancelled' ? 'selected' : '' ?>>Отменено</option>
                </select>
                <input type="text" name="cancel_reason" placeholder=" Причина отмены (если отменено)">
                <button type="submit" name="update_request"> Обновить статус</button>
            </form>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>