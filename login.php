<?php

require_once __DIR__ . "/functions.php";
require_once __DIR__ . "/get_creators.php";

?>

<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Casual Reaction</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

    <main>
        <h1>ログイン</h1>

        <h2>クリエイター</h2>

        <form action="login_process.php" method="POST">

            <input type="hidden" name="role" value="creator">
            <?php foreach ($creators as $creator): ?>

                <button
                    type="submit"
                    name="creator_id"
                    value="<?= h($creator["id"]) ?>"
                >
                    <?= h($creator["name"]) ?>
                </button>

            <?php endforeach; ?>

        </form>

        <form action="login_process.php" method="POST">
            <button type="submit" name="role" value="user">
                ユーザーログイン
            </button>
        </form>

    </main>