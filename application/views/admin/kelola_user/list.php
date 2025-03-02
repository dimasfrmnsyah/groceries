<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb left">
            <li class="active"><i class="fa fa-user-secret"></i> List User </li>
        </ol>
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-red">
                    <div class="box-header with-border">
                        <h3 class="box-title">Daftar User</h3>
                        <div class="box-tools pull-right">
                            <a class="btn btn-sm btn-primary" href="<?php echo site_url('admin/kelola_user/tambah'); ?>"><i class="fa fa-plus"></i> Tambah Admin</a>
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="table-regular" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Nama Pengguna</th>
                                        <th>Email</th>
                                        <th>Hak Akses</th>
                                        <th>Toko</th>
                                        <th width="20%"></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $res) { ?>
                                        <tr>
                                            <td><?php echo $res->nama; ?></td>
                                            <td><?php echo $res->username; ?></td>
                                            <td><?php echo $res->email; ?></td>
                                            <td><?php echo get_hak_akses($res->hak_akses); ?></td>
                                            <td><?php echo $res->nama_toko; ?></td>
                                            <td>
                                                <?php if ($res->id_user !== "0"): ?>
                                                    <a href="<?php echo site_url('admin/kelola_user/edit/' . $res->id_user); ?>" class="btn btn-info"><i class="fa fa-pencil"></i></a>
                                                    <a href="<?php echo site_url('admin/kelola_user/delete/' . $res->id_user); ?>" class="btn btn-danger btn_hapus"><i class="fa fa-trash"></i></a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div><!-- end table responsive -->
                    </div><!-- /.box-body -->
                    <div class="box-footer">
                    </div><!-- box-footer -->
                </div><!-- /.box -->
            </div><!-- /.col -->
        </div><!-- /.row -->
    </section>
    <!-- /.content -->
</div>
<!-- /.content-wrapper -->

<?php $this->load->view('admin/layout/footer'); ?>

<script type="text/javascript">
    table_regular.on('click', '.btn_hapus', function () {
        return confirm('apakah anda yakin?');
    });
</script>