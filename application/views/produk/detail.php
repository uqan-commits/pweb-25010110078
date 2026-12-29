<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <img src="<?= gambar_url($produk->produk_gambar); ?>" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0">Detail Produk</h3>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Kode</th><td><?= html_escape($produk->produk_kode); ?></td></tr>
                    <tr><th>Nama</th><td><?= html_escape($produk->produk_name); ?></td></tr>
                    <tr><th>Kategori</th><td><?= html_escape($produk->kategori_name); ?></td></tr>
                    <tr><th>Harga</th><td><?= rupiah($produk->produk_harga); ?></td></tr>
                    <tr><th>Stok</th><td><?= $produk->produk_stok; ?></td></tr>
                    <tr><th>Kondisi</th><td><?= html_escape($produk->produk_kondisi); ?></td></tr>
                    <tr><th>Status</th><td><?= $produk->produk_status == 1 ? 'Dijual' : 'Tidak dijual'; ?></td></tr>
                </table>
                <h5>Deskripsi</h5>
                <div><?= $produk->produk_deskripsi; ?></div>
                <a href="<?= site_url('produk'); ?>" class="btn btn-secondary mt-3">Kembali</a>
            </div>
        </div>
    </div>
</div>