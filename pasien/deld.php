<?php
require_once "../_config/config.php";

// Validasi input ID
$id_pasien = isset($_GET['id']) ? mysqli_real_escape_string($con, $_GET['id']) : '';

if (!empty($id_pasien)) {
    // Hapus rekam medis terkait terlebih dahulu
    $query_rekammedis = "DELETE FROM tb_rekammedis WHERE id_pasien = ?";
    $stmt_rekammedis = mysqli_prepare($con, $query_rekammedis);
    mysqli_stmt_bind_param($stmt_rekammedis, 's', $id_pasien);

    if (mysqli_stmt_execute($stmt_rekammedis)) {
        // Hapus pasien setelah rekam medis dihapus
        $query_pasien = "DELETE FROM tb_pasien WHERE id_pasien = ?";
        $stmt_pasien = mysqli_prepare($con, $query_pasien);
        mysqli_stmt_bind_param($stmt_pasien, 's', $id_pasien);

        if (mysqli_stmt_execute($stmt_pasien)) {
            echo "<script>alert('Data berhasil dihapus'); window.location='datad.php';</script>";
        } else {
            echo "<script>alert('Gagal menghapus data pasien'); window.location='datad.php';</script>";
        }

        mysqli_stmt_close($stmt_pasien);
    } else {
        echo "<script>alert('Gagal menghapus rekam medis'); window.location='datad.php';</script>";
    }

    mysqli_stmt_close($stmt_rekammedis);
} else {
    echo "<script>alert('ID pasien tidak valid'); window.location='datad.php';</script>";
}

mysqli_close($con);
?>
