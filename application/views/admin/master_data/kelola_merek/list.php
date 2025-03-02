<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
        <ol class="breadcrumb left">
            <li class="active"><i class="fa fa-user-secret"></i> List Merek </li>  
        </ol> 
    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-red">
                    <div class="box-header with-border">
                        <h3 class="box-title">Daftar Merek</h3>
                        <div class="box-tools pull-right">
                            <a class="btn btn-sm btn-primary" href="<?php echo site_url('admin/master/kelola_merek/tambah'); ?>"><i class="fa fa-plus"></i> Tambah Merek</a>
                        </div>
                    </div>
                    <div class="box-body">
                        <div class="table-responsive">
                            <table id="table-regular" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Nama Merek</th>
                                        <th>Keterangan</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($result as $res) { ?>
                                        <tr>
                                            <td><?php echo $res->nama_merek; ?></td>
                                            <td><?php echo $res->keterangan; ?></td>
                                            <td>
                                                <a href="<?php echo site_url('admin/master/kelola_merek/edit/' . $res->id_merek); ?>" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i> Edit</a>
                                                <a href="<?php echo site_url('admin/master/kelola_merek/hapus/' . $res->id_merek); ?>" class="btn btn-danger btn-xs btn_hapus"><i class="fa fa-trash"></i> Hapus</a>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="box-footer"></div>
                </div>
            </div>
        </div>
    </section>
</div>

<script type="text/javascript">
    $('#table-regular').on('click', '.btn_hapus', function() {
        // Add your delete logic here
    });
</script>
