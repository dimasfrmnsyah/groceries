<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_jenis extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function count()
    {
        return $this->db->get('jenis')->num_rows();
    }

    public function insert($data = array())
    {
        return $this->db->insert('jenis', $data);
    }

    public function update($id_jenis, $data = array())
    {
        $this->db->where('id_jenis', $id_jenis);
        return $this->db->update('jenis', $data);
    }

    public function get($id_jenis)
    {
        return $this->db->where('id_jenis', $id_jenis)->get('jenis')->row();
    }

    public function delete($id_jenis)
    {
        $this->db->where('id_jenis', $id_jenis);
        return $this->db->delete('jenis');
    }

    public function show($limit = 0, $offset = 0)
    {
        if ($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('jenis');
        } else {
            $query = $this->db->get('jenis');
        }
        return $query->result();
    }
}