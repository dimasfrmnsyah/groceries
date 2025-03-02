<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_rapat extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    public function count() {
        return $this->db->get('rapat')->num_rows();
    }

    public function insert($data = array()) {

        return $this->db->insert('rapat', $data);
    }

    public function update($data = array(), $id_rapat) {
        $this->db->where('id_rapat', $id_rapat);
        return $this->db->update('rapat', $data);
    } 

    public function get($id_rapat) {
        return $this->db->where('id_rapat', $id_rapat)->get('rapat')->row();
    }    
 

    public function delete($id_rapat) {
        $this->db->where('id_rapat', $id_rapat); 
        return $this->db->delete('rapat');
    } 

    public function show($limit = 0, $offset = 0) {
        if($limit != 0) {
            $query = $this->db->limit($limit, $offset)->get('rapat');
        } else {
            $query = $this->db->get('rapat');
        }
        return $query->result();
    } 

}