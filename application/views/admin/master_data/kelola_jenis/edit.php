    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            
            <ol class="breadcrumb left">
              <li><a href="<?php echo base_url('admin/master/kelola_jenis') ?>"><i class="fa fa-user-secret"></i> List Jenis</a></li> 
              <li class="active">Edit Jenis</li>
            </ol> 
             
        </section>

        <!-- Main content -->
        <section class="content">
        
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-red">
                        <div class="box-header with-border">
                            <h3 class="box-title">Edit Jenis</h3>
                        </div><!-- /.box-header -->
                        <form class="" action="<?php echo site_url('admin/master/kelola_jenis/edit/' . $id_jenis);  ?>" method="post"
                        <div class="box-body">
                          <div class="row">
                            <div class="col-md-5">

                              <div class="form-group <?php echo (form_error('nama_jenis')) ? 'has-error' : '';  ?>"
                                <label for="inputNama" class="control-label">Nama Jenis</label> 
                                <input class="form-control" type="text" name="nama_jenis" value="<?php echo set_value('nama_jenis', $jenis->nama_jenis); ?>">
                                <?php echo (form_error('nama_jenis')) ? '<span class="help-block">' . form_error('nama_jenis') . '</span>' : '';  ?>
                              </div>
                              <div class="form-group <?php echo (form_error('keterangan')) ? 'has-error' : '';  ?>"
                                <label for="inputNama" class="control-label">Keterangan jenis</label> 
                                <input class="form-control" type="text" name="keterangan" value="<?php echo set_value('keterangan', $jenis->keterangan); ?>">
                                <?php echo (form_error('keterangan')) ? '<span class="help-block">' . form_error('keterangan') . '</span>' : '';  ?>
                              </div>
                            </div><!-- end col -->
                          </div><!-- end row -->
                        </div><!-- /.box-body -->
                        <div class="box-footer c">
                            <button class="btn btn-primary pull-right" type="submit" name="submit" value="save"><i class="fa fa-save"></i> Simpan Perubahan</button>
                        </div><!-- box-footer -->
                    </form>
                    </div><!-- /.box -->
                </div><!-- /.col -->
            </div><!-- /.row -->
            <a href="<?php echo base_url('admin/master/kelola_jenis') ?>" class="btn btn-xs btn-default" href=""><i
            class="fa fa-long-arrow-left"></i> Kembali Ke list jenis</a></section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php $this->load->view('admin/layout/footer'); ?>

     