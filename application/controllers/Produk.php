<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('auth');
        }
        $this->load->model('ProdukModel');
        $this->load->model('KategoriModel');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['produk'] = $this->ProdukModel->get_all();
        $this->load->view('layout/header', array('title' => 'Daftar Produk'));
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer');
    }

    public function detail($id)
    {
        $produk = $this->ProdukModel->get_by_id($id);
        if (!$produk) show_404();

        $this->load->view('layout/header', array('title' => 'Detail Produk'));
        $this->load->view('produk/detail', array('produk' => $produk));
        $this->load->view('layout/footer');
    }

    public function tambah()
    {
        $kategori_ids = array();
        foreach ($this->KategoriModel->get_all() as $k) {
            $kategori_ids[] = $k->kategori_id;
        }

        $this->form_validation->set_rules('produk_kode', 'Kode Produk', 'required|alpha_numeric|max_length[10]|is_unique[produk.produk_kode]');
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|in_list[' . implode(',', $kategori_ids) . ']');
        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');

        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'produk' => null,
                'kategori' => $this->KategoriModel->get_all(),
            );
            $this->load->view('layout/header', array('title' => 'Tambah Produk'));
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer');
        } else {
            $gambar = $this->_upload_gambar();

            $data = array(
                'kategori_id'        => $this->input->post('kategori_id'),
                'produk_kode'        => $this->input->post('produk_kode'),
                'produk_name'        => $this->input->post('produk_name'),
                'produk_harga'       => $this->input->post('produk_harga'),
                'produk_stok'        => $this->input->post('produk_stok'),
                'produk_kondisi'     => $this->input->post('produk_kondisi'),
                'produk_deskripsi'   => $this->input->post('produk_deskripsi'),
                'produk_gambar'      => $gambar,
                'produk_status'      => $this->input->post('produk_status'),
            );

            $this->ProdukModel->insert($data);
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            redirect('produk');
        }
    }

    public function ubah($id)
    {
        $produk = $this->ProdukModel->get_by_id($id);
        if (!$produk) show_404();

        $kategori_ids = array();
        foreach ($this->KategoriModel->get_all() as $k) {
            $kategori_ids[] = $k->kategori_id;
        }

        $this->form_validation->set_rules('produk_kode', 'Kode Produk', 'required|alpha_numeric|max_length[10]');
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|in_list[' . implode(',', $kategori_ids) . ']');
        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]');
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]');
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]');
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]');
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]');

        $new_kode = $this->input->post('produk_kode');
        if ($new_kode && $new_kode !== $produk->produk_kode) {
            $this->form_validation->set_rules('produk_kode', 'Kode Produk', 'is_unique[produk.produk_kode]');
        }

        if ($this->form_validation->run() == FALSE) {
            $data = array(
                'produk' => $produk,
                'kategori' => $this->KategoriModel->get_all(),
            );
            $this->load->view('layout/header', array('title' => 'Ubah Produk'));
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer');
        } else {
            $gambar_baru = $this->_upload_gambar();

            if ($gambar_baru) {
                if ($produk->produk_gambar && file_exists(FCPATH . 'assets/img/produk/' . $produk->produk_gambar)) {
                    unlink(FCPATH . 'assets/img/produk/' . $produk->produk_gambar);
                }
            } else {
                $gambar_baru = $produk->produk_gambar;
            }

            $data = array(
                'kategori_id'        => $this->input->post('kategori_id'),
                'produk_kode'        => $new_kode,
                'produk_name'        => $this->input->post('produk_name'),
                'produk_harga'       => $this->input->post('produk_harga'),
                'produk_stok'        => $this->input->post('produk_stok'),
                'produk_kondisi'     => $this->input->post('produk_kondisi'),
                'produk_deskripsi'   => $this->input->post('produk_deskripsi'),
                'produk_gambar'      => $gambar_baru,
                'produk_status'      => $this->input->post('produk_status'),
            );

            $this->ProdukModel->update($id, $data);
            $this->session->set_flashdata('success', 'Produk berhasil diubah.');
            redirect('produk');
        }
    }

    public function hapus($id)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $produk = $this->ProdukModel->get_by_id($id);
        if (!$produk) show_404();

        if ($produk->produk_gambar && file_exists(FCPATH . 'assets/img/produk/' . $produk->produk_gambar)) {
            unlink(FCPATH . 'assets/img/produk/' . $produk->produk_gambar);
        }

        $this->ProdukModel->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function _upload_gambar()
    {
        if (empty($_FILES['produk_gambar']['name'])) {
            return null;
        }

        $config['upload_path']   = FCPATH . 'assets/img/produk/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048; // 2 MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('produk_gambar')) {
            $this->session->set_flashdata('error', strip_tags($this->upload->display_errors()));
            redirect($_SERVER['HTTP_REFERER']);
        }

        $upload_data = $this->upload->data();
        return $upload_data['file_name'];
    }
}