<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{

    // Menghitung jumlah user berdasarkan role
    public function count_users_by_role($role)
    {
        return $this->db->where('role', $role)->from('users')->count_all_results();
    }

    // Menghitung jumlah janji temu
    public function count_appointments()
    {
        return $this->db->count_all('janji_temu');
    }

    // Mengambil semua data dokter dengan detailnya
    public function get_doctors_with_details()
    {
        $this->db->select('u.id as user_id, u.nama_lengkap, u.email, s.nama_spesialisasi, pd.id as dokter_id');
        $this->db->from('users u');
        $this->db->join('profil_dokter pd', 'u.id = pd.user_id');
        $this->db->join('spesialisasi s', 'pd.spesialisasi_id = s.id');
        $this->db->where('u.role', 'dokter');
        return $this->db->get()->result();
    }

    // Mengambil semua data spesialisasi
    public function get_all_specializations()
    {
        return $this->db->order_by('nama_spesialisasi', 'ASC')->get('spesialisasi')->result();
    }

    // Menambahkan data dokter baru (user & profil)
    public function insert_doctor($userData, $doctorData)
    {
        $this->db->trans_start();
        $this->db->insert('users', $userData);
        $userId = $this->db->insert_id(); // Mendapatkan ID dari user yang baru saja di-insert
        $doctorData['user_id'] = $userId;
        $this->db->insert('profil_dokter', $doctorData);
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    // Menghapus dokter (cascading delete akan menghapus profilnya juga)
    public function delete_doctor($user_id)
    {
        return $this->db->delete('users', ['id' => $user_id]);
    }

    // CRUD Spesialisasi
    public function insert_specialization($data)
    {
        return $this->db->insert('spesialisasi', $data);
    }

    public function delete_specialization($id)
    {
        return $this->db->delete('spesialisasi', ['id' => $id]);
    }
}
