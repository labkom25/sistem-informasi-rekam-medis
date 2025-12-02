<?php
require_once"_config/config.php";


if (!isset($_SESSION['user']) || $_SESSION['level'] != 1) {
    echo "<script>window.location='".base_url('dashboard')."'</script>";
}


if(isset($_SESSION['user'])){
    echo "<script>window.location='".base_url('dashboard')."'</script>";
}
else{
	echo "<script>window.location='".base_url('auth/login.php')."'</script>";
}
?>

