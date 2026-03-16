<?php
require 'include/load.php';
checkLogin();

// Default values set kar dete hain taaki crash na ho
$total_users = 0;
$total_sales = 0;

try {
    // 1. Total users Count
    $stmt = $pdo->query("SELECT COUNT(*) FROM users");
    $total_users = $stmt->fetchColumn();

    // 2. Total Sales Sum 
    $stmt_sales = $pdo->query("SELECT SUM(total_price) FROM orders WHERE status = 'completed'");
    $total_sales = $stmt_sales->fetchColumn() ?: 0;
} catch (PDOException $e) {
    error_log("Database Error: " . $e->getMessage());
}

$title = 'Admin Dashboard';
include './partials/head.php';
?>

<div class="page-wrapper flex">
    
    <aside class="sidebar-wrapper w-[260px] fixed top-0 start-0 h-screen bg-white border-e border-neutral-200 z-[999] overflow-y-auto">
        <div class="p-6">
            <div class="mb-10 text-center">
                <a href="dashboard.php">
                    <img src="assets/uploads/logo.png" alt="Logo" class="inline-block" style="max-width: 140px;">
                </a>
            </div>
            
            <nav class="sidebar-menu">
                <ul class="flex flex-col gap-2">
                    <li>
                        <a href="dashboard.php" class="flex items-center gap-3 p-3 rounded-lg bg-blue-600 text-white shadow-sm">
                            <iconify-icon icon="solar:home-2-bold" class="text-xl"></iconify-icon>
                            <span class="font-medium text-sm">Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="users/index.php" class="flex items-center gap-3 p-3 rounded-lg text-neutral-500 hover:bg-neutral-50 transition">
                            <iconify-icon icon="solar:users-group-two-rounded-bold" class="text-xl"></iconify-icon>
                            <span class="font-medium text-sm">Manage users</span>
                        </a>
                    </li>
                    <li>
                        <a href="orders/index.php" class="flex items-center gap-3 p-3 rounded-lg text-neutral-500 hover:bg-neutral-50 transition">
                            <iconify-icon icon="solar:cart-bold" class="text-xl"></iconify-icon>
                            <span class="font-medium text-sm">Manage Orders</span>
                        </a>
                    </li>
                    <li>
                        <a href="products/index.php" class="flex items-center gap-3 p-3 rounded-lg text-neutral-500 hover:bg-neutral-50 transition">
                            <iconify-icon icon="solar:box-bold" class="text-xl"></iconify-icon>
                            <span class="font-medium text-sm">Manage Products</span>
                        </a>
                    </li>
                    <li>
                        <a href="categories.php" class="flex items-center gap-3 p-3 rounded-lg text-neutral-500 hover:bg-neutral-50 transition">
                            <iconify-icon icon="solar:category-bold" class="text-xl"></iconify-icon>
                            <span class="font-medium text-sm">Manage Categories</span>
                        </a>
                    </li>
                    <li>
                        <a href="logout.php" class="flex items-center gap-3 p-3 rounded-lg text-red-600 hover:bg-red-50 transition">
                            <iconify-icon icon="solar:logout-3-bold" class="text-xl"></iconify-icon>
                            <span class="font-medium text-sm">Logout</span>
                        </a>    
                </ul>
            </nav>
        </div>
    </aside>

    <main class="dashboard-main ms-[260px] flex-grow bg-slate-50 min-h-screen">
        
        <header class="bg-white border-b border-neutral-200 p-4 sticky top-0 z-[99] flex justify-between items-center px-10">
            <h4 class="font-bold text-slate-800 text-lg">Admin Panel</h4>
            <div class="flex items-center gap-4">
                <div class="text-end">
                    <p class="text-xs font-bold text-slate-800 leading-none">Admin</p>
                    <span class="text-[10px] text-slate-500">Super Admin</span>
                </div>
                <img src="assets/uploads/users/users1.png" class="w-10 h-10 rounded-full border-2 border-slate-100" alt="Admin Image">
            </div>
        </header>

        <div class="p-10">
            <h5 class="mb-8 font-extrabold text-slate-800 text-2xl tracking-tight">Dashboard Overview</h5>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                
                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                            <iconify-icon icon="solar:users-bold"></iconify-icon>
                        </div>
                        <span class="text-green-600 text-xs font-bold bg-green-50 px-2 py-1 rounded-md">+200</span>
                    </div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-1">New users</p>
                    <h3 class="text-2xl font-black text-slate-800">15,000</h3>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center text-2xl">
                            <iconify-icon icon="solar:users-bold"></iconify-icon>
                        </div>
                        <span class="text-green-600 text-xs font-bold bg-green-50 px-2 py-1 rounded-md">Live</span>
                    </div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-1">Total users</p>
                    <h3 class="text-2xl font-black text-slate-800"><?php echo number_format($total_users); ?></h3>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <div class="flex justify-between items-center mb-4">
                        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-xl flex items-center justify-center text-2xl">
                            <iconify-icon icon="solar:cart-check-bold"></iconify-icon>
                        </div>
                        <span class="text-red-600 text-xs font-bold bg-red-50 px-2 py-1 rounded-md">Real-time</span>
                    </div>
                    <p class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-1">Total Sales</p>
                    <h3 class="text-2xl font-black text-slate-800">₹<?php echo number_format($total_sales, 2); ?></h3>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm">
                    <p class="text-slate-800 text-sm font-black mb-4">Revenue Growth</p>
                    <div id="revenue-chart" class="h-[50px] bg-slate-50 rounded-lg"></div>
                </div>

            </div>
        </div>
    </main>
</div>

<?php include './partials/footer.php'; ?>