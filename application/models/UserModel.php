<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UserModel extends CI_Model
{
    public function get_by_email($email)
    {
        return $this->db->get_where('users', array('user_email' => $email))->row();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('users', array('user_id' => $id))->row();
    }
}