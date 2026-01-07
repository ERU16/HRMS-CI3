<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {

    public function login($username)
{
    $sql = "SELECT u.id, u.username, u.password, u.role, u.employee_id, u.is_active, e.full_name
            FROM users u
            LEFT JOIN employees e ON e.id = u.employee_id
            WHERE u.username = ? AND u.is_active = 1
            LIMIT 1";

    $query = $this->db->query($sql, array($username));
    $row = $query->row();
    if (!$row) {
        log_message('debug', 'Auth_model::login - no user found for username: ' . $username . ' | SQL: ' . $this->db->last_query());
    }
    return $row;
}

}
