<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_satuan extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function count()
    {
        return $this->db->get('satuan')->num_rows();
    }

    public function insert($data = array())
    {
        return $this->db->insert('satuan', $data);
    }

    public function update($id_satuan, $data = array())
    {
        $this->db->where('id_satuan', $id_satuan);
        return $this->db->update('satuan', $data);
    }

    public function get($id_satuan)
    {
        $this->db->where('id_satuan', $id_satuan);
        return $this->db->get('satuan')->row();
    }

    public function delete($id_satuan)
    {
        $this->db->where('id_satuan', $id_satuan);
        return $this->db->delete('satuan');
    }

    public function show($limit = 0, $offset = 0)
    {
        if ($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('satuan');
        } else {
            $query = $this->db->get('satuan');
        }
        return $query->result();
    }
}