<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu_model extends CI_Model {
    public function getSubMenu(){
        $query = "SELECT `user_sub_menu`.*, `menu`.`nama_menu`
                  FROM `user_sub_menu` JOIN `menu`
                  ON `user_sub_menu`.`menu_id` = `menu`.`id`
                ";
        return $this->db->query($query)->result_array();
    }
}