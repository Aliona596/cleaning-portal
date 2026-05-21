<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');

$user_id = $_SESSION['user_id'];

// История заявок
$stmt = $pdo->prepare("
    SELECT r.*, s.name as service_name 
    FROM requests r 
    JOIN services s ON r.service_id = s.id 
    WHERE r.user_id = ? 
    ORDER BY r.created_at DESC
");
$stmt->execute([$user_id]);
$requests = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Мои заявки</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: #f5f7fa;
            padding: 16px;
        }
        
        .container {
            max-width: 500px;
            margin: 0 auto;
        }
        
        /* Шапка */
        .header {
            background: linear-gradient(135deg, #2c7da0 0%, #1f5e7a 100%);
            color: white;
            padding: 24px 20px;
            border-radius: 24px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(44,125,160,0.2);
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }
        
        .header p {
            opacity: 0.9;
            font-size: 14px;
        }
        
        /* Кнопки */
        .button-group {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 14px;
            text-align: center;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            font-size: 15px;
        }
        
        .btn-primary {
            background: #2c7da0;
            color: white;
            box-shadow: 0 2px 8px rgba(44,125,160,0.3);
        }
        
        .btn-primary:hover {
            background: #236b8a;
            transform: translateY(-2px);
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
        }
        
        .btn-danger:hover {
            background: #c0392b;
        }
        
        /* Карточка заявки */
        .request-card {
            background: white;
            border-radius: 20px;
            padding: 16px;
            margin-bottom: 16px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border-left: 4px solid #2c7da0;
        }
        
        .request-card:hover {
            transform: translateX(4px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.12);
        }
        
        .service-name {
            font-size: 18px;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e0e0e0;
        }
        
        .request-details {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .detail-row {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 14px;
        }
        
        .detail-icon {
            font-size: 18px;
            min-width: 28px;
        }
        
        .detail-text {
            color: #555;
            flex: 1;
        }
        
        .detail-label {
            font-weight: 600;
            color: #888;
            font-size: 12px;
            min-width: 50px;
        }
        
        /* Статусы */
        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            margin-top: 10px;
        }
        
        .status-new {
            background: #fff3e0;
            color: #e67e22;
        }
        
        .status-in_progress {
            background: #e3f2fd;
            color: #2196f3;
        }
        
        .status-completed {
            background: #e8f5e9;
            color: #4caf50;
        }
        
        .status-cancelled {
            background: #ffebee;
            color: #f44336;
        }
        
        /* Пустое состояние */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 24px;
        }
        
        .empty-state .emoji {
            font-size: 64px;
            margin-bottom: 16px;
        }
        
        .empty-state h3 {
            color: #666;
            margin-bottom: 8px;
        }
        
        .empty-state p {
            color: #999;
            font-size: 14px;
        }
        
        /* Футер */
        .footer {
            text-align: center;
            padding: 24px;
            color: #999;
            font-size: 12px;
        }
        
        /* Адаптив под 390px */
        @media (max-width: 480px) {
            body {
                padding: 12px;
            }
            
            .header h1 {
                font-size: 24px;
            }
            
            .btn {
                padding: 12px;
                font-size: 14px;
            }
            
            .service-name {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1> Мои заявки</h1>
            <p>Управляйте своими заказами на уборку</p>
        </div>
        <div class="button-group">
            <a href="create_request.php" class="btn btn-primary"> Новая заявка</a>
            <a href="logout.php" class="btn btn-danger"> Выйти</a>
        </div>
        
        <!-- Список заявок -->
        <?php if (count($requests) > 0): ?>
            <?php foreach ($requests as $req): ?>
            <div class="request-card">
                <div class="service-name">
                    <?= htmlspecialchars($req['service_name']) ?>
                </div>
                <div class="request-details">
                    <div class="detail-row">
                        <span class="detail-icon"></span>
                        <span class="detail-text"><?= htmlspecialchars($req['address']) ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-icon"></span>
                        <span class="detail-text"><?= date('d.m.Y', strtotime($req['preferred_date'])) ?> в <?= $req['preferred_time'] ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-icon"></span>
                        <span class="detail-text"><?= $req['payment_type'] === 'cash' ? 'Наличные' : 'Банковская карта' ?></span>
                    </div>
                </div>
                <div class="status-badge status-<?= $req['status'] ?>">
                    <?php
                    $status_icons = [
                        'new' => ' Новая',
                        'in_progress' => ' В работе', 
                        'completed' => 'Выполнена',
                        'cancelled' => 'Отменена'
                    ];
                    echo $status_icons[$req['status']] ?? $req['status'];
                    ?>
                </div>
                <?php if ($req['cancel_reason']): ?>
                <div style="margin-top: 12px; padding: 8px; background: #fee; border-radius: 12px; font-size: 12px; color: #c0392b;">
                     Причина отмены: <?= htmlspecialchars($req['cancel_reason']) ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="empty-state">
                <div class="emoji"></div>
                <h3>У вас пока нет заявок</h3>
                <p>Нажмите «Новая заявка», чтобы заказать уборку</p>
            </div>
        <?php endif; ?>
        
        <!-- Футер -->
        <div class="footer">
             Политика конфиденциальности<br>
            © 2024 «Мой Не Сам» — клининг с заботой
        </div>
    </div>
</body>
</html>