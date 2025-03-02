    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
        <!-- Content Header (Page header) -->
        <section class="content-header">
          
          <ol class="breadcrumb left">
            <li class="active"><i class="fa fa-user-secret"></i> List Kegiatan </li>  
          </ol> 
            
        </section>

        <!-- Main content -->
        <section class="content">
        
            <div class="row">
                <div class="col-md-12">
                    <div class="box box-red">
                        <div class="box-header with-border">
                            <h3 class="box-title">Daftar Kegiatan</h3>
                            <div class="box-tools pull-right">
                                <!-- Buttons, labels, and many other things can be placed here! -->
                                <!-- Here is a label for example -->
                                <a class="btn btn-sm btn-primary" href="<?php echo site_url('admin/kelola_kegiatan/tambah');?>"><i class="fa fa-plus"></i> Tambah Kegiatan</a>
                            </div><!-- /.box-tools -->
                        </div><!-- /.box-header -->
                        <div class="box-body">
                            <div class="table-responsive">
                            <table id="table-regular" class="table table-bordered">
                                <thead>
                                <tr>
                                    <th>Tanggal </th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Uraian Kegiatan</th>  
                                    <th>Tempat</th>
                                    <th>Alamat Kegiatan</th>  
                                    <th>Pelaksana</th>  
                                    <th>Uraian</th>  
  
                                    <th>Aksi</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php foreach($result as $res) { ?>
                                <tr>
                                    <td><?php echo $res->tanggal;?></td>
                                    <td><?php echo $res->jam_mulai;?></td>
                                    <td><?php echo $res->jam_selesai;?></td>
                                    <td><?php echo $res->uraian_kegiatan;?></td>
                                    <td><?php echo $res->tempat_kegiatan;?></td>
                                    <td><?php echo $res->alamat;?></td>
                                    <td><?php echo $res->pelaksana;?></td>
                                    <td><?php echo $res->keterangan;?></td> 
                                    <td> 
                                    <a href="<?php echo site_url('admin/kelola_kegiatan/edit/' . $res->id_kegiatan);?>" class="btn btn-info btn-xs"><i class="fa fa-pencil"></i> edit</a>
                                    <a href="<?php echo site_url('admin/kelola_kegiatan/delete/' . $res->id_kegiatan);?>" class="btn btn-danger btn_hapus btn-xs"><i class="fa fa-trash"></i> hapus</a>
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
        table_regular.on('click', '.btn_hapus', function(){
            return confirm('apakah anda yakin?');
        });
    </script>
 