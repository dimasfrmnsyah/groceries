<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb left">
            <li class="active"><i class="fa fa-user-secret"></i> List Jenis </li>  
        </ol> 
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-red">
                    <div class="box-header with-border">
                        <h3 class="box-title">Daftar Jenis</h3>
                        <div class="box-tools pull-right">
                            <a class="btn btn-sm btn-primary" href="<?php echo site_url('admin/master/kelola_jenis/tambah'); ?>"><i class="fa fa-plus"></i> Tambah Jenis</a>
                        </div><!-- /.box-tools -->
                    </div><!-- /.box-header -->
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="table-regular" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Jenis</th>
                                        <th>Keterangan</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $res) { ?>
                                    <tr>
                                        <td><?php echo $res->nama_jenis; ?></td>
                                        <td><?php echo $res->keterangan; ?></td>
                                        <td>
                                            <a href="<?php echo site_url('admin/master/kelola_jenis/edit/' . $res->id_jenis); ?>" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i> edit</a>
                                            <a href="<?php echo site_url('admin/master/kelola_jenis/hapus/' . $res->id_jenis); ?>" class="btn btn-danger btn-xs btn_hapus"><i class="fa fa-trash"></i> hapus</a>
                                        </td>
                                    </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div><!-- end table-responsive -->
                    </div><!-- /.box-body -->
                    <div class="box-footer"> 
                    </div><!-- box-footer -->
                </div><!-- /.box -->
            </div><!-- /.col -->
        </div><!-- /.row -->
    </section><!-- /.content -->
</div><!-- /.content-wrapper -->

<script type="text/javascript">
    $('#table-regular').on('click', '.btn_hapus', function() {
        // Add your delete functionality here
    });
</script>
