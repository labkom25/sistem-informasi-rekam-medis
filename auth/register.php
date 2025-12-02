<?php
require_once "../_config/config.php";

if (isset($_SESSION['user'])) {
    echo "<script>window.location='" . base_url() . "'</script>";
} else {
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="shortcut icon" type="image/x-icon" href="../gambar/kmc.png" />
    <title>Register - Rumah Sakit</title>
    <!-- Bootstrap Core CSS -->
    <link href="<?= base_url(); ?>/_assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url('../gambar/mhsw.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            min-height: 100vh; /* Pastikan gambar mencakup seluruh tinggi layar */
        }
        .input-group {
            width: 100%; /* Pastikan ukuran input konsisten */
            max-width: 250px; /* Batas lebar input */
            
            margin-top: 5px;
        }

        @media (max-width: 768px) {
            body {
                background-position: top; /* Sesuaikan posisi gambar untuk perangkat kecil */
            }
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <div class="container">
            <div align="center" style="margin-top: 150px;">
                <?php
                if (isset($_POST['register'])) {
                    $id_user = sha1(uniqid()); // Generate ID otomatis terenkripsi
                    $nama_user = trim(mysqli_real_escape_string($con, $_POST['nama_user']));
                    $username = trim(mysqli_real_escape_string($con, $_POST['username']));
                    $password = sha1(trim(mysqli_real_escape_string($con, $_POST['password'])));
                    $level = trim(mysqli_real_escape_string($con, $_POST['level']));

                    $sql_insert = mysqli_query($con, "INSERT INTO tb_user (id_user, nama_user, username, password, level) VALUES ('$id_user', '$nama_user', '$username', '$password', '$level')") or die(mysqli_error($con));

                    if ($sql_insert) {
                        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.php';</script>";
                    } else {
                        echo "<script>alert('Registrasi gagal!');</script>";
                    }
                }
                ?>

                <form action="" method="post" class="navbar-form">
                    <div class="logo-container" style="margin-bottom: 25px;">
                        <img src="../gambar/kmc.png" width="125px">
                    </div>

                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
                            <input type="text" name="nama_user" class="form-control" placeholder="Nama User" required>
                        </div>
                    </div>
                    <br>

                    <div class="form-group" >
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-envelope"></i></span>
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                    </div>
                    <br>

                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input type="password" name="password" class="form-control" placeholder="Password" required>
                        </div>
                    </div>
                    <br>

                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-tasks"></i></span>
                            <select name="level" class="form-control" required>
                                <option value="">Pilih Level</option>
                                <option value="1">Level 1 (Rekam Medis)</option>
                                <option value="2">Level 2 (Dokter)</option>
                            </select>
                        </div>
                    </div>
                    <br>

                    <div class="form-group">
                        <input type="submit" name="register" class="btn btn-success" value="Register" style="margin-top: 10px;">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="<?= base_url('_assets/js/jquery.js'); ?>"></script>
    <script src="<?= base_url('_assets/js/bootstrap.min.js'); ?>"></script>
</body>

</html>

<?php } ?>
