<?php

require "returnJson.php";
require "connectDB.php";
require "query/getExplanationQuery.php";

// --- DB接続 ---
$pdo = connectDB();
if ($pdo === null) {
    exit();
}

// パラメータの取得
$id = $_REQUEST['id'];

$stmt = $pdo->prepare(getExplanationQuery());
if ($stmt === false) {
    throw new RuntimeException('getExplanationQuery.php SQL prepare failed');
}

$stmt->bindValue(':id', $id, PDO::PARAM_INT);
$stmt->execute();
if ($stmt === false) {
    throw new RuntimeException('getExplanationQuery.php SQL execute failed');
}

echo json_encode($stmt->fetchAll());

?>