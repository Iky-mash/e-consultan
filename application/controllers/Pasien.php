<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pasien extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Memuat model yang akan digunakan
        $this->load->model('Pasien_model');
        $this->load->library('form_validation');

        // Middleware untuk cek session
        if (!$this->session->userdata('is_logged_in') || $this->session->userdata('role') != 'pasien') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Anda harus login sebagai pasien untuk mengakses halaman ini.</div>');
            redirect('auth');
        }
    }

    // Halaman dashboard utama pasien
    public function index()
    {
        $data['title'] = 'Dashboard Pasien';
        $data['user'] = $this->session->userdata('nama_lengkap');
        $this->load->view('templates/header', $data);
        $this->load->view('pasien/dashboard', $data);
        $this->load->view('templates/footer');
    }

    // Halaman untuk mencari dokter
    public function cari_dokter()
    {
        $data['title'] = 'Cari Dokter';
        $data['doctors'] = $this->Pasien_model->get_all_doctors();
        $this->load->view('templates/header', $data);
        $this->load->view('pasien/cari_dokter', $data);
        $this->load->view('templates/footer');
    }

    // Halaman untuk melihat detail dokter dan jadwalnya
    public function detail_dokter($doctor_id)
    {
        $data['title'] = 'Detail Dokter';
        $data['doctor'] = $this->Pasien_model->get_doctor_detail($doctor_id);
        $data['schedules'] = $this->Pasien_model->get_doctor_schedules($doctor_id);

        if (!$data['doctor']) {
            show_404();
        }

        $this->load->view('templates/header', $data);
        $this->load->view('pasien/detail_dokter', $data);
        $this->load->view('templates/footer');
    }

    // Fungsi untuk memproses pembuatan janji temu
    public function buat_janji()
    {
        $this->form_validation->set_rules('tanggal_temu', 'Tanggal Temu', 'required');
        $this->form_validation->set_rules('jadwal_id', 'Jadwal', 'required');
        $this->form_validation->set_rules('keluhan', 'Keluhan', 'required');

        $dokter_id = $this->input->post('dokter_id');
        $jadwal_id = $this->input->post('jadwal_id');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal membuat janji! Semua field wajib diisi.</div>');
            redirect('pasien/detail_dokter/' . $dokter_id);
        } else {
            // --- PERUBAHAN DIMULAI DARI SINI ---

            // 1. Ambil detail jadwal dari database untuk mendapatkan jam mulai
            $jadwal = $this->db->get_where('jadwal_praktek', ['id' => $jadwal_id])->row();

            // 2. Pastikan jadwal ditemukan sebelum melanjutkan
            if (!$jadwal) {
                $this->session->set_flashdata('message', '<div class="alert alert-danger">Jadwal yang dipilih tidak valid.</div>');
                redirect('pasien/detail_dokter/' . $dokter_id);
                return; // Hentikan eksekusi
            }

            // 3. Siapkan data untuk disimpan, sekarang dengan 'jam_temu'
            $data = [
                'pasien_id' => $this->session->userdata('user_id'),
                'dokter_id' => $dokter_id,
                'jadwal_id' => $jadwal_id,
                'tanggal_temu' => $this->input->post('tanggal_temu'),
                'jam_temu' => $jadwal->jam_mulai, // <-- TAMBAHKAN BARIS INI
                'keluhan' => htmlspecialchars($this->input->post('keluhan')),
                'status' => 'dijadwalkan',
                'created_at' => date('Y-m-d H:i:s')
            ];

            // --- PERUBAHAN SELESAI ---

            $this->Pasien_model->create_appointment($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success">Janji temu berhasil dibuat!</div>');
            redirect('pasien/riwayat');
        }
    }

    // Halaman untuk melihat riwayat janji temu
    public function riwayat()
    {
        $data['title'] = 'Riwayat Janji Temu';
        $pasien_id = $this->session->userdata('user_id');
        $data['appointments'] = $this->Pasien_model->get_patient_appointments($pasien_id);

        $this->load->view('templates/header', $data);
        $this->load->view('pasien/riwayat_janji', $data);
        $this->load->view('templates/footer');
    }
}
