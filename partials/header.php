

<header class="site-header">
    <div class="logo-area">

        <?php
            $site_logo  = getSetting('site_logo', $pdo);
            $site_title = getSetting('site_title', $pdo);
        ?>

        <?php if ($site_logo): ?>
            <img 
                src="assets/uploads/<?= e($site_logo) ?>" 
                class="site-logo"
                alt="Site Logo">
        <?php endif; ?>

    </div>
</header>