<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? html_escape($title) : 'LENGASPORT STORE'; ?></title>

    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/dataTables.bootstrap5.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/select2-bootstrap-5-theme.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/summernote-bs5.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/cropper.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css'); ?>">
</head>
<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <span class="nav-link" style="color: #212529;">
                        <?= html_escape($this->session->userdata('user_name')); ?>
                    </span>
                </li>
                <li class="nav-item">
                    <a class="nav-link ms-2" href="<?= site_url('auth/logout'); ?>"
                       style="color: #000; font-weight: 600; background: #f8f9fa; border: 1px solid #dee2e6; border-radius: 6px; padding: 6px 12px;">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="<?= site_url('kategori'); ?>" class="brand-link">
                <span class="brand-text fw-light">LENGASPORT STORE</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="navigation">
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

    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0"><?= isset($title) ? html_escape($title) : 'LENGASPORT STORE'; ?></h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="app-content">
            <div class="container-fluid">