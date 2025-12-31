<?php

require "returnJson.php";
require "connectDB.php";
require "query/getSelectItemQuery.php";

/*
 * 項目選択肢をjsonで返す
 *
 * @param string id
 * @param string sub_id
 * @return array
 *          string result   success, failure
 *          成功時
 *              array selectItemData
 *          失敗時
 *              string message  エラーメッセージ
 */

try {

    // パラメータの取得
    $id = $_REQUEST['id'];

    // パラメータ検証
    if (empty($id)) {
        throw new Exception("パラメータ:idが指定されていません");
    } else if (!is_numeric($id)) {
        throw new Exception("不正なリクエストです");
    }

    // --- DB接続 ---
    $pdo = connectDB();
    if ($pdo === null) {
        exit();
    }

    // クエリ生成
    $stmt = $pdo->prepare(getSelectItemQuery());
    if ($stmt === false) {
        throw new RuntimeException('getSelectItemQuery.php SQL prepare failed');
    }

    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    if ($stmt === false) {
        throw new RuntimeException('getSelectItemQuery.php SQL execute failed');
    }

    echo json_encode($stmt->fetchAll());

} catch (Exception $e) {
    $result = [
        'result' => 'failure',
        'message' => $e->getMessage()
    ];
    // JSONで結果を返す
    returnJson($result);
}

?>