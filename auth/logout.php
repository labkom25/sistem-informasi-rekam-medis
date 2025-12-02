<?php

require_once "../_config/config.php";

// Check if logout confirmation is requested
if (isset($_GET['confirm']) && $_GET['confirm'] == 'yes') {
    unset($_SESSION['user']);
    echo "<script>window.location='" . base_url('auth/login.php') . "'</script>";
    exit();
}

// If logout is clicked, show a confirmation prompt
echo "<script>
    var confirmation = confirm('Apakah Anda yakin ingin logout?');
    if (confirmation) {
        window.location.href = '" . $_SERVER['PHP_SELF'] . "?confirm=yes';
    } else {
        window.location.href = '" . base_url('index.php') . "'; // Redirect to dashboard or previous page
    }
</script>";
?>
