<?php include_once('../_headerdokter.php'); ?>

<div class="row" style="display: flex; justify-content: center; align-items: center; height: 100vh; background-image: url('../gambar/mhsw.jpg'); background-size: cover; background-position: center; background-repeat: no-repeat;">
    <div class="col-lg-12" style="text-align: center; background-color: rgba(255, 255, 255, 0.8); padding: 20px; border-radius: 10px;">
        <h1>Poltekes KMC</h1>
        <p>Selamat datang <mark> <?= $_SESSION['user']; ?> </mark> di website KMC (Rekam Medis)</p>
        
        
    </div>
</div>

<?php include_once('../_footer.php'); ?>
