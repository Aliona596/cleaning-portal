<?php
require_once 'config.php';
if (!isset($_SESSION['user_id'])) header('Location: login.php');

$services = $pdo->query("SELECT * FROM services")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("
        INSERT INTO requests (user_id, address, contact_phone, preferred_date, preferred_time, service_id, payment_type, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, 'new')
    ");
    $stmt->execute([
        $_SESSION['user_id'],
        $_POST['address'],
        $_POST['contact_phone'],
        $_POST['preferred_date'],
        $_POST['preferred_time'],
        $_POST['service_id'],
        $_POST['payment_type']
    ]);
    header('Location: dashboard.php');
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Новая заявка</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Формирование заявки</h1>
        <form method="POST">
            <input type="text" name="address" placeholder="Адрес" required>
            <input type="text" name="contact_phone" placeholder="Контактный телефон" required>
            <input type="date" name="preferred_date" required>
            <input type="time" name="preferred_time" required>
            <select name="service_id" required>
                <option value="">Выберите услугу</option>
                <?php foreach ($services as $s): ?>
                <option value="<?= $s['id'] ?>"><?= $s['name'] ?></option>
                <?php endforeach; ?>
            </select>
            <select name="payment_type" required>
                <option value="cash">Наличные</option>
                <option value="card">Банковская карта</option>
            </select>
            <button type="submit">Отправить заявку</button>
        </form>
        <a href="dashboard.php">Назад</a>
    </div>
</body>
</html>