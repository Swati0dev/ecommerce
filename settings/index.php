<?php
require '../include/load.php';
checkLogin(); // only logged-in admin can access
checkAdmin();
// Current settings fetch karo (form pre-fill ke liye)
$site_title     = getSetting('site_title', $pdo);
$contact_email  = getSetting('contact_email', $pdo);
$footer_text    = getSetting('footer_text', $pdo);
$site_logo      = getSetting('site_logo', $pdo);

include '../partials/head.php';
?>

<body>

<?php include '../partials/sidebar.php'; ?>

<div class="content">
    <h1>Site Settings</h1>

    <form action="../api/settings/update.php"
          method="POST"
          enctype="multipart/form-data">

        <!-- Site Title -->
        <label>Website Title</label><br>
        <input type="text" name="site_title"
               value="<?= e($site_title) ?>" required>
        <br><br>

        <!-- Contact Email -->
        <label>Contact Email</label><br>
        <input type="email" name="contact_email"
               value="<?= e($contact_email) ?>" required>
        <br><br>

        <!-- Footer Text -->
        <label>Footer Text</label><br>
        <input type="text" name="footer_text"
               value="<?= e($footer_text) ?>">
        <br><br>

        <!-- Current Logo -->
        <label>Current Logo</label><br>
        <?php if ($site_logo): ?>
            <img src="../assets/uploads/<?= e($site_logo) ?>" height="80">
        <?php else: ?>
            <p>No logo uploaded</p>
        <?php endif; ?>
        <br><br>

        <!-- Upload New Logo -->
        <label>Change Logo</label><br>
        <input type="file" name="site_logo" accept="image/*">
        <br><br>

        <button type="submit">Save Settings</button>
    </form>
</div>

</body>
