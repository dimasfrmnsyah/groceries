<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_produk extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function count()
    {
        return $this->db->get('produk')->num_rows();
    }

    public function insert($data = array())
    {
        return $this->db->insert('produk', $data);
    }

    public function get($id_produk)
    {
        return $this->db->where('id_produk', $id_produk)->get('produk')->row();
    }

    public function delete($id_produk)
    {
        $this->db->where('id_produk', $id_produk);
        return $this->db->delete('produk');
    }

    public function show($limit = 0, $offset = 0)
    {
        if ($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('produk');
        } else {
            $query = $this->db->get('produk');
        }
        return $query->result();
    }
}