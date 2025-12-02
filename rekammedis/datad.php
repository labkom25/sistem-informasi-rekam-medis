<?php include_once('../_headerdokter.php'); ?>

<div class="container-fluid">
    <div class="box shadow-lg p-4 rounded">
        <h1 class="text-center text-primary">Data Rekam Medis</h1>
        <a href="#menu-toggle" class="btn btn-dark" id="menu-toggle"><i class="glyphicon glyphicon-menu-hamburger"></i> Menu</a>

        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="text-muted">
                    <small>Daftar Rekam Medis</small>
                </h4>
                <div class="btn-group" role="group" aria-label="Actions" style="margin-bottom: 10px;">
                    <a href="" class="btn btn-light btn-xs" title="Refresh Data"><i class="glyphicon glyphicon-refresh"></i></a>
                    <a href="addd.php" class="btn btn-success btn-xs" title="Tambah Rekam Medis"><i class="glyphicon glyphicon-plus"></i> Tambah Rekam Medis</a>
                </div>
            </div>
        </div>

        <!-- Form for Search -->
        <form method="get" class="mt-4">
            <div class="form-row justify-content-start">
                <div class="col-md-2">
                    <input type="text" name="search" class="form-control" placeholder="Cari Rekam Medis" value="<?= isset($_GET['search']) ? $_GET['search'] : '' ?>">
                </div>
                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </div>
            </div>
        </form>

        <!-- Tombol Cetak Semua Data -->
        <div class="mt-4 text-right">
            <a href="?print=all" class="btn btn-primary">
                <i class="glyphicon glyphicon-print"></i> Cetak Semua Data
            </a>
        </div>

        <?php
        $id_rm = isset($_GET['id']) ? $_GET['id'] : '';
        $print_all = isset($_GET['print']) ? $_GET['print'] : '';
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $query = "SELECT * FROM tb_rekammedis
            INNER JOIN tb_poliklinik ON tb_rekammedis.id_poli = tb_poliklinik.id_poli
            INNER JOIN tb_pasien ON tb_rekammedis.id_pasien = tb_pasien.id_pasien
            INNER JOIN tb_dokter ON tb_rekammedis.id_dokter = tb_dokter.id_dokter";

        if (!empty($id_rm)) {
            $query .= " WHERE tb_rekammedis.id_rm = '$id_rm'";
        } elseif (!empty($search)) {
            $query .= " WHERE tb_pasien.nama_pasien LIKE '%$search%' OR tb_rekammedis.diagnosa LIKE '%$search%'";
        }

        $query .= " ORDER BY tgl_periksa DESC";
        $sql_rm = mysqli_query($con, $query) or die(mysqli_error($con));
        ?>

        <form method="post" name="proses" class="mt-4">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover table-sm" id="rekammedis">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>ID Rekam Medis</th>
                            <th>Tanggal Periksa</th>
                            <th>Poli</th>
                            <th>Nama Pasien</th>
                            <th>Keluhan</th>
                            <th>Nama Dokter</th>
                            <th>Diagnosa</th>
                            <th class="no-print"><i class="glyphicon glyphicon-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        while ($data = mysqli_fetch_array($sql_rm)) {
                        ?>
                            <tr>
                                <td><?= $data['id_rm']; ?></td>
                                <td><?= tgl_indo($data['tgl_periksa']); ?></td>
                                <td><?= $data['nama_poli'] ?></td>
                                <td><?= $data['nama_pasien'] ?></td>
                                <td><?= $data['keluhan'] ?></td>
                                <td><?= $data['nama_dokter'] ?></td>
                                <td><?= $data['diagnosa'] ?></td>
                                <td class="text-center no-print">
                                    <a href="edit.php?id=<?= $data['id_rm'] ?>" class="btn btn-warning btn-xs" title="Edit Rekam Medis">
                                        <i class="glyphicon glyphicon-edit"></i>
                                    </a>
                                    <a href="del.php?id=<?= $data['id_rm']; ?>" class="btn btn-danger btn-xs" onclick="return confirm('Yakin menghapus data?')" title="Hapus Rekam Medis">
                                        <i class="glyphicon glyphicon-trash"></i>
                                    </a>
                                    <a href="?id=<?= $data['id_rm']; ?>" class="btn btn-secondary btn-xs" title="Cetak Data Ini">
                                        <i class="glyphicon glyphicon-print"></i> Cetak
                                    </a>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>

        <!-- Tombol Cetak untuk Satu Data atau Semua Data -->
        <div class="mt-4 text-right">
            <?php if (!empty($id_rm) || $print_all == 'all') { ?>
                <button onclick="window.print();" class="btn btn-primary">
                    <i class="glyphicon glyphicon-print"></i> Cetak Data
                </button>
            <?php } ?>
        </div>
    </div> 

    <!-- Style Cetak -->
    <style>
        @media print {
            .btn, a, nav, footer, #menu-toggle, .no-print, .form-row, h4 { 
                display: none !important; 
            }
            table {
                width: 100%;
                border-collapse: collapse;
            }
            table th, table td {
                border: 1px solid #000;
                padding: 8px;
                text-align: left;
            }
        }
    </style>

</div>

<script>
    window.onbeforeprint = function() {
        document.title = '  .';  // Modify this as needed
    };

    window.onafterprint = function() {
        document.title = 'Aplikasi Rumah Sakit';  // Original title
    };
</script>

<?php include_once('../_footer.php'); ?>
