<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->model('User_model');
    }

    public function index()
    {
        if ($this->session->userdata('is_logged_in')) {
            $this->redirect_user();
        }

        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Login';
            $this->load->view('auth/login', $data);
        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');


        $user = $this->User_model->check_login($email);

        if ($user) {
            // Jika user ada, verifikasi password
            if (password_verify($password, $user['password'])) {
                // Jika password benar, siapkan data session
                $session_data = [
                    'user_id'       => $user['id'],
                    'email'         => $user['email'],
                    'nama_lengkap'  => $user['nama_lengkap'],
                    'role'          => $user['role'],
                    'is_logged_in'  => TRUE
                ];
                $this->session->set_userdata($session_data);
                $this->redirect_user();
            } else {
                // Jika password salah
                $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Password salah!</div>');
                redirect('auth');
            }
        } else {
            // Jika email tidak terdaftar
            $this->session->set_flashdata('message', '<div class="alert alert-danger" role="alert">Email tidak terdaftar!</div>');
            redirect('auth');
        }
    }

    /**
     * Menampilkan halaman registrasi dan memproses registrasi.
     */
    public function register()
    {
        if ($this->session->userdata('is_logged_in')) {
            $this->redirect_user();
        }

        // Aturan validasi untuk form registrasi
        $this->form_validation->set_rules('nama_lengkap', 'Nama Lengkap', 'required|trim');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]', [
            'is_unique' => 'Email ini sudah terdaftar!'
        ]);
        $this->form_validation->set_rules('password', 'Password', 'required|trim|min_length[6]|matches[password_confirm]');
        $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|trim|matches[password]');

        if ($this->form_validation->run() == FALSE) {
            $data['title'] = 'Registrasi';
            $this->load->view('auth/register', $data);
        } else {
            // Jika validasi berhasil, simpan data user baru
            $data = [
                'nama_lengkap' => htmlspecialchars($this->input->post('nama_lengkap', true)),
                'email' => htmlspecialchars($this->input->post('email', true)),
                'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
                'role' => 'pasien', // Default role untuk registrasi publik
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->User_model->register_user($data);
            $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Registrasi berhasil! Silakan login.</div>');
            redirect('auth');
        }
    }

    /**
     * Proses logout pengguna.
     */
    public function logout()
    {
        // Hapus semua data session
        $this->session->unset_userdata(['user_id', 'email', 'nama_lengkap', 'role', 'is_logged_in']);
        $this->session->sess_destroy();

        $this->session->set_flashdata('message', '<div class="alert alert-success" role="alert">Anda telah berhasil logout.</div>');
        redirect('auth');
    }

    /**
     * Mengarahkan pengguna ke halaman yang sesuai berdasarkan rolenya.
     */
    private function redirect_user()
    {
        $role = $this->session->userdata('role');
        if ($role == 'admin') {
            redirect('admin');
        } elseif ($role == 'dokter') {
            redirect('dokter');
        } else {
            redirect('pasien');
        }
    }
}
