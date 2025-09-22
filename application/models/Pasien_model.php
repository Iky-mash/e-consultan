<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pasien_model extends CI_Model {

    // Mengambil semua data dokter beserta spesialisasinya
    public function get_all_doctors() {
        $this->db->select('pd.id as dokter_id, u.nama_lengkap, s.nama_spesialisasi, pd.deskripsi');
        $this->db->from('profil_dokter as pd');
        $this->db->join('users as u', 'pd.user_id = u.id');
        $this->db->join('spesialisasi as s', 'pd.spesialisasi_id = s.id');
        return $this->db->get()->result();
    }

    // Mengambil data detail satu dokter
    public function get_doctor_detail($doctor_id) {
        $this->db->select('pd.id as dokter_id, u.nama_lengkap, s.nama_spesialisasi, pd.deskripsi, pd.nomor_str');
        $this->db->from('profil_dokter as pd');
        $this->db->join('users as u', 'pd.user_id = u.id');
        $this->db->join('spesialisasi as s', 'pd.spesialisasi_id = s.id');
        $this->db->where('pd.id', $doctor_id);
        return $this->db->get()->row();
    }

    // Mengambil jadwal praktek seorang dokter
    public function get_doctor_schedules($doctor_id) {
        $this->db->where('dokter_id', $doctor_id);
        $this->db->where('is_active', TRUE);
        return $this->db->get('jadwal_praktek')->result();
    }

    // Menyimpan data janji temu baru ke database
    public function create_appointment($data) {
        return $this->db->insert('janji_temu', $data);
    }

    // Mengambil riwayat janji temu seorang pasien
    public function get_patient_appointments($pasien_id) {
        $this->db->select('jt.*, u.nama_lengkap as nama_dokter, jp.hari, jp.jam_mulai');
        $this->db->from('janji_temu as jt');
        $this->db->join('profil_dokter as pd', 'jt.dokter_id = pd.id');
        $this->db->join('users as u', 'pd.user_id = u.id');
        $this->db->join('jadwal_praktek as jp', 'jt.jadwal_id = jp.id');
        $this->db->where('jt.pasien_id', $pasien_id);
        $this->db->order_by('jt.tanggal_temu', 'DESC');
        return $this->db->get()->result();
    }
}