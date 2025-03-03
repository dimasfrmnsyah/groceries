<div class="content-wrapper">

<div class="container">
    <h2>Preview Data Produk</h2>
    <a href="<?= site_url('admin/master/kelola_produk/simpan_produk'); ?>" class="btn btn-success">Simpan ke Database</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Kode Item</th>
                <th>Nama Item</th>
                <th>Jenis</th>
                <th>Merek</th>
                <th>Satuan</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produk as $p) : ?>
                <tr>
                    <td><?= $p['kode']; ?></td>
                    <td><?= $p['nama_produk']; ?></td>
                    <td><?= $p['nama_jenis']; ?></td>
                    <td><?= $p['nama_merek']; ?></td>
                    <td><?= $p['nama_satuan']; ?></td>
                    <td><?= $p['keterangan']; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
