<?php

require_once __DIR__ . "/includes/init.php";

$creator_id = filter_input(
    INPUT_POST,
    "creator_id",
    FILTER_VALIDATE_INT
);

if ($creator_id === false || $creator_id === null || $creator_id <= 0) {
    exit("不正なクリエイターIDです。");
}


$creator = getCreatorById($pdo, $creator_id);

if ($creator === null) {
    exit("クリエイターが見つかりません。");
}

session_regenerate_id(true);

$_SESSION["role"] = "creator";
$_SESSION["creator_id"] = $creator["id"];

header("Location: index.php");
exit;