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
    <title>Login - Rumah Sakit</title>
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

        @media (max-width: 768px) {
            body {
                background-position: top; /* Sesuaikan posisi gambar untuk perangkat kecil */
            }
        }

        .input-group {
            width: 100%; /* Pastikan ukuran input konsisten */
            max-width: 250px; /* Batas lebar input */
            margin: auto; /* Pusatkan elemen */
            margin-top: 10px;
        }

        .form-group {
            margin-bottom: 15px; /* Konsistensi antar elemen */
        }

        .btn-group {
            display: flex;
            justify-content: center; /* Ratakan tombol di tengah */
            gap: 10px; /* Jarak antar tombol */
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div id="wrapper">
        <div class="container">
            <div align="center" style="margin-top: 150px;">
                <?php
                if (isset($_POST['login'])) {
                    $user = trim(mysqli_real_escape_string($con, $_POST['user']));
                    $pass = sha1(trim(mysqli_real_escape_string($con, $_POST['pass'])));

                    $sql_login = mysqli_query($con, "SELECT * FROM tb_user WHERE username = '$user' AND password = '$pass'") or die(mysqli_error($con));
                    if (mysqli_num_rows($sql_login) > 0) {
                        $data = mysqli_fetch_assoc($sql_login);
                        $_SESSION['user'] = $user;
                        $_SESSION['level'] = $data['level'];

                        // Redirect berdasarkan level
                        if ($data['level'] == 1) {
                            echo "<script>window.location='" . base_url('index.php') . "'</script>";
                        } elseif ($data['level'] == 2) {
                            echo "<script>window.location='" . base_url('indexdokter.php') . "'</script>";
                        } else {
                            echo "<script>alert('Level tidak dikenali!');</script>";
                        }
                    } else { ?>
                        <div class="row">
                            <div class="col-lg-6 col-lg-offset-3">
                                <div class="alert alert-danger alert-dismissable" role="alert">
                                    <a href="#" class="close" data-dismiss="alert" aria-label="close">&times;</a>
                                    <span class="glyphicon glyphicon-exclamation-sign" aria-hidden="true"></span>
                                    <strong>Login gagal!</strong> Username / Password salah
                                </div>
                            </div>
                        </div>
                <?php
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
                            <input type="text" id="username" name="user" class="form-control" placeholder="Username" required autofocus>
                        </div>
                    </div>
                    <br>
                    <div class="form-group">
                        <div class="input-group">
                            <span class="input-group-addon"><i class="glyphicon glyphicon-lock"></i></span>
                            <input type="password" id="password" name="pass" class="form-control" placeholder="Password" required>
                        </div>
                    </div>
                    <br>
                    <div class="btn-group">
                        <input type="submit" name="login" class="btn btn-primary" value="Login">
                        <a href="register.php" class="btn btn-success">Register</a>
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
