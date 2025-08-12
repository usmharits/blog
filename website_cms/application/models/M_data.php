<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_data extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    // Method untuk mengambil semua data dari sebuah tabel
    public function get_data($table) {
        return $this->db->get($table);
    }

    // Method untuk mengambil data berdasarkan kondisi WHERE
    public function get_data_by_condition($table, $where) {
        return $this->db->get_where($table, $where);
    }

    // Corrected parameter order: (table, data)
    public function insert_data($table, $data) {
        return $this->db->insert($table, $data);
    }

    // Corrected parameter order: (table, data, where)
    public function update_data($table, $data, $where) {
        $this->db->where($where);
        return $this->db->update($table, $data);
    }

    // Corrected parameter order: (table, where)
    public function delete_data($table, $where) {
        $this->db->where($where);
        return $this->db->delete($table);
    }

    // -------------------------------------------------------------------
    // FUNGSI-FUNGSI SPESIFIK UNTUK ARTIKEL
    // -------------------------------------------------------------------
    
    public function get_artikel_paginated($limit, $offset) {
        $this->db->select('*');
        $this->db->from('artikel');
        $this->db->where('artikel_status', 'publish');
        $this->db->join('pengguna', 'pengguna.pengguna_id = artikel.artikel_author');
        $this->db->join('kategori', 'kategori.kategori_id = artikel.artikel_kategori');
        $this->db->order_by('artikel_id', 'DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function get_total_artikel_publish() {
        $this->db->where('artikel_status', 'publish');
        return $this->db->count_all_results('artikel');
    }

    public function cari_artikel($keyword) {
        if (!$keyword) {
            return array();
        }

        $this->db->select('*');
        $this->db->from('artikel');
        $this->db->join('pengguna', 'artikel.artikel_author = pengguna.pengguna_id');
        $this->db->join('kategori', 'kategori.kategori_id = artikel.artikel_kategori');
        $this->db->where('artikel_status', 'publish');
        
        $this->db->group_start();
        $this->db->like('artikel_judul', $keyword);
        $this->db->or_like('artikel_konten', $keyword);
        $this->db->group_end();
        
        $this->db->order_by('artikel_id', 'DESC');
        
        return $this->db->get()->result();
    }

public function get_artikel_by_slug($slug) {
    $this->db->select('*');
    $this->db->from('artikel');
    $this->db->join('pengguna', 'pengguna.pengguna_id = artikel.artikel_author');
    $this->db->join('kategori', 'kategori.kategori_id = artikel.artikel_kategori');
    $this->db->where('artikel_slug', $slug);
    return $this->db->get()->row();
}
    
    public function page($slug) {
        $this->db->where('halaman_slug', $slug);
        return $this->db->get('halaman')->row();
    }

    public function get_all_halaman() {
        return $this->db->get('halaman')->result();
    }

    public function page_tambah($data) {
        return $this->db->insert('halaman', $data);
    }

    public function page_update($id, $data) {
        $this->db->where('halaman_id', $id);
        return $this->db->update('halaman', $data);
    }

    public function page_hapus($id) {
        $this->db->where('halaman_id', $id);
        return $this->db->delete('halaman');
    }

    // Method untuk mengambil data berdasarkan kondisi WHERE (alias edit_data)
    public function edit_data($table, $where) {
        return $this->db->get_where($table, $where);
    }

    public function get_latest_articles($limit) {
    $this->db->select('artikel.*, kategori.kategori_nama, pengguna.pengguna_nama');
    $this->db->from('artikel');
    $this->db->join('kategori', 'artikel.artikel_kategori = kategori.kategori_id');
    $this->db->join('pengguna', 'artikel.artikel_author = pengguna.pengguna_id');
    $this->db->where('artikel_status', 'publish');
    $this->db->order_by('artikel_id', 'DESC');
    $this->db->limit($limit);
    return $this->db->get()->result();
}

public function get_portfolio_categories() {
    $this->db->select('nama_kategori, slug_kategori');
    $this->db->from('portfolio_kategori'); 
    $this->db->order_by('nama_kategori', 'ASC');
    return $this->db->get()->result();
}

public function get_latest_portfolio($limit) {
    $this->db->select('portfolio.*, portfolio_kategori.nama_kategori, portfolio_kategori.slug_kategori');
    $this->db->from('portfolio');
    $this->db->join('portfolio_kategori', 'portfolio.id_kategori = portfolio_kategori.id', 'left');
    $this->db->order_by('id', 'DESC');
    $this->db->limit($limit);
    return $this->db->get()->result();
}

}