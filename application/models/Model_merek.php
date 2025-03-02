<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_merek extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function count()
    {
        return $this->db->get('merek')->num_rows();
    }

    public function insert($data = array())
    {
        return $this->db->insert('merek', $data);
    }

    public function get($id_merek)
    {
        $this->db->where('id_merek', $id_merek);
        return $this->db->get('merek')->row();
    }

    public function delete($id_merek)
    {
        $this->db->where('id_merek', $id_merek);
        return $this->db->delete('merek');
    }

    public function show($limit = 0, $offset = 0)
    {
        if ($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('merek');
        } else {
            $query = $this->db->get('merek');
        }
        return $query->result();
    }
}