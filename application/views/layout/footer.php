    </div>
</div>

<script src="<?= base_url('assets/js/jquery.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/dataTables.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/dataTables.bootstrap4.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/dataTables.id.js'); ?>"></script>
<script src="<?= base_url('assets/js/select2.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/select2.id.js'); ?>"></script>
<script src="<?= base_url('assets/js/summernote-bs4.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/summernote-id-ID.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/cropper.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.additional-methods.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/sweetalert2.all.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/app.js'); ?>"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: '<?= html_escape($this->session->flashdata('success')); ?>'
});
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: '<?= html_escape($this->session->flashdata('error')); ?>'
});
</script>
<?php endif; ?>

</body>
</html>