<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('is_logged_in') || $this->session->userdata('role') != 'admin') {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Akses ditolak. Silakan login sebagai admin.</div>');
            redirect('auth');
        }
        $this->load->model('Admin_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['title'] = 'Dashboard';
        $data['total_dokter'] = $this->Admin_model->count_users_by_role('dokter');
        $data['total_pasien'] = $this->Admin_model->count_users_by_role('pasien');
        $data['total_janji'] = $this->Admin_model->count_appointments();

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('templates/admin_footer');
    }

    // Halaman Kelola Dokter
    public function dokter()
    {
        $data['title'] = 'Kelola Dokter';
        $data['doctors'] = $this->Admin_model->get_doctors_with_details();
        $data['specializations'] = $this->Admin_model->get_all_specializations();

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/dokter_index', $data);
        $this->load->view('templates/admin_footer');
    }

    // Proses Tambah Dokter
    public function tambah_dokter()
    {
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('spesialisasi_id', 'Spesialisasi', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
        } else {
            $userData = [
                'nama_lengkap' => $this->input->post('nama_lengkap'),
                'email' => $this->input->post('email'),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => 'dokter'
            ];
            $doctorData = [
                'spesialisasi_id' => $this->input->post('spesialisasi_id'),
                'nomor_str' => $this->input->post('nomor_str')
            ];

            if ($this->Admin_model->insert_doctor($userData, $doctorData)) {
                $this->session->set_flashdata('success', 'Dokter berhasil ditambahkan.');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan dokter.');
            }
        }
        redirect('admin/dokter');
    }

    // Proses Hapus Dokter
    public function hapus_dokter($user_id)
    {
        if ($this->Admin_model->delete_doctor($user_id)) {
            $this->session->set_flashdata('success', 'Dokter berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus dokter.');
        }
        redirect('admin/dokter');
    }

    // Halaman Kelola Spesialisasi
    public function spesialisasi()
    {
        $data['title'] = 'Kelola Spesialisasi';
        $data['specializations'] = $this->Admin_model->get_all_specializations();

        $this->form_validation->set_rules('nama_spesialisasi', 'Nama Spesialisasi', 'required|is_unique[spesialisasi.nama_spesialisasi]');
        if ($this->form_validation->run()) {
            $this->Admin_model->insert_specialization(['nama_spesialisasi' => $this->input->post('nama_spesialisasi')]);
            $this->session->set_flashdata('success', 'Spesialisasi baru berhasil ditambahkan.');
            redirect('admin/spesialisasi');
        }

        $this->load->view('templates/admin_header', $data);
        $this->load->view('admin/spesialisasi_index', $data);
        $this->load->view('templates/admin_footer');
    }

    // Proses Hapus Spesialisasi
    public function hapus_spesialisasi($id)
    {
        $this->Admin_model->delete_specialization($id);
        $this->session->set_flashdata('success', 'Spesialisasi berhasil dihapus.');
        redirect('admin/spesialisasi');
    }
}
