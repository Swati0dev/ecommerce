<?php
// Current page check karne ke liye logic (taaki active class dikh sake)
$current_page = basename($_SERVER['PHP_SELF']);
?>

<aside class="sidebar">
    <button type="button" class="sidebar-close-btn !mt-4">
        <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
    </button>
    <div>
        <a href="index.php" class="sidebar-logo">
            <img src="assets/uploads/logo.png" alt="site logo" class="light-logo" style="max-width: 120px;">
            <img src="assets/uploads/logo.png" alt="site logo" class="dark-logo" style="max-width: 120px;">
        </a>
    </div>
    <div class="sidebar-menu-area">
        <ul class="sidebar-menu" id="sidebar-menu">
            
            <li class="sidebar-menu-group-title">users Account</li>

            <li class="<?= ($current_page == 'users-profile.php') ? 'active-page' : '' ?>">
                <a href="users-profile.php">
                    <iconify-icon icon="solar:users-circle-outline" class="menu-icon"></iconify-icon>
                    <span>My Profile</span>
                </a>
            </li>

            <li>
                <a href="my-orders.php">
                    <iconify-icon icon="solar:bag-2-outline" class="menu-icon"></iconify-icon>
                    <span>My Orders</span>
                </a>
            </li>

            <li>
                <a href="wishlist.php">
                    <iconify-icon icon="solar:heart-outline" class="menu-icon"></iconify-icon>
                    <span>Wishlist</span>
                </a>
            </li>

            <li class="sidebar-menu-group-title">Shopping</li>

            <li>
                <a href="index.php">
                    <iconify-icon icon="solar:shop-outline" class="menu-icon"></iconify-icon>
                    <span>Back to Site</span>
                </a>
            </li>

            <li>
                <a href="logout.php" class="text-danger-600">
                    <iconify-icon icon="solar:logout-3-outline" class="menu-icon"></iconify-icon>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>
</aside>