<?php

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
    }
}

class Admin_Controller extends MY_Controller
{
    public $permission = array();

    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Africa/Nairobi');

        $group_data = array();

        if (empty($this->session->userdata('700770_logged_in'))) {
            $session_data = array('700770_logged_in' => false);
            $this->session->set_userdata($session_data);
        } else {
            $user_id = $this->session->userdata('id');
            $this->load->model('model_groups');
            $group_data = $this->model_groups->getUserGroupByUserId($user_id);

            $this->data['user_permission'] = unserialize($group_data['permission']);
            $this->permission = unserialize($group_data['permission']);
        }
    }

    public function logged_in()
    {
        $session_data = $this->session->userdata();
        if ($session_data['700770_logged_in'] == true) {
            redirect('dashboard', 'refresh');
        }
    }

    public function not_logged_in()
    {
        $session_data = $this->session->userdata();
        if ($session_data['700770_logged_in'] == false) {
            redirect('auth/login', 'refresh');
        }
    }

    public function render_template($page = null, $data = array())
    {
        $data['title'] = "700770";
        if (empty($this->session->userdata('700770_logged_in'))) {
            $session_data = array('700770_logged_in' => false);
            $this->session->set_userdata($session_data);
        } else {
            $user_id = $this->session->userdata('id');
            $this->load->model('model_groups');
            $group_data = $this->model_groups->getUserGroupByUserId($user_id);

            $data['user_permission'] = unserialize($group_data['permission']);

            $this->load->model('model_users');
            $user_data = $this->model_users->getUserData($user_id);
            $data['userdata_name'] = $user_data['username'];
            $this->permission = unserialize($group_data['permission']);
        }
        $this->load->view($page, $data);
    }
}
