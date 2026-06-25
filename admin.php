<?php
require "db.php";

if (!isAdmin()) {
    header("Location: index.php");
    exit;
}

$message = "";

if (isset($_POST['add_doctor'])) {
    $stmt = $pdo->prepare("
    INSERT INTO doctors(name,specialization_id,experience,rating,price,image,description,work_time)
    VALUES(?,?,?,?,?,?,?,?)
    ");
    $stmt->execute([
        $_POST['name'],
        $_POST['specialization_id'],
        $_POST['experience'],
        $_POST['rating'],
        $_POST['price'],
        $_POST['image'],
        $_POST['description'],
        $_POST['work_time']
    ]);
    $message = "Дәрігер қосылды!";
}

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM doctors WHERE id=?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit;
}

$specializations = $pdo->query("SELECT * FROM specializations")->fetchAll();

$doctors = $pdo->query("
SELECT doctors.*, specializations.name AS spec_name
FROM doctors
JOIN specializations ON doctors.specialization_id = specializations.id
ORDER BY doctors.id DESC
")->fetchAll();

$appointments = $pdo->query("
SELECT appointments.*, users.name AS user_name, doctors.name AS doctor_name
FROM appointments
JOIN users ON appointments.user_id = users.id
JOIN doctors ON appointments.doctor_id = doctors.id
ORDER BY appointments.id DESC
")->fetchAll();

$users = $pdo->query("SELECT * FROM users ORDER BY id DESC")->fetchAll();
$messages = $pdo->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Админ</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">ADMIN PANEL</div>
    <nav>
        <a href="index.php">Сайт</a>
        <a href="logout.php">Шығу</a>
    </nav>
</header>

<div class="container page-top">

<?php if($message): ?><div class="success"><?= $message ?></div><?php endif; ?>

<section class="admin-section glass">
    <h2>Дәрігер қосу</h2>
    <form method="POST" class="admin-form">
        <input name="name" placeholder="Дәрігер аты" required>

        <select name="specialization_id">
            <?php foreach($specializations as $s): ?>
                <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name']) ?></option>
            <?php endforeach; ?>
        </select>

        <input type="number" name="experience" placeholder="Тәжірибе">
        <input type="number" step="0.1" name="rating" placeholder="Рейтинг">
        <input type="number" name="price" placeholder="Баға">
        <input name="work_time" placeholder="Жұмыс уақыты">
        <input name="image" placeholder="Сурет URL">
        <textarea name="description" placeholder="Сипаттама"></textarea>
        <button name="add_doctor">Қосу</button>
    </form>
</section>

<section class="admin-section glass">
    <h2>Дәрігерлер</h2>

    <?php foreach($doctors as $d): ?>
        <div class="admin-item">
            <img src="<?= htmlspecialchars($d['image']) ?>">
            <div>
                <h3><?= htmlspecialchars($d['name']) ?></h3>
                <p><?= htmlspecialchars($d['spec_name']) ?> | ⭐ <?= $d['rating'] ?></p>
                <p><?= number_format($d['price'],0) ?> ₸</p>
                <a href="?delete=<?= $d['id'] ?>" class="delete">Өшіру</a>
            </div>
        </div>
    <?php endforeach; ?>
</section>

<section class="admin-section glass">
    <h2>Барлық жазылулар</h2>

    <?php foreach($appointments as $a): ?>
        <div class="appointment-item">
            <p><b>Қолданушы:</b> <?= htmlspecialchars($a['user_name']) ?></p>
            <p><b>Дәрігер:</b> <?= htmlspecialchars($a['doctor_name']) ?></p>
            <p><b>Күні:</b> <?= $a['appointment_date'] ?> <?= $a['appointment_time'] ?></p>
            <p><b>Шағым:</b> <?= htmlspecialchars($a['complaint']) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<section class="admin-section glass">
    <h2>Қолданушылар</h2>

    <?php foreach($users as $u): ?>
        <div class="appointment-item">
            <p><b><?= htmlspecialchars($u['name']) ?></b></p>
            <p><?= htmlspecialchars($u['email']) ?></p>
            <p><?= htmlspecialchars($u['phone']) ?></p>
        </div>
    <?php endforeach; ?>
</section>

<section class="admin-section glass">
    <h2>Хабарламалар</h2>

    <?php foreach($messages as $m): ?>
        <div class="appointment-item">
            <p><b><?= htmlspecialchars($m['name']) ?></b></p>
            <p><?= htmlspecialchars($m['email']) ?></p>
            <p><?= htmlspecialchars($m['message']) ?></p>
        </div>
    <?php endforeach; ?>
</section>

</div>

</body>
</html>