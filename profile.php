<?php
require "db.php";

if (!isLogin()) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    session_destroy();
    header("Location: index.php");
    exit;
}

$stmt = $pdo->prepare("
SELECT appointments.*, doctors.name AS doctor_name, specializations.name AS spec_name
FROM appointments
JOIN doctors ON appointments.doctor_id = doctors.id
JOIN specializations ON doctors.specialization_id = specializations.id
WHERE appointments.user_id=?
ORDER BY appointments.id DESC
");

$stmt->execute([$user_id]);
$appointments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="kk">
<head>
    <meta charset="UTF-8">
    <title>Профиль</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <div class="logo">MEDILINE+</div>

    <nav>
        <a href="index.php">Басты бет</a>
        <a href="logout.php">Шығу</a>
    </nav>
</header>

<div class="container page-top">

<?php if(isset($_GET['success'])): ?>
    <div class="success">
        Сіз дәрігерге сәтті жазылдыңыз! Қабылдау бағасы баланстан шешілді.
    </div>
<?php endif; ?>

<div class="profile-card glass">

    <h2><?= htmlspecialchars($user['name']) ?></h2>

    <p><b>Email:</b> <?= htmlspecialchars($user['email']) ?></p>

    <p><b>Телефон:</b> <?= htmlspecialchars($user['phone']) ?></p>

    <p><b>Баланс:</b> <?= number_format($user['balance'],0) ?> ₸</p>

</div>

<div class="appointments glass">

    <h2>Менің жазылуларым</h2>

    <?php if(count($appointments) == 0): ?>
        <p>Әзірге жазылу жоқ.</p>
    <?php endif; ?>

    <?php foreach($appointments as $a): ?>

        <div class="appointment-item">

            <h3><?= htmlspecialchars($a['doctor_name']) ?></h3>

            <p><b>Мамандық:</b> <?= htmlspecialchars($a['spec_name']) ?></p>

            <p><b>Күні:</b> <?= htmlspecialchars($a['appointment_date']) ?></p>

            <p><b>Уақыты:</b> <?= htmlspecialchars($a['appointment_time']) ?></p>

            <p><b>Шағым:</b> <?= htmlspecialchars($a['complaint']) ?></p>

            <p><b>Статус:</b> <?= htmlspecialchars($a['status']) ?></p>

        </div>

    <?php endforeach; ?>

</div>

</div>

</body>
</html>