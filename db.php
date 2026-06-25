<?php

session_start();

try {

    $pdo = new PDO(
        "mysql:host=localhost;dbname=medical_db;charset=utf8",
        "root",
        ""
    );

    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch(PDOException $e){

    die("Database Error: " . $e->getMessage());

}

function isLogin(){

    return isset($_SESSION['user_id']);

}

function isAdmin(){

    return isset($_SESSION['role'])
    && $_SESSION['role'] == 'admin';

}

function currentUser($pdo){

    if(!isLogin()) return null;

    $stmt = $pdo->prepare("
    SELECT * FROM users
    WHERE id=?
    ");

    $stmt->execute([
        $_SESSION['user_id']
    ]);

    return $stmt->fetch();
}

?>