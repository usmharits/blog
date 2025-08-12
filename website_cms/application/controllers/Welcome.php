<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    protected $data = array();
    private $pengaturan;

    public function __construct() {
        parent::__construct();
        $this->load->model('m_data');
        $this->load->helper(['url', 'text']);
        $this->load->library('pagination');

        $this->pengaturan = $this->m_data->get_data('pengaturan')->row();
        $this->data['menu_halaman'] = $this->m_data->get_data('halaman')->result();
        $this->data['pengaturan'] = $this->pengaturan;
    }

    public function index() {
        // Ambil semua data yang dibutuhkan untuk homepage
        $latest_articles = $this->m_data->get_latest_articles(3);
        $portfolio_items = $this->m_data->get_latest_portfolio(6); // Menggunakan fungsi yang benar
        $layanan_items = $this->db->where('status', 'tampil')->order_by('urutan', 'ASC')->get('layanan')->result();

        $page_data = [
            'artikel'            => $latest_articles,
            'portfolio_items'    => $portfolio_items,
            'portfolio_kategori' => $this->m_data->get_portfolio_categories(),
            'layanan_items'      => $layanan_items, // Data layanan ditambahkan
            'title'              => "Home",
            'active_menu'        => 'home',
            'meta_keyword'       => $this->pengaturan->keyword,
            'meta_description'   => $this->pengaturan->deskripsi
        ];
        
        $data = array_merge($this->data, $page_data);

        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_homepage', $data);
        $this->load->view('frontend/v_footer', $data);
    }

    public function single($slug) {
        $artikel = $this->m_data->get_artikel_by_slug($slug);

        if (!$artikel) {
            show_404();
        }

        $page_data = [
            'artikel'         => $artikel,
            'artikel_terbaru' => $this->m_data->get_latest_articles(5),
            'title'           => $artikel->artikel_judul,
            'active_menu'     => 'blog',
            'meta_keyword'    => $artikel->kategori_nama,
            'meta_description' => substr(strip_tags($artikel->artikel_konten), 0, 150)
        ];
        
        $data = array_merge($this->data, $page_data);
        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_single', $data);
        $this->load->view('frontend/v_footer', $data);
    }

    // application/controllers/Welcome.php

// Di dalam file application/controllers/Welcome.php

public function portfolio_detail($id) {
    $this->db->select('portfolio.*, portfolio_kategori.nama_kategori, portfolio_kategori.slug_kategori');
    $this->db->from('portfolio');
    // [DIKOREKSI] Menggunakan nama kolom yang benar sesuai database Anda
    $this->db->join('portfolio_kategori', 'portfolio.id_kategori = portfolio_kategori.id', 'left');
    $this->db->where('portfolio.id', $id);
    $portfolio = $this->db->get()->row();

    if (empty($portfolio)) {
        show_404();
    }

    $page_data = [
        'portfolio'   => $portfolio,
        'title'       => $portfolio->judul,
        'active_menu' => 'home'
    ];
    
    $data = array_merge($this->data, $page_data);

    $this->load->view('frontend/v_header', $data);
    $this->load->view('frontend/v_portfolio_detail', $data);
    $this->load->view('frontend/v_footer', $data);
}

    public function search() {
        $keyword = $this->input->get('q', TRUE);
        
        $page_data = [
            'artikel'     => $this->m_data->cari_artikel($keyword),
            'title'       => 'Hasil Pencarian untuk: "' . $keyword . '"',
            'keyword'     => $keyword,
            'active_menu' => 'blog'
        ];
        
        $data = array_merge($this->data, $page_data);
        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_search_result', $data);
        $this->load->view('frontend/v_footer', $data);
    }

    public function blog($offset = 0) {
        $config['base_url'] = base_url('blog');
        $config['total_rows'] = $this->m_data->get_total_artikel_publish();
        $config['per_page'] = 6;
        $config['uri_segment'] = 2;
        $this->pagination->initialize($config);

        $page_data = [
            'artikel'           => $this->m_data->get_artikel_paginated($config['per_page'], $offset),
            'title'             => "Blog",
            'active_menu'       => 'blog',
            'meta_keyword'      => "Blog, Artikel, " . $this->pengaturan->keyword,
            'meta_description'  => "Kumpulan artikel dari " . $this->pengaturan->nama
        ];
        
        $data = array_merge($this->data, $page_data);
        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_blog', $data);
        $this->load->view('frontend/v_footer', $data);
    }

    public function kategori($slug, $offset = 0) {
        $kategori = $this->m_data->get_data_by_condition('kategori', ['kategori_slug' => $slug])->row();
        if (empty($kategori)) { show_404(); }

        $id_kategori = $kategori->kategori_id;
        $config['base_url'] = base_url('kategori/' . $slug);
        $config['total_rows'] = $this->m_data->get_total_artikel_by_kategori($id_kategori);
        $config['per_page'] = 6;
        $config['uri_segment'] = 3;
        $this->pagination->initialize($config);

        $page_data = [
            'artikel'           => $this->m_data->get_artikel_by_kategori($id_kategori, $config['per_page'], $offset),
            'title'             => "Kategori: " . $kategori->kategori_nama,
            'kategori_sekarang' => $kategori,
            'active_menu'       => 'blog'
        ];
        $data = array_merge($this->data, $page_data);
        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_blog', $data);
        $this->load->view('frontend/v_footer', $data);
    }

    public function page($slug) {
        $halaman = $this->m_data->get_data_by_condition('halaman', ['halaman_slug' => $slug])->row();
        if (empty($halaman)) { show_404(); }

        $active_menu = '';
        if ($slug == 'about') { $active_menu = 'about'; } // contoh

        $page_data = [
            'halaman'       => $halaman,
            'title'         => $halaman->halaman_judul,
            'active_menu'   => $active_menu,
            'meta_keyword'  => $halaman->halaman_judul . ", " . $this->pengaturan->keyword,
            'meta_description' => substr(strip_tags($halaman->halaman_konten), 0, 150)
        ];
        
        $data = array_merge($this->data, $page_data);
        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_page', $data);
        $this->load->view('frontend/v_footer', $data);
    }

    public function notfound() {
        $this->output->set_status_header('404'); 
        $page_data = [ 'title' => "404 Page Not Found", 'active_menu' => '' ];
        $data = array_merge($this->data, $page_data);
        $this->load->view('frontend/v_header', $data);
        $this->load->view('frontend/v_404', $data);
        $this->load->view('frontend/v_footer', $data);
    }
}