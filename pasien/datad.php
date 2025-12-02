<?php include_once('../_headerdokter.php'); ?>
<div class="container-fluid">
    <div class="box shadow-lg p-4 rounded">
        <h1 class="text-center text-primary">Data Pasien</h1>
        <a href="#menu-toggle" class="btn btn-dark" id="menu-toggle"><i class="glyphicon glyphicon-menu-hamburger"></i> Menu</a>
        
        <div class="mt-4">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="text-muted">
                    <small>Daftar Pasien</small>
                </h4>
                <div class="btn-group" role="group" aria-label="Actions">
                    <a href="" class="btn btn-light btn-xs" title="Refresh Data"><i class="glyphicon glyphicon-refresh"></i></a>
                    <a href="addd.php" class="btn btn-success btn-xs" title="Tambah Pasien"><i class="glyphicon glyphicon-plus"></i> Tambah Pasien</a>
                    <a href="importd.php" class="btn btn-info btn-xs" title="Import Data Pasien"><i class="glyphicon glyphicon-import"></i> Import Pasien</a>
                </div>
            </div>
        </div>

        <div class="table-responsive mt-4">
            <table class="table table-bordered table-striped table-hover table-sm" id="pasien">
                <thead class="bg-primary text-white">
                    <tr>
                        <th>Nomor Pasien</th>
                        <th>Nama Pasien</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
                        <th>No. Telepon</th>
                        <th><i class="glyphicon glyphicon-cog"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <!-- Data will be populated here by DataTables -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    $(document).ready(function(){
        $('#pasien').DataTable({
            "processing": true,
            "serverSide": true,
            "ajax": "pasien-data.php",
            "dom": 'Bfrtip',
            "buttons": [
                'copy',
                {
                    extend: 'excel',
                    messageTop: 'The information in this table is copyright to Sirius Cybernetics Corp.'
                },
                {
                    extend: 'csv'
                },
                {
                    extend: 'pdfHtml5',
                    download: 'open',
                    messageBottom: null
                }
            ],
            "columnDefs": [{
                "searchable": false,
                "orderable": false,
                "targets": 6,
                "render": function(data, type, row){
                    var btn = "<center><a href=\"editd.php?id="+data+"\" class=\"btn btn-warning btn-xs rounded-circle\" title=\"Edit\"><i class=\"glyphicon glyphicon-edit\"></i></a> <a href=\"deld.php?id="+data+"\" onclick=\"return confirm('Yakin menghapus data?');\" class=\"btn btn-danger btn-xs rounded-circle\" title=\"Hapus\"><i class=\"glyphicon glyphicon-trash\"></i></a></center>";
                    return btn;
                }
            }]
        });
    });
</script>

<?php include_once('../_footer.php'); ?>
