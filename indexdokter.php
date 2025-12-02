<?php
require_once"_config/config.php";


if (!isset($_SESSION['user']) || $_SESSION['level'] != 2) {
    echo "<script>window.location='".base_url('dashboard/indexdokter.php')."'</script>";
}


if(isset($_SESSION['user'])){
    echo "<script>window.location='".base_url('dashboard/indexdokter.php')."'</script>";
}
else{
	echo "<script>window.location='".base_url('auth/login.php')."'</script>";
}
?>

