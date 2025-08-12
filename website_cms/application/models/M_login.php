<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_login extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database(); // Aktifkan koneksi database
    }

    /**
     * Mengecek login berdasarkan data dari tabel dan where
     */
    public function cek_login($table, $where) {
        return $this->db->get_where($table, $where);
    }

    /**
     * Update password pengguna berdasarkan ID
     */
    public function update_password($user_id, $new_password) {
        // Pastikan password bukan array
        if (!is_string($new_password)) {
            return false;
        }

        // Hash pakai MD5 (kalau mau ganti ke password_hash juga bisa nanti)
        $hashed_password = md5($new_password);

        $data = array(
            'pengguna_password' => $hashed_password
        );

        // Pastikan kolom ID benar: "id"
        $this->db->where('pengguna_id', $user_id);
        return $this->db->update('pengguna', $data);
    }
}
