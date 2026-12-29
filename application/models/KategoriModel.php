<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriModel extends CI_Model
{
    public function get_all()
    {
        $this->db->select('kategori.*, COUNT(produk.produk_id) AS jumlah_produk');
        $this->db->from('kategori');
        $this->db->join('produk', 'produk.kategori_id = kategori.kategori_id', 'left');
        $this->db->group_by('kategori.kategori_id');
        $this->db->order_by('kategori.kategori_name', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('kategori', array('kategori_id' => $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert('kategori', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->update('kategori', $data);
    }

    public function delete($id)
    {
        $this->db->where('kategori_id', $id);
        return $this->db->delete('kategori');
    }

    public function count_produk($id)
    {
        return $this->db->where('kategori_id', $id)->count_all_results('produk');
    }
}