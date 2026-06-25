<?php
require "db.php";

if(!isLogin()){
    header("Location:index.php");
    exit;
}

if(!isset($_GET['id'])){
    header("Location:index.php");
    exit;
}

$doctor_id = (int)$_GET['id'];
$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
SELECT doctors.*, specializations.name AS spec_name
FROM doctors
JOIN specializations ON doctors.specialization_id = specializations.id
WHERE doctors.id=?
");
$stmt->execute([$doctor_id]);
$doctor = $stmt->fetch();

if(!$doctor){
    die("Дәрігер табылмады");
}

$error = "";

if(isset($_POST['book'])){

    $date = $_POST['appointment_date'];
    $time = $_POST['appointment_time'];
    $complaint = $_POST['complaint'];

    $stmt = $pdo->prepare("SELECT balance FROM users WHERE id=?");
    $stmt->execute([$user_id]);
    $balance = $stmt->fetchColumn();

    if($balance < $doctor['price']){
        $error = "Баланс жеткіліксіз!";
    }else{

        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
        INSERT INTO appointments
        (user_id, doctor_id, appointment_date, appointment_time, complaint)
        VALUES(?,?,?,?,?)
        ");

        $stmt->execute([
            $user_id,
            $doctor_id,
            $date,
            $time,
            $complaint
        ]);

        $stmt = $pdo->prepare("
        UPDATE users
        SET 
            balance = balance - ?,
            doctor_name = ?,
            appointment_date = ?,
            appointment_time = ?
        WHERE id = ?
        ");

        $stmt->execute([
            $doctor['price'],
            $doctor['name'],
            $date,
            $time,
            $user_id
        ]);

        $pdo->commit();

        header("Location:profile.php?success=1");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="kk">
<head>
<meta charset="UTF-8">
<title>Жазылу</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<div class="logo">MEDILINE+</div>
<nav>
<a href="index.php">Басты бет</a>
<a href="profile.php">Профиль</a>
<a href="logout.php">Шығу</a>
</nav>
</header>

<div class="container page-top">

<?php if($error): ?>
<div class="error"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<section class="appointment-card glass">

<img src="<?= htmlspecialchars($doctor['image']) ?>">

<div class="appointment-info">

<span class="badge"><?= htmlspecialchars($doctor['spec_name']) ?></span>

<h2><?= htmlspecialchars($doctor['name']) ?></h2>

<p><?= htmlspecialchars($doctor['description']) ?></p>

<p><b>Тәжірибе:</b> <?= $doctor['experience'] ?> жыл</p>

<p><b>Рейтинг:</b> ⭐ <?= $doctor['rating'] ?></p>

<p><b>Қабылдау бағасы:</b> <?= number_format($doctor['price'],0) ?> ₸</p>

<p><b>Жұмыс уақыты:</b> <?= htmlspecialchars($doctor['work_time']) ?></p>

<form method="POST">

<input type="date" name="appointment_date" required>

<select name="appointment_time" required>
<option value="09:00">09:00</option>
<option value="10:00">10:00</option>
<option value="11:00">11:00</option>
<option value="12:00">12:00</option>
<option value="14:00">14:00</option>
<option value="15:00">15:00</option>
<option value="16:00">16:00</option>
<option value="17:00">17:00</option>
</select>

<textarea name="complaint" placeholder="Шағымыңызды жазыңыз"></textarea>

<button name="book">Қабылдауға жазылу</button>

</form>

</div>

</section>

</div>

</body>
</html>