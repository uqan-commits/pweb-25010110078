<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title mb-0"><?= $produk ? 'Ubah' : 'Tambah'; ?> Produk</h3>
            </div>
            <div class="card-body">
                <?= form_open_multipart($produk ? 'produk/ubah/' . $produk->produk_id : 'produk/tambah', array('id' => 'formProduk')); ?>

                <div class="mb-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori_id" class="form-select select2">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k->kategori_id; ?>" <?= set_select('kategori_id', $k->kategori_id, $produk && $produk->kategori_id == $k->kategori_id); ?>>
                                <?= html_escape($k->kategori_name); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <div class="text-danger small"><?= form_error('kategori_id'); ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kode Produk</label>
                    <input type="text" name="produk_kode" class="form-control" value="<?= set_value('produk_kode', $produk ? $produk->produk_kode : ''); ?>">
                    <div class="text-danger small"><?= form_error('produk_kode'); ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Produk</label>
                    <input type="text" name="produk_name" class="form-control" value="<?= set_value('produk_name', $produk ? $produk->produk_name : ''); ?>">
                    <div class="text-danger small"><?= form_error('produk_name'); ?></div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="produk_harga" class="form-control" value="<?= set_value('produk_harga', $produk ? $produk->produk_harga : ''); ?>">
                        <div class="text-danger small"><?= form_error('produk_harga'); ?></div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="produk_stok" class="form-control" value="<?= set_value('produk_stok', $produk ? $produk->produk_stok : 0); ?>">
                        <div class="text-danger small"><?= form_error('produk_stok'); ?></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Kondisi</label><br>
                    <div class="btn-group" role="group">
                        <input type="radio" class="btn-check" name="produk_kondisi" id="kondisiBaru" value="baru" <?= set_radio('produk_kondisi', 'baru', $produk && $produk->produk_kondisi == 'baru'); ?>>
                        <label class="btn btn-outline-primary" for="kondisiBaru">Baru</label>

                        <input type="radio" class="btn-check" name="produk_kondisi" id="kondisiBekas" value="bekas" <?= set_radio('produk_kondisi', 'bekas', $produk && $produk->produk_kondisi == 'bekas'); ?>>
                        <label class="btn btn-outline-primary" for="kondisiBekas">Bekas</label>
                    </div>
                    <div class="text-danger small"><?= form_error('produk_kondisi'); ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
                    <div class="form-check form-switch">
                        <input type="hidden" name="produk_status" value="0">
                        <input class="form-check-input" type="checkbox" name="produk_status" id="statusSwitch" value="1" <?= ($produk && $produk->produk_status == 1) ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="statusSwitch">Dijual</label>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="produk_deskripsi" class="form-control summernote"><?= set_value('produk_deskripsi', $produk ? $produk->produk_deskripsi : ''); ?></textarea>
                    <div class="text-danger small"><?= form_error('produk_deskripsi'); ?></div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Gambar</label>
                    <input type="file" name="produk_gambar" id="inputGambar" class="form-control" accept="image/jpeg,image/png">
                    <div class="text-danger small"><?= $this->session->flashdata('error'); ?></div>
                    <div id="previewGambar" class="mt-2">
                        <?php if ($produk && $produk->produk_gambar): ?>
                            <img src="<?= gambar_url($produk->produk_gambar); ?>" style="max-width: 200px;" class="rounded">
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="<?= site_url('produk'); ?>" class="btn btn-secondary">Kembali</a>

                <?= form_close(); ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Cropper -->
<div class="modal fade" id="modalCropper" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Potong Gambar 1:1</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div>
                    <img id="cropperImage" src="" style="max-width: 100%;">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-primary" id="btnCrop">Potong &amp; Simpan</button>
            </div>
        </div>
    </div>
</div>

<script>
$(function() {
    $('.select2').select2({
        theme: 'bootstrap-5',
        width: '100%',
        placeholder: '-- Pilih Kategori --'
    });

    $('.summernote').summernote({
        height: 200
    });

    $('#formProduk').validate({
        rules: {
            kategori_id: { required: true },
            produk_kode: { required: true, alphanumeric: true, maxlength: 10 },
            produk_name: { required: true, minlength: 3, maxlength: 100 },
            produk_harga: { required: true, number: true, min: 1 },
            produk_stok: { required: true, digits: true, min: 0 },
            produk_kondisi: { required: true }
        },
        messages: {
            kategori_id: { required: 'Kategori wajib dipilih.' },
            produk_kode: {
                required: 'Kode produk wajib diisi.',
                alphanumeric: 'Kode hanya boleh huruf dan angka.',
                maxlength: 'Maksimal 10 karakter.'
            },
            produk_name: {
                required: 'Nama produk wajib diisi.',
                minlength: 'Minimal 3 karakter.',
                maxlength: 'Maksimal 100 karakter.'
            },
            produk_harga: {
                required: 'Harga wajib diisi.',
                number: 'Harga harus angka.',
                min: 'Harga harus lebih dari 0.'
            },
            produk_stok: {
                required: 'Stok wajib diisi.',
                digits: 'Stok harus angka.',
                min: 'Stok tidak boleh negatif.'
            },
            produk_kondisi: { required: 'Kondisi wajib dipilih.' }
        }
    });

    $.validator.addMethod('alphanumeric', function(value, element) {
        return this.optional(element) || /^[a-zA-Z0-9]+$/.test(value);
    }, 'Hanya huruf dan angka.');
});

var cropper;
var inputGambar = document.getElementById('inputGambar');
var modalEl = document.getElementById('modalCropper');
var modal = new bootstrap.Modal(modalEl);

inputGambar.addEventListener('change', function(e) {
    var file = e.target.files[0];
    if (!file) return;

    var reader = new FileReader();
    reader.onload = function(ev) {
        var img = document.getElementById('cropperImage');
        img.src = ev.target.result;
        modal.show();
        modalEl.addEventListener('shown.bs.modal', function handler() {
            if (cropper) cropper.destroy();
            cropper = new Cropper(img, {
                aspectRatio: 1,
                viewMode: 1
            });
            modalEl.removeEventListener('shown.bs.modal', handler);
        });
    };
    reader.readAsDataURL(file);
});

document.getElementById('btnCrop').addEventListener('click', function() {
    if (!cropper) return;

    cropper.getCroppedCanvas({ width: 500, height: 500 }).toBlob(function(blob) {
        var formData = new FormData();
        formData.append('produk_gambar', blob, 'produk.png');

        var form = document.getElementById('formProduk');
        var existing = form.querySelector('input[name="produk_gambar"]');
        if (existing) existing.remove();

        var newInput = document.createElement('input');
        newInput.type = 'file';
        newInput.name = 'produk_gambar';
        newInput.style.display = 'none';

        var dt = new DataTransfer();
        dt.items.add(new File([blob], 'produk.png', { type: 'image/png' }));
        newInput.files = dt.files;
        form.appendChild(newInput);

        var preview = document.getElementById('previewGambar');
        preview.innerHTML = '<img src="' + URL.createObjectURL(blob) + '" style="max-width: 200px;" class="rounded">';

        modal.hide();
    }, 'image/png');
});
</script>