        <?php
        defined('BASEPATH') OR exit('No direct script access allowed');

        class Booking extends CI_Controller {

            public function __construct() {
                parent::__construct();
                $this->load->model('Event_model');
                $this->load->model('Booking_model');
                $this->load->library('form_validation');
                $this->load->library('email');
                $this->load->model('Country_model');
            }

            public function index() {
                $data['events'] = $this->Event_model->get_events();
                $data['countries'] = $this->Country_model->get_all();
                
                $this->load->view('templates/header');
                $this->load->view('booking/form', $data);
                $this->load->view('templates/footer');
            }

            public function event_details($id = 0) {
                $event = $this->Event_model->get_event($id);
                if (!$event) {
                    echo json_encode(['status'=>false, 'message'=>'Event not found']);
                    return;
                }
                $available = $this->Event_model->get_available_tickets($id);
                echo json_encode(['status'=>true, 'event'=>$event, 'available'=>$available]);
            }

    public function list_bookings() {
        $this->load->model('Booking_model');
        $data['bookings'] = $this->Booking_model->get_all_bookings();

        $this->load->view('templates/header');
        $this->load->view('booking/list', $data);
        $this->load->view('templates/footer');
    }
            public function ajax_validate() {
                $this->form_validation->set_rules('name','Name','required|trim');
                $this->form_validation->set_rules('email','Email','required|valid_email|trim');
                $this->form_validation->set_rules('phone','Phone','required|trim');
                $this->form_validation->set_rules('citizenship','Citizenship','required|trim');
                $this->form_validation->set_rules('event_id','Event','required|integer');
                $this->form_validation->set_rules('tickets','Tickets','required|integer|greater_than_equal_to[1]|less_than_equal_to[4]');
                $this->form_validation->set_rules('booking_date','Booking Date','required');
                $this->form_validation->set_rules('booking_time','Booking Time','required');

                if ($this->form_validation->run() == FALSE) {
                    $errors = $this->form_validation->error_array();
                    echo json_encode(['status'=>false,'errors'=>$errors]);
                    return;
                }

                $booking_date = $this->input->post('booking_date');
                $booking_time = $this->input->post('booking_time');
                $event_id = (int)$this->input->post('event_id');
                $tickets = (int)$this->input->post('tickets');

                $nextYear = date('Y') + 1;
                if (!preg_match("/^{$nextYear}-02-\\d{2}$/", $booking_date)) {
                    echo json_encode(['status'=>false,'errors'=>['booking_date'=>'Booking allowed only in February ' . $nextYear]]);
                    return;
                }

                if (strtotime($booking_time) < strtotime('10:00') || strtotime($booking_time) > strtotime('16:00')) {
                    echo json_encode(['status'=>false,'errors'=>['booking_time'=>'Booking time must be between 10:00 and 16:00']]);
                    return;
                }

                $available = $this->Event_model->get_available_tickets($event_id);
                if ($tickets > $available) {
                    echo json_encode(['status'=>false,'errors'=>['tickets'=>'Only '.$available.' tickets left for selected event']]);
                    return;
                }

                echo json_encode(['status'=>true]);
            }

            public function submit() {
                $this->form_validation->set_rules('name','Name','required|trim');
                $this->form_validation->set_rules('email','Email','required|valid_email|trim');
                $this->form_validation->set_rules('phone','Phone','required|trim');
                $this->form_validation->set_rules('citizenship','Citizenship','required|trim');
                $this->form_validation->set_rules('event_id','Event','required|integer');
                $this->form_validation->set_rules('tickets','Tickets','required|integer|greater_than_equal_to[1]|less_than_equal_to[4]');
                $this->form_validation->set_rules('booking_date','Booking Date','required');
                $this->form_validation->set_rules('booking_time','Booking Time','required');

                if ($this->form_validation->run() == FALSE) {
                    echo json_encode(['status'=>false,'errors'=>$this->form_validation->error_array()]);
                    return;
                }

                $booking_date = $this->input->post('booking_date');
                $booking_time = $this->input->post('booking_time');
                $event_id = (int)$this->input->post('event_id');
                $tickets = (int)$this->input->post('tickets');
                $nextYear = date('Y') + 1;

                if (!preg_match("/^{$nextYear}-02-\\d{2}$/", $booking_date)) {
                    echo json_encode(['status'=>false,'errors'=>['booking_date'=>'Booking allowed only in February ' . $nextYear]]);
                    return;
                }
                if (strtotime($booking_time) < strtotime('10:00') || strtotime($booking_time) > strtotime('16:00')) {
                    echo json_encode(['status'=>false,'errors'=>['booking_time'=>'Booking time must be between 10:00 and 16:00']]);
                    return;
                }

                $available = $this->Event_model->get_available_tickets($event_id);
                if ($tickets > $available) {
                    echo json_encode(['status'=>false,'errors'=>['tickets'=>'Only '.$available.' tickets left']]);
                    return;
                }

                $data = [
                    'user_name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'phone' => $this->input->post('phone'),
                    'citizenship' => $this->input->post('citizenship'),
                    'event_id' => $event_id,
                    'tickets' => $tickets,
                    'booking_date' => $booking_date,
                    'booking_time' => $booking_time
                ];

                $insert_id = $this->Booking_model->save_booking($data);

                if ($insert_id) {
                    $this->_send_emails($data);
                    echo json_encode(['status'=>true,'message'=>'Booking successful']);
                } else {
                    echo json_encode(['status'=>false,'errors'=>['general'=>'Unable to save booking, try again']]);
                }
            }

            private function _send_emails($data) {
                $message = "Booking Confirmation:\n";
                $message .= "Name: {$data['user_name']}\n";
                $message .= "Email: {$data['email']}\n";
                $message .= "Phone: {$data['phone']}\n";
                $message .= "Citizenship: {$data['citizenship']}\n";
                $message .= "Tickets: {$data['tickets']}\n";
                $message .= "Date: {$data['booking_date']} Time: {$data['booking_time']}\n";

                $this->email->from('no-reply@yoursite.com','Event Booking');
                $this->email->to($data['email']);
                $this->email->subject('Booking Confirmation');
                $this->email->message($message);
                $this->email->send();

                $this->email->from('no-reply@yoursite.com','Event Booking');
                $this->email->to('admin@yoursite.com');
                $this->email->subject('New Booking Received');
                $this->email->message($message);
                $this->email->send();
            }
        }
