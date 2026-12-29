<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0"><?= $kategori ? 'Ubah' : 'Tambah'; ?> Kategori</h1>
            </div>
        </div>
    </div>
</div>

<div class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <?= form_open($kategori ? 'kategori/ubah/' . $kategori->kategori_id : 'kategori/tambah', array('id' => 'formKategori')); ?>

                <div class="form-group">
                    <label>Nama Kategori</label>
                    <input type="text" name="kategori_name" class="form-control" value="<?= set_value('kategori_name', $kategori ? $kategori->kategori_name : ''); ?>">
                    <?= form_error('kategori_name'); ?>
                </div>

                <div class="form-group">
                    <label>Keterangan</label>
                    <textarea name="kategori_keterangan" class="form-control" rows="3"><?= set_value('kategori_keterangan', $kategori ? $kategori->kategori_keterangan : ''); ?></textarea>
                    <?= form_error('kategori_keterangan'); ?>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('kategori'); ?>" class="btn btn-secondary">Kembali</a>

                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('#formKategori').validate({
        rules: {
            kategori_name: { required: true, minlength: 3, maxlength: 50 },
            kategori_keterangan: { maxlength: 255 }
        },
        messages: {
            kategori_name: {
                required: 'Nama kategori wajib diisi.',
                minlength: 'Minimal 3 karakter.',
                maxlength: 'Maksimal 50 karakter.'
            },
            kategori_keterangan: {
                maxlength: 'Maksimal 255 karakter.'
            }
        }
    });
});
</script>