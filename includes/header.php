<header class="site-header">
    <div class="header-inner">

        <a href="index.php" class="site-logo">
            Casual Reaction
        </a>

        <nav class="header-nav">
            <!-- ログイン状態によって表示を切り替える -->
            <?php if (isset($_SESSION["role"])): ?>
                <!-- ログインしている場合 -->
            <?php else: ?>
                <!-- ログインしていない場合 -->
            <?php endif; ?>
        </nav>

    </div>
</header>