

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

        <div class="navbar-header border-b border-neutral-200 dark:border-neutral-600 bg-white dark:bg-neutral-800">
    <div class="flex items-center justify-between px-6 py-3">
        
        <div class="col-auto">
            <div class="flex flex-wrap items-center gap-[16px]">
                <button type="button" class="sidebar-toggle text-2xl text-neutral-600">
                    <iconify-icon icon="heroicons:bars-3-solid" class="icon non-active"></iconify-icon>
                    <iconify-icon icon="iconoir:arrow-right" class="icon active"></iconify-icon>
                </button>
                
                <button type="button" class="sidebar-mobile-toggle d-flex !leading-[0] text-2xl lg:hidden">
                    <iconify-icon icon="heroicons:bars-3-solid" class="icon !text-[30px]"></iconify-icon>
                </button>

                <a href="index.php" class="hidden sm:flex items-center gap-2 text-primary-600 font-bold text-sm hover:underline">
                    <iconify-icon icon="solar:alt-arrow-left-bold"></iconify-icon>
                    Back to Site
                </a>
            </div>
        </div>

        <div class="col-auto">
            <div class="flex flex-wrap items-center gap-3">
                
                <button type="button" id="theme-toggle" class="w-10 h-10 bg-neutral-100 dark:bg-neutral-700 rounded-full flex justify-center items-center">
                    <span id="theme-toggle-dark-icon" class="hidden"><i class="ri-sun-line"></i></span>
                    <span id="theme-toggle-light-icon" class="hidden"><i class="ri-moon-line"></i></span>
                </button>

                <div class="dropdown">
                    <button data-dropdown-toggle="dropdownProfile" class="flex items-center gap-3 rounded-full" type="button">
                        <img src="<?= $profile_img ?>" alt="users" class="w-10 h-10 object-cover rounded-full border-2 border-primary-50">
                        <div class="text-start hidden sm:block">
                            <h6 class="text-sm font-bold text-neutral-800 dark:text-white mb-0"><?= htmlspecialchars($users['name']); ?></h6>
                            <span class="text-[10px] text-neutral-500 uppercase"><?= $_SESSION['users_role']; ?></span>
                        </div>
                    </button>

                    <div id="dropdownProfile" class="z-10 hidden bg-white dark:bg-neutral-700 rounded-lg shadow-lg dropdown-menu-sm p-3 w-48">
                        <div class="py-2 px-3 rounded-lg bg-primary-50 dark:bg-primary-600/25 mb-2">
                            <h6 class="text-sm text-neutral-900 dark:text-white font-semibold mb-0"><?= htmlspecialchars($users['name']); ?></h6>
                            <span class="text-xs text-neutral-500 italic"><?= $_SESSION['users_role']; ?></span>
                        </div>

                        <ul class="flex flex-col gap-1">
                            <li>
                                <?php 
                                    $dashLink = ($_SESSION['users_role'] === 'admin') ? 'dashboard.php' : 'users-profile.php';
                                ?>
                                <a class="text-neutral-600 dark:text-neutral-200 py-2 hover:text-primary-600 flex items-center gap-3 text-sm" href="<?= $dashLink ?>">
                                    <iconify-icon icon="solar:users-linear" class="text-lg"></iconify-icon> My Profile
                                </a>
                            </li>
                            <li>
                                <a class="text-neutral-600 dark:text-neutral-200 py-2 hover:text-primary-600 flex items-center gap-3 text-sm" href="index.php">
                                    <iconify-icon icon="solar:shop-outline" class="text-lg"></iconify-icon> Shop Home
                                </a>
                            </li>
                            <li class="border-t border-neutral-100 dark:border-neutral-600 mt-2 pt-2">
                                <a class="text-danger-600 py-2 hover:text-danger-700 flex items-center gap-3 text-sm font-bold" href="logout.php">
                                    <iconify-icon icon="lucide:power" class="text-lg"></iconify-icon> Log Out
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>
                </div>
        </div>
    </div>
</div>

    </div>
</header>