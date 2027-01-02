<header class="site-header">
    <div class="header-inner">

        <a href="index.php" class="site-logo">
            Casual Reaction
        </a>

        <nav class="header-nav">
            <!-- ログイン状態によって表示を切り替える -->
            <!-- 未ログイン -->
            <?php if (!isset($_SESSION["role"])): ?>
                <a href="login.php">ログイン</a>

            <!-- クリエイター -->
            <?php elseif ($_SESSION["role"] === "creator"): ?>
                <?php $creator = getCreatorById($pdo, $_SESSION["creator_id"]); ?>

                <?php if ($creator): ?>
                    <span><?= h($creator["name"]) ?></span>
                <?php else: ?>
                    <a href="login.php">ログイン</a>
                <?php endif; ?>

            <!-- ユーザー -->
            <?php elseif ($_SESSION["role"] === "user"): ?>
                <span>ユーザー</span>
            <?php endif; ?>

            <?php if (isset($_SESSION["role"])): ?>
                <a href="logout.php">ログアウト</a>
            <?php endif; ?>
            
        </nav>

    </div>
</header>