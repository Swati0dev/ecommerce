<script src="assets/js/lib/jquery-3.7.1.min.js"></script>
<script src="assets/js/lib/bootstrap.bundle.min.js"></script>

<script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>

<script src="assets/js/app.js"></script>

<script>
    // Custom Active Link Highlight Logic
    $(document).ready(function() {
        let currentPath = window.location.pathname.split("/").pop();
        $('.sidebar-menu a').each(function() {
            if ($(this).attr('href') === currentPath) {
                $(this).closest('li').addClass('active');
                // Agar dropdown ke andar hai toh dropdown kholo
                $(this).closest('.sidebar-submenu').show();
                $(this).closest('.dropdown').addClass('open');
            }
        });
    });
</script>