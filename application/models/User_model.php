<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function register_user($data)
    {
        return $this->db->insert('users', $data);
    }

    public function check_login($email)
    {
        $query = $this->db->get_where('users', ['email' => $email]);

        return $query->row_array();
    }
}
