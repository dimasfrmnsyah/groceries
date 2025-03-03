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
        $this->db->select('produk.*, jenis.nama_jenis, merek.nama_merek, satuan.nama_satuan');
        $this->db->from('produk');
        $this->db->join('jenis', 'produk.jenis_id = jenis.id_jenis', 'left');
        $this->db->join('merek', 'produk.merek_id = merek.id_merek', 'left');
        $this->db->join('satuan', 'produk.satuan_id = satuan.id_satuan', 'left');
    
        if ($limit != 0) {
            $this->db->limit($limit, $offset);
        }
    
        return $this->db->get()->result();
    }
    
    public function insert_batch($data)
    {
        return $this->db->insert_batch('produk', $data);
    }
    public function get_or_create_jenis($jenis)
    {
        $query = $this->db->get_where('jenis', ['nama_jenis' => $jenis]);
        if ($query->num_rows() > 0) {
            return $query->row()->id_jenis;
        } else {
            $this->db->insert('jenis', ['nama_jenis' => $jenis]);
            return $this->db->insert_id();
        }
    }

    public function get_or_create_merek($merek)
    {
        $query = $this->db->get_where('merek', ['nama_merek' => $merek]);
        if ($query->num_rows() > 0) {
            return $query->row()->id_merek;
        } else {
            $this->db->insert('merek', ['nama_merek' => $merek]);
            return $this->db->insert_id();
        }
    }

    public function get_or_create_satuan($satuan)
    {
        $query = $this->db->get_where('satuan', ['nama_satuan' => $satuan]);
        if ($query->num_rows() > 0) {
            return $query->row()->id_satuan;
        } else {
            $this->db->insert('satuan', ['nama_satuan' => $satuan]);
            return $this->db->insert_id();
        }
    }
}
