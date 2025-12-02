<?php
include_once('../_headerdokter.php');

// Koneksi ke database
$conn = mysqli_connect("localhost", "root", "", "rumahsakit");

// Periksa koneksi
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Query untuk mendapatkan nomor pasien terakhir
$query = "SELECT nomor_identitas FROM tb_pasien ORDER BY nomor_identitas DESC LIMIT 1";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);

// Tentukan nomor pasien baru
if ($row) {
    $last_id = $row['nomor_identitas'];
    $new_id = $last_id + 1;
} else {
    $new_id = 1; // Jika belum ada pasien, mulai dari 1
}

mysqli_close($conn);
?>

<div class="box">
	<h1>Pasien</h1>
	<a href="#menu-toggle" class="btn btn-default" id="menu-toggle">Menu</a>
	<h4>
		<small>Tambah Data Pasien</small>
		<div class="pull-right">
			<a href="datad.php" class="btn btn-warning btn-xs"><i class="glyphicon glyphicon-chevron-left"></i> Kembali</a>
		</div>
	</h4>
	<div class="row">
		<div class="col-lg-6 col-lg-offset-3">
			<form action="prosesd.php" method="post">
				<div class="form-group">
					<label for="identitas">Nomor Pasien</label>
					<input type="number" name="identitas" id="identitas" class="form-control" required="" value="<?= $new_id ?>" readonly>
				</div>
				<div class="form-group">
					<label for="nama">Nama Pasien</label>
					<input type="text" name="nama" id="nama" class="form-control" required="">
				</div>
				<div class="form-group">
					<label for="jk">Jenis Kelamin</label>
					<div>
						<label class="radio-inline">
							<input type="radio" name="jk" id="jk" value="L" required=""> Laki - laki
						</label>
						<label class="radio-inline">
							<input type="radio" name="jk" value="P"> Perempuan
						</label>
					</div>
					<div class="form-group">
					<label for="tgl">Tanggal Lahir</label>
					<input type="date" name="tgl_lahir" id="tgl_lahir" class="form-control" value="<?= date('Y-m-d') ?>" required="" autofocus="">
				</div>
				
				<div class="form-group">
					<label for="alamat">Alamat</label>
					<textarea name="alamat" id="alamat" class="form-control" required=""></textarea>
				</div>
				<div class="form-group">
					<label for="telp">No. Telepon</label>
					<input type="number" name="telp" id="telp" class="form-control" required="">
				</div>
				<div class="form-group">
					<input type="submit" name="add" value="Simpan" class="btn btn-success">
				</div>
			</form>
		</div>
	</div>
</div>

<?php include_once('../_footer.php'); ?>
