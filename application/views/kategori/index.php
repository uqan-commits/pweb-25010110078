<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6"><h1 class="m-0">Kategori</h1></div>
            <div class="col-sm-6 text-right">
                <a href="<?= site_url('kategori/tambah'); ?>" class="btn btn-primary">
                    <i class="bi bi-plus"></i> Tambah Kategori
                </a>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <table id="tabelKategori" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Keterangan</th>
                            <th>Jumlah Produk</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($kategori as $k): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= html_escape($k->kategori_name); ?></td>
                            <td><?= html_escape($k->kategori_keterangan); ?></td>
                            <td><?= $k->jumlah_produk; ?></td>
                            <td>
                                <a href="<?= site_url('kategori/ubah/' . $k->kategori_id); ?>" class="btn btn-sm btn-warning">Ubah</a>
                                <form action="<?= site_url('kategori/hapus/' . $k->kategori_id); ?>" method="post" class="form-hapus d-inline">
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
            text: 'Data kategori akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal'
        }).then(function(result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});

$(function() {
    $('#tabelKategori').DataTable();
});
</script>