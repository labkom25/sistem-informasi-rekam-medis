<?php include_once('../_header.php'); ?>

<div class="container-fluid">
    <div class="box shadow-lg p-4 rounded">
        <h1 class="text-center text-primary">Data Dokter</h1>
        <a href="#menu-toggle" class="btn btn-dark" id="menu-toggle"><i class="glyphicon glyphicon-menu-hamburger"></i> Menu</a>

        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="text-muted">
                    <small>Daftar Dokter</small>
                </h4>
                <div class="btn-group" role="group" aria-label="Actions">
                    <a href="" class="btn btn-light btn-xs" title="Refresh Data"><i class="glyphicon glyphicon-refresh"></i></a>
                    <a href="add.php" class="btn btn-success btn-xs" title="Tambah Dokter"><i class="glyphicon glyphicon-plus"></i> Tambah Dokter</a>
                </div>
            </div>
        </div>

        <form method="post" name="proses">
            <div class="table-responsive mt-4">
                <table class="table table-bordered table-striped table-hover table-sm" id="dokter">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>
                                <center>
                                    <input type="checkbox" id="select_all" value="">
                                </center>
                            </th>
                            <th>No.</th>
                            <th>Nama Dokter</th>
                            <th>Spesialis</th>
                            <th>Alamat</th>
                            <th>No. Telepon</th>
                            <th><i class="glyphicon glyphicon-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            $no = 1;
                            $sql_poli = mysqli_query($con, "SELECT * FROM tb_dokter") or die(mysqli_error($con));
                            while($data = mysqli_fetch_array($sql_poli)){ ?>
                                <tr>
                                    <td align="center">
                                        <input type="checkbox" name="checked[]" class="check" value="<?= $data['id_dokter']; ?>">
                                    </td>
                                    <td><?= $no++; ?>.</td>
                                    <td><?= $data['nama_dokter']; ?></td>
                                    <td><?= $data['spesialis']; ?></td>
                                    <td><?= $data['alamat']; ?></td>
                                    <td><?= $data['no_telp']; ?></td>
                                    <td align="center">
                                        <a href="edit.php?id=<?= $data['id_dokter']; ?>" class="btn btn-warning btn-xs rounded-circle" title="Edit"><i class="glyphicon glyphicon-edit"></i></a>
                                    </td>
                                </tr>
                            <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
        </form>

        <div class="d-flex justify-content-end mt-3">
            <button class="btn btn-danger btn-sm" onclick="hapus()"><i class="glyphicon glyphicon-trash"></i> Hapus</button>
        </div>
    </div>
</div>

<script>
    $(function(){
        $('#dokter').DataTable({
            columnDefs: [{
                "searchable": false,
                "orderable": false,
                "targets": [0, 6]
            }],
            "order": [1, "asc"]
        });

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

    function hapus(){
        var conf = confirm('Yakin akan menghapus data?');
        if(conf){
            document.proses.action = 'del.php';
            document.proses.submit();
        }
    };
</script>

<?php include_once('../_footer.php'); ?>
