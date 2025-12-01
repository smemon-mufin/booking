<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->model('Event_model');
        $this->load->helper('url');
        $this->load->library('form_validation');
    }

    public function events() {
        $data['events'] = $this->Event_model->get_events();
        $this->load->view('templates/header');
        $this->load->view('admin/events', $data);
        $this->load->view('templates/footer');
    }

    public function create_event() {
        $this->form_validation->set_rules('event_name','Event Name','required');
        $this->form_validation->set_rules('price','Price','required|numeric');
        $this->form_validation->set_rules('total_tickets','Total Tickets','required|integer');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('templates/header');
            $this->load->view('admin/create_event');
            $this->load->view('templates/footer');
        } else {
            $this->Event_model->create_event($this->input->post());
            redirect('admin/events');
        }
    }

    public function delete_event($id) {
        $this->Event_model->delete_event($id);
        redirect('admin/events');
    }
}
