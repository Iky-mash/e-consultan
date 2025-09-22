<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokter extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Middleware Keamanan
        if (!$this->session->userdata('is_logged_in') || $this->session->userdata('role') != 'dokter') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Akses ditolak.</div>');
            redirect('auth');
        }
        $this->load->model('Dokter_model');
        $this->load->library('form_validation');
    }

    private $user_id;

    private function _init()
    {
        $this->user_id = $this->session->userdata('user_id');
    }

    // Halaman Dashboard
    public function index()
    {
        $this->_init();
        $data['title'] = 'Dashboard';
        $data['janji_dijadwalkan'] = $this->Dokter_model->count_appointments($this->user_id, 'dijadwalkan');
        $data['janji_total'] = $this->Dokter_model->count_appointments($this->user_id);

        $this->load->view('templates/dokter_header', $data);
        $this->load->view('dokter/dashboard', $data);
        $this->load->view('templates/dokter_footer');
    }

    // Halaman Kelola Jadwal
    public function jadwal()
    {
        $this->_init();
        $data['title'] = 'Kelola Jadwal Praktek';
        $data['schedules'] = $this->Dokter_model->get_jadwal($this->user_id);

        $this->load->view('templates/dokter_header', $data);
        $this->load->view('dokter/jadwal', $data);
        $this->load->view('templates/dokter_footer');
    }

    // Proses Tambah Jadwal
    public function tambah_jadwal()
    {
        $this->_init();
        $this->form_validation->set_rules('hari', 'Hari', 'required');
        $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'required');
        $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $data = [
                'hari' => $this->input->post('hari'),
                'jam_mulai' => $this->input->post('jam_mulai'),
                'jam_selesai' => $this->input->post('jam_selesai'),
            ];
            if ($this->Dokter_model->tambah_jadwal($data, $this->user_id)) {
                $this->session->set_flashdata('success', 'Jadwal baru berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan jadwal.');
            }
        }
        redirect('dokter/jadwal');
    }

    // Proses Hapus Jadwal
    public function hapus_jadwal($jadwal_id)
    {
        $this->_init();
        if ($this->Dokter_model->hapus_jadwal($jadwal_id, $this->user_id)) {
            $this->session->set_flashdata('success', 'Jadwal berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus jadwal.');
        }
        redirect('dokter/jadwal');
    }

    // Halaman Janji Temu Pasien
    public function janji_temu()
    {
        $this->_init();
        $data['title'] = 'Janji Temu Pasien';
        $data['appointments'] = $this->Dokter_model->get_appointments($this->user_id);

        $this->load->view('templates/dokter_header', $data);
        $this->load->view('dokter/janji_temu', $data);
        $this->load->view('templates/dokter_footer');
    }

    // Halaman Profil
    public function profil()
    {
        $this->_init();
        $data['title'] = 'Profil Saya';
        $data['profil'] = $this->Dokter_model->get_profil($this->user_id);

        $this->form_validation->set_rules('deskripsi', 'Deskripsi', 'trim');

        if ($this->form_validation->run()) {
            $updateData = ['deskripsi' => $this->input->post('deskripsi')];
            if ($this->Dokter_model->update_profil($this->user_id, $updateData)) {
                $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui profil.');
            }
            redirect('dokter/profil');
        }

        $this->load->view('templates/dokter_header', $data);
        $this->load->view('dokter/profil', $data);
        $this->load->view('templates/dokter_footer');
    }
}
