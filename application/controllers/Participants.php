<?php

class Participants extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('model_participants');
        $this->load->model('model_keywords');
        if (!in_array('viewParticipant', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
    }

    public function index()
    {
        $this->form_validation->set_rules('keyword', 'Station', 'required');
        $this->form_validation->set_rules('datepicker', 'Date', 'required');

        $id = $this->session->userdata('id');
        $userkeywords_data = $this->model_keywords->getUserKeywords($id);

        $result = array();
        
        $this->data['userkeywords_data'] = $userkeywords_data;
        if ($this->form_validation->run() == true) {
            // true case
            $old_date_timestamp = strtotime($this->input->post('datepicker'));
            $date = date('Y-m-d', $old_date_timestamp);
            $date_exists = $this->model_participants->check_date($date, $this->input->post('keyword'));
            if ($date_exists == true) {
                $participants = $this->model_participants->getParticipantData($date, $this->input->post('keyword'));

                if ($participants) {
                    $this->data['participants_data'] = $participants;
                    $this->render_template('participants', $this->data);
                } else {
                    $this->data['errors'] = 'An error occured';
                    $this->render_template('participant_date', $this->data);
                }
            } else {
                $this->data['errors'] = 'No participants available for that date';

                $this->render_template('participant_date', $this->data);
            }
        } else {
            // false case
            $this->render_template('participant_date');
        }
    }

    public function check_date()
    {
        $id = $this->session->userdata('id');
        $userkeywords_data = $this->model_keywords->getActiveUserKeywords($id);

        $this->data['userkeywords_data'] = $userkeywords_data;

        $this->render_template('participant_date', $this->data);
    }
}
/** End of file Pages.php **/
