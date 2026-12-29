<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('KategoriModel');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['kategori'] = $this->KategoriModel->get_all();
        $this->load->view('layout/header', array('title' => 'Daftar Kategori'));
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', 'required|min_length[3]|max_length[50]|is_unique[kategori.kategori_name]');
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', array('title' => 'Tambah Kategori'));
            $this->load->view('kategori/form', array('kategori' => null));
            $this->load->view('layout/footer');
        } else {
            $this->KategoriModel->insert(array(
                'kategori_name'       => $this->input->post('kategori_name'),
                'kategori_keterangan' => $this->input->post('kategori_keterangan'),
            ));
            $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
            redirect('kategori');
        }
    }

    public function ubah($id)
    {
        $kategori = $this->KategoriModel->get_by_id($id);
        if (!$kategori) show_404();

        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', 'required|min_length[3]|max_length[50]');
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'max_length[255]');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('layout/header', array('title' => 'Ubah Kategori'));
            $this->load->view('kategori/form', array('kategori' => $kategori));
            $this->load->view('layout/footer');
        } else {
            $new_name = $this->input->post('kategori_name');
            if ($new_name !== $kategori->kategori_name) {
                $this->form_validation->set_rules('kategori_name', 'Nama Kategori', 'is_unique[kategori.kategori_name]');
                if ($this->form_validation->run() == FALSE) {
                    $this->load->view('layout/header', array('title' => 'Ubah Kategori'));
                    $this->load->view('kategori/form', array('kategori' => $kategori));
                    $this->load->view('layout/footer');
                    return;
                }
            }
            $this->KategoriModel->update($id, array(
                'kategori_name'       => $new_name,
                'kategori_keterangan' => $this->input->post('kategori_keterangan'),
            ));
            $this->session->set_flashdata('success', 'Kategori berhasil diubah.');
            redirect('kategori');
        }
    }

    public function hapus($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $kategori = $this->KategoriModel->get_by_id($id);
        if (!$kategori) show_404();

        $jumlah = $this->KategoriModel->count_produk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', "Kategori masih dipakai {$jumlah} produk.");
            redirect('kategori');
        }

        $this->KategoriModel->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }
}