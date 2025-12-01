<?php
class Country_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        return $this->db->order_by('name','ASC')->get('countries')->result();
    }
}
