<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Retrieve user record by username (used for login)
     */
    public function get_user_by_username($username)
    {
        return $this->db->where('username', $username)
                        ->get('users')
                        ->row();
    }

    /** Get all users */
    public function get_all()
    {
        return $this->db->order_by('id_user', 'ASC')
                        ->get('users')
                        ->result();
    }

    /** Get single user by id */
    public function get_by_id($id)
    {
        return $this->db->where('id_user', $id)
                        ->get('users')
                        ->row();
    }

    /** Create a new user. $data should contain nama, username, password (plain), role */
    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert('users', $data);
    }

    /** Update user data (excluding password unless provided) */
    public function update($id, $data)
    {
        if (isset($data['password']) && $data['password'] !== '') {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        } else {
            unset($data['password']);
        }
        return $this->db->where('id_user', $id)
                        ->update('users', $data);
    }
}
?>
