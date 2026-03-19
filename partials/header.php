<?php
// Database se settings fetch karna
$site_logo  = getSetting('site_logo', $pdo); 
$site_title = getSetting('site_title', $pdo);

// Users Profile Image Logic
$profile_img = "assets/uploads/users/default-user.php"; 
if(isset($_SESSION['users_id'])) {
    $stmt_u = $pdo->prepare("SELECT image FROM users_new WHERE id = ?");
    $stmt_u->execute([$_SESSION['users_id']]);
    $u_img = $stmt_u->fetchColumn();
    if($u_img && file_exists("assets/uploads/users/".$u_img)) {
        $profile_img = "assets/uploads/users/".$u_img;
    } else {
        $profile_img = "assets/uploads/users/default-user.png";
    }
}
?>

<header style="background: white; position: sticky; top: 0; z-index: 1000; border-bottom: 1px solid #e5e7eb; padding: 10px 40px;">
    <div style=" margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 20px;">
        
        <div style="flex-shrink: 0;">
            <a href="index.php" style="text-decoration: none;">
                <?php if ($site_logo): ?>
                    <img src="assets/uploads/<?= htmlspecialchars($site_logo) ?>" 
                         alt="<?= htmlspecialchars($site_title) ?>" 
                         style="height: 35px; width: auto; display: block; object-fit: contain;">
                <?php else: ?>
                    <span style="font-weight: bold; font-size: 20px; color: #db2777;"><?= htmlspecialchars($site_title) ?></span>
                <?php endif; ?>
            </a>
        </div>

        <div style="flex-grow: 1; max-width: 500px; position: relative;">
            <form action="index.php" method="GET" style="margin: 0;">
                <input type="text" name="q" placeholder="Search for products..." 
                       value="<?= htmlspecialchars($_GET['q'] ?? '') ?>"
                       style="width: 100%; background: #f3f4f6; border: none; border-radius: 4px; padding: 8px 15px 8px 35px; font-size: 13px; outline: none;">
                <iconify-icon icon="solar:magnifer-linear" style="position: absolute; left: 10px; top: 50%; transform: translateY(-50%); color: #9ca3af; font-size: 18px;"></iconify-icon>
            </form>
        </div>

        <div style="display: flex; align-items: center; gap: 25px;">
            
            <div style="text-align: center; cursor: pointer;">
                <?php if(isset($_SESSION['users_id'])): ?>
                    <?php $dashPath = ($_SESSION['users_role'] === 'admin') ? 'dashboard.php' : 'users-profile.php'; ?>
                    <a href="<?= $dashPath ?>" style="text-decoration: none; color: #374151; display: flex; flex-direction: column; align-items: center;">
                        
                        <div style="width: 28px; height: 28px; border-radius: 50%; overflow: hidden; border: 1px solid #d1d5db; background: #eee;">
                            <img src="<?= $profile_img ?>" style="width: 100%; height: 100%; object-fit: cover; display: block;">
                        </div>
                        
                        <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; margin-top: 4px;">Profile</span>
                    </a>
                <?php else: ?>
                    <a href="sign-in.php" style="text-decoration: none; color: #374151; display: flex; flex-direction: column; align-items: center;">
                        <iconify-icon icon="solar:user-linear" style="font-size: 22px;"></iconify-icon>
                        <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; margin-top: 2px;">Login</span>
                    </a>
                <?php endif; ?>
            </div>

            <a href="wishlist.php" style="text-decoration: none; color: #374151; display: flex; flex-direction: column; align-items: center;">
                <iconify-icon icon="solar:heart-linear" style="font-size: 22px;"></iconify-icon>
                <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; margin-top: 2px;">Wishlist</span>
            </a>

            <a href="cart/index.php" style="text-decoration: none; color: #374151; display: flex; flex-direction: column; align-items: center; position: relative;">
                <iconify-icon icon="solar:bag-linear" style="font-size: 22px;"></iconify-icon>
                <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; margin-top: 2px;">Bag</span>
                <?php if(isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
                    <span style="position: absolute; top: -5px; right: -5px; background: #db2777; color: white; font-size: 9px; padding: 2px 5px; border-radius: 10px; font-weight: bold; border: 1px solid white;">
                        <?= count($_SESSION['cart']) ?>
                    </span>
                <?php endif; ?>
            </a>

        </div>
    </div>
</header>

 <!-- phele ka code for header -->

 <!-- <header class="site-header">
    <div class="logo-area"> -->

        <!-- <?php
            $site_logo  = getSetting('site_logo', $pdo);
            $site_title = getSetting('site_title', $pdo);
        ?> -->

        <!-- <?php if ($site_logo): ?>
            <img 
                src="assets/uploads/<?= e($site_logo) ?>" 
                class="site-logo"
                alt="Site Logo">
        <?php endif; ?> -->
  
      <!-- <div class="navbar-header border-b border-neutral-200 dark:border-neutral-600 bg-white dark:bg-neutral-800">
    <div class="flex items-center justify-between px-6 py-3">
        
        <div class="col-auto">
            <div class="flex flex-wrap items-center gap-[16px]">
                <button type="button" class="sidebar-toggle text-2xl text-neutral-600">
                    <iconify-icon icon="heroicons:bars-3-solid" class="icon non-active"></iconify-icon>
                    <iconify-icon icon="iconoir:arrow-right" class="icon active"></iconify-icon>
                </button>
                 -->
                <!-- <button type="button" class="sidebar-mobile-toggle d-flex !leading-[0] text-2xl lg:hidden">
                    <iconify-icon icon="heroicons:bars-3-solid" class="icon !text-[30px]"></iconify-icon>
                </button>

                <a href="index.php" class="hidden sm:flex items-center gap-2 text-primary-600 font-bold text-sm hover:underline">
                    <iconify-icon icon="solar:alt-arrow-left-bold"></iconify-icon>
                    Back to Site
                </a>
            </div>
        </div> -->

        <!-- <div class="col-auto">
            <div class="flex flex-wrap items-center gap-3">
                
                <button type="button" id="theme-toggle" class="w-10 h-10 bg-neutral-100 dark:bg-neutral-700 rounded-full flex justify-center items-center">
                    <span id="theme-toggle-dark-icon" class="hidden"><i class="ri-sun-line"></i></span>
                    <span id="theme-toggle-light-icon" class="hidden"><i class="ri-moon-line"></i></span>
                </button> -->

                <!-- <div class="dropdown">
                    <button data-dropdown-toggle="dropdownProfile" class="flex items-center gap-3 rounded-full" type="button">
                        <img src="<?= $profile_img ?>" alt="users" class="w-10 h-10 object-cover rounded-full border-2 border-primary-50">
                        <div class="text-start hidden sm:block">
                            <h6 class="text-sm font-bold text-neutral-800 dark:text-white mb-0"><?= htmlspecialchars($users['name']); ?></h6>
                            <span class="text-[10px] text-neutral-500 uppercase"><?= $_SESSION['users_role']; ?></span>
                        </div>
                    </button> -->

                    <!-- <div id="dropdownProfile" class="z-10 hidden bg-white dark:bg-neutral-700 rounded-lg shadow-lg dropdown-menu-sm p-3 w-48">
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
                                <a class="text-neutral-600 dark:text-neutral-200 py-2 hover:text-primary-600 flex items-center gap-3 text-sm" href="index.php"> -->
                                    <!-- <iconify-icon icon="solar:shop-outline" class="text-lg"></iconify-icon> Shop Home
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
</div> -->

    <!-- </div> -->
</header>