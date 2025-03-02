<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_user extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function count()
    {
        return $this->db->get('user')->num_rows();
    }

    public function insert($data = array())
    {
        return $this->db->insert('user', $data);
    }

    public function update($id_user_user, $data = array())
    {
        $this->db->where('id_user', $id_user_user);
        return $this->db->update('user', $data);
    }

    public function hakAkses()
    {
        if ($this->session->has_userdata('id_user')) {
            $this->db->select('hak_akses');
            $this->db->where('id_user', $this->session->id_user);
            $query = $this->db->get('user')->row();
            return $query->hak_akses;
        } else {
            return array();
        }
    }

    public function updateLastLogin($id_user)
    {
        $data = array(
            'last_login' => date('Y-m-d H:i:s')
        );
        $this->db->where('id_user', $id_user);
        return $this->db->update('user', $data);
    }

    public function get($id_user)
    {
        return $this->db->where('id_user', $id_user)->get('user')->row();
    }

    public function delete($id_user)
    {
        $this->db->where('id_user', $id_user);
        return $this->db->delete('user');
    }

    public function show($limit = 0, $offset = 0)
    {
        $this->db->select('user.*, toko.nama as nama_toko'); // Sesuaikan kolom yang ingin diambil
        $this->db->join('toko', 'user.toko_id = toko.id_toko', 'left'); // Gunakan 'left' jika data di user bisa tidak memiliki toko

        if ($limit != 0) {
            $this->db->limit($limit, $offset);
        }

        $query = $this->db->get('user');
        return $query->result();
    }

    public function getLogin($input)
    {
        return $this->db->where('username', $input)->or_where('email', $input)->get('user')->result();
    }

    public function getNama($id_user)
    {
        $result = $this->db->where('id_user', $id_user)->get('user')->result();
        return !empty($result) ? $result[0]->nama : null;
    }

    /* Search */
    public function countSearch($nama)
    {
        return $this->db->like('nama', $nama)->or_like('username', $nama)->or_like('email', $nama)->get('user')->num_rows();
    }

    public function showSearch($nama, $limit = 0, $offset = 0)
    {
        if ($limit != 0) {
            $query = $this->db->like('nama', $nama)->or_like('username', $nama)->or_like('email', $nama)->limit($limit, $offset)->get('user');
        } else {
            $query = $this->db->like('nama', $nama)->or_like('username', $nama)->or_like('email', $nama)->get('user');
        }
        return $query->result();
    }

    /* Check username & email */
    public function cek_username($username)
    {
        $query = $this->db->where('username', $username)->get('user');
        return ($query->num_rows() > 0) ? true : false;
    }

    public function cek_email($email)
    {
        $query = $this->db->where('email', $email)->get('user');
        return ($query->num_rows() > 0) ? true : false;
    }
}