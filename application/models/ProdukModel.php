<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class ProdukModel extends CI_Model
{
    public function get_all()
    {
        $this->db->select('produk.*, kategori.kategori_name');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id', 'left');
        $this->db->order_by('produk.produk_name', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        $this->db->select('produk.*, kategori.kategori_name');
        $this->db->from('produk');
        $this->db->join('kategori', 'kategori.kategori_id = produk.kategori_id', 'left');
        $this->db->where('produk.produk_id', $id);
        return $this->db->get()->row();
    }

    public function insert($data)
    {
        return $this->db->insert('produk', $data);
    }

    public function update($id, $data)
    {
        $this->db->where('produk_id', $id);
        return $this->db->update('produk', $data);
    }

    public function delete($id)
    {
        $this->db->where('produk_id', $id);
        return $this->db->delete('produk');
    }
}