<?php

class Winners extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->not_logged_in();
        $this->load->model('model_winners');
        $this->load->model('model_keywords');
        if (!in_array('createWinner', $this->permission) || !in_array('viewWinner', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
    }

    
    // select winner view
    public function create()
    {
        if (!in_array('viewWinner', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
        
        $this->form_validation->set_rules('keyword', 'Station', 'required');
        $this->form_validation->set_rules('datepicker', 'Date', 'required');

        $id = $this->session->userdata('id');
        $userkeywords_data = $this->model_keywords->getUserKeywords($id);

        $this->data['userkeywords_data'] = $userkeywords_data;
        // if a form is submitted
        if ($this->form_validation->run() == true) {
            // true case
            $old_date_timestamp = strtotime($this->input->post('datepicker'));
            $station_keyword = $this->input->post('keyword');
            $date = date('Y-m-d', $old_date_timestamp);
            $date_exists = $this->model_winners->check_date($date, $station_keyword);
            // If a winner hasn't been chosen
            // then continue
            if ($date_exists == false) {
                $participant_winner = $this->model_winners->getParticipantData($date, $station_keyword);

                if ($participant_winner) {
                    foreach ($participant_winner as $k => $v) {
                        $winner_data =array(
                        'TransactionType' => $v['TransactionType'],
                        'TransID' => $v['TransID'],
                        'TransTime' => $v['TransTime'],
                        'TransAmount' => $v['TransAmount'],
                        'BusinessShortCode' => $v['BusinessShortCode'],
                        'BillRefNumber' => $v['BillRefNumber'],
                        'InvoiceNumber' => $v['InvoiceNumber'],
                        'MSISDN' => $v['MSISDN'],
                        'FirstName' => $v['FirstName'],
                        'MiddleName' => $v['MiddleName'],
                        );
                    }

                    // insert winnner in the DB
                    $insert_winner = $this->model_winners->create_winner($winner_data);
                    if ($insert_winner == true) {
                        $this->data['success'] = 'Winner selected successfully';
                        $this->render_template('create_winners', $this->data);
                    } else {
                        $this->data['errors'] = 'An error occured!! Please make sure that there are MPESA participants.';
                        $this->render_template('create_winners', $this->data);
                    }
                } else {
                    $this->data['errors'] = 'An error occured';
                    $this->render_template('create_winners', $this->data);
                }
            }
            // raise an error if a winner exists
            else {
                $this->data['errors'] = 'A winner has already been chosen for date:'.$date;

                $this->render_template('create_winners', $this->data);
            }
        }
        // if no form is submitted then render this view
        else {
            // false case
            $this->render_template('create_winners', $this->data);
        }
    }

    // TO BE MOVED TO create() function
    public function check_date()
    {
        if (!in_array('viewWinner', $this->permission)) {
            redirect('dashboard', 'refresh');
        }
        $id = $this->session->userdata('id');
        $userkeywords_data = $this->model_keywords->getActiveUserKeywords($id);

        $this->data['userkeywords_data'] = $userkeywords_data;

        $this->form_validation->set_rules('keyword', 'Station', 'required');
        $this->form_validation->set_rules('datepicker', 'Date', 'required');

        if ($this->form_validation->run() == true) {
            // true case
            $old_date_timestamp = strtotime($this->input->post('datepicker'));
            $station_keyword = $this->input->post('keyword');
            $date = date('Y-m-d', $old_date_timestamp);

            $winners = $this->model_winners->getWinnersData($date, $station_keyword);

            if ($winners) {
                $this->data['winners_data'] = $winners;
                $this->render_template('winners', $this->data);
            } else {
                $this->data['errors'] = 'Please choose a winner first';
                $this->render_template('winners_date', $this->data);
            }
        } else {
            $this->render_template('winners_date', $this->data);
        }
    }
}
/** End of file Pages.php **/
