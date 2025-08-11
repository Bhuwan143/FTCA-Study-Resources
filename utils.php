<?php   

$db_name = 'ftca';
$db_user = 'root';
$db_pass = '';

$dsn = "mysql:host=localhost;dbname=$db_name";

$pdo = new PDO($dsn, $db_user, $db_pass);

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

function query($sql, $params = []) {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

function alertAndBack($message) {
    echo "<script>alert('$message'); window.location.href = document.referrer;</script>";
}

function alertAndRedirect($message, $url) {
    echo "<script>alert('$message'); window.location.href = '$url';</script>";
}

function dd($data, $die = true) {
    echo "<pre>";
    var_export($data);
    echo "</pre>";
    if ($die) die();
}







