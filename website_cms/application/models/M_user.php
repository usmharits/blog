<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_user extends CI_Model {
    protected $table = 'users';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }
    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }
    public function get_by_username($username) {
        return $this->db->get_where($this->table, ['username' => $username])->row();
    }
    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }
    public function update($id, $data) {
        return $this->db->update($this->table, $data, ['id' => $id]);
    }
    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
