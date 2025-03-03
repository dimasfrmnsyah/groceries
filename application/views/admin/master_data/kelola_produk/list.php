<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb left">
            <li class="active"><i class="fa fa-user-secret"></i> List Produk </li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-red">
                    <div class="box-header with-border">
                        <h3 class="box-title">Daftar Produk</h3>
                        <div class="box-tools pull-right">
                            <!-- <a class="btn btn-sm btn-primary"
                               href="<?php echo site_url('admin/master/kelola_produk/tambah'); ?>">
                                <i class="fa fa-plus"></i> Tambah Produk
                            </a> -->
                            <form id="importForm" action="<?php echo site_url('admin/master/kelola_produk/upload_excel'); ?>" 
                                  method="post" enctype="multipart/form-data">
                                <input type="file" id="file_excel" name="file_excel" accept=".xlsx, .xls" style="display: none;" required>
                                <button type="button" class="btn btn-success" onclick="document.getElementById('file_excel').click();">
                                    <i class="fa fa-file-excel"></i> Pilih & Upload Excel
                                </button>
                            </form>
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="table-regular" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Kode Produk</th>
                                        <th>Nama Produk</th>
                                        <th>Jenis</th>
                                        <th>Merek</th>
                                        <th>Satuan</th>
                                        <th>Keterangan</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $res) { ?>
                                        <tr>
                                            <td><?php echo $res->kode; ?></td>
                                            <td><?php echo $res->nama_produk; ?></td>
                                            <td><?php echo $res->nama_jenis; ?></td>
                                            <td><?php echo $res->nama_merek; ?></td>
                                            <td><?php echo $res->nama_satuan; ?></td>
                                            <td><?php echo $res->keterangan; ?></td>
                                            <td>
                                                <a href="<?php echo site_url('admin/master/kelola_produk/edit/' . $res->id_produk); ?>"
                                                   class="btn btn-info btn-xs"><i class="fa fa-pencil"></i> Edit</a>
                                                <a href="<?php echo site_url('admin/master/kelola_produk/delete/' . $res->id_produk); ?>"
                                                   class="btn btn-danger btn_hapus btn-xs"><i class="fa fa-trash"></i> Hapus</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div><!-- end table responsive -->
                    </div><!-- /.box-body -->
                    <div class="box-footer"></div><!-- box-footer -->
                </div><!-- /.box -->
            </div><!-- /.col -->
        </div><!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $this->load->view('admin/layout/footer'); ?>

<script type="text/javascript">
    $(document).ready(function () {
        // Pastikan tabel ada sebelum event listener dipasang
        if ($("#table-regular").length) {
            $("#table-regular").on("click", ".btn_hapus", function () {
                return confirm("Apakah Anda yakin ingin menghapus?");
            });
        } else {
            console.error("Tabel tidak ditemukan!");
        }

        // Pastikan elemen file input ada sebelum event listener dipasang
        if ($("#file_excel").length) {
            $("#file_excel").on("change", function () {
                console.log("File dipilih, form akan dikirim...");
                $("#importForm").submit();
            });
        } else {
            console.error("Elemen file_excel tidak ditemukan!");
        }
    });
</script>
