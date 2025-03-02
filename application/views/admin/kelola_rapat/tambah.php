    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
            
            <ol class="breadcrumb left">
              <li><a href="<?php  echo base_url('admin/kelola_rapat') ?>"><i class="fa fa-users"></i> List Rapat</a></li> 
              <li class="active">Tambah Rapat</li>
            </ol>

        </section>

        <!-- Main content -->
        <section class="content">
            
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-red">
                        <div class="box-header with-border">
                            <h3 class="box-title">Tambah Rapat</h3>
                        </div><!-- /.box-header -->
                        <form class="form" action="<?php echo site_url('admin/kelola_rapat/tambah');?>" method="post">
                        <div class="box-body">
                          <div class="row">
                            <div class="col-md-5">

                              <div class="form-group <?php echo (form_error('nama_rapat')) ? 'has-error' : '';?>">
                                <label for="inputnama_rapat" class="control-label">Nama Rapat</label> 
                                <input class="form-control" type="text" name="nama_rapat" value="<?php echo set_value('nama_rapat'); ?>">
                                <?php echo (form_error('nama_rapat')) ? '<span class="help-block">' . form_error('nama_rapat') . '</span>' : '';?> 
                              </div> 


                              <div class="form-group <?php echo (form_error('tanggal')) ? 'has-error' : '';?>">
                                <label for="inputtanggal" class="control-label">Tanggal Rapat </label> 
                                <input class="form-control" type="date" placeholder="Masukan Tanggal Rapat" id="time" name="tanggal" value="<?php echo set_value('tanggal'); ?>">
                                <?php echo (form_error('tanggal')) ? '<span class="help-block">' . form_error('tanggal') . '</span>' : '';?> 
                              </div> 

                              <div class="form-group <?php echo (form_error('jam')) ? 'has-error' : '';?>">
                                <label for="inputjam" class="control-label">Jam Rapat</label> 
                                <input class="form-control" type="text" placeholder="HH:MM:SS" id="time" name="jam" value="<?php echo set_value('jam'); ?>">
                                <?php echo (form_error('jam')) ? '<span class="help-block">' . form_error('jam') . '</span>' : '';?> 
                              </div> 

                              <div class="form-group <?php echo (form_error('tempat')) ? 'has-error' : '';?>">
                                <label for="inputtempat" class="control-label">Tempat Rapat</label> 
                                <input class="form-control" type="text" name="tempat" value="<?php echo set_value('tempat'); ?>">
                                <?php echo (form_error('tempat')) ? '<span class="help-block">' . form_error('tempat') . '</span>' : '';?> 
                              </div> 

                          </div><!-- end row -->
                        </div><!-- /.box-body -->
                        <div class="box-footer c">
                            <button class="btn btn-primary pull-right" type="submit" name="submit" value="save"><i class="fa fa-save"></i> Tambah rapat</button>
                        </div><!-- box-footer -->
                    </form>
                    </div><!-- /.box -->
        <a href="<?php  echo base_url('admin/kelola_rapat') ?>" class="btn btn-xs btn-default" href=""><i class="fa fa-long-arrow-left"></i> Kembali Ke list rapat</a>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </section>
        <!-- /.content -->
    </div>
    <!-- /.content-wrapper -->


    <?php $this->load->view('admin/layout/footer'); ?>
<script src="http://cdn.jsdelivr.net/timepicker.js/latest/timepicker.min.js">
  

var timepicker = new TimePicker('time', {
  lang: 'en',
  theme: 'dark'
});
timepicker.on('change', function(evt) {
  
  var value = (evt.hour || '00') + ':' + (evt.minute || '00');
  evt.element.value = value;

});

</script>