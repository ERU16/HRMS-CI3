<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_regist extends CI_Model {
    
    public function __construct() {
        parent::__construct();
    }
    
    public function register($data) {
        return $this->db->insert('users', $data);
    }
}