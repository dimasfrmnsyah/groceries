    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            
            <ol class="breadcrumb left">
              <li><a href="<?php echo base_url('admin/kelola_toko') ?>"><i class="fa fa-user-secret"></i> List Toko</a></li> 
              <li class="active">Edit Toko</li>
            </ol> 
             
        </section>

        <!-- Main content -->
        <section class="content">
        
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-red">
                        <div class="box-header with-border">
                            <h3 class="box-title">Edit Toko</h3>
                        </div><!-- /.box-header -->
                        <form class="" action="<?php echo site_url('admin/kelola_toko/edit/' . $id_toko);  ?>" method="post"
                        <div class="box-body">
                          <div class="row">
                            <div class="col-md-5">

                              <div class="form-group <?php echo (form_error('nama')) ? 'has-error' : '';  ?>"
                                <label for="inputNama" class="control-label">Nama Toko</label> 
                                <input class="form-control" type="text" name="nama" value="<?php echo set_value('nama', $toko->nama); ?>">
                                <?php echo (form_error('nama')) ? '<span class="help-block">' . form_error('nama') . '</span>' : '';  ?>
                              </div>

                              <div class="form-group <?php echo (form_error('alamat')) ? 'has-error' : '';  ?>"
                                <label for="inputNama" class="control-label">Alamat Toko</label> 
                                <input class="form-control" type="text" name="alamat" value="<?php echo set_value('alamat', $toko->alamat); ?>">
                                <?php echo (form_error('alamat')) ? '<span class="help-block">' . form_error('alamat') . '</span>' : '';  ?>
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
        <a href="<?php echo base_url('admin/kelola_toko') ?>" class="btn btn-xs btn-default" href=""><i class="fa fa-long-arrow-left"></i> Kembali Ke list admin</a>
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->
    <?php $this->load->view('admin/layout/footer'); ?>

     