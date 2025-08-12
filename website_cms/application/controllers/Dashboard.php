<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('m_login');
        $this->load->model('m_data');
        $this->load->library('session');
        $this->load->library('form_validation');
        date_default_timezone_set('Asia/Jakarta');

        if ($this->session->userdata('status') != "telah_login") {
            redirect('login?alert=belum_login');
        }
    }

    public function index() {
        $data['jumlah_artikel']  = $this->m_data->get_data('artikel')->num_rows();
        $data['jumlah_kategori'] = $this->m_data->get_data('kategori')->num_rows();
        $data['jumlah_pengguna'] = $this->m_data->get_data('pengguna')->num_rows();
        $data['jumlah_halaman']  = $this->m_data->get_data('halaman')->num_rows();
        
        $data['title'] = "Dashboard";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_dashboard');
        $this->load->view('template/v_footer');
    }

    public function pengguna()
{
    $data['pengguna'] = $this->m_data->get_data('pengguna')->result();

    $this->load->view('template/v_header');
    $this->load->view('dashboard/v_pengguna', $data);
    $this->load->view('template/v_footer');
    $this->load->view('template/v_sidebar');
}

public function pengguna_tambah()
{
    $this->load->view('template/v_header');
    $this->load->view('dashboard/v_pengguna_tambah');
    $this->load->view('template/v_footer');
    $this->load->view('template/v_sidebar');
}

public function pengguna_tambah_aksi()
{
    $this->form_validation->set_rules('nama', 'Nama Pengguna', 'required');
    $this->form_validation->set_rules('email', 'Email Pengguna', 'required|is_unique[pengguna.pengguna_email]');
    $this->form_validation->set_rules('username', 'Username Pengguna', 'required|is_unique[pengguna.pengguna_username]');
    $this->form_validation->set_rules('password', 'Password Pengguna', 'required|min_length[8]');
    $this->form_validation->set_rules('level', 'Level Pengguna', 'required');
    $this->form_validation->set_rules('status', 'Status Pengguna', 'required');

    if ($this->form_validation->run() != false) {
        $nama     = $this->input->post('nama');
        $email    = $this->input->post('email');
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        $level    = $this->input->post('level');
        $status   = $this->input->post('status');

        $data = [
            'pengguna_nama'     => $nama,
            'pengguna_email'    => $email,
            'pengguna_username' => $username,
            'pengguna_password' => $password,
            'pengguna_level'    => $level,
            'pengguna_status'   => $status
        ];

        $this->m_data->insert_data('pengguna', $data);
        redirect(base_url() . 'dashboard/pengguna');
    } else {
        $this->load->view('template/v_header');
        $this->load->view('dashboard/v_pengguna_tambah');
        $this->load->view('template/v_footer');
        $this->load->view('template/v_sidebar');
    }
}

public function pengguna_edit($id){
    $where = array(
        'pengguna_id' => $id
    );
    $data['pengguna'] = $this->m_data->edit_data('pengguna', $where)->result();
    $this->load->view('template/v_header');
    $this->load->view('dashboard/v_pengguna_edit', $data);
    $this->load->view('template/v_footer');
    $this->load->view('template/v_sidebar');
}

public function pengguna_update() {
    $this->form_validation->set_rules('nama', 'Nama Pengguna', 'required');
    $this->form_validation->set_rules('email', 'Email Pengguna', 'required');
    $this->form_validation->set_rules('username', 'Username Pengguna', 'required');
    $this->form_validation->set_rules('level', 'Level Pengguna', 'required');
    $this->form_validation->set_rules('status', 'Status Pengguna', 'required');

    if ($this->form_validation->run() != false) {
        $id = $this->input->post('id');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');
        $username = $this->input->post('username');
        $password = md5($this->input->post('password'));
        $level = $this->input->post('level');
        $status = $this->input->post('status');

        if ($this->input->post('password') == "") {
            $data = array(
                'pengguna_nama' => $nama,
                'pengguna_email' => $email,
                'pengguna_username' => $username,
                'pengguna_level' => $level,
                'pengguna_status' => $status
            );
        } else {
            $data = array(
                'pengguna_nama' => $nama,
                'pengguna_email' => $email,
                'pengguna_username' => $username,
                'pengguna_password' => $password,
                'pengguna_level' => $level,
                'pengguna_status' => $status
            );
        }

        $where = array(
            'pengguna_id' => $id
        );

        $this->m_data->update_data('pengguna', $data, $where);
        redirect(base_url() . 'dashboard/pengguna');
    } else {
        $id = $this->input->post('id');
        $where = array(
            'pengguna_id' => $id
        );
        $data['pengguna'] = $this->m_data->get_data('pengguna', $where)->result();
        $this->load->view('template/v_header');
        $this->load->view('dashboard/v_pengguna_edit', $data);
        $this->load->view('template/v_footer');
        $this->load->view('template/v_sidebar');
    }
}

public function pengguna_hapus($id) {
    $where = array(
        'pengguna_id' => $id
    );
    $data['pengguna_hapus'] = $this->m_data->edit_data('pengguna', $where)->row();
    $data['pengguna_lain'] = $this->db->query("SELECT * FROM pengguna WHERE pengguna_id != '$id'")->result();
    $this->load->view('template/v_header');
    $this->load->view('dashboard/v_pengguna_hapus', $data);
    $this->load->view('template/v_footer');
    $this->load->view('template/v_sidebar');
}

public function pengguna_hapus_aksi() {
    $pengguna_hapus = $this->input->post('pengguna_hapus');
    $pengguna_tujuan = $this->input->post('pengguna_tujuan');

    $where = array(
        'pengguna_id' => $pengguna_hapus
    );
    $this->m_data->delete_data('pengguna', $where);

    $w = array(
        'artikel_author' => $pengguna_hapus
    );
    $d = array(
        'artikel_author' => $pengguna_tujuan
    );
    $this->m_data->update_data('artikel', $d, $w);

    redirect(base_url() . 'dashboard/pengguna');
}

    public function page() {
        $data['title'] = 'Manajemen Halaman';
        $data['halaman'] = $this->m_data->get_data('halaman')->result();

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_pages', $data);
        $this->load->view('template/v_footer');
    }

    public function page_tambah() {
    $data['title'] = "Tambah Halaman";

    $this->load->view('template/v_header', $data);
    $this->load->view('template/v_sidebar', $data);
    $this->load->view('dashboard/v_pages_tambah', $data);
    $this->load->view('template/v_footer');
    }

    public function page_aksi() {
    // Validasi form
    $this->form_validation->set_rules('judul', 'Judul', 'required|is_unique[halaman.halaman_judul]');
    $this->form_validation->set_rules('konten', 'Konten', 'required');

    if ($this->form_validation->run() != false) {
        // Ambil inputan
        $judul  = $this->input->post('judul');
        $slug   = strtolower(url_title($judul));
        $konten = $this->input->post('konten');

        // Data untuk insert ke database
        $data = [
            'halaman_judul'  => $judul,
            'halaman_slug'   => $slug,
            'halaman_konten' => $konten
        ];

        // Simpan ke database
        $this->m_data->insert_data('halaman', $data);

        // Redirect ke list halaman
        redirect(base_url('dashboard/page?alert=success'));
    } else {
        // Kalau validasi gagal, tampilkan kembali form tambah
        $data['title'] = 'Tambah Halaman';
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_pages_tambah');
        $this->load->view('template/v_footer');
    }
}

public function page_edit($id) {
    $where = ['halaman_id' => $id];
    
    // [DIKOREKSI] Memanggil nama fungsi yang benar dari M_data.php
    $data['halaman'] = $this->m_data->get_data_by_condition('halaman', $where)->result();

    $data['title'] = 'Edit Halaman';

    $this->load->view('template/v_header', $data);
    $this->load->view('template/v_sidebar', $data);
    $this->load->view('dashboard/v_pages_edit', $data);
    $this->load->view('template/v_footer');
}

    public function page_update() {
    // Validasi input: judul dan konten wajib diisi
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('konten', 'Konten', 'required');

    if ($this->form_validation->run() != false) {
        $id     = $this->input->post('id');
        $judul  = $this->input->post('judul');
        $slug   = strtolower(url_title($judul));
        $konten = $this->input->post('konten');

        $where = ['halaman_id' => $id];
        $data = [
            'halaman_judul'   => $judul,
            'halaman_slug'    => $slug,
            'halaman_konten'  => $konten
        ];

        $this->m_data->update_data('halaman', $data, $where);
        redirect(base_url('dashboard/page'));
    } else {
        // Jika validasi gagal, tampilkan kembali form edit dengan data lama
        $id = $this->input->post('id');
        $where = ['halaman_id' => $id];
        $data['halaman'] = $this->m_data->edit_data('halaman', $where)->result();
        $data['title'] = 'Edit Halaman';

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_pages_edit', $data);
        $this->load->view('template/v_footer');
    }
}

    public function page_hapus($id) {
    $where = [
        'halaman_id' => $id
    ];

    $this->m_data->delete_data('halaman', $where);
    redirect(base_url('dashboard/page'));
}

    // Fitur profil pengguna
public function profil() {
    // Ambil ID pengguna dari session
    $id_pengguna = $this->session->userdata('id');

    // Query untuk ambil data pengguna berdasarkan ID
    $where = array('pengguna_id' => $id_pengguna);
    $data['pengguna'] = $this->m_data->edit_data('pengguna', $where)->result();

    // Tampilkan view edit profil
    $this->load->view('template/v_header');
    $this->load->view('dashboard/v_profil', $data);
    $this->load->view('template/v_footer');
    $this->load->view('template/v_sidebar');
}

    public function profil_update() {
    // rules: nama dan email wajib diisi
    $this->form_validation->set_rules('nama', 'Nama', 'required');
    $this->form_validation->set_rules('email', 'Email', 'required');

    if ($this->form_validation->run() != false) {
        $id = $this->session->userdata('id');
        $nama = $this->input->post('nama');
        $email = $this->input->post('email');

        $where = array(
            'pengguna_id' => $id
        );

        $data = array(
            'pengguna_nama' => $nama,
            'pengguna_email' => $email
        );

        $this->m_data->update_data('pengguna', $data, $where);

        redirect(base_url() . 'dashboard/profil/?alert=sukses');
    } else {
        // Ambil data pengguna dari session
        $id = $this->session->userdata('id');
        $where = array('pengguna_id' => $id);
        $data['pengguna'] = $this->m_data->edit_data('pengguna', $where)->result();

        $this->load->view('template/v_header');
        $this->load->view('dashboard/v_profil', $data);
        $this->load->view('template/v_footer');
    }
}

    // fitur untuk pengaturan website
public function pengaturan() {
    $data['pengaturan'] = $this->m_data->get_data('pengaturan')->row(); // cuma ambil 1 baris
    $this->load->view('template/v_header');
    $this->load->view('dashboard/v_pengaturan', $data);
    $this->load->view('template/v_footer');
    $this->load->view('template/v_sidebar');
}

    public function pengaturan_update()
{
    // Validasi wajib isi
    $this->form_validation->set_rules('nama', 'Nama', 'required');
    $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'required');

    if ($this->form_validation->run() !== FALSE) {
        $nama           = $this->input->post('nama');
        $deskripsi      = $this->input->post('deskripsi');
        $link_facebook  = $this->input->post('link_facebook');
        $link_twitter   = $this->input->post('link_twitter');
        $link_instagram = $this->input->post('link_instagram');
        $link_github    = $this->input->post('link_github');

        // Karena hanya ada 1 record, where bisa kosong
        $where = [];

        $data = array(
            'nama'            => $nama,
            'deskripsi'       => $deskripsi,
            'link_facebook'   => $link_facebook,
            'link_twitter'    => $link_twitter,
            'link_instagram'  => $link_instagram,
            'link_github'     => $link_github
        );

        // Update semua field selain logo
        $this->m_data->update_data('pengaturan', $data, $where);

        // Cek jika user upload file logo
        if (!empty($_FILES['logo']['name'])) {
            $config['upload_path']   = 'assets/website_pict/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $config['max_size']      = 2048;
            $config['file_name']     = 'logo_website_' . time();

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('logo')) {
                $upload_data = $this->upload->data();
                $logo = $upload_data['file_name'];

                // Update kolom logo saja (karena nggak ada ID, update semua record)
                $this->db->update('pengaturan', array('logo' => $logo));
            }
        }

        redirect(base_url('dashboard/pengaturan/?alert=sukses'));
    } else {
        // Validasi gagal, tampilkan ulang form
        $data['pengaturan'] = $this->m_data->get_data('pengaturan')->row(); // cukup satu row aja
        $this->load->view('template/v_header');
        $this->load->view('dashboard/v_pengaturan', $data);
        $this->load->view('template/v_footer');
    }
}


    public function kategori() {
        $data['title'] = "Category";
        $data['kategori'] = $this->m_data->get_data('kategori')->result();

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('kategori/v_kategori', $data);
        $this->load->view('template/v_footer');
    }

    public function kategori_tambah() {
        $data['title'] = 'Add Category';
        $data['menu'] = 'kategori';

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_kategori_tambah', $data);
        $this->load->view('template/v_footer');
    }

    public function kategori_tambah_aksi() {
        $this->form_validation->set_rules('kategori_nama', 'Kategori', 'required');

        if ($this->form_validation->run() != false) {
            $kategori = $this->input->post('kategori_nama');
            $slug     = $this->input->post('kategori_slug');

            $data = array(
                'kategori_nama' => $kategori,
                'kategori_slug' => strtolower(url_title($slug))
            );

            $this->m_data->insert_data('kategori', $data);
            redirect(base_url('dashboard/kategori'));
        } else {
            $data['kategori'] = $this->m_data->get_data('kategori')->result();
            $this->load->view('template/v_header');
            $this->load->view('kategori/v_kategori', $data);
            $this->load->view('template/v_footer');
        }
    }

    public function kategori_edit($id) {
        $where = array('kategori_id' => $id);
        $data['kategori'] = $this->m_data->edit_data('kategori', $where)->result();
        $data['title'] = 'Edit Kategori';
        $data['menu'] = 'kategori';

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_kategori_edit', $data);
        $this->load->view('template/v_footer');
    }

    public function kategori_update() {
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');
        $this->form_validation->set_rules('slug', 'Slug', 'required');

        if ($this->form_validation->run() != false) {
            $id = $this->input->post('id');
            $kategori_nama = $this->input->post('kategori');
            $slug_input = $this->input->post('slug');

            $where = ['kategori_id' => $id];
            $data = [
                'kategori_nama' => $kategori_nama,
                'kategori_slug' => strtolower(url_title($slug_input))
            ];

            $this->m_data->update_data('kategori', $data, $where);
            redirect('dashboard/kategori?alert=update_sukses');
        } else {
            $id = $this->input->post('id');
            redirect('dashboard/kategori_edit/' . $id . '?alert=validasi_gagal');
        }
    }

    public function kategori_hapus($id) {
        $where = ['kategori_id' => $id];
        $this->m_data->delete_data('kategori', $where);
        redirect('dashboard/kategori?alert=hapus_sukses');
    }

    public function artikel() {
        $data['title'] = 'Article Data';

        $data['artikel'] = $this->db->query("SELECT * FROM artikel JOIN kategori ON artikel_kategori = kategori_id JOIN pengguna ON artikel_author = pengguna_id ORDER BY artikel_id DESC")->result();

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('artikel/v_artikel', $data);
        $this->load->view('template/v_footer');
    }

    public function artikel_tambah() {
        $data['title'] = "Add Article";
        $data['kategori'] = $this->m_data->get_data('kategori')->result();

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_artikel_tambah', $data);
        $this->load->view('template/v_footer');
    }

    public function artikel_aksi() {
        $this->form_validation->set_rules('judul', 'Judul', 'required|is_unique[artikel.artikel_judul]');
        $this->form_validation->set_rules('konten', 'Konten', 'required');
        $this->form_validation->set_rules('kategori', 'Kategori', 'required');

        if (empty($_FILES['sampul']['name'])) {
            $this->form_validation->set_rules('sampul', 'Gambar Sampul', 'required');
        }

        if ($this->form_validation->run() !== FALSE) {
            $config['upload_path'] = 'assets/sampul_pict/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size'] = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('sampul')) {
                $gambar   = $this->upload->data();
                $tanggal  = date('Y-m-d H:i:s');
                $judul    = $this->input->post('judul');
                $slug     = strtolower(url_title($judul));
                $konten   = $this->input->post('konten');
                $sampul   = $gambar['file_name'];
                $author   = $this->session->userdata('id');
                $kategori = $this->input->post('kategori');
                $status   = $this->input->post('status');

                $data = array(
                    'artikel_tanggal'  => $tanggal,
                    'artikel_judul'    => $judul,
                    'artikel_slug'     => $slug,
                    'artikel_konten'   => $konten,
                    'artikel_sampul'   => $sampul,
                    'artikel_author'   => $author,
                    'artikel_kategori' => $kategori,
                    'artikel_status'   => $status
                );

                $this->m_data->insert_data('artikel', $data);
                redirect(base_url('dashboard/artikel'));
            } else {
                $data['gambar_error'] = $this->upload->display_errors();
            }
        }

        $data['kategori'] = $this->m_data->get_data('kategori')->result();
        $this->load->view('template/v_header');
        $this->load->view('dashboard/v_artikel_tambah', $data);
        $this->load->view('template/v_footer');
    }

    public function artikel_edit($id) {
    $where = array('artikel_id' => $id);
    $data['artikel'] = $this->m_data->edit_data('artikel', $where)->result();
    $data['kategori'] = $this->m_data->get_data('kategori')->result();
    $data['title'] = 'Edit Article';

    $this->load->view('template/v_header', $data);
    $this->load->view('template/v_sidebar', $data);
    $this->load->view('dashboard/v_artikel_edit', $data);
    $this->load->view('template/v_footer');
    }

    public function artikel_update() {
    // Validasi input
    $this->form_validation->set_rules('judul', 'Judul', 'required');
    $this->form_validation->set_rules('konten', 'Konten', 'required');
    $this->form_validation->set_rules('kategori', 'Kategori', 'required');

    $id = $this->input->post('id');
    $where = array('artikel_id' => $id);

    if ($this->form_validation->run() !== FALSE) {
        $judul    = $this->input->post('judul');
        $slug     = strtolower(url_title($judul));
        $konten   = $this->input->post('konten');
        $kategori = $this->input->post('kategori');
        $status   = $this->input->post('status');

        // Data artikel yang akan diperbarui
        $data = array(
            'artikel_judul'    => $judul,
            'artikel_slug'     => $slug,
            'artikel_konten'   => $konten,
            'artikel_kategori' => $kategori,
            'artikel_status'   => $status
        );

        // Update artikel tanpa gambar dulu
        $this->m_data->update_data('artikel', $data, $where);

        // Jika ada file gambar diunggah
        if (!empty($_FILES['sampul']['name'])) {
            $config['upload_path']   = './assets/sampul_pict/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg|webp';
            $config['max_size']      = 2048;

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('sampul')) {
                $gambar = $this->upload->data();
                $data_sampul = array('artikel_sampul' => $gambar['file_name']);
                $this->m_data->update_data('artikel', $data_sampul, $where);
            } else {
                // Jika upload gagal, munculkan form lagi dengan pesan error
                $data['gambar_error'] = $this->upload->display_errors();
                $data['artikel'] = $this->m_data->edit_data('artikel', $where)->result();
                $data['kategori'] = $this->m_data->get_data('kategori')->result();
                $data['title'] = 'Edit Artikel';

                $this->load->view('template/v_header', $data);
                $this->load->view('template/v_sidebar', $data);
                $this->load->view('dashboard/v_artikel_edit', $data);
                $this->load->view('template/v_footer');
                return;
            }
        }

        // Sukses update
        redirect(base_url('dashboard/artikel?alert=update_sukses'));

    } else {
        // Validasi gagal, munculkan form lagi
        $data['artikel'] = $this->m_data->edit_data('artikel', $where)->result();
        $data['kategori'] = $this->m_data->get_data('kategori')->result();
        $data['title'] = 'Edit Artikel';

        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_artikel_edit', $data);
        $this->load->view('template/v_footer');
    }
}

public function artikel_hapus($id) {
    // Cek apakah data ada
    $where = ['artikel_id' => $id];
    $artikel = $this->m_data->edit_data('artikel', $where)->row();

    // Kalau ada datanya, lanjut hapus
    if ($artikel) {
        // Hapus file gambar sampul (kalau ada)
        $sampul_path = FCPATH . 'assets/sampul_pict/' . $artikel->artikel_sampul;
        if (file_exists($sampul_path) && is_file($sampul_path)) {
            unlink($sampul_path);
        }

        // Hapus dari database
        $this->m_data->delete_data('artikel', $where);
        redirect(base_url('dashboard/artikel?alert=hapus_sukses'));
    } else {
        // Kalau nggak ada datanya, bisa redirect ke 404 atau tampilkan pesan error
        show_404();
    }
}

    public function password() {
        $data['title'] = "Change Password";
        $this->load->view('template/v_header', $data);
        $this->load->view('template/v_sidebar', $data);
        $this->load->view('dashboard/v_password');
        $this->load->view('template/v_footer');
    }

    public function ganti_password_aksi() {
        $this->form_validation->set_rules('password_lama', 'Password Lama', 'required');
        $this->form_validation->set_rules('password_baru', 'Password Baru', 'required|min_length[5]');
        $this->form_validation->set_rules('konfirmasi_password', 'Konfirmasi Password', 'required|matches[password_baru]');

        if ($this->form_validation->run() != false) {
            $id = $this->session->userdata('id');
            $password_lama = $this->input->post('password_lama');
            $password_baru = $this->input->post('password_baru');

            $where = array(
                'pengguna_id' => $id,
                'pengguna_password' => md5($password_lama)
            );

            $cek = $this->m_login->cek_login('pengguna', $where)->num_rows();

            if ($cek > 0) {
                $data = array('pengguna_password' => md5($password_baru));
                $this->m_data->update_data('pengguna', $data, ['pengguna_id' => $id]);
                redirect('dashboard/password?alert=sukses');
            } else {
                redirect('dashboard/password?alert=gagal');
            }
        } else {
            $this->password();
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('login?alert=logout');
    }
}