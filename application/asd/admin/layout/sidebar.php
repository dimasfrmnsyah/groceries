<!-- Left side column. contains the logo and sidebar -->
<aside class="main-sidebar">
  <!-- sidebar: style can be found in sidebar.less -->
  <section class="sidebar">
    <?php
    // Ensure the model is loaded in the controller
    $id_user = $this->session->userdata('id_user');
    $nama_user = $this->model_user->getNama($id_user);
?>
    <div class="user-panel"> 
      <div class="pull-left info">
        <p><i class="fa fa-user-circle"></i> <?php echo $nama_user; ?></p>
        <a href="<?php echo site_url('admin/kelola_user/edit/') . $id_user ?>"><i class="fa fa-gear text-green"></i> Kelola profil</a>
      </div>
    </div> 

    <!-- Sidebar Menu -->
    <ul class="sidebar-menu tree"> 
      <li <?php echo ($menu == 'dashboard') ? 'class="active"' : '';  ?>>
        <a href="<?php echo site_url('admin/dashboard' . get_url_cache()) ?>"><i class="fa fa-tachometer"></i> <span>Dashboard</span></a>
      </li>
      <li <?php echo ($menu == 'kelola_user') ? 'class="active"' : '';  ?>>
        <a href="<?php echo site_url('admin/kelola_user' . get_url_cache()) ?>"><i class="fa fa-user-secret"></i> <span>Kelola User</span></a>
      </li>
      <li <?php echo ($menu == 'kelola_toko') ? 'class="active"' : '';  ?>>
        <a href="<?php echo site_url('admin/kelola_toko' . get_url_cache()) ?>"><i class="fa fa-building-o"></i> <span>Kelola Toko</span></a>
      </li>
      <li class="treeview <?php echo ($menu == 'kelola_kegiatan' || $menu == 'kelola_rapat' || $menu == 'kelola_pengiriman') ? 'active' : '';  ?>">
        <a href="#">
          <i class="fa fa-bars"></i> <span>Master Data</span>
          <i class="fa fa-angle-left pull-left"></i>
        </a>
        <ul class="treeview-menu">
          <li><a href="<?php echo site_url('admin/master/kelola_satuan' . get_url_cache()) ?>"><i class="fa fa-cog"></i> Kelola Satuan</a></li>
          <li><a href="<?php echo site_url('admin/master/kelola_jenis' . get_url_cache()) ?>"><i class="fa fa-cogs"></i> Kelola Jenis</a></li>
          <li><a href="<?php echo site_url('admin/master/kelola_merek' . get_url_cache()) ?>"><i class="fa fa-first-order"></i> Kelola Merek</a></li>
          <li><a href="<?php echo site_url('admin/master/kelola_produk' . get_url_cache()) ?>"><i class="fa fa-balance-scale"></i> Kelola Produk</a></li>
        </ul>
      </li>
    </ul>
    <!-- /.sidebar-menu -->
  </section>
  <!-- /.sidebar -->
</aside>