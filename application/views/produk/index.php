<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title mb-0">Daftar Produk</h3>
                <a href="<?= site_url('produk/tambah'); ?>" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus"></i> Tambah Produk
                </a>
            </div>
            <div class="card-body">
                <table id="tabelProduk" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($produk as $p): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td>
                                <img src="<?= gambar_url($p->produk_gambar); ?>" alt="" style="width: 50px; height: 50px; object-fit: cover;">
                            </td>
                            <td><?= html_escape($p->produk_kode); ?></td>
                            <td><?= html_escape($p->produk_name); ?></td>
                            <td><?= html_escape($p->kategori_name); ?></td>
                            <td><?= rupiah($p->produk_harga); ?></td>
                            <td><?= $p->produk_stok; ?></td>
                            <td>
                                <?php if ($p->produk_status == 1): ?>
                                    <span class="badge bg-success">Dijual</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Tidak dijual</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="<?= site_url('produk/detail/' . $p->produk_id); ?>" class="btn btn-sm btn-info">Detail</a>
                                <a href="<?= site_url('produk/ubah/' . $p->produk_id); ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="<?= site_url('produk/hapus/' . $p->produk_id); ?>" method="post" class="form-hapus d-inline">
                                    <?= form_hidden($this->security->get_csrf_token_name(), $this->security->get_csrf_hash()); ?>
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.form-hapus').forEach(function(form) {
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        Swal.fire({
            title: 'Yakin hapus?',
            text: 'Data produk akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) form.submit();
        });
    });
});

$(function() {
    $('#tabelProduk').DataTable();
});
</script>