<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_kegiatan extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function count() {
        return $this->db->get('kegiatan')->num_rows();
    }

    public function insert($data = array()) {

        return $this->db->insert('kegiatan', $data);
    }

    public function update($data = array(), $id_kegiatan) {
        $this->db->where('id_kegiatan', $id_kegiatan);
        return $this->db->update('kegiatan', $data);
    } 

    public function get($id_kegiatan) {
        return $this->db->where('id_kegiatan', $id_kegiatan)->get('kegiatan')->row();
    }   


    public function today() {
        $this->db->select('*');
        $this->db->where('DATE(tanggal) = DATE(NOW())');
    } 

    public function sedang_berjalan() {
        $query = $this->db->where('DATE(tanggal) = DATE(NOW())')->where('curtime() >= jam')->get('rapat')->row();
        return (isset($query->id_rapat)) ? $query : false;
    } 

    public function selanjutnya($jam = '') { 
        $query = $this->db->where('DATE(tanggal) = DATE(NOW())')->where("jam > ", $jam)->get('rapat')->row();
        return (isset($query->id_rapat)) ? $query : false;
    }    
 

    public function delete($id_kegiatan) {
        $this->db->where('id_kegiatan', $id_kegiatan); 
        return $this->db->delete('kegiatan');
    } 

    public function show($limit = 0, $offset = 0) {
        if($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('kegiatan');
        } else {
            $query = $this->db->get('kegiatan');
        }
        return $query->result();
    } 

}