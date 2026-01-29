<?php
// データベースにつなぐ
$dsn = "mysql:host=localhost;dbname=kadai1_db;charset=utf8";
$user = "root";
$password = "";

$pdo = new PDO($dsn, $user, $password);

// 入力されたデータを受け取る
$name = $_POST["name"];
$email = $_POST["email"];
$sport = $_POST["sport"];

// データを保存する
$sql = "INSERT INTO kadai1 (name, email, sport)
        VALUES (:name, :email, :sport)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  ":name" => $name,
  ":email" => $email,
  ":sport" => $sport
]);

echo "送信できたよ！";
