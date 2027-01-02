<?php

require_once __DIR__ . "/includes/init.php";

$role = filter_input(INPUT_POST, "role");

if ($role === "user") {

    // ユーザーログイン

    session_regenerate_id(true);

    $_SESSION["role"] = "user";

} elseif ($role === "creator") {

    // クリエイターIDの取得
    $creator_id = filter_input(
        INPUT_POST,
        "creator_id",
        FILTER_VALIDATE_INT
    );

    // クリエイターIDの検証
    if ($creator_id === false || $creator_id === null || $creator_id <= 0) {
        exit("不正なクリエイターIDです。");
    }

    // クリエイターの取得
    $creator = getCreatorById($pdo, $creator_id);

    if ($creator === null) {
        exit("クリエイターが見つかりません。");
    }

    session_regenerate_id(true);

    // セッションへの保存
    $_SESSION["role"] = "creator";
    $_SESSION["creator_id"] = $creator["id"];

} else {

    exit("不正なログイン方法です。");

}

// リダイレクト
header("Location: index.php");
exit;