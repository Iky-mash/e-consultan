<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dokter_model extends CI_Model
{

    // Helper untuk mendapatkan profil_id dokter dari user_id session
    private function get_profil_id($user_id)
    {
        $profil = $this->db->get_where('profil_dokter', ['user_id' => $user_id])->row();
        return $profil ? $profil->id : null;
    }

    // Mengambil profil dokter untuk halaman profil
    public function get_profil($user_id)
    {
        $this->db->select('pd.*, u.nama_lengkap, u.email, s.nama_spesialisasi');
        $this->db->from('profil_dokter pd');
        $this->db->join('users u', 'pd.user_id = u.id');
        $this->db->join('spesialisasi s', 'pd.spesialisasi_id = s.id');
        $this->db->where('pd.user_id', $user_id);
        return $this->db->get()->row();
    }

    // Update profil dokter
    public function update_profil($user_id, $data)
    {
        return $this->db->update('profil_dokter', $data, ['user_id' => $user_id]);
    }

    // Mengambil semua jadwal praktek milik dokter
    public function get_jadwal($user_id)
    {
        $profil_id = $this->get_profil_id($user_id);
        if (!$profil_id) return [];
        return $this->db->where('dokter_id', $profil_id)->get('jadwal_praktek')->result();
    }

    // Menambahkan jadwal baru
    public function tambah_jadwal($data, $user_id)
    {
        $data['dokter_id'] = $this->get_profil_id($user_id);
        if (!$data['dokter_id']) return false;
        return $this->db->insert('jadwal_praktek', $data);
    }

    // Menghapus jadwal
    public function hapus_jadwal($jadwal_id, $user_id)
    {
        $profil_id = $this->get_profil_id($user_id);
        $this->db->where('id', $jadwal_id);
        $this->db->where('dokter_id', $profil_id); // Keamanan agar dokter tidak bisa hapus jadwal orang lain
        return $this->db->delete('jadwal_praktek');
    }

    // Menghitung janji temu dokter
    public function count_appointments($user_id, $status = null)
    {
        $profil_id = $this->get_profil_id($user_id);
        if (!$profil_id) return 0;

        $this->db->where('dokter_id', $profil_id);
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->from('janji_temu')->count_all_results();
    }

    // Mengambil semua janji temu pasien untuk dokter ini
    public function get_appointments($user_id)
    {
        $profil_id = $this->get_profil_id($user_id);
        if (!$profil_id) return [];

        $this->db->select('jt.*, u.nama_lengkap as nama_pasien');
        $this->db->from('janji_temu jt');
        $this->db->join('users u', 'jt.pasien_id = u.id');
        $this->db->where('jt.dokter_id', $profil_id);
        $this->db->order_by('jt.tanggal_temu', 'DESC');
        return $this->db->get()->result();
    }
}
