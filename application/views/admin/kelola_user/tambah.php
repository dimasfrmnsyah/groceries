<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <ol class="breadcrumb left">
      <li><a href="<?php echo base_url('admin/kelola_user') ?>"><i class="fa fa-user-secret"></i> List Admin</a></li>
      <li class="active">Tambah Admin</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-md-12">
        <div class="box box-red">
          <div class="box-header with-border">
            <h3 class="box-title">Tambah Admin</h3>
          </div><!-- /.box-header -->
          <form class="" action="<?php echo site_url('admin/kelola_user/tambah'); ?>" method="post">
            <div class="box-body">
              <div class="row">
                <div class="col-md-5">

                <div class="form-group <?php echo (!empty(form_error('nama'))) ? 'has-error' : ''; ?>">
    <label for="inputNama" class="control-label">Nama</label>
    <input class="form-control" type="text" name="nama" value="<?php echo set_value('nama'); ?>">
    <?php if (!empty(form_error('nama'))) : ?>
        <span class="help-block"><?php echo form_error('nama'); ?></span>
    <?php endif; ?>
</div>

<div class="form-group <?php echo (!empty(form_error('username'))) ? 'has-error' : ''; ?>">
    <label for="inputNama" class="control-label">Username</label>
    <input class="form-control" type="text" name="username" value="<?php echo set_value('username'); ?>">
    <?php if (!empty(form_error('username'))) : ?>
        <span class="help-block"><?php echo form_error('username'); ?></span>
    <?php endif; ?>
</div>

<div class="form-group <?php echo (!empty(form_error('email'))) ? 'has-error' : ''; ?>">
    <label for="inputNama" class="control-label">Email</label>
    <input class="form-control" type="email" name="email" value="<?php echo set_value('email'); ?>">
    <?php if (!empty(form_error('email'))) : ?>
        <span class="help-block"><?php echo form_error('email'); ?></span>
    <?php endif; ?>
</div>

<div class="form-group <?php echo (!empty(form_error('hak_akses'))) ? 'has-error' : ''; ?>">
    <label class="control-label">Hak Akses</label>
    <select class="form-control" name="hak_akses">
        <option value="admin">Administrator</option>
        <option value="staff">Staff Karyawan</option>
    </select>
    <?php if (!empty(form_error('hak_akses'))) : ?>
        <span class="help-block"><?php echo form_error('hak_akses'); ?></span>
    <?php endif; ?>
</div>

<div class="form-group <?php echo (!empty(form_error('password'))) ? 'has-error' : ''; ?>">
    <label for="inputNama" class="control-label">Password</label>
    <input class="form-control" type="password" name="password">
    <?php if (!empty(form_error('password'))) : ?>
        <span class="help-block"><?php echo form_error('password'); ?></span>
    <?php endif; ?>
</div>

<div class="form-group <?php echo (!empty(form_error('cpassword'))) ? 'has-error' : ''; ?>">
    <label for="inputNama" class="control-label">Konfirmasi Password</label>
    <input class="form-control" type="password" name="cpassword">
    <?php if (!empty(form_error('cpassword'))) : ?>
        <span class="help-block"><?php echo form_error('cpassword'); ?></span>
    <?php endif; ?>
</div>

<div class="form-group <?php echo (!empty(form_error('toko_id'))) ? 'has-error' : ''; ?>">
    <label class="control-label">Pilih Toko</label>
    <select class="form-control" name="toko_id">
        <option value="">-- Pilih Toko --</option>
        <?php foreach ($list_toko as $toko) : ?>
            <option value="<?php echo $toko->id_toko; ?>">
                <?php echo $toko->nama; ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php if (!empty(form_error('toko_id'))) : ?>
        <span class="help-block"><?php echo form_error('toko_id'); ?></span>
    <?php endif; ?>
</div>

                </div><!-- end col -->
              </div><!-- end row -->
            </div><!-- /.box-body -->
            <div class="box-footer c">
              <button class="btn btn-primary pull-right" type="submit" name="submit" value="save"><i
                  class="fa fa-save"></i> Simpan</button>
            </div><!-- box-footer -->
          </form>
        </div><!-- /.box -->
      </div><!-- /.col -->
    </div><!-- /.row -->
    <a href="<?php echo base_url('admin/kelola_user') ?>" class="btn btn-xs btn-default"><i
        class="fa fa-long-arrow-left"></i> Kembali Ke list admin</a>
  </section>
  <!-- /.content -->
</div>
<!-- /.content-wrapper -->
<?php $this->load->view('admin/layout/footer'); ?>