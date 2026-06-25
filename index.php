<?php
require "db.php";

$message="";
$error="";

if(isset($_POST['register'])){

    $stmt=$pdo->prepare("
    SELECT id FROM users
    WHERE email=?
    ");

    $stmt->execute([
        $_POST['email']
    ]);

    if($stmt->fetch()){

        $error="Email бұрын тіркелген!";

    }else{

        $stmt=$pdo->prepare("
        INSERT INTO users
        (name,email,phone,password)
        VALUES(?,?,?,?)
        ");

        $stmt->execute([
            $_POST['name'],
            $_POST['email'],
            $_POST['phone'],
            $_POST['password']
        ]);

        $message="Тіркелу сәтті өтті!";
    }
}

if(isset($_POST['login'])){

    $stmt=$pdo->prepare("
    SELECT * FROM users
    WHERE email=? AND password=?
    ");

    $stmt->execute([
        $_POST['email'],
        $_POST['password']
    ]);

    $user=$stmt->fetch();

    if($user){

        $_SESSION['user_id']=$user['id'];
        $_SESSION['role']=$user['role'];

        header("Location:index.php");
        exit;

    }else{

        $error="Email немесе пароль қате!";
    }
}

if(isset($_POST['contact'])){

    $stmt=$pdo->prepare("
    INSERT INTO messages(name,email,message)
    VALUES(?,?,?)
    ");

    $stmt->execute([
        $_POST['cname'],
        $_POST['cemail'],
        $_POST['cmessage']
    ]);

    $message="Хабарлама жіберілді!";
}

$query="
SELECT doctors.*,
specializations.name AS spec_name
FROM doctors
JOIN specializations
ON doctors.specialization_id=specializations.id
WHERE 1=1
";

$params=[];

if(!empty($_GET['specialization'])){

    $query.=" AND specialization_id=?";
    $params[]=$_GET['specialization'];
}

if(!empty($_GET['max_price'])){

    $query.=" AND price<=?";
    $params[]=$_GET['max_price'];
}

$stmt=$pdo->prepare($query);
$stmt->execute($params);

$doctors=$stmt->fetchAll();

$specializations=$pdo->query("
SELECT * FROM specializations
")->fetchAll();

$equipments=$pdo->query("
SELECT * FROM equipments
")->fetchAll();
?>

<!DOCTYPE html>
<html lang="kk">
<head>

<meta charset="UTF-8">

<title>
MEDILINE+
</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<header>

<div class="logo">
MEDILINE+
</div>

<nav>

<a href="index.php">
Басты бет
</a>

<a href="#doctors">
Дәрігерлер
</a>

<a href="#equipment">
Жабдықтар
</a>

<a href="#contact">
Байланыс
</a>

<?php if(isLogin()): ?>

<a href="profile.php">
Профиль
</a>

<?php if(isAdmin()): ?>

<a href="admin.php">
Админ
</a>

<?php endif; ?>

<a href="logout.php">
Шығу
</a>

<?php endif; ?>

</nav>

</header>

<section class="hero">

<div class="hero-content">

<div class="hero-tag">
PRIVATE MEDICAL CENTER
</div>

<h1>
Future of Modern Healthcare
</h1>

<p>
Заманауи медициналық орталық.
Онлайн жазылу,
кәсіби диагностика,
жоғары технология және
тәжірибелі дәрігерлер.
</p>

<div class="hero-buttons">

<a href="#doctors"
class="btn btn-primary">

Дәрігер таңдау

</a>

<a href="#equipment"
class="btn btn-secondary">

Жабдықтар

</a>

</div>

</div>

</section>

<div class="container">

<?php if($message): ?>

<div class="success">

<?= $message ?>

</div>

<?php endif; ?>

<?php if($error): ?>

<div class="error">

<?= $error ?>

</div>

<?php endif; ?>

<?php if(!isLogin()): ?>

<section class="auth">

<div class="auth-box glass">

<h2>
Тіркелу
</h2>

<form method="POST">

<input
name="name"
placeholder="Атыңыз"
required>

<input
type="email"
name="email"
placeholder="Email"
required>

<input
name="phone"
placeholder="Телефон"
required>

<input
type="password"
name="password"
placeholder="Құпиясөз"
required>

<button name="register">
Тіркелу
</button>

</form>

</div>

<div class="auth-box glass">

<h2>
Кіру
</h2>

<form method="POST">

<input
type="email"
name="email"
placeholder="Email"
required>

<input
type="password"
name="password"
placeholder="Құпиясөз"
required>

<button name="login">
Кіру
</button>

</form>

</div>

</section>

<?php endif; ?>

<section class="stats">

<div class="stat-card glass">

<h2>
25+
</h2>

<p>
Дәрігер
</p>

</div>

<div class="stat-card glass">

<h2>
12K+
</h2>

<p>
Пациент
</p>

</div>

<div class="stat-card glass">

<h2>
8
</h2>

<p>
Бөлім
</p>

</div>

<div class="stat-card glass">

<h2>
4.9
</h2>

<p>
Рейтинг
</p>

</div>

</section>

<section class="section"
id="doctors">

<h2 class="section-title">
Дәрігерлер
</h2>

<div class="filter-box glass">

<form method="GET">

<select name="specialization">

<option value="">
Барлық мамандық
</option>

<?php foreach($specializations as $s): ?>

<option value="<?= $s['id'] ?>">

<?= $s['name'] ?>

</option>

<?php endforeach; ?>

</select>

<input
type="number"
name="max_price"
placeholder="Макс. баға">

<button class="btn-primary">
Іздеу
</button>

</form>

</div>

<div class="doctors">

<?php foreach($doctors as $doc): ?>

<div class="doctor-card glass">

<img
src="<?= $doc['image'] ?>"
alt="<?= $doc['name'] ?>"

onerror="
this.src='https://images.unsplash.com/photo-1582750433449-648ed127bb54?auto=format&fit=crop&w=900&q=80';
">

<div class="doctor-info">

<span class="badge">

<?= $doc['spec_name'] ?>

</span>

<h3>

<?= $doc['name'] ?>

</h3>

<p>

<?= $doc['description'] ?>

</p>

<p>

Тәжірибе:
<?= $doc['experience'] ?> жыл

</p>

<p>

⭐ <?= $doc['rating'] ?>

</p>

<p>

Жұмыс уақыты:
<?= $doc['work_time'] ?>

</p>

<div class="price">

<?= number_format($doc['price'],0) ?> ₸

</div>

<?php if(isLogin()): ?>

<a
href="appointment.php?id=<?= $doc['id'] ?>"
class="btn btn-primary">

Жазылу

</a>

<?php else: ?>

<p class="need-login">

Жазылу үшін аккаунтқа кіріңіз

</p>

<?php endif; ?>

</div>

</div>

<?php endforeach; ?>

</div>

</section>

<section class="section"
id="equipment">

<h2 class="section-title">
🩺 Медициналық жабдықтар
</h2>

<p class="section-sub">
Клиникадағы заманауи диагностика
және жоғары технологиялық
медициналық құрылғылар.
</p>

<div class="equipments">

<?php foreach($equipments as $eq): ?>

<div class="equipment-card">

<div class="equipment-top">

<div class="equipment-icon">

<?php

if($eq['category']=="Диагностика"){
    echo "🧠";
}
elseif($eq['category']=="УЗИ"){
    echo "🩻";
}
elseif($eq['category']=="Рентген"){
    echo "📡";
}
elseif($eq['category']=="Стоматология"){
    echo "🦷";
}
elseif($eq['category']=="Кардиология"){
    echo "❤️";
}
else{
    echo "⚕️";
}

?>

</div>

<div>

<div class="equipment-title">

<?= $eq['name'] ?>

</div>

<div class="equipment-category">

<?= $eq['category'] ?>

</div>

</div>

</div>

<div class="equipment-desc">

<?= $eq['description'] ?>

</div>

<div class="equipment-bottom">

<div class="equipment-price">

<?= number_format($eq['price'],0) ?> ₸

</div>

<div class="equipment-status
<?= $eq['status']=="Қолжетімді"
? 'available'
: 'busy' ?>">

<?= $eq['status'] ?>

</div>

</div>

</div>

<?php endforeach; ?>

</div>

</section>

<section class="section">

<h2 class="section-title">
Пікірлер
</h2>

<div class="reviews">

<div class="review glass">

<p>
“Заманауи клиника
және өте ыңғайлы сайт.”
</p>

<h4>
— Айдана
</h4>

</div>

<div class="review glass">

<p>
“Дәрігерге онлайн
жазылу өте тез.”
</p>

<h4>
— Ержан
</h4>

</div>

<div class="review glass">

<p>
“Жабдықтары өте жаңа екен.”
</p>

<h4>
— Мадина
</h4>

</div>

</div>

</section>

<section class="contact glass"
id="contact">

<h2>
Байланыс
</h2>

<form method="POST">

<input
name="cname"
placeholder="Атыңыз"
required>

<input
type="email"
name="cemail"
placeholder="Email"
required>

<textarea
name="cmessage"
placeholder="Хабарлама"
required></textarea>

<button name="contact">
Жіберу
</button>

</form>

</section>

</div>

<footer>

MEDILINE+ © 2026

</footer>

</body>
</html>