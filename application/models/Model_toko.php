<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_toko extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function count()
    {
        return $this->db->get('toko')->num_rows();
    }

    public function insert($data = array())
    {
        return $this->db->insert('toko', $data);
    }

    public function update($id_toko, $data = array())
    {
        $this->db->where('id_toko', $id_toko);
        return $this->db->update('toko', $data);
    }

    public function get($id_toko)
    {
        $this->db->where('id_toko', $id_toko);
        return $this->db->get('toko')->row();
    }

    public function delete($id_rapat) {
        $this->db->where('id_toko', $id_rapat); 
        return $this->db->delete('toko');
    } 


    public function show($limit = 0, $offset = 0)
    {
        if ($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('toko');
        } else {
            $query = $this->db->get('toko');
        }
        return $query->result();
    }
}