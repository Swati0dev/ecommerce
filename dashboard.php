<?php
// 1. Load the Brain
require 'include/load.php';

// 2. Security Check
checkLogin();

// 3. Load UI
include 'partials/head.php';
include 'partials/header.php';
?>


<div class="admin-wrapper">

    <?php include 'partials/sidebar.php'; ?>

    

</div>

<?php include 'partials/footer.php'; ?>

