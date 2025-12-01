<?php

class Booking_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_bookings() {
    $this->db->select('b.*, e.event_name'); 
    $this->db->from('bookings b');
    $this->db->join('events e', 'e.id = b.event_id', 'left');
    $this->db->order_by('b.booking_date', 'DESC');
    $query = $this->db->get();
    return $query->result();
}

     public function save_booking($data) {
        $this->db->insert('bookings',$data);
        return $this->db->insert_id();
    }

    public function get_all() {
    return $this->db->select('b.*, e.event_name')
        ->from('bookings b')
        ->join('events e','e.id=b.event_id')
        ->order_by('b.id','DESC')
        ->get()->result();
}

}
