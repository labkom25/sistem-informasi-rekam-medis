<?php include_once('../_header.php'); ?>

<div class="container-fluid">
    <div class="box shadow-lg p-4 rounded">
        <h1 class="text-center text-primary">Data Poliklinik</h1>
        <a href="#menu-toggle" class="btn btn-dark" id="menu-toggle"><i class="glyphicon glyphicon-menu-hamburger"></i> Menu</a>

        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="text-muted">
                    <small>Daftar Poliklinik</small>
                </h4>
                <div class="btn-group" role="group" aria-label="Actions">
                    <a href="" class="btn btn-light btn-xs" title="Refresh Data"><i class="glyphicon glyphicon-refresh"></i></a>
                    <a href="generate.php" class="btn btn-success btn-xs" title="Tambah Poliklinik"><i class="glyphicon glyphicon-plus"></i> Tambah Poli</a>
                </div>
            </div>
        </div>

        <form method="post" name="proses">
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-striped table-hover table-sm">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No.</th>
                            <th>Nama Poli</th>
                            <th>Lokasi</th>
                            <th>
                                <center>
                                    <input type="checkbox" id="select_all" value="">
                                </center>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $no = 1;
                            $sql_poli = mysqli_query($con, "SELECT * FROM tb_poliklinik ORDER BY nama_poli ASC") or die(mysqli_error($con));
                            if(mysqli_num_rows($sql_poli) > 0){
                                while($data = mysqli_fetch_array($sql_poli)){ ?>
                                    <tr>
                                        <td><?= $no++; ?>.</td>
                                        <td><?= $data['nama_poli']; ?></td>
                                        <td><?= $data['lokasi']; ?></td>
                                        <td align="center">
                                            <input type="checkbox" name="checked[]" class="check" value="<?= $data['id_poli']; ?>">
                                        </td>
                                    </tr>
                                <?php
                                }
                            } else {
                                echo "<tr><td colspan=\"4\" align=\"center\">Data tidak ditemukan</td></tr>";
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>

        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-warning btn-sm" onclick="edit()"><i class="glyphicon glyphicon-edit"></i> Edit</button>
            <button class="btn btn-danger btn-sm" onclick="hapus()"><i class="glyphicon glyphicon-trash"></i> Hapus</button>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('#select_all').on('click', function(){
            if(this.checked){
                $('.check').each(function(){
                    this.checked = true;
                });
            } else {
                $('.check').each(function(){
                    this.checked = false;
                });
            }
        });

        $('.check').on('click', function(){
            if($('.check:checked').length == $('.check').length){
                $('#select_all').prop('checked', true);
            } else {
                $('#select_all').prop('checked', false);
            }
        });
    });

    function edit(){
        document.proses.action = 'edit.php';
        document.proses.submit();
    }

    function hapus(){
        var conf = confirm('Yakin akan menghapus data?');
        if(conf){
            document.proses.action = 'del.php';
            document.proses.submit();
        }
    }
</script>

<?php include_once('../_footer.php'); ?>
