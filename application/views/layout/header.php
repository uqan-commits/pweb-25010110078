<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? html_escape($title) : 'LENGASPORT STORE'; ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dataTables.bootstrap4.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2-bootstrap4.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/summernote-bs4.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cropper.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css'); ?>">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav ml-auto">
            <li class="nav-item">
                <span class="nav-link"><?= html_escape($this->session->userdata('user_name')); ?></span>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('auth/logout'); ?>">Logout</a>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="<?= site_url('kategori'); ?>" class="brand-link">
            <span class="brand-text font-weight-light">LENGASPORT STORE</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column">
                    <li class="nav-item">
                        <a href="<?= site_url('kategori'); ?>" class="nav-link">
                            <i class="nav-icon bi bi-list"></i>
                            <p>Kategori</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="<?= site_url('produk'); ?>" class="nav-link">
                            <i class="nav-icon bi bi-box"></i>
                            <p>Produk</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">