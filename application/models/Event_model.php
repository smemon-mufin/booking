<?php
class Event_model extends CI_Model {

    public function get_events() {
        return $this->db->order_by('id','DESC')->get('events')->result();
    }

    public function get_event($id) {
        return $this->db->where('id',$id)->get('events')->row();
    }

    public function create_event($data) {
        $ins = [
            'event_name' => $data['event_name'],
            'price' => $data['price'],
            'total_tickets' => $data['total_tickets']
        ];
        $this->db->insert('events',$ins);
        return $this->db->insert_id();
    }

    public function delete_event($id) {
        $this->db->where('id',$id)->delete('events');
    }

    public function get_available_tickets($event_id) {
        $event = $this->get_event($event_id);
        if (!$event) return 0;
        $booked = (int)$this->db->select_sum('tickets')->where('event_id',$event_id)->get('bookings')->row()->tickets;
        return max(0, $event->total_tickets - $booked);
    }
}
