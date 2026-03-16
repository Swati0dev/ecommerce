<?php
require 'include/load.php';
checkLogin();

// Fetch current users data
$stmt = $pdo->prepare("SELECT * FROM users_new WHERE id = ?");
$stmt->execute([$_SESSION['users_id']]);
$users = $stmt->fetch();

// Profile Image Logic
$profile_img = (!empty($users['image']) && file_exists("assets/uploads/users/".$users['image'])) 
               ? "assets/uploads/users/".$users['image'] 
               : "assets/uploads/users/default-users.png";

$title = "My Profile";
include './partials/head.php';

// Check if we are in Edit Mode
$editMode = isset($_GET['edit']) && $_GET['edit'] == 'true';
?>

<div class="page-wrapper flex">
    <?php include './partials/sidebar_users.php'; ?>

    <main class="dashboard-main ms-[260px] flex-grow bg-slate-50 min-h-screen">
        <header class="bg-white border-b border-neutral-200 p-4 px-10 flex justify-between items-center sticky top-0 z-[99]">
            <h4 class="font-bold text-slate-800 text-lg text-capitalize">users Dashboard</h4>
            <div class="flex items-center gap-4">
                <a href="index.php" class="text-sm text-blue-600 font-bold hover:underline">
                    <iconify-icon icon="solar:alt-arrow-left-bold" class="align-middle"></iconify-icon> Back to Site
                </a>
                <img src="<?= $profile_img ?>" class="w-10 h-10 rounded-full object-cover border">
            </div>
        </header>

        <div class="p-10 max-w-5xl mx-auto">
            
            <?php if (!$editMode): ?>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-10 text-center">
                    <div class="relative inline-block mb-6">
                        <img src="<?= $profile_img ?>" class="w-40 h-40 rounded-full object-cover border-4 border-white shadow-md ring-1 ring-slate-100 mx-auto">
                    </div>
                    
                    <h2 class="text-3xl font-black text-slate-800 mb-1"><?= htmlspecialchars($users['name']) ?></h2>
                    <p class="text-slate-500 text-lg mb-6"><?= htmlspecialchars($users['email']) ?></p>
                    
                    <div class="flex justify-center gap-4">
                        <a href="users-profile.php?edit=true" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 hover:bg-blue-700 transition flex items-center gap-2">
                            <iconify-icon icon="solar:pen-new-square-bold"></iconify-icon>
                            Edit Profile
                        </a>
                    </div>
                </div>

            <?php else: ?>
                <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
                    <div class="p-6 border-b border-slate-50 flex justify-between items-center bg-slate-50/50">
                        <h5 class="font-bold text-slate-800">Update Profile Details</h5>
                        <a href="users-profile.php" class="text-slate-500 hover:text-slate-800 font-bold text-sm">Cancel</a>
                    </div>

                    <div class="p-10">
                        <form action="api/users/profile_actions.php" method="POST" enctype="multipart/form-data" class="grid md:grid-cols-2 gap-8">
                            
                            <div class="space-y-4">
                                <label class="block text-xs font-black uppercase text-slate-400 tracking-wider">Profile Photo</label>
                                <div class="flex items-center gap-6 p-4 border border-dashed border-slate-200 rounded-2xl">
                                    <img src="<?= $profile_img ?>" class="w-20 h-20 rounded-full object-cover border">
                                    <div class="flex flex-col gap-2">
                                        <input type="file" name="profile_img" class="text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:bg-blue-50 file:text-blue-700 font-medium">
                                        <?php if(!empty($users['image'])): ?>
                                            <button type="submit" name="remove_image" class="text-red-600 text-xs font-bold text-left hover:underline">Remove Photo</button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div>
                                    <label class="block text-xs font-black uppercase text-slate-400 tracking-wider mb-2">Full Name</label>
                                    <input type="text" name="name" value="<?= htmlspecialchars($users['name']) ?>" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition outline-none">
                                </div>
                                
                                <div>
                                    <label class="block text-xs font-black uppercase text-slate-400 tracking-wider mb-2">Email Address</label>
                                    <input type="email" name="email" value="<?= htmlspecialchars($users['email']) ?>" required class="w-full p-4 bg-slate-50 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500/20 focus:border-blue-500 transition outline-none">
                                </div>

                                <button type="submit" name="update_profile" class="w-full bg-blue-600 text-white p-4 rounded-xl font-bold shadow-xl shadow-blue-200 hover:bg-blue-700 transition">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </main>
</div>

<?php include './partials/footer.php'; ?>