<?php
defined('BASEPATH') OR exit('No direct script access allowed');

function val_message_id($field)
{
    $pesan = array(
        'required'      => 'Kolom %s wajib diisi.',
        'min_length'    => 'Kolom %s minimal %s karakter.',
        'max_length'    => 'Kolom %s maksimal %s karakter.',
        'is_unique'     => '%s sudah digunakan.',
        'integer'       => 'Kolom %s harus berupa angka.',
        'alpha_numeric' => 'Kolom %s hanya boleh huruf dan angka.',
        'greater_than'  => 'Kolom %s harus lebih besar dari %s.',
        'greater_than_equal_to' => 'Kolom %s harus lebih besar atau sama dengan %s.',
        'in_list'       => 'Kolom %s tidak valid.',
    );
    return isset($pesan[$field]) ? $pesan[$field] : 'Kolom %s tidak valid.';
}

function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

function gambar_url($file)
{
    if ($file && file_exists(FCPATH . 'assets/img/produk/' . $file)) {
        return base_url('assets/img/produk/' . $file);
    }
    return base_url('assets/img/default.png');
}